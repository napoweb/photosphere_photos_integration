/* Standalone 360° tour editing view: it is never activated in Files/Photos. */
const TOUR_ZOOM_DEFAULTS = Object.freeze({
  desktopMin: 60, desktopStart: 110, desktopMax: 135,
  mobileMin: 30, mobileStart: 75, mobileMax: 110
});

/* PPI PORTABLE START FOV V1 */

function mapTourStartFov(value, source, target) {
  const cap = (v, a, b) =>
    Math.max(a, Math.min(b, v));

  const fov = cap(value, source.min, source.max);

  // Preserve the relative zoom position between
  // minimum, default and maximum FOV.

  if (fov <= source.start) {
    const ratio = cap(
      (fov - source.min) /
      Math.max(.001, source.start - source.min),
      0, 1
    );

    return target.min +
      ratio * (target.start - target.min);
  }

  const ratio = cap(
    (fov - source.start) /
    Math.max(.001, source.max - source.start),
    0, 1
  );

  return target.start +
    ratio * (target.max - target.start);
}

/* END PPI PORTABLE START FOV V1 */

let tourZoomSettingsRequest = null;
function fetchTourZoomSettings() {
  if (!tourZoomSettingsRequest) {
    tourZoomSettingsRequest = (async () => {
      try {
        const route = window.OC?.generateUrl?.('/apps/photosphere_photos_integration/zoom/settings')
          || '/index.php/apps/photosphere_photos_integration/zoom/settings';
        const response = await fetch(route, {credentials:'same-origin', cache:'no-store'});
        if (!response.ok) throw new Error('HTTP '+response.status);
        const result = await response.json();
        if (result?.success && result.zoom) return {...TOUR_ZOOM_DEFAULTS, ...result.zoom};
        throw new Error('Ungültige Zoom-Konfiguration');
      } catch (error) {
        console.warn('[Photo Sphere] Tour-Zoom-Konfiguration nicht erreichbar:', error);
        return {...TOUR_ZOOM_DEFAULTS};
      }
    })();
  }
  return tourZoomSettingsRequest;
}
/* PPI EDITOR SPATIAL SCALE V13 */

  const ppiZoneAngles=Object.freeze([-90,-45,-25,-10,0,20,45,90]);
  const ppiDefaultZones=Object.freeze([130,125,110,90,75,65,60,60]);
  function ppiSharedSpatialDepthScale(pitch,zones){

    if(!Number.isFinite(pitch))return 1;

    const degrees=Math.max(
      -90,Math.min(90,pitch*180/Math.PI)
    );

    const levels=Array.isArray(zones)&&zones.length===8?zones:ppiDefaultZones;
    for(let i=1;i<ppiZoneAngles.length;i++){
      const lo=ppiZoneAngles[i-1],hi=ppiZoneAngles[i];
      if(degrees<=hi){
        const t=(degrees-lo)/(hi-lo);
        return (levels[i-1]+(levels[i]-levels[i-1])*t)/100;
      }
    }
    return levels[7]/100;
  }

  /* END PPI EDITOR SPATIAL SCALE V13 */

/* PPI HIGHLIGHT SIZE CONTROL V14 */

function ppiHighlightManualScale(size){

  const factors={
    xsmall:.72,
    small:.8,
    medium:1,
    large:1.2,
    xlarge:1.28
  };

  return Object.prototype.hasOwnProperty.call(
    factors,size
  ) ? factors[size] : 1;
}

function ppiCombinedHighlightScale(pitch,size,zones){

  return ppiSharedSpatialDepthScale(pitch,zones)*
    ppiHighlightManualScale(size);
}

/* END PPI HIGHLIGHT SIZE CONTROL V14 */

function makeTourSphere(root, url, getLinks, navigate, onPoint, report, getThumbUrl = () => "", getTargetName = () => "Panorama", directWheelZoom = false, zoomOptions = TOUR_ZOOM_DEFAULTS, preloadedImage = null, onViewChange = null, onTexturePhase = null, preparedBitmap = null, maxPanoramaTexture = null, spatialDepthScale = null, progressive = false) {
  // Preserve the active loading overlay when replacing the WebGL canvas.
  // Removing/reinserting it interrupted the spinner during each transition.
  const activeLoadingVeils=[...root.querySelectorAll(':scope > .ppi-sphere-loading')];
  root.replaceChildren(...activeLoadingVeils);
  const canvas = document.createElement('canvas');
  canvas.setAttribute('aria-label','360°-Panorama drehen, klicken zum Setzen eines Wechselpunkts');
  canvas.style.cssText='display:block;width:100%;height:100%;cursor:grab;touch-action:none';
  root.prepend(canvas);
  /* PPI WEBGL RESOURCE LIFECYCLE V4.15C */

  let gl=null;

  const ppiGpuResources=[];

  let ppiGpuReleased=false;
  let staged=null, activePixels=0;

  const ppiGpuAllocate=(create,remove,label)=>{

    const resource=create();

    if(!resource){

      throw new Error(
        'WebGL-Ressource nicht verfügbar: '+label
      );
    }

    ppiGpuResources.push({
      resource,
      remove
    });

    return resource;
  };

  const ppiGpuRelease=()=>{

    if(ppiGpuReleased)return;

    ppiGpuReleased=true;
    staged=null;

    for(
      let i=ppiGpuResources.length-1;
      i>=0;
      i--
    ){

      const item=ppiGpuResources[i];

      try{

        item.remove(item.resource);

      }catch(error){}
    }

    ppiGpuResources.length=0;
  };

  const ppiClosePrepared=()=>{

    const bitmap=preparedBitmap;

    preparedBitmap=null;

    try{

      bitmap?.close?.();

    }catch(error){}
  };

  const ppiGpuInitFailed=()=>{

    ppiClosePrepared();

    ppiGpuRelease();

    canvas.remove();

    canvas.width=0;
    canvas.height=0;
  };

  try{

    gl=canvas.getContext(
      'webgl',
      {alpha:false,antialias:false}
    );

    if(!gl){

      throw new Error('WebGL nicht verfügbar');
    }

  }catch(error){

    ppiGpuInitFailed();

    throw error;
  }

  /* END PPI WEBGL RESOURCE LIFECYCLE V4.15C */
  const vert=`attribute vec2 point; varying vec2 pixel;
    void main(){pixel=point;gl_Position=vec4(point,0.,1.);}`;
  const frag=`precision highp float; varying vec2 pixel;
    uniform float planet;
    #ifdef PPI_DETAIL
    uniform sampler2D detailMap;
    uniform float detailMix;
    #endif
    uniform sampler2D panorama; uniform float yaw,pitch,halfFov,aspect;
    const float PI=3.14159265358979323846264;
    void main(){
      vec3 forward=vec3(sin(yaw)*cos(pitch),sin(pitch),-cos(yaw)*cos(pitch));
      vec3 right=vec3(cos(yaw),0.,sin(yaw));
      vec3 up=normalize(cross(right,forward));
      vec3 ray=normalize(forward+right*pixel.x*tan(halfFov)+up*pixel.y*tan(halfFov)/aspect);
      if(planet>0.0){
        // Stereographic nadir projection, blending angles rather than colours.
        vec2 screen=vec2(pixel.x,pixel.y/aspect);
        float r=length(screen);
        float angle=mix(atan(r*tan(halfFov)),2.0*atan(r*max(1.0,aspect)/.76),planet);
        vec3 side=(right*screen.x+up*screen.y)/max(r,0.0000001);
        ray=forward*cos(angle)+side*sin(angle);
        if(dot(ray.xz,ray.xz)<1.e-14)ray.z=-0.0000001;
      }
      float longitude=atan(ray.x,-ray.z);
      float latitude=asin(clamp(ray.y,-1.,1.));
      vec2 uv=vec2(fract(longitude/(2.*PI)+.5),.5+latitude/PI);
      vec4 baseColor=texture2D(panorama,uv);
      #ifdef PPI_DETAIL
      if(detailMix>0.0)baseColor=mix(baseColor,texture2D(detailMap,uv),detailMix);
      #endif
      gl_FragColor=baseColor;
    }`;
  const shader=(type,source)=>{
    const sh=ppiGpuAllocate(
      ()=>gl.createShader(type),
      resource=>gl.deleteShader(resource),
      'Shader'
    );

    gl.shaderSource(sh,source);
    gl.compileShader(sh);
    if(!gl.getShaderParameter(sh,gl.COMPILE_STATUS))throw new Error(gl.getShaderInfoLog(sh)||'Shader-Fehler');
    return sh;
  };
  let vs,fs,program,buffer,un,tex;

  try{
    vs=shader(gl.VERTEX_SHADER,vert);fs=shader(gl.FRAGMENT_SHADER,progressive?'#define PPI_DETAIL\n'+frag:frag);
    program=ppiGpuAllocate(
      ()=>gl.createProgram(),
      resource=>gl.deleteProgram(resource),
      'Programm'
    );gl.attachShader(program,vs);gl.attachShader(program,fs);gl.linkProgram(program);
    if(!gl.getProgramParameter(program,gl.LINK_STATUS))throw new Error('3D-Programm konnte nicht geladen werden');
    gl.useProgram(program);
    buffer=ppiGpuAllocate(
      ()=>gl.createBuffer(),
      resource=>gl.deleteBuffer(resource),
      'Buffer'
    );gl.bindBuffer(gl.ARRAY_BUFFER,buffer);
    gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),gl.STATIC_DRAW);
    const point=gl.getAttribLocation(program,'point');gl.enableVertexAttribArray(point);
    gl.vertexAttribPointer(point,2,gl.FLOAT,false,0,0);
    const u=n=>gl.getUniformLocation(program,n);
    un={planet:u('planet'),yaw:u('yaw'),pitch:u('pitch'),fov:u('halfFov'),aspect:u('aspect')};
    gl.uniform1i(u('panorama'),0);
    if(progressive){
      un.detail=u('detailMap');
      un.mix=u('detailMix');
    }
    tex=ppiGpuAllocate(
      ()=>gl.createTexture(),
      resource=>gl.deleteTexture(resource),
      'Textur'
    );gl.bindTexture(gl.TEXTURE_2D,tex);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_S,gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MAG_FILTER,gl.LINEAR);
    gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL,true);
  }catch(error){

    ppiGpuInitFailed();

    throw error;
  }
  const cap=(x,a,b)=>Math.max(a,Math.min(b,x));
  const mobileTouch = window.matchMedia?.('(pointer: coarse)').matches || false;
  const zoomPrefix = mobileTouch ? 'mobile' : 'desktop';
  const zoomNumber = (suffix, fallback) => {
    const value = Number(zoomOptions?.[zoomPrefix+suffix]);
    return Number.isFinite(value) && value > 0 ? value : fallback;
  };
  const MIN_FOV = zoomNumber('Min', mobileTouch ? 30 : 60);
  const MAX_FOV = zoomNumber('Max', mobileTouch ? 110 : 135);
  const START_FOV = cap(zoomNumber('Start', mobileTouch ? 75 : 110), MIN_FOV, MAX_FOV);

  const deviceStartRange = {
    min: MIN_FOV,
    start: START_FOV,
    max: MAX_FOV
  };

  const desktopZoomNumber = suffix => {
    const key = 'desktop' + suffix;
    const value = Number(zoomOptions?.[key]);

    return Number.isFinite(value) && value > 0
      ? value : TOUR_ZOOM_DEFAULTS[key];
  };

  let desktopStartRange = {
    min: desktopZoomNumber('Min'),
    start: desktopZoomNumber('Start'),
    max: desktopZoomNumber('Max')
  };

  if (!(desktopStartRange.min < desktopStartRange.start &&
        desktopStartRange.start < desktopStartRange.max)) {
    desktopStartRange = {
      min: TOUR_ZOOM_DEFAULTS.desktopMin,
      start: TOUR_ZOOM_DEFAULTS.desktopStart,
      max: TOUR_ZOOM_DEFAULTS.desktopMax
    };
  }

  let yaw=0,pitch=0,fov=START_FOV,ready=false,dead=false,raf=0,pending=null;
  const pointers=new Map();let prev=null, pinchStart=null, pinchFov=null, pointerDown=null;
  const markers=new Map();
  // Editor placement is independent of public hotspot visibility / fading.
  const editorMode=root.id==='ppi-preview-sphere';
  let placementActive=false;
  // A double hop is a one-shot attention cue only for the four SVG pin designs.
  // Animate the pin glyph (not the hotspot button or thumbnail), preserving
  // its screen coordinates, opacity fading and click/touch handling.
  const pinDesigns=new Set(['map-pin','label-pin','outline-pin','gps-pin','you-pin']);
  const reducedMotion=window.matchMedia?.('(prefers-reduced-motion: reduce)').matches || false;
  function maybeHopPin(button, pinFigure, style, loc){
    if(!pinDesigns.has(style)||!pinFigure||reducedMotion){
      delete button._ppiCenterSide;
      return;
    }
    if(!loc || loc.opacity<0.65){
      delete button._ppiCenterSide;
      return;
    }
    const centre=canvas.clientWidth/2;
    const delta=parseFloat(loc.left)-centre;
    const old=button._ppiCenterSide;
    // Register a meaningful approach from either side; when crossing zero,
    // play twice. Starting at the centre does not trigger an animation.
    if(delta<-7) button._ppiCenterSide=-1;
    else if(delta>7) button._ppiCenterSide=1;
    if(old && ((old===-1 && delta>=0)||(old===1 && delta<=0))){
      button._ppiCenterSide=delta<0?-1:1;
      const now=performance.now();
      if(now-(button._ppiLastHop||0)>1800 && typeof pinFigure.animate==='function'){
        button._ppiLastHop=now;
        // "translate" is independent of the existing translateX(-50%) CSS
        // transform and therefore does not move the hotspot's hit area.
        // Animate the glyph and its blurred silhouette in lockstep.
        // Only the two visual layers move, never the click target/thumbnail.
        const shadow=button.querySelector('.ppi-hotspot-pin-shadow');
        const hopFrames=[
          {translate:'0 0',offset:0},
          {translate:'0 -13px',offset:.17},
          {translate:'0 0',offset:.36},
          {translate:'0 -9px',offset:.55},
          {translate:'0 0',offset:.78},
          {translate:'0 0',offset:1}
        ];
        const insetPhoto=button.querySelector('.ppi-hotspot-pin-mini');
        for(const layer of [pinFigure,shadow,insetPhoto]){
          if(!layer || typeof layer.animate!=='function')continue;
          layer.getAnimations().forEach(animation=>animation.cancel());
          layer.animate(hopFrames,{duration:920,easing:'ease-in-out',iterations:1});
        }
      }
    }
  }
  const touchPreviewMode=mobileTouch || window.matchMedia('(hover:none)').matches;
  let openedPreview=null;
  function closePreview(){
    if(openedPreview){openedPreview.classList.remove('ppi-hotspot-preview-open');openedPreview.setAttribute('aria-expanded','false');openedPreview=null;}
  }
  const aspect=()=>Math.max(1,canvas.clientWidth)/Math.max(1,canvas.clientHeight);
  const forward=()=>[Math.sin(yaw)*Math.cos(pitch),Math.sin(pitch),-Math.cos(yaw)*Math.cos(pitch)];
  const right=()=>[Math.cos(yaw),0,Math.sin(yaw)];
  const up=()=>{const r=right(), f=forward();return [r[1]*f[2]-r[2]*f[1],r[2]*f[0]-r[0]*f[2],r[0]*f[1]-r[1]*f[0]];};
  const dot=(a,b)=>a[0]*b[0]+a[1]*b[1]+a[2]*b[2];
  /* PPI SPATIAL HOTSPOT SCALE V12 */

  function hotspotSpatialScale(pitch){

    if(editorMode){

      return ppiSharedSpatialDepthScale(pitch);
    }

    if(!root.closest('#ppi-public-tour') ||
       typeof spatialDepthScale!=='function'){

      return 1;
    }

    const factor=spatialDepthScale(pitch);

    return Number.isFinite(factor)
      ? Math.max(.60,Math.min(1.30,factor))
      : 1;
  }

  /* END PPI SPATIAL HOTSPOT SCALE V12 */

  function toScreen(pos) {
    const v=[Math.sin(pos.yaw)*Math.cos(pos.pitch),Math.sin(pos.pitch),-Math.cos(pos.yaw)*Math.cos(pos.pitch)];
    const dz=dot(v,forward());if(dz<=0.03)return null;
    const half=Math.tan(fov*Math.PI/360);
    const x=dot(v,right())/dz/half;
    const y=dot(v,up())/dz*aspect()/half;
    // The tour-wide hotspots are deliberately restricted to the horizontal
    // centre of the screen: 50% on desktop, 55% on touch/mobile devices.
    // Keep the true projected coordinates (never clamp or move hotspots).
    const width=canvas.clientWidth, height=canvas.clientHeight;
    const left=(x+1)*width/2, top=(1-y)*height/2;
    const mobile=mobileTouch || window.matchMedia('(max-width:650px)').matches;
    // Public viewer permits per-tour sizing; the editor uses the original scale.
    // Keep frustum fading consistent with the CSS transform rather than CSS zoom.
    const publicTour=root.closest('#ppi-public-tour');
    const size=editorMode
      ? root.dataset.hotspotSize
      : publicTour?.dataset.hotspotSize;
    const sizeScale=({xsmall:.72,small:.8,medium:1,large:1.2,xlarge:1.28})[size]||1;
    const depthScale=hotspotSpatialScale(pos.pitch);

    const scale=
      (mobile?0.8:1)*sizeScale*depthScale;
    const halfWidth=48*scale;
    const topExtent=116*.70*scale, bottomExtent=116*.30*scale;
    // The inner band is 50% / 55% of the width; markers fade over 8% of
    // the viewport immediately inside the band's edges (smoothstep).
    // Outside the band they are hidden and cannot receive input.
    const centreWidth=width*(mobile?0.55:0.50);
    const centreLeft=(width-centreWidth)/2;
    const centreRight=centreLeft+centreWidth;
    if(!Number.isFinite(left)||!Number.isFinite(top)||
       top<=-topExtent||top>=height+bottomExtent)return null;
    // Editing must allow a hotspot at any horizontal point in the panorama,
    // even where the public viewer intentionally fades markers away. The
    // projected marker can be partly clipped at the viewport edge; its saved
    // yaw/pitch are never clamped or modified.
    if(editorMode){
      if(left < -halfWidth || left > width+halfWidth)return null;
      // Keep editor markers selectable at the edges without disabling the
      // original smooth centre fade while panning. The public tour still
      // completely hides markers outside its 50% / 55% centre area.
      // During point placement, show every marker at full opacity so the
      // target position is easy to inspect even at the viewport edge.
      if(placementActive)return {left:left+'px',top:top+'px',opacity:1};
      const smoothEditor=t=>{t=cap(t,0,1);return t*t*(3-2*t);};
      const edgeLeft=smoothEditor((left+halfWidth)/(centreLeft+halfWidth));
      const edgeRight=smoothEditor((width+halfWidth-left)/(width+halfWidth-centreRight));
      const edgeTop=smoothEditor((top+topExtent)/(2*topExtent));
      const edgeBottom=smoothEditor((height+bottomExtent-top)/(2*bottomExtent));
      const opacity=0.26+0.74*Math.min(edgeLeft,edgeRight,edgeTop,edgeBottom);
      return {left:left+'px',top:top+'px',opacity};
    }
    if(left<=centreLeft||left>=centreRight)return null;
    const smooth=t=>{t=cap(t,0,1);return t*t*(3-2*t);};
    const fadeBand=Math.min(width*0.08,centreWidth*0.25);
    const fadeLeft=smooth((left-centreLeft)/fadeBand);
    const fadeRight=smooth((centreRight-left)/fadeBand);
    const fadeTop=smooth((top+topExtent)/(2*topExtent));
    const fadeBottom=smooth((height+bottomExtent-top)/(2*bottomExtent));
    const opacity=Math.min(fadeLeft,fadeRight,fadeTop,fadeBottom);
    return {left:left+'px',top:top+'px',opacity};
  }
  function fromClick(x,y) {
    const rect=canvas.getBoundingClientRect();
    const nx=((x-rect.left)/rect.width)*2-1;
    const ny=1-((y-rect.top)/rect.height)*2;
    const scale=Math.tan(fov*Math.PI/360), a=aspect();
    const f=forward(),r=right(),v=up();
    const ray=[f[0]+nx*scale*r[0]+ny*scale/a*v[0],f[1]+nx*scale*r[1]+ny*scale/a*v[1],f[2]+nx*scale*r[2]+ny*scale/a*v[2]];
    const mag=Math.hypot(...ray);ray[0]/=mag;ray[1]/=mag;ray[2]/=mag;
    return {yaw:Math.atan2(ray[0],-ray[2]),pitch:Math.asin(cap(ray[1],-1,1))};
  }
  /* PPI HOTSPOT QUICK DELETE V1 */
  const ppiQuickDeleteButtons = new Map();

  function ppiQuickDeleteCallback() {
    return root._ppiEditorDeleteConnection;
  }

  function ppiCreateQuickDelete(button, key) {
    if (typeof ppiQuickDeleteCallback() !== 'function') return;

    const del = document.createElement('button');
    del.type = 'button';
    del.className = 'ppi-hotspot-quick-delete';
    del.title = 'Verbindung löschen';
    del.setAttribute('aria-label', 'Verbindung löschen');
    del.tabIndex = -1;

    const glyph = document.createElement('span');
    glyph.className = 'ppi-delete-glyph';
    glyph.setAttribute('aria-hidden', 'true');
    del.append(glyph);

    root.append(del);

    const state = {
      del,
      button,
      link: null,
      timer: null,
      enabled: false
    };

    ppiQuickDeleteButtons.set(key, state);

    const show = () => {
      if (!state.enabled || placementActive) return;

      if (state.timer !== null) clearTimeout(state.timer);
      state.timer = null;

      ppiPositionQuickDelete(state);
      del.classList.add('ppi-quick-delete-visible');
      del.tabIndex = 0;
    };

    const hide = () => {
      if (state.timer !== null) clearTimeout(state.timer);

      state.timer = setTimeout(() => {
        state.timer = null;

        if (button.matches(':hover') ||
            del.matches(':hover') ||
            del === document.activeElement) return;

        del.classList.remove('ppi-quick-delete-visible');
        del.tabIndex = -1;

        if (openedPreview === button) closePreview();
      }, 240);
    };

    button.addEventListener('pointerenter', event => {
      if (event.pointerType === 'mouse') show();
    });

    button.addEventListener('pointerleave', hide);

    button.addEventListener('focusin', show);
    button.addEventListener('focusout', hide);

    del.addEventListener('pointerenter', () => {
      show();

      if (pinDesigns.has(root.dataset.hotspotStyle || 'classic')) {
        openedPreview = button;
        button.classList.add('ppi-hotspot-preview-open');
        button.setAttribute('aria-expanded', 'true');
      }
    });

    del.addEventListener('pointerleave', hide);
    del.addEventListener('focus', show);
    del.addEventListener('blur', hide);

    for (const type of ['pointerdown', 'pointerup', 'dblclick']) {
      del.addEventListener(type, event => {
        event.stopPropagation();
      });
    }

    del.addEventListener('click', event => {
      event.preventDefault();
      event.stopPropagation();

      if (placementActive || !state.enabled || !state.link) return;

      const callback = ppiQuickDeleteCallback();

      if (typeof callback !== 'function') return;

      callback(state.link);
    });
  }

  function ppiPositionQuickDelete(state) {
    const {button, del} = state;
    const rect = button.getBoundingClientRect();
    const bounds = root.getBoundingClientRect();

    const isSvg = pinDesigns.has(root.dataset.hotspotStyle || 'classic');

    const x = isSvg
      ? rect.left - bounds.left + rect.width / 2 + 56
      : rect.right - bounds.left + 18;

    const y = isSvg
      ? rect.top - bounds.top + 36
      : rect.top - bounds.top + 82;

    del.style.left =
      Math.max(19, Math.min(root.clientWidth - 19, x)) + 'px';

    del.style.top =
      Math.max(19, Math.min(root.clientHeight - 19, y)) + 'px';
  }

  function ppiUpdateQuickDelete(key, link, loc) {
    const state = ppiQuickDeleteButtons.get(key);
    if (!state) return;

    state.link = link;
    state.enabled = Boolean(loc && loc.opacity >= 0.15 && !placementActive);

    state.del.hidden = !state.enabled;

    if (!state.enabled) {
      state.del.classList.remove('ppi-quick-delete-visible');
      state.del.tabIndex = -1;

      if (state.timer !== null) clearTimeout(state.timer);
      state.timer = null;
      return;
    }

    ppiPositionQuickDelete(state);
  }

  function ppiRemoveQuickDelete(key) {
    const state = ppiQuickDeleteButtons.get(key);
    if (!state) return;

    if (state.timer !== null) clearTimeout(state.timer);

    state.del.remove();
    ppiQuickDeleteButtons.delete(key);
  }

  function ppiQuickDeleteOwnsPointer(button, event) {
    for (const state of ppiQuickDeleteButtons.values()) {
      if (state.button !== button) continue;

      if (state.del.contains(event.relatedTarget) ||
          state.del.classList.contains('ppi-quick-delete-visible')) {
        return true;
      }
    }

    return false;
  }

  function drawMarkers() {
    const links=getLinks(); const keys=new Set();
    links.forEach((link,i)=>{
      const key=`${link.from}:${link.to}`;keys.add(key);
      let button=markers.get(key);
      if(!button){
        button=document.createElement('button');button.type='button';button.className='ppi-hotspot ppi-hotspot-person';
        // A lightweight hand-drawn guide holding the actual destination preview.
        // The entire button is keyboard- and touch-accessible.
        const photo=document.createElement('span');photo.className='ppi-hotspot-photo';
        const thumbnail=document.createElement('img');thumbnail.className='ppi-hotspot-thumb';thumbnail.alt='';thumbnail.loading='lazy';
        photo.append(thumbnail);
        const figure=document.createElementNS('http://www.w3.org/2000/svg','svg');
        figure.setAttribute('viewBox','0 0 90 66');figure.setAttribute('aria-hidden','true');
        figure.classList.add('ppi-hotspot-figure');
        const body=document.createElementNS('http://www.w3.org/2000/svg','path');
        body.setAttribute('d','M 13 8 Q 20 28 33 31 L 40 39 M 77 8 Q 68 27 56 31 L 50 39 M 40 39 Q 32 49 31 66 M 50 39 Q 59 49 60 66');
        body.setAttribute('fill','none');body.setAttribute('stroke','currentColor');body.setAttribute('stroke-width','4');body.setAttribute('stroke-linecap','round');body.setAttribute('stroke-dasharray','6 4');
        const head=document.createElementNS('http://www.w3.org/2000/svg','ellipse');
        head.setAttribute('cx','45');head.setAttribute('cy','24');head.setAttribute('rx','10');head.setAttribute('ry','13');
        head.setAttribute('fill','none');head.setAttribute('stroke','currentColor');head.setAttribute('stroke-width','4');head.setAttribute('stroke-dasharray','6 3');
        figure.append(body,head);button.append(photo,figure);
        const blue=document.createElement('img');
        blue.className='ppi-hotspot-blue-figure';
        blue.src=(window.OC?.filePath ? window.OC.filePath('photosphere_photos_integration','img','hotspot-guide-blue.png') : '/custom_apps/photosphere_photos_integration/img/hotspot-guide-blue.png');
        blue.alt='';blue.setAttribute('aria-hidden','true');
        button.append(blue);
        const pinShadow=document.createElement('span');
        pinShadow.className='ppi-hotspot-pin-shadow';pinShadow.setAttribute('aria-hidden','true');
        const pin=document.createElement('span');
        pin.className='ppi-hotspot-pin-figure';pin.setAttribute('aria-hidden','true');
        // Small destination image inside the pin's upper opening. It shares
        // the double-hop animation with the icon and its blurred silhouette.
        const pinMini=document.createElement('span');
        pinMini.className='ppi-hotspot-pin-mini';pinMini.setAttribute('aria-hidden','true');
        const miniImage=document.createElement('img');miniImage.alt='';miniImage.loading='eager';miniImage.decoding='async';
        pinMini.append(miniImage);
        button.append(pinShadow,pin,pinMini);
        button.setAttribute('aria-expanded','false');

        // Mouse/trackpad: show the zoomed preview on hover, then navigate
        // with a single click. Touch: first tap expands, second tap navigates.
        // Do not alter the classic stick figure or blue guide behaviour.
        button.addEventListener('pointerenter',event=>{
          if(event.pointerType!=='mouse' || !pinDesigns.has(root.dataset.hotspotStyle||'classic'))return;
          closePreview();
          openedPreview=button;
          button.classList.add('ppi-hotspot-preview-open');
          button.setAttribute('aria-expanded','true');
        });
        button.addEventListener('pointerleave',event=>{
          if(event.pointerType==='mouse' &&
             openedPreview===button &&
             !ppiQuickDeleteOwnsPointer(button,event)) closePreview();
        });
        button.addEventListener('click',event=>{
          event.stopPropagation();
          const isSvg=pinDesigns.has(root.dataset.hotspotStyle||'classic');
          if(isSvg){
            // Desktop mouse hover already opens it. A mouse click navigates.
            // Touch/keyboard first opens, the next activation navigates.
            const mouseClick=event.detail>0 && !touchPreviewMode && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
            if(!mouseClick && openedPreview!==button){
              closePreview();
              openedPreview=button;
              button.classList.add('ppi-hotspot-preview-open');
              button.setAttribute('aria-expanded','true');
              return;
            }
            closePreview();
          }else if(touchPreviewMode){
            if(openedPreview!==button){
              closePreview();
              openedPreview=button;
              button.classList.add('ppi-hotspot-preview-open');
              button.setAttribute('aria-expanded','true');
              return;
            }
            closePreview();
          }
          navigate(Number(button.dataset.targetId));
        });
        root.append(button);markers.set(key,button);
        ppiCreateQuickDelete(button, key);
      }
      const targetId=Number(link.to);
      const hotspotStyle=root.dataset.hotspotStyle||'classic';
      button.classList.toggle('ppi-hotspot-blue', hotspotStyle==='blue');
      button.classList.toggle('ppi-hotspot-map-pin', hotspotStyle==='map-pin');
      button.classList.remove('ppi-hotspot-chat-pin');
      button.classList.toggle('ppi-hotspot-label-pin', hotspotStyle==='label-pin');
      button.classList.toggle('ppi-hotspot-outline-pin', hotspotStyle==='outline-pin');
      button.classList.toggle('ppi-hotspot-gps-pin', hotspotStyle==='gps-pin');
      button.classList.toggle('ppi-hotspot-you-pin', hotspotStyle==='you-pin');
      // Keep inactive guide artwork OUT of the rendered DOM, rather than
      // relying on CSS/hidden attributes. Nextcloud's editor styles can
      // override SVG display and leave the classical guide's lower arcs
      // visible underneath image-filled pin designs. Preserve nodes so that
      // switching back to the classic or blue design works without reload.
      const isSvgPin=pinDesigns.has(hotspotStyle);
      if(!button._ppiClassicFigure)button._ppiClassicFigure=button.querySelector('.ppi-hotspot-figure');
      if(!button._ppiBlueFigure)button._ppiBlueFigure=button.querySelector('.ppi-hotspot-blue-figure');
      const classicFigure=button._ppiClassicFigure;
      if(classicFigure){
        if(hotspotStyle==='classic'){
          if(classicFigure.parentNode!==button)button.append(classicFigure);
          classicFigure.hidden=false;
        }else{
          classicFigure.remove();
        }
      }
      const blueFigure=button._ppiBlueFigure;
      if(blueFigure){
        if(hotspotStyle==='blue'){
          if(blueFigure.parentNode!==button)button.append(blueFigure);
          blueFigure.hidden=false;
        }else{
          blueFigure.remove();
        }
      }
      const pinFigure=button.querySelector('.ppi-hotspot-pin-figure');
      if(pinFigure&&pinDesigns.has(hotspotStyle)){
        const file=({ 'label-pin':'hotspot-label-pin.svg', 'outline-pin':'hotspot-outline-pin.svg', 'gps-pin':'hotspot-gps-pin.svg', 'you-pin':'hotspot-you-pin.svg' })[hotspotStyle] || 'hotspot-map-pin.svg';
        const path=window.OC?.filePath ? window.OC.filePath('photosphere_photos_integration','img',file) : '/custom_apps/photosphere_photos_integration/img/'+file;
        if(pinFigure.dataset.maskUrl!==path){
          pinFigure.dataset.maskUrl=path;
          pinFigure.style.webkitMaskImage=`url("${path}")`;
          pinFigure.style.maskImage=`url("${path}")`;
          const shadow=button.querySelector('.ppi-hotspot-pin-shadow');
          if(shadow){
            // Keep the mask on the shadow's child: blur the entire silhouette
            // *after* masking, avoiding a hard clipped outline.
            shadow.style.setProperty('--ppi-shadow-mask',`url("${path}")`);
          }
        }
        // Verified in Firefox: an SVG mask with `auto` sizing and `repeat`
        // duplicates its upper arc below the pin and offsets the thumbnail.
        // Apply the exact browser-tested settings on the rendered figure for
        // all SVG designs, in editor and public viewer, regardless of theme CSS.
        for(const prop of ['mask-repeat','-webkit-mask-repeat']){
          pinFigure.style.setProperty(prop,'no-repeat','important');
        }
        for(const prop of ['mask-size','-webkit-mask-size']){
          pinFigure.style.setProperty(prop,'100% 100%','important');
        }
        for(const prop of ['mask-position','-webkit-mask-position']){
          pinFigure.style.setProperty(prop,'center','important');
        }
      }
      button.dataset.targetId=String(targetId);
      const targetName=(getTargetName(targetId) || 'Panorama').replace(/\.(?:jpe?g|png|webp|heic|heif|avif)$/i, '');
      button.title='Weiter zu: '+targetName;
      button.setAttribute('aria-label','Zum Panorama wechseln: '+targetName);
      const thumbnail=button.querySelector('.ppi-hotspot-thumb');
      const thumbUrl=getThumbUrl(targetId);
      if(thumbnail && thumbUrl && thumbnail.getAttribute('src')!==thumbUrl)thumbnail.src=thumbUrl;
      const miniImage=button.querySelector('.ppi-hotspot-pin-mini img');
      if(miniImage && miniImage.getAttribute('src')!==thumbUrl){
        if(thumbUrl)miniImage.src=thumbUrl;
        else miniImage.removeAttribute('src');
      }
      const markerPitch=Number(link.pitch??-0.10);

      const depthScale=hotspotSpatialScale(markerPitch);

      const depthValue=String(depthScale);

      // Update only when the saved spatial factor changes.

      if(button._ppiSpatialScale!==depthValue){

        button._ppiSpatialScale=depthValue;

        button.style.setProperty(
          '--ppi-hotspot-depth-scale',
          depthValue
        );
      }

      const loc=toScreen({
        yaw:Number(link.yaw??0),
        pitch:markerPitch
      });
      // CSS uses display:flex!important for guide figures. Inline display:none
      // cannot override that declaration; the hidden attribute can.
      button.hidden=!loc;
      if((!loc || loc.opacity<0.15) && openedPreview===button)closePreview();
      if(loc){button.style.left=loc.left;button.style.top=loc.top;button.style.opacity=String(loc.opacity);button.style.pointerEvents=(placementActive||loc.opacity<0.15)?'none':'auto';}
      maybeHopPin(button,pinFigure,hotspotStyle,loc);
      ppiUpdateQuickDelete(key,link,loc);
    });
    for(const [key,button] of markers){
      if(!keys.has(key)){
        if(openedPreview===button)closePreview();
        ppiRemoveQuickDelete(key);
        button.remove();
        markers.delete(key);
      }
    }
    const existing=root.querySelector('[data-pending="true"]');
    if(pending){
      let button=existing;
      if(!button){button=document.createElement('button');button.className='ppi-hotspot';button.type='button';button.dataset.pending='true';button.textContent='＋';button.disabled=true;root.append(button);}
      if(editorMode){

        const depthScale=
          ppiSharedSpatialDepthScale(pending.pitch);

        button.style.setProperty(
          '--ppi-hotspot-depth-scale',
          String(depthScale)
        );
      }

      const pos=toScreen(pending);button.hidden=!pos;
      if(pos){button.style.left=pos.left;button.style.top=pos.top;button.style.opacity=String(pos.opacity);}
    }else if(existing){existing.remove();}
  }
  /* PPI PANORAMA HIGHLIGHTS V1 */

  let editorHighlightMarkers=[];

  function setEditorHighlights(items, draft=false){
    if(!editorMode || dead)return;

    for(const entry of editorHighlightMarkers){
      entry.element.remove();
    }

    editorHighlightMarkers=[];

    function addMarker(point,label,isDraft){
      const element=document.createElement('span');

      element.className='ppi-editor-highlight-marker';
      element.textContent='★';
      element.setAttribute('aria-hidden','true');
      element.title=label;

      Object.assign(element.style,{
        position:'absolute',
        transform:'translate(-50%,-50%)',
        width:'32px',
        height:'32px',
        lineHeight:'28px',
        textAlign:'center',
        borderRadius:'50%',
        border:'2px solid white',
        color:'#fff',
        background:isDraft?'#e4a315':'#bd8b18',
        fontSize:'21px',
        fontWeight:'bold',
        boxShadow:'0 2px 8px rgba(0,0,0,.65)',
        pointerEvents:'none',
        zIndex:'4'
      });

      element.hidden=true;

      root.append(element);

      editorHighlightMarkers.push({
        point,element,isDraft
      });
    }

    for(const item of items){
      addMarker(item.view,item.label,false);
    }

    if(draft){
      addMarker(null,'Highlight-Ziel',true);
    }

    redraw();
  }

  function drawEditorHighlights(){
    if(!editorMode)return;

    for(const entry of editorHighlightMarkers){
      const point=entry.isDraft?{yaw,pitch}:entry.point;

      const depthScale=
        ppiCombinedHighlightScale(
          point?.pitch,
          root.dataset.highlightSize,root.ppiHighlightZones
        );

      const depthValue=String(depthScale);

      if(entry.element._ppiSpatialScale!==depthValue){

        entry.element._ppiSpatialScale=depthValue;

        entry.element.style.transformOrigin='50% 50%';

        entry.element.style.transform=
          `translate(-50%,-50%) scale(${depthScale})`;
      }

      const pos=toScreen(point);

      entry.element.hidden=!pos;

      if(pos){
        entry.element.style.left=pos.left;
        entry.element.style.top=pos.top;
        entry.element.style.opacity=String(pos.opacity);
      }
    }
  }

  /* END PPI PANORAMA HIGHLIGHTS V1 */

  // V5F.10.4 - Two independent views, one WebGL context
  const blendSource=`precision highp float;
    varying vec2 pixel;
    uniform sampler2D imageA, imageB;
    uniform vec3 viewA, viewB;
    uniform float aspect, amount, iris;
    const float PI=3.14159265358979323846264;
    vec2 projectView(vec3 camera){
      float yaw=camera.x, pitch=camera.y, halfFov=camera.z;
      vec3 forward=vec3(sin(yaw)*cos(pitch),sin(pitch),-cos(yaw)*cos(pitch));
      vec3 right=vec3(cos(yaw),0.,sin(yaw));
      vec3 up=normalize(cross(right,forward));
      vec3 ray=normalize(forward+right*pixel.x*tan(halfFov)+up*pixel.y*tan(halfFov)/aspect);
      float longitude=atan(ray.x,-ray.z);
      float latitude=asin(clamp(ray.y,-1.,1.));
      vec2 uv=vec2(fract(longitude/(2.*PI)+.5),.5+latitude/PI);
      return uv;
    }
    void main(){
      vec4 a=texture2D(imageA,projectView(viewA));
      vec4 b=texture2D(imageB,projectView(viewB));
      // V5F.13 - centered iris in screen space
      float weight=amount;
      if(iris>0.5){
        vec2 extent=vec2(aspect,1.0);
        float dist=length(pixel*extent);
        float feather=0.04*min(aspect,1.0);
        float radius=mix(-feather,length(extent)+feather,amount);
        weight=1.0-smoothstep(radius-feather,radius+feather,dist);
      }
      gl_FragColor=mix(a,b,weight);
    }`;
  let blend=null, blendFailed=false;

  function ensureBlend(){
    if(blend)return true;
    if(editorMode || blendFailed || !usable())return false;
    const mark=ppiGpuResources.length;
    try{
      const fragment=shader(gl.FRAGMENT_SHADER,blendSource);
      const p=ppiGpuAllocate(()=>gl.createProgram(),x=>gl.deleteProgram(x),'Blend');
      gl.attachShader(p,vs);
      gl.attachShader(p,fragment);
      gl.bindAttribLocation(p,gl.getAttribLocation(program,'point'),'point');
      gl.linkProgram(p);
      if(!gl.getProgramParameter(p,gl.LINK_STATUS))
        throw new Error(gl.getProgramInfoLog(p)||'Blend link');
      const u=name=>gl.getUniformLocation(p,name);
      gl.useProgram(p);
      gl.uniform1i(u('imageA'),0);
      gl.uniform1i(u('imageB'),1);
      const info={p,a:u('viewA'),b:u('viewB'),ratio:u('aspect'),mix:u('amount'),iris:u('iris')};
      if(gl.getError()!==gl.NO_ERROR || !usable())throw new Error('Blend init');
      blend=info;
      return true;
    }catch(error){
      blendFailed=true;
      gl.useProgram(program);
      while(ppiGpuResources.length>mark){
        const x=ppiGpuResources.pop();
        x.remove(x.resource);
      }
      console.warn('Photo Sphere: Blend unavailable',error);
      return false;
    }finally{
      gl.useProgram(program);
    }
  }

  function blendNextTexture(ticket,view,amount){
    if(!staged?.done || staged.ticket!==ticket || !blend || !usable() ||
       ![view?.yaw,view?.pitch,view?.fov,amount].every(Number.isFinite))return false;
    staged.view={yaw:view.yaw,pitch:cap(view.pitch,-1.54,1.54),
      fov:cap(view.fov,MIN_FOV,MAX_FOV),amount:cap(amount,0,1),motion:view.motion===true,iris:view.iris===true};
    redraw();
    return true;
  }

  function drawBlend(ratio){
    const v=staged.view;
    gl.useProgram(blend.p);
    try{
      // V5F.12 - temporary projection only, preserve saved camera values
      let a=fov*Math.PI/360, b=v.fov*Math.PI/360;
      if(v.motion){
        const k=.12;
        a=Math.atan(Math.tan(a)/(1+k*v.amount));
        b=Math.atan(Math.tan(b)/(1+k*(1-v.amount)));
      }
      gl.uniform3f(blend.a,yaw,pitch,a);
      gl.uniform3f(blend.b,v.yaw,v.pitch,b);
      gl.uniform1f(blend.ratio,ratio);
      gl.uniform1f(blend.mix,v.amount);
      gl.uniform1f(blend.iris,v.iris?1:0);
      gl.drawArrays(gl.TRIANGLE_STRIP,0,4);
    }finally{
      gl.useProgram(program);
    }
  }

  let planet=0, planetYaw=0, planetPitch=0, planetZoom=1;
  function planetIntro(u,spin,tail=0,lift=0){
    planetPitch=lift;
    // V6.14: settle into the normal projection and ease back to 1x.
    const q=cap((u-.10)/.90,0,1);
    const p=q+q**4*(1-q);
    const t=cap((u-.48)/.52,0,1);
    planetZoom=1+.02*(4*t*(1-t))**3;
    const r=1-p;
    planet=r*r*r*(10+r*(-15+6*r));
    // V6.8: keep angle and end speed, ease angular acceleration to zero.
    // V6.11: finish the turn at playback speed.
    const coast=tail>0 && tail<=spin ? .07*tail : 0;
    if(coast){
      if(u>=.93){
        planetYaw=-tail*(1-u);
        redraw();
        return;
      }
      spin-=coast;
      tail*=.93;
      u/=.93;
    }
    const v=1-u;
    planetYaw=-coast-spin*v*v*(1+2*u)-tail*u*u*v+
      (3*spin-2*tail)*u*u*u*v*v;
    redraw();
  }

  function draw(snapshotOnly=false){
    raf=0;if(dead||ppiContextLost||!ready||!canvas.isConnected)return;
    const scale=Math.min(window.devicePixelRatio||1,2);
    const w=Math.max(1,Math.floor(canvas.clientWidth*scale));
    const h=Math.max(1,Math.floor(canvas.clientHeight*scale));
    if(w!==canvas.width||h!==canvas.height){canvas.width=w;canvas.height=h;gl.viewport(0,0,w,h);}
    if(staged?.view && staged.view.amount>0){
      drawBlend(w/h);
    }else{
      if(progressive){
        const amount=staged?.quality || 0;
        gl.uniform1i(un.detail,amount>0?1:0);
        gl.uniform1f(un.mix,amount);
      }
      gl.uniform1f(un.planet,planet);
      gl.uniform1f(un.yaw,yaw+planetYaw);
      gl.uniform1f(un.pitch,pitch+(-Math.PI/2-pitch)*planet+planetPitch);
      const half=fov*Math.PI/360;
      gl.uniform1f(un.fov,planetZoom>1
        ? Math.max(MIN_FOV*Math.PI/360,Math.atan(Math.tan(half)/planetZoom))
        : half);
      gl.uniform1f(un.aspect,w/h);gl.drawArrays(gl.TRIANGLE_STRIP,0,4);
    }
    drawMarkers();if(editorMode)drawEditorHighlights();
    if (snapshotOnly!==true && typeof onViewChange === 'function') onViewChange({yaw,pitch,fov,ready, width:canvas.clientWidth,height:canvas.clientHeight});
  }
  const redraw=()=>{if(!dead&&!ppiContextLost&&!raf)raf=requestAnimationFrame(draw);};
  const onDown=e=>{
    if(openedPreview)closePreview();
    if(e.pointerType==='mouse'&&e.button!==0)return;
    pointers.set(e.pointerId,{x:e.clientX,y:e.clientY});
    try{canvas.setPointerCapture(e.pointerId);}catch{}
    if(pointers.size===1){prev={x:e.clientX,y:e.clientY};pointerDown={x:e.clientX,y:e.clientY};pinchStart=null;}
    if(pointers.size===2){const p=[...pointers.values()];pinchStart=Math.hypot(p[0].x-p[1].x,p[0].y-p[1].y);pinchFov=fov;prev=null;pointerDown=null;}
    e.preventDefault();
  };
  const onMove=e=>{
    if(!pointers.has(e.pointerId))return;
    pointers.set(e.pointerId,{x:e.clientX,y:e.clientY});
    if(pointers.size>=2){
      const p=[...pointers.values()],d=Math.hypot(p[0].x-p[1].x,p[0].y-p[1].y);
      if(d>1&&pinchStart>1)fov=cap(2*Math.atan(Math.tan(pinchFov*Math.PI/360)*pinchStart/d)*180/Math.PI,MIN_FOV,MAX_FOV);
    }else if(prev){
      const dx=e.clientX-prev.x,dy=e.clientY-prev.y;
      yaw-=dx*fov*Math.PI/180/Math.max(1,canvas.clientWidth);
      pitch=cap(pitch+dy*fov*Math.PI/180/Math.max(1,canvas.clientWidth),-1.54,1.54);
      prev={x:e.clientX,y:e.clientY};
    }
    redraw();e.preventDefault();
  };
  const onUp=e=>{
    const down=pointerDown;
    pointers.delete(e.pointerId);
    if(pointers.size===1){const p=[...pointers.values()][0];prev={x:p.x,y:p.y};pointerDown=null;}
    else if(!pointers.size){prev=null;pointerDown=null;}
    if(down&&pointers.size===0&&Math.hypot(e.clientX-down.x,e.clientY-down.y)<8){onPoint(fromClick(e.clientX,e.clientY));}
  };
  const onWheel=e=>{if(!directWheelZoom&&!e.ctrlKey)return;e.preventDefault();if(!e.deltaY)return;fov=cap(fov+Math.sign(e.deltaY)*4,MIN_FOV,MAX_FOV);redraw();};
  canvas.addEventListener('pointerdown',onDown);canvas.addEventListener('pointermove',onMove);
  canvas.addEventListener('pointerup',onUp);canvas.addEventListener('pointercancel',onUp);
  canvas.addEventListener('wheel',onWheel,{passive:false});
  const observer=typeof ResizeObserver==='function'?new ResizeObserver(redraw):null;observer?.observe(root);
  let image=preloadedImage || new Image();

  let ppiContextLost=false;

  let ppiImageProcessing=false;

  // V5F.10.3 - One optional secondary texture in the same context.
  function dropTexture(t){
    const i=ppiGpuResources.findIndex(x=>x.resource===t);
    if(i<0)return;
    ppiGpuResources.splice(i,1);
    gl.deleteTexture(t);
  }

  function cancelNextTexture(ticket){
    if(!staged || (ticket!==undefined && staged.ticket!==ticket))return false;
    const job=staged;
    staged=null;
    job.wake?.();
    if(job.tex)dropTexture(job.tex);
    if((job.view || job.quality) && usable())redraw();
    return true;
  }

  function usable(){
    return ready && !dead && !ppiContextLost && !ppiGpuReleased &&
      !gl.isContextLost();
  }

  // V7.6: one projection for both resolutions, no camera snapshot.
  function blendQuality(ticket,amount){
    if(!progressive || !staged?.done || staged.ticket!==ticket ||
       !usable() || !Number.isFinite(amount))return false;
    staged.quality=cap(amount,0,1);
    redraw();
    return true;
  }
  async function prepareNextTexture(img,flipped=null,quality=false){
    if(editorMode || staged || !usable() || !img?.complete ||
       !img.naturalWidth || !img.naturalHeight)return null;
    const job=staged={ticket:{},tex:null};
    let owned=null;
    try{
      const mobile=mobileTouch || maxPanoramaTexture===4096;
      const limit=Math.min(gl.getParameter(gl.MAX_TEXTURE_SIZE),mobile?4096:8192);
      const factor=Math.min(1,limit/img.naturalWidth,limit/img.naturalHeight);
      const w=Math.max(1,Math.floor(img.naturalWidth*factor));
      const h=Math.max(1,Math.floor(img.naturalHeight*factor));
      job.pixels=w*h;
      const budget=(mobile?64:256)*1024*1024;
      if(!limit || 4*(activePixels+job.pixels)>budget ||
         gl.getParameter(gl.MAX_TEXTURE_IMAGE_UNITS)<2)return null;

      const started=performance.now();
      if(!(progressive && quality) && !ensureBlend())return null;
      // V5F.10.8
      const valid=()=>staged===job && usable() && !document.hidden;
      let src=img;
      const cached=flipped && flipped.width===w && flipped.height===h;
      const before=performance.now();
      if(!cached && typeof img.decode==='function'){
        try{await img.decode();}catch(e){if(!img.naturalWidth)return null;}
      }
      if(!valid())return null;
      const decoded=performance.now();
      if(cached)src=flipped;
      // V7.7: reuse the decoded image for same-size quality upgrades.
      else if(typeof createImageBitmap==='function' && (factor<1 || (!mobile && !quality))){
        try{
          const options={imageOrientation:'flipY'};
          if(factor<1)Object.assign(options,{resizeWidth:w,resizeHeight:h,resizeQuality:'high'});
          owned=await createImageBitmap(img,options);
          if(!valid())return null;
          if(owned.width===w && owned.height===h)src=owned;
        }catch(e){if(!valid())return null;}
      }
      if(src===img && factor<1)return null;
      const bitmap=performance.now();
      const flip=gl.getParameter(gl.UNPACK_FLIP_Y_WEBGL);
      try{
        gl.activeTexture(gl.TEXTURE1);
        job.tex=ppiGpuAllocate(()=>gl.createTexture(),t=>gl.deleteTexture(t),'Panorama B');
        const target=gl.TEXTURE_2D;
        gl.bindTexture(target,job.tex);
        gl.texParameteri(target,gl.TEXTURE_WRAP_S,gl.CLAMP_TO_EDGE);
        gl.texParameteri(target,gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE);
        gl.texParameteri(target,gl.TEXTURE_MIN_FILTER,gl.LINEAR);
        gl.texParameteri(target,gl.TEXTURE_MAG_FILTER,gl.LINEAR);
        gl.texImage2D(target,0,gl.RGBA,w,h,0,gl.RGBA,gl.UNSIGNED_BYTE,null);
      }finally{
        gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL,flip);
        gl.activeTexture(gl.TEXTURE0);
      }
      if(gl.getError()!==gl.NO_ERROR || !usable())return null;
      const strip=document.createElement('canvas');
      const max=Math.min(h,Math.max(1,Math.floor(393216/w)));
      const min=Math.min(max,Math.max(1,Math.floor(65536/w)));
      let rows=Math.min(max,Math.max(min,Math.floor(131072/w)));
      strip.width=w;
      strip.height=rows;
      const ctx=strip.getContext('2d',{willReadFrequently:true});
      if(!ctx)return null;
      let gap=0,last=performance.now(),parts=0,fast=0;
      const alloc=last-bitmap;
      let firstGap=0,peakPart=0,slowFrames=0;
      let draw=0,upload=0,di=0,ui=0;
      try{
        for(let y=0;y<h;){
          await new Promise(resolve=>{
            const frame=requestAnimationFrame(resolve);
            job.wake=()=>{cancelAnimationFrame(frame);resolve();};
          });
          job.wake=null;
          if(staged!==job || !usable() || document.hidden)return null;
          const now=performance.now();
          const interval=now-last;
          if(!parts)firstGap=interval;
          if(interval>34)slowFrames++;
          if(interval>gap){gap=interval;peakPart=parts+1;}
          last=now;
          ++parts;
          const n=Math.min(rows,h-y);
          if(n!==strip.height)strip.height=n;
          const sy=src===img?h-y-n:y;
          ctx.drawImage(src,0,sy,w,n,0,0,w,n);
          const drawn=performance.now();
          if(drawn-now>draw){draw=drawn-now;di=parts;}
          try{
            gl.activeTexture(gl.TEXTURE1);
            gl.bindTexture(gl.TEXTURE_2D,job.tex);
            gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL,src===img);
            gl.texSubImage2D(gl.TEXTURE_2D,0,0,y,gl.RGBA,gl.UNSIGNED_BYTE,strip);
          }finally{
            gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL,flip);
            gl.activeTexture(gl.TEXTURE0);
          }
          const end=performance.now();
          if(end-drawn>upload){upload=end-drawn;ui=parts;}
          y+=n;
          if(end-now>5){
            rows=Math.max(min,Math.floor(rows/2));
            fast=0;
          }else if(end-now<2){
            if(++fast>=6){rows=Math.min(max,rows*2);fast=0;}
          }else fast=0;
        }
      }finally{
        strip.width=strip.height=0;
      }
      if(gl.getError()!==gl.NO_ERROR || !usable())return null;
      const ms=x=>x.toFixed(1)+' ms';
      if(quality)onTexturePhase?.('Detailupload',
        (src===img?'Direktbild':'Bitmap')+' · gesamt '+ms(performance.now()-started)+
        ' · bis Teil 1 '+ms(firstGap)+' · größte Pause vor Teil '+peakPart+
        ' · über 34 ms: '+slowFrames);
      onTexturePhase?.('Textur B',parts+' Teile, '+(src===img?'Bild':'Bitmap')+
        ', Decode '+ms(decoded-before)+', Bitmap '+ms(bitmap-decoded)+
        ', Setup '+ms(before-started+alloc)+', Zeichnen max. '+ms(draw)+' (#'+di+')'+
        ', WebGL max. '+ms(upload)+' (#'+ui+'), Frame-Abstand max. '+ms(gap));
      if(!usable())return null;
      job.done=true;
      return job.ticket;
    }catch(error){
      console.warn('Photo Sphere: Textur B',error);
      return null;
    }finally{
      if(!job.done)cancelNextTexture(job.ticket);
      owned?.close();
    }
  }

  function commitNextTexture(ticket){
    if(!staged?.done || staged.ticket!==ticket || !usable())return false;
    gl.activeTexture(gl.TEXTURE0);
    gl.bindTexture(gl.TEXTURE_2D,staged.tex);
    if(gl.getError()!==gl.NO_ERROR || !usable()){
      gl.bindTexture(gl.TEXTURE_2D,tex);
      cancelNextTexture(ticket);
      return false;
    }
    const previous=tex;
    if(staged.view){
      yaw=staged.view.yaw;
      pitch=staged.view.pitch;
      fov=staged.view.fov;
    }
    tex=staged.tex;
    activePixels=staged.pixels;
    staged=null;
    gl.activeTexture(gl.TEXTURE1);
    gl.bindTexture(gl.TEXTURE_2D,null);
    gl.activeTexture(gl.TEXTURE0);
    dropTexture(previous);
    redraw();
    return true;
  }

  const ppiOnContextLost=()=>{

    if(dead || ppiContextLost)return;

    ppiContextLost=true;

    ready=false;

    if(raf){

      cancelAnimationFrame(raf);

      raf=0;
    }

    observer?.disconnect();

    if(image){

      image.onload=null;
      image.onerror=null;

      if(!preloadedImage){

        image.removeAttribute('src');
      }

      image=null;
    }

    ppiClosePrepared();

    ppiGpuRelease();

    report(
      '3D-Ladefehler: Grafikkontext verloren. Bitte Panorama erneut öffnen.'
    );
  };

  canvas.addEventListener(
    'webglcontextlost',
    ppiOnContextLost
  );
  // The full 120 MP JPEG is valuable in the download cache, but uploading its
  // decoded RGBA data to WebGL can take seconds and hundreds of MiB. Resize the
  // GPU texture to a bounded size asynchronously when supported. The original
  // image is kept untouched and remains reusable by the tour's preload cache.
  image.onload=async()=>{

    if(
      dead ||
      ppiContextLost ||
      ppiImageProcessing ||
      ready ||
      !image
    )return;

    ppiImageProcessing=true;

    const loadingImage=image;

    loadingImage.onload=null;
    loadingImage.onerror=null;
    const started=performance.now();
    let bitmap=null;

    let reduced=null;

    try{
      const max=gl.getParameter(gl.MAX_TEXTURE_SIZE);
      const mobileGpu=window.matchMedia?.('(pointer: coarse)').matches || false;
      const preferred=maxPanoramaTexture===4096||maxPanoramaTexture===8192?maxPanoramaTexture:(mobileGpu?4096:8192);
      const limit=Math.min(max,preferred);
      const factor=Math.min(1,limit/loadingImage.naturalWidth,limit/loadingImage.naturalHeight);
      const targetW=Math.max(1,Math.floor(loadingImage.naturalWidth*factor));
      const targetH=Math.max(1,Math.floor(loadingImage.naturalHeight*factor));
      onTexturePhase?.('Textur vorbereiten',`${loadingImage.naturalWidth}×${loadingImage.naturalHeight} → ${targetW}×${targetH}`);
      let source=loadingImage;
      if(preparedBitmap && preparedBitmap.width===targetW && preparedBitmap.height===targetH){
        bitmap=preparedBitmap;
        preparedBitmap=null;
        source=bitmap;
        onTexturePhase?.('Textur-Cache-Treffer','Verkleinerte Bitmap bereits im Hintergrund vorbereitet');
      }
      if(factor<1 && source===loadingImage){
        // Async image bitmap resizing avoids a large full-resolution canvas
        // allocation on browsers that support resize options (including Firefox).
        if(typeof createImageBitmap==='function'){
          try{
            // Unlike HTMLImageElement/canvas uploads, WebGL ignores
            // UNPACK_FLIP_Y_WEBGL for ImageBitmap uploads. Flip the bitmap
            // during creation to preserve the panorama's correct orientation.
            bitmap=await createImageBitmap(loadingImage,{imageOrientation:'flipY',resizeWidth:targetW,resizeHeight:targetH,resizeQuality:'high'});
            source=bitmap;
          }catch(e){
            console.warn('[Photo Sphere] Bitmap-Resize fehlgeschlagen, Canvas-Fallback:',e);
          }
        }
        if(dead || ppiContextLost)return;

        if(source===loadingImage){
          reduced=document.createElement('canvas');reduced.width=targetW;reduced.height=targetH;
          const ctx=reduced.getContext('2d');if(!ctx)throw new Error('Bild konnte nicht skaliert werden');
          ctx.drawImage(loadingImage,0,0,targetW,targetH);source=reduced;
        }
      }
      if(dead || ppiContextLost)return;
      onTexturePhase?.('Bildverarbeitung',`${Math.round(performance.now()-started)} ms`);
      const uploaded=performance.now();
      gl.bindTexture(gl.TEXTURE_2D,tex);
      // ImageBitmap already contains the vertical flip above; other image
      // sources still rely on WebGL's unpack-time vertical flip.
      gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL,source===bitmap?false:true);
      gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,gl.RGBA,gl.UNSIGNED_BYTE,source);
      if(gl.getError()!==gl.NO_ERROR)throw new Error('Grafiktreiber konnte die JPEG-Textur nicht laden');
      onTexturePhase?.('GPU-Upload',`${Math.round(performance.now()-uploaded)} ms`);
      activePixels=targetW*targetH;
      ready=true;report('360°-Panorama geladen. Zum Platzieren „Wechselpunkt setzen“ auswählen.');redraw();
    }catch(e){

      if(!dead && !ppiContextLost){

        report('3D-Ladefehler: '+e.message);
      }

    }finally{

      try{

        bitmap?.close?.();

      }catch(error){}

      ppiClosePrepared();

      if(reduced){

        reduced.width=0;
        reduced.height=0;
      }

      ppiImageProcessing=false;

      if(image===loadingImage){

        image=null;
      }
    }
  };
  image.onerror=()=>{if(!dead)report('Panorama nicht erreichbar. Bitte Dateizugriff und Nextcloud-Protokoll prüfen.');};
  // A completed neighbour preload can be uploaded to WebGL immediately.
  // Still create the texture here: preloaded images do not keep GPU resources alive.
  if(preloadedImage && image.complete && image.naturalWidth>0) queueMicrotask(()=>image?.onload?.());
  else if(!preloadedImage) image.src=url;
  else if(image.complete) queueMicrotask(()=>image?.onerror?.());
  return {
    ...(editorMode?{}:{planetIntro,blendQuality,motionBlend:true,irisBlend:true,prepareNextTexture,blendNextTexture,commitNextTexture,cancelNextTexture}),
    getView(){return {yaw,pitch,fov};},

    /* PPI PANORAMA SNAPSHOT V4D */

    captureTransitionFrame(){
      if(
        dead ||
        ppiContextLost ||
        !ready ||
        !canvas.isConnected ||
        !canvas.clientWidth ||
        !canvas.clientHeight ||
        gl.isContextLost()
      ){
        return null;
      }

      let snapshot=null;

      try{
        if(raf){
          cancelAnimationFrame(raf);
          raf=0;
        }

        // Draw and copy in the same JavaScript task.
        // No permanent preserveDrawingBuffer required.
        draw(true);

        if(gl.isContextLost() || !canvas.width || !canvas.height){
          return null;
        }

        const limit=mobileTouch?1280:1920;

        const factor=Math.min(
          1,
          limit/Math.max(canvas.width,canvas.height)
        );

        snapshot=document.createElement('canvas');

        snapshot.width=Math.max(
          1,Math.round(canvas.width*factor)
        );

        snapshot.height=Math.max(
          1,Math.round(canvas.height*factor)
        );

        const context=snapshot.getContext(
          '2d',{alpha:false}
        );

        if(!context){
          throw new Error('2D-Momentaufnahme nicht verfügbar');
        }

        context.drawImage(
          canvas,
          0,0,
          snapshot.width,
          snapshot.height
        );

        // Verify that the captured canvas is readable.
        // Do not reject valid dark/night panoramas.
        context.getImageData(0,0,1,1);

        snapshot.setAttribute('aria-hidden','true');

        return snapshot;

      }catch(error){

        if(snapshot){
          snapshot.width=0;
          snapshot.height=0;
        }

        console.warn(
          'Photo Sphere: Panorama-Momentaufnahme',
          error
        );

        return null;
      }
    },

    /* END PPI PANORAMA SNAPSHOT V4D */

    setEditorHighlights(items,draft=false){
      setEditorHighlights(items,draft);
    },

    getSavedStartView(){
      return {
        yaw,
        pitch,
        fov: mobileTouch
          ? mapTourStartFov(
              fov,
              deviceStartRange,
              desktopStartRange
            )
          : fov
      };
    },

    setSavedStartView(view = {}){
      if (!mobileTouch || !Number.isFinite(view?.fov)) {
        this.setStartView(view);
        return;
      }

      this.setStartView({
        ...view,
        fov: mapTourStartFov(
          view.fov,
          desktopStartRange,
          deviceStartRange
        )
      });
    },

    /* PPI PANORAMA START VIEW V1 */
    isReady(){return ready && !dead && !ppiContextLost;},
    setStartView(view = {}){
      const next = view || {};
      yaw = Number.isFinite(next.yaw) ? next.yaw : 0;
      pitch = cap(
        Number.isFinite(next.pitch) ? next.pitch : 0,
        -1.54, 1.54
      );
      fov = cap(
        Number.isFinite(next.fov) ? next.fov : START_FOV,
        MIN_FOV, MAX_FOV
      );
      redraw();
    },
    getZoomLimits(){return {min:MIN_FOV,max:MAX_FOV};},

    getDeviceFovForSavedView(value){
      if(!Number.isFinite(value))return START_FOV;

      const mapped=mobileTouch
        ? mapTourStartFov(
            value,
            desktopStartRange,
            deviceStartRange
          )
        : value;

      return cap(mapped,MIN_FOV,MAX_FOV);
    },
    getDefaultFov(){return START_FOV;},
    adjustCamera(deltaYaw=0,deltaPitch=0,deltaFov=0){
      yaw+=Number.isFinite(deltaYaw)?deltaYaw:0;
      pitch=cap(pitch+(Number.isFinite(deltaPitch)?deltaPitch:0),-1.54,1.54);
      fov=cap(fov+(Number.isFinite(deltaFov)?deltaFov:0),MIN_FOV,MAX_FOV);
      redraw();
    },
    adjustView(deltaYaw=0,deltaPitch=0){yaw+=deltaYaw;pitch=cap(pitch+deltaPitch,-1.54,1.54);redraw();},
    zoomBy(delta){fov=cap(fov+delta,MIN_FOV,MAX_FOV);redraw();},
    setPending(point){pending=point;redraw();},
    setPlacementMode(enabled){
      placementActive=editorMode && !!enabled;
      // No existing marker may swallow a canvas click while selecting a
      // new point. Restore normal navigation immediately after placement.
      for(const button of markers.values())button.style.pointerEvents=placementActive?'none':'auto';
      redraw();
    },
    setView(nextYaw,nextPitch=0){yaw=Number(nextYaw)||0;pitch=cap(Number(nextPitch)||0,-1.5,1.5);redraw();},
    refreshMarkers(){redraw();},
    destroy(){

      /* PPI IDEMPOTENT VIEWER DESTROY V4.15C */

      if(dead)return;

      dead=true;
      ready=false;

      for(const key of ppiQuickDeleteButtons.keys()){

        ppiRemoveQuickDelete(key);
      }

      if(raf){

        cancelAnimationFrame(raf);
        raf=0;
      }

      observer?.disconnect();

      ppiClosePrepared();

      if(image){

        image.onload=null;
        image.onerror=null;

        if(!preloadedImage){

          image.removeAttribute('src');
        }

        image=null;
      }

      canvas.removeEventListener('pointerdown',onDown);
      canvas.removeEventListener('pointermove',onMove);
      canvas.removeEventListener('pointerup',onUp);
      canvas.removeEventListener('pointercancel',onUp);
      canvas.removeEventListener('wheel',onWheel);

      canvas.removeEventListener(
        'webglcontextlost',
        ppiOnContextLost
      );

      pointers.clear();

      pending=null;

      openedPreview=null;

      for(const button of markers.values()){

        button.remove();
      }

      markers.clear();

      for(const entry of editorHighlightMarkers){

        entry.element.remove();
      }

      editorHighlightMarkers=[];

      ppiGpuRelease();

      // Only remove this viewer's own canvas.
      // Never destroy a newer viewer or its loading overlay.

      canvas.remove();

      canvas.width=0;
      canvas.height=0;

      /* END PPI IDEMPOTENT VIEWER DESTROY V4.15C */
    }
  };
}
