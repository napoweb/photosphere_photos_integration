/* Public 360° tour viewer: only token-scoped image routes, no Nextcloud file-manager context. */
(() => {
  'use strict';
  const root = document.getElementById('ppi-public-tour');
  if (!root) return;
  const byId = id => document.getElementById(id);
  const status = byId('ppi-public-message');
  const surface = byId('ppi-public-sphere');
  const nav = byId('ppi-public-nav');
  const tourWatermark = byId('ppi-public-tour-watermark');
  // Match the existing administrator watermark controls used in the Files viewer.
  // Per-tour selection chooses the image; all positioning remains centrally managed.
  const watermarkDefaults = Object.freeze({mode:'panorama',yaw:0,pitchDesktop:40,pitchMobile:56,
    screenX:88,screenY:85,sizeDesktop:196,sizeMobile:108});
  const watermarkOptions = (()=>{
    try {return {...watermarkDefaults,...JSON.parse(root.dataset.watermarkOptions||'{}')}}
    catch {return {...watermarkDefaults}}
  })();
  let tourWatermarkActive=false;
  let watermarkLoaded=false;
  let watermarkIntro=false, watermarkFade=null;

  function revealWatermark(){
    if(!watermarkIntro || introAt===null || !watermarkLoaded)return;
    watermarkIntro=false;
    if(!calm.matches && tourWatermark.animate){
      try{
        watermarkFade=tourWatermark.animate([{opacity:0,offset:0},{offset:1}],{
          delay:500,duration:1500,easing:'ease-in-out',fill:'backwards'
        });
      }catch(e){watermarkFade=null;}
    }
    tourWatermark.style.visibility='';
  }
  const radiansPerDegreeWatermark=Math.PI/180;
  const clampWM=(v,min,max)=>Math.max(min,Math.min(max,v));
  function updateTourWatermark(view) {
    if (!tourWatermarkActive || !watermarkLoaded || !view?.ready) {
      tourWatermark.style.opacity='0';
      return;
    }
    const width=Math.max(1,view.width),height=Math.max(1,view.height);
    revealWatermark();
    if (watermarkOptions.mode==='screen') {
      const x=Number(watermarkOptions.screenX),y=Number(watermarkOptions.screenY);
      tourWatermark.style.left=`${clampWM(Number.isFinite(x)?x:88,0,100)}%`;
      tourWatermark.style.top=`${clampWM(Number.isFinite(y)?y:85,0,100)}%`;
      tourWatermark.style.transform='translate(-50%,-50%)';
      tourWatermark.style.opacity='.94';
      return;
    }
    const yaw=Number(view.yaw),pitch=Number(view.pitch),fov=Number(view.fov);
    const heading=Number(watermarkOptions.yaw);
    const altitude=Number(mobile()?watermarkOptions.pitchMobile:watermarkOptions.pitchDesktop);
    const wmYaw=(Number.isFinite(heading)?heading:0)*radiansPerDegreeWatermark;
    const wmPitch=(Number.isFinite(altitude)?altitude:(mobile()?56:40))*radiansPerDegreeWatermark;
    const direction={x:Math.sin(wmYaw)*Math.cos(wmPitch),y:Math.sin(wmPitch),z:-Math.cos(wmYaw)*Math.cos(wmPitch)};
    const forward={x:Math.sin(yaw)*Math.cos(pitch),y:Math.sin(pitch),z:-Math.cos(yaw)*Math.cos(pitch)};
    const right={x:Math.cos(yaw),y:0,z:Math.sin(yaw)};
    const up={x:-right.z*forward.y,y:right.z*forward.x-right.x*forward.z,z:right.x*forward.y};
    const dz=direction.x*forward.x+direction.y*forward.y+direction.z*forward.z;
    if (dz<=0.05) {tourWatermark.style.opacity='0';return;}
    const dx=direction.x*right.x+direction.y*right.y+direction.z*right.z;
    const dy=direction.x*up.x+direction.y*up.y+direction.z*up.z;
    const tan=Math.tan(fov*Math.PI/360);
    const px=(dx/dz)/tan,py=(dy/dz)*(width/height)/tan;
    if (!Number.isFinite(px)||!Number.isFinite(py)||Math.abs(px)>1.18||Math.abs(py)>1.12) {
      tourWatermark.style.opacity='0';return;
    }
    const edgeFactor=Math.max(Math.max(0,Math.abs(px)-.78)/.4,Math.max(0,Math.abs(py)-.72)/.4);
    const scale=Math.max(.82,1-edgeFactor*.16);
    tourWatermark.style.left=`${(px+1)*.5*width}px`;
    tourWatermark.style.top=`${(1-py)*.5*height}px`;
    tourWatermark.style.transform=`translate(-50%,-50%) scale(${scale.toFixed(3)})`;
    tourWatermark.style.opacity=String(Math.max(0,.94*(1-edgeFactor*.3)));
  }
  function applyTourWatermark(display) {
    tourWatermarkActive=display.watermarkEnabled===true && !!root.dataset.watermarkUrl;
    tourWatermark.hidden=!tourWatermarkActive;
    watermarkLoaded=false;
    if (!tourWatermarkActive) {tourWatermark.removeAttribute('src');return;}
    const size=Number(mobile()?watermarkOptions.sizeMobile:watermarkOptions.sizeDesktop);
    const defaultSize=mobile()?108:196;
    tourWatermark.style.width=`${clampWM(Number.isFinite(size)?size:defaultSize,30,500)}px`;
    tourWatermark.style.left='50%';tourWatermark.style.top='50%';
    tourWatermark.style.opacity='0';
    tourWatermark.onload=()=>{watermarkLoaded=true;if(sphere)updateTourWatermark({...sphere.getView(),width:surface.clientWidth,height:surface.clientHeight,ready:true});};
    tourWatermark.onerror=()=>{watermarkLoaded=false;tourWatermark.hidden=true;};
    tourWatermark.src=root.dataset.watermarkUrl;
  }
  const landing=byId('ppi-public-landing');
  const cover=byId('ppi-public-cover');
  const startButton=byId('ppi-public-start');
  const viewer=byId('ppi-public-tour').querySelector('.ppi-public-view');
  let current = null;
  let sphere = null;
  let messageTimer=0;
  let loaderToken=0;
  let gyroHintTimer=0,gyroHintAnimation=null;
  const setMessage=message=>{
    clearTimeout(messageTimer);
    status.textContent=message;
    if(message && /geladen|Zum Platzieren/.test(message))messageTimer=setTimeout(()=>{status.textContent='';},1100);
  };
  const mobile=()=>matchMedia('(pointer:coarse)').matches;
  const shell=byId('ppi-public-gyro');
  const gyroSwitch=byId('ppi-public-gyro-switch');
  gyroSwitch.setAttribute('aria-pressed','false');
  let gyroEnabled=false,gyroAnchor=null,gyroLastHeading=null,gyroUnwrap=0,gyroAngle=null;
  let gyroTarget=null,gyroFrame=0,gyroLastTime=0;
  const cap=(v,a,b)=>Math.max(a,Math.min(b,v));

  // 0.4.65: gentle tour autorotation, independent of the WebGL renderer.
  // Wait 2 seconds, accelerate smoothly over 4 seconds to 2 degrees/second.
  const autoButton=byId('ppi-public-autorotate');
  const autoMobileButton=byId('ppi-public-mobile-autorotate');
  // PPI DYNAMIC AUTOROTATION V1
  const autoDefaults=Object.freeze({
    mode:'dynamic',
    speed:mobile()?4:3,
    speedDynamic:true,
    speedVariation:mobile()?15:30,
    speedCycle:60,
    up:mobile()?2:3,
    down:mobile()?20:10,
    pitchCycle:60,
    // PPI VERTICAL MOVEMENT SWITCH V1
    pitchEnabled:true,
    zoomEnabled:true,
    zoomIn:5,
    zoomOut:10,
    zoomCycle:45
  });

  /* PPI AUTOROTATION STORAGE V1 */

  const autoRanges=[
    ['speed','Drehgeschwindigkeit',.5,5,.1,'°/s'],
    ['speedVariation','Geschwindigkeitsvariation',0,75,5,'%'],
    ['speedCycle','Geschwindigkeitszyklus',15,120,5,'s'],
    ['up','Neigung nach oben',0,45,1,'°'],
    ['down','Neigung nach unten',0,45,1,'°'],
    ['pitchCycle','Bewegungszyklus',15,120,5,'s'],
    ['zoomIn','Zoom-in',0,25,1,'%'],
    ['zoomOut','Zoom-out',0,25,1,'%'],
    ['zoomCycle','Zoomzyklus',20,120,5,'s']
  ];

  const autoDefaultEnabled =
    !matchMedia('(prefers-reduced-motion: reduce)').matches;

  const autoStorageScope =
    window.location.pathname.match(
      /^(.*?)\/(?:index\.php\/)?apps\/photosphere_photos_integration(?:\/|$)/
    )?.[1] ?? window.OC?.webroot ?? '';

  const autoStorageKey =
    'photosphere_photos_integration:autorotation:v1:' +
    autoStorageScope + ':' +
    (mobile() ? 'mobile' : 'desktop');

  let autoStorageAvailable=true;

  function normalizeAutoPreferences(raw){
    const settings={...autoDefaults};
    const saved=raw?.settings;

    if(['horizontal','free','dynamic'].includes(saved?.mode)){
      settings.mode=saved.mode;
    }

    if(typeof saved?.zoomEnabled==='boolean'){
      settings.zoomEnabled=saved.zoomEnabled;
      settings.pitchEnabled=saved.pitchEnabled;
    }

    if(typeof saved?.speedDynamic==='boolean'){
      settings.speedDynamic=saved.speedDynamic;
    }

    for(const [key,label,min,max,step] of autoRanges){
      const value=saved?.[key];

      if(typeof value!=='number' ||
         !Number.isFinite(value) ||
         value<min || value>max)continue;

      settings[key]=Number(
        (min + Math.round((value-min)/step)*step)
          .toFixed(8)
      );
    }

    return {
      enabled:typeof raw?.enabled==='boolean'
        ? raw.enabled
        : autoDefaultEnabled,
      settings
    };
  }

  function readAutoPreferences(){
    try{
      const raw=window.localStorage.getItem(autoStorageKey);

      return normalizeAutoPreferences(
        raw ? JSON.parse(raw) : null
      );
    }catch(error){
      autoStorageAvailable=false;
      return normalizeAutoPreferences(null);
    }
  }

  function updateAutoStorageNote(){
    const note=autoSettingsPanel?.querySelector('.ppi-auto-note');

    if(!note)return;

    note.textContent=autoStorageAvailable
      ? 'Änderungen werden sofort übernommen und in diesem Browser gespeichert. Sie bleiben auch nach dem Neuladen erhalten.'
      : 'Änderungen werden sofort übernommen. Eine dauerhafte Browserspeicherung ist momentan nicht verfügbar.';
  }

  function saveAutoPreferences(){
    try{
      const data=normalizeAutoPreferences({
        enabled:autoEnabled,
        settings:autoSettings
      });

      window.localStorage.setItem(
        autoStorageKey,
        JSON.stringify(data)
      );

      autoStorageAvailable=true;
    }catch(error){
      autoStorageAvailable=false;
    }

    updateAutoStorageNote();
  }

  const autoSavedPreferences=readAutoPreferences();
  const autoSettings={...autoSavedPreferences.settings};

  /* END PPI AUTOROTATION STORAGE V1 */

  let autoElapsed=0;
  let autoBaseFov=null;

  /* PPI FREE PITCH REFERENCE V7 */

  let freePitchReference=null;
  let freePitchCamera=null;
  let freePitchManualStart=null;

  function resetFreePitchReference(){
    freePitchReference=null;
    freePitchCamera=null;
    freePitchManualStart=null;
  }

  function beginFreePitchInteraction(){

    if(autoSettings.mode!=='free' || !sphere)return;

    if(!Number.isFinite(freePitchManualStart)){

      const pitch=sphere.getView().pitch;

      if(Number.isFinite(pitch)){
        freePitchManualStart=pitch;
      }
    }
  }

  function resolveFreePitchReference(actual){

    if(freePitchCamera!==sphere){

      freePitchCamera=sphere;
      freePitchReference=actual.pitch;
      freePitchManualStart=null;
    }

    if(Number.isFinite(freePitchManualStart)){

      // Only a genuine vertical manual movement
      // changes the stored reference.
      // Clicking or horizontal dragging does not.

      if(Math.abs(actual.pitch-freePitchManualStart)>1e-5){
        freePitchReference=actual.pitch;
      }

      freePitchManualStart=null;
    }

    if(!Number.isFinite(freePitchReference)){
      freePitchReference=actual.pitch;
    }

    return freePitchReference;
  }

  /* END PPI FREE PITCH REFERENCE V7 */
  let autoSettingsPanel=null;
  let autoSettingsTrigger=null;
  let autoPanelOpen=false;

  // PPI MOBILE TOOLBAR V5
  // PPI DYNAMIC AUTOROTATION V1.2

  const toolbarIdleDelay=5000;

  let mobileToolbarIdleTimer=0;
  let autoSettingsIdleTimer=0;

  const toolbarPointers=new Set();
  const autoSettingsPointers=new Set();

  let autoSelectBusy=false;
  let autoSettingsMouseInside=false;

  function clearMobileToolbarIdle(){
    clearTimeout(mobileToolbarIdleTimer);
    mobileToolbarIdleTimer=0;
  }

  function clearAutoSettingsIdle(){
    clearTimeout(autoSettingsIdleTimer);
    autoSettingsIdleTimer=0;
  }

  function castAssistantOpen(){

    const triggers=[
      byId('ppi-public-cast'),
      byId('ppi-public-mobile-cast')
    ];

    return triggers.some(
      button=>button?.getAttribute('aria-expanded')==='true'
    );
  }

  function scheduleMobileToolbarIdle(){

    clearMobileToolbarIdle();

    if(!mobile())return;
    if(shell.hidden)return;
    if(shell.dataset.open!=='true')return;

    if(autoPanelOpen || castAssistantOpen() ||
       toolbarPointers.size)return;

    mobileToolbarIdleTimer=setTimeout(()=>{

      mobileToolbarIdleTimer=0;

      if(!mobile() || shell.hidden)return;
      if(shell.dataset.open!=='true')return;

      if(autoPanelOpen || castAssistantOpen() ||
         toolbarPointers.size)return;

      setGyroPanelOpen(false);

    },toolbarIdleDelay);
  }

  function scheduleAutoSettingsIdle(){

    clearAutoSettingsIdle();

    if(!autoPanelOpen)return;
    if(autoSettingsMouseInside || autoSettingsPointers.size || autoSelectBusy)return;

    autoSettingsIdleTimer=setTimeout(()=>{

      autoSettingsIdleTimer=0;

      if(!autoPanelOpen)return;
      if(autoSettingsMouseInside || autoSettingsPointers.size || autoSelectBusy)return;

      closeAutoSettings(false);

      if(mobile()){
        setGyroPanelOpen(false);
      }

    },toolbarIdleDelay);
  }

  function resetViewerIdleTimers(){

    scheduleMobileToolbarIdle();
    scheduleAutoSettingsIdle();
  }

  // END PPI MOBILE TOOLBAR V5

  const autoDelay=2000;
  const autoRampDuration=4000;
  const manualPointers=new Set();

  let autoEnabled=autoSavedPreferences.enabled;
  let autoReady=false;
  let autoYawCarry=false;

  // PPI HIGHLIGHT AUTOROTATION V9
  let autoHighlightPlan=null;

  const highlightCircle=2*Math.PI;

  // Angular transition range on each side.
  const highlightBlendAngle=75*Math.PI/180;
  const highlightPitchMaxRate=3*Math.PI/180;

  // Shared maximum FOV movement for normal and
  // highlight autorotation, in degrees per second.
  const autoZoomMaxRate=2;

  // PPI DYNAMIC SPEED V1
  let autoSpeedPhase=0;
  let autoSpeedOffset=0;
  let autoTimer=0,autoFrame=0,autoPreviousTime=0,autoRampStart=0;

  function updateAutoButtons(){
    const label=autoEnabled?'Autorotation ausschalten':'Autorotation einschalten';
    autoButton.setAttribute('aria-pressed',String(autoEnabled));
    autoButton.setAttribute('aria-label',label);
    autoButton.title=label+' · Rechtsklick: Einstellungen';
    autoMobileButton.setAttribute('aria-pressed',String(autoEnabled));
    autoMobileButton.setAttribute('aria-label',label);
    autoMobileButton.title=label+' · Gedrückt halten: Einstellungen';
    const activeSwitch=autoSettingsPanel?.querySelector('[data-auto-active]');
    if(activeSwitch)activeSwitch.checked=autoEnabled;

    if(autoSettingsPanel){

      ppiSyncCompactAutoSettings(autoSettingsPanel);
    }
  }


  /* PPI PUBLIC HIGHLIGHT INFO V1 */

  // V5F.12.1 - public panorama entrance
  let introAt=null, pinsPending=false;
  const entrances=new WeakMap();
  const calm=matchMedia('(prefers-reduced-motion: reduce)');

  function stopEntrance(el){
    const a=entrances.get(el);
    if(!a)return;
    entrances.delete(el);
    a.cancel();
  }

  function appear(el,offset,duration){
    stopEntrance(el);
    if(calm.matches || !el.animate || introAt===null)return 0;
    const delay=Math.max(0,introAt+offset-performance.now());
    try{
      const a=el.animate([{opacity:0,offset:0},{offset:1}],{
        duration,delay,fill:'backwards',easing:'ease-in-out'
      });
      entrances.set(el,a);
      el.inert=true;
      const token=loaderToken;
      a.oncancel=a.onfinish=()=>{
        if(entrances.get(el)!==a)return;
        entrances.delete(el);
        if(token===loaderToken && el.dataset.visible!=='false'){
          el.inert=false;
          if(offset===1500)sphere?.refreshMarkers();
        }
      };
      return delay+duration;
    }catch(e){return 0;}
  }

  function musicIcon(button,icon,label){
    const paths={
      play:'M6 3.5L20 12 6 20.5Z',pause:'M5 4h5v16H5z M14 4h5v16h-5z',
      wait:'M2 10h4v4H2z M10 10h4v4h-4z M18 10h4v4h-4z',
      sound:'M3 9h4l6-5v16l-6-5H3z M16 7q5 5 0 10l-1-2q3-3 0-6z M19 4q8 8 0 16l-1-2q6-6 0-12z',
      off:'M3 9h4l6-5v16l-6-5H3z M15 10l1-1 2.5 2.2L21 9l1 1-2.4 2.3L22 15l-1 1-2.5-2.5L16 16l-1-1 2.5-2.7z'
    };
    if(button.dataset.icon!==icon){
      const ns='http://www.w3.org/2000/svg',svg=document.createElementNS(ns,'svg'),path=document.createElementNS(ns,'path');
      svg.setAttribute('viewBox','0 0 24 24');svg.setAttribute('width','22');svg.setAttribute('height','22');
      svg.setAttribute('aria-hidden','true');path.setAttribute('fill','currentColor');path.setAttribute('d',paths[icon]);
      svg.append(path);button.replaceChildren(svg);button.dataset.icon=icon;
    }
    if(label && button.title!==label){button.title=label;button.setAttribute('aria-label',label);}
  }
  let musicPlayer=null;
  function setupMusic(config){
    if(!config?.enabled || !config.tracks?.length || !root.dataset.music)return null;
    const tracks=config.tracks;
    if(!tracks.every(n=>/^own-[a-f0-9]{64}$/.test(n) || ["Golden-Horizon","Mediterranean-Dream","Forest-Whisper","Above-the-Clouds","Modern-Living","Floating-Silence","Geisterstunde"].includes(n)))return null;
    const ui=id=>byId('ps-'+id);
    const toggle=ui('toggle'),options=ui('options'),gain=ui('gain');
    const decks=[new Audio(),new Audio()];
    let current=0,index=0,queue=[],next=-1,volume=config.volume/100;
    let playing=false,manual=false,started=false,entered=false,epoch=0,frame=0,fadeOut=false;
    let pending=false;
    const live=()=>!decks[current].paused && !decks[current].ended && !decks[current].error;
    const report=(event,a=decks[current])=>preloadDebug('Audio V9.5',event+' · '+label()+
      ' · '+Number(a.currentTime).toFixed(1)+' s · '+Math.round(a.volume*100)+' %'+
      (a.muted?' · stumm':'')+' · bereit '+a.readyState+(a.error?' · Fehler '+a.error.code:''));
    const label=()=>config.titles?.[tracks[index]]||tracks[index].replaceAll('-',' ');
    function paint(msg){
      const active=playing && live();
      const action=pending?'Ladevorgang stoppen':active?'Musik pausieren':'Musik abspielen';
      musicIcon(toggle,pending?'wait':active?'pause':'play',action);
      const audible=active && volume>0 && !decks[current].muted;
      ui('slash').style.display=audible?'none':'';
      note.title='Musiksteuerung · '+label()+(audible?'':' · Ton aus');
      note.setAttribute('aria-label',note.title);
      progress();
      toggle.title=action+' · '+label();
      toggle.setAttribute('aria-label',toggle.title);
      ui('title').textContent=msg||label();
      ui('title').setAttribute('aria-live','polite');
    }
    function choose(){
      if(config.mode==='once' && index===tracks.length-1)return -1;
      if(config.mode!=='shuffle')return (index+1)%tracks.length;
      if(!queue.length){
        queue=tracks.map((_,i)=>i);
        for(let i=queue.length-1;i>0;i--){
          const j=Math.floor(Math.random()*(i+1));
          [queue[i],queue[j]]=[queue[j],queue[i]];
        }
        if(queue.length>1 && queue.at(-1)===index)queue.unshift(queue.pop());
      }
      return queue.pop();
    }
    function load(a,i){
      a.preload='auto';
      if(tracks[i].startsWith('own-')){
        const url=new URL(originalImageUrl(0),document.baseURI);
        url.searchParams.set('psMusic',tracks[i]);a.src=url.href;
      }else a.src=root.dataset.music+tracks[i]+'.mp3';
    }
    function silence(){
      ++epoch;cancelAnimationFrame(frame);
      for(const a of decks)a.pause();
      pending=playing=fadeOut=false;paint();
    }
    function ramp(ms,end,done){
      cancelAnimationFrame(frame);
      const a=decks[current],b=decks[1-current],from=a.volume,other=b.volume;
      const t=performance.now();
      function tick(now){
        const x=ms?Math.min(1,Math.max(0,(now-t)/ms)):1;
        a.volume=from*(1-x)+volume*end*x;b.volume=other*(1-x);
        if(x<1)frame=requestAnimationFrame(tick);
        else{b.pause();done?.();}
      }
      tick(t);
    }
    function play(change=false,overlap=false,previous=false){
      const attempt=++epoch;
      cancelAnimationFrame(frame);
      fadeOut=false;
      if(change){
        if(!previous){history.push(index);if(history.length>50)history.shift();}
        const dest=next<0?0:next;
        current=1-current;
        if(next<0 || !decks[current].src)load(decks[current],dest);
        index=dest;next=-1;
        decks[current].currentTime=0;
      }
      const a=decks[current];
      if(a.ended)a.currentTime=0;
      if(a.error)load(a,index);
      if(!overlap)decks[1-current].pause();
      a.muted=false;
      a.volume=config.fade?volume*0.08:volume;
      playing=false;pending=true;paint();
      report('Start angefordert');
      a.play().then(()=>{
        if(epoch!==attempt)return;
        if(!live()){silence();report('Start unterbrochen');return;}
        pending=false;playing=true;paint();report('Gestartet');
        ramp(config.fade?(overlap?1500:2000):0,1,()=>report('Lautstärke erreicht'));
      }).catch(e=>{
        if(attempt!==epoch)return;
        silence();
        report(e.name);
        paint(e.name==='NotAllowedError'?'Musik über ▶ starten':'Musik nicht verfügbar');
      });
    }
    function prepare(){
      if(next!==-1)return;
      next=choose();
      if(next>=0)load(decks[1-current],next);
    }
    decks.forEach(a=>{
      a.addEventListener('pause',()=>{
        if(a!==decks[current] || !a.paused || a.ended || fadeOut || (!playing && !pending))return;
        report('Unterbrochen');silence();
      });
      a.addEventListener('waiting',()=>{
        if(a===decks[current] && playing){pending=true;paint();report('Puffern');}
      });
      a.addEventListener('playing',()=>{
        if(a===decks[current] && playing){pending=false;paint();}
      });
      a.addEventListener('loadedmetadata',()=>{if(a===decks[current])progress();});
      a.addEventListener('timeupdate',()=>{
        if(a===decks[current] && !options.hidden)progress();
        if(!playing || fadeOut || a!==decks[current] || !Number.isFinite(a.duration))return;
        const left=a.duration-a.currentTime;
        if(left<10)prepare();
        if(config.fade && left<=1.55 && next>=0 && decks[1-current].readyState>=3)play(true,true);
      });
      a.addEventListener('ended',()=>{
        if(a!==decks[current] || !playing || fadeOut)return;
        prepare();
        if(next>=0)play(true);
        else{silence();manual=true;index=0;load(a,index);paint();}
      });
      a.addEventListener('error',()=>{
        if(a===decks[current] && a.error){report('Ladefehler');silence();paint('Musik nicht verfügbar');}
      });
    });
    function pause(){
      if(!config.fade || fadeOut || decks[current].paused)return silence();
      ++epoch;fadeOut=true;playing=false;paint();ramp(1000,0,silence);
    }
    toggle.onclick=()=>{manual=true;if(pending)silence();else if(playing && live())pause();else play();};
    ui('next').hidden=tracks.length<2;
    ui('next').onclick=()=>{manual=true;prepare();play(true,playing && config.fade);};
    const note=ui('more'),holder=ui('player'),seek=ui('seek');
    const history=[];
    let idle,animation,drag=null;
    const timecode=t=>Math.floor(t/60)+':'+String(Math.floor(t%60)).padStart(2,'0');
    function progress(){
      const a=decks[current];
      const ready=Number.isFinite(a.duration) && a.duration>0;
      seek.disabled=!ready;
      if(ready)seek.max=a.duration;
      seek.value=a.currentTime||0;
      seek.style.setProperty('--ps-value',(ready?100*seek.value/a.duration:0)+'%');
      ui('time').textContent=timecode(a.currentTime||0);
      ui('end').textContent=ready?timecode(a.duration):'–:––';
      seek.setAttribute('aria-valuetext',ui('time').textContent+' von '+ui('end').textContent);
    }
    function position(){
      const top=holder.getBoundingClientRect().top;
      options.style.setProperty('--ps-height',Math.max(72,top-24)+'px');
    }
    function reset(){
      clearTimeout(idle);
      if(!options.hidden && drag===null)idle=setTimeout(()=>openPanel(false),5000);
    }
    function openPanel(open){
      clearTimeout(idle);
      animation?.cancel();
      note.setAttribute('aria-expanded',String(open));
      if(open){
        options.hidden=false;position();progress();reset();
      }else{
        drag=null;
        if(options.contains(document.activeElement))note.focus({preventScroll:true});
      }
      options.inert=!open;
      if(!options.animate || matchMedia('(prefers-reduced-motion: reduce)').matches){
        options.hidden=!open;return;
      }
      animation=options.animate([{opacity:0,translate:'0 6px'},{opacity:1,translate:'0 0'}],
        {duration:160,direction:open?'normal':'reverse',easing:'ease-out'});
      animation.onfinish=()=>{if(note.getAttribute('aria-expanded')==='false')options.hidden=true;};
    }
    note.onclick=()=>openPanel(note.getAttribute('aria-expanded')!=='true');
    for(const ev of ['click','input','keydown','focusin','wheel','pointermove'])options.addEventListener(ev,reset);
    document.addEventListener('pointerdown',ev=>{
      if(options.hidden)return;
      if(options.contains(ev.target)){drag=ev.pointerId;reset();}
      else if(!note.contains(ev.target))openPanel(false);
    },true);
    for(const ev of ['pointerup','pointercancel'])window.addEventListener(ev,e=>{
      if(e.pointerId===drag){drag=null;reset();}
    },true);
    window.addEventListener('blur',()=>{drag=null;reset();});
    window.addEventListener('resize',()=>{if(!options.hidden)position();});
    document.addEventListener('keydown',e=>{
      if(!options.hidden && e.key==='Escape'){openPanel(false);e.stopPropagation();}
    },true);
    document.addEventListener('focusin',e=>{
      if(!options.hidden && !holder.contains(e.target))openPanel(false);
    });
    seek.oninput=()=>{
      if(!seek.disabled)decks[current].currentTime=Number(seek.value);
      progress();
    };
    ui('prev').hidden=tracks.length<2;
    ui('prev').onclick=()=>{
      manual=true;
      next=history.pop()??((index+tracks.length-1)%tracks.length);
      queue=[];load(decks[1-current],next);
      play(true,playing && config.fade,true);
    };
    const level=ui('level');
    gain.setAttribute('aria-label','Lautstärke');
    function showLevel(){gain.style.setProperty('--ps-value',Math.round(volume*100)+'%');level.textContent=Math.round(volume*100)+' %';}
    gain.value=config.volume;showLevel();
    gain.oninput=()=>{volume=Number(gain.value)/100;decks[current].volume=volume;showLevel();paint();};
    holder.hidden=true;
    window.addEventListener('pagehide',silence);
    const home=byId('ppi-public-return-home');
    home?.addEventListener('click',e=>{
      if(!playing || !config.fade || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || home.target==='_blank')return;
      e.preventDefault();pause();setTimeout(()=>location.assign(home.href),1010);
    });
    load(decks[0],0);paint();

    return {
      start(){
        started=true;

        report('Tourstart');
        if(!manual && ['cover','start'].includes(config.start) && (!playing || !live() || decks[current].muted)){
          play();
        }
      },
      mount(){
        const bar=byId('ppi-glass-player');
        if(!bar){
          const base=byId('ppi-public-bottom');
          base.style.flexDirection='column';
          base.style.alignItems='center';
          holder.classList.add('ps-alone');
          nav.before(holder);
        }
        holder.hidden=false;
      },
      enter(){
        if(!started || entered)return;
        entered=true;
        if(!manual && !pending && !playing && config.start==='intro')play();
      }
    };
  }
  function beginEntrance(token){
    if(token!==loaderToken || introAt!==null || !autoReady || startZoom)return;
    if(surface.querySelector('.ppi-sphere-loading')){
      requestAnimationFrame(()=>beginEntrance(token));
      return;
    }
    introAt=performance.now();
    musicPlayer?.enter();
    revealWatermark();
    pinsPending=true;
    sphere?.refreshMarkers();
  }

  let ppiInfoKey=null;
  let ppiInfoIndex=-1;
  let ppiInfoLastTime=-Infinity;

  function ppiSelectHighlightInformation(
    items,view,previous=-1
  ){

    if(!Array.isArray(items) ||
       !Number.isFinite(view?.yaw) ||
       !Number.isFinite(view?.pitch))return null;

    let best=null;

    for(
      let index=0;
      index<Math.min(items.length,20);
      index++
    ){

      const item=items[index];

      if(!Number.isFinite(item?.yaw) ||
         !Number.isFinite(item?.pitch) ||
         !Number.isFinite(item?.fov) ||
         Math.abs(item.yaw)>Math.PI ||
         Math.abs(item.pitch)>1.54 ||
         item.fov<=0 ||
         item.fov>=180)continue;

      const distance=Math.abs(
        Math.atan2(
          Math.sin(item.yaw-view.yaw),
          Math.cos(item.yaw-view.yaw)
        )
      );

      const pitchDistance=
        Math.abs(item.pitch-view.pitch);

      if(!best ||
         distance<best.distance-1e-8 ||
         (
           Math.abs(distance-best.distance)<=1e-8 &&
           pitchDistance<best.pitchDistance
         )){

        best={
          item,index,distance,pitchDistance
        };
      }
    }

    if(!best ||
       best.distance>
         (best.index===previous?17:15)*Math.PI/180){

      return null;
    }

    return best;
  }


  /* PPI CINEMATIC INFO V1 */

  let ppiReadState=null;
  let ppiReadFrameId=0;
  let ppiReadFactor=1;
  let ppiReadLastCheck=-Infinity;
  let ppiReadNextTime=0;
  let ppiReadFailedToken=null;

  const ppiReadSeen=new Set();

  /* PPI CINEMATIC INFO V1.2 */

  function ppiReadDuration(text){

    const length=Array.from(text).length;

    return 1000*Math.max(
      5,Math.ceil(length/20)+1
    );
  }

  /* PPI CINEMATIC MOTION V1.1 */

  const ppiReadSlowFactor=.35;
  /* PPI CINEMATIC SOFT BRAKING V9 */

  const ppiReadBrakeSeconds=6;

  /* END PPI CINEMATIC SOFT BRAKING V9 */
  const ppiReadAccelerateSeconds=5;
  const ppiReadEarlyReleaseSeconds=4;

  let ppiReadMotionFrom=1;
  let ppiReadMotionTarget=1;
  let ppiReadMotionElapsed=0;
  let ppiReadMotionDuration=0;

  function ppiReadSmoothStep(value){

    const t=Math.max(0,Math.min(1,value));

    return t*t*t*(t*(t*6-15)+10);
  }

  function ppiReadMotionPlan(state){

    if(!state){

      return {
        target:1,
        seconds:ppiReadAccelerateSeconds
      };
    }

    if(state.paused){

      return {
        target:0,
        seconds:.8
      };
    }

    const duration=Number.isFinite(state.duration)
      ? state.duration/1000 : 5;

    const remaining=Number.isFinite(state.remaining)
      ? state.remaining/1000 : duration;

    // Preserve a slow reading phase for short texts.

    // Gradually reduce rotation speed.
    // Short descriptions receive a softer transition.

    const brake=Math.min(
      ppiReadBrakeSeconds,
      duration*.50
    );

    const earlyRelease=Math.min(
      ppiReadEarlyReleaseSeconds,
      duration*.30
    );

    if(remaining<=earlyRelease){

      return {
        target:1,
        seconds:ppiReadAccelerateSeconds
      };
    }

    return {
      target:ppiReadSlowFactor,
      seconds:brake
    };
  }

  function ppiReadMotionDt(dt){

    const step=Number.isFinite(dt)
      ? Math.max(0,Math.min(.1,dt))
      : 0;

    // Synchronize after a panorama reset.

    if(ppiReadFactor===1 &&
       !ppiReadState &&
       ppiReadMotionTarget!==1){

      ppiReadMotionFrom=1;
      ppiReadMotionTarget=1;
      ppiReadMotionElapsed=0;
      ppiReadMotionDuration=0;
    }

    const plan=ppiReadMotionPlan(ppiReadState);

    // Every new transition starts at the current
    // speed, avoiding visible speed jumps.

    if(plan.target!==ppiReadMotionTarget){

      ppiReadMotionFrom=ppiReadFactor;
      ppiReadMotionTarget=plan.target;
      ppiReadMotionElapsed=0;

      ppiReadMotionDuration=Math.max(
        .1,plan.seconds
      );
    }

    if(ppiReadMotionDuration>0){

      ppiReadMotionElapsed=Math.min(
        ppiReadMotionDuration,
        ppiReadMotionElapsed+step
      );

      const progress=ppiReadSmoothStep(
        ppiReadMotionElapsed/
        ppiReadMotionDuration
      );

      ppiReadFactor=ppiReadMotionFrom+
        (ppiReadMotionTarget-
         ppiReadMotionFrom)*progress;

      if(ppiReadMotionElapsed>=
         ppiReadMotionDuration){

        ppiReadFactor=ppiReadMotionTarget;
        ppiReadMotionDuration=0;
      }

    }else{

      ppiReadFactor=ppiReadMotionTarget;
    }

    ppiReadFactor=Math.max(
      0,Math.min(1,ppiReadFactor)
    );

    return step*ppiReadFactor;
  }

  /* END PPI CINEMATIC MOTION V1.1 */

  function wrapDescription(el){
    if(!el)return;
    const css=el.style;
    css.setProperty('box-sizing','border-box','important');
    css.setProperty('min-width','0','important');
    css.setProperty('max-width','100%','important');
    css.setProperty('white-space','pre-wrap','important');
    css.setProperty('overflow-wrap','anywhere','important');
    css.setProperty('overflow-x','hidden','important');
    css.setProperty('overflow-y','auto','important');
  }

  function ppiReadPosition(){

    const panel=byId('ppi-cinematic-info');

    if(!panel || !ppiReadState)return;

    const area=viewer.getBoundingClientRect();

    const navVisible=
      !nav.hidden &&
      nav.offsetHeight>0 &&
      getComputedStyle(nav).visibility!=='hidden';

    const dock=byId('ppi-glass-player');

    const bottom=dock
      ? Math.max(
          16,
          area.bottom-dock.getBoundingClientRect().top+8
        )
      : navVisible
      ? Math.max(
          16,
          area.bottom-nav.getBoundingClientRect().top+8
        )
      : 16;

    panel.style.setProperty(
      '--ppi-read-bottom',bottom+'px'
    );

    panel.style.setProperty(
      '--ppi-read-available',
      Math.max(100,area.height-bottom-70)+'px'
    );

    const bottomBar=byId('ppi-public-bottom');

    root.style.setProperty(
      '--ppi-read-lift',
      Math.max(
        0,panel.offsetHeight-
        (bottomBar?.offsetHeight||0)+8
      )+'px'
    );
  }

  function ppiReadHide(immediate=false){

    cancelAnimationFrame(ppiReadFrameId);

    ppiReadFrameId=0;
    ppiReadState=null;
    stopEntrance(byId("ppi-cinematic-info"));

    const panel=byId('ppi-cinematic-info');

    if(!panel)return;

    if(panel.contains(document.activeElement)){
      surface.focus({preventScroll:true});
    }

    panel.dataset.immediate=String(immediate);
    panel.dataset.visible='false';

    panel.inert=true;
    panel.setAttribute('aria-hidden','true');

    root.dataset.ppiReading='false';
    root.style.removeProperty('--ppi-read-lift');

    ppiReadNextTime=performance.now()+800;
  }

  function ppiReadReset(){

    ppiReadHide(true);

    ppiReadSeen.clear();

    ppiReadFactor=1;

    ppiReadMotionFrom=1;
    ppiReadMotionTarget=1;
    ppiReadMotionElapsed=0;
    ppiReadMotionDuration=0;
    ppiReadLastCheck=-Infinity;
    ppiReadNextTime=0;
    ppiReadFailedToken=null;
  }

  function ppiReadSchedule(){

    if(ppiReadState &&
       !ppiReadFrameId &&
       !document.hidden){

      ppiReadFrameId=
        requestAnimationFrame(ppiReadTick);
    }
  }

  function ppiReadTick(time){

    ppiReadFrameId=0;

    const state=ppiReadState;

    if(!state)return;

    if(state.token!==loaderToken ||
       display.showHighlights===false ||
       !autoReady ||
       viewer.hidden ||
       surface.hidden){

      ppiReadHide(true);
      return;
    }

    if(document.hidden){
      state.previous=null;
      return;
    }

    const dt=state.previous===null
      ? 0
      : Math.min(
          250,Math.max(0,time-state.previous)
        );

    state.previous=time;

    if(!state.paused){

      if(state.fadeRemaining>0 || entrances.has(byId("ppi-cinematic-info"))){

        state.fadeRemaining=Math.max(
          0,state.fadeRemaining-dt
        );

      }else{

        state.remaining=Math.max(
          0,state.remaining-dt
        );
      }
    }

    byId('ppi-cinematic-info-progress')
      .style.transform=
        `scaleX(${state.remaining/state.duration})`;

    if(state.remaining<=0){

      // Only a completed reading session counts as read.
      if(ppiReadState===state &&
         state.token===loaderToken){
        ppiReadSeen.add(state.index);
        ppiReadHide();
      }

      return;
    }

    ppiReadSchedule();
  }

  function ppiReadTogglePause(){

    const state=ppiReadState;

    if(!state)return;

    state.paused=!state.paused;
    state.previous=null;

    const button=byId('ppi-cinematic-info-pause');

    button.textContent=state.paused?'▶':'Ⅱ';

    button.setAttribute(
      'aria-pressed',String(state.paused)
    );

    button.setAttribute(
      'aria-label',
      state.paused
        ? 'Lesezeit fortsetzen'
        : 'Lesezeit anhalten'
    );

    button.title=button.getAttribute('aria-label');

    ppiReadSchedule();
  }

  function ppiReadShow(item,index){

    // Never replace an active reading session.
    // Also respect the existing fade-out interval.
    if(ppiReadState ||
       ppiReadSeen.has(index) ||
       performance.now()<ppiReadNextTime)return;

    const panel=byId('ppi-cinematic-info');

    if(!panel)return;

    const text=typeof item.description==='string'
      ? item.description.trim()
      : '';

    if(!text)return;

    const name=typeof item.name==='string' &&
      item.name.trim()
        ? item.name
        : 'Highlight '+(index+1);

    const duration=ppiReadDuration(text);

    timed?.interruptCountdown();
    ppiReadState={
      token:loaderToken,
      index,
      duration,
      remaining:duration,
      fadeRemaining:750,
      previous:null,
      paused:false
    };


    byId('ppi-cinematic-info-title')
      .textContent=name;

    const body=byId('ppi-cinematic-info-text');

    wrapDescription(body);
    body.textContent=text;
    body.scrollTop=0;

    byId('ppi-cinematic-info-progress')
      .style.transform='scaleX(1)';

    const pause=byId('ppi-cinematic-info-pause');

    pause.textContent='Ⅱ';

    pause.setAttribute('aria-pressed','false');
    pause.setAttribute(
      'aria-label','Lesezeit anhalten'
    );

    pause.title='Lesezeit anhalten';

    panel.dataset.immediate='false';
    panel.inert=false;
    panel.setAttribute('aria-hidden','false');

    panel.dataset.visible='true';

    ppiReadState.fadeRemaining=appear(panel,2000,1500);
    root.dataset.ppiReading='true';

    ppiReadPosition();
    ppiReadSchedule();
  }

  /* PPI HIGHLIGHT DESCRIPTION SYNC V8 */

  function ppiDescriptionHighlightVisible(
    item,index,view,active=false
  ){

    if(!view?.ready ||
       !autoReady ||
       startZoom ||
       viewer.hidden ||
       surface.hidden ||
       document.hidden ||
       display.showHighlights===false ||
       !ppiHighlightIsVisible(item))return false;

    const point=ppiAnchorProject(item,view);

    if(!point)return false;

    const style=ppiIndividualHighlightStyle(item);

    // Non-anchored designs retain their own presentation.
    // The projected position must be inside the viewport.

    if(!ppiIsAnchoredStyle(style)){
      return true;
    }

    // Anchored information boards and town signs must
    // actually exist and have completed their layout.

    const state=ppiAnchorStates.get(index);

    if(!state ||
       state.token!==loaderToken ||
       state.fresh ||
       !state.n?.label?.isConnected ||
       state.n.layer.dataset.visible!=='true'){
      return false;
    }

    const layerStyle=getComputedStyle(state.n.layer);
    const labelStyle=getComputedStyle(state.n.label);

    if(layerStyle.display==='none' ||
       layerStyle.visibility==='hidden' ||
       labelStyle.display==='none' ||
       labelStyle.visibility==='hidden'){
      return false;
    }

    const opacity=
      Number(layerStyle.opacity)*
      Number(labelStyle.opacity);

    if(opacity<(active?.35:.50))return false;

    const rect=state.n.label.getBoundingClientRect();
    const area=surface.getBoundingClientRect();

    if(rect.width<=0 ||
       rect.height<=0 ||
       area.width<=0 ||
       area.height<=0)return false;

    const visibleWidth=Math.max(
      0,
      Math.min(rect.right,area.right)-
      Math.max(rect.left,area.left)
    );

    const visibleHeight=Math.max(
      0,
      Math.min(rect.bottom,area.bottom)-
      Math.max(rect.top,area.top)
    );

    const fraction=
      visibleWidth*visibleHeight/
      (rect.width*rect.height);

    // Hysteresis:
    // 50% to enter, 40% to remain visible.

    return fraction>=(active?.40:.50);
  }

  /* END PPI HIGHLIGHT DESCRIPTION SYNC V8 */

  function ppiReadObserve(view){
    if(timed?.noRead())return;
    if(timed?.leaving())return;

    /* PPI HIGHLIGHT READING LIFECYCLE V2 */

    // Visibility controls admission, not reading duration.
    // Never interrupt an active description because its
    // associated highlight leaves the visible area.

    if(ppiReadState)return;

    /* END PPI HIGHLIGHT READING LIFECYCLE V2 */

    if(
       !view?.ready ||
       !autoReady ||
       startZoom ||
       viewer.hidden ||
       surface.hidden ||
       document.hidden ||
       display.showHighlights===false)return;

    const time=performance.now();

    if(time<ppiReadNextTime ||
       time-ppiReadLastCheck<80)return;

    ppiReadLastCheck=time;

    const image=tour?.images?.find(
      item=>Number(item.id)===Number(current)
    );

    const items=Array.isArray(image?.highlights)
      ? image.highlights.slice(0,20)
      : [];

    let best=null;

    for(let index=0;index<items.length;index++){

      const item=items[index];

      if(ppiReadSeen.has(index) ||
         !ppiHighlightIsVisible(item) ||
         typeof item.description!=='string' ||
         !item.description.trim())continue;

      const point=ppiAnchorProject(item,view);

      if(!point)continue;

      if(!ppiDescriptionHighlightVisible(
        item,index,view,false
      ))continue;

      /* PPI CINEMATIC INFO VERTICAL VISIBILITY V1 */

      // Highlights excluded from automatic camera guidance
      // may still display their descriptions when visible.
      // Ignore vertical distance for these highlights.

      const activationDistance=
        item.cameraEnabled===false
          ? point.distance
          : point.score;

      if(activationDistance>15*Math.PI/180)continue;

      /* END PPI CINEMATIC INFO VERTICAL VISIBILITY V1 */

      if(!best || point.score<best.score){

        best={item,index,score:point.score};
      }
    }

    if(best){
      ppiReadShow(best.item,best.index);
    }
  }

  /* END PPI CINEMATIC INFO V1 */

  function ppiHighlightInfoSetOpen(open){

    const button=byId('ppi-public-highlight-info-button');
    const card=byId('ppi-public-highlight-info-card');

    if(!button || !card)return;

    open=Boolean(open) && !button.disabled;

    if(open)timed?.interruptCountdown();
    card.hidden=!open;

    button.setAttribute(
      'aria-expanded',String(Boolean(open))
    );
  }

  function ppiHighlightInfoHide(){

    const panel=byId('ppi-public-highlight-info');

    stopEntrance(panel);
    ppiInfoKey=null;
    ppiInfoIndex=-1;

    if(!panel ||
       panel.dataset.visible!=='true')return;

    if(panel.contains(document.activeElement)){

      surface.focus({
        preventScroll:true
      });
    }

    panel.dataset.visible='false';
    panel.inert=true;
    panel.setAttribute('aria-hidden','true');
  }

  function ppiHighlightInfoBind(panel){

    if(panel.dataset.initialized==='true')return;

    panel.dataset.initialized='true';

    const button=byId('ppi-public-highlight-info-button');
    const close=byId('ppi-public-highlight-info-close');

    button.addEventListener('click',()=>{

      const open=
        button.getAttribute('aria-expanded')!=='true';

      ppiHighlightInfoSetOpen(open);
    });

    close.addEventListener('click',()=>{

      ppiHighlightInfoSetOpen(false);

      button.focus({
        preventScroll:true
      });
    });

    panel.addEventListener('keydown',event=>{

      if(event.key!=='Escape')return;

      event.preventDefault();
      event.stopPropagation();

      ppiHighlightInfoSetOpen(false);

      button.focus({
        preventScroll:true
      });
    });
  }


  /* PPI HIGHLIGHT VISIBILITY V3.2 */

  function ppiHighlightIsVisible(item){
    return Boolean(item)&&item.visible!==false;
  }

  function ppiSelectVisibleHighlightInformation(
    items,view,previous=-1,manualView=false
  ){

    if(!Array.isArray(items))return null;

    const visible=[];
    const indices=[];

    for(let i=0;i<Math.min(20,items.length);i++){

      if(!ppiHighlightIsVisible(items[i]) ||
         ppiIsAnchoredStyle(
           ppiIndividualHighlightStyle(items[i])
         ))continue;

      const item=items[i];

      const area=surface.getBoundingClientRect();

      const projectionView={
        ...view,
        width:area.width,
        height:area.height
      };

      if(!ppiAnchorProject(
        item,projectionView
      ))continue;

      visible.push(item);
      indices.push(i);
    }

    if(!visible.length)return null;

    if(manualView){
      const k=indices.includes(previous)?indices.indexOf(previous):0;
      return {item:visible[k],index:indices[k]};
    }
    const selected=ppiSelectHighlightInformation(
      visible,view,indices.indexOf(previous)
    );

    if(!selected)return null;

    return {
      ...selected,
      index:indices[selected.index]
    };
  }

  function ppiHighlightInfoUpdate(time,plan,manualView=false){
    if(timed?.omit())return;
    if(introAt===null)return;
    if(timed?.leaving())return;
    if(display.showHighlights===false ||
       !sphere ||
       (!autoEnabled && !manualView) ||
       !autoReady ||
       document.hidden ||
       startZoom){

      ppiHighlightInfoHide();
      return;
    }

    // UI updates at most every 80 ms.
    // No additional camera animation loop.

    if(time-ppiInfoLastTime<80)return;

    ppiInfoLastTime=time;

    const image=tour?.images?.find(
      item=>Number(item.id)===Number(current)
    );

    const selected=ppiSelectVisibleHighlightInformation(
      image?.highlights,
      sphere.getView(),
      ppiInfoIndex,manualView
    );

    if(!selected){

      if(ppiInfoIndex>=0 && timed?.slowFade()){
        const box=byId('ppi-public-highlight-info');
        if(box)box.style.transition=
          'opacity 1s ease-in-out, transform 1s ease-in-out, visibility 0s linear 1s';
      }
      ppiHighlightInfoHide();
      return;
    }

    const panel=byId('ppi-public-highlight-info');

    if(!panel)return;

    const key=loaderToken+':'+selected.index;

    if(ppiInfoKey===key)return;

    ppiHighlightInfoBind(panel);

    if(timed?.usesHighlights)panel.style.removeProperty('transition');
    ppiInfoKey=key;
    ppiInfoIndex=selected.index;

    const item=selected.item;

    panel.dataset.highlightStyle=
      ppiIndividualHighlightStyle(item);

    const name=typeof item.name==='string' &&
               item.name.trim()
      ? item.name
      : 'Highlight '+(selected.index+1);

    // All user-provided strings are plain text.
    // Never use innerHTML for descriptions or names.

    byId('ppi-public-highlight-info-name')
      .textContent=name;

    byId('ppi-public-highlight-info-title')
      .textContent=name;

    // PPI PUBLIC HIGHLIGHT INFO V1.1
    const description=
      typeof item.description==='string'
        ? item.description.trim()
        : '';

    const hasDescription=Boolean(description);

    const button=byId(
      'ppi-public-highlight-info-button'
    );

    const card=byId(
      'ppi-public-highlight-info-card'
    );

    if(card.contains(document.activeElement) ||
       (!hasDescription &&
        document.activeElement===button)){

      surface.focus({preventScroll:true});
    }

    panel.dataset.hasDescription=
      String(hasDescription);

    button.disabled=!hasDescription;

    const infoText=byId('ppi-public-highlight-info-text');
    wrapDescription(infoText);
    infoText.textContent=description;

    ppiHighlightInfoSetOpen(false);

    panel.inert=false;
    panel.setAttribute('aria-hidden','false');

    panel.dataset.visible='true';
    appear(panel,1500,2000);
  }

  /* END PPI PUBLIC HIGHLIGHT INFO V1 */

  function stopAutoRotation(){
    if(ppiTransitionState?.panFrame){
      cancelAnimationFrame(ppiTransitionState.panFrame);
      ppiTransitionState.panFrame=0;
    }

    ppiHighlightInfoHide();
    ppiInfoLastTime=-Infinity;
    autoHighlightPlan=null;

    if(autoTimer)clearTimeout(autoTimer);
    if(autoFrame)cancelAnimationFrame(autoFrame);
    autoTimer=0;
    autoFrame=0;
    autoPreviousTime=0;
    autoRampStart=0;
    autoYawCarry=false;
    planetLanding=null;
    autoSpeedPhase=0;
    autoSpeedOffset=0;
  }


  /* PPI PANORAMA START ZOOM V1 */

  const startZoomDelay = 600;
  // PPI PANORAMA START ZOOM V3
  // PPI PANORAMA START ZOOM V4
  const startZoomDuration = 8500;

  // PPI VERTICAL CENTER V1
  // Fixed vertical reference in radians.
  const standardPitch = 0;
  const startZoomYawRamp = 3500;

  let startZoom = null;
  let planetLanding=null, planetQuietUntil=0;

  function cancelStartZoom(resume = false) {
    const state = startZoom;

    if (!state) return;

    startZoom = null;
    if(state.planet)state.camera.planetIntro(1,0);
    beginEntrance(state.token);

    if (state.frame) {
      cancelAnimationFrame(state.frame);
    }

    if (resume &&
        state.token === loaderToken &&
        state.camera === sphere &&
        autoReady) {
      autoBaseFov = null;
      scheduleAutoRotation();
    }
  }

  function prepareStartZoom(camera, veil, token, planet=false) {
    cancelStartZoom(false);
    if(timed?.passing())return;

    // Respect accessibility preferences.
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }

    const initialView = camera.getView();
    const from = initialView.fov;
    const to = camera.getDefaultFov();

    const pitchFrom = initialView.pitch;
    const pitchTo = autoEnabled &&
      autoSettings.mode==='free'
        ? pitchFrom
        : standardPitch;

    if (!Number.isFinite(from) ||
        !Number.isFinite(to) ||
        !Number.isFinite(pitchFrom)) {
      return;
    }

    if (!planet && Math.abs(from - to) < .05 &&
        Math.abs(pitchFrom - pitchTo) < 1e-6) {
      return;
    }

    const spin=planet?cap(Number(display.planetTurn)||0,0,360)*Math.PI/180:0;
    if(planet){
      // V6.13: preserve heading, land directly at the normal zoom endpoint.
      camera.setStartView({yaw:initialView.yaw,pitch:pitchTo,fov:to});
      camera.planetIntro(0,spin);
    }
    startZoom = {
      planet,spin,flight:cap(Number(display.planetSeconds)||6,3,15)*1000,
      camera,
      veil,
      token,
      from,
      to,
      pitchFrom,
      pitchTo,
      expected: camera.getView(),
      elapsed: 0,
      previousMotionMs: 0,
      previousYawRate: 0,
      waiting: 0,
      previousTime: null,
      frame: 0
    };

    stopAutoRotation();
  }

  function runStartZoom() {
    const state = startZoom;

    if (!state || state.frame) return;

    state.frame = requestAnimationFrame(startZoomTick);
  }

  function startZoomTick(time) {
    const state = startZoom;

    if (!state) return;

    state.frame = 0;

    if (state.token !== loaderToken ||
        state.camera !== sphere ||
        !autoReady) {
      cancelStartZoom(false);
      return;
    }

    if (gyroEnabled ||
        manualPointers.size ||
        pressed.size ||
        zoomPressed.size ||
        matchMedia('(prefers-reduced-motion: reduce)').matches) {
      cancelStartZoom(true);
      return;
    }

    // Pause without a time jump in hidden browser tabs.
    if (document.hidden) {
      state.previousTime = null;
      runStartZoom();
      return;
    }

    const dt = state.previousTime === null
      ? 0
      : Math.min(50, Math.max(0, time - state.previousTime));

    if(state.planet && state.elapsed>0 && state.previousTime!==null)
      state.maxGap=Math.max(state.maxGap||0,time-state.previousTime);
    state.previousTime = time;

    const view = state.camera.getView();

    // Any external camera change cancels the animation.
    if (['yaw','pitch','fov'].some(
        key => Math.abs(view[key] - state.expected[key]) > 1e-6
    )) {
      cancelStartZoom(true);
      return;
    }

    const flow=state.flowRate && autoEnabled ? state.flowRate*dt/1000 : 0;
    function waitForZoom(){
      if(flow){
        state.camera.adjustCamera(flow,0,0);
        state.expected=state.camera.getView();
      }
      runStartZoom();
    }

    // Do not animate behind the panorama loading overlay.
    if (state.veil?.isConnected) {
      const style = getComputedStyle(state.veil);

      if (style.display !== 'none' &&
          style.visibility !== 'hidden' &&
          Number(style.opacity) > .02) {

        state.waiting += dt;

        // Safety fallback for an unexpectedly stuck loader.
        if (state.waiting > 6000) {
          cancelStartZoom(true);
          return;
        }

        waitForZoom();
        return;
      }
    }

    state.elapsed += dt;
    if(startClick!==null && (state.planet || state.elapsed>=startZoomDelay)){
      preloadDebug('Klick bis Animation',Math.round(performance.now()-startClick)+' ms');
      startClick=null;
    }

    if(state.planet){
      const u=cap(state.elapsed/state.flight,0,1);
      const endRate=autoEnabled?getAutoSpeedRange().base*Math.PI/180:0;
      const tail=Math.min(2*state.spin,endRate*state.flight/1000);
      if(u===1){
        planetQuietUntil=performance.now()+750;
        preloadDebug('Little Planet','Flug max. Frame-Abstand '+Math.round(state.maxGap||0)+' ms');
      }
      // V6.11: approach the saved view with a continuous vertical speed.
      const lift=autoEnabled && autoSettings.mode!=='free' && view.pitch<0
        ? Math.min(highlightPitchMaxRate,-view.pitch/2.5,(view.pitch+Math.PI/2)/1.2)
        : 0;
      const left=Math.max(0,state.flight-state.elapsed)/1000;
      const t=cap(1-left/1.2,0,1);
      if(u<1)state.camera.planetIntro(u,state.spin,tail,-lift*left*t*t*(3-2*t));
      if(u<1){runStartZoom();return;}
      autoBaseFov=view.fov;
      cancelStartZoom(false);
      if(autoEnabled){
        autoElapsed=0;
        autoYawCarry=tail>0 || lift>0;
        const rate=tail*1000/state.flight;
        const over=Math.max(0,state.elapsed-state.flight);
        if(over && (rate || lift))state.camera.adjustCamera(rate*over/1000,lift*over/1000,0);
        planetLanding={lift,token:state.token,at:time,last:time,gap:0,
          ratio:endRate>0?cap(rate/endRate,0,1):0};
        autoRampStart=autoPreviousTime=time;
        autoFrame=requestAnimationFrame(autoRotationTick);
      }
      return;
    }

    if (state.elapsed < startZoomDelay) {
      waitForZoom();
      return;
    }

    const progress = cap(
      (state.elapsed - startZoomDelay) / startZoomDuration,
      0, 1
    );

    // PPI PANORAMA START ZOOM V2
    // Quintic smootherstep for gentle acceleration.
    // Seventh-order easing: gentle start and finish.
    const eased = cap(
      Math.pow(progress,4) *
      (35 + progress * (-84 +
        progress * (70 - 20 * progress))),
      0, 1
    );

    // Interpolate optical magnification instead
    // of directly interpolating the field of view.
    const fromScale = Math.log(
      Math.tan(state.from * Math.PI / 360)
    );

    const toScale = Math.log(
      Math.tan(state.to * Math.PI / 360)
    );

    const target = progress >= 1
      ? state.to
      : Math.atan(
          Math.exp(
            fromScale + (toScale - fromScale) * eased
          )
        ) * 360 / Math.PI;

    // Smoothly reach the configured autorotation speed
    // before the zoom animation finishes.
    const motionMs = cap(
      state.elapsed - startZoomDelay,
      0, startZoomDuration
    );

    const yawProgress = cap(
      motionMs / startZoomYawRamp,
      0, 1
    );

    const yawEase = yawProgress * yawProgress * yawProgress *
      (yawProgress * (yawProgress * 6 - 15) + 10);

    const speed = Number(autoSettings.speed) || 0;

    // PPI PANORAMA START ZOOM V5
    // Additional smooth rotation in the second half.
    // PPI PANORAMA START ZOOM V6
    // Asymmetric smootherstep rotation curve.
    const motionProgress = cap(
      motionMs / startZoomDuration,
      0, 1
    );

    const boostStart = 0.30;
    const boostPeak = 0.45;

    const boostProgress = cap(
      motionProgress <= boostPeak
        ? (motionProgress - boostStart)
          / (boostPeak - boostStart)
        : (1 - motionProgress)
          / (1 - boostPeak),
      0, 1
    );

    const boostEase =
      boostProgress * boostProgress * boostProgress *
      (boostProgress *
        (boostProgress * 6 - 15) + 10);

    const rotationBoost = 1.5 * boostEase;

    const yawRate = autoEnabled
      ? speed * Math.PI / 180 *
        (yawEase + rotationBoost)
      : 0;

    const motionDt = Math.max(
      0, motionMs - state.previousMotionMs
    ) / 1000;

    const deltaYaw = autoEnabled
      ? (state.previousYawRate + yawRate) / 2 * motionDt
      : 0;

    state.previousYawRate = yawRate;
    state.previousMotionMs = motionMs;

    // Zoom slows down while rotation continues accelerating.
    const targetPitch = progress >= 1
      ? state.pitchTo
      : state.pitchFrom +
        (state.pitchTo - state.pitchFrom) * eased;

    state.camera.adjustCamera(
      state.flowRate?flow:deltaYaw,
      targetPitch - view.pitch,
      target - view.fov
    );

    state.expected = state.camera.getView();

    if (progress < 1) {
      runStartZoom();
      return;
    }

    // The dynamic autorotation starts from the Admin FOV.
    autoBaseFov = state.expected.fov;

    cancelStartZoom(false);

    // Seamless handover: preserve horizontal velocity.
    // Pitch and dynamic zoom retain their gentle ramp.
    if(!autoEnabled||!autoReady||!sphere||gyroEnabled||
       document.hidden||manualPointers.size||
       pressed.size||zoomPressed.size)return;

    // Start the normal cycles only
    // after the cinematic intro.
    autoElapsed=0;

    autoYawCarry=true;
    autoRampStart=time;
    autoPreviousTime=time;
    autoFrame=requestAnimationFrame(autoRotationTick);
  }

  // Manual panorama interaction always takes precedence.
  surface.addEventListener(
    'pointerdown',
    () => cancelStartZoom(true),
    {capture:true, passive:true}
  );

  surface.addEventListener(
    'wheel',
    () => cancelStartZoom(true),
    {capture:true, passive:true}
  );

  window.addEventListener('keydown', event => {
    if (event.target?.closest?.(
      'input,textarea,select,[contenteditable="true"]'
    )) return;

    if ([
      'ArrowLeft','ArrowRight','ArrowUp','ArrowDown',
      '+','-','=','Add','Subtract'
    ].includes(event.key)) {
      cancelStartZoom(true);
    }
  }, true);

  document.addEventListener('visibilitychange', () => {
    if (startZoom) startZoom.previousTime = null;
  });

  /* END PPI PANORAMA START ZOOM V1 */

  function getAutoSpeedRange(){
    const base=cap(autoSettings.speed,.5,5);
    const variation=autoSettings.speedVariation/100;

    return {
      base,
      low:cap(base*(1-variation),.5,5),
      high:cap(base*(1+variation),.5,5)
    };
  }

  function autoDynamicSpeed(dt,acceleration){
    const {base,low,high}=getAutoSpeedRange();

    let targetOffset=0;

    if(autoSettings.speedDynamic){
      const wave=Math.sin(autoSpeedPhase);
      const smoothWave=wave*Math.abs(wave);

      targetOffset=smoothWave*(
        smoothWave>=0 ? high-base : base-low
      );

      // Phase advances independently of pitch and zoom.
      // Keep phase continuity when the cycle is changed.
      autoSpeedPhase=(
        autoSpeedPhase+
        dt*acceleration/autoSettings.speedCycle*
          2*Math.PI
      )%(2*Math.PI);
    }else{
      autoSpeedPhase=0;
    }

    // Smooth setting changes and activation/deactivation.
    autoSpeedOffset+=
      (targetOffset-autoSpeedOffset)*
      (1-Math.exp(-dt/.7));

    if(!autoSettings.speedDynamic &&
       Math.abs(autoSpeedOffset)<1e-6){
      autoSpeedOffset=0;
    }

    return cap(base+autoSpeedOffset,.5,5);
  }

  /* PPI HIGHLIGHT AUTOROTATION V9 */

  function highlightModulo(value){
    return (
      (value%highlightCircle)+highlightCircle
    )%highlightCircle;
  }

  function highlightEase(value){
    const t=cap(value,0,1);

    // Smooth transition with zero slope at both ends.
    return t*t*t*(t*(t*6-15)+10);
  }

  function getAutoHighlightPlan(){
    if(timed?.omit())return null;

    if(matchMedia(
      '(prefers-reduced-motion: reduce)'
    ).matches){
      autoHighlightPlan=null;
      return null;
    }

    if(autoHighlightPlan?.camera===sphere){
      return autoHighlightPlan;
    }

    const image=tour?.images?.find(
      item=>Number(item.id)===Number(current)
    );

    const items=Array.isArray(image?.highlights)
      ? image.highlights.slice(0,20)
      : [];

    const points=items
      .filter(item=>
        item?.cameraEnabled!==false &&
        Number.isFinite(item?.yaw) &&
        Number.isFinite(item?.pitch) &&
        Number.isFinite(item?.fov) &&
        Math.abs(item.yaw)<=Math.PI &&
        Math.abs(item.pitch)<=1.54 &&
        item.fov>0 &&
        item.fov<180
      )
      .map(item=>({
        yaw:highlightModulo(item.yaw),
        pitch:item.pitch,

        fov:sphere.getDeviceFovForSavedView(
          item.fov
        )
      }));

    autoHighlightPlan={
      camera:sphere,
      points,
      defaultFov:sphere.getDefaultFov(),
      base:null,
      strength:0,
      firstPoint:null,
      startYaw:null,
      firstYaw:null,
      pitchElapsed:0
    };

    return autoHighlightPlan;
  }

  function limitHighlightZoom(
    actual,target,dt,acceleration
  ){

    const maxStep=
      autoZoomMaxRate*dt*acceleration;

    if(maxStep<=0)return 0;

    return cap(
      target-actual,
      -maxStep,
      maxStep
    );
  }

  function highlightNormalView(actual,plan){

    if(!plan?.points.length){
      return actual;
    }

    if(!plan.base){
      plan.base={
        pitch:autoSettings.mode==='free'
          ? resolveFreePitchReference(actual)
          : actual.pitch,
        fov:actual.fov
      };

      // Only future highlights belong to
      // a newly started rotation.
      const range=getAutoSpeedRange();
      const speed=(autoSettings.speedDynamic?range.high:range.base)*Math.PI/180;
      const zoomSpan=Math.min(Math.PI,Math.max(50*Math.PI/180,speed*autoSettings.zoomCycle/3));
      const basePitch=autoSettings.mode==='free'?plan.base.pitch:standardPitch;
      let distance=Infinity;

      for(const point of plan.points){

        let ahead=highlightModulo(
          point.yaw-actual.yaw
        );

        if(ahead<1e-8 ||
           highlightCircle-ahead<1e-8){

          ahead=highlightCircle;
        }

        // V6.4: keep missed targets in the circular plan for the next turn.
        const lead=Math.max(highlightBlendAngle,zoomSpan,
          4/3*speed*Math.abs(point.pitch-basePitch)/highlightPitchMaxRate,
          4/3*speed*Math.abs(point.fov-plan.defaultFov)/autoZoomMaxRate);
        if(ahead+1e-8<Math.min(lead,highlightCircle))ahead+=highlightCircle;
        if(ahead<distance){
          distance=ahead;
          plan.firstPoint=point;
        }
      }

      plan.startYaw=actual.yaw;
      plan.firstYaw=actual.yaw+distance;
    }

    // Virtual normal view.
    // Pitch has its own phase in V8.
    return {
      yaw:actual.yaw,
      pitch:plan.base.pitch,
      fov:plan.base.fov
    };
  }

  // Smooth acceleration, constant middle speed
  // and smooth deceleration. Maximum slope: 4/3.
  function highlightZoomEase(value){

    const t=cap(value,0,1);
    const ramp=.25;

    if(t>=1)return 1;
    if(t<=0)return 0;

    if(t>1-ramp){
      return 1-highlightZoomEase(1-t);
    }

    if(t<ramp){

      const x=t/ramp;

      return ramp*(
        x*x*x-.5*x*x*x*x
      )/(1-ramp);
    }

    return (t-ramp/2)/(1-ramp);
  }

  // Normal movement remains visible at the
  // outer edge of the highlight transition.
  function highlightNormalWeight(progress){
    return highlightEase((progress-.2)/.8);
  }

  // Plan pitch and zoom independently.
  // Both axes retain the smooth V6 easing curve.

  function highlightAxisTarget(
    a,b,standard,normal,
    behind,ahead,rate,speed,
    preferredOut,preferredIn,control=null
  ){

    if(control)control.weight=0;

    const gap=behind+ahead;

    const mix=(x,y,t)=>x+(y-x)*t;

    // Maximum reachable movement at the
    // configured speed and easing curve.
    const budget=
      gap/speed*rate/(4/3);

    if(budget<Math.abs(a-b)){

      // Close highlights: direct transition.
      return mix(
        a,b,
        highlightZoomEase(behind/gap)
      );
    }

    // Return towards standard as far as
    // the available time permits.
    const returnValue=cap(
      standard,
      (a+b-budget)/2,
      (a+b+budget)/2
    );

    const requiredOut=
      (4/3)*Math.abs(a-returnValue)/
      rate*speed;

    const requiredIn=
      (4/3)*Math.abs(b-returnValue)/
      rate*speed;

    const spare=Math.max(
      0,gap-requiredOut-requiredIn
    );

    const extraOut=Math.max(
      0,preferredOut-requiredOut
    );

    const extraIn=Math.max(
      0,preferredIn-requiredIn
    );

    const extra=extraOut+extraIn;

    const fraction=extra>0
      ? Math.min(1,spare/extra)
      : 0;

    const outAngle=
      requiredOut+extraOut*fraction;

    const inAngle=
      requiredIn+extraIn*fraction;

    const fullReturn=
      Math.abs(returnValue-standard)<=1e-7;

    if(outAngle>0 && behind<outAngle){

      const progress=cap(
        behind/outAngle,0,1
      );

      const weight=fullReturn
        ? highlightNormalWeight(progress)
        : 0;

      if(control)control.weight=weight;

      return mix(
        a,
        returnValue,
        highlightZoomEase(progress)
      )+(normal-standard)*weight;
    }

    if(inAngle>0 && ahead<inAngle){

      const progress=cap(
        1-ahead/inAngle,0,1
      );

      const weight=fullReturn
        ? highlightNormalWeight(1-progress)
        : 0;

      if(control)control.weight=weight;

      return mix(
        returnValue,
        b,
        highlightZoomEase(progress)
      )+(normal-standard)*weight;
    }

    if(!fullReturn)return returnValue;

    // Outside the actual highlight window,
    // normal motion has full authority.
    if(control)control.weight=1;

    return normal;
  }

  // First approach:
  // no imaginary previous highlight.
  function highlightFirstAxis(
    standard,target,normal,ahead,available,
    rate,speed,preferred,control=null
  ){

    const required=
      (4/3)*Math.abs(target-standard)/
      rate*speed;

    const span=Math.min(
      available,
      Math.max(preferred,required)
    );

    const mix=(a,b,t)=>a+(b-a)*t;

    if(span>0 && ahead<=span){

      const progress=cap(
        1-ahead/span,0,1
      );

      const weight=
        highlightNormalWeight(1-progress);

      if(control)control.weight=weight;

      return mix(
        standard,
        target,
        highlightZoomEase(progress)
      )+(normal-standard)*weight;
    }

    // No prior highlight and no suppression
    // before the actual approach.
    if(control)control.weight=1;

    return normal;
  }

  function highlightReturnView(
    plan,yaw,normal,strength=1,control=null
  ){

    if(control)control.weight=1;

    if(!plan.points.length || strength<=0){
      return {...normal};
    }

    let previous=null;
    let following=null;

    let behind=Infinity;
    let ahead=Infinity;

    const mix=(a,b,t)=>a+(b-a)*t;

    const blend=target=>({
      pitch:mix(
        normal.pitch,target.pitch,strength
      ),
      fov:mix(
        normal.fov,target.fov,strength
      )
    });

    const range=getAutoSpeedRange();

    const speed=(
      autoSettings.speedDynamic
        ? range.high
        : range.base
    )*Math.PI/180;

    if(!Number.isFinite(speed) || speed<=0){
      return {...normal};
    }

    const pitchStandard=
      autoSettings.mode==='free'
        ? normal.pitch
        : standardPitch;

    // Independent vertical highlight timing.
    const pitchAngle=highlightBlendAngle;

    // Later zoom-in, longer zoom-out.
    // Preserve timing from the existing zoom cycle.
    const zoomInAngle=Math.min(
      Math.PI,
      Math.max(
        50*Math.PI/180,
        speed*autoSettings.zoomCycle/3
      )
    );

    const zoomOutAngle=Math.min(
      Math.PI,
      Math.max(
        60*Math.PI/180,
        speed*autoSettings.zoomCycle*.4
      )
    );

    // First rotation:
    // only approach the first future highlight.
    if(plan.firstPoint && yaw<plan.firstYaw){

      const remaining=plan.firstYaw-yaw;

      const available=
        plan.firstYaw-plan.startYaw;

      return blend({

        pitch:highlightFirstAxis(
          pitchStandard,
          plan.firstPoint.pitch,
          normal.pitch,
          remaining,
          available,
          highlightPitchMaxRate,
          speed,
          pitchAngle,
          control
        ),

        fov:highlightFirstAxis(
          plan.defaultFov,
          plan.firstPoint.fov,
          normal.fov,
          remaining,
          available,
          autoZoomMaxRate,
          speed,
          zoomInAngle
        )
      });
    }

    // Find the surrounding highlights.
    // Circular search across the panorama seam.
    for(const point of plan.points){

      const d1=highlightModulo(yaw-point.yaw);
      const d2=highlightModulo(point.yaw-yaw);

      if(Math.min(d1,d2)<1e-9){

        if(control)control.weight=0;

        return blend(point);
      }

      if(d1<behind){
        behind=d1;
        previous=point;
      }

      if(d2<ahead){
        ahead=d2;
        following=point;
      }
    }

    const gap=behind+ahead;

    if(!previous || !following || gap<=0){
      return {...normal};
    }

    return blend({

      // Independent vertical camera movement.
      pitch:highlightAxisTarget(
        previous.pitch,
        following.pitch,
        pitchStandard,
        normal.pitch,
        behind,
        ahead,
        highlightPitchMaxRate,
        speed,
        pitchAngle,
        pitchAngle,
        control
      ),

      // Independent optical zoom movement.
      fov:highlightAxisTarget(
        previous.fov,
        following.fov,
        plan.defaultFov,
        normal.fov,
        behind,
        ahead,
        autoZoomMaxRate,
        speed,
        zoomOutAngle,
        zoomInAngle
      )
    });
  }

  function applyAutoHighlightBlend(
    plan,actual,deltaYaw,deltaPitch,deltaFov,dt,
    acceleration
  ){

    if(!plan?.points.length){

      sphere.adjustCamera(
        deltaYaw,deltaPitch,deltaFov
      );

      return;
    }

    const limits=sphere.getZoomLimits();

    plan.base.pitch=autoSettings.mode==='free'
      ? cap(
          resolveFreePitchReference(actual),
          -1.54,1.54
        )
      : cap(
          plan.base.pitch+deltaPitch,
          -1.54,1.54
        );

    plan.base.fov=cap(
      plan.base.fov+deltaFov,
      limits.min,limits.max
    );

    // Avoid a sudden camera jump when resuming
    // autorotation after manual interaction.
    plan.strength=Math.min(
      1,plan.strength+dt/1.5
    );

    const nextYaw=actual.yaw+deltaYaw;
    const strength=highlightEase(plan.strength);

    const target=timed?.returnTarget(plan,actual,dt) ?? highlightReturnView(
      plan,
      nextYaw,
      plan.base,
      strength
    );

    const pitchLimit=
      highlightPitchMaxRate*dt*acceleration;

    const pitchStep=cap(
      target.pitch-actual.pitch,
      -pitchLimit,
      pitchLimit
    );

    const zoomStep=limitHighlightZoom(
      actual.fov,
      target.fov,
      dt,
      acceleration
    );

    // Horizontal rotation is NEVER replaced,
    // stopped or redirected towards a highlight.
    sphere.adjustCamera(
      deltaYaw,
      pitchStep,
      zoomStep
    );
  }

  /* END PPI HIGHLIGHT AUTOROTATION V9 */

  let lastYawRate=0;
  function autoRotationTick(time){
    autoFrame=0;

    if(startZoom||!autoEnabled||!autoReady||!sphere||gyroEnabled||
       document.hidden||manualPointers.size||
       pressed.size||zoomPressed.size)return;

    const realDt=autoPreviousTime?
      Math.min(.05,Math.max(0,(time-autoPreviousTime)/1000)):0;

    const dt=ppiReadMotionDt(realDt);

    autoPreviousTime=time;

    // PPI INTRO HANDOVER V1
    // Faster handover after the cinematic intro.
    // Keep the normal manual-resume ramp unchanged.
    const rampDuration=autoYawCarry
      ? 500
      : autoRampDuration;

    const progress=cap(
      (time-autoRampStart)/rampDuration,0,1
    );

    const acceleration=progress*progress*(3-2*progress);
    const actualView=sphere.getView();

    const highlightPlan=getAutoHighlightPlan();

    const view=highlightNormalView(
      actualView,highlightPlan
    );

    autoElapsed+=dt*acceleration;

    let yawAcceleration=autoYawCarry?1:acceleration;
    const landing=planetLanding;
    if(landing && landing.token===loaderToken){
      const age=time-landing.at;
      if(autoYawCarry)yawAcceleration=landing.ratio+(1-landing.ratio)*acceleration;
      landing.gap=Math.max(landing.gap,time-landing.last);
      landing.last=time;
      if(age>=1500){
        planetLanding=null;
        preloadDebug('Little Planet','Frame-Abstand nach Übergabe max. '+Math.round(landing.gap)+' ms');
      }
    }

    const currentSpeed=
      autoDynamicSpeed(dt,acceleration);

    const yawRate=
      currentSpeed*Math.PI/180*yawAcceleration;

    const deltaYaw=yawRate*dt;

    let deltaPitch=0;
    let deltaFov=0;

    // PPI VERTICAL MOVEMENT SWITCH V1
    if(autoSettings.mode==='free'){

      const reference=resolveFreePitchReference(
        actualView
      );

      // Highlight transitions use this reference
      // through the existing cinematic blend.
      // Without highlights, gently restore it here.

      if(!highlightPlan?.points.length){

        const correction=(reference-actualView.pitch)*
          (1-Math.exp(-dt/2.5))*acceleration;

        const maxStep=
          3*Math.PI/180*dt*acceleration;

        deltaPitch=cap(
          correction,-maxStep,maxStep
        );
      }

    }else if(!autoSettings.pitchEnabled){

      // Return smoothly to the vertical center.
      const correction=(standardPitch-view.pitch)*
        (1-Math.exp(-dt/2.5))*acceleration;

      const maxStep=
        3*Math.PI/180*dt*acceleration;

      deltaPitch=cap(
        correction,-maxStep,maxStep
      );

    }else if(autoSettings.mode==='horizontal'){
      deltaPitch=(standardPitch-view.pitch)*
        (1-Math.exp(-dt/2.5))*acceleration;
    }

    if(autoSettings.pitchEnabled &&
       autoSettings.mode==='dynamic'){
      const upper=autoSettings.up*Math.PI/180;
      const lower=autoSettings.down*Math.PI/180;
      let pitchTime=autoElapsed;

      if(highlightPlan?.points.length){

        const control={weight:1};

        highlightReturnView(
          highlightPlan,
          actualView.yaw+deltaYaw,
          view,
          1,
          control
        );

        const weight=cap(
          control.weight,0,1
        );

        if(weight<=1e-8){

          // Do not continue a hidden vertical cycle.
          highlightPlan.pitchElapsed=0;

          // Reset the virtual normal pitch only
          // when fully hidden by the highlight.
          if(highlightPlan.strength>=1){

            highlightPlan.base.pitch=
              standardPitch;

            view.pitch=standardPitch;
          }

        }else{

          // Fade the normal cycle back in
          // from its neutral starting phase.
          highlightPlan.pitchElapsed+=
            dt*acceleration;
        }

        pitchTime=highlightPlan.pitchElapsed;
      }

      const phase=
        pitchTime/autoSettings.pitchCycle*
        2*Math.PI;

      // Start exactly at the vertical reference.
      // Smoothly approach the configured limits.
      const wave=-Math.sin(phase);
      const smoothWave=wave*Math.abs(wave);

      const target=cap(
        standardPitch +
          smoothWave*(smoothWave>=0 ? upper : lower),
        -1.54,1.54
      );

      const correction=(target-view.pitch)*
        (1-Math.exp(-dt/1.3))*acceleration;

      const maxStep=3*Math.PI/180*dt*acceleration;

      deltaPitch=cap(correction,-maxStep,maxStep);
    }

    if(autoSettings.zoomEnabled &&
       (autoSettings.zoomIn>0 || autoSettings.zoomOut>0) &&
       Number.isFinite(view.fov)){

      if(!Number.isFinite(autoBaseFov)){
        autoBaseFov=view.fov;
      }

      const limits=sphere.getZoomLimits();

      const zoomReference=highlightPlan?.points.length
        ? highlightPlan.defaultFov
        : autoBaseFov;

      const near=cap(
        zoomReference*(1-autoSettings.zoomIn/100),
        limits.min,limits.max
      );

      const far=cap(
        zoomReference*(1+autoSettings.zoomOut/100),
        limits.min,limits.max
      );

      const middle=(near+far)/2;
      const amplitude=(far-near)/2;
      const phase=autoElapsed/autoSettings.zoomCycle*2*Math.PI;

      const target=middle-Math.sin(phase)*amplitude;

      const correction=(target-view.fov)*
        (1-Math.exp(-dt/1.5))*acceleration;

      const maxStep=autoZoomMaxRate*dt*acceleration;

      deltaFov=cap(correction,-maxStep,maxStep);

    }else if(highlightPlan?.points.length){

      const correction=(
        highlightPlan.defaultFov-view.fov
      )*(1-Math.exp(-dt/1.5))*acceleration;

      const maxStep=
        autoZoomMaxRate*dt*acceleration;

      deltaFov=cap(
        correction,-maxStep,maxStep
      );
    }

    applyAutoHighlightBlend(
      highlightPlan,
      actualView,
      deltaYaw,
      deltaPitch,
      deltaFov,
      dt,
      acceleration
    );

    if(landing?.lift && landing.token===loaderToken && acceleration<1){
      const extra=landing.lift*dt*(1-acceleration);
      sphere.adjustCamera(0,extra,0);
      if(highlightPlan?.base)highlightPlan.base.pitch+=extra;
    }

    // Observe the completed camera movement.
    lastYawRate=realDt>0?deltaYaw/realDt:0;
    timed?.turn(deltaYaw);
    ppiHighlightInfoUpdate(time,highlightPlan);

    autoFrame=requestAnimationFrame(autoRotationTick);
  }

  function scheduleAutoRotation(delay=autoDelay){
    stopAutoRotation();

    if(startZoom||!autoEnabled||!autoReady||!sphere||gyroEnabled||
       document.hidden||manualPointers.size||
       pressed.size||zoomPressed.size)return;

    autoTimer=setTimeout(()=>{
      autoTimer=0;

      if(startZoom||!autoEnabled||!autoReady||!sphere||gyroEnabled||
         document.hidden||manualPointers.size||
         pressed.size||zoomPressed.size)return;

      autoRampStart=performance.now();
      autoPreviousTime=0;
      autoFrame=requestAnimationFrame(autoRotationTick);
    },Number.isFinite(delay)?Math.max(0,delay):autoDelay);
  }

  function setAutoRotation(enabled){
    autoEnabled=Boolean(enabled);
    saveAutoPreferences();
    updateAutoButtons();
    scheduleAutoRotation();
  }


  /* PPI COMPACT AUTOROTATION MENU V1 */

  function ppiSyncCompactAutoSettings(panel){

    if(!panel)return;

    const setVisible=(element,visible)=>{

      if(!element)return;

      element.dataset.ppiAutoCompact=
        visible?'visible':'hidden';

      // Hidden controls must not receive keyboard focus.

      element.inert=!visible;
    };

    const setRanges=(keys,visible)=>{

      for(const key of keys){

        setVisible(
          panel.querySelector(
            `[data-auto-range="${key}"]`
          ),
          visible
        );
      }
    };

    // Main switch: keep heading and active switch.

    for(const section of panel.children){

      if(section.classList.contains('ppi-auto-section')){

        setVisible(section,autoEnabled);
      }
    }

    // Dynamic speed.

    setRanges(
      ['speedVariation','speedCycle'],
      autoSettings.speedDynamic
    );

    // Include the speed target information.

    const targetCandidates=Array.from(
      panel.querySelectorAll(
        'p,small,div,span,output'
      )
    ).filter(element=>

      /^Zielbereich\b/i.test(
        element.textContent.trim()
      ) &&

      !element.querySelector(
        'input,select,button'
      ) &&

      !element.classList.contains(
        'ppi-auto-section'
      )
    );

    for(const element of targetCandidates){

      if(!targetCandidates.includes(
        element.parentElement
      )){

        setVisible(
          element,
          autoSettings.speedDynamic
        );
      }
    }

    // Vertical movement.

    setRanges(
      ['up','down','pitchCycle'],
      autoSettings.pitchEnabled &&
      autoSettings.mode==='dynamic'
    );

    // Automatic zoom.

    const zoomGroup=panel.querySelector(
      '[data-auto-zoom-ranges]'
    );

    if(zoomGroup){

      const keys=['zoomIn','zoomOut','zoomCycle'];

      const containsAll=keys.every(key=>

        zoomGroup.querySelector(
          `[data-auto-range="${key}"]`
        )
      );

      if(containsAll){

        // Let the new presentation handle visibility.

        zoomGroup.hidden=false;

        setVisible(
          zoomGroup,
          autoSettings.zoomEnabled
        );

      }else{

        setRanges(
          keys,
          autoSettings.zoomEnabled
        );
      }

    }else{

      setRanges(
        ['zoomIn','zoomOut','zoomCycle'],
        autoSettings.zoomEnabled
      );
    }
  }

  /* END PPI COMPACT AUTOROTATION MENU V1 */

  function buildAutoSettingsPanel(){
    if(autoSettingsPanel)return autoSettingsPanel;

    const panel=document.createElement('section');

    panel.id='ppi-public-auto-settings';
    panel.setAttribute('role','dialog');
    panel.setAttribute('aria-label','Autorotation');
    panel.inert=true;

    panel.innerHTML=`
      <div class="ppi-auto-heading">
        <strong>⟳ Autorotation</strong>
        <button type="button" class="ppi-auto-close"
          aria-label="Schließen">×</button>
      </div>

      <label class="ppi-auto-switch-row">
        Autorotation aktiv
        <input type="checkbox" data-auto-active>
      </label>

      <div class="ppi-auto-section">
        <label for="ppi-auto-mode">Rotationsmodus</label>

        <select id="ppi-auto-mode">
          <option value="horizontal">Horizontal – Bildmitte</option>
          <option value="free">Freie Blickhöhe</option>
          <option value="dynamic">Dynamischer Schwenk</option>
        </select>

        <div data-auto-range="speed"></div>

        <label class="ppi-auto-switch-row">
          Dynamische Geschwindigkeit
          <input type="checkbox" data-auto-speed-dynamic>
        </label>

        <div data-auto-speed-ranges>
          <div data-auto-range="speedVariation"></div>
          <div data-auto-range="speedCycle"></div>
          <small data-auto-speed-summary></small>
        </div>
      </div>

      <div class="ppi-auto-section" data-auto-pitch>
        <label class="ppi-auto-switch-row">
          <strong>Vertikale Bewegung</strong>
          <input type="checkbox" data-auto-pitch-enabled>
        </label>

        <div data-auto-pitch-ranges>
          <div data-auto-range="up"></div>
          <div data-auto-range="down"></div>
          <div data-auto-range="pitchCycle"></div>
        </div>
      </div>

      <div class="ppi-auto-section">
        <label class="ppi-auto-switch-row">
          <strong>Automatischer Zoom</strong>
          <input type="checkbox" data-auto-zoom>
        </label>

        <div data-auto-zoom-ranges>
          <div data-auto-range="zoomIn"></div>
          <div data-auto-range="zoomOut"></div>
          <div data-auto-range="zoomCycle"></div>
        </div>
      </div>

      <div class="ppi-auto-section">
        <button type="button" class="ppi-auto-reset">
          Standardwerte wiederherstellen
        </button>

        <p class="ppi-auto-note">
          Änderungen werden sofort übernommen und in diesem Browser gespeichert.
        </p>
      </div>
    `;

    applyTourGlass(panel);
    // V5G.7.3
    for(const key of ['backdrop-filter','-webkit-backdrop-filter'])
      panel.style.setProperty(key,'blur(18px) saturate(135%)','important');
    panel.style.textShadow='0 1px 3px #000,0 0 5px #0008';
    try{
      const sheet=new CSSStyleSheet();
      const p='#ppi-public-auto-settings#ppi-public-auto-settings';
      const r=p+' input[type=range]:enabled';
      sheet.replaceSync(`
        @media (forced-colors: none){
          ${p} input[type=checkbox]:checked:enabled{
            accent-color:#0075B9;
            background-color:#0075B9!important;
            border-color:#0075B9!important;
          }
          ${r}{
            accent-color:#0075B9;
            --ppi-blue-track:linear-gradient(to right,#0075B9 var(--ppi-range-progress),#ffffff55 var(--ppi-range-progress));
            background:var(--ppi-blue-track) center/100% 4px no-repeat!important;
          }
          ${r}::-webkit-slider-runnable-track{background:transparent!important}
          ${r}::-moz-range-track{background:transparent!important}
          ${r}::-moz-range-progress{background:transparent!important}
        }
      `);
      document.adoptedStyleSheets=[...document.adoptedStyleSheets,sheet];
    }catch(error){console.warn('Photo Sphere: Standardregler',error);}
    autoSettingsPanel=panel;

    panel.addEventListener('pointerenter',event=>{
      if(event.pointerType!=='mouse')return;
      autoSettingsMouseInside=true;
      clearAutoSettingsIdle();
    });

    panel.addEventListener('pointerleave',event=>{
      if(event.pointerType!=='mouse')return;
      autoSettingsMouseInside=false;
      scheduleAutoSettingsIdle();
    });

    panel.addEventListener('pointerdown',event=>{

      autoSettingsPointers.add(event.pointerId);

      clearAutoSettingsIdle();

    },true);

    function releaseSettingsPointer(event){

      if(autoSettingsPointers.delete(event.pointerId)){
        scheduleAutoSettingsIdle();
      }
    }

    window.addEventListener(
      'pointerup',releaseSettingsPointer,true
    );

    window.addEventListener(
      'pointercancel',releaseSettingsPointer,true
    );

    [
      'input','change','click','keydown',
      'keyup','wheel','scroll'
    ].forEach(type=>{

      panel.addEventListener(type,()=>{
        scheduleAutoSettingsIdle();
      },{capture:true,passive:true});

    });

    panel.addEventListener('focusin',()=>{
      scheduleAutoSettingsIdle();
    });

    panel.addEventListener('focusout',()=>{
      scheduleAutoSettingsIdle();
    });

    const ranges=autoRanges;

    const refreshRanges=[];

    ranges.forEach(([key,label,min,max,step,unit])=>{
      const host=panel.querySelector(`[data-auto-range="${key}"]`);

      host.className='ppi-auto-range';

      const row=document.createElement('label');
      row.className='ppi-auto-range-label';

      const name=document.createElement('span');
      name.textContent=label;

      const value=document.createElement('output');
      const input=document.createElement('input');

      input.type='range';
      input.id='ppi-auto-range-'+key;
      input.min=String(min);
      input.max=String(max);
      input.step=String(step);

      row.htmlFor=input.id;

      function refresh(){
        input.value=String(autoSettings[key]);

        const n=autoSettings[key];

        value.textContent=
          (key==='up'?'+':key==='down'?'−':'')+
          (key==='speed'?n.toFixed(1):String(n))+' '+unit;

        input.style.setProperty(
          '--ppi-range-progress',
          ((n-min)/(max-min)*100)+'%'
        );
      }

      input.addEventListener('input',()=>{
        autoSettings[key]=cap(Number(input.value),min,max);
        saveAutoPreferences();
        refresh();
        updateAutoSpeedRange();
      });

      row.append(name,value);
      host.append(row,input);
      refreshRanges.push(refresh);
    });

    const active=panel.querySelector('[data-auto-active]');
    const mode=panel.querySelector('#ppi-auto-mode');

    function holdAutoSelect(){

      autoSelectBusy=true;

      clearAutoSettingsIdle();
    }

    function releaseAutoSelect(){

      autoSelectBusy=false;

      scheduleAutoSettingsIdle();
    }

    mode.addEventListener('pointerdown',holdAutoSelect);

    mode.addEventListener('focus',holdAutoSelect);

    mode.addEventListener('change',releaseAutoSelect);

    mode.addEventListener('blur',releaseAutoSelect);

    mode.addEventListener('keydown',event=>{

      if(event.key==='Escape' || event.key==='Enter'){
        releaseAutoSelect();
      }else if(
        event.key===' ' ||
        event.key==='ArrowDown' ||
        event.key==='ArrowUp'
      ){
        holdAutoSelect();
      }

    });
    const zoom=panel.querySelector('[data-auto-zoom]');

    const pitchEnabled=panel.querySelector(
      '[data-auto-pitch-enabled]'
    );

    const pitchRanges=panel.querySelector(
      '[data-auto-pitch-ranges]'
    );

    const dynamicSpeed=panel.querySelector(
      '[data-auto-speed-dynamic]'
    );

    function updateAutoSpeedRange(){
      const summary=panel.querySelector(
        '[data-auto-speed-summary]'
      );

      const {low,high}=getAutoSpeedRange();

      const format=value=>value.toLocaleString(
        'de-DE',{
          minimumFractionDigits:1,
          maximumFractionDigits:2
        }
      );

      summary.textContent=
        'Zielbereich: '+format(low)+' – '+
        format(high)+' °/s';
    }

    function refresh(){
      active.checked=autoEnabled;
      mode.value=autoSettings.mode;
      zoom.checked=autoSettings.zoomEnabled;

      dynamicSpeed.checked=autoSettings.speedDynamic;

      panel.querySelector('[data-auto-speed-ranges]').hidden=
        !autoSettings.speedDynamic;

      updateAutoSpeedRange();

      pitchEnabled.checked=
        autoSettings.pitchEnabled;

      const pitchRangesActive=
        autoSettings.pitchEnabled &&
        autoSettings.mode==='dynamic';

      panel.querySelector(
        '[data-auto-pitch]'
      ).hidden=false;

      pitchRanges.style.opacity=
        pitchRangesActive?'1':'.4';

      pitchRanges.querySelectorAll(
        'input'
      ).forEach(input=>{
        input.disabled=!pitchRangesActive;
      });

      panel.querySelector('[data-auto-zoom-ranges]').hidden=
        !autoSettings.zoomEnabled;

      refreshRanges.forEach(fn=>fn());
      updateAutoStorageNote();
      ppiSyncCompactAutoSettings(panel);
    }

    active.addEventListener('change',()=>{
      setAutoRotation(active.checked);
    });

    mode.addEventListener('change',()=>{

      const previousMode=autoSettings.mode;

      autoSettings.mode=mode.value;

      if(previousMode!==autoSettings.mode){

        if(autoSettings.mode==='free'){

          resetFreePitchReference();

          if(sphere){
            freePitchCamera=sphere;
            freePitchReference=sphere.getView().pitch;
          }

          autoHighlightPlan=null;

        }else if(previousMode==='free'){

          resetFreePitchReference();
          autoHighlightPlan=null;
        }
      }

      saveAutoPreferences();
      refresh();
    });

    dynamicSpeed.addEventListener('change',()=>{
      autoSettings.speedDynamic=dynamicSpeed.checked;
      saveAutoPreferences();
      refresh();
    });

    zoom.addEventListener('change',()=>{
      autoSettings.zoomEnabled=zoom.checked;
      saveAutoPreferences();

      if(zoom.checked && sphere &&
         !Number.isFinite(autoBaseFov)){
        autoBaseFov=sphere.getView().fov;
      }

      refresh();
    });

    pitchEnabled.addEventListener('change',()=>{
      autoSettings.pitchEnabled=pitchEnabled.checked;
      saveAutoPreferences();


      refresh();
    });

    panel.querySelector('.ppi-auto-reset')
      .addEventListener('click',()=>{
        Object.assign(autoSettings,autoDefaults);
        resetFreePitchReference();
        saveAutoPreferences();
        autoElapsed=0;
        refresh();
        scheduleAutoRotation();
      });

    panel.querySelector('.ppi-auto-close')
      .addEventListener('click',()=>closeAutoSettings(true));

    panel.refreshAutoSettings=refresh;

    ['pointerdown','pointermove','pointerup',
     'touchstart','touchmove','touchend',
     'wheel','click','dblclick','keydown','keyup'
    ].forEach(type=>{
      panel.addEventListener(type,event=>event.stopPropagation());
    });

    root.append(panel);
    refresh();

    return panel;
  }

  function positionAutoSettings(){
    if(!autoSettingsPanel || !autoSettingsTrigger || !autoPanelOpen)return;

    const panel=autoSettingsPanel;

    if(mobile() || root.clientWidth<=650){
      ['left','right','top','max-height'].forEach(
        name=>panel.style.removeProperty(name)
      );
      return;
    }

    const bounds=root.getBoundingClientRect();
    const button=autoSettingsTrigger.getBoundingClientRect();

    panel.style.left=cap(
      button.right-bounds.left-panel.offsetWidth,
      12,
      Math.max(12,bounds.width-panel.offsetWidth-12)
    )+'px';

    panel.style.top=
      Math.max(12,button.bottom-bounds.top+12)+'px';

    panel.style.right='auto';

    panel.style.maxHeight=
      Math.max(100,bounds.height-(button.bottom-bounds.top+24))+'px';
  }

  function openAutoSettings(trigger){
    const panel=buildAutoSettingsPanel();

    autoSettingsTrigger=trigger;
    autoPanelOpen=true;

    clearMobileToolbarIdle();

    autoSettingsPointers.clear();
    autoSelectBusy=false;

    scheduleAutoSettingsIdle();

    cancelMobileIntro();

    const castPanel=byId('ppi-public-cast-panel');

    if(castPanel?.classList.contains('ppi-cast-open')){
      castPanel.querySelector('.ppi-cast-close')?.click();
    }

    panel.refreshAutoSettings();
    panel.inert=false;
    panel.classList.add('ppi-auto-open');

    root.classList.add('ppi-auto-settings-active');
    root.classList.remove('ppi-cursor-hidden');

    [autoButton,autoMobileButton].forEach(button=>{
      button.setAttribute('aria-expanded','true');
    });

    positionAutoSettings();

    panel.querySelector('.ppi-auto-close').focus({preventScroll:true});
  }

  function closeAutoSettings(restoreFocus=false){
    if(!autoPanelOpen || !autoSettingsPanel)return;

    autoPanelOpen=false;
    autoSettingsMouseInside=false;

    clearAutoSettingsIdle();

    autoSettingsPointers.clear();
    autoSelectBusy=false;

    autoSettingsPanel.classList.remove('ppi-auto-open');

    if(restoreFocus && autoSettingsTrigger?.getClientRects().length){
      autoSettingsTrigger.focus({preventScroll:true});
    }else if(autoSettingsPanel.contains(document.activeElement)){
      document.activeElement.blur();
    }

    autoSettingsPanel.inert=true;
    root.classList.remove('ppi-auto-settings-active');

    scheduleMobileToolbarIdle();

    [autoButton,autoMobileButton].forEach(button=>{
      button.setAttribute('aria-expanded','false');
    });
  }

  function toggleAutoSettings(button){
    if(autoPanelOpen)closeAutoSettings(true);
    else openAutoSettings(button);
  }

  function bindAutoControl(button,isMobile){
    let holdTimer=0;
    let longPressed=false;
    let startX=0,startY=0;

    function clearHold(){
      clearTimeout(holdTimer);
      holdTimer=0;
    }

    button.setAttribute('aria-haspopup','dialog');
    button.setAttribute('aria-controls','ppi-public-auto-settings');
    button.setAttribute('aria-expanded','false');

    button.addEventListener('pointerdown',event=>{
      clearHold();
      longPressed=false;

      if(event.pointerType==='mouse' || !event.isPrimary)return;

      startX=event.clientX;
      startY=event.clientY;

      holdTimer=setTimeout(()=>{
        holdTimer=0;
        longPressed=true;
        toggleAutoSettings(button);
      },500);
    });

    button.addEventListener('pointermove',event=>{
      if(Math.hypot(event.clientX-startX,event.clientY-startY)>9){
        clearHold();
      }
    });

    ['pointerup','pointercancel','pointerleave'].forEach(type=>{
      button.addEventListener(type,clearHold);
    });

    button.addEventListener('contextmenu',event=>{
      event.preventDefault();
      event.stopPropagation();
      clearHold();

      if(longPressed)return;

      longPressed=true;
      toggleAutoSettings(button);
    });

    button.addEventListener('keydown',event=>{
      if(event.key==='ContextMenu' ||
         (event.shiftKey && event.key==='F10') ||
         event.key==='ArrowDown'){
        event.preventDefault();
        event.stopPropagation();
        toggleAutoSettings(button);
      }
    });

    button.addEventListener('click',event=>{
      if(longPressed && event.detail!==0){
        longPressed=false;
        event.preventDefault();
        event.stopImmediatePropagation();
        return;
      }

      longPressed=false;
      setAutoRotation(!autoEnabled);

      if(isMobile)setGyroPanelOpen(false);
    });
  }

  bindAutoControl(autoButton,false);
  bindAutoControl(autoMobileButton,true);

  // The casting assistant changes aria-expanded
  // when its panel is opened or closed.

  const toolbarCastObserver=new MutationObserver(()=>{

    if(castAssistantOpen()){

      clearMobileToolbarIdle();

    }else{

      scheduleMobileToolbarIdle();

    }
  });

  [
    byId('ppi-public-cast'),
    byId('ppi-public-mobile-cast')

  ].filter(Boolean).forEach(button=>{

    toolbarCastObserver.observe(button,{
      attributes:true,
      attributeFilter:['aria-expanded']
    });

  });

  window.addEventListener('blur',()=>{

    toolbarPointers.clear();
    autoSettingsPointers.clear();

    clearMobileToolbarIdle();
    clearAutoSettingsIdle();

  });

  window.addEventListener('focus',()=>{

    resetViewerIdleTimers();

  });

  document.addEventListener('visibilitychange',()=>{

    if(document.hidden){

      clearMobileToolbarIdle();
      clearAutoSettingsIdle();

      toolbarPointers.clear();
      autoSettingsPointers.clear();

    }else{

      resetViewerIdleTimers();

    }

  });


  document.addEventListener('pointerdown',event=>{
    if(!autoPanelOpen)return;
    if(autoSettingsPanel.contains(event.target))return;
    if(autoButton.contains(event.target))return;
    if(autoMobileButton.contains(event.target))return;

    closeAutoSettings();
  },true);

  document.addEventListener('keydown',event=>{
    if(autoPanelOpen && event.key==='Escape'){
      event.preventDefault();
      closeAutoSettings(true);
    }
  },true);

  window.addEventListener('resize',positionAutoSettings);
  document.addEventListener('fullscreenchange',positionAutoSettings);

  updateAutoButtons();

  const angleDiff=v=>Math.atan2(Math.sin(v),Math.cos(v));
  const radiansPerDegree=Math.PI/180;
  function quatMultiply(a,b){return {x:a.w*b.x+a.x*b.w+a.y*b.z-a.z*b.y,
    y:a.w*b.y-a.x*b.z+a.y*b.w+a.z*b.x,z:a.w*b.z+a.x*b.y-a.y*b.x+a.z*b.w,
    w:a.w*b.w-a.x*b.x-a.y*b.y-a.z*b.z};}
  function quatAxis(x,y,z,v){const s=Math.sin(v/2);return {x:x*s,y:y*s,z:z*s,w:Math.cos(v/2)};}
  function orientationVector(alpha,beta,gamma,angle){
    const x=beta*radiansPerDegree,y=alpha*radiansPerDegree,z=-gamma*radiansPerDegree;
    const cx=Math.cos(x/2),sx=Math.sin(x/2),cy=Math.cos(y/2),sy=Math.sin(y/2),cz=Math.cos(z/2),sz=Math.sin(z/2);
    const e={x:sx*cy*cz+cx*sy*sz,y:cx*sy*cz-sx*cy*sz,z:cx*cy*sz-sx*sy*cz,w:cx*cy*cz+sx*sy*sz};
    const q=quatMultiply(quatMultiply(e,quatAxis(1,0,0,-Math.PI/2)),quatAxis(0,0,1,-angle*radiansPerDegree));
    const v={x:0,y:0,z:-1,w:0};
    const c={x:-q.x,y:-q.y,z:-q.z,w:q.w};
    const r=quatMultiply(quatMultiply(q,v),c);return r;
  }
  function onOrientation(event){
    if(!gyroEnabled||!sphere)return;
    if([event.alpha,event.beta,event.gamma].some(v=>v==null))return;
    const dir=orientationVector(event.alpha,event.beta,event.gamma,Number(screen.orientation?.angle??window.orientation??0));
    const horiz=Math.hypot(dir.x,dir.z);
    if(horiz<.17)return;
    const heading=Math.atan2(dir.x,-dir.z),elevation=Math.asin(cap(dir.y,-1,1));
    const angle=Number(screen.orientation?.angle??window.orientation??0);
    if(!gyroAnchor||angle!==gyroAngle){
      const view=sphere.getView();gyroAnchor={heading,elevation,yaw:view.yaw,pitch:view.pitch};
      gyroLastHeading=heading;gyroUnwrap=0;gyroAngle=angle;gyroTarget={yaw:view.yaw,pitch:view.pitch};return;
    }
    const delta=angleDiff(heading-gyroLastHeading);gyroLastHeading=heading;
    if(Math.abs(delta)>.70)return;
    gyroUnwrap+=delta;
    gyroTarget={yaw:gyroAnchor.yaw+gyroUnwrap,pitch:cap(gyroAnchor.pitch+elevation-gyroAnchor.elevation,-1.54,1.54)};
  }
  function gyroTick(time){
    gyroFrame=0;if(!gyroEnabled||!sphere)return;
    const dt=gyroLastTime?Math.min(.08,(time-gyroLastTime)/1000):1/60;gyroLastTime=time;
    if(gyroTarget){const view=sphere.getView(),f=1-Math.exp(-dt/.18);
      sphere.adjustView(angleDiff(gyroTarget.yaw-view.yaw)*f,(gyroTarget.pitch-view.pitch)*f);}
    gyroFrame=requestAnimationFrame(gyroTick);
  }
  function stopGyro(){
    gyroEnabled=false;gyroAnchor=null;gyroTarget=null;gyroLastHeading=null;gyroLastTime=0;
    window.removeEventListener('deviceorientation',onOrientation);
    if(gyroFrame)cancelAnimationFrame(gyroFrame);gyroFrame=0;
    gyroSwitch.setAttribute('aria-pressed','false');
    gyroSwitch.setAttribute('aria-label','Gyroskop einschalten');
    gyroSwitch.title='Gyroskop einschalten';
  }
  const motionAvailable=window.isSecureContext && mobile() && typeof DeviceOrientationEvent!=='undefined';
  const gyroGrip=byId('ppi-public-gyro-grip');
  const gyroPanel=shell.querySelector('.ppi-public-gyro-panel');
  function stopGyroHint(){
    clearTimeout(gyroHintTimer);gyroHintTimer=0;
    gyroHintAnimation?.cancel();gyroHintAnimation=null;
  }
  function setGyroPanelOpen(open){

    clearMobileToolbarIdle();
    toolbarPointers.clear();
    cancelMobileIntro();
    stopGyroHint();
    shell.dataset.open=String(Boolean(open));
    gyroGrip.setAttribute('aria-expanded',String(Boolean(open)));
    gyroGrip.setAttribute('aria-label',open?'Gyroskop-Steuerung schließen':'Gyroskop-Steuerung öffnen');

    if(open)scheduleMobileToolbarIdle();
  }
  // PPI MOBILE VERTICAL TOOLBAR V3
  // Show the mobile toolbar and title once at tour start.
  let mobileIntroShown=false;
  let mobileIntroTimer=0;

  function cancelMobileIntro(){
    clearTimeout(mobileIntroTimer);
    mobileIntroTimer=0;
  }

  function showMobileIntro(){
    if(!mobile() || mobileIntroShown || shell.hidden)return;

    mobileIntroShown=true;

    setGyroPanelOpen(true);

    mobileIntroTimer=setTimeout(()=>{
      mobileIntroTimer=0;

      if(shell.dataset.open==='true'){
        setGyroPanelOpen(false);
      }
    },4000);
  }

  shell.addEventListener('pointerdown',cancelMobileIntro,true);
  shell.addEventListener('keydown',cancelMobileIntro,true);
  shell.addEventListener('click',cancelMobileIntro,true);

  // Track active interaction with the mobile toolbar.

  shell.addEventListener('pointerdown',event=>{

    toolbarPointers.add(event.pointerId);

    clearMobileToolbarIdle();

  },true);

  function releaseToolbarPointer(event){

    if(toolbarPointers.delete(event.pointerId)){
      scheduleMobileToolbarIdle();
    }
  }

  window.addEventListener(
    'pointerup',releaseToolbarPointer,true
  );

  window.addEventListener(
    'pointercancel',releaseToolbarPointer,true
  );

  shell.addEventListener('click',()=>{
    scheduleMobileToolbarIdle();
  });

  shell.addEventListener('keydown',()=>{
    scheduleMobileToolbarIdle();
  });

  shell.addEventListener('focusin',()=>{
    scheduleMobileToolbarIdle();
  });

  shell.addEventListener('focusout',()=>{
    scheduleMobileToolbarIdle();
  });


  // PPI MOBILE VERTICAL TOOLBAR V4
  function revealGyroGrip(){
    if(!mobile())return;
    stopGyroHint();
    shell.style.visibility='visible';
    shell.style.pointerEvents='auto';

    // Only show the intro after the first panorama is ready.
    // The existing one-time guard prevents repeated opening.
    if(!viewer.hidden && !surface.hidden && tour && sphere){
      showMobileIntro();
    }
  }
  if(mobile()){
    shell.hidden=false;
    gyroGrip.addEventListener('click',()=>setGyroPanelOpen(shell.dataset.open!=='true'));
    if(!motionAvailable)gyroSwitch.hidden=true;
    gyroSwitch.addEventListener('click',async event=>{
      event.stopPropagation();
      setGyroPanelOpen(false);
      if(gyroEnabled){stopGyro();scheduleAutoRotation();return;}
      try{
        if(typeof DeviceOrientationEvent.requestPermission==='function'){
          const permission=await DeviceOrientationEvent.requestPermission();
          if(permission!=='granted')throw new Error('Sensorzugriff nicht erlaubt');
        }
        stopAutoRotation();
        gyroEnabled=true;gyroAnchor=null;gyroLastTime=0;
        window.addEventListener('deviceorientation',onOrientation);
        gyroSwitch.setAttribute('aria-pressed','true');
        gyroSwitch.setAttribute('aria-label','Gyroskop ausschalten');
        gyroSwitch.title='Gyroskop ausschalten';gyroFrame=requestAnimationFrame(gyroTick);
        setGyroPanelOpen(false);
      }catch(e){stopGyro();setMessage('Gyroskop nicht verfügbar oder nicht erlaubt.');}
    });
  }
  // Same interaction as the Files/Photos panorama viewer: a finger gesture
  // switches sensor mode off before manual dragging starts.
  // Fold the mobile controls away once a finger actually drags the panorama.
  // Do not close for a simple tap, so tapping a hotspot remains predictable.
  const panoramaTouchStarts=new Map();
  surface.addEventListener('pointerdown',event=>{
    if(gyroEnabled && event.pointerType==='touch')stopGyro();
    if(event.pointerType==='touch'){
      panoramaTouchStarts.set(event.pointerId,{x:event.clientX,y:event.clientY});
    }
  },true);
  surface.addEventListener('pointermove',event=>{
    if(event.pointerType!=='touch'||shell.dataset.open!=='true')return;
    const start=panoramaTouchStarts.get(event.pointerId);
    if(!start)return;
    if(Math.hypot(event.clientX-start.x,event.clientY-start.y)>9){
      setGyroPanelOpen(false);
      panoramaTouchStarts.clear();
    }
  },true);
  const forgetPanoramaTouch=event=>panoramaTouchStarts.delete(event.pointerId);
  surface.addEventListener('pointerup',forgetPanoramaTouch,true);
  surface.addEventListener('pointercancel',forgetPanoramaTouch,true);
  const pressed=new Set(),zoomPressed=new Set();
  let movementFrame=0,previousTime=0,vx=0,vy=0,vz=0;
  const tick=time=>{
    movementFrame=0;
    const dt=previousTime?Math.min(.06,(time-previousTime)/1000):1/60;previousTime=time;
    const tx=Number(pressed.has('ArrowRight'))-Number(pressed.has('ArrowLeft'));
    const ty=Number(pressed.has('ArrowUp'))-Number(pressed.has('ArrowDown'));
    const tz=Number(zoomPressed.has('ArrowUp'))-Number(zoomPressed.has('ArrowDown'));
    const smooth=(current,target,seconds)=>current+(target-current)*(1-Math.exp(-dt/seconds));
    vx=smooth(vx,tx,tx?.55:.45);vy=smooth(vy,ty,ty?.55:.45);vz=smooth(vz,tz,tz?.9:.7);
    if(sphere){if(Math.abs(vx)+Math.abs(vy)>.002)sphere.adjustView(vx*.65*dt,vy*.65*dt);
      if(Math.abs(vz)>.002)sphere.zoomBy(-vz*34*dt);}
    if(pressed.size||zoomPressed.size||Math.abs(vx)+Math.abs(vy)+Math.abs(vz)>.003)
      movementFrame=requestAnimationFrame(tick);
    else{vx=vy=vz=0;previousTime=0;}
  };
  const keys=new Set(['ArrowLeft','ArrowRight','ArrowUp','ArrowDown']);
  function onKeyDown(e){
    if(e.target?.closest?.('.ppi-anchored-highlight'))return;
    if(e.target?.closest?.('#ppi-public-highlight-info'))return;
    if(autoSettingsPanel?.contains(e.target))return;
    if(e.target===autoButton || e.target===autoMobileButton)return;
    if(!keys.has(e.key)||e.altKey||e.metaKey||/INPUT|TEXTAREA|SELECT/.test(e.target?.tagName||''))return;
    if(!e.ctrlKey &&
       (e.key==='ArrowUp'||e.key==='ArrowDown')){
      beginFreePitchInteraction();
    }

    stopAutoRotation();
    if(e.ctrlKey && (e.key==='ArrowUp'||e.key==='ArrowDown'))zoomPressed.add(e.key);
    else pressed.add(e.key);
    e.preventDefault();e.stopPropagation();
    if(!movementFrame)movementFrame=requestAnimationFrame(tick);
  }
  function onKeyUp(e){
    if(e.target?.closest?.('.ppi-anchored-highlight')&&!pressed.has(e.key)&&!zoomPressed.has(e.key))return;
    if(e.target?.closest?.('#ppi-public-highlight-info'))return;
    if(!keys.has(e.key))return;
    pressed.delete(e.key);
    zoomPressed.delete(e.key);
    if(!pressed.size&&!zoomPressed.size)scheduleAutoRotation();
  }
  function clearKeys(){pressed.clear();zoomPressed.clear();}
  window.addEventListener('keydown',onKeyDown,true);
  window.addEventListener('keyup',onKeyUp,true);
  window.addEventListener('blur',clearKeys);
  document.addEventListener('visibilitychange',()=>{if(document.hidden)clearKeys();});
  // Capture manual input before it reaches the WebGL canvas.
  surface.addEventListener('pointerdown',event=>{
    beginFreePitchInteraction();
    manualPointers.add(event.pointerId);
    stopAutoRotation();
  },true);

  const finishAutoPointer=event=>{
    manualPointers.delete(event.pointerId);
    if(!manualPointers.size)scheduleAutoRotation();
  };

  surface.addEventListener('pointerup',finishAutoPointer,true);
  surface.addEventListener('pointercancel',finishAutoPointer,true);

  surface.addEventListener('wheel',()=>{
    scheduleAutoRotation();
  },{capture:true,passive:true});

  document.addEventListener('visibilitychange',()=>{
    if(document.hidden)stopAutoRotation();
    else scheduleAutoRotation();
  });

  const navToggle=byId('ppi-public-nav-toggle');
  navToggle.addEventListener('click',()=>{toggleNavigation();});
  byId('ppi-public-help').addEventListener('click',()=>{const panel=byId('ppi-public-guide');panel.hidden=!panel.hidden;});
  // Keep the pre-existing gyro side tab as the only control on touch devices.
  const mobileNav=byId('ppi-public-mobile-nav');
  const mobileFullscreen=byId('ppi-public-mobile-fullscreen');
  // PPI NAVIGATION FULLSCREEN FIX V1
  const navigationAllowed=()=>display.showNavigation!==false;
  const setNavigationOpen=open=>{
    const isOpen=navigationAllowed() && Boolean(open);
    nav.hidden=!isOpen;
    navToggle.setAttribute('aria-pressed',String(isOpen));
    mobileNav.setAttribute('aria-pressed',String(isOpen));
    mobileNav.title=isOpen?'Panorama-Übersicht ausblenden':'Panorama-Übersicht anzeigen';
    mobileNav.setAttribute('aria-label',mobileNav.title);
  };
  const toggleNavigation=()=>{
    if(!navigationAllowed()){
      setNavigationOpen(false);
      return;
    }
    setNavigationOpen(nav.hidden);
    setGyroPanelOpen(false);
  };
  mobileNav.addEventListener('click',toggleNavigation);
  mobileFullscreen.addEventListener('click',()=>{
    setGyroPanelOpen(false);
    toggleFullscreen();
  });

  if (root.dataset.invalid === '1') {viewer.hidden=false;status.textContent='Dieser Tour-Link ist nicht verfügbar oder wurde deaktiviert.';return;}
  const api = root.dataset.manifestUrl;
  const imageBase = root.dataset.imageUrl;
  const thumbBase = root.dataset.thumbUrl;
  const thumbnailUrl = id => thumbBase.replace(/\/0(?=\?|$)/, `/${encodeURIComponent(id)}`);
  let tour = null;




  let display = {};
  const radians = deg => Number(deg||0)*Math.PI/180;
  const originalImageUrl = id => imageBase.replace(/\/0(?=\?|$)/, `/${encodeURIComponent(id)}`);
  // Device-aware public tour previews. These endpoints retain the existing
  // token/password authorisation. Probe WebGL before requesting any panorama;
  // unknown capabilities fail conservatively, without enlarging decoded images.
  const optimizedImageBase=root.dataset.optimizedImageUrl||'';
  const serverPreviewEnabled=Boolean(optimizedImageBase) &&
    new URLSearchParams(window.location.search).get('ppi_server_preview')!=='0';
  function detectPanoramaCapabilities(){
    let maxTexture=4096;
    try {
      const probe=document.createElement('canvas');
      const gl=probe.getContext('webgl',{alpha:false,antialias:false,failIfMajorPerformanceCaveat:true});
      if(gl){maxTexture=Number(gl.getParameter(gl.MAX_TEXTURE_SIZE))||4096;
        gl.getExtension('WEBGL_lose_context')?.loseContext();}
    } catch (_) { /* Use the conservative profile if probing is unavailable. */ }
    const connection=navigator.connection;
    const memory=Number(navigator.deviceMemory)||0; // Not exposed by Firefox/Safari
    const cores=Number(navigator.hardwareConcurrency)||0;
    const constrained=mobile() || connection?.saveData===true ||
      ['slow-2g','2g','3g'].includes(connection?.effectiveType||'') ||
      (memory>0 && memory<6) || (cores>0 && cores<4);
    return {maxTexture,constrained,memory,cores};
  }
  const panoramaCapabilities=detectPanoramaCapabilities();
  let serverPreviewProfile=serverPreviewEnabled &&
    !panoramaCapabilities.constrained && panoramaCapabilities.maxTexture>=8192
    ? 'desktop':'mobile';
  let slowGpuUploads=0;
  function imageUrl(id, profile=serverPreviewProfile){
    return serverPreviewEnabled
      ? optimizedImageBase.replace(/\/0\/(?:mobile|desktop)(?=\?|$)/,`/${encodeURIComponent(id)}/${profile}`)
      : originalImageUrl(id);
  }
  // The browser's speculative cache and foreground always request the same
  // profile. If the profile changes, stale neighbours are evicted below.
  // The landing page may preload only the first panorama.
  const neighbourCache = new Map();
  // Opt-in diagnostic overlay: enable only with ?ppi_preload_debug=1.
  // No admin permissions, passwords, links or other private tour data displayed.
  // This runs locally in the browser and sends no diagnostics to the server.
  const preloadDebugEnabled = new URLSearchParams(window.location.search).get('ppi_preload_debug') === '1';
  const preloadDebugLog=[];
  let preloadDebugBox=null;
  let preloadDebugText=null;
  function preloadDebug(event, detail='') {
    if(!preloadDebugEnabled)return;
    const stamp=new Date().toLocaleTimeString('de-DE',{hour12:false});
    const line=`${stamp} · ${event}${detail?' · '+detail:''}`;
    preloadDebugLog.push(line);
    if(preloadDebugLog.length>60)preloadDebugLog.shift();
    if(preloadDebugText)preloadDebugText.textContent=preloadDebugLog.slice(-9).join('\n');
    console.info('[Photo Sphere Vorladen]',event,detail);
  }
  if(preloadDebugEnabled){
    preloadDebugBox=document.createElement('aside');
    preloadDebugBox.setAttribute('aria-label','Photo Sphere Vorlade-Diagnose');
    preloadDebugBox.style.cssText='position:fixed;z-index:2147483000;top:max(66px,env(safe-area-inset-top));left:8px;width:min(370px,calc(100vw - 16px));max-height:45dvh;overflow:auto;background:rgba(5,16,26,.93);color:#fff;border:1px solid #60b8ec;border-radius:10px;padding:10px;box-sizing:border-box;font:12px/1.55 system-ui,sans-serif;box-shadow:0 5px 25px #0008;pointer-events:auto;';
    const head=document.createElement('div');head.style.cssText='display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:5px;';
    const title=document.createElement('strong');title.textContent='Photo Sphere · Vorlade-Diagnose';
    const controls=document.createElement('span');controls.style.cssText='display:flex;gap:6px;';
    const copy=document.createElement('button');copy.type='button';copy.textContent='Kopieren';
    const close=document.createElement('button');close.type='button';close.textContent='×';
    for(const btn of [copy,close])btn.style.cssText='font:inherit;color:white;background:#28475b;border:1px solid #7793a5;border-radius:5px;padding:3px 7px;cursor:pointer;';
    copy.addEventListener('click',()=>{const output=preloadDebugLog.join('\n');
      if(navigator.clipboard?.writeText)navigator.clipboard.writeText(output).then(()=>{copy.textContent='Kopiert';}).catch(()=>{console.info(output);copy.textContent='In Konsole';});
      else{console.info(output);copy.textContent='In Konsole';}
    });
    close.addEventListener('click',()=>preloadDebugBox.remove());
    controls.append(copy,close);head.append(title,controls);
    preloadDebugText=document.createElement('pre');preloadDebugText.style.cssText='white-space:pre-wrap;overflow-wrap:anywhere;margin:0;max-height:30dvh;overflow:auto;color:#d7f0ff;font:11px/1.5 ui-monospace,monospace;';
    preloadDebugBox.append(head,preloadDebugText);root.append(preloadDebugBox);
    preloadDebug('Diagnose aktiv',`Nur dieser Browser / diese Seite · Automatische Server-Vorschau ${serverPreviewEnabled?`${serverPreviewProfile} (${serverPreviewProfile==='mobile'?'4096×2048':'8192×4096'}) · WebGL-Limit ${panoramaCapabilities.maxTexture}`:'aus'}`);
  }
  const cacheLimit = mobile() || serverPreviewProfile==='mobile' ? 1 : 2;
  function downgradePanorama(reason){
    if(!serverPreviewEnabled || serverPreviewProfile==='mobile')return false;
    serverPreviewProfile='mobile';
    preloadDebug('Automatisch auf 4096×2048 gewechselt',reason);
    clearTimeout(preloadTimer);

    ++ppiPreloadGeneration;

    for(const entry of neighbourCache.values()){

      ppiCancelPreloadEntry(entry);
    }

    neighbourCache.clear();
    return true;
  }
  function observeGpuUpload(detail){
    const match=String(detail).match(/^(\d+)\s*ms/);
    if(!match || serverPreviewProfile!=='desktop')return;
    const ms=Number(match[1]);
    slowGpuUploads=ms>=650?slowGpuUploads+1:0;
    if(slowGpuUploads>=2)downgradePanorama(`GPU-Upload wiederholt langsam (${ms} ms)`);
  }
  let preloadTimer = 0;
  // Keep only ONE prepared GPU-ready bitmap at a time (about 128 MiB desktop,
  // 32 MiB mobile at the configured texture limits). Other cached neighbours
  // retain their decoded JPEG only. Bitmaps are owned by their cache entries
  // until transferred to the viewer, and closed on eviction.
  function disposePrepared(entry){
    if(entry?.prepared){entry.prepared.close?.();entry.prepared=null;}
  }
  /* PPI PRELOAD RESOURCE CONTROL V4.15C */

  let ppiBackgroundBitmapBusy=false;

  let ppiPreloadGeneration=0;

  const ppiCancelPreloadEntry=entry=>{

    if(!entry)return;

    entry.stopSmall?.();
    entry.release?.();
    entry.image.onload=null;
    entry.image.onerror=null;

    const wasLoading=entry.status==='loading';

    entry.status='cancelled';

    const settle=entry.settle;

    entry.settle=null;

    if(wasLoading){

      settle?.(null);
    }

    disposePrepared(entry);

    entry.image.removeAttribute('src');
  };

  /* END PPI PRELOAD RESOURCE CONTROL V4.15C */

  async function prepareCachedBitmap(id,entry){
    if(
      ppiBackgroundBitmapBusy ||
      entry.preparing ||
      entry.prepared ||
      typeof createImageBitmap!=='function' ||
      !canPreload() ||
      entry.status!=='ready'
    )return;
    // Do not prepare additional bitmaps while another is kept in memory.
    if([...neighbourCache.values()].some(other=>other!==entry && (other.prepared||other.preparing)))return;
    const image=entry.image;
    const limit=Math.min(panoramaCapabilities.maxTexture,serverPreviewProfile==='mobile'?4096:8192);
    const factor=Math.min(1,limit/image.naturalWidth,limit/image.naturalHeight);
    // Avoid allocating a second full-resolution bitmap for small images.
    if(factor>=1)return;
    const width=Math.max(1,Math.floor(image.naturalWidth*factor));
    const height=Math.max(1,Math.floor(image.naturalHeight*factor));
    const start=performance.now();
    entry.preparing=true;

    ppiBackgroundBitmapBusy=true;
    preloadDebug('Textur im Hintergrund vorbereiten',`${id} · ${width}×${height}`);
    try{
      // Preserve the tested Firefox/WebGL flip correction from version .68.
      const bitmap=await createImageBitmap(image,{imageOrientation:'flipY',resizeWidth:width,resizeHeight:height,resizeQuality:'high'});
      if(neighbourCache.get(id)===entry && entry.status==='ready' && canPreload()){
        entry.prepared=bitmap;
        preloadDebug('Textur vorbereitet',`${id} · ${Math.round(performance.now()-start)} ms · ${width}×${height}`);
      }else bitmap.close?.();
    }catch(error){
      preloadDebug('Textur-Vorbereitung übersprungen',`${id} · ${error?.message||error}`);
    }finally{

      entry.preparing=false;

      ppiBackgroundBitmapBusy=false;
    }
  }
  const canPreload = () => !document.hidden && !navigator.connection?.saveData &&
    !['slow-2g','2g'].includes(navigator.connection?.effectiveType||'');
  // V7.12
  function switchStatus(){
    if(root.dataset.tourAdaptive!=='1')return 'Admin aus';
    if(!serverPreviewEnabled)return 'Server-Vorschau aus';
    if(navigator.connection?.saveData)return 'Datensparen';
    if(document.hidden)return 'Tab inaktiv';
    return canPreload()?'aktiv':'Verbindung zu langsam';
  }

  function adaptiveSwitch(){
    return root.dataset.tourAdaptive==='1' &&
      serverPreviewEnabled && canPreload();
  }

  function previewTargets(fromId,log=true){
    const linked = [...new Set(tour.links.filter(l=>Number(l.from)===Number(fromId))
      .map(l=>Number(l.to)).filter(id=>Number.isFinite(id)&&id!==Number(fromId)&&
        tour.images.some(img=>Number(img.id)===id)))].slice(0,cacheLimit);
    const priority=timed?.nextId(true);
    if(log)preloadDebug('Weiter-Ziel',fromId+' → '+(priority||'kein Routenziel'));
    if(priority){
      const pos=linked.indexOf(priority);
      if(pos>=0)linked.splice(pos,1);
      linked.unshift(priority);
      if(linked.length>cacheLimit)linked.pop();
    }
    return linked;
  }

  const ahead=new Map();

  function retainPreviews(id){
    if(!adaptiveSwitch()){
      pruneAhead();
      return;
    }

    const ids=previewTargets(id,false).slice(
      0,mobile()?1:2
    );

    pruneAhead([id,...ids]);

    for(const next of ids){
      if(next===id || ahead.has(next))continue;

      const e=neighbourCache.get(next);
      const p=e?.previewJob;

      if(!p || e.upgrading || (p.done && !p.ok))continue;

      e.previewJob=null;
      ahead.set(next,p);
    }
  }

  function pruneAhead(keep=[]){
    for(const [id,p] of ahead){
      if(keep.includes(id))continue;
      ahead.delete(id);
      p.stop('verworfen');
    }
  }

  window.addEventListener('pagehide',()=>pruneAhead());

  document.addEventListener('visibilitychange',()=>{
    if(document.hidden)pruneAhead();
  });

  function smallPicture(id,early){
    const pic=new Image(),p={pic};
    const url=new URL(thumbnailUrl(id),document.baseURI);

    url.searchParams.set('cover','1');
    url.searchParams.set('planet','1');

    const since=performance.now();

    preloadDebug(
      early?'Vorschau vorausladen':'Vorschau direkt',
      String(id)
    );

    p.ready=new Promise(resolve=>{
      p.stop=reason=>finish(false,reason);

      function finish(ok,reason){
        if(p.done)return;

        p.done=true;
        p.ok=ok;

        pic.onload=pic.onerror=null;

        if(!ok){
          pic.removeAttribute('src');

          if(ahead.get(id)===p)ahead.delete(id);
        }

        preloadDebug(
          'Vorschau',
          id+' · '+reason+' · '+
          Math.round(performance.now()-since)+' ms'
        );

        resolve(ok?pic:null);
      }

      pic.onload=()=>{
        const w=pic.naturalWidth,h=pic.naturalHeight;
        const ok=w>=800 && w===2*h;

        finish(
          ok,
          (ok?'bereit ':'Format ungeeignet ')+w+'×'+h
        );
      };

      pic.onerror=()=>finish(
        false,'Lade- oder Bildfehler'
      );

      pic.decoding='async';
      pic.fetchPriority=early?'low':'high';
      pic.src=url.href;
    });

    return p;
  }

  async function warmSmall(fromId,token){
    if(!tour || token!==loaderToken ||
       current!==fromId || !adaptiveSwitch())return;

    const ids=previewTargets(fromId).slice(
      0,mobile()?1:2
    );

    pruneAhead(ids);

    for(const id of ids){
      if(token!==loaderToken ||
         current!==fromId || !adaptiveSwitch())return;

      if(id===fromId || neighbourCache.has(id))continue;

      let p=ahead.get(id);
      if(p)preloadDebug('Vorschau behalten',id+(p.ok?' · bereit':' · läuft'));

      if(!p){
        p=smallPicture(id,true);
        ahead.set(id,p);
      }

      await p.ready;
    }
  }

  function switchPreview(id,e){
    let p=ahead.get(id);

    if(p){
      ahead.delete(id);

      p.pic.fetchPriority='high';

      preloadDebug(
        'Vorschau übernommen',
        id+(p.ok?' · bereit':' · läuft')
      );
    }else{
      p=smallPicture(id,false);
    }

    e.previewJob=p;
    e.small=p.pic;
    e.smallOK=!!p.ok;

    e.smallReady=p.ready.then(img=>{
      e.smallOK=!!img;
      return img;
    });

    e.stopSmall=()=>e.previewJob===p && p.stop(
      e.status==='ready'?'Vollbild zuerst':'abgebrochen'
    );

    e.promise.then(e.stopSmall,e.stopSmall);
  }

  function switchFrame(e){
    if(!e.smallReady || e.status==='ready')return e.promise;
    return Promise.race([e.promise,e.smallReady.then(img=>img||e.promise)]);
  }
  function loadCachedImage(id,done,progress=null){
      if(progress)routePreview(id);
      const image=new Image();
      const entry={image,status:'loading',profile:serverPreviewProfile};
      // A foreground navigation can subscribe to this exact in-flight image.
      // Promise always settles (including errors/evictions), without an
      // unhandled rejection or a second request for the same JPEG.
      entry.promise=new Promise(resolve=>{entry.settle=resolve;});
      neighbourCache.set(id,entry);
      const started=performance.now();preloadDebug('Vorladen gestartet',`${id} · ${serverPreviewEnabled?`Server-Vorschau (${serverPreviewProfile==='mobile'?'4096×2048':'8192×4096'})`:'Original'}`);
      image.onload=()=>{
        if(neighbourCache.get(id)!==entry)return;
        entry.release?.();
        entry.status=image.naturalWidth>0?'ready':'error';
        preloadDebug(entry.status==='ready'?'Vollständig vorgeladen':'Vorladen fehlgeschlagen',`${id} · ${Math.round(performance.now()-started)} ms · ${image.naturalWidth}×${image.naturalHeight}`);
        if(entry.status==='error')neighbourCache.delete(id);
        if(entry.status==='ready'){
          // A full-resolution 120 MP original causes a visible UI hitch while
          // createImageBitmap resizes it, even though the Promise is async.
          // Never do that expensive work during free panorama navigation.
          // Server-optimized derivatives (normally already 4096/8192 wide)
          // keep the existing fast cache path unchanged.
          const preferred=serverPreviewProfile==='mobile'?4096:8192;
          const needsResize=image.naturalWidth>preferred||image.naturalHeight>preferred;
          if(needsResize){
            preloadDebug('Texturvorbereitung bis zum Wechsel verschoben',
              `${id} · ${image.naturalWidth}×${image.naturalHeight} · Panorama bleibt bedienbar`);
          }else{
            entry.preparePromise=prepareCachedBitmap(id,entry);
          }
        }
        const settle=entry.settle;

        entry.settle=null;

        image.onload=null;
        image.onerror=null;

        settle?.(entry.status==='ready'?image:null);

        done();
      };
      image.onerror=()=>{

        if(neighbourCache.get(id)!==entry)return;

        preloadDebug('Vorladen fehlgeschlagen',String(id));
        if(neighbourCache.get(id)===entry)neighbourCache.delete(id);
        ppiCancelPreloadEntry(entry);

        done();
      };
      entry.url=imageUrl(id,entry.profile);
      if(!progress && adaptiveSwitch())switchPreview(id,entry);
      if(!progress || !window.XMLHttpRequest || !window.URL?.createObjectURL){
        image.src=entry.url;
        return;
      }
      const xhr=new XMLHttpRequest();
      let blobUrl=null;
      entry.progress=progress;
      entry.release=()=>{
        xhr.onload=xhr.onerror=xhr.onabort=xhr.onprogress=null;
        if(xhr.readyState!==4)xhr.abort();
        if(blobUrl)URL.revokeObjectURL(blobUrl);
        entry.release=entry.progress=null;
      };
      const fail=()=>image.onerror?.();
      try{
        xhr.open('GET',entry.url);
        xhr.responseType='blob';
        xhr.onerror=xhr.onabort=fail;
        xhr.onprogress=e=>{
          if(!e.lengthComputable || !e.total)return;
          if(entry.ratio==null)preloadDebug('Downloadgröße bekannt',e.total+' Bytes');
          entry.ratio=Math.min(1,e.loaded/e.total);
          entry.progress?.(entry.ratio);
        };
        xhr.onload=()=>{
          if(xhr.status!==200 || !xhr.response?.size)return fail();
          try{
            entry.downloadMs=performance.now()-entry.sentAt;
            entry.bytes=xhr.response.size;
            blobUrl=URL.createObjectURL(xhr.response);
            image.src=blobUrl;
          }catch(e){fail();}
        };
        entry.sentAt=performance.now();
        xhr.send();
      }catch(e){fail();}
  }

  // V7.1
  let startClick=null;
  // V7.8: keep the landing cover independent of the playback route.
  let quickImage=cover;
  function routePreview(id){
    if(id!==quickId || quickImage===cover || quickImage.src ||
       navigator.connection?.saveData)return;
    const url=new URL(thumbnailUrl(id),document.baseURI);
    url.searchParams.set('cover','1');
    url.searchParams.set('planet','1');
    quickImage.onload=()=>preloadDebug('Routenvorschau bereit',
      id+' · '+quickImage.naturalWidth+'×'+quickImage.naturalHeight);
    quickImage.onerror=()=>preloadDebug('Routenvorschau fehlt',String(id));
    quickImage.src=url.href;
  }
  let quickId=null;
  async function firstFrame(id,e){
    if(id!==quickId)return e.promise;
    const small=async()=>{
      await new Promise(r=>setTimeout(r,Math.max(0,500-(performance.now()-(e.sentAt??startClick)))));
      if(e.status!=='loading' || e.ratio>=.8)return e.promise;
      if(!quickImage.complete){
        try{await quickImage.decode();}catch(err){return e.promise;}
      }
      if(e.status!=='loading' || e.ratio>=.8 || quickImage.naturalWidth<800 ||
         quickImage.naturalWidth!==2*quickImage.naturalHeight)return e.promise;
      return quickImage;
    };
    return Promise.race([e.promise,small()]);
  }

  async function sharpen(id,e,camera,token,preview=quickImage){
    const active=()=>token===loaderToken && camera===sphere && current===id;
    let ticket=null;
    try{
      const full=await e.promise;
      if(!active())return;
      if(!full)throw Error('Download fehlgeschlagen');
      if(full.naturalWidth<=preview.naturalWidth){
        preloadDebug('Keine höhere Auflösung',String(id));
        return;
      }
      await e.preparePromise;
      const live=typeof camera.blendQuality==='function';
      preloadDebug('Detailtextur vorbereiten',live?(startZoom?'im Anflug':'nach Anflug'):'alter Renderer');
      for(let attempt=0;attempt<2 && active();attempt++){
        while(active() && (document.hidden || (!live && (startZoom || performance.now()<planetQuietUntil))))
          await new Promise(r=>setTimeout(r,160));
        if(!active())return;
        ticket=await camera.prepareNextTexture(full,e.prepared,live);
        if(ticket || !document.hidden)break;
      }
      if(!active())return;
      if(!ticket)throw Error('Textur nicht verfügbar');
      const frame=()=>new Promise(r=>requestAnimationFrame(r));
      if(!matchMedia('(prefers-reduced-motion: reduce)').matches){
        const t=await frame();
        if(!active())return;
        let prev=performance.now(),fadeGap=0;
        preloadDebug('Schärfe einblenden',startZoom?'im Anflug · 1200 ms':'nach Anflug · 1200 ms');
        while(active()){
          const now=performance.now();
          fadeGap=Math.max(fadeGap,now-prev);
          prev=now;
          const u=Math.min(1,Math.max(0,(now-t)/1200));
          const amount=u*u*(3-2*u);
          if(!(live?camera.blendQuality(ticket,amount):
               camera.blendNextTexture(ticket,camera.getView(),amount)))
            throw Error('Überblendung fehlgeschlagen');
          if(u>=1)break;
          await frame();
        }
        if(active())preloadDebug('Schärfeverlauf','Frame-Abstand max. '+Math.round(fadeGap)+' ms');
      }
      if(!active())return;
      if(!camera.commitNextTexture(ticket))throw Error('Übernahme fehlgeschlagen');
      ticket=null;
      preloadDebug('Volle Qualität aktiv',id+' · '+full.naturalWidth+'×'+full.naturalHeight);
    }catch(err){
      if(active())preloadDebug('Vorschau bleibt aktiv',String(err));
    }finally{
      if(ticket)camera.cancelNextTexture(ticket);
      if(neighbourCache.get(id)===e){
        neighbourCache.delete(id);
        disposePrepared(e);
      }
      if(active())scheduleNeighbourPreload(id);
    }
  }
  function warmStart(fallback){
    let timer=0,used=false;

    const line=document.createElement('i');
    line.setAttribute('aria-hidden','true');
    line.style.cssText='position:absolute;bottom:2px;left:8%;width:84%;height:2px;background:#0075b9;border-radius:2px;pointer-events:none';
    function launch(){
      timer=0;
      if(used || document.hidden || landing.hidden || current!==null ||
         navigator.connection?.saveData)return;
      const id=Number(timedSetup(true)??fallback);
      if(!tour.images.some(x=>Number(x.id)===id) || neighbourCache.has(id))return;
      used=true;
      const since=performance.now();
      preloadDebug('Seitenaufruf bis Vorladen',Math.round(since)+' ms');
      preloadDebug('Startbild vorladen',String(id));
      startButton.style.position='relative';
      startButton.append(line);
      if(!matchMedia('(prefers-reduced-motion: reduce)').matches)
        line.animate?.([{opacity:.25},{opacity:1}],{duration:900,direction:'alternate',iterations:Infinity});
      loadCachedImage(id,()=>{
        line.remove();
        const e=neighbourCache.get(id);
        if(e?.status!=='ready')return;
        if(!landing.hidden)e.image.decode?.().catch(()=>{});
        if(!preloadDebugEnabled)return;
        const url=new URL(e.url,document.baseURI).href;
        const t=performance.getEntriesByName(url,'resource')
          .filter(x=>x.startTime>=since-2).pop();
        const bytes=e.bytes || t?.encodedBodySize || 0;
        const ms=e.downloadMs ?? t?.duration;
        const size=bytes?' · '+(bytes/1048576).toFixed(2)+' MiB':'';
        const cached=t?.deliveryType==='cache' ||
          (t?.transferSize===0 && t?.encodedBodySize>0);
        const speed=cached?' · Browsercache':
          bytes && ms>0?' · Ø '+(bytes*.008/ms).toFixed(2)+' Mbit/s':'';
        preloadDebug('Startbild geladen',id+' · '+Math.round(performance.now()-since)+' ms'+size+speed);
      },ratio=>{
        line.getAnimations?.().forEach(a=>a.cancel());
        line.style.transformOrigin='left';
        line.style.transform='scaleX('+ratio+')';
      });
      const entry=neighbourCache.get(id);
      if(entry)entry.since=since;
      fetchTourZoomSettings();
    }
    function arm(){
      if(!used && !timer && !document.hidden && !landing.hidden)
        timer=setTimeout(launch,0);
    }
    function stop(){
      used=true;
      clearTimeout(timer);
      line.remove();
      document.removeEventListener('visibilitychange',arm);
    }
    document.addEventListener('visibilitychange',arm);
    window.addEventListener('pagehide',stop,{once:true});
    startButton.addEventListener('click',stop,{once:true});
    arm();
  }

  function preloadNeighbours(fromId) {
    if(neighbourCache.get(Number(fromId))?.upgrading)return;

    const generation=++ppiPreloadGeneration;

    clearTimeout(preloadTimer);
    if(!tour || !canPreload()){preloadDebug('Vorladen übersprungen','Seite inaktiv oder Datensparen');return;}
    preloadDebug('Nachbarn prüfen',`von ${fromId}`);
    const linked=previewTargets(fromId);
    preloadDebug('Ziele gefunden',linked.length?linked.join(', '):'Keine direkten Verbindungen');
    // Do not retain more decoded JPEGs than needed, especially on mobile.
    for(const [id,entry] of neighbourCache){
      if(!linked.includes(id)){
        preloadDebug('Cache aufräumen',String(id));

        ppiCancelPreloadEntry(entry);

        neighbourCache.delete(id);
      }
    }
    // Fetch serially: large 360° JPEGs must not compete for memory/bandwidth.
    const next=(index)=>{
      if(
        generation!==ppiPreloadGeneration ||
        index>=linked.length ||
        current!==Number(fromId) ||
        !canPreload()
      )return;
      const id=linked[index],existing=neighbourCache.get(id);
      if(existing){preloadDebug('Bereits im Cache',`${id} (${existing.status})`);next(index+1);return;}
      loadCachedImage(id,()=>next(index+1));
    };
    next(0);
  }
  // Background preload only after the foreground image is ready and the page
  // has been idle. Serial downloads; at most one on mobile or two on desktop.
  // Never start before the visitor starts the tour, and never on data-saver / 2G.
  function scheduleNeighbourPreload(id){
    clearTimeout(preloadTimer);
    if(!canPreload()){preloadDebug('Vorladen deaktiviert','Datensparen, Verbindung oder Tab inaktiv');return;}
    preloadDebug('Vorladen geplant',`${id} · in ${mobile()?'1,0':'2,2'} s`);
    const token=loaderToken;
    preloadTimer=setTimeout(function launch(){
      preloadTimer=0;
      if(token!==loaderToken || current!==Number(id) || document.hidden)return;
      const wait=startZoom?.planet?200:planetQuietUntil-performance.now();
      if(wait>0){
        preloadTimer=setTimeout(launch,Math.ceil(wait));
        return;
      }
      preloadNeighbours(id);
    },mobile()?1000:2200);
  }

  // V7.2/3: keep the landing visible until the first WebGL frame.
  function finishStart(veil,token){
    requestAnimationFrame(()=>{
      if(!veil.isConnected)return;
      const end=()=>{
        if(!veil.isConnected)return;
        if(veil===landing)landing.hidden=true;
        veil.remove();
        if(token===loaderToken)revealGyroGrip();
      };
      if(token!==loaderToken || !veil.animate ||
         matchMedia('(prefers-reduced-motion: reduce)').matches)return end();
      const duration=veil===landing?400:260;
      const fade=veil.animate([{opacity:1},{opacity:0}],{duration,easing:'ease-in-out',fill:'forwards'});
      fade.onfinish=fade.oncancel=end;
      setTimeout(end,duration+120);
    });
  }
  function showLoader(id){
    const veil=document.createElement('div');veil.className='ppi-sphere-loading';
    veil.setAttribute('role','status');veil.setAttribute('aria-live','polite');
    const preview=document.createElement('div');preview.className='ppi-sphere-loading-preview';
    // Public, token-scoped route: never request an authenticated core preview.
    preview.style.backgroundImage=`linear-gradient(rgba(0,0,0,.30),rgba(0,0,0,.42)),url("${thumbnailUrl(id)}")`;
    // Match the Files/Photos viewer: a muted blurred backdrop and a second,
    // clearer preview that fills from top to bottom before the soft crossfade.
    // This is a visual readiness effect, not a fabricated download percentage.
    const progressPreview=document.createElement('div');progressPreview.className='ppi-sphere-loading-progress-preview';
    progressPreview.style.backgroundImage=preview.style.backgroundImage;
    const content=document.createElement('div');content.className='ppi-sphere-loading-content';
    const spinner=document.createElement('div');spinner.className='ppi-sphere-loading-spinner';spinner.setAttribute('aria-hidden','true');
    const title=document.createElement('div');title.textContent='Panorama wird geladen …';
    const detail=document.createElement('div');detail.className='ppi-sphere-loading-detail';detail.textContent='360°-Ansicht wird vorbereitet';
    const track=document.createElement('div');track.className='ppi-sphere-loading-track';
    const fill=document.createElement('div');fill.className='ppi-sphere-loading-fill';track.append(fill);
    content.append(spinner,title,detail,track);veil.append(preview,progressPreview,content);surface.append(veil);
    return veil;
  }
  function finishLoader(veil,token){
    if(token!==loaderToken||!veil?.isConnected)return;
    requestAnimationFrame(()=>requestAnimationFrame(()=>{
      if(token!==loaderToken||!veil.isConnected)return;
      // First the soft preview fills top-to-bottom, as in Files/Photos;
      // then crossfade gently to the ready, sharp WebGL panorama.
      const preview=veil.querySelector('.ppi-sphere-loading-progress-preview');
      if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches && preview){
        preview.classList.add('ppi-sphere-loading-preview-complete');
        setTimeout(()=>{
          if(token!==loaderToken||!veil.isConnected)return;
          veil.classList.add('ppi-sphere-loading-done');
        },560);
      }else veil.classList.add('ppi-sphere-loading-done');
      veil.addEventListener('transitionend',event=>{
        if(event.target===veil && event.propertyName==='opacity')veil.remove();
      });
      setTimeout(()=>veil.remove(),1250);
      revealGyroGrip();
    }));
  }

  // PPI_CINEMA_MODE_0465
  // Nur obere Leisten ausblenden.
  // Navigation, Hotspots und Gyro bleiben unverändert.

  const cinemaTopbar=byId('ppi-public-topbar');
  const cinemaToggle=byId('ppi-public-cinema-toggle');
  const cinemaGuide=byId('ppi-public-guide');

  let cinemaTimer=0;


  /* PPI CINEMA MOUSEOVER V1 */

  // V5G.7.1 - glass toolbar and direct mouse hover
  const iconBar=cinemaTopbar.querySelector('.ppi-public-toolbar');
  function applyTourGlass(element){
    if(!element)return;
    const css=element.style;
    const blur='blur(12px) saturate(135%)';
    css.setProperty('background-color','transparent','important');
    css.setProperty('background-image','linear-gradient(155deg,rgba(69,96,113,.30),rgba(7,21,37,.30) 85%)','important');
    css.setProperty('backdrop-filter',blur,'important');
    css.setProperty('-webkit-backdrop-filter',blur,'important');
    css.setProperty('box-shadow','inset 0 0 0 1px #ffffff38,0 3px 12px #0002','important');
  }
  applyTourGlass(iconBar);
  const titleBox=cinemaTopbar.querySelector('.ppi-public-tourname');
  applyTourGlass(titleBox);
  if(titleBox)titleBox.style.textShadow='0 1px 3px #000b';
  let menuHoverTimer=0;
  function cancelMenuHover(){
    clearTimeout(menuHoverTimer);
    menuHoverTimer=0;
  }
  cinemaToggle.addEventListener('pointerdown',cancelMenuHover);
  window.addEventListener('blur',cancelMenuHover);

  let cinemaStarted=false;
  const ppiCinemaHoverTargets=new Set();
  function ppiClearCinemaHover(){
    cancelMenuHover();
    ppiCinemaHoverTargets.clear();
  }
  function ppiCinemaHoverEnter(event){
    if(event.pointerType!=='mouse' || cinemaToggle.hidden || document.hidden)return;
    if(cinemaTopbar.classList.contains('ppi-cinema-hidden')){
      if(event.currentTarget!==cinemaToggle || event.buttons || !cinemaStarted)return;
      cancelMenuHover();
      menuHoverTimer=setTimeout(()=>{
        menuHoverTimer=0;
        if(document.hidden || cinemaToggle.hidden ||
           !cinemaToggle.matches(':hover') ||
           !cinemaTopbar.classList.contains('ppi-cinema-hidden'))return;
        ppiCinemaHoverTargets.add(cinemaToggle);
        clearCinemaTimer();
        setCinemaVisible(true);
      },120);
      return;
    }
    ppiCinemaHoverTargets.add(event.currentTarget);
    clearCinemaTimer();
  }

  function cinemaReady(){
    if(cinemaStarted)return;
    cinemaStarted=true;
    cinemaToggle.hidden=false;
    setCinemaVisible(true);
    scheduleCinemaMode(4000);
  }

  function menuGlass(button){
    if(!button)return;
    const reduced=matchMedia('(prefers-reduced-motion: reduce)');
    const art=getComputedStyle(button).backgroundImage;
    const icon=art.includes('url(')?art+',':'';
    let near=0,level=-1,frame=0,x=0,y=0,touch=0;
    function paint(){
      const lit=touch || button.matches(':focus-visible');
      const n=lit?1:near;
      if(level===n)return;
      const ms=reduced.matches || level<0?0:n>level?300:800;
      level=n;
      const alpha=.32+.62*n;
      const bg=(.10+.20*n)/alpha;
      const blur='blur('+(4+8*n)+'px) saturate('+(100+35*n)+'%)';
      const style=button.style;
      style.setProperty('transition','opacity '+ms+'ms,backdrop-filter '+ms+'ms','important');
      style.setProperty('opacity',String(alpha),'important');
      style.setProperty('background-color','transparent','important');
      style.setProperty('background-image',icon+'linear-gradient(155deg,rgba(69,96,113,'+bg+'),rgba(7,21,37,'+bg+') 85%)','important');
      style.setProperty('backdrop-filter',blur,'important');
      style.setProperty('-webkit-backdrop-filter',blur,'important');
      style.setProperty('box-shadow','inset 0 0 0 1px #ffffff38,0 3px 12px #0002','important');
    }
    function measure(){
      frame=0;
      const r=button.getBoundingClientRect();
      const dx=Math.max(r.left-x,0,x-r.right);
      const dy=Math.max(r.top-y,0,y-r.bottom);
      near=r.width && r.height?Math.max(0,1-Math.hypot(dx,dy)/120):0;
      paint();
    }
    function rest(){
      cancelAnimationFrame(frame);
      frame=0;
      near=0;
      clearTimeout(touch);
      touch=0;
      paint();
    }
    window.addEventListener('pointermove',ev=>{
      if(ev.pointerType!=='mouse' || button.hidden || document.hidden)return;
      x=ev.clientX;
      y=ev.clientY;
      if(!frame)frame=requestAnimationFrame(measure);
    },{passive:true,capture:true});
    button.addEventListener('pointerdown',ev=>{
      if(ev.pointerType==='mouse')return;
      clearTimeout(touch);
      touch=setTimeout(()=>{touch=0;paint();},3000);
      paint();
    },{passive:true});
    button.addEventListener('focus',paint);
    button.addEventListener('blur',paint);
    document.documentElement.addEventListener('pointerleave',rest);
    window.addEventListener('blur',rest);
    window.addEventListener('pagehide',rest);
    window.addEventListener('resize',rest);
    paint();
  }
  // V5G.11 - keep the native return link and its activation.
  for(const home of document.querySelectorAll('a[href*="#ppi-tour-card-"]')){
    if(!/^#ppi-tour-card-[a-f0-9]{64}$/.test(home.hash))continue;
    if(home.origin!==location.origin)continue;
    const matchHomeShape=()=>{
      const radius=getComputedStyle(cinemaToggle).borderRadius;
      if(radius)home.style.setProperty('border-radius',radius,'important');
    };
    matchHomeShape();
    window.addEventListener('resize',matchHomeShape,{passive:true});
    home.style.setProperty('border-color','transparent','important');
    home.style.setProperty('color','#fff','important');
    if(!home.getAttribute('aria-label'))home.setAttribute('aria-label','Zurück zur Startseite');
    menuGlass(home);
  }
  menuGlass(cinemaToggle);
  if(mobile())menuGlass(gyroGrip);

  function ppiCinemaHoverLeave(event){
    if(event.currentTarget===cinemaToggle)cancelMenuHover();

    if(event.pointerType!=='mouse')return;

    ppiCinemaHoverTargets.delete(
      event.currentTarget
    );

    if(ppiCinemaHoverTargets.size)return;

    if(!cinemaTopbar.classList.contains(
      'ppi-cinema-hidden'
    )){

      scheduleCinemaMode(400);
    }
  }

  /* END PPI CINEMA MOUSEOVER V1 */

  function clearCinemaTimer(){
    if(cinemaTimer)clearTimeout(cinemaTimer);
    cinemaTimer=0;
  }

  function setCinemaVisible(visible){
    cinemaTopbar.classList.toggle(
      'ppi-cinema-hidden',!visible
    );

    cinemaToggle.title=visible
      ?'Menüs ausblenden'
      :'Menüs einblenden';

    cinemaToggle.setAttribute(
      'aria-label',cinemaToggle.title
    );

    cinemaToggle.setAttribute(
      'aria-pressed',String(visible)
    );
  }

  function scheduleCinemaMode(delay=4000){
    clearCinemaTimer();

    if(cinemaToggle.hidden || document.hidden)return;

    cinemaTimer=setTimeout(()=>{
      cinemaTimer=0;

      if(document.hidden)return;

      // Keep the toolbar open during mouse interaction.
      if(ppiCinemaHoverTargets.size)return;

      // Do not hide controls while a submenu is open.
      if(autoPanelOpen || castAssistantOpen()){
        scheduleCinemaMode();
        return;
      }

      // Hilfe während des Lesens nicht ausblenden.
      if(cinemaGuide && !cinemaGuide.hidden){
        scheduleCinemaMode();
        return;
      }

      // Tastaturbedienung respektieren.
      if(cinemaTopbar.contains(document.activeElement)
          && document.activeElement.matches(':focus-visible')){
        scheduleCinemaMode();
        return;
      }

      setCinemaVisible(false);
    },delay);
  }

  function resetCinemaMode(){
    ppiClearCinemaHover();
    clearCinemaTimer();
    setCinemaVisible(true);
    cinemaToggle.hidden=true;
  }

  cinemaToggle.addEventListener('click',()=>{

    ppiClearCinemaHover();
    const currentlyHidden=cinemaTopbar.classList.contains(
      'ppi-cinema-hidden'
    );

    setCinemaVisible(currentlyHidden);

    if(currentlyHidden)scheduleCinemaMode();
    else clearCinemaTimer();
  });


  const ppiCinemaHoverElements=[
    cinemaToggle,
    cinemaTopbar.querySelector('.ppi-public-toolbar'),
    cinemaTopbar.querySelector('.ppi-public-tourname')
  ].filter(Boolean);

  for(const element of ppiCinemaHoverElements){

    element.addEventListener(
      'pointerenter',ppiCinemaHoverEnter
    );

    element.addEventListener(
      'pointerleave',ppiCinemaHoverLeave
    );

    element.addEventListener(
      'pointercancel',ppiCinemaHoverLeave
    );
  }

  document.addEventListener('visibilitychange',()=>{

    if(document.hidden){
      ppiClearCinemaHover();
    }
  });

  window.addEventListener(
    'pagehide',ppiClearCinemaHover,{once:true}
  );

  cinemaTopbar.addEventListener('click',()=>{
    if(!cinemaTopbar.classList.contains('ppi-cinema-hidden')){
      scheduleCinemaMode();
    }
  });

  document.addEventListener('visibilitychange',()=>{
    if(document.hidden){
      clearCinemaTimer();
    }else if(!cinemaToggle.hidden &&
             !cinemaTopbar.classList.contains('ppi-cinema-hidden')){
      scheduleCinemaMode();
    }
  });


  // PPI_FULLSCREEN_CURSOR_0465
  // Mauszeiger nach 3 Sekunden ohne Bewegung im Vollbild
  // ausblenden; bei Bewegung sofort wieder anzeigen.

  const cursorTour = byId('ppi-public-tour');
  let cursorHideTimer = 0;
  let cursorPointerX = null;
  let cursorPointerY = null;

  function cursorIsTourFullscreen() {
    const full = document.fullscreenElement;
    return Boolean(
      full &&
      (full === cursorTour ||
       cursorTour.contains(full) ||
       full.contains(cursorTour))
    );
  }

  function cursorShow() {
    cursorTour.classList.remove('ppi-cursor-hidden');
  }

  function cursorClearTimer() {
    if (cursorHideTimer) clearTimeout(cursorHideTimer);
    cursorHideTimer = 0;
  }

  function cursorOverControl() {
    if (cursorPointerX === null || cursorPointerY === null) {
      return false;
    }

    const element = document.elementFromPoint(
      cursorPointerX, cursorPointerY
    );

    return Boolean(
      element &&
      cursorTour.contains(element) &&
      element.closest(
        'button, a, input, select, textarea, ' +
        '[role="button"], [role="link"]'
      )
    );
  }

  function cursorScheduleHide() {
    cursorClearTimer();

    if (!cursorIsTourFullscreen() || document.hidden) {
      cursorShow();
      return;
    }

    cursorHideTimer = setTimeout(() => {
      cursorHideTimer = 0;

      if (!cursorIsTourFullscreen() || document.hidden) {
        cursorShow();
        return;
      }

      // Bedienelemente sollen mit der Maus erreichbar bleiben.
      if (cursorOverControl()) {
        cursorShow();
        return;
      }

      if (cursorTour.contains(document.activeElement) &&
          document.activeElement.matches(':focus-visible')) {
        cursorShow();
        return;
      }

      cursorTour.classList.add('ppi-cursor-hidden');
    }, 3000);
  }

  function cursorOnMove(event) {
    if (event.pointerType &&
        event.pointerType !== 'mouse' &&
        event.pointerType !== 'pen') return;

    cursorPointerX = event.clientX;
    cursorPointerY = event.clientY;

    cursorShow();
    cursorScheduleHide();
  }

  function cursorOnFullscreenChange() {
    cursorClearTimer();
    cursorShow();
    cursorPointerX = null;
    cursorPointerY = null;

    if (cursorIsTourFullscreen()) {
      cursorScheduleHide();
    }
  }

  function cursorOnVisibilityChange() {
    cursorShow();
    cursorScheduleHide();
  }

  window.addEventListener(
    'pointermove', cursorOnMove, { passive: true }
  );

  document.addEventListener(
    'fullscreenchange', cursorOnFullscreenChange
  );

  document.addEventListener(
    'visibilitychange', cursorOnVisibilityChange
  );

  cursorTour.addEventListener('focusin', () => {
    cursorShow();
    cursorScheduleHide();
  });

  window.addEventListener('pagehide', () => {
    cursorClearTimer();
    cursorShow();

    window.removeEventListener('pointermove', cursorOnMove);
    document.removeEventListener(
      'fullscreenchange', cursorOnFullscreenChange
    );
    document.removeEventListener(
      'visibilitychange', cursorOnVisibilityChange
    );
  }, { once: true });


  /* PPI TOWN SIGN HIGHLIGHT V3 */
  // PPI SHARED ANCHOR V4.0
  // Gemeinsame Geometrie und Animation fuer
  // Objektgebunden und Ortsschild.
  /* PPI INDIVIDUAL HIGHLIGHT DESIGN V1 */

  function ppiIndividualHighlightStyle(item){

    return ppiResolvePanoramaHighlightStyle(
      item?.highlightStyle,
      ppiEffectiveHighlightStyle
    );
  }

  function ppiIsAnchoredStyle(style){

    return style==='anchored' ||
           style==='town-sign';
  }

  function ppiUsesAnchoredHighlight(){

    const image=tour?.images?.find(
      item=>Number(item.id)===Number(current)
    );

    return Array.isArray(image?.highlights) &&
      image.highlights.slice(0,20).some(
        item=>ppiHighlightIsVisible(item) &&
          ppiIsAnchoredStyle(
            ppiIndividualHighlightStyle(item)
          )
      );
  }


  /* PPI TOWN SIGN FIXED POLE V6.0 */

  const ppiTownSignFixedStem=60;

  /* PPI TOWN SIGN FIXED GEOMETRY V6.3 */

  /* PPI TOWN SIGN ZOOM STEM V6.4 */

  const ppiTownSignZoomInStem=60;
  const ppiTownSignZoomOutStem=30;

  function ppiTownSignZoomStem(fov,limits){

    const min=limits?.min;
    const max=limits?.max;

    if(![fov,min,max].every(Number.isFinite) ||
       max<=min){

      return ppiTownSignZoomInStem;
    }

    const t=Math.max(
      0,Math.min(1,(fov-min)/(max-min))
    );

    return ppiTownSignZoomInStem+
      (ppiTownSignZoomOutStem-
       ppiTownSignZoomInStem)*t;
  }

  function ppiFixedTownSignRect(
    point,width,height,fov,limits,depthScale=1
  ){

    const stem=
      ppiTownSignZoomStem(fov,limits)*depthScale;

    return {
      x:point.x-width/2,
      y:point.y-stem-height,
      w:width,
      h:height
    };
  }

  function ppiFixedTownSignPath(point,rect){

    return `M ${point.x} ${point.y}
            L ${point.x} ${rect.y+rect.h}`;
  }

  /* END PPI TOWN SIGN ZOOM STEM V6.4 */

  function ppiTownSignPath(point,rect,joint=null){
    const x=rect.x+rect.w/2;
    const y=rect.y+rect.h/2<point.y
      ? rect.y+rect.h : rect.y;

    const dx=x-point.x;
    const dy=y-point.y;

    const bendX=point.x+dx*.18;
    const bendY=point.y+dy*.55;

    /* PPI ANCHOR JOINT V1.1 */

    if(joint){
      joint.setAttribute(
        'transform',
        `translate(${bendX} ${bendY})`
      );
    }

    /* END PPI ANCHOR JOINT V1.1 */

    return `M ${point.x} ${point.y}
            L ${bendX} ${bendY}
            L ${x} ${y}`;
  }
  /* END PPI TOWN SIGN HIGHLIGHT V3 */

  /* PPI ANCHORED HIGHLIGHT V2 */
  /* PPI SPATIAL HIGHLIGHT SCALE V11 */

  function ppiSpatialDepthScale(pitch){

    return ppiSharedSpatialDepthScale(pitch);
  }

  /* END PPI SPATIAL HIGHLIGHT SCALE V11 */

  const ppiAnchorStates=new Map();
  let ppiAnchorLastView=null;

  let ppiAnchorFailedToken=null;

  function ppiAnchorProject(point,view,overscan=0){
    if(![point?.yaw,point?.pitch,view?.yaw,view?.pitch,view?.fov,view?.width,view?.height].every(Number.isFinite) ||
       Math.abs(point.yaw)>Math.PI || Math.abs(point.pitch)>1.54 ||
       view.fov<=0 || view.fov>=180 || view.width<=0 || view.height<=0)return null;
    const d=Math.atan2(Math.sin(point.yaw-view.yaw),Math.cos(point.yaw-view.yaw));
    const c=Math.cos(point.pitch),s=Math.sin(point.pitch);
    const cp=Math.cos(view.pitch),sp=Math.sin(view.pitch);
    const z=s*sp+c*cp*Math.cos(d);
    if(z<=.03)return null;
    const tan=Math.tan(view.fov*Math.PI/360);
    const x=view.width/2*(1+c*Math.sin(d)/(z*tan));
    const y=view.height/2*(1-(s*cp-c*sp*Math.cos(d))/(z*tan)*view.width/view.height);
    if(!Number.isFinite(x)||!Number.isFinite(y)||x<6-overscan||y<6-overscan||x>view.width-6+overscan||y>view.height-6+overscan)return null;
    return {x,y,distance:Math.abs(d),score:Math.acos(Math.max(-1,Math.min(1,z)))};
  }



  /* PPI TOWN SIGN ZOOM V3.6 */

  function ppiTownSignStem(w,fov,limits){
    const near=w<600?60:80;
    const far=w<600?24:32;

    const min=limits?.min;
    const max=limits?.max;

    if(![fov,min,max].every(Number.isFinite) ||
       max<=min)return near;

    const t=Math.max(
      0,Math.min(1,(fov-min)/(max-min))
    );

    return near+(far-near)*t;
  }

  /* END PPI TOWN SIGN ZOOM V3.6 */


  /* PPI SMOOTH HIGHLIGHT MOTION V5.1 */

  function ppiSmoothAnchorShift(x,w){

    const reference=Math.min(80,w*.15);

    if(!Number.isFinite(x) ||
       !Number.isFinite(w) ||
       reference<=0){

      return 0;
    }

    // Preserve the established movement around
    // the center of the panorama.

    const raw=(x-w/2)*.45;

    const magnitude=Math.abs(raw);

    const knee=reference*.75;

    if(magnitude<=knee){

      return raw;
    }

    // Gradually reduce relative movement speed.
    // Unlike a hard clamp, the slope never reaches 0.

    const extra=magnitude-knee;

    const softness=reference*.5;

    const compressed=
      knee+
      extra*.35+
      softness*.65*
        (1-Math.exp(-extra/softness));

    return Math.sign(raw)*compressed;
  }

  /* END PPI SMOOTH HIGHLIGHT MOTION V5.1 */

  function ppiAnchorLayout(point,w,h,lw,lh,cw,ch,top=8,bottom=8,townSign=false,townFov=NaN,townLimits=null,fixedTownSign=false,depthScale=1){
    const clamp=(v,a,b)=>Math.max(a,Math.min(Math.max(a,b),v));
    const left=8,right=Math.max(left,w-8);
    const t=Math.max(8,Math.min(top,h-8));
    const b=Math.max(t,h-Math.max(8,bottom));
    const x=point.x,y=point.y;
    const stem=(fixedTownSign
      ? ppiTownSignFixedStem
      : townSign
        ? ppiTownSignStem(w,townFov,townLimits)
        : 22)*depthScale;

    // Die Tafel folgt der Kamera mit einer anderen
    // Verschiebung als der fest projizierte Anker.
    // PPI TOWN SIGN RELATIVE MOTION V3.5
    // Anker rechts: Tafel weiter rechts.
    // Anker mittig: Tafel mittig.
    // Anker links: Tafel weiter links.
    const shift=fixedTownSign
      ? 0
      : townSign
        ? ppiSmoothAnchorShift(x,w)*.50
        : 0;

    /* PPI FREE LABEL MOTION V4.4 */
    const labelX=x-lw/2+shift;

    const above=y-stem-lh;

    // PPI HIGHLIGHT NATURAL CLIPPING V5.5
    // Keep the label above its projected anchor.
    // The viewport clips overflowing parts.

    const labelY=above;
    const label={x:labelX,y:labelY,w:lw,h:lh};
    let card=null;
    if(cw>0&&ch>0){
      const rightX=Math.max(x+28,labelX+lw+14);
      const leftX=Math.min(x-28-cw,labelX-14-cw);
      const cardY=clamp(y-ch/2,t,b-ch);
      if(rightX+cw<=right)card={x:rightX,y:cardY,w:cw,h:ch};
      else if(leftX>=left)card={x:leftX,y:cardY,w:cw,h:ch};
      else {
        const below=Math.max(y+26,labelY+lh+12);
        const over=Math.min(y-26-ch,labelY-ch-12);
        const fitsBelow=below+ch<=b;
        const fitsAbove=over>=t;
        // On narrow screens place the card above/below the label, not over it.
        const cy=fitsBelow?below:fitsAbove?over:((b-labelY-lh>=labelY-t)?labelY+lh+12:labelY-ch-12);
        card={x:clamp(x-cw/2,left,right-cw),y:clamp(cy,t,b-ch),w:cw,h:ch};
      }
    }
    return {label,card};
  }


  /* PPI MULTI ANCHOR V4.1 */


  /* PPI HIGHLIGHT MOTION V5.2 */

  let ppiAnchorMotionYaw=null;
  let ppiAnchorMotionDirection=0;
  let ppiAnchorMotionToken=null;

  function ppiTrackAnchorDirection(view){

    if(ppiAnchorMotionToken!==loaderToken ||
       !ppiAnchorLastView){

      ppiAnchorMotionYaw=null;
      ppiAnchorMotionDirection=0;
      ppiAnchorMotionToken=loaderToken;
    }

    if(!Number.isFinite(view.yaw))return;

    if(Number.isFinite(ppiAnchorMotionYaw)){

      const difference=view.yaw-ppiAnchorMotionYaw;

      const delta=Math.atan2(
        Math.sin(difference),
        Math.cos(difference)
      );

      // Keep the last direction while stationary.

      if(Math.abs(delta)>0.000001){

        ppiAnchorMotionDirection=Math.sign(delta);
      }
    }

    ppiAnchorMotionYaw=view.yaw;
  }

  function ppiAnchorVisibilityLimit(
    active,point,view,direction
  ){

    const approaching=Boolean(
      view &&
      direction &&
      Number.isFinite(point?.x) &&
      (point.x-view.width/2)*direction>0
    );

    // Earlier appearance on the approaching side.
    // Separate thresholds prevent flickering.

    if(approaching){
      return active?19:18;
    }

    // Existing exit and re-entry thresholds.

    // PPI HIGHLIGHT MOTION V5.3
    // Fade earlier on the departing side.
    // Keep hysteresis to prevent repeated fading.
    if(direction){
      return active?8:7;
    }

    // Preserve the initial stationary behaviour.
    return active?14:13;
  }

  /* END PPI HIGHLIGHT MOTION V5.2 */


  function ppiAnchorVisibleFraction(rect,view){

    if(!rect || !view)return 1;

    if(![rect.x,rect.y,rect.w,rect.h,
         view.width,view.height].every(Number.isFinite)
       || rect.w<=0 || rect.h<=0)return 0;

    const width=Math.max(
      0,
      Math.min(view.width,rect.x+rect.w)-
      Math.max(0,rect.x)
    );

    const height=Math.max(
      0,
      Math.min(view.height,rect.y+rect.h)-
      Math.max(0,rect.y)
    );

    return width*height/(rect.w*rect.h);
  }

  function ppiAnchorPhase(
    state,point,now,reduced=false,view=null,rect=null
  ){

    /* PPI MULTI ANCHOR FADE V4.2 */
    /* PPI HIGHLIGHT FADE V5.4 */

    if(!point)return 'hide';

    const active=state &&
      !state.fresh &&
      !Number.isFinite(state.fadeSince);

    const limit=ppiAnchorVisibilityLimit(
      active,point,view,ppiAnchorMotionDirection
    )*Math.PI/180;

    // Allow partial clipping at every viewport edge.
    // Use hysteresis to prevent repeated fading.

    const fraction=ppiAnchorVisibleFraction(
      rect?.label??rect,view
    );

    const inside=fraction>=(active?.30:.40);

    if(inside && point.distance<=limit){
      return 'show';
    }

    if(!state || state.fresh || reduced){
      return 'hide';
    }

    if(Number.isFinite(state.fadeSince) &&
       now-state.fadeSince>=500){

      return 'hide';
    }

    return 'fade';
  }

  /* PPI HIGHLIGHT DEPTH ORDER 0.4.74 V2 */

  function ppiHighlightDepthOrder(pitch){

    const depth=ppiSharedSpatialDepthScale(pitch);

    return Math.max(
      1,Math.round(depth*100000)
    );
  }

  /* END PPI HIGHLIGHT DEPTH ORDER 0.4.74 V2 */

  function ppiAnchorNodes(index,item){

    const template=byId(
      'ppi-anchored-highlight-template'
    );

    if(!template?.content?.firstElementChild){
      throw new Error(
        'Highlight-Vorlage fehlt.'
      );
    }

    const layer=
      template.content.firstElementChild.cloneNode(true);

    const q=selector=>layer.querySelector(selector);

    const n={
      layer,
      label:q('.ppi-anchor-label'),
      card:q('.ppi-anchor-card'),
      close:q('.ppi-anchor-close'),
      dot:q('.ppi-anchor-dot'),
      labelLine:q('.ppi-anchor-label-line'),
      joint:q('.ppi-anchor-joint'),
      cardLine:q('.ppi-anchor-card-line'),
      svg:q('svg'),
      name:q('.ppi-anchor-name'),
      title:q('.ppi-anchor-heading strong'),
      description:q('.ppi-anchor-description')
    };

    if(Object.values(n).some(value=>!value)){
      throw new Error(
        'Highlight-Vorlage unvollstaendig.'
      );
    }

    // Unique IDs for accessibility and DOM access.

    layer.id='ppi-anchored-highlight-'+index;

    n.card.id='ppi-anchor-description-card-'+index;
    n.title.id='ppi-anchor-title-'+index;

    n.label.setAttribute(
      'aria-controls',n.card.id
    );

    n.card.setAttribute(
      'aria-labelledby',n.title.id
    );

    const style=ppiIndividualHighlightStyle(item);

    layer.dataset.highlightStyle=style;

    layer.dataset.highlightIndex=String(index);
    layer.dataset.visible='false';
    layer.dataset.immediate='true';

    layer.inert=true;

    layer.setAttribute('aria-hidden','true');

    const name=typeof item.name==='string' &&
      item.name.trim()
        ? item.name
        : 'Highlight '+(index+1);

    const description=
      typeof item.description==='string'
        ? item.description.trim()
        : '';

    n.name.textContent=name;
    n.title.textContent=name;
    n.label.title=name;

    wrapDescription(n.description);
    n.description.textContent=description;

    /* PPI COMPACT TOWN SIGN V4.7 */

    if(style==='town-sign'){

      const excerpt=n.label.querySelector(
        '.ppi-town-sign-excerpt'
      );

      if(excerpt){

        const chars=Array.from(
          description.replace(/\s+/g,' ').trim()
        );

        /* PPI TOWN SIGN DEFAULT TEXT V5.0 */

        excerpt.textContent=chars.length
          ? chars.slice(0,90).join('')+
            (chars.length>90?'…':'')
          : 'Informationen über diesen besonderen Ort';
      }
    }

    n.label.disabled=!description;

    layer.dataset.hasDescription=
      String(Boolean(description));

    n.card.hidden=true;

    n.cardLine.setAttribute('hidden','');

    template.before(layer);

    const state={
      token:loaderToken,
      index,
      style,
      n,
      open:false,
      fadeSince:null,
      fresh:true
    };

    ppiAnchorStates.set(index,state);

    n.label.addEventListener('click',()=>{

      ppiAnchorSetOpen(
        state,!state.open
      );
    });

    n.close.addEventListener('click',()=>{

      ppiAnchorSetOpen(state,false);

      if(n.label.isConnected){
        n.label.focus({preventScroll:true});
      }
    });

    layer.addEventListener('keydown',event=>{

      if(event.key!=='Escape'||!state.open)return;

      event.preventDefault();
      event.stopPropagation();

      ppiAnchorSetOpen(state,false);

      if(n.label.isConnected){
        n.label.focus({preventScroll:true});
      }
    });

    return state;
  }

  function ppiAnchorRemove(index){

    const state=ppiAnchorStates.get(index);

    if(!state)return;

    const layer=state.n.layer;

    if(layer.contains(document.activeElement)){
      surface.focus({preventScroll:true});
    }

    stopEntrance(layer);
    layer.remove();
    ppiAnchorStates.delete(index);
  }

  function ppiAnchorHide(){

    for(const index of ppiAnchorStates.keys()){
      ppiAnchorRemove(index);
    }

    ppiAnchorLastView=null;
  }

  function ppiAnchorSetOpen(state,open){

    if(ppiAnchorStates.get(state.index)!==state ||
       state.n.layer.dataset.visible!=='true'){

      return;
    }

    open=Boolean(open)&&!state.n.label.disabled;

    function set(target,value){

      target.open=value;

      target.n.card.hidden=!value;

      target.n.label.setAttribute(
        'aria-expanded',String(value)
      );

      if(!value){
        target.n.cardLine.setAttribute('hidden','');
      }
    }

    // Keep at most one expanded description.

    if(open){

      for(const other of ppiAnchorStates.values()){

        if(other!==state&&other.open){
          set(other,false);
        }
      }
    }

    set(state,open);

    if(open){
      timed?.interruptCountdown();
      state.n.description.scrollTop=0;
    }

    if(ppiAnchorLastView){
      ppiAnchorUpdate(ppiAnchorLastView);
    }
  }

  // =================================================
  // COLLISION AVOIDANCE
  // Only the label is moved, never its anchor.
  // =================================================

  function ppiAnchorOverlap(a,b,gap=8){

    const x=Math.min(
      a.x+a.w,b.x+b.w
    )+gap-Math.max(a.x,b.x);

    const y=Math.min(
      a.y+a.h,b.y+b.h
    )+gap-Math.max(a.y,b.y);

    return Math.max(0,x)*Math.max(0,y);
  }

  function ppiAnchorAvoidCollision(
    rect,occupied,w,h,top,bottom
  ){

    if(!occupied.length)return rect;

    // Never push a partially clipped label
    // back into the viewport.

    if(rect.x<0 || rect.y<0 ||
       rect.x+rect.w>w ||
       rect.y+rect.h>h){

      return rect;
    }

    const clamp=(v,a,b)=>
      Math.max(a,Math.min(Math.max(a,b),v));

    const minY=Math.max(8,Math.min(top,h-8));

    const maxY=Math.max(
      minY,h-Math.max(8,bottom)-rect.h
    );

    const gap=8;

    const make=(x,y)=>({
      ...rect,x,y
    });

    const overlap=candidate=>occupied.reduce(
      (sum,other)=>
        sum+ppiAnchorOverlap(candidate,other,gap),
      0
    );

    const initial=make(rect.x,rect.y);

    let best=initial;
    let bestOverlap=overlap(best);
    let bestDistance=0;

    // Preserve the original layout whenever possible.

    if(bestOverlap===0)return best;

    function consider(x,y){

      const candidate=make(x,y);

      // Real collisions may be resolved sideways
      // or upwards, but never by flipping below
      // the original label position.

      if(candidate.x<0 || candidate.y<0 ||
         candidate.x+candidate.w>w ||
         candidate.y+candidate.h>h ||
         candidate.y>rect.y){

        return;
      }
      const area=overlap(candidate);

      const dx=candidate.x-rect.x;
      const dy=candidate.y-rect.y;

      // Prefer short moves and vertical staggering.

      const distance=dx*dx*1.25+dy*dy;

      if(area<bestOverlap-1e-6 ||
         (Math.abs(area-bestOverlap)<1e-6 &&
          distance<bestDistance)){

        best=candidate;
        bestOverlap=area;
        bestDistance=distance;
      }
    }

    for(const other of occupied){

      const above=other.y-rect.h-gap;
      const below=other.y+other.h+gap;

      const left=other.x-rect.w-gap;
      const right=other.x+other.w+gap;

      consider(rect.x,above);
      consider(rect.x,below);

      consider(left,rect.y);
      consider(right,rect.y);

      consider(left,above);
      consider(left,below);
      consider(right,above);
      consider(right,below);
    }

    return best;
  }

  /* PPI MOBILE ANCHOR COLLISION V3.2 */

  function ppiMobileAnchorCollision(
    rect,point,occupied,w,h
  ){

    const initial={
      ...rect,
      collisionScale:1
    };

    if(!occupied.length)return initial;

    // Preserve natural clipping at viewport edges.
    if(rect.x<0 || rect.y<0 ||
       rect.x+rect.w>w ||
       rect.y+rect.h>h)return initial;

    const maxX=24;
    const maxY=40;
    const gap=6;

    const center=rect.x+rect.w/2;
    const base=rect.y+rect.h;

    function crosses(a,b,r){

      let lo=0;
      let hi=1;

      for(const [start,delta,min,max] of [
        [a.x,b.x-a.x,r.x,r.x+r.w],
        [a.y,b.y-a.y,r.y,r.y+r.h]
      ]){

        if(Math.abs(delta)<1e-8){
          if(start<min || start>max)return false;
          continue;
        }

        let t1=(min-start)/delta;
        let t2=(max-start)/delta;

        if(t1>t2)[t1,t2]=[t2,t1];

        lo=Math.max(lo,t1);
        hi=Math.min(hi,t2);

        if(lo>hi)return false;
      }

      return true;
    }

    function cost(candidate,dx,dy,scale){

      const end={
        x:candidate.x+candidate.w/2,
        y:candidate.y+candidate.h
      };

      let penalty=
        dx*dx*.9+
        dy*dy*.65+
        (1-scale)*(1-scale)*12000;

      for(const other of occupied){

        const overlap=ppiAnchorOverlap(
          candidate,other,gap
        );

        penalty+=overlap*2.5;

        if(crosses(point,end,other)){
          penalty+=1800;
        }

        if(other.anchorPoint){

          const otherEnd={
            x:other.x+other.w/2,
            y:other.y+other.h
          };

          if(crosses(
            other.anchorPoint,otherEnd,candidate
          )){
            penalty+=1800;
          }

          if(Math.abs(
            point.x-other.anchorPoint.x
          )<Math.max(candidate.w,other.w)){

            const order=
              point.y-other.anchorPoint.y;

            const labelOrder=
              end.y-otherEnd.y;

            if(Math.abs(order)>3 &&
               order*labelOrder<0){

              penalty+=10000+
                Math.abs(labelOrder)*50;
            }
          }
        }
      }

      return penalty;
    }

    let best=initial;
    let bestCost=cost(initial,0,0,1);

    if(bestCost===0)return best;

    for(const scale of [1,.95,.90,.85]){

      const lw=rect.w*scale;
      const lh=rect.h*scale;

      for(const dx of [0,-8,8,-16,16,-24,24]){

        for(const dy of [
          0,-8,8,-16,16,-24,24,-32,32,-40,40
        ]){

          if(Math.abs(dx)>maxX ||
             Math.abs(dy)>maxY)continue;

          const candidate={
            ...rect,
            x:center-lw/2+dx,
            y:base-lh+dy,
            w:lw,
            h:lh,
            collisionScale:scale
          };

          if(candidate.x<0 ||
             candidate.y<0 ||
             candidate.x+lw>w ||
             candidate.y+lh>h)continue;

          if(candidate.y+lh>point.y-4)continue;

          const value=cost(
            candidate,dx,dy,scale
          );

          if(value<bestCost-1e-6){
            best=candidate;
            bestCost=value;
          }
        }
      }
    }

    return best;
  }


  function ppiMobileAnchorSmooth(
    state,rect,target,point,now,reduced
  ){

    const previous=state.mobileCollision;

    const desired={
      dx:target.x+target.w/2-
        (rect.x+rect.w/2),

      dy:target.y+target.h-
        (rect.y+rect.h),

      scale:target.collisionScale||1,
      time:now
    };

    const elapsed=previous
      ? Math.max(
          0,Math.min(100,now-previous.time)
        )
      : 100;

    const factor=
      !previous || reduced || state.fresh
        ? 1
        : 1-Math.exp(-elapsed/90);

    const interpolate=(a,b)=>
      a+(b-a)*factor;

    const smooth={
      dx:previous
        ? interpolate(previous.dx,desired.dx)
        : desired.dx,

      dy:previous
        ? interpolate(previous.dy,desired.dy)
        : desired.dy,

      scale:previous
        ? interpolate(previous.scale,desired.scale)
        : desired.scale,

      time:now
    };

    smooth.dx=Math.max(
      -24,Math.min(24,smooth.dx)
    );

    smooth.dy=Math.max(
      -40,Math.min(40,smooth.dy)
    );

    smooth.scale=Math.max(
      .85,Math.min(1,smooth.scale)
    );

    const w=rect.w*smooth.scale;
    const h=rect.h*smooth.scale;

    const result={
      ...rect,
      x:rect.x+rect.w/2-w/2+smooth.dx,
      y:rect.y+rect.h-h+smooth.dy,
      w,h,
      collisionScale:smooth.scale
    };

    if(rect.x<0 || rect.y<0 ||
       rect.x+rect.w>state.mobileWidth ||
       rect.y+rect.h>state.mobileHeight){

      state.mobileCollision=null;

      return {...rect,collisionScale:1};
    }

    if(result.x<0 || result.y<0 ||
       result.x+w>state.mobileWidth ||
       result.y+h>state.mobileHeight ||
       result.y+h>point.y-4){

      state.mobileCollision=desired;
      return target;
    }

    state.mobileCollision=smooth;

    return result;
  }

  /* END PPI MOBILE ANCHOR COLLISION V3.2 */

  // =================================================
  // SHARED FRAME UPDATE
  // =================================================


  /* PPI REALISTIC TOWN SIGN V4.6 */

  /* PPI NATURAL TOWN SIGN TEXT V4.9 */

  function ppiTownSignFitSize(max,min,fits){

    for(let size=max;size>min;size-=.5){

      if(fits(size))return size;
    }

    return min;
  }

  function ppiFitTownSignText(state,view){

    if(state.style!=='town-sign')return;

    const name=state.n.name;
    const face=name.closest('.ppi-sign-face');

    if(!face)return;

    const excerpt=face.querySelector(
      '.ppi-town-sign-excerpt'
    );

    const hasDescription=Boolean(
      excerpt?.textContent.trim()
    );

    const key=[
      view.width,
      view.height,
      name.textContent,
      excerpt?.textContent||''
    ].join(':');

    // No repeated measurements during normal rotation.

    if(state.townSignTextKey===key)return;

    const css=getComputedStyle(face);

    const numeric=(key,fallback)=>
      parseFloat(css.getPropertyValue(key))||fallback;

    const availableHeight=
      face.clientHeight-
      (parseFloat(css.paddingTop)||0)-
      (parseFloat(css.paddingBottom)||0);

    const availableWidth=
      face.clientWidth-
      (parseFloat(css.paddingLeft)||0)-
      (parseFloat(css.paddingRight)||0);

    if(availableWidth<=0 ||
       availableHeight<=0)return;

    // Keep realistic town sign proportions.
    const titleHeight=availableHeight*.55;

    const descriptionHeight=availableHeight*.45;

    function fit(element,max,min,height,lineHeight){

      if(!element||height<=0)return false;

      const properties=[
        'display',
        'maxHeight',
        'height',
        'alignSelf',
        'webkitLineClamp'
      ];

      const previous=Object.fromEntries(
        properties.map(
          key=>[key,element.style[key]]
        )
      );

      try{

        // Temporarily measure the complete text,
        // without the normal two-line clipping.

        element.style.display='block';
        element.style.maxHeight='none';
        element.style.height='auto';
        element.style.alignSelf='start';
        element.style.webkitLineClamp='unset';

        if(element.clientWidth<=0)return false;

        const fits=candidate=>{

            element.style.fontSize=candidate+'px';

            const measured=
              element.getBoundingClientRect().height/
              (state.renderedDepthScale||1);

            const allowed=Math.min(
              height,
              candidate*lineHeight*2
            );

            return (
              measured<=allowed+.25 &&
              element.scrollWidth<=
                element.clientWidth+1
            );
          };
        let size=ppiTownSignFitSize(max,min,fits);
        if(element===name && max>titleMax && size<titleMax)
          size=ppiTownSignFitSize(titleMax,min,fits);

        element.style.fontSize=size+'px';

        return true;

      }finally{

        // Restore normal clipping and grid alignment.

        for(const key of properties){

          element.style[key]=previous[key];
        }
      }
    }

    const titleMax=hasDescription
      ? numeric('--ppi-town-title-max',12)
      : numeric('--ppi-town-title-only-max',12);

    // V6.6: only enlarge a single short line, with a hard 15% cap.
    const font=getComputedStyle(name);
    const ctx=ppiFitTownSignText.context??=document.createElement('canvas').getContext('2d');
    let boost=0;
    if(ctx){
      ctx.font=font.fontWeight+' '+titleMax+'px '+font.fontFamily;
      const ratio=ctx.measureText(name.textContent.trim()).width/availableWidth;
      boost=.15*cap((.76-ratio)/.31,0,1);
    }
    const titleReady=fit(
      name,
      boost>0?titleMax*(1+boost):titleMax,
      numeric('--ppi-town-title-min',5.5),
      titleHeight,
      1.1
    );

    const descriptionReady=!hasDescription||fit(
      excerpt,
      numeric('--ppi-town-description-max',6),
      numeric('--ppi-town-description-min',3),
      descriptionHeight,
      1.15
    );

    // Cache only successful measurements.

    if(titleReady&&descriptionReady){

      state.townSignTextKey=key;
    }
  }

  /* END PPI NATURAL TOWN SIGN TEXT V4.9 */

  /* END PPI REALISTIC TOWN SIGN V4.6 */

  function ppiAnchorUpdate(view){
    if(timed?.omit())return;
    if(introAt===null)return;
    const exiting=timed?.leaving();
    if(exiting && !timed.fadingAnchors())return;

    if(!ppiUsesAnchoredHighlight() ||
       display.showHighlights===false ||
       !autoReady ||
       !view?.ready ||
       surface.hidden ||
       viewer.hidden ||
       document.hidden ||
       startZoom){

      ppiAnchorHide();

      return;
    }

    const image=tour?.images?.find(
      item=>Number(item.id)===Number(current)
    );

    const items=Array.isArray(image?.highlights)
      ? image.highlights.slice(0,20)
      : [];

    const now=performance.now();

    const reduced=window.matchMedia(
      '(prefers-reduced-motion: reduce)'
    ).matches;

    ppiTrackAnchorDirection(view);

    ppiAnchorLastView=view;

    const visible=[];

    const bottom=nav.hidden
      ? 8
      : Math.min(
          view.height*.35,
          nav.offsetHeight+24
        );

    const top=Math.min(56,view.height*.15);

    const available=Math.max(
      80,view.height-top-bottom-12
    );

    const maxCard=Math.min(
      260,available,
      Math.max(100,view.height*.46)
    );

    const limits=sphere?.getZoomLimits?.();

    // Remove stale panorama states.

    for(const [index,state] of ppiAnchorStates){

      if(state.token!==loaderToken ||
         index>=items.length){

        ppiAnchorRemove(index);
      }
    }

    // Independently project every highlight.
    // cameraEnabled is deliberately NOT checked here.

    for(let index=0;index<items.length;index++){

      const item=items[index];

      if(!ppiHighlightIsVisible(item) ||
         !ppiIsAnchoredStyle(
           ppiIndividualHighlightStyle(item)
         )){

        ppiAnchorRemove(index);

        continue;
      }

      let state=ppiAnchorStates.get(index);
      if(exiting && (!state || state.fresh))continue;

      const valid=Number.isFinite(item?.fov) &&
        item.fov>0 && item.fov<180;

      const overscan=state
        ? Math.min(
            128,
            Math.max(
              48,
              Math.min(view.width,view.height)*.2
            )
          )
        : 0;

      const point=valid
        ? ppiAnchorProject(item,view,overscan)
        : null;

      const phase=ppiAnchorPhase(
        state?.fresh?null:state,
        point,now,reduced,view
      );

      if(phase==='hide'){

        ppiAnchorRemove(index);

        continue;
      }

      if(!state){
        state=ppiAnchorNodes(index,item);
      }

      const n=state.n;

      n.layer.style.setProperty(
        '--ppi-anchor-card-max',
        maxCard+'px'
      );

      ppiFitTownSignText(state,view);

      const depthScale=
        ppiCombinedHighlightScale(
          item.pitch,
          display.highlightSize,display.highlightZones
        );

      state.depthScale=depthScale;

      const depthOrder=String(
        ppiHighlightDepthOrder(item.pitch)
      );

      if(n.layer.style.zIndex!==depthOrder){
        n.layer.style.zIndex=depthOrder;
      }


      const lw=n.label.offsetWidth*depthScale;
      const lh=n.label.offsetHeight*depthScale;

      const cw=state.open
        ? n.card.offsetWidth : 0;

      const ch=state.open
        ? n.card.offsetHeight : 0;

      // Reuse V4.0 motion, zoom and stem geometry.

      const layout=ppiAnchorLayout(
        point,
        view.width,view.height,
        lw,lh,cw,ch,
        top,bottom,true,
        view.fov,limits,
        state.style==='town-sign',
        depthScale
      );

      if(state.style==='town-sign'){

        layout.label=ppiFixedTownSignRect(
          point,lw,lh,view.fov,limits,depthScale
        );
      }

      visible.push({
        state,point,layout
      });
    }

    // Stable ordering prevents unnecessary changes
    // when the camera continues rotating.

    const mobileCollision=view.width<=767;

    visible.sort((a,b)=>
      Number(b.state.open)-Number(a.state.open) ||
      (mobileCollision
        ? a.point.y-b.point.y
        : 0) ||
      a.state.index-b.state.index
    );

    const occupied=[];

    // Reserve the open description card.

    for(const entry of visible){

      if(entry.layout.card){

        occupied.push(entry.layout.card);
      }
    }

    for(const entry of visible){

      const {state,point,layout}=entry;

      const n=state.n;

      if(state.style!=='town-sign'){

        if(mobileCollision){

          const natural=layout.label;

          state.mobileWidth=view.width;
          state.mobileHeight=view.height;

          const target=ppiMobileAnchorCollision(
            natural,point,occupied,
            view.width,view.height
          );

          layout.label=ppiMobileAnchorSmooth(
            state,natural,target,point,now,reduced
          );

        }else{

          state.mobileCollision=null;

          layout.label=ppiAnchorAvoidCollision(
            layout.label,occupied,
            view.width,view.height,
            top,bottom
          );
        }
      }

      /* PPI LABEL EDGE FADE V4.4 */

      // Evaluate the final rectangle, including
      // any displacement caused by other labels.

      const phase=ppiAnchorPhase(
        state.fresh?null:state,
        point,now,reduced,view,
        layout.label
      );

      if(phase==='hide'){

        // A newly created label may not yet fit
        // inside the display. Keep it invisible
        // until it enters the permitted area.

        if(!state.fresh){
          ppiAnchorRemove(state.index);
        }

        continue;
      }

      if(phase==='fade'){

        if(!Number.isFinite(state.fadeSince)){
          state.fadeSince=now;
        }

      }else{

        state.fadeSince=null;
      }

      occupied.push(
        mobileCollision
          ? {...layout.label,anchorPoint:point}
          : layout.label
      );

      const depthScale=state.depthScale||1;

      const labelScale=depthScale*
        (layout.label.collisionScale||1);

      const move=(element,x,y,scale=1)=>{

        element.style.transformOrigin='0 0';

        element.style.transform=
          `translate3d(${x.toFixed(2)}px,${y.toFixed(2)}px,0) scale(${scale})`;
      };

      // Exact original projection.
      // Collision handling never changes these values.

      move(
        n.dot,
        point.x-6*depthScale,
        point.y-6*depthScale,
        depthScale
      );

      move(
        n.label,
        layout.label.x,
        layout.label.y,
        labelScale
      );

      state.renderedDepthScale=labelScale;

      // Preserve the original stroke width as reference.

      const strokeWidth=parseFloat(
        getComputedStyle(n.labelLine).strokeWidth
      );

      if(!Number.isFinite(state.baseStemWidth) &&
         Number.isFinite(strokeWidth)){

        state.baseStemWidth=strokeWidth;
      }

      if(Number.isFinite(state.baseStemWidth)){

        n.labelLine.style.strokeWidth=
          state.baseStemWidth*depthScale+'px';
      }

      n.svg.setAttribute(
        'viewBox',
        `0 0 ${view.width} ${view.height}`
      );

      if(state.style==='town-sign'){

        n.joint.setAttribute('hidden','');

        n.svg.setAttribute(
          'preserveAspectRatio','none'
        );

        n.labelLine.setAttribute(
          'vector-effect','non-scaling-stroke'
        );

        n.labelLine.setAttribute(
          'd',
          ppiFixedTownSignPath(point,layout.label)
        );

      }else{

        /* PPI INFO BOARD STRAIGHT LINE V6.1 */

        n.joint.setAttribute('hidden','');

        const endX=
          layout.label.x+layout.label.w/2;

        const endY=
          layout.label.y+layout.label.h;

        /* PPI INFO BOARD PIVOT V6.2 */

        if(!n.boardPivot){

          n.boardPivot=n.dot.cloneNode(true);

          n.boardPivot.classList.add(
            'ppi-info-board-pivot'
          );

          n.boardPivot.setAttribute(
            'aria-hidden','true'
          );

          n.layer.insertBefore(
            n.boardPivot,n.label
          );
        }

        move(
          n.boardPivot,
          endX-n.boardPivot.offsetWidth*labelScale/2,
          endY-n.boardPivot.offsetHeight*labelScale/2,
          labelScale
        );

        n.labelLine.setAttribute(
          'd',
          `M ${point.x} ${point.y}
           L ${endX} ${endY}`
        );
      }

      if(layout.card){

        const r=layout.card;

        move(n.card,r.x,r.y);

        const x=Math.max(
          r.x,Math.min(r.x+r.w,point.x)
        );

        const y=Math.max(
          r.y,Math.min(r.y+r.h,point.y)
        );

        n.cardLine.setAttribute(
          'd',
          `M ${point.x} ${point.y} L ${x} ${y}`
        );

        n.cardLine.removeAttribute('hidden');

      }else{

        n.cardLine.setAttribute('hidden','');
      }

      // Keep tracking the panorama while the exit animation owns opacity.
      if(exiting)continue;

      // Finish geometry before starting the fade-in.

      if(state.fresh){

        void getComputedStyle(n.layer).opacity;

        delete n.layer.dataset.immediate;

        state.fresh=false;
      }

      const fading=phase==='fade';

      if(fading &&
         n.layer.contains(document.activeElement)){

        surface.focus({preventScroll:true});
      }

      if(fading)stopEntrance(n.layer);
      else if(n.layer.dataset.visible!=='true')appear(n.layer,1500,2000);
      n.layer.inert=fading || entrances.has(n.layer);

      n.layer.setAttribute(
        'aria-hidden',String(fading)
      );

      n.layer.dataset.visible=
        fading?'false':'true';
    }
  }

  /* END PPI MULTI ANCHOR V4.1 */

  /* END PPI ANCHORED HIGHLIGHT V2 */


  /* PPI PANORAMA HIGHLIGHT DESIGN V1 */

  let ppiEffectiveHighlightStyle='glass';

  function ppiResolvePanoramaHighlightStyle(
    individual,global
  ){

    const allowed=[
      'glass','minimal','card','anchored','town-sign'
    ];

    if(allowed.includes(individual)){
      return individual;
    }

    return allowed.includes(global)
      ? global
      : 'glass';
  }

  /* END PPI PANORAMA HIGHLIGHT DESIGN V1 */

  /* PPI PANORAMA CROSSFADE V4D */

  let ppiTransitionState=null;
  // Capture on the persistent surface. Both veil and canvas can be replaced.
  const transitionFingers=new Map();
  function takeOver(state){
    if(!state.interactive || state.taken || state.released)return;
    state.taken=true;
    stopAutoRotation();
    cancelStartZoom(false);
    const animations=[state.motionAnimation,state.irisAnimation,state.glide,
      ...state.veil.getAnimations()].filter(Boolean);
    let remaining=200;
    for(const animation of animations){
      const time=animation.effect?.getComputedTiming().endTime;
      const left=time-(animation.currentTime||0);
      if(left>remaining && Number.isFinite(left))animation.playbackRate=left/remaining;
    }
    clearTimeout(state.timer);
    state.timer=setTimeout(state.completeTransition,remaining+20);
  }
  surface.addEventListener('pointerdown',e=>{
    const state=ppiTransitionState;
    if(!transitionFingers.size && (!state || !state.manual))return;
    if(e.button!==0 || e.target.closest('button,a,input,select,textarea'))return;
    const owner=state||transitionFingers.values().next().value.state;
    if(owner.token!==loaderToken)return;
    try{surface.setPointerCapture(e.pointerId);}catch{return;}
    e.preventDefault();e.stopPropagation();
    transitionFingers.set(e.pointerId,{state:owner,x:e.clientX,y:e.clientY,
      ox:e.clientX,oy:e.clientY});
    if(transitionFingers.size===2)takeOver(owner);
  },true);
  surface.addEventListener('pointermove',e=>{
    const p=transitionFingers.get(e.pointerId);
    if(!p)return;
    e.preventDefault();e.stopPropagation();
    const s=p.state,dx=e.clientX-p.x,dy=e.clientY-p.y;
    p.x=e.clientX;p.y=e.clientY;
    if(s.token!==loaderToken || !s.interactive || !sphere?.isReady?.())return;
    if(!s.taken && transitionFingers.size===1 &&
       Math.hypot(p.x-p.ox,p.y-p.oy)<6)return;
    takeOver(s);
    const f=sphere.getView().fov;
    if(transitionFingers.size===1){
      const k=f*Math.PI/180/Math.max(1,surface.clientWidth);
      sphere.adjustCamera(-dx*k,dy*k,0);
    }else if(transitionFingers.size===2){
      const other=[...transitionFingers.values()].find(q=>q!==p);
      const old=Math.hypot(p.x-dx-other.x,p.y-dy-other.y);
      const now=Math.hypot(p.x-other.x,p.y-other.y);
      if(old>1 && now>1)sphere.zoomBy(360/Math.PI*Math.atan(Math.tan(f*Math.PI/360)*old/now)-f);
    }
  },true);
  for(const type of ['pointerup','pointercancel','lostpointercapture']){
    surface.addEventListener(type,e=>{
      if(!transitionFingers.delete(e.pointerId))return;
      if(type==='lostpointercapture')finishAutoPointer(e);
    },true);
  }


  /* PPI PANORAMA MOTION V4E */

  function ppiTransitionMode(){
    const mode=display?.panoramaTransition;

    return ['fade','motion','iris'].includes(mode)
      ? mode
      : 'standard';
  }

  function ppiTransitionStartMotion(state){

    if(!state || state.mode!=='motion'){
      return;
    }

    if(
      document.hidden ||
      matchMedia(
        '(prefers-reduced-motion: reduce)'
      ).matches
    ){
      return;
    }

    const canvas=surface.querySelector(
      ':scope > canvas'
    );

    if(!canvas || typeof canvas.animate!=='function'){
      // The old panorama still performs its motion fade.
      return;
    }

    try{

      state.motionAnimation=canvas.animate(
        [
          {
            transform:'scale(1.12)',
            transformOrigin:'50% 50%'
          },
          {
            transform:'scale(1)',
            transformOrigin:'50% 50%'
          }
        ],
        {
          duration:state.duration,
          easing:'ease-in-out',
          fill:'both'
        }
      );

    }catch(error){

      state.motionAnimation=null;

      console.warn(
        'Photo Sphere: Bewegungsuebergang',
        error
      );
    }
  }

  function ppiTransitionStopMotion(state){

    if(!state)return;

    const animation=state.motionAnimation;

    state.motionAnimation=null;

    if(animation){

      try{
        animation.cancel();
      }catch(error){}
    }
  }

  /* END PPI PANORAMA MOTION V4E */

  /* PPI INDIVIDUAL TRANSITION DURATIONS V4E1 */

  function ppiTransitionDuration(){

    const mode=display?.panoramaTransition;

    const valid=value=>
      Number.isInteger(value) &&
      value>=200 &&
      value<=2500 &&
      value%100===0;

    if(['fade','motion','iris'].includes(mode)){

      const individual=
        display?.panoramaTransitionDurations?.[mode];

      if(valid(individual)){
        return individual;
      }
    }

    const legacy=display?.panoramaTransitionDuration;

    return valid(legacy) ? legacy : 800;
  }

  /* END PPI INDIVIDUAL TRANSITION DURATIONS V4E1 */

  /* PPI PANORAMA IRIS V4F */

  function ppiTransitionIrisRadius(width,height){

    if(
      !Number.isFinite(width) ||
      !Number.isFinite(height) ||
      width<=0 ||
      height<=0
    ){
      return null;
    }

    // Reach every corner, independently of aspect ratio.
    return Math.ceil(Math.hypot(width,height)/2)+2;
  }

  function ppiTransitionStopIris(state){

    if(!state)return;

    const animation=state.irisAnimation;
    const canvas=state.irisCanvas;

    state.irisAnimation=null;
    state.irisCanvas=null;

    if(animation){
      try{
        animation.cancel();
      }catch(error){}
    }

    canvas?.classList.remove(
      'ppi-transition-iris-target-v4f'
    );

    state.veil?.classList.remove(
      'ppi-transition-iris-v4f'
    );
  }

  function ppiTransitionStartIris(state,complete){

    if(
      !state ||
      state.mode!=='iris' ||
      document.hidden ||
      matchMedia(
        '(prefers-reduced-motion: reduce)'
      ).matches
    ){
      return false;
    }

    if(
      typeof CSS==='undefined' ||
      !CSS.supports(
        'clip-path',
        'circle(72% at 50% 50%)'
      )
    ){
      return false;
    }

    const canvas=surface.querySelector(
      ':scope > canvas'
    );

    if(
      !canvas ||
      typeof canvas.animate!=='function'
    ){
      return false;
    }

    const bounds=surface.getBoundingClientRect();

    const radius=ppiTransitionIrisRadius(
      bounds.width,bounds.height
    );

    if(radius===null)return false;

    try{

      state.irisCanvas=canvas;

      state.irisAnimation=canvas.animate(
        [
          {
            clipPath:'circle(0% at 50% 50%)'
          },
          {
            clipPath:'circle(72% at 50% 50%)'
          }
        ],
        {
          duration:state.duration,
          easing:'ease-in-out',
          fill:'both'
        }
      );

      canvas.classList.add(
        'ppi-transition-iris-target-v4f'
      );

      state.veil.classList.add(
        'ppi-transition-iris-v4f'
      );

      // Keep the old image visible outside the circle.
      // Complete only after the new image fills the view.
      state.irisAnimation.finished.then(
        ()=>{

          if(
            state===ppiTransitionState &&
            state.token===loaderToken
          ){
            complete();
          }
        },
        ()=>{}
      );

      return true;

    }catch(error){

      ppiTransitionStopIris(state);

      console.warn(
        'Photo Sphere: Blendenuebergang',
        error
      );

      return false;
    }
  }

  function ppiTransitionDiagnostic(mode,phase){

    const names={
      fade:'Ueberblenden',
      motion:'Bewegungsuebergang',
      iris:'Blendenuebergang'
    };

    return (names[mode]||names.fade)+' '+phase;
  }

  /* END PPI PANORAMA IRIS V4F */

  // V5F.8 - Nur das bisherige Bild bis zur V4-Blende weiterbewegen
  function glideSnapshot(state,view,rate){
    const el=state.snapshot;
    if(!el?.animate || !window.CSS?.supports('translate','1px') ||
       !CSS.supports('scale','1.02') || !(view.fov>0 && view.fov<180))return;
    const velocity=-rate*Math.cos(view.pitch)/(2*Math.tan(view.fov*Math.PI/360));
    if(!Number.isFinite(velocity)||!velocity)return;
    const limit=state.mode==='motion'?0.005:0.009;
    const duration=state.duration+350;
    const frames=[];
    for(let i=0;i<=24;i++){
      const t=i/24;
      const x=limit*Math.tanh(0.45*velocity*duration/1000*t*(1-t/2)/limit);
      frames.push({translate:(100*x)+'% 0',scale:String(1+2.01*Math.abs(x))});
    }
    try{
      state.glide=el.animate(frames,{duration,fill:'both',easing:'linear'});
    }catch(e){preloadDebug('V5F.8','Standardbewegung');}
  }

  // V5F.9 - Horizontalbewegung im neuen Panorama
  function canCarry(){
    return autoEnabled && timed?.playing() && !document.hidden &&
      !gyroEnabled && !manualPointers.size && !pressed.size &&
      !zoomPressed.size && !movementFrame &&
      !matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  function beginPan(state){
    if(!state.rate || !canCarry())return;
    const camera=sphere;
    let last=performance.now();
    function pan(time){
      state.panFrame=0;
      if(state!==ppiTransitionState || state.token!==loaderToken ||
         camera!==sphere || !camera?.isReady?.() || !canCarry())return;
      const dt=cap((time-last)/1000,0,.05);
      last=time;
      camera.adjustCamera(state.rate*dt,0,0);
      if(startZoom?.camera===camera)startZoom.expected=camera.getView();
      state.panFrame=requestAnimationFrame(pan);
    }
    state.panFrame=requestAnimationFrame(pan);
  }

  function resumeView(rate,phase){
    autoReady=true;
    if(!startZoom)beginEntrance(loaderToken);
    if(!rate || !canCarry()){
      runStartZoom();
      scheduleAutoRotation();
      return;
    }
    autoSpeedPhase=phase;
    autoSpeedOffset=rate*180/Math.PI-autoSettings.speed;
    if(startZoom){
      startZoom.flowRate=rate;
      startZoom.previousTime=performance.now();
      runStartZoom();
      return;
    }
    autoYawCarry=true;
    autoRampStart=autoPreviousTime=performance.now();
    autoFrame=requestAnimationFrame(autoRotationTick);
  }

  function ppiTransitionRelease(state){
    if(!state || state.released)return;

    if(state.panFrame){
      cancelAnimationFrame(state.panFrame);
      state.panFrame=0;
      state.panComplete=true;
    }
    state.glide?.cancel();
    state.released=true;

    if(ppiTransitionState===state){
      ppiTransitionState=null;
    }

    state.completeTransition=null;

    if(state.endListener){
      state.veil?.removeEventListener(
        'transitionend',state.endListener
      );
      state.endListener=null;
    }

    ppiTransitionStopMotion(state);
    ppiTransitionStopIris(state);

    if(state.timer){
      clearTimeout(state.timer);
      state.timer=0;
    }

    if(state.frame){
      cancelAnimationFrame(state.frame);
      state.frame=0;
    }

    state.veil?.remove();

    if(state.snapshot){
      state.snapshot.remove();
      state.snapshot.width=0;
      state.snapshot.height=0;
      state.snapshot=null;
    }

    state.veil=null;
  }

  function ppiTransitionCancel(){
    ppiTransitionRelease(ppiTransitionState);
  }

  function ppiTransitionCapture(id){
    if(
      ppiTransitionMode()==='standard' ||
      document.hidden ||
      surface.hidden ||
      !sphere?.isReady?.() ||
      !autoReady ||
      Number(current)===Number(id) ||
      matchMedia('(prefers-reduced-motion: reduce)').matches
    ){
      return null;
    }

    // Do not capture a partially blended scene.
    if(ppiTransitionState)return null;

    try{
      return sphere.captureTransitionFrame?.() || null;
    }catch(error){
      return null;
    }
  }

  function ppiTransitionMount(veil,snapshot,token){
    if(!snapshot)return null;

    try{
      const state={
        veil,
        snapshot,
        token,
        duration:ppiTransitionDuration(),
        mode:ppiTransitionMode(),
        motionAnimation:null,
        irisAnimation:null,
        irisCanvas:null,
        timer:0,
        frame:0,
        finishing:false,
        released:false,
        endListener:null,
        completeTransition:null
      };

      veil.classList.add(
        'ppi-transition-crossfade-v4d'
      );

      if(state.mode==='motion'){

        veil.classList.add(
          'ppi-transition-motion-v4e'
        );
      }

      snapshot.className=
        'ppi-transition-snapshot-v4d';

      veil.prepend(snapshot);

      ppiTransitionState=state;

      preloadDebug(
        ppiTransitionDiagnostic(
          state.mode,'vorbereitet'
        ),
        String(state.duration)+' ms'
      );

      return state;

    }catch(error){

      veil.classList.remove(
        'ppi-transition-crossfade-v4d',
        'ppi-transition-motion-v4e'
      );

      if(ppiTransitionState?.snapshot===snapshot){
        ppiTransitionState=null;
      }

      snapshot.remove();
      snapshot.width=0;
      snapshot.height=0;

      return null;
    }
  }

  function ppiTransitionFinish(state,token,complete){

    if(
      !state ||
      state!==ppiTransitionState ||
      state.token!==token ||
      !state.veil?.isConnected
    ){
      return false;
    }

    if(state.finishing)return true;

    state.finishing=true;

    const finish=()=>{

      if(state.released)return;

      const valid=
        token===loaderToken &&
        state===ppiTransitionState &&
        sphere?.isReady?.();

      ppiTransitionRelease(state);

      if(valid){
        revealGyroGrip();
        complete();
      }
    };

    state.completeTransition=finish;

    if(document.hidden){
      finish();
      return true;
    }

    // The texture-ready callback runs before the first
    // rendering frame. Wait for the new canvas to paint.
    state.frame=requestAnimationFrame(()=>{

      state.frame=requestAnimationFrame(()=>{

        state.frame=0;

        if(
          token!==loaderToken ||
          state!==ppiTransitionState
        ){
          ppiTransitionRelease(state);
          return;
        }

        if(!sphere?.isReady?.()){
          ppiTransitionRelease(state);
          return;
        }

        if(
          document.hidden ||
          matchMedia(
            '(prefers-reduced-motion: reduce)'
          ).matches
        ){
          finish();
          return;
        }

        state.veil.style.setProperty(
          '--ppi-transition-duration',
          String(state.duration)+'ms'
        );

        if(state.glide?.playState==='running'){
          const rest=state.duration+350-(state.glide.currentTime||0);
          if(rest>0)state.glide.playbackRate=Math.min(1.35,rest/state.duration);
        }
        beginPan(state);
        ppiTransitionStartMotion(state);

        if(state.mode==='iris'){

          const started=
            ppiTransitionStartIris(state,finish);

          if(!started){

            // If circular clipping is unavailable,
            // use the already tested crossfade.
            preloadDebug(
              'Blenden-Fallback',
              'Ueberblenden'
            );
          }
        }

        state.veil.classList.add(
          'ppi-transition-crossfade-ready-v4d'
        );

        state.interactive=true;
        state.endListener=event=>{
          if(
            event.target===state.veil &&
            event.propertyName==='opacity' &&
            !state.irisAnimation
          ){
            finish();
          }
        };

        state.veil.addEventListener(
          'transitionend',state.endListener
        );

        state.timer=setTimeout(
          finish,
          state.duration+180
        );

        preloadDebug(
          ppiTransitionDiagnostic(
            state.mode,'gestartet'
          ),
          String(state.duration)+' ms'
        );
      });
    });

    return true;
  }

  /* PPI TRANSITION STABILITY V4H3 */

  function ppiTransitionFinishReady(){

    const state=ppiTransitionState;

    if(
      !state ||
      state.released ||
      state.token!==loaderToken ||
      !state.finishing ||
      !sphere?.isReady?.() ||
      typeof state.completeTransition!=='function'
    ){
      return false;
    }

    state.completeTransition();

    return true;
  }

  document.addEventListener(
    'visibilitychange',()=>{

      if(document.hidden){
        ppiTransitionFinishReady();
      }
    }
  );

  window.addEventListener(
    'pagehide',event=>{

      if(event.persisted){

        // A BFCache page can return with the same viewer.
        // Do not discard an overlay for a pending download.
        ppiTransitionFinishReady();

      }else{

        ppiTransitionCancel();
      }
    }
  );

  window.addEventListener(
    'pageshow',event=>{

      if(event.persisted){

        ppiTransitionFinishReady();

        if(autoReady && sphere?.isReady?.()){
          scheduleAutoRotation();
        }
      }
    }
  );

  /* END PPI TRANSITION STABILITY V4H3 */

  /* END PPI PANORAMA CROSSFADE V4D */



  // PPI TIMED TOUR V5D

  let timed=null;
  let cancelBlend=null;

  function linkPlan(t,prefs,repeat){
    const ids=t.images.map(x=>Number(x.id));
    const edges=new Map(ids.map(i=>[i,[]]));
    for(const l of t.links||[]){
      const a=Number(l.from),b=Number(l.to),list=edges.get(a);
      if(list && a!==b && edges.has(b) && !list.includes(b))list.push(b);
    }
    const choice=new Map(prefs);
    for(const [i,list] of edges){
      list.sort((a,b)=>Number(b===choice.get(i))-Number(a===choice.get(i)) ||
        Number(!edges.get(a).length)-Number(!edges.get(b).length) ||
        ids.indexOf(a)-ids.indexOf(b));
    }
    const start=Number(t.display?.startImageId);
    const first=edges.has(start)?start:ids[0];
    const path=ids.length?[first]:[],seen=new Set(path);
    function find(goal){
      const here=path[path.length-1],queue=[[here]],used=new Set([here]);
      for(const row of queue){
        for(const id of edges.get(row[row.length-1])){
          if(used.has(id))continue;
          const next=row.concat(id);
          if(goal(id))return next.slice(1);
          used.add(id);
          queue.push(next);
        }
      }
      return [];
    }
    while(seen.size<ids.length){
      const step=find(id=>!seen.has(id));
      if(!step.length)break;
      path.push(...step);
      seen.add(step[step.length-1]);
    }
    const back=repeat && path.length>1?find(id=>id===first):[];
    if(back.length)path.push(...back.slice(0,-1));
    return {path,edges,loop:back.length>0,visited:seen.size};
  }

  function timedSetup(firstOnly=false){

    const v=tour.playback;
    // V5G - keep navigation and hotspot data in the original order.
    const linked=v?.order==='links';
    const walk=linked?linkPlan(tour,v.exits||[],v.repeat):null;
    const repeat=linked?walk.loop:v?.repeat;
    let pos=0;
    const customRoute=linked || v?.order==='route';
    const sequence=customRoute
      ? (linked?walk.path:Array.isArray(v.route)?v.route:[]).map(id=>
          tour.images.find(img=>Number(img.id)===id)).filter(Boolean)
      : tour.images;
    if(!linked && customRoute && new Set(sequence.map(img=>Number(img.id))).size!==sequence.length)return;

    if(
      v?.enabled!==true ||
      !['time','angle','highlights','both'].includes(v.mode) ||
      (v.mode!=='time' && (!Number.isInteger(v.angle) ||
       v.angle<90 || v.angle>720 || v.angle%45!==0)) ||
      (!customRoute && v.order!=='overview') ||
      !Number.isInteger(v.time) ||
      v.time<10 ||
      v.time>180 ||
      !Number.isInteger(v.delay) ||
      v.delay<0 ||
      v.delay>60 ||
      new Set(
        sequence.map(x=>Number(x.id))
      ).size<2
    )return;

    if(firstOnly)return customRoute?sequence[0].id:null;
    // V5G.6.4
    let passing=false,duration=v.time*1000;
    const passTime=Number.isInteger(v.transit?.[0])?cap(v.transit[0],3,30):5;
    const passText=v.transit?.[1]===true;

    let state=
      v.start &&
      !matchMedia(
        '(prefers-reduced-motion: reduce)'
      ).matches
        ? 'run'
        : 'pause';

    let left=duration;
    let wait=0;
    let stamp=null;
    let timer=null;
    let token=0;

    const buttons=[];
    const pointers=new Set();



    // PPI GLASS PLAYER V5D1

    const base=byId('ppi-public-bottom');

    base.style.flexDirection='column';
    base.style.alignItems='center';

    const bar=document.createElement('div');

    bar.id='ppi-glass-player';

    bar.setAttribute('role','group');

    bar.setAttribute(
      'aria-label',
      'Tourwiedergabe'
    );

    bar.style.cssText=`
      position:relative;
      display:flex;
      align-items:center;
      justify-content:center;
      isolation:isolate;
      box-sizing:border-box;
      max-width:100%;
      padding:3px 9px;
      border-radius:28px;
      gap:2px;
      pointer-events:auto;
      user-select:none;
      touch-action:manipulation;
      color:white;
    `;

    nav.before(bar);

    // Transparente Glasfläche

    const glass=document.createElement('span');

    glass.style.cssText=`
      position:absolute;
      inset:0;
      pointer-events:none;
      z-index:-1;
      border-radius:inherit;
      border:1px solid rgba(255,255,255,.55);
      background:linear-gradient(
        155deg,
        #456071,
        #071525 85%
      );
      box-shadow:
        inset 0 1px 0 #ffffff66,
        0 5px 20px #0006;
    `;

    bar.append(glass);

    // Positionsanzeige

    const count=document.createElement('span');

    count.style.cssText=`
      padding:0 9px 0 12px;
      border-left:1px solid #ffffff77;
      margin-left:4px;
      white-space:nowrap;
      font:600 13px/20px system-ui;
      font-variant-numeric:tabular-nums;
      text-shadow:0 1px 4px #000;
    `;

    // Einheitliche SVG-Symbole

    const paths={

      prev:
        'M5 5h2v14H5z M19 5v14L8 12z',

      next:
        'M17 5h2v14h-2z M5 5l11 7-11 7z',

      play:
        'M6 3.5L20 12 6 20.5Z',

      pause:
        'M5 4h5v16H5z M14 4h5v16h-5z',

      restart:
        'M4 3v7h7L8 7a6.5 6.5 0 1 1-2 7H3.5A9 9 0 1 0 6 5.2Z'
    };

    function control(label,icon,action){

      const b=document.createElement('button');

      b.type='button';
      b.title=label;

      b.setAttribute('aria-label',label);

      b.style.cssText=`
        display:grid!important;
        place-items:center;
        width:44px;
        min-width:36px;
        height:44px;
        padding:0!important;
        background:transparent!important;
        border:0!important;
        border-radius:50%;
        box-shadow:none!important;
        cursor:pointer;
        color:white!important;
        filter:drop-shadow(0 1px 3px #000a);
      `;

      const ns='http://www.w3.org/2000/svg';

      const svg=document.createElementNS(ns,'svg');

      svg.setAttribute('viewBox','0 0 24 24');

      svg.setAttribute('aria-hidden','true');

      const size=icon==='play'?'24':'20';

      svg.setAttribute('width',size);
      svg.setAttribute('height',size);

      const path=document.createElementNS(ns,'path');

      path.setAttribute('fill','white');

      path.setAttribute('d',paths[icon]);

      svg.append(path);

      b.append(svg);

      b.addEventListener('click',action);

      bar.append(b);

      return {b,path};
    }

    function index(){

      if(linked && Number(sequence[pos]?.id)===Number(current))return pos;
      return sequence.findIndex(
        x=>Number(x.id)===Number(current)
      );
    }

    function skip(step){

      const n=sequence.length;
      const i=index();

      if(n<2)return;

      const k=i<0?(step<0?n-1:0):i+step;

      if(
        !repeat &&
        (k<0 || k>=n)
      )return;

      if(linked)pos=(k+n)%n;
      showImage(
        sequence[(k+n)%n].id,
        'manual'
      );
    }

    const prev=control(
      'Vorheriges Panorama',
      'prev',
      ()=>skip(-1)
    );

    const main=control(
      'Tour starten',
      'play',
      toggle
    );

    const next=control(
      'Nächstes Panorama',
      'next',
      ()=>skip(1)
    );

    buttons.push(main.b);

    bar.append(count);
    if(musicPlayer){
      count.classList.add('ps-count');
      bar.insertBefore(byId('ps-player'),prev.b);
    }

    // V5F - Fortschritt im aktuellen Panorama
    const track=document.createElement('span');
    const fill=document.createElement('span');
    const clock=document.createElement('span');
    track.style.cssText='position:absolute;bottom:3px;left:20px;right:20px;height:2px;background:#ffffff55;border-radius:2px;overflow:hidden;pointer-events:none';
    fill.style.cssText='display:block;width:100%;height:100%;background:#0075B9;transform-origin:left;transform:scaleX(0)';
    track.setAttribute('aria-hidden','true');
    track.append(fill);
    // V5F.6 - Countdown im vorhandenen 36-px-Bereich
    clock.style.cssText='position:relative;width:36px;height:36px;min-width:0;max-width:0;overflow:hidden;pointer-events:none;opacity:0;color:white';
    clock.setAttribute('role','timer');
    clock.setAttribute('aria-label','Sekunden bis zum nächsten Panorama');
    const nsRing='http://www.w3.org/2000/svg';
    const ring=document.createElementNS(nsRing,'svg');
    ring.setAttribute('viewBox','0 0 36 36');
    ring.setAttribute('aria-hidden','true');
    ring.style.cssText='position:absolute;top:0;left:50%;transform:translateX(-50%);width:36px;height:36px;max-width:none;pointer-events:none';
    function circle(color){
      const c=document.createElementNS(nsRing,'circle');
      c.setAttribute('cx','18');
      c.setAttribute('cy','18');
      c.setAttribute('r','16.5');
      c.setAttribute('fill','none');
      c.setAttribute('stroke',color);
      c.setAttribute('stroke-width','3');
      ring.append(c);
      return c;
    }
    const rim=circle('white');
    rim.setAttribute('stroke-opacity','0.40');
    const arc=circle('#36B9FF');
    arc.setAttribute('transform','rotate(-90 18 18)');
    arc.setAttribute('pathLength','100');
    arc.setAttribute('stroke-dasharray','100 100');
    const number=document.createElement('span');
    number.style.cssText='position:absolute;inset:0;display:grid;place-items:center;place-content:center;text-align:center;font:700 18px/1 system-ui;letter-spacing:normal;transform:translate(-0.5px,-1px);font-variant-numeric:tabular-nums;white-space:nowrap;text-shadow:0 1px 3px #000,0 0 5px #0009';
    clock.append(ring);
    if(mobile())number.style.transform='none';
    clock.append(number);
    let ringStart=0;
    bar.append(track);
    bar.append(clock);
    const spanMs=v.count===true && Number.isInteger(v.seconds) &&
      v.seconds>=1 && v.seconds<=15 ? v.seconds*1000 : 0;
    let total=0, remaining=null, digits=0;
    let quiet=null;

    // V5F.13.1 - forecast only before the countdown begins
    let forecastWait=0;

    function upcoming(limit,dt){
      const horizon=limit+2000;
      if(forecastWait>=horizon || !autoEnabled || gyroEnabled ||
         display.showHighlights===false || leaving() || !autoFrame ||
         !sphere || document.hidden)return false;
      const image=tour.images.find(x=>Number(x.id)===Number(current));
      const items=image?.highlights;
      if(!Array.isArray(items))return false;
      const targets=items.slice(0,20).filter((item,i)=>
        !ppiReadSeen.has(i) && ppiHighlightIsVisible(item) &&
        typeof item.description==='string' && item.description.trim() &&
        Number.isFinite(item.yaw) && Number.isFinite(item.pitch));
      if(!targets.length)return false;

      const view={...sphere.getView(),width:surface.clientWidth,height:surface.clientHeight};
      const plan=autoHighlightPlan?.camera===sphere?autoHighlightPlan:null;
      const range=getAutoSpeedRange();
      let phase=autoSpeedPhase, offset=autoSpeedOffset;
      let speed=Number.isFinite(lastYawRate)?Math.max(0,lastYawRate):0;
      const step=.5, rad=Math.PI/180;
      for(let t=0;t<=horizon/1000;t+=step){
        for(const item of targets){
          const p=ppiAnchorProject(item,view);
          if(p && (item.cameraEnabled===false?p.distance:p.score)<=15*rad){
            forecastWait+=dt;
            return true;
          }
        }
        let target=0;
        if(autoSettings.speedDynamic){
          const w=Math.sin(phase);
          target=w*Math.abs(w)*(w>=0?range.high-range.base:range.base-range.low);
          phase+=step*2*Math.PI/autoSettings.speedCycle;
        }
        offset+=(target-offset)*(1-Math.exp(-step/.7));
        const next=cap(range.base+offset,.5,5)*rad;
        view.yaw+=step*(speed+next)/2;
        speed=next;
        if(plan?.base && plan.points.length){
          const goal=highlightReturnView(plan,view.yaw,plan.base,
            highlightEase(Math.min(1,plan.strength+(t+step)/1.5)));
          const delta=highlightPitchMaxRate*step;
          view.pitch+=cap(goal.pitch-view.pitch,-delta,delta);
          view.fov+=limitHighlightZoom(view.fov,goal.fov,step,1);
        }
      }
      return false;
    }

    function interruptCountdown(){
      forecastWait=0;
      if(!spanMs || (!repeat && index()===sequence.length-1))return;
      quiet=1000;
      remaining=null;
      if(digits){
        digits=0;
        glow(bright);
      }
    }

    function blocked(dt){
      const panel=byId('ppi-public-highlight-info');
      const film=byId('ppi-cinematic-info');
      const card=byId('ppi-public-highlight-info-card');
      const fading=el=>el?.getAnimations?.().some(a=>
        a.pending || a.playState==='running');
      if(ppiReadState || film?.dataset.visible==='true' ||
         performance.now()<ppiReadNextTime-(leaving()?500:0) || fading(film) ||
         (panel?.dataset.visible==='true' && card && !card.hidden) ||
         (panel?.dataset.visible==='false' && fading(panel)) ||
         [...ppiAnchorStates.values()].some(x=>x.open)){
        interruptCountdown();
        return true;
      }
      if(quiet===null)return false;
      if(leaving())quiet=Math.min(quiet,300);
      if(quiet>0){quiet=Math.max(0,quiet-dt);return true;}
      quiet=null;
      return false;
    }

    // V5G.8 - pending highlights share the countdown ring
    let openCount=null, pulse=0;
    function pulseRing(rest){
      clearTimeout(pulse);
      pulse=0;
      if(rest!==null){
        pulse=setTimeout(()=>{
          pulse=0;
          shade();
        },1800);
      }
    }
    function shade(){
      const visible=digits>0 || openCount!==null;
      clock.style.maxWidth=visible?'36px':'0px';
      const lit=digits>0 || bright || pulse!==0;
      const ms=digits?600:lit?220:850;
      clock.style.transition=reduced.matches?'none':
        'opacity '+ms+'ms ease, max-width 200ms ease';
      clock.style.opacity=visible?(lit?'1':'0.32'):'0';
      clock.setAttribute('aria-hidden',String(!visible));
    }

    function meter(ready=false,dt=0){
      const timedMode=passing||v.mode==='time'||(v.mode==='highlights'&&!hasTargets);
      const more=repeat||index()<sequence.length-1;
      const limit=more&&!passing?spanMs:0;
      const starting=!digits && (timedMode?left<=limit:ready);
      const hold=limit>0 && (blocked(dt) || (starting &&
        (state!=='run' || !autoReady || startZoom || upcoming(limit,dt))));
      if(hold && timedMode)left=Math.max(left,Math.min(duration,limit));
      const portion=total?1-pending.size/total:1;
      let progress=timedMode?1-left/duration:
        v.mode!=='both' && (!autoEnabled||gyroEnabled)?stalled/duration:
        v.mode==='highlights'?portion:Math.min(portion,radiansDone/target);
      let ms=0;
      if(!hold && limit && timedMode){
        if(left<=limit)ms=left;
      }else if(!hold && limit && ready){
        remaining=remaining===null?limit:Math.max(0,remaining-dt);
        ms=remaining;
        progress=1;
      }
      if(state==='end')progress=1;
      fill.style.transform='scaleX('+Math.min(1,Math.max(0,progress))+')';
      // V5F.10.7 - use the existing preload as soon as it is ready
      if(state==='run' && autoReady && canPreload()){
        const id=nextId();
        const settling=planetLanding && planetLanding.token===loaderToken &&
          performance.now()-planetLanding.at<750;
        if(!settling && id && useBlend() && !reduced.matches &&
           neighbourCache.get(id)?.status==='ready'){
          prepare(id);
        }else if(ms>0 && ms<=3000)prepare(id);
      }
      const n=Math.ceil(ms/1000);
      const rest=!n && !digits && total && !passing && wantsText &&
        (!ready || (directFinish() && !limit)) && state!=='end' && state!=='error' ? pending.size : null;
      const changed=rest!==openCount || n!==digits;
      const moving=!reduced.matches && state==='run';
      if(rest!==null && changed){
        arc.style.transition=moving && openCount!==null
          ?'stroke-dashoffset 450ms ease-in-out':'none';
        rim.setAttribute('stroke','#36D6B0');
        arc.setAttribute('stroke','#36D6B0');
        arc.style.strokeDashoffset=String(-100*(1-rest/total));
        number.textContent=String(rest);
        clock.setAttribute('aria-label','Offene Highlights: '+rest);
      }else if(n || digits){
        const fresh=!digits || ms>ringStart;
        if(fresh)ringStart=ms;
        const effects=[];
        if(moving && !fresh)effects.push('stroke-dashoffset 150ms linear');
        if(moving)effects.push('stroke 400ms ease');
        arc.style.transition=effects.join(',')||'none';
        rim.setAttribute('stroke','white');
        arc.setAttribute('stroke','#36B9FF');
        arc.style.strokeDashoffset=String(-100*(1-ms/(ringStart||1)));
        if(n && changed){
          number.textContent=String(n);
          clock.setAttribute('aria-label','Sekunden bis zum nächsten Panorama: '+n);
        }
      }
      if(changed){
        pulseRing(rest);
        openCount=rest;
        digits=n;
        glow(bright);
      }
      return !hold && ready && ms===0;
    }

    // Automatisches Abblenden

    let fade;
    let hover=false;
    let bright=true;

    const reduced=matchMedia(
      '(prefers-reduced-motion: reduce)'
    );

    function glow(on){

      bright=on;
      const active=digits>0;
      on=on||active;
      fill.style.transition=reduced.matches?'none':'transform 150ms linear';
      shade();

      const speed=
        reduced.matches
          ? '0ms'
          : active?'600ms':on
            ? '300ms'
            : '800ms';

      const blur=
        on
          ? (active?'blur(16px) saturate(150%)':'blur(12px) saturate(135%)')
          : 'blur(4px)';

      bar.style.transition=
        'backdrop-filter '+speed;

      bar.style.backdropFilter=blur;

      bar.style.webkitBackdropFilter=blur;

      glass.style.transition=
        'opacity '+speed;

      glass.style.opacity=
        active?'0.40':on?'0.30':'0.10';

      for(const el of [
        prev.b,
        main.b,
        next.b,
        count,
        ...(musicPlayer?[byId('ps-more')]:[]),
        track
      ]){

        el.style.transition=
          'opacity '+speed;

        el.style.opacity=
          el.disabled
            ? (on?'0.33':'0.12')
            : active?'1':(on?'0.94':'0.32');
      }
    }

    function wake(){

      clearTimeout(fade);

      glow(true);

      fade=setTimeout(()=>{

        if(
          !hover &&
          !bar.querySelector(':focus-visible')
        ){

          glow(false);
        }

      },3000);
    }

    bar.addEventListener(
      'pointerenter',
      ev=>{

        hover=ev.pointerType==='mouse';

        wake();
      }
    );

    bar.addEventListener(
      'pointerleave',
      ()=>{

        hover=false;

        wake();
      }
    );

    bar.addEventListener(
      'pointerdown',
      ()=>{

        wake();

        glass.style.opacity='0.60';
      }
    );

    for(const ev of [
      'pointerup',
      'pointercancel',
      'focusin',
      'focusout',
      'click'
    ]){

      bar.addEventListener(ev,wake);
    }

    // Position bei geöffneter Panoramaübersicht

    function layout(){

      base.style.paddingBottom=
        nav.hidden
          ? 'max(35px,env(safe-area-inset-bottom))'
          : 'max(9px,env(safe-area-inset-bottom))';

      ppiReadPosition();
    }

    const observer=new MutationObserver(layout);

    observer.observe(nav,{

      attributes:true,

      attributeFilter:['hidden']
    });

    window.addEventListener(
      'pagehide',
      ()=>{

        observer.disconnect();

        clearTimeout(fade);
      },
      {once:true}
    );

    layout();

    wake();

    // Wiedergabestatus aktualisieren

    function paint(){

      const i=index();

      const n=sequence.length;

      const label=
        state==='run'
          ? 'Tour pausieren'
          : state==='end'
            ? 'Tour neu starten'
            : 'Tour starten oder fortsetzen';

      main.path.setAttribute(
        'd',
        paths[
          state==='run'
            ? 'pause'
            : state==='end'
              ? 'restart'
              : 'play'
        ]
      );

      main.b.title=label;

      main.b.setAttribute('aria-label',label);

      prev.b.disabled=
        !repeat && i===0;

      next.b.disabled=
        !repeat && i>=n-1;

      count.textContent=
        'Pano '+(i<0?'–':i+1)+'/'+n;

      glow(bright);
    }

    // END PPI GLASS PLAYER V5D1

    function clear(){

      arc.style.transition='none';
      clearTimeout(timer);

      timer=null;
      stamp=null;
    }

    function schedule(){

      clear();

      if(
        !document.hidden &&
        (state==='run'||state==='wait')
      ){

        timer=setTimeout(tick,150);
      }
    }

    function change(next){
      if(next!=='run')cancelExit();

      state=next;
      if(next!=='run'){cancelBlend?.();discard();}
      else if(nextId() && autoReady && !neighbourCache.has(nextId()))
        scheduleNeighbourPreload(Number(current));

      paint();

      schedule();
    }

    function fail(t){

      if(
        t!==loaderToken ||
        token!==t
      )return;

      change('error');

      for(const b of buttons){
        b.disabled=true;
      }
    }

    // V5F.8 - Automatisches Ziel im vorhandenen Cache bevorzugen
    let prep=null;
    function nextId(forPreload=false){
      const i=index(), n=sequence.length;
      if((!forPreload && state!=='run') || n<2)return null;
      if(i<0)return forPreload?Number(sequence[0].id):null;
      if(!repeat && i===n-1)return null;
      const id=Number(sequence[(i+1)%n].id);
      return Number.isSafeInteger(id) && id!==Number(current)?id:null;
    }

    // V5F.10.5
    function discard(){
      const job=prep;
      prep=null;
      if(job?.busy || job?.ticket)job.camera.cancelNextTexture(job.ticket);
    }

    // V5F.12
    function useBlend(){
      const mode=ppiTransitionMode();
      return mode==='fade' ||
        (mode==='motion' && sphere?.motionBlend===true) ||
        (mode==='iris' && sphere?.irisBlend===true);
    }

    function stage(job){
      if(neighbourCache.get(Number(current))?.upgrading)return;
      if(job.started || !useBlend() || reduced.matches ||
         !sphere?.prepareNextTexture || !sphere.adoptPanorama)return;
      const e=neighbourCache.get(job.id);
      if(e?.status!=='ready' || e.preparing || e.profile!==serverPreviewProfile)return;
      const camera=job.camera=sphere;
      job.entry=e;
      job.started=job.busy=true;
      camera.prepareNextTexture(e.image,e.prepared).then(ticket=>{
        job.busy=false;
        if(prep!==job || camera!==sphere){
          if(ticket)camera.cancelNextTexture(ticket);
        }else job.ticket=ticket;
      },()=>{job.busy=false;});
    }

    // V5F.10.6
    function blend(job){
      const {id,ticket,camera,entry}=job;
      const img=tour.images.find(x=>Number(x.id)===id);
      if(!img || camera!==sphere || !canPreload() || !camera.isReady() ||
         entry!==neighbourCache.get(id) || entry.profile!==serverPreviewProfile ||
         document.hidden || reduced.matches || gyroEnabled || ppiTransitionState ||
         !useBlend() || id!==nextId())return false;
      const motion=ppiTransitionMode()==='motion';
      const iris=ppiTransitionMode()==='iris';
      const saved=img.startView;
      const custom=saved && [saved.yaw,saved.pitch,saved.fov].every(Number.isFinite);
      const yaw=custom?saved.yaw:
        (id===Number(display.startImageId||tour.images[0]?.id)?radians(display.startYaw):0);
      const pitch=custom?saved.pitch:0;
      const fov=custom?camera.getDeviceFovForSavedView(saved.fov):camera.getDefaultFov();
      const ms=ppiTransitionDuration(), t=loaderToken, phase=autoSpeedPhase;
      const start=performance.now();
      const rate=autoFrame && canCarry() && start-autoPreviousTime<200?lastYawRate:0;
      let last=rate?autoPreviousTime:start, frame=0;
      prep=null;
      autoReady=false;
      stopAutoRotation();
      ppiAnchorHide();
      cancelBlend=abort;
      function abort(){
        if(cancelBlend!==abort)return;
        cancelBlend=null;
        cancelAnimationFrame(frame);
        camera.cancelNextTexture(ticket);
        if(t===loaderToken && camera===sphere){
          autoReady=true;
          camera.refreshMarkers();
          if(state!=='closed')scheduleAutoRotation();
        }
      }
      function step(now){
        if(cancelBlend!==abort)return;
        if(t!==loaderToken || camera!==sphere || state!=='run')return abort();
        if(document.hidden){abort();schedule();return;}
        const u=cap((now-start)/ms,0,1);
        const view={yaw:yaw-rate*ms*(1-u)/1000,pitch,fov};
        let ok=false;
        try{
          if(!reduced.matches && !gyroEnabled && camera.isReady()){
            camera.adjustCamera(rate*cap((now-last)/1000,0,.05),0,0);
            last=now;
            if(motion)view.motion=true;
            if(iris)view.iris=true;
            ok=camera.blendNextTexture(ticket,view,u*u*(3-2*u));
            if(ok && u===1)ok=camera.commitNextTexture(ticket);
          }
        }catch(error){console.warn('Photo Sphere: WebGL',error);}
        if(ok && u<1){frame=requestAnimationFrame(step);return;}
        if(ok)cancelBlend=null;
        else abort();
        const label=iris?'WebGL-Kreisblende fertig':
          motion?'WebGL-Bewegung fertig':'WebGL-Blende fertig';
        preloadDebug(ok?label:'WebGL-Rückfall',String(id));
        const task=showImage(id,'auto',job.zoom,ok?{rate,phase,custom}:null);
        const nextToken=loaderToken;
        task.catch(()=>fail(nextToken));
      }
      frame=requestAnimationFrame(step);
      return true;
    }

    function prepare(id){
      if(prep){stage(prep);return;}
      if(!id || prep || !canPreload() || !autoReady)return;
      const job=prep={id,done:false,wait:0,zoom:null};
      if(!neighbourCache.has(id))preloadNeighbours(current);
      stage(job);
      Promise.resolve().then(()=>fetchTourZoomSettings()).then(
        value=>{job.zoom=value;job.done=true;},
        ()=>{job.done=true;}
      );
    }

    function waiting(id,dt){
      prepare(id);
      if(!prep || prep.id!==id || !canPreload())return false;
      const entry=neighbourCache.get(id);
      prep.wait+=dt;
      return prep.wait<3000 && (prep.busy || !prep.done ||
        (entry?.profile===serverPreviewProfile &&
        ((entry.status==='loading' && !entry.smallOK)||entry.preparing)));
    }

    function go(id){

      clear();

      if(prep?.ticket && prep.id===id && blend(prep))return;
      const task=showImage(id,'auto',prep?.id===id?prep.zoom:null);

      const t=loaderToken;

      task.catch(()=>fail(t));
    }


    // PPI PLAYBACK V5E

    const wantsText=
      v.mode==='both' ||
      v.mode==='highlights';

    const target=v.angle*Math.PI/180;

    let radiansDone=0;
    let lastProgress=0;
    let stalled=0;

    const pending=new Map();

    // PPI V5E1

    let exit=null;
    let presented=false;

    function cancelExit(){

      if(exit){

        for(const a of exit.fades){

          a.cancel();
        }
      }

      exit=null;
    }

    function fadingAnchors(){
      return exit?.fades.some(a=>a.pending || a.playState==='running');
    }

    function leaving(){

      return Boolean(
        exit &&
        state==='run' &&
        token===loaderToken
      );
    }

    function returnTarget(plan,actual,dt){

      if(!leaving()){
        return null;
      }

      if(exit.plan!==plan){

        exit.plan=plan;

        exit.to={
          pitch:plan.base.pitch,
          fov:plan.base.fov
        };

        exit.from={
          pitch:actual.pitch,
          fov:actual.fov
        };

        // PPI V5E2 - shared pitch and FOV easing
        const pitchTime=Math.abs(exit.to.pitch-exit.from.pitch)/highlightPitchMaxRate;
        const zoomTime=Math.abs(exit.to.fov-exit.from.fov)/autoZoomMaxRate;
        exit.seconds=Math.max(4,4/3*pitchTime,4/3*zoomTime);
        exit.phase=Math.abs(actual.pitch-exit.to.pitch)<=0.002 &&
          Math.abs(actual.fov-exit.to.fov)<=0.1 ? 1 : 0;
        exit.quiet=null;
      }

      exit.phase=Math.min(1,exit.phase+dt/exit.seconds);
      const t=highlightZoomEase(exit.phase);

      return {

        pitch:
          exit.from.pitch+
          (exit.to.pitch-exit.from.pitch)*t,

        fov:
          exit.from.fov+
          (exit.to.fov-exit.from.fov)*t
      };
    }

    function directFinish(){
      return v.mode==='highlights' && !passing && total>0 && !pending.size;
    }

    function afterPresentation(dt){
      if(passing)return true;

      // Keine zusätzliche Verzögerung ohne
      // tatsächlich präsentierte Highlights.

      if(!wantsText || !presented){
        return true;
      }

      // Aktive Beschreibung vollständig abwarten.

      if(ppiReadState){
        return false;
      }

      if(!exit){

        // Geöffnete Highlight-Karten schützen.

        if(
          [...ppiAnchorStates.values()]
            .some(x=>x.open)
        ){
          return false;
        }

        // Normale Highlight-Anzeige auslaufen lassen.

        if(
          autoEnabled &&
          !gyroEnabled &&
          ppiInfoIndex>=0 &&
          byId('ppi-public-highlight-info-card')?.hidden===false
        ){
          return false;
        }

        exit={
          plan:null,
          quiet:null,
          elapsed:0, fades:[]
        };

        // Verankerte Highlights und Ortsschilder
        // sanft ausblenden.

        for(const entry of ppiAnchorStates.values()){

          const el=entry.n.layer;

          if(el.animate && !reduced.matches){

            exit.fades.push(

              el.animate(
                [
                  {
                    opacity:getComputedStyle(el).opacity
                  },
                  {
                    opacity:0
                  }
                ],
                {
                  duration:1000,
                  fill:'forwards',
                  easing:'ease-out'
                }
              )
            );

          }else{

            ppiAnchorRemove(entry.index);
          }
        }

        ppiHighlightInfoHide();

        return false;
      }

      const panel=byId('ppi-public-highlight-info');

      exit.elapsed+=dt;
      // Vollständiges Ausblenden abwarten.

      if(
        exit.fades.some(
          a=>a.playState==='running'||a.pending
        ) ||
        panel?.dataset.visible==='true' ||
        panel?.getAnimations?.().some(
          a=>a.playState==='running'
        ) ||
        performance.now()<ppiReadNextTime-500
      )return false;

      const film=byId('ppi-cinematic-info');
      return exit.elapsed>=500 && film?.dataset.visible!=='true' &&
        !film?.getAnimations?.().some(a=>a.pending || a.playState==='running');
    }

    // V5G.10 - camera recovery and countdown run in parallel.
    function cameraReady(dt){
      if(!exit || !leaving() || !autoEnabled || gyroEnabled ||
         reduced.matches || !autoHighlightPlan?.points.length)return true;

      // Tatsächliche Kameraposition prüfen.

      if(
        autoEnabled &&
        !gyroEnabled &&
        autoHighlightPlan?.points.length
      ){

        const view=sphere.getView();

        if(
          exit.plan!==autoHighlightPlan ||
          exit.phase<1 ||
          Math.abs(
            view.pitch-exit.to.pitch
          )>0.002 ||
          Math.abs(
            view.fov-exit.to.fov
          )>0.1
        ){

          exit.quiet=null;

          return false;
        }
      }

      // Brief settling time after camera recovery.

      if(exit.quiet===null){

        exit.quiet=0;

      }else{

        exit.quiet+=dt;
      }

      return exit.quiet>=500;
    }

    // END PPI V5E1



    function resetProgress(){

      radiansDone=0;
      lastProgress=0;
      stalled=0;

      resetManual();
      pending.clear();
      cancelExit();
      presented=false;
      if(passing)return;

      if(!wantsText)return;

      const image=tour.images.find(
        x=>Number(x.id)===Number(current)
      );

      if(!Array.isArray(image?.highlights)){
        return;
      }

      image.highlights.slice(0,20).forEach(
        (item,i)=>{

          if(!item)return;
          const hidden=item.visible===false;
          if(hidden){
            if(v.hiddenTargets!==true || item.cameraEnabled===false ||
               reduced.matches || !Number.isFinite(item.fov) ||
               item.fov<=0 || item.fov>=180)return;
          }else if(display.showHighlights===false)return;
          if(
            Math.abs(item.yaw)>Math.PI || Math.abs(item.pitch)>1.54 ||
            !Number.isFinite(item.yaw) ||
            !Number.isFinite(item.pitch)
          )return;

          pending.set(i,{
            item,
            hidden, text:!hidden && !!item.description?.trim(),
            shown:0
          });
        }
      );
    }

    function turn(delta){

      if(
        v.mode==='time' ||
        state!=='run' ||
        stamp===null ||
        token!==loaderToken ||
        document.hidden ||
        !autoReady ||
        startZoom ||
        ppiTransitionState ||
        !Number.isFinite(delta)
      )return;

      radiansDone+=Math.abs(delta);

      if(delta!==0){
        stalled=0;
      }
    }

    function readyToAdvance(dt){
      if(passing)return left===0 && (!passText || !blocked(dt));

      // Bestehender Zeitmodus

      if(v.mode==='time'){
        return left===0;
      }

      // Vollständig präsentierte Highlights

      if(wantsText && pending.size){

        let view=null;

        for(const [i,h] of pending){

          if(h.hidden){
            const cam=sphere.getView();
            const d=h.item.yaw-cam.yaw;
            const angle=Math.abs(Math.atan2(Math.sin(d),Math.cos(d)));
            const zoom=sphere.getDeviceFovForSavedView(h.item.fov);
            const near=autoEnabled && !gyroEnabled && !!autoFrame &&
              !reduced.matches && angle<=17*Math.PI/180 &&
              Math.abs(cam.pitch-h.item.pitch)<=6*Math.PI/180 &&
              Math.abs(cam.fov-zoom)<=8;
            if(!near){
              h.active=false;
              h.shown=0;
              h.center=false;
              continue;
            }
            if(h.active)h.shown+=dt;
            h.active=true;
            if(angle<=3*Math.PI/180)h.center=true;
            if(!h.center || h.shown<3000)continue;
          }else if(h.text){

            // Erst nach vollständiger Lesezeit.

            if(!ppiReadSeen.has(i)){
              continue;
            }

          }else{

            // Highlights ohne Beschreibung.

            if(!view){

              view={
                ...sphere.getView(),
                ready:true,
                width:surface.clientWidth,
                height:surface.clientHeight
              };
            }



            // PPI TEXTLESS HIGHLIGHT V5E1
            if(h.afterCenter===undefined)h.afterCenter=0;

            const d=h.item.yaw-view.yaw;

            const relative=Math.atan2(
              Math.sin(d),
              Math.cos(d)
            );

            const pinned=ppiIsAnchoredStyle(
              ppiIndividualHighlightStyle(h.item)
            );

            const label=pinned?ppiAnchorStates.get(i)?.n.layer:byId('ppi-public-highlight-info');
            const visible=
              !entrances.has(label) &&
              Math.abs(relative)<=17*Math.PI/180 &&
              (pinned || ppiInfoIndex===i) &&
              ppiDescriptionHighlightVisible(
                h.item,
                i,
                view,
                false
              );

            if(visible){

              if(h.active){
                h.shown+=dt;
                if(h.passed && relative<=0)h.afterCenter+=dt;
              }

              h.active=true;

              // Der horizontale Mittelpunkt muss
              // tatsächlich erreicht worden sein.

              if(relative<=0){
                h.passed=true;
              }

            }else{

              h.active=false;
            }

            // Mindestanzeige und Mittelpunkt erforderlich.

            if(
              h.shown<3000 ||
              h.afterCenter<1500 ||
              !h.passed
            ){
              continue;
            }

            // END PPI TEXTLESS HIGHLIGHT V5E1
          }

          presented=true;

          pending.delete(i);

          lastProgress=radiansDone;
        }
      }

      // Laufende Highlight-Beschreibungen schützen.

      if(wantsText && ppiReadState){
        return false;
      }

      // Keine relevanten Highlights vorhanden.

      if(
        v.mode==='highlights' &&
        !hasTargets
      ){

        return left===0;
      }

      // Reiner Highlight-Modus.

      if(
        v.mode==='highlights' &&
        !pending.size
      ){

        return true;
      }

      // Zeitbasierte Rückfalllösung bei
      // deaktivierter Autorotation.

      if(!autoEnabled || gyroEnabled){

        stalled+=dt;

        if(v.mode==='both'){
          if(!pending.size && radiansDone+1e-8>=target)return true;
          if(stalled>=duration){
            stalled=0;
            change('pause');
            setMessage('Tour pausiert. Für Rotation und Highlights bitte Autorotation einschalten oder das nächste Panorama wählen.');
          }
          return false;
        }
        return stalled>=duration;
      }

      stalled=0;

      // Schutz vor endlosen Drehungen,
      // wenn Highlights nicht erreichbar sind.

      if(
        pending.size &&
        radiansDone-lastProgress>=4*Math.PI
      ){

        lastProgress=radiansDone;

        change('pause');

        setMessage(
          'Tour pausiert: Nicht alle Highlights waren sichtbar. '+
          'Weiter mit ▶ oder nächstes Panorama wählen.'
        );

        return false;
      }

      // Im kombinierten Modus müssen auch
      // alle relevanten Highlights abgeschlossen sein.

      if(pending.size){
        return false;
      }

      // Rotationswinkel erreicht.

      return radiansDone+1e-8>=target;
    }

    let hasTargets=false;

    // END PPI PLAYBACK V5E

    function tick(){

      timer=null;

      if(
        token!==loaderToken ||
        document.hidden ||
        viewer.hidden ||
        surface.hidden ||
        (state!=='run' && state!=='wait')
      ){

        clear();

        return;
      }

      if(
        !autoReady ||
        startZoom ||
        ppiTransitionState ||
        !sphere?.isReady?.() ||
        surface.querySelector(
          '.ppi-sphere-loading'
        ) ||
        (
          v.pause &&
          (
            pointers.size ||
            pressed.size ||
            zoomPressed.size ||
            gyroEnabled
          )
        )
      ){

        schedule();

        return;
      }

      const now=performance.now();

      const elapsed=
        stamp===null
          ? 0
          : Math.min(
              500,
              Math.max(0,now-stamp)
            );

      stamp=now;

      if(state==='wait'){

        wait-=elapsed;

        if(wait<=0){

          change('run');

          return;
        }

      }else{

        left=Math.max(0,left-elapsed);

        const ready=readyToAdvance(elapsed) &&
          afterPresentation(elapsed) && !(v.read && ppiReadState);
        // V5G.10.1 - meter owns the deadline when a countdown is enabled.
        const countdown=spanMs>0 && !passing && (repeat || index()<sequence.length-1);
        const settled=countdown || cameraReady(elapsed);
        if(meter(ready,elapsed) && settled){

          const ids=sequence.map(
            x=>Number(x.id)
          );

          const i=index();

          if(
            i<0 ||
            ids.length<2 ||
            (i===ids.length-1 && !repeat)
          ){

            change('end');

            return;
          }

          const target=ids[
            (i+1)%ids.length
          ];

          if(
            !Number.isSafeInteger(target) ||
            target===Number(current)
          ){

            change('end');

            return;
          }

          if(!countdown && waiting(target,elapsed)){
            timer=setTimeout(tick,150);
            return;
          }
          go(target);

          return;
        }
      }

      if(state==='run'||state==='wait')timer=setTimeout(tick,150);
    }

    // V6.2: observe real labels even while playback timers are paused.
    const manualSince=new Map(), manualCandidates=new Set();
    let manualTimer=0, exploring=false, sampleUntil=0;
    function resetManual(){
      clearTimeout(manualTimer);
      manualTimer=0;
      manualSince.clear();
      manualCandidates.clear();
      exploring=false;
    }
    function watchManual(){
      if(!exploring || document.hidden)return;
      if(!pending.size){
        if(!autoFrame && ppiInfoIndex>=0 && sphere?.isReady()){
          const image=tour.images.find(x=>Number(x.id)===Number(current));
          const item=image?.highlights?.[ppiInfoIndex];
          if(!item || !ppiAnchorProject(item,{...sphere.getView(),
            width:surface.clientWidth,height:surface.clientHeight}))ppiHighlightInfoHide();
        }
        return;
      }
      if(!autoFrame || gyroEnabled)sampleUntil=performance.now()+5000;
      if(!manualTimer)manualTimer=setTimeout(sampleManual,100);
    }
    function sampleManual(){
      manualTimer=0;
      const now=performance.now();
      const rotating=autoFrame && !gyroEnabled;
      if(!exploring || !pending.size || token!==loaderToken || passing ||
         document.hidden || viewer.hidden || surface.hidden || cancelBlend ||
         ['closed','error','end'].includes(state) ||
         (rotating && (!manualCandidates.size || now>sampleUntil))){
        resetManual();
        return;
      }
      if(autoReady && !startZoom && introAt!==null && !ppiTransitionState &&
         sphere?.isReady() && !leaving()){
        const view={...sphere.getView(),ready:true,
          width:surface.clientWidth,height:surface.clientHeight};
        let changed=false;
        if(!rotating && [...pending.values()].some(h=>!h.hidden &&
           !ppiIsAnchoredStyle(ppiIndividualHighlightStyle(h.item)))){
          ppiHighlightInfoUpdate(now,null,true);
        }
        for(const [i,h] of pending){
          // V6.10: count enabled hidden targets anywhere inside the viewport.
          if(h.hidden){
            if(rotating || v.hiddenTargets!==true || reduced.matches ||
               h.item.cameraEnabled===false || !ppiAnchorProject(h.item,view,6)){
              manualSince.delete(i);
              continue;
            }
          }else{
            if(rotating && !manualCandidates.has(i))continue;
            const pinned=ppiIsAnchoredStyle(ppiIndividualHighlightStyle(h.item));
            const label=pinned?ppiAnchorStates.get(i)?.n.layer:
              ppiInfoIndex===i?byId('ppi-public-highlight-info'):null;
            const film=ppiReadState?.index===i?byId('ppi-cinematic-info'):null;
            if(!rotating && (label?.dataset.visible==='true'||film?.dataset.visible==='true'))
              manualCandidates.add(i);
            const visible=el=>el?.isConnected && el.dataset.visible==='true' &&
              !entrances.has(el) && el.getClientRects().length &&
              getComputedStyle(el).visibility==='visible' && Number(getComputedStyle(el).opacity)>=.5;
            if(!visible(film) && !(visible(label) &&
               ppiDescriptionHighlightVisible(h.item,i,view,false))){
              manualSince.delete(i);
              if(!entrances.has(label) && !entrances.has(film))manualCandidates.delete(i);
              continue;
            }
          }
          if(!manualSince.has(i))manualSince.set(i,now);
          if(now-manualSince.get(i)<1000)continue;
          manualSince.delete(i);
          manualCandidates.delete(i);
          pending.delete(i);
          ppiReadSeen.add(i);
          lastProgress=radiansDone;
          presented=changed=true;
        }
        if(changed)meter(false,0);
      }else manualSince.clear();
      if(pending.size && (manualSince.size || now<sampleUntil || pointers.size))
        manualTimer=setTimeout(sampleManual,100);
    }

    function manual(){
      if(!passing && wantsText && total){
        exploring=true;
        watchManual();
      }
      if(cancelBlend){cancelBlend();schedule();}

      if(
        !v.pause ||
        (state!=='run' && state!=='wait')
      )return;

      wait=v.delay*1000;

      change(wait?'wait':'pause');
    }

    function begin(t,source){
      if(linked){
        const next=(pos+1)%sequence.length;
        pos=source==='auto' && Number(sequence[next].id)===Number(current)
          ?next:index();
      }
      token=t;
      passing=linked && source==='auto' && pos>0 &&
        walk.path.indexOf(Number(current))<pos;
      duration=(passing?passTime:v.time)*1000;

      discard();
      left=duration;
      resetProgress();
      hasTargets=pending.size>0;
      quiet=null;
      forecastWait=0;
      pulseRing(null);
      openCount=null;
      digits=0;
      ringStart=0;
      total=pending.size;
      remaining=null;

      if(
        state==='error' ||
        state==='end'
      ){
        change('pause');
      }

      for(const b of buttons){
        b.disabled=false;
      }

      paint();
      meter();
      if(customRoute && index()<0){
        change('pause');
        return;
      }
      if(source==='manual'){
        manual();
      }

      schedule();
    }

    function toggle(){

      if(state==='end' || (customRoute && index()<0)){

        change('run');

        if(linked)pos=0;
        go(sequence[0].id);

      }else{

        change(
          state==='run'?'pause':'run'
        );
      }
    }

    // Maus und Touch

    surface.addEventListener(
      'pointerdown',
      ev=>{

        pointers.add(ev.pointerId);

        manual();
      },
      true
    );

    function release(ev){

      if(pointers.delete(ev.pointerId)){
        stamp=null;
      }
    }

    window.addEventListener(
      'pointerup',release,true
    );

    window.addEventListener(
      'pointercancel',release,true
    );

    surface.addEventListener(
      'wheel',
      manual,
      {
        capture:true,
        passive:true
      }
    );

    // Tastaturnavigation

    window.addEventListener(
      'keydown',
      ev=>{

        if(
          keys.has(ev.key) &&
          (pressed.size || zoomPressed.size)
        ){
          manual();
        }
      },
      true
    );

    gyroSwitch.addEventListener(
      'click',manual
    );

    // Hintergrund-Tab

    document.addEventListener(
      'visibilitychange',
      ()=>{

        pointers.clear();
        if(document.hidden){
          clearTimeout(manualTimer);manualTimer=0;manualSince.clear();manualCandidates.clear();
          cancelBlend?.();discard();
        }else watchManual();
        schedule();
      }
    );

    window.addEventListener(
      'blur',
      ()=>pointers.clear()
    );

    // Viewer verlassen

    window.addEventListener(
      'pagehide',
      ()=>{

        resetManual();
        pulseRing(null);
        state='closed';cancelBlend?.();discard();

        clear();
      },
      {once:true}
    );

    timed={watchManual,fadingAnchors,passing:()=>passing,omit:()=>passing && !passText,
      noRead:()=>passing && (!passText || left===0),
      playing:()=>state==='run',nextId,begin,fail,turn,leaving,returnTarget,interruptCountdown,
      usesHighlights:wantsText,
      slowFade:()=>wantsText && state==='run' && !reduced.matches
    };
    return customRoute?sequence[0].id:null;
  }

  // END PPI TIMED TOUR V5D

  function showGraphicsError(id){
    root.dataset.graphicsError='true';
    const panel=document.createElement('section');
    panel.id='ppi-graphics-error';panel.setAttribute('role','alert');
    const heading=document.createElement('strong');
    heading.textContent='360°-Ansicht momentan nicht verfügbar';
    const body=document.createElement('p');
    body.textContent='WebGL konnte nicht gestartet werden. Versuche es erneut oder starte den Browser neu.';
    const retry=document.createElement('button');
    retry.type='button';retry.textContent='Erneut versuchen';
    retry.onclick=()=>{retry.disabled=true;showImage(id,'retry');};
    panel.append(heading,body,retry);
    const home=[...document.querySelectorAll('a[href*="#ppi-tour-card-"]')]
      .find(a=>a.origin===location.origin && /^#ppi-tour-card-[a-f0-9]{64}$/.test(a.hash));
    if(home){
      const back=document.createElement('a');
      back.href=home.href;back.textContent='Zur Startseite';
      panel.append(back);
    }
    root.append(panel);
    retry.focus({preventScroll:true});
  }
  async function showImage(id,source='manual',zoomHint=null,adopt=null) {
    byId('ppi-graphics-error')?.remove();
    delete root.dataset.graphicsError;
    for(const id of transitionFingers.keys()){
      manualPointers.delete(id);
      if(surface.hasPointerCapture(id))surface.releasePointerCapture(id);
    }
    transitionFingers.clear();
    cancelBlend?.();
    const img = tour.images.find(x => Number(x.id) === Number(id));
    if (!img) return;
    const carry=source==='auto' && autoFrame && autoReady &&
      !gyroEnabled && !document.hidden && performance.now()-autoPreviousTime<200 &&
      !matchMedia('(prefers-reduced-motion: reduce)').matches ? lastYawRate : 0;
    const phase=autoSpeedPhase;
    if(source!=='start')startClick=null;
    const transitionSnapshot=adopt?null:ppiTransitionCapture(id);
    const previousView=carry && transitionSnapshot?sphere.getView():null;
    ppiTransitionCancel();
    current = Number(id);

    resetFreePitchReference();

    let token=++loaderToken;
    introAt=null;
    watermarkFade?.cancel();
    watermarkFade=null;
    watermarkIntro=source==='start' && tourWatermarkActive;
    if(tourWatermark)tourWatermark.style.visibility=watermarkIntro?'hidden':'';
    pinsPending=false;
    if(adopt)sphere.adoptPanorama(id,token);
    timed?.begin(token,source);

    ++ppiPreloadGeneration;

    ppiReadReset();

    ppiAnchorHide();
    ppiHighlightInfoHide();

    ppiEffectiveHighlightStyle=
      ppiResolvePanoramaHighlightStyle(
        img.highlightStyle,
        display.highlightStyle
      );

    root.dataset.highlightStyle=
      ppiEffectiveHighlightStyle;
    if(!cinemaStarted)resetCinemaMode();
    clearTimeout(preloadTimer);
    // Keep the requested image's in-flight preload alive. Cancelling it here
    // used to trigger an expensive second full-resolution network request on
    // mobile. Only unrelated speculative downloads may be cancelled.
    const requestedId=Number(id);
    retainPreviews(requestedId);
    if(source==='start' && !neighbourCache.has(requestedId))
      loadCachedImage(requestedId,()=>{},()=>{});
    if(!adopt && (source==='manual'||source==='auto') &&
       !neighbourCache.has(requestedId) && adaptiveSwitch())
      loadCachedImage(requestedId,()=>{});
    if(preloadDebugEnabled){
      const origin=new URLSearchParams(location.search).has('ppi_from_startpage');
      preloadDebug('Tourstatus', (origin?'Startseite':'Direktlink')+' · '+source+
        ' · Startvorschau '+(quickId===null?'aus':'freigegeben')+
        ' · Wechselvorschau '+switchStatus()+' · '+serverPreviewProfile);
    }
    const stored=neighbourCache.get(requestedId);
    const cached=stored?.profile===serverPreviewProfile?stored:null;
    const pendingPreload=cached?.status==='loading';
    const requestedProfile=serverPreviewProfile;
    const requestedUrl=imageUrl(id,requestedProfile);
    preloadDebug('Panorama angefordert',`${id} · ${cached?.status==='ready'?'CACHE-TREFFER (vorgeladen)':pendingPreload?'LAUFENDES VORLADEN ÜBERNEHMEN':'kein vorgeladenes Bild'}`);
    for(const [cachedId,entry] of neighbourCache){
      if(cachedId===requestedId && entry===cached)continue;
      ppiCancelPreloadEntry(entry);

      neighbourCache.delete(cachedId);
    }
    cancelStartZoom(false);autoReady=false;stopAutoRotation();
    autoBaseFov=null;
    autoElapsed=0;
    stopGyro();stopGyroHint();
    if(adopt){
      ppiCancelPreloadEntry(cached);
      neighbourCache.delete(requestedId);
      setMessage('');
      if(adopt.custom)prepareStartZoom(sphere,null,token);
      resumeView(adopt.rate,adopt.phase);
      warmSmall(requestedId,token).catch(()=>preloadDebug('Vorschaufehler',String(id)));
      scheduleNeighbourPreload(requestedId);
      cinemaReady();
      for(const b of nav.querySelectorAll('button'))
        b.setAttribute('aria-current',String(b.dataset.id===String(id)));
      window.PPIVisitorStatistics?.record(root);
      return;
    }
    if(mobile()){shell.style.visibility='hidden';shell.style.pointerEvents='none';setGyroPanelOpen(false);}
    surface.hidden=false;
    setMessage('');
    // Keep the overlay mounted while the old WebGL renderer is torn down.
    // Let it visibly paint before potentially heavy texture setup.
    for(const previous of surface.querySelectorAll('.ppi-sphere-loading'))previous.remove();
    const direct=source==='start' && cached?.status==='ready' &&
      cached.image.complete && cached.image.naturalWidth>0;
    if(direct){
      landing.style.zIndex='2147483647';
      landing.hidden=false;
    }else if(source==='start'){
      byId('ppi-public-landing-preview')?.replaceChildren();
    }
    const veil=direct?landing:showLoader(id);
    const box=direct?null:veil.querySelector('.ppi-sphere-loading-content');
    let waitTimer=0;
    if(box){
      box.style.visibility='hidden';
      box.style.animation='none';
      waitTimer=setTimeout(()=>{
        if(token!==loaderToken || !veil.isConnected)return;
        box.style.opacity='1';
        box.style.visibility='visible';
        preloadDebug('Ladeanzeige eingeblendet',String(id));
      },600);
    }
    const bar=source==='start' && pendingPreload
      ?veil.querySelector('.ppi-sphere-loading-fill'):null;
    if(bar){
      cached.progress=ratio=>{
        bar.style.animation='none';
        bar.style.width=100*ratio+'%';
      };
      if(cached.ratio!=null)cached.progress(cached.ratio);
    }
    const transition=ppiTransitionMount(
      veil,transitionSnapshot,token
    );
    if(transition){
      transition.rate=carry;
      transition.manual=source==='manual';
    }
    if(transition && previousView)glideSnapshot(transition,previousView,carry);
    if(direct)preloadDebug('Direkte Überblendung',String(id));
    await new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(resolve)));
    if(token!==loaderToken){ppiTransitionRelease(transition);veil.remove();return;}
    sphere?.destroy();sphere=null;
    try {
      // Zoom settings can be fetched while the already-running image download
      // finishes. The loading veil remains visible throughout this wait.
      const zoomPromise=zoomHint ?? fetchTourZoomSettings();
      const preview=source==='start'?quickImage:(cached?.small??quickImage);
      let reusedImage=null;
      if(pendingPreload){
        const waiting=performance.now();
        preloadDebug('Laufenden Download abwarten',String(id));
        reusedImage=source==='start'?await firstFrame(requestedId,cached):await switchFrame(cached);
        if(reusedImage===preview){
          cached.upgrading=true;
          cached.progress=null;
        }
        if(bar && !reusedImage){
          bar.style.animation='';
          bar.style.width='';
        }
        if(token!==loaderToken){ppiTransitionRelease(transition);veil.remove();return;}
        preloadDebug(reusedImage===preview?'Vorschau übernommen':reusedImage?'Laufender Download übernommen':'Vorladen fehlgeschlagen – direkter Abruf',`${id} · ${Math.round(performance.now()-waiting)} ms gewartet`);
      }else if(cached?.status==='ready' && cached.image.complete && cached.image.naturalWidth>0){
        reusedImage=cached.image;
      }
      // If background texture resizing was started, wait for that same work
      // rather than performing the expensive resize again in the foreground.
      if(reusedImage && reusedImage!==preview && cached?.preparePromise){
        preloadDebug('Vorbereitete Textur abwarten',String(id));
        await cached.preparePromise;
      }
      const zoomOptions = await zoomPromise;
      if (token !== loaderToken) {ppiTransitionRelease(transition);veil.remove();return;}
      const quick=reusedImage===preview && cached.status!=='ready';
      if(reusedImage===preview && !quick)reusedImage=cached.image;
      const readyImage=quick?preview:
        reusedImage &&
        cached?.status==='ready' &&
        reusedImage.complete &&
        reusedImage.naturalWidth>0
          ? reusedImage
          : null;
      const readyBitmap=!quick && readyImage && cached?.prepared ? cached.prepared : null;
      if(readyBitmap){cached.prepared=null;preloadDebug('Textur-Cache-Treffer',`${id} · vorbereitete Bitmap wird übernommen`);}
      if(readyImage && !quick)preloadDebug('Bild übernommen',`${id} · ${pendingPreload?'laufender Download':'vollständig vorgeladen'}`);
      if(cached && !quick){
        cached.image.onload=null;cached.image.onerror=null;
        neighbourCache.delete(requestedId);
      }
      const buildSphere=()=>makeTourSphere(surface, requestedUrl,
        () => cancelBlend || introAt===null?[]:tour.links.filter(l => Number(l.from) === current),
        target => showImage(target), () => {}, message => {
          if(token!==loaderToken)return;
          if(message.startsWith('360°-Panorama geladen.')){
            clearTimeout(waitTimer);
            warmSmall(Number(id),token).catch(()=>preloadDebug('Vorschaufehler',String(id)));
            if(box)box.style.visibility='hidden';
            if(source==='start' && startClick!==null)
              preloadDebug('Klick bis Panorama',Math.round(performance.now()-startClick)+' ms');
            preloadDebug('Panorama angezeigt',`${id} · ${quick?(source==='start'?'Startvorschau':'Wechselvorschau'):readyImage?(pendingPreload?'aus laufendem Vorladen':'aus vorgeladenem Bild'):'normaler Abruf'}`);setMessage('');

            if(transition){

              const completeTransition=()=>{

                if(token!==loaderToken)return;

                resumeView(transition.panComplete?carry:0,phase);

                if(quick)sharpen(Number(id),cached,sphere,token,preview);
                preloadDebug(
                  ppiTransitionDiagnostic(
                    transition.mode,'abgeschlossen'
                  ),
                  String(id)
                );
              };

              if(!ppiTransitionFinish(
                transition,token,completeTransition
              )){
                finishLoader(veil,token);
                completeTransition();
              }

              if(!quick)scheduleNeighbourPreload(Number(id));

            }else{

              if(source==='start')finishStart(veil,token);
              else finishLoader(veil,token);
              if(quick){
                preloadDebug(source==='start'?'Schnellstart aktiv':'Wechselvorschau aktiv',String(id));
                sharpen(Number(id),cached,sphere,token,preview);
              }else scheduleNeighbourPreload(Number(id));
              resumeView(carry,phase);
            }
            cinemaReady();

            // PPI VISITOR COUNT VIEWER V1



            if (window.PPIVisitorStatistics) {
              window.PPIVisitorStatistics.record(root);
            }
          }
          else if(/fehler|nicht erreichbar|nicht geladen|konnte/i.test(message)){
            cancelStartZoom(false);
            ppiTransitionRelease(transition);
            preloadDebug('Panorama-Fehler',String(id));veil?.remove();
            if(requestedProfile==='desktop' && downgradePanorama('8192er-Panorama konnte nicht dargestellt werden')){
              queueMicrotask(()=>{if(token===loaderToken)showImage(id,'retry');});
            }else {timed?.fail(token);setMessage(message);}
          }
        },
        // Pins must use Nextcloud's small server-side cached previews, NOT the
        // full-resolution panorama image URL (which could be tens of MB).
        target => thumbnailUrl(target), target => tour.images.find(item=>Number(item.id)===Number(target))?.name || 'Panorama', true, zoomOptions, readyImage, view=>{

          if(token!==loaderToken)return;

          updateTourWatermark(view);
          if(cancelBlend || introAt===null)return;
          if(pinsPending){
            pinsPending=false;
            for(const pin of surface.querySelectorAll('button.ppi-hotspot')){
              appear(pin,1000,1800);
            }
          }

          if(token===loaderToken && ppiUsesAnchoredHighlight() && ppiAnchorFailedToken!==token){
            // A presentation error must never interrupt the panorama renderer.
            try{ppiAnchorUpdate(view);}
            catch(error){
              ppiAnchorFailedToken=token;
              console.warn('Photo Sphere: Highlight-Overlay',error);
              try{ppiAnchorHide();}catch{}
            }
          }

          timed?.watchManual();
          if(token===loaderToken &&
             ppiReadFailedToken!==token){
            try{ppiReadObserve(view);}
            catch(error){
              ppiReadFailedToken=token;
              console.warn('Photo Sphere: Cinematic Info',error);
              try{ppiReadHide(true);}catch{}
            }
          }
        }, (stage,detail)=>{
          preloadDebug(stage, `${id} · ${detail}`);
          if(stage==='GPU-Upload')observeGpuUpload(detail);
        },
        readyBitmap,
        requestedProfile==='mobile'?4096:8192,
        ppiSpatialDepthScale,quick
      );
      try{sphere=buildSphere();}
      catch(error){
        if(error.message!=='WebGL nicht verfügbar')throw error;
        preloadDebug('WebGL','Zweiter Versuch in 400 ms');
        await new Promise(resolve=>setTimeout(resolve,400));
        if(token!==loaderToken){readyBitmap?.close?.();return;}
        try{sphere=buildSphere();}
        catch(retryError){readyBitmap?.close?.();throw retryError;}
      }
      sphere.adoptPanorama=(next,t)=>{id=next;token=t;};
      // The sphere preserves the active loading veil throughout construction.
      // No detach/reattach: that would reset the CSS animation.
      /* PPI PANORAMA START VIEW V1 */
      const customStartView = tour.images.find(
        item => Number(item.id) === Number(current)
      )?.startView;

      const planet=source==='start' && display.littlePlanet===true &&
        typeof sphere.planetIntro==='function';
      if (customStartView &&
          Number.isFinite(customStartView.yaw) &&
          Number.isFinite(customStartView.pitch) &&
          Number.isFinite(customStartView.fov)) {
        sphere.setSavedStartView(customStartView);
        if(!planet)prepareStartZoom(sphere,veil,token);
      } else if (
        current === Number(display.startImageId || tour.images[0]?.id)
      ) {
        sphere.setView(radians(display.startYaw));
      }
      if(planet)prepareStartZoom(sphere,veil,token,true);
    } catch(error) {timed?.fail(token);ppiTransitionRelease(transition);preloadDebug('Viewer-Fehler',String(error?.message||error));veil.remove();if(token===loaderToken){
        if(error.message==='WebGL nicht verfügbar')showGraphicsError(id);
        else status.textContent='360°-Ansicht konnte nicht geöffnet werden: '+error.message;
      }}
    for(const button of nav.querySelectorAll('button'))button.setAttribute('aria-current',button.dataset.id===String(id)?'true':'false');
  }



  /* PPI TOUR LANDING SPATIAL PREVIEW V1 */

  let ppiLandingPreviewAnimated=false;

  /* PPI LANDING GEOMETRY CACHE V13 */

  let ppiLandingGeometryKey=null;
  let ppiLandingGeometryLayer=null;

  /* END PPI LANDING GEOMETRY CACHE V13 */

  let ppiLandingTownSelection={
    key:null,
    index:0
  };


  function renderLandingPreview(image){

    const layer=byId('ppi-public-landing-preview');

    if(!layer || !image)return;

    if(display.showLandingPreview!==true){

      if(layer.children.length){
        layer.replaceChildren();
      }

      ppiLandingGeometryKey=null;
      ppiLandingGeometryLayer=null;

      return;
    }


    const animate=
      !ppiLandingPreviewAnimated &&
      !window.matchMedia(
        '(prefers-reduced-motion: reduce)'
      ).matches;

    const content=landing.querySelector(
      '.ppi-public-landing-content'
    );

    const mobileView=landing.clientWidth<=650;

    layer.classList.toggle(
      'ppi-preview-mobile-v34',
      mobileView
    );

    /* PPI LANDING GEOMETRY GUARD V13 */

    const geometryBounds=
      landing.getBoundingClientRect();

    const geometryContent=
      content ? content.getBoundingClientRect() : null;

    // Ignore insignificant subpixel changes.

    const quantize=value=>
      Math.round(value/4)*4;

    const geometryKey=JSON.stringify([

      String(image.id),

      landing.clientWidth,
      landing.clientHeight,

      geometryContent
        ? quantize(
            geometryContent.left-geometryBounds.left
          )
        : 0,

      geometryContent
        ? quantize(
            geometryContent.top-geometryBounds.top
          )
        : 0,

      geometryContent
        ? quantize(geometryContent.width)
        : 0,

      geometryContent
        ? quantize(geometryContent.height)
        : 0,

      display.showLandingPinNames!==false,
      display.showLandingHighlights!==false,
      display.showHighlights!==false,

      surface.dataset.hotspotStyle || 'classic',

      display.svgPinColor || '',

      mobileView
    ]);

    if(
      ppiLandingGeometryLayer===layer &&
      ppiLandingGeometryKey===geometryKey
    ){
      return;
    }

    ppiLandingGeometryLayer=layer;
    ppiLandingGeometryKey=geometryKey;

    layer.replaceChildren();

    /* END PPI LANDING GEOMETRY GUARD V13 */

    const panoramaStyle=
      ppiResolvePanoramaHighlightStyle(
        image.highlightStyle,
        display.highlightStyle
      );


    /* PPI LANDING GRAPH DEPTH V10 */

    const objects=[];

    const images=new Map(
      tour.images.map(img=>[String(img.id),img])
    );

    const startId=String(image.id);

    const levels=new Map([[startId,0]]);

    const queue=[startId];

    const adjacency=new Map();

    for(const link of tour.links || []){

      const from=String(link.from);
      const to=String(link.to);

      if(from===to ||
         !images.has(from) ||
         !images.has(to))continue;

      if(!adjacency.has(from)){
        adjacency.set(from,[]);
      }

      adjacency.get(from).push(to);
    }

    // Breadth-first traversal.
    // Every reachable panorama is visited exactly once.

    for(let i=0;i<queue.length;i++){

      const id=queue[i];

      const nextLevel=levels.get(id)+1;

      for(const target of adjacency.get(id) || []){

        if(levels.has(target))continue;

        levels.set(target,nextLevel);
        queue.push(target);
      }
    }

    const levelGroups=new Map();

    for(const id of queue){

      const level=levels.get(id);

      if(!levelGroups.has(level)){
        levelGroups.set(level,[]);
      }

      levelGroups.get(level).push(id);
    }

    const maxLevel=Math.max(
      0,...levels.values()
    );

    const townSigns=[];

    for(const [level,ids] of levelGroups){

      ids.forEach((id,index)=>{

        const pano=images.get(id);

        const panoStyle=
          ppiResolvePanoramaHighlightStyle(
            pano.highlightStyle,
            display.highlightStyle
          );

        // Every panorama receives its own original pin.

        objects.push({

          type:'link',

          item:{
            yaw:0,
            pitch:0
          },

          targetId:pano.id,

          panoramaId:id,

          level,
          groupIndex:index,
          groupCount:ids.length,

          name:String(
            pano.name || 'Panorama'
          ).replace(/\.(jpe?g|png|webp)$/i,''),

          style:'connection'
        });

        const highlights=
          display.showHighlights!==false &&
          Array.isArray(pano.highlights)
            ? pano.highlights.slice(0,20)
            : [];

        highlights.forEach((item,highlightIndex)=>{

          if(!ppiHighlightIsVisible(item))return;

          const style=
            ppiResolvePanoramaHighlightStyle(
              item.highlightStyle,
              panoStyle
            );

          const obj={

            type:'highlight',
            item,

            panoramaId:id,

            level,
            groupIndex:index,
            groupCount:ids.length,
            highlightIndex,

            name:item.name || 'Highlight',

            description:
              typeof item.description==='string'
                ? item.description
                : '',

            style,

            foreground:false
          };

          objects.push(obj);

          if(style==='town-sign' && level===0){

            townSigns.push(obj);
          }
        });
      });
    }

    // Select one start-panorama town sign.
    // Keep the selection stable during window resizing.

    if(townSigns.length){

      const key=String(image.id);

      if(ppiLandingTownSelection.key!==key){

        ppiLandingTownSelection={
          key,
          index:Math.floor(
            Math.random()*townSigns.length
          )
        };
      }

      const index=
        ppiLandingTownSelection.index %
        townSigns.length;

      townSigns[index].foreground=true;
    }

    /* END PPI LANDING GRAPH DEPTH V10 */

    if(!objects.length)return;

    const w=landing.clientWidth;
    const h=landing.clientHeight;

    if(w<=0 || h<=0)return;

    const bounds=landing.getBoundingClientRect();

    const contentTop=content
      ? content.getBoundingClientRect().top-bounds.top
      : h*.6;

    // Illustrative perspective, not measured 3D depth.
    const bottom=Math.max(
      h*.25,
      Math.min(h*.78,contentTop-12)
    );

    const top=Math.max(45,h*.21);

    if(w<120 || h<120)return;



    /* PPI LANDING GRAPH LAYOUT V18 */

    const positions=[];

    const element=(tag,cls,text='')=>{

      const el=document.createElement(tag);

      el.className=cls;

      if(text)el.textContent=text;

      return el;
    };

    const clamp=(v,min,max)=>
      Math.max(min,Math.min(max,v));

    // The preview may use the complete landing area,
    // except for the actual title and description block.

    /* PPI LANDING HIGHLIGHT VISIBILITY V28 */

    if(display.showLandingHighlights===false){

      for(let i=objects.length-1;i>=0;i--){

        if(objects[i].type==='highlight'){
          objects.splice(i,1);
        }
      }
    }

    /* END PPI LANDING HIGHLIGHT VISIBILITY V28 */

    const margin=20;

    /* PPI LANDING ADAPTIVE DEPTH V15 */

    const highlightCount=objects.filter(
      obj=>obj.type==='highlight'
    ).length;

    const panoramaCount=objects.filter(
      obj=>obj.type==='link'
    ).length;

    // Highlights occupy less visual space than pins.
    const elementDensity=
      panoramaCount+highlightCount*.45;

    const densityPressure=Math.max(
      0,
      Math.min(
        1,
        (elementDensity-5)/18
      )
    );

    // Larger tours receive stronger perspective.
    /* PPI LANDING MOBILE LAYOUT V34 */

    const depthRatio=
      mobileView
        ? .59-densityPressure*.12
        : .65-densityPressure*.10;

    /* END PPI LANDING MOBILE LAYOUT V34 */

    // Preserve more empty space above the composition.
    const topClearance=Math.max(
      margin,
      h*(mobileView ? .15 : .23)
    );

    /* END PPI LANDING ADAPTIVE DEPTH V15 */

    const textBounds=
      content ? content.getBoundingClientRect() : null;

    const textRight=textBounds
      ? textBounds.right-bounds.left
      : w*.60;

    const textTop=textBounds
      ? textBounds.top-bounds.top
      : h*.60;

    const freeRight=Math.max(
      0,w-textRight-margin*2
    );

    const sideLayout=
      !mobileView && freeRight>=130;

    const hasTown=objects.some(
      obj=>obj.foreground===true
    );

    const panoCount=objects.filter(
      obj=>obj.type==='link'
    ).length;

    // Adapt density for larger tours.

    const density=clamp(
      Math.sqrt(9/Math.max(9,panoCount)),
      .48,
      1
    );

    // The start panorama is the nearest panorama
    // and occupies the lower right area.

    const startX=sideLayout

      ? clamp(
          textRight+freeRight*.53,
          w*.69,
          w-margin
        )

      : w*.72;

    const startY=sideLayout

      ? h*(hasTown ? .70 : .84)

      : clamp(
          /* PPI LANDING MOBILE CLEARANCE V36 */
          textTop-(mobileView ? 3 : margin),
          margin*3,
          h-margin
        );

    const startScale=
      (sideLayout
        ? (hasTown ? 2.15 : 2.365)
        : mobileView
          ? 1.30
          : 1.15
      )*density;

    const backY=Math.min(
      startY,
      Math.max(

        topClearance+65,

        startY-(startY-topClearance)*(
          1-Math.pow(
            .58,
            Math.max(1,maxLevel)
          )
        )
      )
    );


    /* PPI LANDING SIGN VECTOR V19 */

    function renderForegroundTownSign(obj){

      const ns='http://www.w3.org/2000/svg';

      // Render at the final visual size.
      const factor=obj.scale;

      const width=Math.round(108*factor);
      const height=Math.round(72*factor);

      const svg=document.createElementNS(ns,'svg');

      svg.setAttribute('width',String(width));
      svg.setAttribute('height',String(height));

      svg.setAttribute(
        'viewBox',
        `0 0 ${width} ${height}`
      );

      svg.setAttribute('aria-hidden','true');

      svg.classList.add('ppi-preview-vector-sign');

      const add=(tag,attrs,text)=>{

        const el=document.createElementNS(ns,tag);

        for(const [key,value] of Object.entries(attrs)){

          el.setAttribute(key,String(value));
        }

        if(text!==undefined){

          el.textContent=text;
        }

        svg.append(el);

        return el;
      };

      // PPI TOWN SIGN CORNER RADII V4
      const outline=inset=>{

        const l=inset;
        const r=width-inset;
        const t=inset;
        const b=height-inset;

        const depth=height*.065;

        const corners=[
          {x:l,y:t+depth},
          {x:r,y:t},
          {x:r,y:b},
          {x:l,y:b-depth}
        ];

        // Separate radii for nested contours.
        const baseRadius=
          inset<=3 ? 6 :
          inset<=7 ? 3.5 :
          2;

        const radius=Math.min(
          baseRadius*factor,
          (r-l)*.10,
          (b-t-depth*2)*.18
        );

        // Calculate tangent points directly on
        // the actual perspective edges.

        function edgePoint(corner,neighbor,distance){

          const dx=neighbor.x-corner.x;
          const dy=neighbor.y-corner.y;

          const length=Math.hypot(dx,dy);

          const offset=Math.min(
            distance,
            length*.30
          );

          return {
            x:corner.x+dx/length*offset,
            y:corner.y+dy/length*offset
          };
        }

        function point(p){

          return `${p.x.toFixed(2)} ${p.y.toFixed(2)}`;
        }

        const rounded=corners.map((corner,index)=>{

          const previous=corners[(index+3)%4];
          const next=corners[(index+1)%4];

          return {
            corner,
            entry:edgePoint(corner,previous,radius),
            exit:edgePoint(corner,next,radius)
          };
        });

        const commands=[
          `M ${point(rounded[0].entry)}`
        ];

        rounded.forEach((item,index)=>{

          if(index>0){

            commands.push(
              `L ${point(item.entry)}`
            );
          }

          commands.push(
            `Q ${point(item.corner)} ${point(item.exit)}`
          );
        });

        commands.push('Z');

        return commands.join(' ');
      };
      // END PPI TOWN SIGN CORNER RADII V4

      // Metal frame.
      add('path',{
        d:outline(3),
        fill:'#929c9e',
        stroke:'#d4dcdf',
        'stroke-width':3,
        'stroke-linejoin':'round'
      });

      // Yellow sign face.
      add('path',{
        d:outline(7),
        fill:'#ffbf00',
        stroke:'#202020',
        'stroke-width':2.5,
        'stroke-linejoin':'round'
      });

      // Inner black border.
      add('path',{
        d:outline(12),
        fill:'none',
        stroke:'#202020',
        'stroke-width':1.5,
        'stroke-linejoin':'round'
      });


      /* PPI TOWN SIGN HOMOGRAPHY V1 */

      const textLayer=add('image',{
        x:0,
        y:0,
        width,
        height,
        preserveAspectRatio:'none',
        'pointer-events':'none'
      });

      let typographyRendered=false;

      function renderProjectedTypography(){

        if(typographyRendered)return;

        const resolution=4;

        const pixelWidth=Math.max(
          1,Math.round(width*resolution)
        );

        const pixelHeight=Math.max(
          1,Math.round(height*resolution)
        );

        const source=document.createElement('canvas');

        source.width=pixelWidth;
        source.height=pixelHeight;

        const ctx=source.getContext('2d',{
          willReadFrequently:true
        });

        if(!ctx)return;

        ctx.scale(resolution,resolution);

        ctx.fillStyle='#161616';
        ctx.textAlign='center';
        ctx.textBaseline='alphabetic';

        const family=
          'Bahnschrift, DIN, Arial, sans-serif';

        const availableWidth=Math.max(
          1,width-36
        );

        function drawLine(value,baseline,size,weight){

          value=String(value || '')
            .replace(/\s+/g,' ')
            .trim();

          if(!value)return;

          ctx.font=
            weight+' '+size+'px '+family;

          const measured=ctx.measureText(value);

          if(measured.width>availableWidth){

            size*=availableWidth/measured.width;
          }

          ctx.font=
            weight+' '+size+'px '+family;

          ctx.fillText(
            value,
            width*.50,
            baseline
          );
        }

        // Draw both lines normally, without any
        // per-character distortion.

        /* PPI TOWN SIGN DYNAMIC TITLE V6 */

        const titleText=String(
          obj.name || ''
        ).replace(/\s+/g,' ').trim();

        const titleBaseSize=Math.max(
          10,Math.round(12*factor)
        );

        ctx.font=
          '700 '+titleBaseSize+'px '+family;

        const titleWidth=
          ctx.measureText(titleText).width;

        const titleOccupancy=
          titleWidth/Math.max(1,availableWidth);

        // Short names receive up to 30% more size.
        // Longer names retain their previous size.

        const titleBoost=1+.30*Math.max(
          0,
          Math.min(
            1,
            (.85-titleOccupancy)/.45
          )
        );

        const titleSize=Math.min(
          titleBaseSize*titleBoost,
          titleBaseSize*1.30
        );

        drawLine(
          titleText,
          height*.40,
          titleSize,
          700
        );

        /* END PPI TOWN SIGN DYNAMIC TITLE V6 */


        /* PPI TOWN SIGN DESCRIPTION CANVAS V2 */

        const descriptionText=String(
          obj.description || ''
        ).replace(/\s+/g,' ').trim();

        if(descriptionText){

          // Fixed font size relative to sign size.
          // Never shrink according to text length.

          const descriptionSize=Math.max(
            8,Math.round(7*factor)
          );

          ctx.font=
            '400 '+descriptionSize+'px '+family;

          const maxWidth=availableWidth;
          const words=descriptionText.split(' ');
          const lines=[];

          let line='';

          for(const word of words){

            if(lines.length>=2)break;

            const candidate=
              line ? line+' '+word : word;

            if(ctx.measureText(candidate).width<=maxWidth){

              line=candidate;
              continue;
            }

            if(line){

              lines.push(line);
              line='';

              if(lines.length>=2)break;
            }

            if(ctx.measureText(word).width<=maxWidth){

              line=word;

            }else{

              // Handle exceptionally long words
              // without reducing the font size.

              let fragment='';

              for(const character of Array.from(word)){

                const next=fragment+character;

                if(ctx.measureText(next).width>maxWidth){

                  if(fragment)lines.push(fragment);

                  fragment=character;

                  if(lines.length>=2)break;

                }else{

                  fragment=next;
                }
              }

              if(lines.length<2)line=fragment;
            }
          }

          if(line && lines.length<2){

            lines.push(line);
          }

          const visibleLines=lines.slice(0,2);

          const lineHeight=descriptionSize*1.22;

          // Keep single-line and two-line descriptions
          // centered within the same lower text area.

          const centerBaseline=height*.72;

          const firstBaseline=centerBaseline-
            ((visibleLines.length-1)*lineHeight/2);

          ctx.save();

          ctx.beginPath();

          ctx.rect(
            18,
            height*.45,
            availableWidth,
            height*.42
          );

          ctx.clip();

          visibleLines.forEach((text,index)=>{

            ctx.fillText(
              text,
              width*.50,
              firstBaseline+index*lineHeight
            );
          });

          ctx.restore();
        }

        /* END PPI TOWN SIGN DESCRIPTION CANVAS V2 */


        // Both lines share the exact same projective
        // geometry as the trapezoidal sign face.
        //
        // Source rectangle:
        // (0,0), (1,0), (1,1), (0,1)
        //
        // Destination:
        // (0,d), (1,0), (1,1), (0,1-d)

        const depth=.065;

        const k=-2*depth;

        const q=1+k;

        const input=ctx.getImageData(
          0,0,pixelWidth,pixelHeight
        );

        const output=document.createElement('canvas');

        output.width=pixelWidth;
        output.height=pixelHeight;

        const out=output.getContext('2d');

        if(!out)return;

        const result=out.createImageData(
          pixelWidth,pixelHeight
        );

        const src=input.data;
        const dst=result.data;

        // Inverse homography with bilinear alpha
        // sampling. Straight source lines remain
        // straight after projective transformation.

        for(let y=0;y<pixelHeight;y++){

          const v=(y+.5)/pixelHeight;

          for(let x=0;x<pixelWidth;x++){

            const u=(x+.5)/pixelWidth;

            const divisor=q-k*u;

            const sx=u/divisor;

            const projectiveScale=1+k*sx;

            const sy=(
              v*projectiveScale-depth*(1-sx)
            )/q;

            if(
              sx<0 || sx>1 ||
              sy<0 || sy>1
            )continue;

            const px=sx*pixelWidth-.5;
            const py=sy*pixelHeight-.5;

            const x0=Math.floor(px);
            const y0=Math.floor(py);

            const fx=px-x0;
            const fy=py-y0;

            function alphaAt(ax,ay){

              if(
                ax<0 || ay<0 ||
                ax>=pixelWidth ||
                ay>=pixelHeight
              )return 0;

              return src[
                (ay*pixelWidth+ax)*4+3
              ];
            }

            const alpha=

              alphaAt(x0,y0)*(1-fx)*(1-fy)+

              alphaAt(x0+1,y0)*fx*(1-fy)+

              alphaAt(x0,y0+1)*(1-fx)*fy+

              alphaAt(x0+1,y0+1)*fx*fy;

            if(alpha<=0)continue;

            const index=
              (y*pixelWidth+x)*4;

            dst[index]=22;
            dst[index+1]=22;
            dst[index+2]=22;
            dst[index+3]=Math.round(alpha);
          }
        }

        out.putImageData(result,0,0);

        textLayer.setAttribute(
          'href',
          output.toDataURL('image/png')
        );

        typographyRendered=true;
      }

      /* END PPI TOWN SIGN HOMOGRAPHY V1 */


      const wrapper=element(
        'div','ppi-preview-vector-sign-wrapper'
      );

      const pole=element(
        'div','ppi-preview-vector-sign-pole'
      );

      pole.style.width=
        Math.round(5*factor)+'px';

      pole.style.height=
        Math.round(27*factor)+'px';

      /* PPI LANDING SIGN POLE V32 */

      const poleOverlap=Math.ceil(
        height*.065/2+3
      );

      pole.style.marginTop=
        (-poleOverlap)+'px';

      pole.style.height=
        (
          Math.round(27*factor)+poleOverlap
        )+'px';

      /* END PPI LANDING SIGN POLE V32 */

      wrapper.append(svg,pole);

      return {
        wrapper,
        fit:renderProjectedTypography
      };
    }

    /* END PPI LANDING SIGN VECTOR V19 */

    const panoramaPositions=new Map();

    for(const obj of objects){

      if(obj.type!=='link')continue;

      const level=obj.level;

      const distance=maxLevel>0
        ? level/maxLevel
        : 0;

      // The visible fan expands toward the background.

      const perspective=

        (1-Math.pow(.72,level)) /

        Math.max(
          .28,
          1-Math.pow(.72,Math.max(1,maxLevel))
        );

      /* PPI LANDING SIZE VARIATION V18 */

      const sizeVariation=
        obj.groupCount>1

          ? 1+.15*Math.sin(
              (obj.groupIndex+1)*2.39996323+
              level*1.618033988
            )

          : 1;

      const scale=level===0

        ? startScale

        : Math.max(
            .12,
            startScale*
            Math.pow(depthRatio,level)*
            sizeVariation
          );

      /* END PPI LANDING SIZE VARIATION V18 */

      let x=startX;
      let y=startY;

      if(level>0){

        const rowCenter=
          startX+(
            w*(mobileView ? .43 : .28)-startX
          )*
          Math.pow(perspective,.68);

        const rowWidth=Math.min(

          w-margin*2,

          mobileView
            ? w*(.62+.38*perspective)
            : w*(.44+.56*perspective)
        );

        const rowLeft=clamp(

          rowCenter-rowWidth/2,

          margin,

          Math.max(margin,w-margin-rowWidth)
        );

        const irregularity=
          Math.sin(
            (obj.groupIndex+1)*1.618033988+
            level*2.39996323
          )*.10;

        const fraction=
          (obj.groupIndex+.5+irregularity)/
          obj.groupCount;

        x=rowLeft+fraction*rowWidth;

        // Prefer gaps between the previous depth's pins.

        if(level>1 && obj.groupCount<=3){

          const previous=Array.from(
            panoramaPositions.values()
          )
            .filter(pos=>pos.level===level-1)
            .map(pos=>pos.x)
            .sort((a,b)=>a-b);

          const gaps=previous.slice(1)
            .map((right,i)=>({

              x:(previous[i]+right)/2,

              width:right-previous[i]

            }))
            .filter(gap=>gap.width>=w*.09);

          gaps.sort(
            (a,b)=>b.width-a.width || a.x-b.x
          );

          const selected=gaps
            .slice(0,obj.groupCount)
            .sort((a,b)=>a.x-b.x);

          if(selected.length===obj.groupCount){

            x=x*.70+
              selected[obj.groupIndex].x*.30;

          }else if(obj.groupCount===1){

            x=x*.80+w*.32*.20;
          }
        }

        y=startY-(startY-backY)*perspective;

        // Small irregularities create a natural
        // spatial composition instead of rigid rows.

        const stagger=

          Math.sin(
            (obj.groupIndex+1)*2.39996323+
            level
          )*

          Math.min(
            95,
            h*(.065+.025*perspective)
          );

        y+=stagger;
      }

      x=clamp(x,margin,w-margin);
      y=clamp(y,margin,h-margin);

      panoramaPositions.set(
        obj.panoramaId,
        {x,y,scale,level}
      );

      positions.push({

        ...obj,

        x,
        y,
        scale,

        depth:1-distance,

        order:Math.max(
          20,1000-level*30
        )
      });
    }

    // ========================================
    // HIGHLIGHTS FOLLOW THEIR PANORAMA
    // ========================================

    for(const obj of objects){

      if(obj.type!=='highlight')continue;

      const parent=panoramaPositions.get(
        obj.panoramaId
      );

      if(!parent)continue;

      const index=obj.highlightIndex;

      // One selected town sign stays in the foreground.

      if(obj.foreground){

        positions.push({

          ...obj,

          x:sideLayout
            ? w-margin-125
            : w*.68,

          y:sideLayout
            ? h-margin-25
            : Math.max(margin*3,startY-45),

          scale:sideLayout
            ? 2.15
            : mobileView
              ? .95
              : 1.12,

          depth:1,

          order:2000
        });

        continue;
      }

      const side=index%2===0 ? -1 : 1;

      const ring=Math.floor(index/2)+1;

      const offsetX=
        side*ring*Math.max(
          24,58*parent.scale
        );

      const offsetY=Math.min(
        48,14*parent.scale*ring
      );

      const scale=Math.max(

        .12,

        parent.scale*

        (obj.style==='town-sign'

          ? .64

          : .374*
            (1-densityPressure*.15)*
            (
              1+.15*Math.sin(
                (index+1)*2.39996323+
                obj.level*1.618033988
              )
            )
        )
      );

      positions.push({

        ...obj,

        x:clamp(
          parent.x+offsetX,
          margin,
          w-margin
        ),

        y:clamp(
          parent.y-offsetY,
          margin,
          h-margin
        ),

        scale,

        depth:Math.max(
          0,1-obj.level/(maxLevel||1)
        ),

        order:Math.max(
          21,1001-obj.level*30
        )
      });
    }

    /* END PPI LANDING GRAPH LAYOUT V18 */



    positions.sort((a,b)=>{

      // First reserve the foreground town sign.
      // Then place panorama pins before their highlights.

      if(Boolean(a.foreground)!==Boolean(b.foreground)){
        return a.foreground ? -1 : 1;
      }

      if(a.type!==b.type){
        return a.type==='link' ? -1 : 1;
      }

      if(a.level!==b.level){
        return a.level-b.level;
      }

      return b.order-a.order;
    });

    const occupied=[];

    const overlap=(a,b,pad=12)=>
      a.left<b.right+pad &&
      a.right>b.left-pad &&
      a.top<b.bottom+pad &&
      a.bottom>b.top-pad;

    const rawContentRect=content
      ? content.getBoundingClientRect()
      : null;

    const contentRect=
      mobileView && rawContentRect
        ? {
            left:rawContentRect.left,
            right:rawContentRect.right,
            top:rawContentRect.top,
            bottom:rawContentRect.bottom,
            width:rawContentRect.width,
            height:rawContentRect.height
          }
        : rawContentRect;

    const offsets=[[0,0]];

    const stepX=mobileView
      ? Math.max(10,w*(.032-densityPressure*.008))
      : Math.max(18,w*.035);

    const stepY=mobileView
      ? Math.max(12,h*(.028-densityPressure*.006))
      : Math.max(18,h*.035);

    for(let ring=1;ring<=18;ring++){

      for(let dx=-ring;dx<=ring;dx++){

        for(let dy=-ring;dy<=ring;dy++){

          if(Math.max(
            Math.abs(dx),Math.abs(dy)
          )!==ring)continue;

          offsets.push([
            dx*stepX,
            dy*stepY
          ]);
        }
      }
    }

    offsets.sort((a,b)=>
      Math.hypot(a[0],a[1])-
      Math.hypot(b[0],b[1])
    );

    for(const obj of positions){

      // Follow the actual position of the panorama
      // after collision avoidance.

      if(obj.type==='highlight' && !obj.foreground){

        const parent=panoramaPositions.get(
          obj.panoramaId
        );

        if(parent){

          obj.x+=parent.shiftX || 0;
          obj.y+=parent.shiftY || 0;
        }
      }


      if(obj.type==='highlight' && !obj.foreground){

        const parent=panoramaPositions.get(
          obj.panoramaId
        );

        if(!parent || parent.placed!==true){
          continue;
        }
      }

      const node=element('div','ppi-preview-object');

      node.dataset.style=obj.style;

      node.dataset.level=String(obj.level);

      node.dataset.panoramaId=
        String(obj.panoramaId);

      node.dataset.foreground=
        String(Boolean(obj.foreground));

      /* PPI LANDING OPTICAL FINISH V16 */

      const depthOpacity=

        obj.foreground || obj.level===0

          ? 1

          : Math.max(

              .70,

              1-(
                obj.level===1
                  ? .05
                  : .05+(obj.level-1)*.08
              )
            );

      node.style.setProperty(
        '--ppi-v16-opacity',
        String(depthOpacity)
      );

      /* END PPI LANDING OPTICAL FINISH V16 */

      /* PPI LANDING ATMOSPHERIC DEPTH V13 */

      const atmosphericDepth=
        obj.foreground || obj.level===0

          ? 0

          : Math.min(
              1,
              obj.level/4
            );

      node.style.setProperty(

        '--ppi-atmospheric-brightness',

        String(1-atmosphericDepth*.13)
      );

      node.style.setProperty(

        '--ppi-atmospheric-blur',

        '0px'
      );

      /* END PPI LANDING ATMOSPHERIC DEPTH V13 */


      node.style.setProperty(
        '--ppi-preview-shadow-opacity',
        String(.13+obj.depth*.25)
      );

      node.style.setProperty(
        '--ppi-preview-shadow-blur',
        (2+obj.depth*4).toFixed(1)+'px'
      );

      node.style.setProperty(
        '--ppi-preview-shadow-offset',
        (1+obj.depth*4).toFixed(1)+'px'
      );


      node.style.left=obj.x+'px';
      node.style.top=obj.y+'px';
      node.style.zIndex=String(obj.order);

      node.style.setProperty(
        '--ppi-depth-scale',
        String(obj.scale)
      );

      let vectorSign=null;

      if(obj.foreground && obj.style==='town-sign'){

        vectorSign=renderForegroundTownSign(obj);

        node.classList.add('ppi-preview-native-sign');

        // Size is already represented in SVG geometry.
        // Do not upscale a rasterized text layer.

        node.style.setProperty(
          '--ppi-depth-scale','1'
        );

        node.append(vectorSign.wrapper);

      }else if(obj.type==='link'){

        const pin=element('div','ppi-preview-link');

        const icon=element(
          'div','ppi-preview-link-pin'
        );


        const style=surface.dataset.hotspotStyle || 'classic';

        icon.dataset.pinStyle=style;

        const color=/^#[0-9a-fA-F]{6}$/.test(
          display.svgPinColor || ''
        ) ? display.svgPinColor : '#1687bc';

        const files={
          'map-pin':'hotspot-map-pin.svg',
          'label-pin':'hotspot-label-pin.svg',
          'outline-pin':'hotspot-outline-pin.svg',
          'gps-pin':'hotspot-gps-pin.svg',
          'you-pin':'hotspot-you-pin.svg'
        };

        // Same asset resolver as tour-sphere.js.

        const assetUrl=file=>
          window.OC?.filePath
            ? window.OC.filePath(
                'photosphere_photos_integration',
                'img',
                file
              )
            : '/custom_apps/photosphere_photos_integration/img/'+file;

        const thumb=document.createElement('img');

        thumb.className='ppi-preview-target-thumb';
        thumb.alt='';
        thumb.decoding='async';
        thumb.src=thumbnailUrl(obj.targetId);

        thumb.addEventListener('error',()=>{
          thumb.hidden=true;
        },{once:true});

        // The panorama thumbnail is behind the pin.

        icon.append(thumb);

        if(files[style]){

          const figure=element(
            'span','ppi-preview-original-mask'
          );

          const mask='url("'+assetUrl(files[style])+'")';

          figure.style.maskImage=mask;
          figure.style.webkitMaskImage=mask;

          figure.style.backgroundColor=color;

          icon.append(figure);

        }else if(style==='blue'){

          const guide=document.createElement('img');

          guide.className='ppi-preview-original-guide';
          guide.src=assetUrl('hotspot-guide-blue.png');
          guide.alt='';

          icon.append(guide);

        }else{

          // Exact classic guide geometry from tour-sphere.js.

          const ns='http://www.w3.org/2000/svg';

          const svg=document.createElementNS(ns,'svg');

          svg.setAttribute('viewBox','0 0 90 66');
          svg.setAttribute('aria-hidden','true');

          const body=document.createElementNS(ns,'path');

          body.setAttribute(
            'd',
            'M 13 8 Q 20 28 33 31 L 40 39 M 77 8 Q 68 27 56 31 L 50 39 M 40 39 Q 32 49 31 66 M 50 39 Q 59 49 60 66'
          );

          body.setAttribute('fill','none');
          body.setAttribute('stroke','currentColor');
          body.setAttribute('stroke-width','4');
          body.setAttribute('stroke-linecap','round');
          body.setAttribute('stroke-dasharray','6 4');

          const head=document.createElementNS(ns,'ellipse');

          head.setAttribute('cx','45');
          head.setAttribute('cy','24');
          head.setAttribute('rx','10');
          head.setAttribute('ry','13');
          head.setAttribute('fill','none');
          head.setAttribute('stroke','currentColor');
          head.setAttribute('stroke-width','4');
          head.setAttribute('stroke-dasharray','6 3');

          svg.append(body,head);

          icon.append(svg);
        }


        pin.append(icon);

        /* PPI LANDING PREVIEW NAMES V1 */

        if(display.showLandingPinNames!==false){

          pin.append(
            element(
              'span',
              'ppi-preview-link-name',
              obj.name
            )
          );
        }

        /* END PPI LANDING PREVIEW NAMES V1 */

        node.append(pin);

      }else{

        const box=element(
          'div','ppi-preview-highlight'
        );

        const symbol=element(
          'span','ppi-preview-symbol',
          obj.style==='anchored' ? 'ⓘ' : '★'
        );

        const text=element(
          'div','ppi-preview-highlight-text'
        );

        text.append(
          element('span','ppi-preview-name',obj.name)
        );

        if(obj.description){

          text.append(
            element(
              'span',
              'ppi-preview-description',
              obj.description
            )
          );
        }

        if(obj.style==='town-sign'){

          const original=element(
            'div','ppi-preview-original-sign'
          );

          original.dataset.highlightStyle='town-sign';

          original.dataset.hasDescription=
            String(Boolean(obj.description));

          original.dataset.visible='true';
          original.dataset.immediate='true';

          const label=element(
            'div','ppi-preview-sign-frame'
          );

          const face=element(
            'span','ppi-preview-sign-face'
          );

          const name=element(
            'span','ppi-preview-sign-title',obj.name
          );

          const excerpt=element(
            'span','ppi-preview-sign-excerpt',
            Array.from(
              obj.description || ''
            ).slice(0,120).join('')
          );

          face.append(name,excerpt);
          label.append(face);
          original.append(label);

          node.append(
            original,
            element('div','ppi-preview-stem'),
            element('div','ppi-preview-ground')
          );

        }else{

          box.append(symbol,text);

          node.append(
            box,
            element('div','ppi-preview-stem'),
            element('div','ppi-preview-ground')
          );
        }
      }

      /* PPI LANDING STEM VISIBILITY V33 */

      const stem=node.querySelector(
        '.ppi-preview-stem'
      );

      if(stem){

        const scale=Math.max(.12,obj.scale);

        const townSign=obj.style==='town-sign';

        // Preserve the existing town-sign poles.

        const originalWidth=townSign ? 5 : 2;
        const originalHeight=17;

        const minWidth=townSign ? 1 : 1.5;
        const minHeight=townSign ? 4 : 7;

        const stemWidth=Math.max(
          originalWidth,
          minWidth/scale
        );

        const stemHeight=Math.max(
          originalHeight,
          minHeight/scale
        );

        stem.style.setProperty(
          'width',
          stemWidth.toFixed(3)+'px',
          'important'
        );

        stem.style.setProperty(
          'min-width',
          stemWidth.toFixed(3)+'px',
          'important'
        );

        stem.style.setProperty(
          'height',
          stemHeight.toFixed(3)+'px',
          'important'
        );

        stem.style.setProperty(
          'min-height',
          stemHeight.toFixed(3)+'px',
          'important'
        );
      }

      /* END PPI LANDING STEM VISIBILITY V33 */

      layer.append(node);

      if(vectorSign){

        vectorSign.fit();
      }


      let placed=false;

      // Prefer complete, collision-free objects.
      // Do not conceal a panorama pin behind a town sign.

      const gap=mobileView ? 7 : 12;

      const contentGap=mobileView ? 0 : gap;

      const candidates=obj.type==='highlight' &&
        obj.style!=='town-sign'
          ? [...offsets].sort((a,b)=>{

              const cost=p=>
                Math.abs(p[0])+
                Math.abs(p[1])*1.5+
                (p[1]<0 ? Math.abs(p[1])*2 : 0);

              return cost(a)-cost(b);
            })
          : offsets;


      /* PPI LANDING ADAPTIVE FIT V12 */

      const fitScales=

        obj.type==='link' && obj.level>0

          ? [1,.85,.70,.55]

          : [1];

      for(const fitScale of fitScales){

        node.style.setProperty(
          '--ppi-depth-scale',
          String(
            vectorSign ? 1 : obj.scale*fitScale
          )
        );

        for(const [dx,dy] of candidates){


        if(!obj.foreground){

          // Keep the start panorama close to its
          // preferred foreground position.

          if(obj.type==='link' && obj.level===0){

            if(Math.abs(dx)>w*.22 ||
               Math.abs(dy)>h*.27)continue;

          }else if(obj.type==='highlight'){

            // Highlights stay near their assigned panorama.

            if(Math.abs(dx)>Math.max(50,w*.12) ||
               Math.abs(dy)>Math.max(35,h*.12))continue;
          }
        }


        node.style.left=Math.max(
          12,Math.min(w-12,obj.x+dx)
        )+'px';

        node.style.top=Math.max(
          12,Math.min(h-12,obj.y+dy)
        )+'px';

        const visualRect=()=>{

          const rects=[
            node.getBoundingClientRect(),
            ...Array.from(
              node.querySelectorAll(
                '.ppi-preview-link-pin,'+
                '.ppi-preview-link-name,'+
                '.ppi-preview-target-thumb,'+
                '.ppi-preview-highlight,'+
                '.ppi-preview-original-sign,'+
                 '.ppi-preview-vector-sign-wrapper,'+
                 '.ppi-preview-sign-frame,'+
                '.ppi-preview-stem,'+
                '.ppi-preview-ground'
              )
            )
            .filter(el=>!el.hidden)
            .map(el=>el.getBoundingClientRect())
            .filter(r=>r.width>0 && r.height>0)
          ];

          return {
            left:Math.min(...rects.map(r=>r.left)),
            right:Math.max(...rects.map(r=>r.right)),
            top:Math.min(...rects.map(r=>r.top)),
            bottom:Math.max(...rects.map(r=>r.bottom))
          };
        };

        /* PPI LANDING LABEL SPACING V23 */

        if(obj.type==='link'){

          const label=node.querySelector(
            '.ppi-preview-link-name'
          );

          if(label){
            label.style.marginTop='-9px';
          }
        }

/* END PPI LANDING LABEL SPACING V23 */

        let rect=visualRect();

        // Keep the entire object within the hero image.

        const shiftX=
          rect.left<bounds.left+margin
            ? bounds.left+margin-rect.left
            : rect.right>bounds.right-margin
              ? bounds.right-margin-rect.right
              : 0;

        const shiftY=
          rect.top<bounds.top+topClearance
              ? bounds.top+topClearance-rect.top
            : rect.bottom>bounds.bottom-margin
              ? bounds.bottom-margin-rect.bottom
              : 0;

        node.style.left=Math.round(parseFloat(node.style.left)+shiftX)+'px';

        node.style.top=Math.round(parseFloat(node.style.top)+shiftY)+'px';

        rect=visualRect();

        const contentOverlap=
          contentRect &&
          overlap(rect,contentRect,16);

        const collisions=occupied.filter(
          other=>overlap(rect,other,gap)
        ).length;

        const outside=
          rect.left<bounds.left+margin ||
          rect.right>bounds.right-margin ||
          rect.top<bounds.top+topClearance ||
          rect.bottom>bounds.bottom-margin;

        if(outside)continue;

        if(!contentOverlap && collisions===0){

          occupied.push(rect);
          placed=true;
          break;
        }
      }

        if(placed)break;
      }

      /* END PPI LANDING ADAPTIVE FIT V12 */

      if(placed && obj.type==='link'){

        const parent=panoramaPositions.get(
          obj.panoramaId
        );

        if(parent){

          parent.placed=true;

          parent.shiftX=
            parseFloat(node.style.left)-parent.x;

          parent.shiftY=
            parseFloat(node.style.top)-parent.y;
        }
      }

      if(!placed){node.remove();}
    }




    /* PPI LANDING MOBILE ALIGNMENT V37 */

    if(mobileView && layer.children.length && content){

      const title=content.querySelector('h1');

      const titleTop=title
        ? title.getBoundingClientRect().top
        : content.getBoundingClientRect().top;

      const visualBottom=Math.max(

        ...Array.from(layer.children).flatMap(node=>{

          const elements=[
            node,
            ...node.querySelectorAll(
              '.ppi-preview-link-pin,'+
              '.ppi-preview-link-name,'+
              '.ppi-preview-highlight,'+
              '.ppi-preview-vector-sign-wrapper,'+
              '.ppi-preview-original-sign,'+
              '.ppi-preview-stem,'+
              '.ppi-preview-ground'
            )
          ];

          return elements
            .filter(el=>!el.hidden)
            .map(el=>el.getBoundingClientRect())
            .filter(rect=>rect.width>0 && rect.height>0)
            .map(rect=>rect.bottom);
        })
      );

      // Final visible gap above the tour title.
      const mobileBottomGap=2;

      const targetBottom=titleTop-mobileBottomGap;

      const shiftDown=Math.floor(
        targetBottom-visualBottom
      );

      if(Number.isFinite(shiftDown) && shiftDown>0){

        for(const node of layer.children){

          node.style.top=(
            parseFloat(node.style.top)+shiftDown
          )+'px';
        }
      }
    }

    /* END PPI LANDING MOBILE ALIGNMENT V37 */

    if(layer.children.length){

      if(animate){

        const ordered=Array.from(layer.children)
          .sort((a,b)=>{

            const aFront=
              a.dataset.foreground==='true';

            const bFront=
              b.dataset.foreground==='true';

            if(aFront!==bFront){

              return aFront ? -1 : 1;
            }

            const aLevel=
              Number(a.dataset.level || 0);

            const bLevel=
              Number(b.dataset.level || 0);

            if(aLevel!==bLevel){

              return aLevel-bLevel;
            }

            const aPin=
              a.dataset.style==='connection';

            const bPin=
              b.dataset.style==='connection';

            if(aPin!==bPin){

              return aPin ? -1 : 1;
            }

            return Number(b.style.zIndex)-
                   Number(a.style.zIndex);
          });

        const interval=ordered.length>1
          ? Math.min(170,950/(ordered.length-1))
          : 0;

        ordered.forEach((node,index)=>{

          node.style.setProperty(
            '--ppi-preview-delay',
            Math.round(index*interval)+'ms'
          );

          node.classList.add(
            'ppi-preview-enter'
          );
        });
      }

      ppiLandingPreviewAnimated=true;
    }
  }

  /* END PPI TOUR LANDING SPATIAL PREVIEW V1 */

  async function start() {
    try {
      const response=await fetch(api,{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'}});
      if(!response.ok)throw new Error('Tour ist nicht verfügbar (HTTP '+response.status+').');
      const data=await response.json();if(!data.success||!data.tour)throw new Error('Tour konnte nicht geladen werden.');
      tour=data.tour;display=tour.display||{};
      // PPI HIGHLIGHT DESIGN V1: presentation only.
      ppiEffectiveHighlightStyle=ppiResolvePanoramaHighlightStyle(null,display.highlightStyle);
      root.dataset.highlightStyle=ppiEffectiveHighlightStyle;
      byId('ppi-public-title').textContent=tour.name;
      applyTourWatermark(display);
      // Enabled in tour settings means available, not automatically expanded.
      setNavigationOpen(false);
      if(display.showTitle===false)byId('ppi-public-title').parentElement.hidden=true;
      navToggle.hidden=!navigationAllowed();
      mobileNav.hidden=!navigationAllowed();
      if(!navigationAllowed())setNavigationOpen(false);
      root.dataset.hotspotSize=['xsmall','small','medium','large','xlarge'].includes(display.hotspotSize)?display.hotspotSize:'medium';
      surface.style.setProperty('--ppi-svg-pin-color',/^#[0-9a-fA-F]{6}$/.test(display.svgPinColor||'')?display.svgPinColor:'#1687bc');
      surface.dataset.hotspotStyle=display.hotspotStyle==='chat-pin'?'map-pin':(['classic','blue','map-pin','label-pin','outline-pin','gps-pin','you-pin'].includes(display.hotspotStyle)?display.hotspotStyle:'classic');
      if(mobile())byId('ppi-public-guide').hidden=true;
      // Fullscreen is independent of legacy tour settings.
      nav.replaceChildren();
      for(const img of tour.images){
        const button=document.createElement('button');button.type='button';button.className='ppi-public-nav-card';button.dataset.id=String(img.id);
        button.title=img.name;button.setAttribute('aria-label','Panorama öffnen: '+img.name);
        const picture=document.createElement('img');picture.src=thumbnailUrl(img.id);picture.alt='';picture.loading='lazy';picture.decoding='async';
        picture.addEventListener('error',()=>{picture.hidden=true;button.classList.add('ppi-public-no-thumb');});
        const label=document.createElement('span');label.textContent=img.name.replace(/\.(jpe?g)$/i,'');
        button.append(picture,label);
        button.addEventListener('click',()=>showImage(img.id));nav.append(button);
      }
      if(!tour.images.length){viewer.hidden=false;status.textContent='In dieser Tour sind aktuell keine Bilder verfügbar.';return;}
      const startId=tour.images.some(img=>Number(img.id)===Number(display.startImageId))?display.startImageId:tour.images[0].id;
      // Keep the tour viewer inactive until the visitor explicitly starts it.
      // The cover image uses the same token-scoped endpoint as tour playback.
      const startImage=tour.images.find(img=>Number(img.id)===Number(startId))||tour.images[0];
      byId('ppi-public-landing-title').textContent=tour.name;
      byId('ppi-public-landing-panorama-count').textContent=`${tour.images.length} ${tour.images.length===1?'Panorama':'Panoramen'} entdecken`;

      /* PPI TOUR LANDING VISITOR TOTAL V1 */

      const visitorRow=byId('ppi-public-landing-visitors');
      const visitorLabel=byId('ppi-public-landing-visitor-count');

      const total=tour.visitorTotal;

      const visibleTotal=
        Number.isSafeInteger(total) && total>=0;

      visitorLabel.textContent=visibleTotal
        ? new Intl.NumberFormat().format(total) +
          (total===1?' Tour-Aufruf':' Tour-Aufrufe')
        : '';

      visitorRow.hidden=!visibleTotal;

      /* END PPI TOUR LANDING VISITOR TOTAL V1 */

      const intro=byId('ppi-public-landing-description');
      renderLandingDescription(intro,String(display.introText||'').trim());
      // V7.4: submit the cover first, then preload the selected panorama.
      cover.setAttribute('fetchpriority','high');
      // V6.19
      if(root.dataset.tourAdaptive==='1' && serverPreviewEnabled && !navigator.connection?.saveData &&
         !['slow-2g','2g'].includes(navigator.connection?.effectiveType||'')){
        quickId=Number(timedSetup(true)??startId);
        if(quickId!==Number(startImage.id)){
          quickImage=new Image();
          quickImage.fetchPriority='high';
        }
        preloadDebug('Titelbild / Tourstart',startImage.id+' / '+quickId);
        preloadDebug('Schnellstart verfügbar',String(quickId));
      }
      cover.style.opacity='0';
      cover.onload=()=>{
        if(quickId!==null)preloadDebug(quickImage===cover?'Startvorschau':'Titelbild',cover.naturalWidth+'×'+cover.naturalHeight+' · '+Math.round(performance.now())+' ms seit Aufruf');
        cover.style.opacity='';
        if(landing.hidden || matchMedia('(prefers-reduced-motion: reduce)').matches)return;
        cover.animate?.([{opacity:0},{opacity:1}],{duration:1800,easing:'ease-in-out'});
      };
      cover.onerror=()=>{cover.hidden=true;};
      cover.src=thumbnailUrl(startImage.id) + (thumbnailUrl(startImage.id).includes('?') ? '&' : '?') + (quickId===null || quickImage!==cover?'cover=1':'cover=1&planet=1');
      landing.hidden=false;
      viewer.hidden=true;
      warmStart(startId);
      try{musicPlayer=setupMusic(display.tourAudio);}catch(e){console.warn('Photo Sphere Audio',e);}

      // Preview rendering must never block the tour.

      const refreshLandingPreview=()=>{

        if(landing.hidden)return;

        try{
          renderLandingPreview(startImage);
        }catch(error){
          console.warn('Photo Sphere: Landing Preview',error);
          byId('ppi-public-landing-preview')
            ?.replaceChildren();
        }
      };

      requestAnimationFrame(refreshLandingPreview);

      let landingPreviewFrame=0;

      const landingPreviewResize=new ResizeObserver(()=>{

        cancelAnimationFrame(landingPreviewFrame);

        landingPreviewFrame=
          requestAnimationFrame(refreshLandingPreview);
      });

      landingPreviewResize.observe(landing);

      const landingContent=landing.querySelector(
        '.ppi-public-landing-content'
      );

      if(landingContent){
        landingPreviewResize.observe(landingContent);
      }

      startButton.addEventListener('click',()=>{

        landingPreviewResize.disconnect();

        cancelAnimationFrame(landingPreviewFrame);

      },{once:true});


      status.textContent='';
      startButton.addEventListener('click',()=>{
        if(startButton.disabled)return;
        startButton.disabled=true;
        musicPlayer?.start();
        viewer.hidden=false;
        landing.hidden=true;
        startClick=performance.now();
        const first=timedSetup();
        musicPlayer?.mount();
        const warm=neighbourCache.get(Number(first??startId));
        if(warm?.since!=null)preloadDebug('Vorlauf bis Klick',Math.round(startClick-warm.since)+' ms');
        showImage(first ?? startId,'start');
        // Correct canvas bounds after transitioning from a hidden container.
        requestAnimationFrame(()=>requestAnimationFrame(()=>sphere?.refreshMarkers()));
      },{once:true});
    }catch(error){status.textContent=error.message;landing.hidden=true;viewer.hidden=false;}
  }

  // Safe minimal Markdown rendering: no user HTML, only text, lists, links and predefined pictograms.
  function renderLandingDescription(container,source){
    container.replaceChildren();container.hidden=!source;
    if(!source)return;
    const svgNS='http://www.w3.org/2000/svg';
    const makeSvg=(kind)=>{
      const svg=document.createElementNS(svgNS,'svg');
      svg.setAttribute('viewBox','0 0 64 36');
      svg.setAttribute('role','img');
      svg.setAttribute('aria-label',kind==='quad'?'Quad / ATV':'Kameradrohne');
      svg.classList.add(kind==='quad'?'ppi-inline-quad':'ppi-inline-drone');
      const add=(name,attrs)=>{
        const element=document.createElementNS(svgNS,name);
        for(const [key,value] of Object.entries(attrs))element.setAttribute(key,String(value));
        svg.append(element);
      };
      if(kind==='quad'){
        add('circle',{cx:14,cy:27,r:7});
        add('circle',{cx:50,cy:27,r:7});
        add('path',{d:'M12 19 L20 18 L26 14 L41 14 L48 18 L55 19 M20 18 L25 26 L42 26 L48 18 M27 13 L30 9 L38 9 M43 14 L44 8 L50 8'});
      }else{
        add('circle',{cx:12,cy:11,r:6});
        add('circle',{cx:52,cy:11,r:6});
        add('path',{d:'M18 13 L27 19 L37 19 L46 13 M18 11 H26 M38 11 H46 M27 19 L37 19 L40 25 H24 Z'});
        add('rect',{x:28,y:24,width:8,height:7,rx:2});
      }
      return svg;
    };
    const appendInline=(parent,line)=>{
      const pattern=/(\[([^\]\r\n]{1,120})\]\((https?:\/\/[^\s)]+)\)|:quad:|:drone:|:360:)/gi;
      let last=0,match;
      while((match=pattern.exec(line))!==null){
        parent.append(document.createTextNode(line.slice(last,match.index)));
        const code=match[0].toLowerCase();
        if(code===':quad:'||code===':drone:'){
          parent.append(makeSvg(code===':quad:'?'quad':'drone'));
        }else if(code===':360:'){
          const badge=document.createElement('span');
          badge.className='ppi-inline-360';
          badge.setAttribute('role','img');
          badge.setAttribute('aria-label','360 Grad Panorama');
          badge.textContent='360°';
          parent.append(badge);
        }else{
          try{
            const url=new URL(match[3]);
            if(!['http:','https:'].includes(url.protocol))throw Error('invalid protocol');
            const link=document.createElement('a');link.href=url.href;
            link.textContent=match[2];link.target='_blank';
            link.rel='noopener noreferrer nofollow';
            parent.append(link);
          }catch(_error){parent.append(document.createTextNode(match[0]));}
        }
        last=pattern.lastIndex;
      }
      parent.append(document.createTextNode(line.slice(last)));
    };
    let list=null;
    for(const line of source.replace(/\r\n?/g,'\n').split('\n')){
      const bullet=/^\s*[-*]\s+(.+)$/.exec(line);
      const numbered=/^\s*\d+[.)]\s+(.+)$/.exec(line);
      if(bullet||numbered){
        const type=bullet?'ul':'ol';
        if(!list||list.tagName.toLowerCase()!==type){
          list=document.createElement(type);container.append(list);
        }
        const item=document.createElement('li');
        appendInline(item,(bullet||numbered)[1]);list.append(item);
      }else if(line.trim()){
        list=null;const para=document.createElement('p');
        appendInline(para,line);container.append(para);
      }else{list=null;}
    }
  }

  async function toggleFullscreen(){
    try{if(document.fullscreenElement)await document.exitFullscreen?.();
      else await root.requestFullscreen?.();}
    catch(error){setMessage('Vollbildmodus wurde vom Browser nicht erlaubt.');}
  }
  byId('ppi-public-fullscreen').addEventListener('click',toggleFullscreen);
  // Browsers forbid fullscreen requests without a user gesture; the CSS layout
  // already fills the visual viewport, including mobile screens.
  document.addEventListener('fullscreenchange',()=>{sphere?.refreshMarkers();});
  /* PPI PUBLIC BFCACHE RESTORE V4.15B3.3 */

  window.addEventListener('pageshow',event=>{

    if(event.persisted){

      location.reload();
    }
  });

  /* END PPI PUBLIC BFCACHE RESTORE V4.15B3.3 */

  window.addEventListener('pagehide',()=>{
    ++loaderToken;
    clearCinemaTimer();
    cancelStartZoom(false);autoReady=false;stopAutoRotation();
    ppiTransitionCancel();
    stopGyro();stopGyroHint();sphere?.destroy();sphere=null;clearTimeout(messageTimer);clearTimeout(preloadTimer);
    /* PPI PRELOAD CLEANUP FIX V4.14.2 */

    ++ppiPreloadGeneration;

    for(const entry of neighbourCache.values()){

      ppiCancelPreloadEntry(entry);
    }

    neighbourCache.clear();

    /* END PPI PRELOAD CLEANUP FIX V4.14.2 */
    window.removeEventListener('keydown',onKeyDown,true);window.removeEventListener('keyup',onKeyUp,true);
    if(movementFrame)cancelAnimationFrame(movementFrame);
  },{once:true});
  document.addEventListener('visibilitychange',()=>{
    if(document.hidden)ppiAnchorHide();
    else if(ppiUsesAnchoredHighlight())sphere?.refreshMarkers();
  });
  const ppiAnchorNavObserver=new MutationObserver(()=>{
    if(ppiUsesAnchoredHighlight()&&ppiAnchorStates.size)sphere?.refreshMarkers();
  });
  ppiAnchorNavObserver.observe(nav,{attributes:true,attributeFilter:['hidden']});
  window.addEventListener('pagehide',()=>{
    ppiAnchorNavObserver.disconnect();ppiAnchorHide();
  },{once:true});

  /* PPI CINEMATIC INFO V1 EVENTS */

  byId('ppi-cinematic-info-pause')
    ?.addEventListener('click',ppiReadTogglePause);

  const ppiReadResizeObserver=
    typeof ResizeObserver==='function'
      ? new ResizeObserver(ppiReadPosition)
      : null;

  ppiReadResizeObserver?.observe(viewer);
  ppiReadResizeObserver?.observe(nav);

  const ppiReadNavObserver=
    new MutationObserver(ppiReadPosition);

  ppiReadNavObserver.observe(nav,{
    attributes:true,
    attributeFilter:['hidden']
  });

  document.addEventListener(
    'visibilitychange',()=>{

      if(ppiReadState){
        ppiReadState.previous=null;
      }

      if(document.hidden){

        cancelAnimationFrame(ppiReadFrameId);
        ppiReadFrameId=0;

      }else{

        ppiReadPosition();
        ppiReadSchedule();

        sphere?.refreshMarkers();
      }
    }
  );

  window.addEventListener(
    'pagehide',()=>{

      ppiReadReset();

      ppiReadResizeObserver?.disconnect();
      ppiReadNavObserver.disconnect();

    },{once:true}
  );


  start();
})();


/* PPI TV CAST ASSISTANT V1 */

;(() => {
    'use strict';

    function initCastAssistant() {

        const root = document.getElementById('ppi-public-tour');

        if (!root || root.dataset.ppiCastInitialized) return;

        const desktop = document.getElementById('ppi-public-cast');
        const mobile = document.getElementById('ppi-public-mobile-cast');

        if (!desktop || !mobile) return;

        root.dataset.ppiCastInitialized = '1';

        const triggers = [desktop, mobile];

        function detectPlatform() {

            const ua = navigator.userAgent || '';
            const platform = navigator.userAgentData?.platform
                || navigator.platform
                || '';

            if (/Android/i.test(ua)) {
                if (/SamsungBrowser|SM-[A-Z0-9]/i.test(ua)) {
                    return 'samsung';
                }
                return 'android';
            }

            if (/iPhone|iPad|iPod/i.test(ua) ||
                (/Mac/i.test(platform) &&
                 navigator.maxTouchPoints > 1)) {
                return 'ios';
            }

            if (/Windows|Win32|Win64/i.test(platform + ' ' + ua)) {
                return 'windows';
            }

            if (/Mac/i.test(platform + ' ' + ua)) {
                return 'mac';
            }

            return 'other';
        }

        const devices = {

            windows: {
                name: 'Windows · Miracast',
                label: 'Windows',
                steps: [
                    'Drücke die unten angezeigte Tastenkombination.',
                    'Wähle deinen Fernseher aus.',
                    'Bestätige gegebenenfalls die Verbindung am TV.'
                ],
                shortcut: true
            },

            mac: {
                name: 'macOS · Apple AirPlay',
                label: 'Apple Mac',
                steps: [
                    'Öffne das Kontrollzentrum in der Menüleiste.',
                    'Wähle Bildschirmsynchronisierung.',
                    'Wähle deinen AirPlay-kompatiblen Fernseher.'
                ]
            },

            ios: {
                name: 'iPhone / iPad · Apple AirPlay',
                label: 'Apple iPhone / iPad',
                steps: [
                    'Öffne das Kontrollzentrum.',
                    'Tippe auf Bildschirmsynchronisierung.',
                    'Wähle deinen AirPlay-kompatiblen Fernseher.'
                ]
            },

            samsung: {
                name: 'Samsung · Smart View',
                label: 'Samsung Android',
                steps: [
                    'Öffne die vollständigen Schnelleinstellungen.',
                    'Tippe auf Smart View.',
                    'Wähle deinen kompatiblen Fernseher aus.'
                ]
            },

            android: {
                name: 'Android · Bildschirmübertragung',
                label: 'Android',
                steps: [
                    'Öffne die Schnelleinstellungen.',
                    'Wähle Cast oder Bildschirm übertragen.',
                    'Alternativ nutze Google Home bei kompatiblen Empfängern.'
                ]
            },

            other: {
                name: 'Bildschirmübertragung',
                label: 'Anderes Gerät',
                steps: [
                    'Öffne die Bildschirmübertragung deines Betriebssystems.',
                    'Wähle einen kompatiblen Fernseher aus.',
                    'Bei unterstützten Desktop-Browsern kannst du auch das Browsermenü prüfen.'
                ]
            }
        };

        function create(tag, className, text) {

            const element = document.createElement(tag);

            if (className) element.className = className;

            if (text !== undefined) element.textContent = text;

            return element;
        }

        const panel = create('section');

        panel.id = 'ppi-public-cast-panel';

        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-modal', 'false');
        panel.setAttribute('aria-labelledby', 'ppi-cast-title');
        panel.setAttribute('aria-hidden', 'true');
        panel.inert = true;

        const header = create('div', 'ppi-cast-heading');

        const title = create(
            'strong', '', 'Auf TV übertragen'
        );

        title.id = 'ppi-cast-title';

        const close = create(
            'button', 'ppi-cast-close', '×'
        );

        close.type = 'button';
        close.title = 'Schließen';
        close.setAttribute('aria-label', 'Schließen');

        header.append(title, close);

        const platformLabel = create(
            'div', 'ppi-cast-platform'
        );

        const shortcut = create(
            'div', 'ppi-cast-shortcut'
        );

        shortcut.append(
            create('kbd', '', '⊞ Win'),
            create('span', '', '+'),
            create('kbd', '', 'K')
        );

        const steps = create('ol', 'ppi-cast-steps');

        const label = create(
            'label',
            'ppi-cast-device-label',
            'Gerät auswählen'
        );

        label.htmlFor = 'ppi-cast-device-select';

        const select = create('select');

        select.id = 'ppi-cast-device-select';

        Object.entries(devices).forEach(([key, value]) => {

            const option = create(
                'option', '', value.label
            );

            option.value = key;

            select.append(option);
        });

        const note = create(
            'p',
            'ppi-cast-note',
            'Die Verbindung wird über dein Betriebssystem hergestellt. Ein kompatibler Fernseher oder Empfänger ist erforderlich.'
        );

        panel.append(
            header,
            platformLabel,
            shortcut,
            steps,
            label,
            select,
            note
        );

        root.append(panel);

        let opened = false;
        let activeTrigger = null;

        function updateDevice() {

            const device = devices[select.value]
                || devices.other;

            platformLabel.textContent = device.name;

            shortcut.style.display =
                device.shortcut ? 'flex' : 'none';

            steps.replaceChildren();

            device.steps.forEach(step => {
                steps.append(create('li', '', step));
            });
        }

        select.value = detectPlatform();

        updateDevice();

        select.addEventListener('change', updateDevice);

        function positionPanel() {

            if (!opened) return;

            const rootRect = root.getBoundingClientRect();

            const desktopVisible =
                desktop.getClientRects().length > 0;

            const anchor = desktopVisible
                ? desktop
                : activeTrigger;

            const rect = anchor?.getBoundingClientRect();

            const desiredTop = rect && rect.height
                ? rect.bottom - rootRect.top + 10
                : 76;

            const availableHeight = root.clientHeight;

            const maximumTop = Math.max(
                12,
                availableHeight - panel.offsetHeight - 12
            );

            panel.style.top = Math.max(
                12,
                Math.min(desiredTop, maximumTop)
            ) + 'px';

            panel.style.maxHeight =
                Math.max(0, availableHeight - 24) + 'px';

            if (desktopVisible) {

                const right = rootRect.right
                    - desktop.getBoundingClientRect().right;

                panel.style.right =
                    Math.max(12, right) + 'px';

            } else {

                panel.style.right = '12px';
            }
        }

        function openPanel(trigger) {

            opened = true;
            activeTrigger = trigger;

            panel.inert = false;

            panel.setAttribute('aria-hidden', 'false');
            panel.classList.add('ppi-cast-open');

            root.classList.add('ppi-cast-active');
            root.classList.remove('ppi-cursor-hidden');

            triggers.forEach(button => {
                button.setAttribute('aria-expanded', 'true');
            });

            positionPanel();

            close.focus({preventScroll:true});
        }

        function closePanel(restoreFocus = false) {

            if (!opened) return;

            opened = false;

            if (restoreFocus && activeTrigger?.getClientRects().length) {
                activeTrigger.focus({preventScroll:true});
            } else if (panel.contains(document.activeElement)) {
                document.activeElement.blur();
            }

            panel.classList.remove('ppi-cast-open');
            panel.setAttribute('aria-hidden', 'true');
            panel.inert = true;

            root.classList.remove('ppi-cast-active');

            triggers.forEach(button => {
                button.setAttribute('aria-expanded', 'false');
            });
        }

        triggers.forEach(button => {

            button.addEventListener('click', event => {

                event.preventDefault();
                event.stopPropagation();

                if (opened) {
                    closePanel(true);
                } else {
                    openPanel(button);
                }
            });
        });

        close.addEventListener('click', event => {

            event.preventDefault();
            event.stopPropagation();

            closePanel(true);
        });

        // Interaktion im Overlay darf das Panorama nicht bewegen.

        [
            'pointerdown',
            'pointermove',
            'pointerup',
            'touchstart',
            'touchmove',
            'touchend',
            'wheel',
            'click',
            'dblclick',
            'keydown',
            'keyup'
        ].forEach(type => {

            panel.addEventListener(type, event => {
                event.stopPropagation();
            });
        });

        document.addEventListener('pointerdown', event => {

            if (!opened) return;

            if (panel.contains(event.target)) return;

            if (triggers.some(
                button => button.contains(event.target)
            )) return;

            closePanel();

        }, true);

        document.addEventListener('keydown', event => {

            if (!opened || event.key !== 'Escape') return;

            event.preventDefault();
            event.stopImmediatePropagation();

            closePanel(true);

        }, true);

        window.addEventListener('resize', positionPanel);

        document.addEventListener(
            'fullscreenchange',
            positionPanel
        );
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initCastAssistant,
            {once:true}
        );

    } else {

        initCastAssistant();
    }

})();

/* END PPI TV CAST ASSISTANT V1 */

;(()=>{
  'use strict';
  function init(){
    const el=id=>document.getElementById('ps-fb-'+id);
    const dialog=document.getElementById('ps-feedback');
    if(!dialog || dialog.dataset.bound)return;
    dialog.dataset.bound='1';
    const address='napoweb.feedback@gmail.com';
    const tech=el('tech'),details=el('details'),status=el('status'),fallback=el('fallback');
    const subject=el('subject'),message=el('message');
    function diagnostics(){
      const ua=navigator.userAgent;
      const browser=ua.match(/(?:EdgA?|EdgiOS|OPR|Firefox|FxiOS|CriOS|Chrome)\/[0-9]+/g)?.pop()
        || (ua.includes('Safari')?'Safari':'unbekannt');
      const os=/Android/.test(ua)?'Android':/iPhone|iPad|iPod/.test(ua)?'iOS':
        /Windows/.test(ua)?'Windows':/Macintosh/.test(ua)?'macOS':/Linux/.test(ua)?'Linux':'unbekannt';
      const nc=String(window.OC?.config?.versionstring||'');
      let gl='unbekannt';
      try{
        const ctx=document.createElement('canvas').getContext('webgl');
        gl=ctx?'verfügbar':'nicht verfügbar';
        ctx?.getExtension('WEBGL_lose_context')?.loseContext();
      }catch{}
      return ['Photo Sphere 0.4.80 · Test V9.5',/^\d+(\.\d+){1,3}$/.test(nc)?'Nextcloud '+nc:'',
        browser+' · '+os,screen.width+' × '+screen.height+' CSS-Pixel · '+(matchMedia('(pointer:coarse)').matches?'Touch':'Desktop'),
        'WebGL · '+gl].filter(Boolean).join('\n');
    }
    tech.onchange=()=>{details.hidden=!tech.checked;details.textContent=tech.checked?diagnostics():'';};
    function compose(){
      const title='[Photo Sphere] '+el('category').value+' – '+subject.value.trim().replace(/[\r\n]/g,' ');
      const body=message.value.trim()+(tech.checked?'\n\n'+details.textContent:'');
      return {title,body:body.replace(/\r?\n/g,'\r\n')};
    }
    function clear(){status.textContent='';fallback.hidden=true;fallback.value='';}
    el('form').oninput=()=>{clear();subject.setCustomValidity('');message.setCustomValidity('');};
    el('close').onclick=()=>dialog.close();
    el('copy').onclick=async()=>{
      const {title,body}=compose();
      const text=title+'\n\n'+body;
      try{await navigator.clipboard.writeText(text);status.textContent='Betreff und Nachricht kopiert.';}
      catch{fallback.value=text;fallback.hidden=false;fallback.focus();fallback.select();status.textContent='Bitte den markierten Text kopieren.';}
    };
    el('form').onsubmit=e=>{
      e.preventDefault();
      for(const field of [subject,message]){
        if(!field.value.trim()){field.setCustomValidity('Bitte ausfüllen.');field.reportValidity();return;}
      }
      const {title,body}=compose();
      const link=document.createElement('a');
      link.href='mailto:'+address+'?subject='+encodeURIComponent(title)+'&body='+encodeURIComponent(body);
      status.textContent='Falls sich kein Mailprogramm öffnet oder der Text gekürzt wird, nutze „Text kopieren“.';
      link.click();
    };
    for(const id of ['editor','tour','mobile']){
      const btn=document.getElementById('ps-feedback-'+id);
      if(!btn)continue;
      btn.onclick=()=>{
        if(id==='editor')document.getElementById('ppi-feedback-open')?.click();
        if(id==='tour')document.getElementById('ppi-public-guide').hidden=true;
        if(id==='mobile' && document.getElementById('ppi-public-gyro')?.dataset.open==='true')document.getElementById('ppi-public-gyro-grip')?.click();
        clear();tech.checked=false;tech.onchange();
        dialog.showModal();
      };
    }
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
})();
