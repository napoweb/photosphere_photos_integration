/* Photo Sphere Tour Editor – navigation visibility fix 0.4.62.133. */
(() => {
  'use strict';
  const root = document.getElementById('ppi-tours-app');
  if (!root) return;
  // Diagnostic marker: verifies that the browser loaded the matching script.
  root.dataset.tourEditorBuild = '0.4.62.133-navigation-fix';
  const byId = id => document.getElementById(id);
  const api = root.dataset.apiUrl;
  const filesApi = root.dataset.filesUrl;
  const imageApi = root.dataset.imageUrl;
  const publicRoute = root.dataset.publicRoute || '';
  // Match the server's midnight rule using the owner's Nextcloud timezone.
  // The API supplies the resolved timezone, including its configured fallback.
  function shareExpiryToday(record) {
    const zone = record?.shareExpiryTimezone || 'UTC';
    let formatter;
    try {
      formatter = new Intl.DateTimeFormat('en-US-u-ca-gregory', {
        timeZone: zone, year: 'numeric', month: '2-digit', day: '2-digit'
      });
    } catch (_) {
      formatter = new Intl.DateTimeFormat('en-US-u-ca-gregory', {
        timeZone: 'UTC', year: 'numeric', month: '2-digit', day: '2-digit'
      });
    }
    const parts = Object.fromEntries(formatter.formatToParts(new Date())
      .filter(part => ['year', 'month', 'day'].includes(part.type))
      .map(part => [part.type, part.value]));
    return `${parts.year}-${parts.month}-${parts.day}`;
  }
  function shareExpiredOn(expiry, record) {
    return Boolean(expiry && expiry <= shareExpiryToday(record));
  }
  function earliestShareExpiry(record) {
    const [year, month, day] = shareExpiryToday(record).split('-').map(Number);
    // UTC arithmetic is for calendar-day increment only; the server handles actual timezone midnight.
    return new Date(Date.UTC(year, month - 1, day + 1)).toISOString().slice(0, 10);
  }
  let tourWatermarks = [];
  let tourWatermarksRequest = null;
  async function loadTourWatermarks() {
    try {
      const result = await request(root.dataset.watermarkLibraryUrl);
      return Array.isArray(result.images) ? result.images : [];
    } catch (error) { return []; }
  }

  let tours = [], active = null, browsing = {id: 0, path: '/', parentId: 0};
  const selectedFiles = new Map();
  const previewUrl = (id, x = 320, y = 180) => {
    const route = window.OC?.generateUrl ? window.OC.generateUrl('/core/preview') : '/index.php/core/preview';
    return `${route}?fileId=${encodeURIComponent(id)}&x=${x}&y=${y}&a=true&forceIcon=false`;
  };
  // All cover thumbnails follow the panorama selected under Tour > Darstellung.
  // Fall back only when the saved start image is absent from the tour.
  function tourCoverImage(tour) {
    const images = Array.isArray(tour?.images) ? tour.images : [];
    const startId = Number(tour?.display?.startImageId);
    return images.find(item => Number(item.id) === startId && startId > 0)
      || images[0] || null;
  }
  function imageThumb(id, width=320, height=180, loading='eager') {
    const img = node('img'); img.loading = loading; img.decoding = 'async';
    img.src = previewUrl(id,width,height);
    img.alt = 'Panorama-Vorschaubild'; img.className='ppi-pano-thumb';
    img.addEventListener('error', () => {img.style.display = 'none'; img.parentElement?.classList.add('ppi-no-thumb');});
    return img;
  }
  // Tour-specific, authenticated 360° editor. Never registered in Nextcloud Files/Photos.
  const previewDialog = byId('ppi-tour-preview');
  document.body.appendChild(previewDialog);

  /* PPI EDITOR APPEARANCE SYNC 0.4.75 V2C */

  // The preview lives outside the application root.
  // Mirror the resolved appearance without changing
  // the global Nextcloud theme or the dialog location.

  function ppiSyncPreviewAppearance() {

    const appearance = root.getAttribute('data-ppi-appearance');

    if(appearance === 'light' || appearance === 'dark') {

      if(previewDialog.getAttribute('data-ppi-appearance') !== appearance) {
        previewDialog.setAttribute('data-ppi-appearance', appearance);
      }

    } else {

      previewDialog.removeAttribute('data-ppi-appearance');

    }
  }

  ppiSyncPreviewAppearance();

  const ppiPreviewAppearanceObserver = new MutationObserver(
    ppiSyncPreviewAppearance
  );

  ppiPreviewAppearanceObserver.observe(root, {
    attributes: true,
    attributeFilter: ['data-ppi-appearance']
  });

  // Refresh after restoring the page from browser history.
  window.addEventListener('pageshow', ppiSyncPreviewAppearance);

  window.addEventListener('pagehide', event => {

    if(!event.persisted) {

      ppiPreviewAppearanceObserver.disconnect();

      window.removeEventListener(
        'pageshow',
        ppiSyncPreviewAppearance
      );

    }
  });

  /* END PPI EDITOR APPEARANCE SYNC 0.4.75 V2C */

  let previewImageId = null, sphere = null, placeMode = false, pendingPoint = null;
  const sphereRoot = byId('ppi-preview-sphere');

  /* PPI PREVIEW START VIEW EDITOR V1 */

  let ppiPreviewLoadSerial = 0;
  let ppiPreviewSaveBusy = false;

  function ppiPreviewCurrentImage() {
    return active?.images?.find(
      item => Number(item.id) === Number(previewImageId)
    );
  }

  function ppiPreviewDefaultView(id) {
    const startId = Number(
      active?.display?.startImageId ||
      active?.images?.[0]?.id
    );

    return {
      yaw: Number(id) === startId
        ? (Number(active?.display?.startYaw) || 0) * Math.PI / 180
        : 0,
      pitch: 0
    };
  }

  /* PPI START VIEW TOOLBAR V1.1 */

  let ppiStartViewFeedbackTimer=null;

  function ppiPreviewStartViewMessage(message, state = '') {

    const status=byId('ppi-preview-start-view-status');

    const button=byId('ppi-preview-start-view-save');

    const label=byId('ppi-preview-start-view-save-label');

    clearTimeout(ppiStartViewFeedbackTimer);
    ppiStartViewFeedbackTimer=null;

    // Preserve the full accessible status message.

    status.textContent=message;
    status.dataset.state=state;

    const resetLabel=()=>{

      button.dataset.feedback='';

      button.title='Aktuelle Startansicht speichern';

      label.textContent='Startansicht speichern';
    };

    resetLabel();

    if(!message)return;

    if(state==='success'){

      button.dataset.feedback='success';

      button.title=message;

      label.textContent=
        message.includes('wiederhergestellt')
          ? 'Zurückgesetzt ✓'
          : 'Startansicht gespeichert ✓';

      ppiStartViewFeedbackTimer=setTimeout(()=>{

        resetLabel();

        ppiStartViewFeedbackTimer=null;

      },2500);

    }else if(state==='error'){

      button.dataset.feedback='error';

      button.title=message;

      label.textContent='Nicht gespeichert';

    }else{

      button.dataset.feedback='busy';

      button.title=message;

      label.textContent=message;
    }
  }

  /* END PPI START VIEW TOOLBAR V1.1 */

  function ppiPreviewStartViewSync(visible =
    !previewDialog.hidden &&
    !sphereRoot.hidden &&
    Boolean(ppiPreviewCurrentImage())
  ) {
    const ready = Boolean(
      visible && sphere?.isReady?.() && !ppiPreviewSaveBusy
    );

    byId('ppi-preview-start-view-actions').hidden = !visible;
    byId('ppi-preview-start-view-save').disabled = !ready;
    byId('ppi-preview-start-view-reset').disabled = !ready;

    ppiHighlightVisible=visible;
    ppiHighlightRender();
  }

  function ppiStartViewsEqual(a, b) {
    if (a == null || b == null) return a == null && b == null;

    return ['yaw','pitch','fov'].every(key =>
      Number.isFinite(a[key]) &&
      Number.isFinite(b[key]) &&
      Math.abs(a[key] - b[key]) <= 1e-8
    );
  }

  async function ppiSavePreviewStartView(reset = false) {
    const image = ppiPreviewCurrentImage();

    if (!active || !image || !sphere?.isReady?.() ||
        ppiPreviewSaveBusy || previewDialog.hidden) return;

    const id = Number(image.id);
    const tourId = String(active.id);
    const camera = sphere;
    const serial = ppiPreviewLoadSerial;

    const samePreview = () =>
      !previewDialog.hidden &&
      ppiPreviewLoadSerial === serial &&
      sphere === camera &&
      Number(previewImageId) === id &&
      String(active?.id) === tourId;

    if (ppiTourAutoManual || String(ppiTourAutoId) !== tourId) {
      ppiPreviewStartViewMessage(
        'Speicherung momentan nicht verfügbar.', 'error'
      );
      return;
    }

    const view = camera.getSavedStartView();

    if (!['yaw','pitch','fov'].every(
        key => Number.isFinite(view[key])
    )) {
      ppiPreviewStartViewMessage(
        'Ungültige Kameraposition.', 'error'
      );
      return;
    }

    const next = reset ? null : {
      yaw: Math.atan2(Math.sin(view.yaw), Math.cos(view.yaw)),
      pitch: Math.max(-1.54, Math.min(1.54, view.pitch)),
      fov: view.fov
    };

    ppiPreviewSaveBusy = true;
    ppiPreviewStartViewSync();
    ppiPreviewStartViewMessage('Speichere …');

    try {
      // Serialize with the existing autosave mechanism.
      await ppiTourAutoWait();

      if (!active || String(active.id) !== tourId ||
          String(ppiTourAutoId) !== tourId ||
          ppiTourAutoManual) {
        throw new Error('Tour wurde gewechselt.');
      }

      const current = active.images.find(
        item => Number(item.id) === id
      );

      if (!current) {
        throw new Error('Panorama nicht mehr vorhanden.');
      }

      // Explicit null resets the custom view.
      current.startView = next;

      const signature = ppiTourAutoSignature(ppiTourAutoValues());

      if (signature !== ppiTourAutoLast) {
        await ppiTourAutoFlush();

        if (String(ppiTourAutoId) !== tourId ||
            ppiTourAutoFailed ||
            ppiTourAutoLast !== signature) {
          throw new Error('Server hat Speicherung nicht bestätigt.');
        }
      }

      if (samePreview()) {
        if (reset) {
          camera.setStartView(ppiPreviewDefaultView(id));
        }

        ppiPreviewStartViewMessage(
          reset
            ? 'Standardansicht wiederhergestellt ✓'
            : 'Startansicht gespeichert ✓',
          'success'
        );
      }
    } catch (error) {
      if (samePreview()) {
        ppiPreviewStartViewMessage(
          'Nicht gespeichert. Bitte erneut versuchen.',
          'error'
        );
      }

      notify(
        'Startansicht konnte nicht gespeichert werden: '
        + error.message,
        true
      );
    } finally {
      ppiPreviewSaveBusy = false;
      ppiPreviewStartViewSync();

      if (active && String(active.id) === tourId &&
          !ppiTourAutoFailed) {
        ppiTourAutoSchedule();
      }
    }
  }

  byId('ppi-preview-start-view-save').addEventListener(
    'click', () => void ppiSavePreviewStartView(false)
  );

  byId('ppi-preview-start-view-reset').addEventListener(
    'click', () => void ppiSavePreviewStartView(true)
  );

  /* END PPI PREVIEW START VIEW EDITOR V1 */

  /* PPI PANORAMA HIGHLIGHTS V1 */

  let ppiHighlightDraft=null;
  let ppiHighlightPicking=false;
  let ppiHighlightVisible=false;

  const ppiHighlightLimit=20;

  function ppiHighlightItems(){
    const items=ppiPreviewCurrentImage()?.highlights;
    return Array.isArray(items)?items:[];
  }

  function ppiHighlightStatus(message){
    byId('ppi-preview-highlight-status').textContent=message;
  }

  function ppiHighlightReady(){
    return Boolean(
      !previewDialog.hidden &&
      sphere?.isReady?.() &&
      ppiPreviewCurrentImage() &&
      !ppiPreviewSaveBusy
    );
  }

  // PPI HIGHLIGHT NAMES V1

  function ppiHighlightName(view,index){

    return typeof view.name==='string' &&
           view.name.trim()
      ? view.name
      : 'Highlight '+(index+1);
  }

  function ppiHighlightRenameItems(items,index,value){

    if(!items[index] ||
       typeof value!=='string' ||
       /[\p{Cc}\p{Zl}\p{Zp}]/u.test(value)){
      return null;
    }

    const name=value.trim();

    if(Array.from(name).length>80){
      return null;
    }

    const next=[...items];

    next[index]={...items[index]};

    if(name){
      next[index].name=name;
    }else{
      delete next[index].name;
    }

    return next;
  }


  /* PPI HIGHLIGHT DRAWER V1 */

  let ppiHighlightDrawer=null;

  function ppiHighlightDrawerCreate(){

    if(ppiHighlightDrawer)return ppiHighlightDrawer;

    const viewport=sphereRoot.closest(
      '.ppi-preview-viewport'
    );

    const panel=byId('ppi-preview-highlight-panel');

    if(!viewport || !panel){
      console.warn('Photo Sphere: Highlight-Schubfach nicht verfügbar.');
      return null;
    }

    const host=document.createElement('div');

    host.id='ppi-highlight-drawer';
    host.hidden=true;

    const grip=document.createElement('button');

    grip.type='button';
    grip.id='ppi-highlight-drawer-grip';

    grip.title='Highlights einblenden';

    grip.setAttribute(
      'aria-label','Highlights einblenden'
    );

    grip.setAttribute(
      'aria-expanded','false'
    );

    grip.setAttribute(
      'aria-controls','ppi-highlight-drawer-body'
    );

    const arrow=document.createElement('span');

    arrow.className='ppi-highlight-drawer-arrow';
    arrow.textContent='‹';
    arrow.setAttribute('aria-hidden','true');

    grip.append(arrow);

    const body=document.createElement('section');

    body.id='ppi-highlight-drawer-body';

    body.setAttribute(
      'aria-label','Highlights dieses Panoramas'
    );

    body.inert=true;
    body.setAttribute('aria-hidden','true');

    // Keep the original panel and every existing
    // event listener, control and highlight action.

    body.append(panel);

    host.append(grip,body);

    viewport.append(host);

    ppiHighlightDrawer={
      viewport,
      host,
      grip,
      body,
      panel,
      arrow,
      open:false,
      serial:null,
      hadDraft:false
    };

    grip.addEventListener('click',()=>{

      ppiHighlightDrawerSetOpen(
        !ppiHighlightDrawer.open
      );

    });

    return ppiHighlightDrawer;
  }

  function ppiHighlightDrawerSetOpen(open){

    const d=ppiHighlightDrawer;

    if(!d)return;

    d.open=Boolean(open);

    d.host.classList.remove('ppi-drawer-hint');

    d.viewport.dataset.ppiHd=
      d.host.hidden
        ? 'off'
        : d.open?'open':'closed';

    d.host.dataset.open=String(d.open);

    d.body.inert=!d.open;

    d.body.setAttribute(
      'aria-hidden',String(!d.open)
    );

    d.grip.setAttribute(
      'aria-expanded',String(d.open)
    );

    d.grip.title=d.open
      ? 'Highlights ausblenden'
      : 'Highlights einblenden';

    d.grip.setAttribute(
      'aria-label',d.grip.title
    );

    d.arrow.textContent=d.open?'›':'‹';

    if(!d.open &&
       d.body.contains(document.activeElement) &&
       !d.host.hidden){

      d.grip.focus({preventScroll:true});
    }

    // The existing ResizeObserver updates WebGL
    // and all marker projections automatically.

    sphere?.refreshMarkers?.();
  }

  function ppiHighlightDrawerReset(){

    const d=ppiHighlightDrawer;

    if(!d)return;

    d.host.hidden=true;
    d.serial=null;
    d.hadDraft=false;

    ppiHighlightDrawerSetOpen(false);
  }

  function ppiHighlightDrawerSync(draft){

    const d=ppiHighlightDrawerCreate();

    if(!d)return;

    const available=Boolean(
      ppiHighlightVisible &&
      !previewDialog.hidden &&
      !sphereRoot.hidden &&
      sphere?.isReady?.()
    );

    if(!available){

      d.host.hidden=true;

      ppiHighlightDrawerSetOpen(false);

      return;
    }

    d.host.hidden=false;

    if(d.serial!==ppiPreviewLoadSerial){

      d.serial=ppiPreviewLoadSerial;

      d.hadDraft=false;

      ppiHighlightDrawerSetOpen(false);

      // Two short drawer movements, once per
      // opened panorama. No extra timers needed.

      if(!window.matchMedia(
        '(prefers-reduced-motion: reduce)'
      ).matches){

        d.host.classList.add('ppi-drawer-hint');
      }

    }else{

      d.viewport.dataset.ppiHd=
        d.open?'open':'closed';
    }

    d.panel.hidden=false;
    d.panel.style.display='block';

    // Keep the drawer state unchanged when placing
    // a highlight and replay the existing hint.

    /* PPI HIGHLIGHT DRAWER REPLAY HINT V1 */

    if(draft && !d.hadDraft && !d.open){

      if(!window.matchMedia(
        '(prefers-reduced-motion: reduce)'
      ).matches){

        d.host.classList.remove('ppi-drawer-hint');

        // Restart the existing drawer hint animation.
        void d.host.offsetWidth;

        d.host.classList.add('ppi-drawer-hint');
      }
    }

    /* END PPI HIGHLIGHT DRAWER REPLAY HINT V1 */

    d.hadDraft=Boolean(draft);
  }

  /* END PPI HIGHLIGHT DRAWER V1 */

  function ppiHighlightRender(){
    const items=ppiHighlightItems();
    const ready=ppiHighlightReady();
    const draft=ppiHighlightDraft;
    const actions=byId('ppi-preview-highlight-actions');
    const panel=byId('ppi-preview-highlight-panel');
    const edit=byId('ppi-preview-highlight-edit');
    const add=byId('ppi-preview-highlight-add');
    const list=byId('ppi-preview-highlight-list');

    actions.hidden=!ppiHighlightVisible;
    actions.style.display=ppiHighlightVisible?'grid':'none';

    byId('ppi-preview-place').disabled=
      !ready || (active?.images?.length||0)<2;

    add.disabled=!ready || items.length>=ppiHighlightLimit;

    add.textContent=ppiHighlightPicking
      ? '★ Position im Bild anklicken …'
      : '★ Highlight im Bild setzen';

    edit.hidden=!draft;

    byId('ppi-preview-highlight-cancel').disabled=
      ppiPreviewSaveBusy;

    const showPanel=ppiHighlightVisible && Boolean(
      items.length || draft ||
      byId('ppi-preview-highlight-status').textContent
    );

    panel.hidden=!showPanel;
    panel.style.display=showPanel?'block':'none';

    byId('ppi-preview-highlight-heading').textContent=
      'Highlights dieses Panoramas ('+items.length+')';

    list.replaceChildren();

    items.forEach((view,index)=>{
      const row=document.createElement('div');

      Object.assign(row.style,{
        display:'flex',
        alignItems:'center',
        flexWrap:'wrap',
        gap:'6px',
        padding:'6px 0',
        borderBottom:'1px solid var(--color-border)'
      });

      const label=document.createElement('span');

      label.textContent='★ '+ppiHighlightName(view,index)+
        ' · '+Number(view.fov).toFixed(0)+'°';

      label.style.minWidth='0';
      label.style.overflowWrap='anywhere';

      label.style.flex='1';

      function button(title,icon,callback){
        const b=document.createElement('button');
        b.type='button';
        b.title=title;
        b.setAttribute('aria-label',title);
        /* PPI PREVIEW DELETE ICON V1.1 */
        if(title==='Highlight löschen'){
          b.innerHTML="<svg viewBox=\"0 0 24 24\" width=\"16\" height=\"16\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.8\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\"><path d=\"M3 6h18 M9 6V3h6v3 M5 6l1 15h12l1-15 M10 10v7 M14 10v7\"></path></svg>";
        }else{
          b.textContent=icon;
        }
        b.disabled=!ready ||
          (title==='Highlight umbenennen' && Boolean(draft));
        b.addEventListener('click',callback);
        return b;
      }

      row.append(
        label,

        button('Highlight anzeigen','◎',()=>{
          clearPlacement();
          sphere?.setSavedStartView(view);
          ppiHighlightRender();
        }),

        button('Highlight bearbeiten','✎',()=>{
          ppiHighlightBegin(index);
        }),

        button('Highlight umbenennen','Aa',()=>{

          if(!ppiHighlightReady() ||
             ppiHighlightDraft ||
             ppiHighlightItems()[index]!==view){
            return;
          }

          // Only one name editor at a time.
          list.querySelector(
            '[data-ppi-highlight-rename]'
          )?.remove();

          const editor=document.createElement('div');

          editor.dataset.ppiHighlightRename='1';

          Object.assign(editor.style,{
            flex:'1 0 100%',
            display:'flex',
            gap:'6px',
            alignItems:'center',
            flexWrap:'wrap'
          });

          const input=document.createElement('input');

          input.type='text';
          input.maxLength=160;

          input.value=typeof view.name==='string'
            ? view.name
            : '';

          input.placeholder='Highlight '+(index+1);

          input.setAttribute(
            'aria-label',
            'Individueller Highlight-Name (max. 80 Zeichen)'
          );

          input.style.flex='1';
          input.style.minWidth='120px';

          const save=button('Namen speichern','✓',()=>{

            if(!ppiHighlightReady() ||
               ppiHighlightDraft ||
               !list.contains(editor) ||
               ppiHighlightItems()[index]!==view){
              return;
            }

            const next=ppiHighlightRenameItems(
              ppiHighlightItems(),
              index,
              input.value
            );

            if(!next){

              input.setCustomValidity(
                'Bitte maximal 80 Zeichen ohne Steuerzeichen eingeben.'
              );

              input.reportValidity();

              return;
            }

            editor.remove();

            void ppiHighlightPersist(next);
          });

          const cancel=button(
            'Umbenennen abbrechen','×',()=>{
              editor.remove();
            }
          );

          input.addEventListener('input',()=>{
            input.setCustomValidity('');
          });

          input.addEventListener('keydown',event=>{

            if(event.isComposing)return;

            if(event.key==='Enter' ||
               event.key==='Escape'){

              event.preventDefault();
              event.stopPropagation();

              if(event.key==='Enter'){
                save.click();
              }else{
                cancel.click();
              }
            }
          });

          editor.append(input,save,cancel);
          row.append(editor);

          input.focus();
          input.select();
        }),

        button('Highlight löschen','×',()=>{
          if(!confirm('Dieses Highlight löschen?'))return;

          const next=ppiHighlightItems().filter(
            (_,i)=>i!==index
          );

          void ppiHighlightPersist(next);
        })
      );

      list.append(row);
    });

    sphere?.setEditorHighlights(
      items
        .map((view,index)=>({
          view,
          label:'Highlight '+(index+1),
          index
        }))
        ,
      Boolean(draft && !ppiHighlightPicking)
    );
    ppiHighlightDrawerSync(draft);
  }

  function ppiHighlightReset(){
    ppiHighlightDraft=null;
    ppiHighlightPicking=false;
    ppiHighlightStatus('');
    sphere?.setEditorHighlights([]);
  }

  /* PPI HIGHLIGHT AUTOSAVE V1 */

  function ppiHighlightBegin(index=-1){
    if(!ppiHighlightReady())return;

    if(index<0 &&
       ppiHighlightItems().length>=ppiHighlightLimit)return;

    const existing=index>=0
      ? ppiHighlightItems()[index]
      : null;

    if(index>=0 && !existing)return;

    clearPlacement();

    ppiHighlightDraft={index};

    if(existing){
      sphere.setSavedStartView(existing);
    }

    ppiHighlightPicking=true;

    sphere.setPlacementMode(true);
    sphere.setPending(null);

    byId('ppi-preview-highlight-hint').textContent=
      'Gewünschten Zoom einstellen und anschließend die Position im Panorama anklicken. Das Highlight wird automatisch gespeichert.';

    byId('ppi-preview-status').textContent=
      'Highlight-Zoom und Position auswählen.';

    ppiHighlightRender();
  }

  function ppiHighlightSelect(point){
    if(!ppiHighlightPicking || !ppiHighlightDraft ||
       !ppiHighlightReady())return false;

    if(ppiTourAutoManual ||
       String(ppiTourAutoId)!==String(active.id)){
      ppiHighlightStatus(
        'Speicherung momentan nicht verfügbar.'
      );
      return true;
    }

    const view=sphere.getSavedStartView();

    if(!Number.isFinite(point?.yaw) ||
       !Number.isFinite(point?.pitch) ||
       !Number.isFinite(view.fov) ||
       view.fov<=0 || view.fov>=180){

      ppiHighlightStatus('Ungültige Highlight-Position.');
      return true;
    }

    const item={
      yaw:Math.atan2(
        Math.sin(point.yaw),
        Math.cos(point.yaw)
      ),
      pitch:Math.max(
        -1.54,
        Math.min(1.54,point.pitch)
      ),
      fov:view.fov
    };

    const next=[...ppiHighlightItems()];
    const index=ppiHighlightDraft.index;

    if(index>=0){
      if(index>=next.length)return true;
      // Keep metadata when editing position or zoom.
      next[index]={...next[index],...item};
    }else{
      if(next.length>=ppiHighlightLimit)return true;
      next.push({...item,cameraEnabled:true,visible:true});
    }

    ppiHighlightPicking=false;

    sphere.setPlacementMode(false);
    sphere.setPending(null);

    // Keep the selected zoom and center the highlight.
    sphere.setSavedStartView(item);

    // Persist immediately after the panorama click.
    void ppiHighlightPersist(next);

    return true;
  }

  /* END PPI HIGHLIGHT AUTOSAVE V1 */

  async function ppiHighlightPersist(next){
    const image=ppiPreviewCurrentImage();

    if(!image || !ppiHighlightReady())return;

    const id=Number(image.id);
    const tourId=String(active.id);
    const serial=ppiPreviewLoadSerial;
    const camera=sphere;

    const samePreview=()=>
      !previewDialog.hidden &&
      ppiPreviewLoadSerial===serial &&
      sphere===camera &&
      Number(previewImageId)===id &&
      String(active?.id)===tourId;

    if(ppiTourAutoManual ||
       String(ppiTourAutoId)!==tourId){

      ppiHighlightStatus('Speicherung momentan nicht verfügbar.');
      ppiHighlightRender();
      return;
    }

    ppiPreviewSaveBusy=true;
    ppiHighlightStatus('Speichere Highlights …');
    ppiPreviewStartViewSync();

    try{
      await ppiTourAutoWait();

      if(!active ||
         String(active.id)!==tourId ||
         ppiTourAutoManual ||
         String(ppiTourAutoId)!==tourId){
        throw new Error('Panorama oder Tour wurde gewechselt.');
      }

      const current=active.images.find(
        item=>Number(item.id)===id
      );

      if(!current){
        throw new Error('Panorama nicht mehr vorhanden.');
      }

      current.highlights=next;
      ppiRefreshGraphInformation();

      if(samePreview()){
        ppiHighlightDraft=null;
        ppiHighlightPicking=false;

        camera.setPlacementMode(false);
        camera.setPending(null);
      }

      const signature=
        ppiTourAutoSignature(ppiTourAutoValues());

      if(signature!==ppiTourAutoLast){
        await ppiTourAutoFlush();

        if(String(ppiTourAutoId)!==tourId ||
           ppiTourAutoFailed ||
           ppiTourAutoLast!==signature){

          throw new Error(
            'Server hat Speicherung nicht bestätigt.'
          );
        }
      }

      if(samePreview()){
        ppiHighlightStatus('Highlights gespeichert ✓');
      }

    }catch(error){

      if(samePreview()){
        ppiHighlightStatus(
          'Speicherung nicht bestätigt. Bitte Tour-Speicherung prüfen.'
        );
      }

      notify(
        'Highlights konnten nicht bestätigt werden: '+error.message,
        true
      );

    }finally{
      ppiPreviewSaveBusy=false;
      ppiPreviewStartViewSync();

      if(active &&
         String(active.id)===tourId &&
         !ppiTourAutoFailed){
        ppiTourAutoSchedule();
      }
    }
  }

  byId('ppi-preview-highlight-add').addEventListener(
    'click',()=>ppiHighlightBegin()
  );

  byId('ppi-preview-highlight-cancel').addEventListener(
    'click',()=>{
      clearPlacement();
      ppiHighlightRender();
    }
  );

  /* END PPI PANORAMA HIGHLIGHTS V1 */



  // Reuse the completed Files/Photos loading veil design in the tour editor.
  // The standalone tour sphere uses Image(), so download bytes are not observable:
  // show an indeterminate progress bar, never invented percentages.
  function showSphereLoader(id) {
    const veil = node('div', undefined, 'ppi-sphere-loading');
    veil.setAttribute('role', 'status');
    veil.setAttribute('aria-live', 'polite');
    const preview = node('div', undefined, 'ppi-sphere-loading-preview');
    preview.style.backgroundImage = `linear-gradient(rgba(0,0,0,.30),rgba(0,0,0,.42)),url("${previewUrl(id,960,540)}")`;
    const progressPreview = node('div', undefined, 'ppi-sphere-loading-progress-preview');
    progressPreview.style.backgroundImage = preview.style.backgroundImage;
    const content = node('div', undefined, 'ppi-sphere-loading-content');
    const spinner = node('div', undefined, 'ppi-sphere-loading-spinner');
    spinner.setAttribute('aria-hidden', 'true');
    const label = node('div', 'Panorama wird geladen …');
    const detail = node('div', '360°-Ansicht wird vorbereitet', 'ppi-sphere-loading-detail');
    const track = node('div', undefined, 'ppi-sphere-loading-track');
    track.append(node('div', undefined, 'ppi-sphere-loading-fill'));
    content.append(spinner, label, detail, track);
    veil.append(preview, progressPreview, content);
    sphereRoot.append(veil);
    return veil;
  }
  function finishSphereLoader(veil) {
    if (!veil?.isConnected) return;
    // Wait for the first WebGL frame before fading the overlay away.
    requestAnimationFrame(() => requestAnimationFrame(() => {
      if (!veil.isConnected) return;
      const preview = veil.querySelector('.ppi-sphere-loading-progress-preview');
      if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && preview) {
        preview.classList.add('ppi-sphere-loading-preview-complete');
        setTimeout(() => {
          if (veil.isConnected) veil.classList.add('ppi-sphere-loading-done');
        }, 560);
      } else veil.classList.add('ppi-sphere-loading-done');
      veil.addEventListener('transitionend', event => {
        if (event.target === veil && event.propertyName === 'opacity') veil.remove();
      });
      setTimeout(() => veil.remove(), 1250);
    }));
  }
  /* PPI HOTSPOT QUICK DELETE V1 */
  /* PPI INCREMENTAL GRAPH DELETE V4.14.4D1 */

  const ppiGraphDeleteHandlers=new WeakMap();

  /* PPI INCREMENTAL GRAPH ADD V4.14.4D2 */

  const ppiGraphAddHandlers=new WeakMap();

  const ppiGraphTryIncrementalAdd=link=>{

    const container=byId('ppi-tour-graph');

    if(!container ||
       !active ||
       byId('ppi-step-edit').hidden ||
       window.matchMedia('(max-width:700px)').matches){
      return false;
    }

    const board=container.querySelector(
      '.ppi-tour-board'
    );

    if(!board ||
       board.parentNode!==container){
      return false;
    }

    const handler=ppiGraphAddHandlers.get(board);

    if(!handler)return false;

    try{

      return handler(link)===true;

    }catch(error){

      console.warn(
        '[Photo Sphere] Incremental add fallback',
        error
      );

      return false;
    }
  };

  /* END PPI INCREMENTAL GRAPH ADD V4.14.4D2 */

  const ppiGraphTryIncrementalDelete=link=>{

    const container=byId('ppi-tour-graph');

    if(!container ||
       !active ||
       byId('ppi-step-edit').hidden ||
       window.matchMedia('(max-width:700px)').matches){
      return false;
    }

    const board=container.querySelector(
      '.ppi-tour-board'
    );

    if(!board ||
       board.parentNode!==container){
      return false;
    }

    const handler=ppiGraphDeleteHandlers.get(board);

    if(!handler)return false;

    try{

      return handler(link)===true;

    }catch(error){

      console.warn(
        '[Photo Sphere] Incremental delete fallback',
        error
      );

      return false;
    }
  };

  /* END PPI INCREMENTAL GRAPH DELETE V4.14.4D1 */

  function ppiRemoveTourConnection(link, fromPreview=false) {
    if (!active || !active.links.includes(link)) return false;

    // Preserve the graph's existing confirmation.
    // The preview X is a direct editing action.
    if (!fromPreview &&
        !confirm('Diese Verbindung wirklich entfernen?')) return false;

    if (fromPreview &&
        Number(link.from) !== Number(previewImageId)) return false;

    active.links = active.links.filter(item => item !== link);

    const graphUpdated=ppiGraphTryIncrementalDelete(link);
    const snapshotUpdated=
      ppiGraphTaskCommitIncremental(graphUpdated);
    render(!graphUpdated || !snapshotUpdated);

    if (fromPreview) {
      sphere?.refreshMarkers();
      updateAvailableTargets();

      byId('ppi-preview-status').textContent =
        'Verbindung entfernt.';
    }

    notify('Verbindung entfernt.');
    ppiTourAutoSchedule();

    return true;
  }

  function clearPlacement() {
    ppiHighlightReset();

    placeMode = false; pendingPoint = null;
    byId('ppi-preview-placement').hidden = true;
    byId('ppi-preview-place').textContent = '+ Wechselpunkt im Bild setzen';
    sphere?.setPending(null);
    sphere?.setPlacementMode(false);
    ppiHighlightRender();
  }
  function closePreview() {
    const ppiGraphWasViewerOpen=!previewDialog.hidden;
    ppiRefreshGraphInformation();
    ppiPreviewHelpClose();
    ppiHighlightDrawerReset();
    ++ppiPreviewLoadSerial;
    ppiPreviewStartViewSync(false);
    ppiPreviewStartViewMessage('');
    hideTargetHoverPreview();
    clearPlacement(); sphere?.destroy(); sphere = null;
    previewDialog.hidden = true; previewDialog.style.display = 'none';
    byId('ppi-preview-image').removeAttribute('src'); previewImageId = null;
    sphereRoot.hidden = true; sphereRoot.style.display = 'none';

    if(ppiGraphWasViewerOpen){

      ppiGraphViewerClosed(true);

      ppiGraphPauseSync();

      ppiGraphResizeSchedule();
    }
  }
  async function openSphereImage(id) {
    ppiHighlightDrawerReset();
    const loadSerial = ++ppiPreviewLoadSerial;
    ppiPreviewStartViewMessage('');
    clearPlacement();
    sphere?.destroy(); sphere = null;
    previewImageId = id;
    previewDialog.querySelector('.ppi-preview-window')?.scrollTo({top:0});
    const img = active?.images?.find(x => Number(x.id) === id);
    if (!img) return;
    byId('ppi-preview-title').textContent = img.name;
    const status = byId('ppi-preview-status');
    status.textContent = '360°-Panorama wird geladen …';
    ppiPreviewStartViewSync(true);
    byId('ppi-preview-image').style.display = 'none';
    sphereRoot.hidden = false; sphereRoot.style.display = 'block';
    sphereRoot.style.setProperty('--ppi-svg-pin-color',/^#[0-9a-fA-F]{6}$/.test(active?.display?.svgPinColor||'')?active.display.svgPinColor:'#1687bc');
    sphereRoot.dataset.hotspotStyle=active?.display?.hotspotStyle==='chat-pin'?'map-pin':(['classic','blue','map-pin','label-pin','outline-pin','gps-pin','you-pin'].includes(active?.display?.hotspotStyle)?active.display.hotspotStyle:'classic');
    /* PPI EDITOR SPATIAL SCALE V13 */

    sphereRoot.ppiHighlightZones=active?.display?.highlightZones;
    sphereRoot.dataset.highlightSize=
      active?.display?.highlightSize||'medium';

    const editorHotspotSize=active?.display?.hotspotSize;

    const editorHotspotScales={
      xsmall:.72,
      small:.8,
      medium:1,
      large:1.2,
      xlarge:1.28
    };

    sphereRoot.dataset.hotspotSize=
      Object.prototype.hasOwnProperty.call(
        editorHotspotScales,editorHotspotSize
      )
        ? editorHotspotSize
        : 'medium';

    sphereRoot.style.setProperty(
      '--ppi-editor-hotspot-scale',
      String(
        editorHotspotScales[
          sphereRoot.dataset.hotspotSize
        ]
      )
    );

    /* END PPI EDITOR SPATIAL SCALE V13 */

    const url = `${imageApi}?fileId=${encodeURIComponent(id)}`;
    // Preserve the loading overlay while WebGL is reconstructed. Allow it
    // to paint before potentially expensive image / texture work begins.
    sphereRoot.querySelectorAll('.ppi-sphere-loading').forEach(el=>el.remove());
    const loadingVeil = showSphereLoader(id);
    await new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(resolve)));
    if(loadSerial!==ppiPreviewLoadSerial||previewImageId!==id||previewDialog.hidden){loadingVeil.remove();return;}
    try {
      const zoomOptions = await fetchTourZoomSettings();
      if (loadSerial !== ppiPreviewLoadSerial || previewImageId !== id || previewDialog.hidden) {loadingVeil.remove();return;}
      sphereRoot._ppiEditorDeleteConnection = link => {
        if (previewDialog.hidden || previewImageId !== id) return false;
        return ppiRemoveTourConnection(link, true);
      };
      sphere = makeTourSphere(sphereRoot, url, () => active.links.filter(l=>Number(l.from)===id),
        targetId => openSphereImage(targetId), point => {
          if (ppiHighlightSelect(point)) return;

          if (!placeMode) return;
          pendingPoint = point;
          sphere?.setPending(point);
          byId('ppi-preview-coordinates').textContent = `Horizontal ${Math.round(point.yaw*180/Math.PI)}° · Vertikal ${Math.round(point.pitch*180/Math.PI)}°`;
          byId('ppi-preview-placement').hidden = false;
        }, message => {
          if (loadSerial !== ppiPreviewLoadSerial ||
              previewImageId !== id || previewDialog.hidden) return;

          status.textContent =
            message.startsWith('360°-Panorama geladen.')
              ? '' : message;

          if (message.startsWith('360°-Panorama geladen.')) {
            finishSphereLoader(loadingVeil);
            ppiPreviewStartViewSync();

            ppiPreviewStartViewMessage(
              img.startView
                ? 'Individuelle Startansicht aktiv'
                : 'Standardansicht'
            );
          } else if (/fehler|nicht erreichbar|nicht geladen|konnte/i.test(message)) {
            loadingVeil?.remove();
            ppiPreviewStartViewSync();
          }
        }, targetId => previewUrl(targetId, 280, 165),
        targetId => active.images.find(item => Number(item.id) === Number(targetId))?.name || 'Panorama', true, zoomOptions);
      if (img.startView) {
        sphere.setSavedStartView(img.startView);
      } else {
        sphere.setStartView(ppiPreviewDefaultView(id));
      }

      // makeTourSphere keeps the loader attached; do not restart its animation.
    } catch (error) { status.textContent = '3D-Betrachter: ' + error.message; loadingVeil.remove(); }
    updateAvailableTargets();
  }
  // Test-only hover preview for the list of available panorama destinations.
  // Reuses Nextcloud's authenticated /core/preview endpoint, never the source JPEG.
  const targetHoverPreview = document.createElement('div');
  targetHoverPreview.className = 'ppi-target-hover-preview';
  targetHoverPreview.hidden = true;
  targetHoverPreview.setAttribute('aria-hidden', 'true');
  const targetHoverImage = document.createElement('img');
  targetHoverImage.alt = '';
  targetHoverImage.decoding = 'async';
  targetHoverPreview.append(targetHoverImage);
  document.body.append(targetHoverPreview);
  let hoverTargetCard = null;
  const hideTargetHoverPreview = () => {
    hoverTargetCard = null;
    targetHoverPreview.hidden = true;
    targetHoverImage.removeAttribute('src');
  };
  function positionTargetHoverPreview(card) {
    if (!card || targetHoverPreview.hidden || previewDialog.hidden) return;
    const rect = card.getBoundingClientRect();
    const margin = 12;
    const width = Math.min(320, window.innerWidth - 2 * margin);
    const height = width * 9 / 16;
    const left = Math.max(margin, Math.min(window.innerWidth - width - margin,
      rect.left + rect.width / 2 - width / 2));
    const above = rect.top - height - margin;
    const top = above >= margin ? above :
      Math.max(margin, Math.min(window.innerHeight - height - margin, rect.bottom + margin));
    targetHoverPreview.style.width = width + 'px';
    targetHoverPreview.style.left = left + 'px';
    targetHoverPreview.style.top = top + 'px';
  }
  function showTargetHoverPreview(card) {
    if (hoverTargetCard === card) return;
    const id = Number(card.dataset.imageId);
    if (!Number.isSafeInteger(id) || id <= 0 || previewDialog.hidden) return;
    hoverTargetCard = card;
    targetHoverImage.src = previewUrl(id, 640, 360);
    targetHoverPreview.hidden = false;
    positionTargetHoverPreview(card);
  }
  const targetGallery = byId('ppi-preview-target-gallery');
  targetGallery.addEventListener('pointerover', event => {
    if (event.pointerType !== 'mouse' && event.pointerType !== 'pen') return;
    const card = event.target.closest('.ppi-target-card');
    if (card && targetGallery.contains(card)) showTargetHoverPreview(card);
  });
  targetGallery.addEventListener('pointerout', event => {
    if (!hoverTargetCard || hoverTargetCard.contains(event.relatedTarget)) return;
    hideTargetHoverPreview();
  });
  targetGallery.addEventListener('scroll', hideTargetHoverPreview, {passive:true});
  previewDialog.querySelector('.ppi-preview-window')?.addEventListener('scroll', hideTargetHoverPreview, {passive:true});
  window.addEventListener('resize', hideTargetHoverPreview, {passive:true});
  // Show only destinations that are not already connected FROM the panorama being edited.
  // All links in active.links include unsaved draft changes, so the gallery updates instantly.
  function updateAvailableTargets() {
    const target = byId('ppi-preview-link-target');
    const gallery = byId('ppi-preview-target-gallery');
    if (!target || !gallery || !active || !previewImageId) return;
    const from = Number(previewImageId);
    const previousSelection = target.value;
    const connected = new Set(active.links
      .filter(link => Number(link.from) === from)
      .map(link => Number(link.to)));
    const available = active.images.filter(item =>
      Number(item.id) !== from && !connected.has(Number(item.id)));
    target.replaceChildren();
    hideTargetHoverPreview();
    gallery.replaceChildren();
    for (const item of available) {
      const opt = node('option', item.name); opt.value = String(item.id); target.append(opt);
      const card = node('button', undefined, 'ppi-target-card');
      card.type = 'button'; card.dataset.imageId = String(item.id);
      card.title = 'Als Ziel auswählen: ' + item.name;
      const thumb = imageThumb(item.id, 260, 145);
      thumb.loading = 'eager'; thumb.alt = 'Vorschau: ' + item.name;
      card.append(thumb, node('span', item.name));
      card.addEventListener('click', () => {
        target.value = String(item.id);
        updateTargetSelection();
        if (pendingPoint && placeMode) {
          byId('ppi-preview-link-add').click();
        } else if (!placeMode) {
          byId('ppi-preview-status').textContent = 'Zum Verknüpfen zuerst „Wechselpunkt im Bild setzen“ wählen.';
        }
      });
      gallery.append(card);
    }
    if (!available.length) {
      gallery.append(node('p', 'Alle anderen Panoramen sind bereits verbunden. Zum erneuten Verknüpfen zuerst eine Verbindung entfernen.', 'ppi-preview-no-targets'));
    }
    // Keep the selected destination whenever it is still available.
    if (available.some(item => String(item.id) === previousSelection)) target.value = previousSelection;
    const addButton = byId('ppi-preview-link-add');
    if (addButton) addButton.disabled = available.length === 0;
    updateTargetSelection();
  }
  function updateTargetSelection() {
    const targetId = byId('ppi-preview-link-target').value;
    byId('ppi-preview-target-gallery').querySelectorAll('.ppi-target-card').forEach(card => {
      card.setAttribute('aria-pressed', String(card.dataset.imageId === targetId));
    });
  }
  byId('ppi-preview-link-target').addEventListener('change', updateTargetSelection);
  function previewImage(image) {
    const id = Number(image.id);
    if (!Number.isInteger(id) || id <= 0) return;
    previewImageId = id;
    byId('ppi-preview-title').textContent = image.name;
    const included = Boolean(active?.images?.some(item => Number(item.id) === id));
    const controls = byId('ppi-preview-link-controls');
    controls.hidden = !included || active.images.length < 2;
    previewDialog.hidden = false; previewDialog.style.display = 'flex';
    previewDialog.querySelector('.ppi-preview-scroll')?.scrollTo({top:0});
    byId('ppi-preview-image').style.display = included ? 'none' : 'block';
    sphereRoot.hidden = !included; sphereRoot.style.display = included ? 'block' : 'none';
    if (included) {
      openSphereImage(id);
    } else {
      ++ppiPreviewLoadSerial;
      sphere?.destroy();
      sphere = null;
      ppiPreviewStartViewSync(false);
      ppiPreviewStartViewMessage('');
      byId('ppi-preview-status').textContent = 'Panorama-Vorschau';
      const photo = byId('ppi-preview-image');
      photo.onerror = () => {byId('ppi-preview-status').textContent = 'Vorschau konnte nicht geladen werden.';};
      photo.src = previewUrl(id, 1280, 720);
    }
    byId('ppi-preview-close').focus({preventScroll: true});
  }

  /* PPI PANORAMA EDITOR HELP V1 */

  const ppiPreviewHelp=byId('ppi-preview-help-dialog');

  const ppiPreviewHelpButton=
    byId('ppi-preview-help-button');

  function ppiPreviewHelpClose(){
    if(ppiPreviewHelp?.open){
      ppiPreviewHelp.close();
    }
  }

  ppiPreviewHelpButton.addEventListener('click',()=>{

    if(previewDialog.hidden || ppiPreviewHelp.open)return;

    ppiPreviewHelp.showModal();

    ppiPreviewHelp.querySelector(
      '.ppi-editor-help-scroll'
    ).scrollTop=0;

    byId('ppi-preview-help-close').focus({
      preventScroll:true
    });
  });

  byId('ppi-preview-help-close').addEventListener(
    'click',ppiPreviewHelpClose
  );

  byId('ppi-preview-help-done').addEventListener(
    'click',ppiPreviewHelpClose
  );

  ppiPreviewHelp.addEventListener('close',()=>{

    if(!previewDialog.hidden){

      ppiPreviewHelpButton.focus({
        preventScroll:true
      });
    }
  });

  window.addEventListener('keydown',event=>{

    if(event.key!=='Escape' || !ppiPreviewHelp.open)return;

    event.preventDefault();
    event.stopImmediatePropagation();

    ppiPreviewHelpClose();

  },true);

  /* END PPI PANORAMA EDITOR HELP V1 */

  byId('ppi-preview-close').addEventListener('click', closePreview);
  previewDialog.addEventListener('click', event => {if(event.target===previewDialog)closePreview();});
  // Panorama wheel zoom is handled by the sphere canvas.

  window.addEventListener('keydown', event => {
    if (event.key==='Escape' && !previewDialog.hidden) {closePreview();event.stopImmediatePropagation();}
  }, true);
  byId('ppi-preview-place').addEventListener('click',()=>{

    ppiHighlightReset();
    ppiHighlightRender();
    if (!sphere) return;
    placeMode = true; pendingPoint = null;
    sphere.setPlacementMode(true);
    sphere.setPending(null);
    byId('ppi-preview-placement').hidden = false;
    byId('ppi-preview-coordinates').textContent = 'Position anklicken und anschließend das Ziel-Vorschaubild auswählen.';
    byId('ppi-preview-status').textContent = 'Jetzt auf die gewünschte Stelle im Panorama klicken oder tippen.';
    byId('ppi-preview-place').textContent = 'Position im Bild anklicken …';
  });
  byId('ppi-preview-place-cancel').addEventListener('click', clearPlacement);
  byId('ppi-preview-link-add').addEventListener('click', () => {
    const from=previewImageId, to=Number(byId('ppi-preview-link-target').value);
    if(!active || !from || !to || from===to || !pendingPoint) return;
    if (active.links.some(l=>Number(l.from)===from && Number(l.to)===to)) {
      byId('ppi-preview-status').textContent='Zu diesem Ziel gibt es bereits eine Verbindung. Bitte zuerst entfernen.';
      return;
    }
    const newLink={from,to,yaw:pendingPoint.yaw,pitch:pendingPoint.pitch};
    active.links.push(newLink);
    clearPlacement();
    sphere?.refreshMarkers();
    const graphUpdated=ppiGraphTryIncrementalAdd(newLink);
    const snapshotUpdated=
      ppiGraphTaskCommitIncremental(graphUpdated);
    render(!graphUpdated || !snapshotUpdated);
    notify('Wechselpunkt gesetzt. Bitte „Änderungen speichern“ drücken.');
    byId('ppi-preview-status').textContent='Wechselpunkt gespeichert (Entwurf).';
  });
  function updateSelection() {
    const count=selectedFiles.size;
    byId('ppi-picker-selection-count').textContent=`${count} ausgewählt`;
    byId('ppi-picker-add-selected').disabled = count === 0;
    byId('ppi-picker-add-selected').textContent = count ? `${count} Panorama${count===1?'':'en'} hinzufügen` : 'Panoramen hinzufügen';
  }
  function addSelected() {
    if (!active) return;
    let added=0;
    for (const item of selectedFiles.values()) {
      if (active.images.some(x=>Number(x.id)===Number(item.id))) continue;
      if (active.images.length >= 50) {notify('Maximal 50 Bilder pro Tour. Weitere Bilder wurden nicht hinzugefügt.',true);break;}
      active.images.push({id:Number(item.id),name:item.name,path:item.path});added++;
    }
    selectedFiles.clear();updateSelection();++browseSerial;
    show('editor');render();
    notify(`${added} Panorama${added===1?'':'en'} hinzugefügt. Zum Übernehmen bitte „Änderungen speichern“ drücken.`);
  }
  byId('ppi-picker-add-selected').addEventListener('click',addSelected);

  const clone = obj => JSON.parse(JSON.stringify(obj));
  /* PPI TOUR SAFE AUTOSAVE 2026-11-24 */
  // Only graph & non-text display controls: name, intro and sharing remain manual.
  let ppiTourAutoId = null;
  let ppiTourAutoLast = '';
  let ppiTourAutoTimer = null;
  let ppiTourAutoBusy = false;
  let ppiTourAutoManual = false;
  let ppiTourAutoFailed = false;
  const ppiTourAutoStatus = [];
  for (const id of ['ppi-tour-save']) {
    const button=byId(id);
    if (!button) continue;
    const status=document.createElement('span');
    status.className='ppi-tour-autosave-status';
    status.style.cssText='margin-inline:10px;font-size:12px;white-space:normal;';
    status.setAttribute('role','status');
    button.insertAdjacentElement('afterend',status);
    ppiTourAutoStatus.push(status);
  }
  function ppiTourAutoMessage(text,failed=false) {
    // Reattach the existing indicator if an editor render relocated its header.
    if (typeof ppiSyncTourAutoStatusToVisibleTab === 'function') ppiSyncTourAutoStatusToVisibleTab();
    for (const status of ppiTourAutoStatus) {
      status.textContent=text;
      status.style.color=failed?'#b3261e':'';
    }
  }
  function ppiTourAutoDisplay() {
    // Hidden design tab: preserve stored design. Text is NEVER read from the form.
    const d=currentDesign();
    if (byId('ppi-step-design').hidden) return d;
    return {...d,
      ...ppiReadTransitionSettings(),
      startImageId:Number(byId('ppi-design-start').value)||0,
      startYaw:Number(d.startYaw)||0,
      highlightZones:zoneValues(),highlightSize:sizeSteps[Number(byId('ppi-design-highlight-size').value)]||'medium',hotspotSize:sizeSteps[Number(byId('ppi-design-size').value)]||'medium',
      hotspotStyle:byId('ppi-design-style').value,
      svgPinColor:byId('ppi-design-pin-color').value,
      showTitle:byId('ppi-design-title').checked,
      showNavigation:byId('ppi-design-nav').checked,
      highlightStyle:ppiNormalizeHighlightStyle(byId('ppi-design-highlight-style').value),
      showLandingPreview:byId('ppi-design-landing-preview').checked,
      showLandingPinNames:byId('ppi-design-landing-names').checked,
      showHighlights:byId('ppi-design-highlights').checked,
      showLandingHighlights:byId('ppi-design-landing-highlights-hidden').checked,
      showFullscreen:true,
      watermarkEnabled:byId('ppi-design-watermark-enabled').checked,
      watermarkId:byId('ppi-design-watermark-id').value,
      introText: d.introText || ''};
  }
  function ppiTourAutoValues() {
    if (!active) return null;
    return {name:active.name,images:clone(active.images),links:clone(active.links),display:ppiTourAutoDisplay()};
  }
  const ppiTourAutoSignature=data=>JSON.stringify(data);
  function ppiTourAutoReset() {
    if (ppiTourAutoTimer !== null) clearTimeout(ppiTourAutoTimer);
    ppiTourAutoTimer=null;
    ppiTourAutoId=active?String(active.id):null;
    ppiTourAutoLast=active?ppiTourAutoSignature(ppiTourAutoValues()):'';
    ppiTourAutoFailed=false;
    ppiTourAutoMessage(active ? 'Gespeichert ✓' : '');
  }
  function ppiTourAutoSchedule() {
    if(active && ppiTourConflictedSessions.has(active)){

      ppiTourAutoMessage(ppiTourConflictMessage,true);

      return;
    }

    if (!active || !ppiTourAutoId || String(active.id)!==ppiTourAutoId || ppiTourAutoManual) return;
    if (ppiTourAutoSignature(ppiTourAutoValues())===ppiTourAutoLast) return;
    if (ppiTourAutoTimer!==null) clearTimeout(ppiTourAutoTimer);
    ppiTourAutoTimer=setTimeout(()=>{ppiTourAutoTimer=null;void ppiTourAutoFlush();},500);
    ppiTourAutoMessage('Speichere …');
  }
  async function ppiTourAutoFlush() {
    if(active && ppiTourConflictedSessions.has(active)){

      ppiTourAutoMessage(ppiTourConflictMessage,true);

      return;
    }

    if (ppiTourAutoBusy || ppiTourAutoManual || !active || String(active.id)!==ppiTourAutoId) return;
    const values=ppiTourAutoValues();
    const signature=ppiTourAutoSignature(values);
    if (signature===ppiTourAutoLast) return;
    const id=ppiTourAutoId;

    const session=active;

    const sessionCurrent=()=>
      Boolean(
        active &&
        active===session &&
        String(active.id)===id &&
        ppiTourAutoId===id
      );
    ppiTourAutoBusy=true;
    try {
      ppiTourAutoMessage('Speichere …');
      const result=await request(`${api}/${encodeURIComponent(id)}`,'POST',{
        name:values.name,images:JSON.stringify(values.images),
        links:JSON.stringify(values.links),display:JSON.stringify(values.display)
      });
      if(!sessionCurrent())return;

      if (!result?.tour ||
          String(result.tour.id) !== id) {
        throw new Error(
          'Server hat die gespeicherte Tour nicht bestätigt.'
        );
      }

      ppiConfirmTransitionSettings(result,values.display);

      // PPI PANORAMA HIGHLIGHT DESIGN V1
      for(const sent of values.images){

        if(!Object.prototype.hasOwnProperty.call(
          sent,'highlightStyle'
        ))continue;

        const saved=result.tour.images?.find(
          image=>Number(image.id)===Number(sent.id)
        );

        if(!saved ||
           (saved.highlightStyle??null)!==
           (sent.highlightStyle??null)){

          throw new Error(
            'Server hat Panorama-Highlight-Design nicht bestätigt.'
          );
        }
      }

      // PPI HIGHLIGHT CAMERA ENABLED V1
      // Verify highlight metadata as well as coordinates.
      for(const sent of values.images){

        if(!Object.prototype.hasOwnProperty.call(
          sent,'highlights'
        ))continue;

        const saved=result.tour.images?.find(
          item=>Number(item.id)===Number(sent.id)
        );

        const before=sent.highlights;
        const after=saved?.highlights;

        if(!saved ||
           !Array.isArray(before) ||
           !Array.isArray(after) ||
           before.length!==after.length){

          throw new Error(
            'Server hat die Highlight-Liste nicht bestätigt.'
          );
        }

        for(let i=0;i<before.length;i++){

          const a=before[i];
          const b=after[i];

          if(!b ||
             !ppiStartViewsEqual(a,b) ||
             (a.name||'')!==(b.name||'') ||
             (a.description||'')!==(b.description||'') ||
             (a.visible!==false)!==
               (b.visible!==false) ||
             (a.cameraEnabled!==false)!==
               (b.cameraEnabled!==false) ||
             (a.highlightStyle??null)!==
               (b.highlightStyle??null)){

            throw new Error(
              'Server hat die Highlight-Daten nicht bestätigt.'
            );
          }
        }
      }

      for (const sent of values.images) {
        if (!Object.prototype.hasOwnProperty.call(sent,'startView')) {
          continue;
        }

        const saved = result.tour.images?.find(
          item => Number(item.id) === Number(sent.id)
        );

        if (!saved ||
            !ppiStartViewsEqual(sent.startView, saved.startView)) {
          throw new Error(
            'Server hat Startansicht nicht bestätigt.'
          );
        }
      }
      if(sessionCurrent()) {
        ppiTourAutoLast=signature;
        ppiTourAutoFailed=false;
        // Do not replace active: user might have clicked again during request.
        if (ppiTourAutoSignature(ppiTourAutoValues()) === signature) {
          active.display={...active.display,...values.display};
        }
        ppiTourAutoMessage('Gespeichert ✓');
      }
    } catch(error) {

      if(!sessionCurrent())return;

      ppiTourAutoFailed=true;
      if(sessionCurrent())
        ppiTourAutoMessage(
          'Nicht gespeichert: '+error.message,
          true
        );
    } finally {
      ppiTourAutoBusy=false;
      if (!ppiTourAutoFailed && active && ppiTourAutoId===String(active.id) &&
          ppiTourAutoSignature(ppiTourAutoValues())!==ppiTourAutoLast) ppiTourAutoSchedule();
    }
  }
  async function ppiTourAutoWait() {
    if (ppiTourAutoTimer!==null) {clearTimeout(ppiTourAutoTimer);ppiTourAutoTimer=null;}
    while(ppiTourAutoBusy) await new Promise(resolve=>setTimeout(resolve,40));
  }
  // Discrete design controls & ranges; no textarea/password/token inputs.
  root.addEventListener('change',event=>{
    if (event.target?.closest('#ppi-step-design') && event.target.id!=='ppi-design-intro') ppiTourAutoSchedule();
  });
  root.addEventListener('input',event=>{
    if (['ppi-design-size','ppi-design-highlight-size','ppi-design-pin-color'].includes(event.target?.id)) ppiTourAutoSchedule();
  });
  // Preset color buttons change the value programmatically; they need a trigger.
  /* PPI SVG COLOR AUTOSAVE ORDER V3 2026-11-24 */
  // Palette autosave is deliberately triggered AFTER the chosen color has been assigned.

  function node(tag, label, className) {
    const el = document.createElement(tag);
    if (label !== undefined) el.textContent = label;
    if (className) el.className = className;
    return el;
  }
  function notify(message, error = false) {
    const el = byId('ppi-tour-message');
    el.hidden = false;
    el.textContent = message;
    el.classList.toggle('ppi-notice-error', error);
    el.classList.toggle('ppi-notice-success', !error);
  }
  /* PPI CLIENT REVISION CONTROL V4.15DF2 */

  const ppiTourConfirmedRevisions=new WeakMap();

  const ppiTourConflictedSessions=new WeakSet();

  const ppiValidTourRevision=value=>
    typeof value==='string' &&
    /^[a-f0-9]{64}$/.test(value);

  const ppiGetTourRevision=tour=>
    ppiTourConfirmedRevisions.get(tour) ??
    tour?.contentRevision ??
    null;

  const ppiTourConflictMessage=
    'Speicherkonflikt: Diese Tour wurde zwischenzeitlich geändert. '+
    'Bitte lokale Eingaben sichern und die Tour neu laden.';

  /* END PPI CLIENT REVISION CONTROL V4.15DF2 */

  async function request(url, method = 'GET', data = null) {

    const requestSession=active;

    const contentSave=Boolean(
      requestSession &&
      method==='POST' &&
      url===`${api}/${encodeURIComponent(requestSession.id)}`
    );

    const shareSave=Boolean(
      requestSession &&
      method==='POST' &&
      url.startsWith(
        `${api}/${encodeURIComponent(requestSession.id)}/share`
      )
    );

    const expectedRevision=contentSave || shareSave
      ? ppiGetTourRevision(requestSession)
      : null;

    if(contentSave){

      if(ppiTourConflictedSessions.has(requestSession)){

        throw new Error(ppiTourConflictMessage);
      }

      if(!ppiValidTourRevision(expectedRevision)){

        throw new Error(
          'Speicherrevision fehlt. Bitte die Seite neu laden.'
        );
      }

      data={
        ...data,
        expectedRevision
      };
    }
    const headers = {'Accept':'application/json'};
    const token = window.OC?.requestToken || document.querySelector('head[data-requesttoken]')?.dataset.requesttoken;
    if (token) headers.requesttoken = token;
    if (data !== null) headers['Content-Type'] = 'application/x-www-form-urlencoded;charset=UTF-8';
    const response = await fetch(url, {
      method,
      credentials:'same-origin',
      cache:'no-store',
      redirect:'error',
      headers,
      body: data === null
        ? undefined
        : new URLSearchParams(data).toString()
    });
    let result;
    try { result = await response.json(); } catch { throw new Error(`Unerwartete Serverantwort (HTTP ${response.status})`); }
    // PPI CENTRAL SAVE ERROR HANDLING V1
    if (!response.ok || !result?.success) {

      let message = result?.message || result?.error ||
        `HTTP ${response.status}`;

      if (response.status === 409 && result?.busy === true) {
        message =
          'Eine andere Bearbeitung läuft gerade. ' +
          'Bitte erneut speichern.';
      } else if (response.status === 409) {
        message =
          result?.message || result?.error ||
          'Änderungskonflikt. Die Speicherung wurde abgewiesen.';
      } else if (response.status === 503) {
        message =
          'Speicherung konnte nicht sicher bestätigt werden. ' +
          'Bitte den aktuellen Stand prüfen.';
      } else if (response.status === 401 ||
                 response.status === 403) {
        message =
          'Anmeldung oder Berechtigung nicht mehr gültig. ' +
          'Bitte die Sitzung prüfen.';
      }

      const error = new Error(
        typeof message === 'string'
          ? message
          : `HTTP ${response.status}`
      );

      error.status = response.status;
      error.busy = result?.busy === true;
      error.conflict = result?.conflict === true;

      if(contentSave && error.conflict){

        ppiTourConflictedSessions.add(requestSession);

        if(active===requestSession){

          ppiTourAutoFailed=true;

          if(ppiTourAutoTimer!==null){

            clearTimeout(ppiTourAutoTimer);
            ppiTourAutoTimer=null;
          }

          ppiTourAutoMessage(
            ppiTourConflictMessage,
            true
          );
        }
      }

      throw error;
    }
    if(contentSave){

      if(
        !result?.tour ||
        String(result.tour.id)!==String(requestSession.id) ||
        !ppiValidTourRevision(result.tour.contentRevision)
      ){

        ppiTourConflictedSessions.add(requestSession);

        throw new Error(
          'Speicherung nicht sicher bestätigt. Bitte Tourstand prüfen.'
        );
      }

      if(active===requestSession){

        ppiTourConfirmedRevisions.set(
          requestSession,
          result.tour.contentRevision
        );

      }else{

        throw new Error(
          'Die ursprüngliche Bearbeitungssitzung ist nicht mehr aktiv.'
        );
      }
    }

    if(shareSave && active!==requestSession){

      throw new Error(
        'Die Freigabe wurde verarbeitet. Die Tour ist nicht mehr aktiv.'
      );
    }

    return result;
  }
  function tourPublicUrl(tour) {
    if (!tour?.publicToken) return '';
    // Native Nextcloud route; OC.generateUrl includes subdirectory/index.php when needed.
    const path = `/apps/photosphere_photos_integration/tour/${encodeURIComponent(tour.publicToken)}`;
    const url = window.OC?.generateUrl ? window.OC.generateUrl(path) : `/index.php${path}`;
    return new URL(url, location.origin).href;
  }
  async function quickShare(tour, enabled) {
    if (enabled && !tour.images?.length) {notify('Bitte zuerst ein Panorama zur Tour hinzufügen.',true);return;}
    if (!confirm(enabled ? 'Öffentlichen Link erstellen? Jeder mit diesem Link kann alle Panoramen dieser Tour ansehen.'
      : 'Öffentliche Freigabe deaktivieren? Die Tour und ihre Bilder bleiben erhalten.')) return;
    try {
      await request(`${api}/${encodeURIComponent(tour.id)}/share`, 'POST', {enabled:enabled?'1':'0'});
      await refresh();
      notify(enabled?'Freigabe erstellt.':'Freigabe deaktiviert. Die Tour bleibt erhalten.');
    } catch(e) {notify('Freigabe fehlgeschlagen: '+e.message,true);}
  }
  async function copyPublicUrl(tour) {
    try {await navigator.clipboard.writeText(tourPublicUrl(tour)); notify('Freigabelink kopiert.');}
    catch {window.prompt('Freigabelink kopieren:', tourPublicUrl(tour));}
  }
  /* ppi-compact-actions-v5 */
  // Keep the original action buttons, handlers and permission rules untouched.
  function decorateCompactActions(actions) {
    if (!actions || actions.dataset.ppiCompactActions) return;
    const buttons = [...actions.children].filter(el => el.tagName === 'BUTTON');
    if (buttons.length < 3 || buttons[0].textContent.trim() !== 'Bearbeiten' || buttons[1].textContent.trim() !== 'Vorschau') return;
    const rest = buttons.slice(2);
    const more = document.createElement('div');
    more.className = 'ppi-compact-more';
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'ppi-compact-more-trigger';
    toggle.setAttribute('aria-haspopup','true');
    toggle.setAttribute('aria-expanded','false');
    toggle.setAttribute('aria-label','Weitere Aktionen');
    toggle.title = 'Weitere Aktionen';
    toggle.textContent = '⋯ Mehr';
    const panel = document.createElement('div');
    panel.className = 'ppi-compact-more-panel';
    for (const btn of rest) panel.append(btn); // Move real buttons; listeners remain intact.
    more.append(toggle, panel);
    actions.append(more);
    actions.dataset.ppiCompactActions = '1';
    const close = () => {
      more.classList.remove('ppi-compact-more-open');
      actions.closest('.ppi-overview-tile')?.classList.remove('ppi-compact-menu-visible');
      toggle.setAttribute('aria-expanded', 'false');
    };
    toggle.addEventListener('click', (event) => {
      event.stopPropagation();
      const opening = !more.classList.contains('ppi-compact-more-open');
      document.querySelectorAll('.ppi-compact-more-open').forEach(el => {
        el.classList.remove('ppi-compact-more-open');
        el.querySelector('.ppi-compact-more-trigger')?.setAttribute('aria-expanded', 'false');
        el.closest('.ppi-overview-tile')?.classList.remove('ppi-compact-menu-visible');
      });
      if (opening) {
        more.classList.add('ppi-compact-more-open');
        actions.closest('.ppi-overview-tile')?.classList.add('ppi-compact-menu-visible');
        toggle.setAttribute('aria-expanded', 'true');
      }
    });
    panel.addEventListener('click', event => { if (event.target.closest('button')) close(); });
    more.addEventListener('keydown', event => {
      if (event.key === 'Escape') { event.preventDefault(); close(); toggle.focus(); }
    });
  }
  document.addEventListener('click', event => {
    if (event.target.closest('.ppi-compact-more')) return;
    document.querySelectorAll('.ppi-compact-more-open').forEach(el => {
      el.classList.remove('ppi-compact-more-open');
      el.querySelector('.ppi-compact-more-trigger')?.setAttribute('aria-expanded','false');
      el.closest('.ppi-overview-tile')?.classList.remove('ppi-compact-menu-visible');
    });
  });
  function tourAction(label, handler, primary=false) {
    const b=node('button',label);b.type='button';if(primary)b.classList.add('primary');
    b.addEventListener('click',handler);return b;
  }



  /* PPI VISITOR VISIBILITY UI V1 */


  /* PPI TOUR VISITOR DESIGN V27 */

  function mountTourVisitorMode(host,resource,isCurrent){

    if(!host || typeof resource?.id!=='string')return;

    host.replaceChildren();

    const label=document.createElement('label');
    label.textContent='Besucherzahlen öffentlich anzeigen';

    const select=document.createElement('select');

    select.setAttribute(
      'aria-label',
      'Öffentliche Besucherzahlen dieser Tour'
    );

    select.append(
      new Option('Globale Vorgabe übernehmen','inherit'),
      new Option('Öffentlich anzeigen','on'),
      new Option('Nicht öffentlich anzeigen','off')
    );

    select.disabled=true;

    const status=document.createElement('small');

    status.style.display='block';
    status.style.marginTop='5px';
    status.style.opacity='.75';

    status.setAttribute('role','status');

    status.textContent='Einstellung wird geladen …';

    const retry=document.createElement('button');
    retry.type='button';
    retry.textContent='Erneut prüfen';
    retry.hidden=true;

    label.append(select);
    host.append(label,status,retry);

    const endpoint=OC.generateUrl(
      '/apps/photosphere_photos_integration/' +
      'visitor-visibility/tour/' +
      encodeURIComponent(resource.id)
    );

    let state=null;
    let busy=false;

    const current=()=>
      host.isConnected &&
      host.contains(select) &&
      isCurrent();

    async function send(method,mode){

      const token=
        window.OC?.requestToken ||
        document.querySelector('head')
          ?.getAttribute('data-requesttoken');

      if(!token)throw new Error('Request token missing');

      const options={
        method,
        credentials:'same-origin',
        cache:'no-store',
        redirect:'error',
        headers:{
          Accept:'application/json',
          requesttoken:token
        }
      };

      if(method==='POST'){

        options.headers['Content-Type']=
          'application/x-www-form-urlencoded';

        options.body=new URLSearchParams({
          enabled:{
            inherit:'inherit',
            on:'1',
            off:'0'
          }[mode]
        }).toString();
      }

      const response=await fetch(endpoint,options);

      if(!response.ok){
        throw new Error('HTTP '+response.status);
      }

      const data=await response.json();

      if(
        data?.success!==true ||
        !['inherit','on','off'].includes(data.mode) ||
        typeof data.countingEnabled!=='boolean' ||
        typeof data.globalEnabled!=='boolean' ||
        typeof data.effective!=='boolean'
      ){
        throw new Error('Invalid visibility response');
      }

      const expected=
        data.countingEnabled &&
        (
          data.mode==='on' ||
          (
            data.mode==='inherit' &&
            data.globalEnabled
          )
        );

      if(data.effective!==expected){
        throw new Error('Invalid effective visibility');
      }

      return data;
    }

    function update(){

      if(!current())return;

      select.disabled=busy || !state;

      if(!state)return;

      select.value=state.mode;

      // Allow turning visibility off even when
      // global counting has been disabled.

      select.querySelector(
        'option[value="on"]'
      ).disabled=
        !state.countingEnabled &&
        state.mode!=='on';

      if(busy){

        status.textContent='Einstellung wird gespeichert …';

      }else if(!state.countingEnabled){

        status.textContent=
          'Die globale Besucherzählung ist deaktiviert.';

      }else if(state.effective){

        status.textContent=
          'Die Gesamtzahl wird öffentlich angezeigt.';

      }else{

        status.textContent=
          'Die Besucherzahl bleibt privat.';
      }
    }

    async function load(){

      if(!current() || busy)return;

      busy=true;
      retry.hidden=true;
      select.disabled=true;

      try{

        state=await send('GET');

      }catch(error){

        state=null;

      }finally{

        busy=false;

        if(current()){

          update();

          if(!state){

            status.textContent=
              'Einstellung konnte nicht geladen werden.';

            retry.hidden=false;
          }
        }
      }
    }

    select.addEventListener('change',async()=>{

      if(!current() || busy || !state)return;

      const desired=select.value;

      busy=true;
      retry.hidden=true;

      update();

      let failed=false;

      try{

        state=await send('POST',desired);

        if(state.mode!==desired){

          throw new Error('Unexpected visibility mode');
        }

      }catch(error){

        failed=true;
        state=null;

        try{
          state=await send('GET');
        }catch(readError){}
      }finally{

        busy=false;

        if(current()){

          update();

          if(failed){

            status.textContent=
              'Speicherung nicht bestätigt. Bitte erneut prüfen.';

            retry.hidden=false;
          }
        }
      }
    });

    retry.addEventListener('click',()=>void load());

    void load();
  }

  /* END PPI TOUR VISITOR DESIGN V27 */

  function mountVisitorVisibility(dialog, resource, type) {

    if(type==='tour'){

      const section=document.createElement('section');

      section.className='ppi-visitor-visibility';

      dialog.append(section);

      mountTourVisitorMode(
        section,
        resource,
        ()=>dialog.open
      );

      return;
    }

    if (
      !dialog.open ||
      !['tour', 'startpage'].includes(type) ||
      typeof resource?.id !== 'string'
    ) {
      return;
    }

    const section = document.createElement('section');

    section.className = 'ppi-visitor-visibility';
    section.setAttribute(
      'aria-labelledby',
      'ppi-visitor-visibility-title'
    );

    const heading = document.createElement('h3');

    heading.id = 'ppi-visitor-visibility-title';
    heading.textContent = 'Öffentliche Sichtbarkeit';

    const label = document.createElement('label');

    label.className = 'ppi-visitor-visibility-row';

    const text = document.createElement('span');

    text.className = 'ppi-visitor-visibility-label';

    const caption = document.createElement('strong');

    caption.textContent =
      'Besucherzahl öffentlich anzeigen';

    const description = document.createElement('small');

    description.textContent =
      'Nur die Gesamtzahl der Aufrufe freigeben.';

    text.append(caption, description);

    const toggle = document.createElement('input');

    toggle.type = 'checkbox';
    toggle.className = 'ppi-visitor-visibility-switch';
    toggle.setAttribute('role', 'switch');

    toggle.setAttribute(
      'aria-describedby',
      'ppi-visitor-visibility-status'
    );

    // Never assume a resource is public.
    // Wait for the authenticated server response.

    toggle.checked = false;
    toggle.disabled = true;

    label.append(text, toggle);

    const status = document.createElement('p');

    status.id = 'ppi-visitor-visibility-status';
    status.className = 'ppi-visitor-visibility-status';

    status.setAttribute('role', 'status');
    status.setAttribute('aria-live', 'polite');

    status.textContent =
      'Einstellungen werden geladen …';

    const retry = document.createElement('button');

    retry.type = 'button';
    retry.className = 'ppi-visitor-visibility-retry';
    retry.textContent = 'Erneut prüfen';
    retry.hidden = true;

    section.append(heading, label, status, retry);

    dialog.append(section);

    const endpoint = OC.generateUrl(
      '/apps/photosphere_photos_integration/' +
      'visitor-visibility/' +
      encodeURIComponent(type) + '/' +
      encodeURIComponent(resource.id)
    );

    let state = null;
    let busy = false;
    let closed = false;

    const controller = new AbortController();

    function isActive() {

      return !closed && dialog.open &&
             section.isConnected;
    }

    function updateControl() {

      if (!isActive()) return;

      toggle.checked = state?.enabled === true;

      const canEnable =
        state?.globalEnabled === true &&
        state?.countingEnabled === true;

      // A previously enabled setting may always
      // be switched off, even when globally disabled.

      toggle.disabled =
        busy || !state ||
        (!canEnable && !state.enabled);

      if (busy) {

        status.textContent =
          'Einstellung wird verarbeitet …';

        return;
      }

      if (!state) return;

      if (!state.countingEnabled) {

        status.textContent =
          'Die Besucherzählung ist deaktiviert.';

      } else if (!state.globalEnabled) {

        status.textContent =
          'Die öffentliche Anzeige ist in den ' +
          'globalen Einstellungen deaktiviert.';

      } else if (state.effective) {

        status.textContent =
          'Öffentliche Sichtbarkeit aktiviert.';

      } else {

        status.textContent =
          'Die Besucherzahl bleibt privat.';
      }
    }

    async function visibilityRequest(method, enabled) {

      const token =
        window.OC?.requestToken ||
        document.querySelector('head')
          ?.getAttribute('data-requesttoken') ||
        '';

      if (!token) {
        throw new Error('Request token missing');
      }

      const options = {
        method,
        credentials: 'same-origin',
        cache: 'no-store',
        redirect: 'error',
        signal: controller.signal,
        headers: {
          'Accept': 'application/json',
          'requesttoken': token
        }
      };

      if (method === 'POST') {

        options.headers['Content-Type'] =
          'application/x-www-form-urlencoded';

        options.body = new URLSearchParams({
          enabled: enabled ? '1' : '0'
        }).toString();
      }

      const response = await fetch(endpoint, options);

      if (!response.ok) {
        throw new Error('HTTP ' + response.status);
      }

      const data = await response.json();

      if (
        data?.success !== true ||
        typeof data.enabled !== 'boolean' ||
        typeof data.globalEnabled !== 'boolean' ||
        typeof data.countingEnabled !== 'boolean' ||
        typeof data.effective !== 'boolean' ||
        data.effective !== (
          data.enabled &&
          data.globalEnabled &&
          data.countingEnabled
        )
      ) {
        throw new Error('Invalid visibility response');
      }

      return data;
    }

    async function refreshVisibility() {

      if (!isActive() || busy) return;

      busy = true;
      state = null;

      retry.hidden = true;
      updateControl();

      let failed = false;

      try {

        state = await visibilityRequest('GET');

      } catch (error) {

        failed = true;

      } finally {

        busy = false;

        if (isActive()) {

          updateControl();

          if (failed) {

            status.textContent =
              'Sichtbarkeit konnte nicht geprüft werden.';

            retry.hidden = false;
          }
        }
      }
    }

    toggle.addEventListener('change', async () => {

      if (!isActive() || busy || !state) return;

      const desired = toggle.checked;

      busy = true;
      retry.hidden = true;

      updateControl();

      let failed = false;

      try {

        const result = await visibilityRequest(
          'POST',
          desired
        );

        state = result;

        if (result.enabled !== desired) {

          throw new Error(
            'Unexpected visibility state'
          );
        }

      } catch (error) {

        failed = true;

        // A failed network response does not prove
        // that the server rejected the write.
        // Re-read the authoritative server state.

        state = null;

        if (isActive()) {

          try {

            state = await visibilityRequest('GET');

          } catch (readError) {

            state = null;
          }
        }

      } finally {

        busy = false;

        if (isActive()) {

          updateControl();

          if (failed) {

            status.textContent = state
              ? 'Speicherung nicht bestätigt. ' +
                'Aktueller Serverstatus wurde geladen.'
              : 'Speicherung nicht bestätigt. ' +
                'Bitte Sichtbarkeit erneut prüfen.';

            retry.hidden = false;
          }
        }
      }
    });

    retry.addEventListener('click', () => {

      void refreshVisibility();
    });

    dialog.addEventListener('close', () => {

      closed = true;
      controller.abort();

    }, {once: true});

    void refreshVisibility();
  }

  /* END PPI VISITOR VISIBILITY UI V1 */

  /* PPI VISITOR DETAILS UI V1 */

  function openVisitorDetails(resource, type, onTotal) {

    if (!window.OC?.generateUrl ||
        !resource?.id ||
        !['tour', 'startpage'].includes(type)) {
      return;
    }

    const existing = document.getElementById(
      'ppi-visitor-details-dialog'
    );

    if (existing) {
      existing.focus();
      return;
    }

    const previousFocus = document.activeElement;
    const dialog = document.createElement('dialog');

    dialog.id = 'ppi-visitor-details-dialog';
    dialog.className = 'ppi-visitor-details-dialog';
    dialog.setAttribute(
      'aria-labelledby',
      'ppi-visitor-details-title'
    );

    const format = new Intl.NumberFormat();

    function element(tag, value, className) {
      const el = document.createElement(tag);
      if (value !== undefined) el.textContent = value;
      if (className) el.className = className;
      return el;
    }

    const header = element(
      'header', undefined, 'ppi-visitor-details-header'
    );

    const headings = element('div');

    const title = element('h2', 'Besucherstatistik');
    title.id = 'ppi-visitor-details-title';

    const subtitle = element(
      'p',
      resource.name || resource.title || 'Besucherstatistik',
      'ppi-visitor-details-subtitle'
    );

    headings.append(title, subtitle);

    /* PPI VISITOR CLOSE SVG V1 */

    const close = element(
      'button', undefined, 'ppi-visitor-details-close'
    );

    const closeNS = 'http://www.w3.org/2000/svg';

    const closeIcon = document.createElementNS(
      closeNS, 'svg'
    );

    for (const [name, value] of Object.entries({
      viewBox: '0 0 24 24',
      fill: 'none',
      stroke: 'currentColor',
      'stroke-width': '2',
      'stroke-linecap': 'round',
      'stroke-linejoin': 'round',
      'aria-hidden': 'true',
      focusable: 'false'
    })) {
      closeIcon.setAttribute(name, value);
    }

    const closePath = document.createElementNS(
      closeNS, 'path'
    );

    closePath.setAttribute(
      'd', 'M6 6 L18 18 M18 6 L6 18'
    );

    closeIcon.append(closePath);
    close.append(closeIcon);

    close.title = 'Statistik schließen';

    /* END PPI VISITOR CLOSE SVG V1 */

    close.type = 'button';
    close.setAttribute('aria-label', 'Statistik schließen');
    close.addEventListener('click', () => dialog.close());

    const headerActions = element(
      'div',
      undefined,
      'ppi-visitor-details-header-actions'
    );

    const refreshButton = element(
      'button',
      undefined,
      'ppi-visitor-details-refresh'
    );

    refreshButton.type = 'button';

    refreshButton.title = 'Statistik aktualisieren';

    refreshButton.setAttribute(
      'aria-label',
      'Statistik aktualisieren'
    );

    const refreshNS = 'http://www.w3.org/2000/svg';

    const refreshIcon = document.createElementNS(
      refreshNS, 'svg'
    );

    refreshIcon.setAttribute('viewBox', '0 0 24 24');
    refreshIcon.setAttribute('fill', 'none');
    refreshIcon.setAttribute('stroke', 'currentColor');
    refreshIcon.setAttribute('stroke-width', '2');
    refreshIcon.setAttribute('stroke-linecap', 'round');
    refreshIcon.setAttribute('stroke-linejoin', 'round');
    refreshIcon.setAttribute('aria-hidden', 'true');
    refreshIcon.setAttribute('focusable', 'false');

    for (const pathData of [
      'M20 11a8 8 0 0 0-14-5L3 9',
      'M3 4v5h5',
      'M4 13a8 8 0 0 0 14 5l3-3',
      'M21 20v-5h-5'
    ]) {
      const path = document.createElementNS(
        refreshNS, 'path'
      );

      path.setAttribute('d', pathData);
      refreshIcon.append(path);
    }

    refreshButton.append(refreshIcon);

    refreshButton.addEventListener('click', () => {
      void load(selectedDays);
    });

    headerActions.append(refreshButton, close);
    header.append(headings, headerActions);

    const metrics = element(
      'div', undefined, 'ppi-visitor-details-metrics'
    );

    function metric(label) {

      const box = element(
        'div', undefined, 'ppi-visitor-details-metric'
      );

      const caption = element('span', label);
      const value = element('strong', '–');

      box.append(caption, value);
      metrics.append(box);

      return value;
    }

    const total = metric('Insgesamt');
    const today = metric('Heute (UTC)');
    const range = metric('Letzte 7 Tage');
    const rangeCaption =
      range.parentElement.querySelector('span');

    const periods = element(
      'div', undefined, 'ppi-visitor-details-periods'
    );

    const chart = element(
      'div', undefined, 'ppi-visitor-details-chart'
    );

    const status = element(
      'p', '', 'ppi-visitor-details-status'
    );

    status.setAttribute('role', 'status');
    status.setAttribute('aria-live', 'polite');

    const footer = element(
      'p',
      'Aggregierte Aufrufe · Zeitbasis UTC',
      'ppi-visitor-details-footer'
    );

    // PPI VISITOR DETAILS POLISH V1

    let activeRequest = null;
    let sequence = 0;
    let selectedDays = 7;

    // PPI VISITOR STABLE SWITCH V1

    let displayedDays = null;
    let hasLoadedStatistics = false;

    function selectDisplayedPeriod(days) {

      for (const button of periods.children) {

        button.setAttribute(
          'aria-pressed',
          String(Number(button.dataset.days) === days)
        );
      }
    }

    function showLoadingState(loading) {

      dialog.classList.toggle(
        'ppi-visitor-details-loading',
        loading
      );

      chart.setAttribute(
        'aria-busy',
        String(loading)
      );

      refreshButton.disabled = loading;

      refreshButton.classList.toggle(
        'ppi-visitor-refresh-loading',
        loading
      );
    }

    const periodLabels = {
      1: 'Heute (UTC)',
      7: 'Letzte 7 Tage',
      30: 'Letzte 30 Tage',
      365: 'Letzte 365 Tage'
    };

    function buildPoints(data, days) {

      const key = String(data.todayKey);

      if (!/^\d{8}$/.test(key)) {
        throw new Error('Ungültiges Statistikdatum');
      }

      const end = new Date(Date.UTC(
        Number(key.slice(0, 4)),
        Number(key.slice(4, 6)) - 1,
        Number(key.slice(6, 8))
      ));

      const values = new Map(
        data.daily.map(row => [
          String(row.day),
          Math.max(0, Number(row.views) || 0)
        ])
      );

      const points = [];

      for (let offset = days - 1; offset >= 0; offset--) {

        const date = new Date(end.getTime());

        date.setUTCDate(
          date.getUTCDate() - offset
        );

        const iso = date.toISOString().slice(0, 10);
        const dayKey = iso.replace(/-/g, '');

        points.push({
          date,
          iso,
          value: values.get(dayKey) || 0
        });
      }

      if (days !== 365) {
        return points.map(point => ({
          label: point.date.toLocaleDateString('de-DE', {
            day: '2-digit',
            month: '2-digit',
            timeZone: 'UTC'
          }),
          description: point.iso,
          value: point.value
        }));
      }

      const months = new Map();

      for (const point of points) {

        const monthKey = point.iso.slice(0, 7);

        if (!months.has(monthKey)) {

          months.set(monthKey, {
            label: point.date.toLocaleDateString('de-DE', {
              month: 'short',
              year: '2-digit',
              timeZone: 'UTC'
            }),
            description: monthKey,
            value: 0
          });
        }

        months.get(monthKey).value += point.value;
      }

      return [...months.values()];
    }

    function buildChart(points) {

      const fragment =
        document.createDocumentFragment();

      const maximum = Math.max(
        1, ...points.map(point => point.value)
      );

      const scale = Math.max(
        4, Math.ceil(maximum / 4) * 4
      );

      const ns = 'http://www.w3.org/2000/svg';

      function svgElement(tag, attributes = {}) {

        const el = document.createElementNS(ns, tag);

        for (const [name, value] of
             Object.entries(attributes)) {
          el.setAttribute(name, String(value));
        }

        return el;
      }

      const width = Math.max(
        620, points.length * 22 + 60
      );

      const height = 260;
      const left = 55;
      const top = 20;
      const bottom = 205;
      const plotWidth = width - left - 15;
      const step = plotWidth / points.length;

      const svg = svgElement('svg', {
        viewBox: `0 0 ${width} ${height}`,
        role: 'img',
        'aria-label': 'Diagramm der erfassten Aufrufe'
      });

      for (let tick = 0; tick <= 4; tick++) {

        const y = bottom -
          (bottom - top) * tick / 4;

        svg.append(svgElement('line', {
          x1: left,
          y1: y,
          x2: width - 15,
          y2: y,
          class: 'ppi-visitor-grid-line'
        }));

        const label = svgElement('text', {
          x: left - 8,
          y: y + 4,
          'text-anchor': 'end',
          class: 'ppi-visitor-axis-label'
        });

        label.textContent = format.format(
          scale * tick / 4
        );

        svg.append(label);
      }

      points.forEach((point, index) => {

        const barHeight =
          (bottom - top) * point.value / scale;

        const x = left + index * step + step * 0.18;

        const bar = svgElement('rect', {
          x,
          y: bottom - barHeight,
          width: step * 0.64,
          height: barHeight,
          rx: 3,
          class: 'ppi-visitor-chart-bar'
        });

        const tooltip = svgElement('title');

        tooltip.textContent =
          point.description + ': ' +
          format.format(point.value) + ' Aufrufe';

        bar.append(tooltip);
        svg.append(bar);

        if (point.value > 0) {

          const valueLabel = svgElement('text', {
            x: left + (index + 0.5) * step,
            y: Math.max(12, bottom - barHeight - 7),
            'text-anchor': 'middle',
            class: 'ppi-visitor-bar-value'
          });

          const formattedValue =
            format.format(point.value);

          const compactValue =
            points.length > 14 &&
            formattedValue.length > 3
              ? new Intl.NumberFormat(undefined, {
                  notation: 'compact',
                  maximumFractionDigits: 1
                }).format(point.value)
              : formattedValue;

          valueLabel.textContent = compactValue;

          const valueTitle = svgElement('title');

          valueTitle.textContent = formattedValue;
          valueLabel.append(valueTitle);

          svg.append(valueLabel);
        }

        if (
          points.length <= 14 ||
          index % 5 === 0 ||
          index === points.length - 1
        ) {

          const label = svgElement('text', {
            x: left + (index + 0.5) * step,
            y: bottom + 22,
            'text-anchor': 'middle',
            class: 'ppi-visitor-axis-label'
          });

          label.textContent = point.label;
          svg.append(label);
        }
      });

      fragment.append(svg);

      const details = element('details');
      details.className = 'ppi-visitor-data-table';

      details.append(
        element('summary', 'Zahlen im Detail')
      );

      const table = element('table');
      const head = element('thead');
      const headerRow = element('tr');

      headerRow.append(
        element('th', 'Zeitraum'),
        element('th', 'Aufrufe')
      );

      head.append(headerRow);
      table.append(head);

      const body = element('tbody');

      for (const point of points) {

        const row = element('tr');

        row.append(
          element('td', point.description),
          element('td', format.format(point.value))
        );

        body.append(row);
      }

      table.append(body);
      details.append(table);

      // Preserve the expanded detail-table state.
      details.open = Boolean(
        chart.querySelector('details[open]')
      );

      fragment.append(details);

      return fragment;
    }

    let visitorResetBusy = false;

    async function load(days) {

      if (visitorResetBusy) {
        return;
      }


      selectedDays = days;

      showLoadingState(true);

      const current = ++sequence;

      activeRequest?.abort();

      const controller = new AbortController();
      activeRequest = controller;

      if (!hasLoadedStatistics) {
        selectDisplayedPeriod(days);
      }

      status.textContent = 'Statistik wird geladen …';

      // Preserve the currently displayed chart and metrics.
      // Replace them only after a successful response.

      try {

        const route =
          '/apps/photosphere_photos_integration/' +
          'visitor-statistics/' +
          encodeURIComponent(type) + '/' +
          encodeURIComponent(resource.id);

        const url = new URL(
          window.OC.generateUrl(route),
          window.location.origin
        );

        if (url.origin !== window.location.origin) {
          throw new Error('Ungültige Statistikadresse');
        }

        url.searchParams.set('days', String(days));

        const token =
          window.OC?.requestToken ||
          document.head?.getAttribute('data-requesttoken');

        if (!token) {
          throw new Error('Sicherheitstoken fehlt');
        }

        const response = await fetch(url.href, {
          method: 'GET',
          credentials: 'same-origin',
          cache: 'no-store',
          redirect: 'error',
          signal: controller.signal,
          headers: {
            'Accept': 'application/json',
            'requesttoken': token
          }
        });

        if (!response.ok) {
          throw new Error('Statistik nicht verfügbar');
        }

        const data = await response.json();

        if (
          !data.success ||
          !Array.isArray(data.daily) ||
          data.days !== days
        ) {
          throw new Error('Ungültige Statistikdaten');
        }

        if (current !== sequence || !dialog.open) {
          return;
        }

        const points = buildPoints(data, days);

        if (
          !Number.isSafeInteger(data.total) ||
          data.total < 0 ||
          !Number.isSafeInteger(data.today) ||
          data.today < 0
        ) {
          throw new Error('Ungueltige Besucherzahlen');
        }

        const sum = points.reduce(
          (result, point) => result + point.value, 0
        );

        if (
          !Number.isSafeInteger(sum) ||
          sum < 0 ||
          points.some(point =>
            !Number.isSafeInteger(point.value) ||
            point.value < 0
          )
        ) {
          throw new Error('Ungueltige Statistikwerte');
        }

        const nextChart = buildChart(points);

        if (current !== sequence || !dialog.open) {
          return;
        }

        // Commit the new chart and all labels together.
        chart.replaceChildren(nextChart);

        total.textContent = format.format(data.total);
        today.textContent = format.format(data.today);
        range.textContent = format.format(sum);

        rangeCaption.textContent =
          periodLabels[days] || 'Zeitraum';

        displayedDays = days;
        selectedDays = days;
        hasLoadedStatistics = true;

        selectDisplayedPeriod(days);

        if (typeof onTotal === 'function') {
          onTotal(data.total);
        }

        // Daily aggregates may have been removed
        // by a previous retention policy.
        status.textContent =
          (sum === 0
            ? 'Keine gespeicherten Tageswerte für diesen Zeitraum. '
            : '') +
          'Ältere Tageswerte können durch die ' +
          'Aufbewahrungsregel bereits gelöscht worden sein.';

      } catch (error) {

        if (
          error.name !== 'AbortError' &&
          current === sequence &&
          dialog.open
        ) {
          if (hasLoadedStatistics) {

            selectedDays = displayedDays;

            selectDisplayedPeriod(displayedDays);

            status.textContent =
              'Aktualisierung fehlgeschlagen. ' +
              'Die bisherigen Daten bleiben sichtbar.';

          } else {

            status.textContent =
              'Die Statistik konnte nicht geladen werden.';
          }
        }

      } finally {

        if (current === sequence && dialog.open) {

          showLoadingState(false);
        }
      }
    }

    for (const [days, label] of [
      [1, 'Tag'],
      [7, 'Woche'],
      [30, 'Monat'],
      [365, 'Jahr']
    ]) {

      const button = element('button', label);

      button.type = 'button';
      button.dataset.days = String(days);
      button.setAttribute('aria-pressed', 'false');

      button.addEventListener(
        'click', () => void load(days)
      );

      periods.append(button);
    }

    dialog.append(
      header,
      metrics,
      periods,
      status,
      chart,
      footer
    );

    dialog.addEventListener('close', () => {

      sequence++;
      activeRequest?.abort();
      dialog.remove();

      if (previousFocus?.isConnected) {
        previousFocus.focus();
      }
    });

    root.append(dialog);

    try {

      dialog.classList.add(
        'ppi-visitor-dialog-opening'
      );

      dialog.addEventListener(
        'animationend',
        event => {

          if (
            event.target === dialog &&
            event.animationName ===
              'ppiVisitorDialogEnter'
          ) {
            dialog.classList.remove(
              'ppi-visitor-dialog-opening'
            );
          }
        }
      );

      dialog.showModal();

    // Independent owner-only visibility settings.
    mountVisitorVisibility(dialog, resource, type);

    /* PPI VISITOR RESET UI V1 */

    const resetSection = document.createElement('section');

    resetSection.className =
      'ppi-visitor-reset-section';

    const resetRow = document.createElement('div');

    resetRow.className =
      'ppi-visitor-reset-row';

    const resetLabel = document.createElement('span');

    resetLabel.textContent =
      'Besucherstatistik zurücksetzen';

    const resetButton = document.createElement('button');

    resetButton.type = 'button';

    resetButton.className =
      'ppi-visitor-reset-button';

    resetButton.textContent = 'Zurücksetzen';

    resetRow.append(resetLabel, resetButton);

    const resetConfirm = document.createElement('div');

    resetConfirm.className =
      'ppi-visitor-reset-confirm';

    resetConfirm.hidden = true;

    const resetHeading = document.createElement('strong');

    resetHeading.textContent =
      'Besucherstatistik wirklich zurücksetzen?';

    const resetDescription = document.createElement('p');

    resetDescription.textContent =
      'Alle Gesamt- und Tagesstatistiken dieser ' +
      (type === 'tour' ? 'Tour' : 'Startseite') +
      ' werden unwiderruflich gelöscht. ' +
      'Inhalte, Freigaben und Sichtbarkeitseinstellungen ' +
      'bleiben erhalten.';

    const resetActions = document.createElement('div');

    resetActions.className =
      'ppi-visitor-reset-actions';

    const resetCancel = document.createElement('button');

    resetCancel.type = 'button';
    resetCancel.textContent = 'Abbrechen';

    const resetAccept = document.createElement('button');

    resetAccept.type = 'button';

    resetAccept.className =
      'ppi-visitor-reset-confirm-button';

    resetAccept.textContent =
      'Endgültig zurücksetzen';

    resetActions.append(
      resetCancel,
      resetAccept
    );

    resetConfirm.append(
      resetHeading,
      resetDescription,
      resetActions
    );

    const resetStatus = document.createElement('div');

    resetStatus.className =
      'ppi-visitor-reset-status';

    resetStatus.setAttribute('role', 'status');
    resetStatus.setAttribute('aria-live', 'polite');

    resetSection.append(
      resetRow,
      resetConfirm,
      resetStatus
    );

    dialog.append(resetSection);

    resetButton.setAttribute(
      'aria-expanded',
      'false'
    );

    resetButton.addEventListener('click', () => {

      if (visitorResetBusy) return;

      resetStatus.textContent = '';

      resetConfirm.hidden = !resetConfirm.hidden;

      resetButton.setAttribute(
        'aria-expanded',
        String(!resetConfirm.hidden)
      );

      if (!resetConfirm.hidden) {
        resetCancel.focus();
      }
    });

    resetCancel.addEventListener('click', () => {

      if (visitorResetBusy) return;

      resetConfirm.hidden = true;

      resetButton.setAttribute(
        'aria-expanded',
        'false'
      );

      resetButton.focus();
    });

    // Keep the dialog open while the reset is pending.

    dialog.addEventListener('cancel', event => {

      if (visitorResetBusy) {

        event.preventDefault();

      } else if (!resetConfirm.hidden) {

        event.preventDefault();

        resetConfirm.hidden = true;

        resetButton.setAttribute(
          'aria-expanded',
          'false'
        );

        resetButton.focus();
      }
    });

    resetAccept.addEventListener('click', async () => {

      if (
        visitorResetBusy ||
        resetConfirm.hidden ||
        !dialog.open
      ) {
        return;
      }

      const token =
        window.OC?.requestToken ||
        document.head?.getAttribute('data-requesttoken');

      if (!token) {

        resetStatus.textContent =
          'Sicherheitstoken fehlt. Bitte Seite neu laden.';

        return;
      }

      visitorResetBusy = true;

      resetStatus.textContent =
        'Besucherstatistik wird zurückgesetzt …';

      // Invalidate any earlier statistics response
      // before submitting the reset.

      ++sequence;
      activeRequest?.abort();

      const controls = Array.from(
        dialog.querySelectorAll('button, input, select')
      );

      const previousStates = controls.map(
        control => [control, control.disabled]
      );

      for (const control of controls) {
        control.disabled = true;
      }

      let succeeded = false;

      try {

        const path = OC.generateUrl(
          '/apps/photosphere_photos_integration/' +
          'visitor-statistics/' +
          encodeURIComponent(type) + '/' +
          encodeURIComponent(resource.id) +
          '/reset'
        );

        const url = new URL(
          path,
          window.location.origin
        );

        if (url.origin !== window.location.origin) {

          throw new Error(
            'Ungueltige Reset-Adresse'
          );
        }

        const response = await fetch(url.href, {

          method: 'POST',

          credentials: 'same-origin',

          cache: 'no-store',

          redirect: 'error',

          headers: {
            'Accept': 'application/json',
            'requesttoken': token,
          },

          body: new URLSearchParams({
            confirmation: 'reset'
          })
        });

        if (!response.ok) {

          throw new Error(
            'Reset fehlgeschlagen: ' + response.status
          );
        }

        const data = await response.json();

        if (
          data?.success !== true ||
          data?.reset !== true
        ) {

          throw new Error(
            'Ungueltige Reset-Antwort'
          );
        }

        succeeded = true;

        resetConfirm.hidden = true;

        resetButton.setAttribute(
          'aria-expanded',
          'false'
        );

        resetStatus.textContent =
          'Besucherstatistik wurde zurückgesetzt.';

        if (typeof onTotal === 'function') {
          onTotal(0);
        }

      } catch (error) {

        resetConfirm.hidden = true;

        resetButton.setAttribute(
          'aria-expanded',
          'false'
        );

        resetStatus.textContent =
          'Das Zurücksetzen konnte nicht bestätigt werden. ' +
          'Die Statistik wird erneut geladen.';

      } finally {

        visitorResetBusy = false;

        for (const [control, disabled] of previousStates) {

          if (control.isConnected) {
            control.disabled = disabled;
          }
        }

        refreshButton.disabled = false;

        if (dialog.open) {

          // Always reload authoritative server values.
          // New visits may occur immediately after reset.

          await load(selectedDays);

          resetButton.focus();
        }
      }
    });

    /* END PPI VISITOR RESET UI V1 */



    } catch {
      dialog.remove();
      return;
    }

    close.focus();

    void load(7);
  }

  /* END PPI VISITOR DETAILS UI V1 */


  /* PPI OVERVIEW COMPACT META V1 */

  function compactOverviewMetadata(status) {

    const text = status.textContent || '';

    const parts = text.split(' · ');

    if (parts.length < 2) {
      return;
    }

    const metadata = document.createElement('div');

    metadata.className = 'ppi-overview-meta-line';

    parts.forEach((part, index) => {

      const item = document.createElement('span');

      item.className = 'ppi-overview-meta-item';

      item.textContent = part.trim();

      if (index > 0) {

        const separator = document.createElement('span');

        separator.className = 'ppi-overview-meta-separator';

        separator.textContent = ' · ';

        separator.setAttribute('aria-hidden', 'true');

        item.prepend(separator);
      }

      metadata.append(item);
    });

    status.replaceChildren(metadata);
  }

  /* END PPI OVERVIEW COMPACT META V1 */

  /* PPI VISITOR COUNTER UI V1 */

  function appendVisitorCounter(status, resource, type) {

    const total = resource?.visitorTotal;

    if (!Number.isSafeInteger(total) || total < 0) {
      return;
    }

    const counter = document.createElement('button');
    counter.type = 'button';
    counter.className = 'ppi-overview-visitor-count';
    counter.title = 'Besucherstatistik öffnen';
    counter.addEventListener('click', event => {
      event.stopPropagation();
      openVisitorDetails(resource, type, newTotal => {

        if (
          !Number.isSafeInteger(newTotal) ||
          newTotal < 0
        ) {
          return;
        }

        resource.visitorTotal = newTotal;

        label.textContent =
          new Intl.NumberFormat().format(newTotal) +
          (newTotal === 1 ? ' Aufruf' : ' Aufrufe');
      });
    });

    const svgNS = 'http://www.w3.org/2000/svg';

    const eye = document.createElementNS(svgNS, 'svg');
    eye.setAttribute('viewBox', '0 0 24 24');
    eye.setAttribute('fill', 'none');
    eye.setAttribute('stroke', 'currentColor');
    eye.setAttribute('stroke-width', '1.8');
    eye.setAttribute('stroke-linecap', 'round');
    eye.setAttribute('stroke-linejoin', 'round');
    eye.setAttribute('aria-hidden', 'true');
    eye.setAttribute('focusable', 'false');

    const outline = document.createElementNS(svgNS, 'path');
    outline.setAttribute(
      'd',
      'M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z'
    );

    const pupil = document.createElementNS(svgNS, 'circle');
    pupil.setAttribute('cx', '12');
    pupil.setAttribute('cy', '12');
    pupil.setAttribute('r', '3');

    eye.append(outline, pupil);

    const formatted = new Intl.NumberFormat().format(total);

    const label = document.createElement('span');
    label.textContent = formatted +
      (total === 1 ? ' Aufruf' : ' Aufrufe');

    counter.append(eye, label);

    const visitorRow = document.createElement('div');
    visitorRow.className = 'ppi-overview-visitor-row';
    visitorRow.append(counter);
    status.append(visitorRow);
  }

  /* END PPI VISITOR COUNTER UI V1 */

  async function refresh() {
    const data = await request(api);
    tours = data.tours;
    const container = byId('ppi-tour-list');container.replaceChildren();
    // The overview adapts to the number of tours without changing their stored order.
    container.classList.toggle('ppi-tours-single', tours.length === 1);
    container.classList.toggle('ppi-tours-double', tours.length === 2);
    container.classList.toggle('ppi-tours-featured', tours.length >= 3);
    if (!tours.length) container.append(node('p','Noch keine Touren erstellt.'));
    for (const tour of tours) {
      const tile=node('article',undefined,'ppi-overview-tile');
      tile.dataset.ppiName=tour.name||'';tile.dataset.ppiModified=tour.modified||tour.created||'';tile.dataset.ppiOriginalIndex=String(container.querySelectorAll(':scope > .ppi-overview-tile').length);
      if (tour.images?.length) {
        const preview=imageThumb(tourCoverImage(tour).id,640,300);
        preview.className='ppi-overview-thumb';preview.alt='Tour-Vorschaubild: '+tour.name;
        tile.append(preview);
      } else tile.append(node('div','🌐','ppi-overview-placeholder'));
      const body=node('div',undefined,'ppi-overview-body');
      {
        /* PPI OVERVIEW TILE ALIGNMENT V1 */
        const overviewTitle = node(
          'h3', tour.name, 'ppi-overview-name'
        );
        overviewTitle.title = overviewTitle.textContent || '';
        body.append(overviewTitle);
      }
      /* PPI COMPACT TOUR METADATA V2 */
      const visitorStatus = node(
        'div',undefined,
        'ppi-overview-status ppi-tour-meta-compact'
      );

      const isPublic = !!(
        tour.publicToken || tour.shareLinks?.length
      );

      const metaIcons = {
        globe:'<circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/>',
        lock:'<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        image:'<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8" cy="9" r="1.5"/><path d="m3 17 6-5 4 4 3-3 5 5"/>',
        link:'<path d="M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-2 2M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l2-2"/>'
      };

      function tourMetaItem(icon,text) {
        const item=node(
          'span',undefined,'ppi-tour-meta-item'
        );

        const svg=document.createElementNS(
          'http://www.w3.org/2000/svg','svg'
        );

        svg.setAttribute('viewBox','0 0 24 24');
        svg.setAttribute('fill','none');
        svg.setAttribute('stroke','currentColor');
        svg.setAttribute('stroke-width','1.8');
        svg.setAttribute('stroke-linecap','round');
        svg.setAttribute('stroke-linejoin','round');
        svg.setAttribute('aria-hidden','true');
        svg.setAttribute('focusable','false');

        svg.innerHTML=metaIcons[icon];

        item.append(svg,node('span',text));
        item.title=text;

        return item;
      }

      visitorStatus.append(
        tourMetaItem(
          isPublic?'globe':'lock',
          isPublic?'Öffentlich':'Privat'
        ),
        tourMetaItem(
          'image',
          (tour.images?.length||0)+' Panoramen'
        ),
        tourMetaItem(
          'link',
          (tour.links?.length||0)+' Verbindungen'
        )
      );

      appendVisitorCounter(visitorStatus,tour,'tour');
      body.append(visitorStatus);
      const actions=node('div',undefined,'ppi-overview-actions');
      actions.append(tourAction('Bearbeiten',()=>openTour(tour,'edit'),true));
      actions.append(tourAction('Vorschau',()=>{
        if (tour.publicToken||tour.shareLinks?.length) window.open(tourPublicUrl({publicToken:tour.publicToken||tour.shareLinks[0].token}),'_blank','noopener,noreferrer');
        else {openTour(tour,'edit');notify('Private Tour: Öffne ein Panorama über die Vorschau-Kacheln.');}
      }));
      if (tour.publicToken) {
        actions.append(tourAction('Link kopieren',()=>copyPublicUrl(tour)));
        actions.append(tourAction('Hauptlink deaktivieren',()=>quickShare(tour,false)));
      } else actions.append(tourAction('Freigeben',()=>quickShare(tour,true)));
      actions.append(tourAction('Freigabe verwalten',()=>openTour(tour,'share')));
      decorateCompactActions(actions);
      body.append(actions);tile.append(body);container.append(tile);
    }
  }
  /* PPI TOUR PICKER INNER SCROLL FIX V2 2026-11-24 */
  function show(view) {
    const picker = byId('ppi-tour-picker');
    // V1 set a min-height on the picker itself. CSS min-height beats max-height
    // and disables the intended inner scroll. Keep the picker unconstrained
    // except for its existing CSS max-height + overflow-y:auto.
    picker.style.removeProperty('min-height');
    if (view === 'picker') {
      // Reserve the previous editor's page height on the OUTER app container,
      // so hiding the graph does not clamp Nextcloud's scroll position.
      // The picker itself stays viewport-height-limited and internally scrolls.
      const appHeight = root.getBoundingClientRect().height;
      if (appHeight > 0) root.style.minHeight = Math.ceil(appHeight) + 'px';
    } else {
      // Restore natural height when leaving the picker.
      root.style.removeProperty('min-height');
    }
    for (const [name, id] of [['overview', 'ppi-tour-overview'], ['editor', 'ppi-tour-editor'], ['picker', 'ppi-tour-picker']]) {
      const element = byId(id);
      // Some Nextcloud themes override the browser's [hidden] rendering.
      // Explicitly toggle display as well to keep only one section visible.
      element.hidden = name !== view;
      element.style.display = name === view ? 'block' : 'none';
    }
    byId('ppi-tour-create').hidden = view !== 'overview';
    // The top-level navigation belongs to the overview, not to tour editing
    // or panorama selection. Match the existing Startseiten editor behavior.
    byId('ppi-overview-switch').hidden = view !== 'overview';
    // Do not call scrollIntoView for the picker: retain the user's viewport.
  }
  /* PPI TOUR AUTOSAVE STATUS POSITION V1 2026-11-24 */
  /* PPI TOUR AUTOSAVE TAB FIX V3 2026-11-24 */
  // A single status node. Place it directly in the appropriate tab header.
  // Test that the target is present and connected before moving the node.
  function ppiPlaceTourAutoStatus(step) {
    const status = ppiTourAutoStatus[0];
    if (!status) return;
    const panel = byId('ppi-step-' + step);
    if (!panel || panel.hidden) return;

    /* PPI HIGHLIGHT AUTOSAVE STATUS V3.1 */

    if (step === 'highlights') {

      const row=byId(
        'ppi-highlight-autosave-heading'
      );

      if(!row || !panel.contains(row))return;

      if(status.parentElement!==row ||
         status!==row.lastElementChild){

        row.append(status);
      }

    } else if (step === 'edit') {
      const add = byId('ppi-tour-add');
      const row = add?.parentElement;
      if (!row || !panel.contains(row) || !row.querySelector('h2')) return;
      if (status.parentElement !== row || status.nextElementSibling !== add) {
        row.insertBefore(status, add);
      }
    } else if (
      step === 'audio' || step === 'playback' ||
      step === 'design' ||
      step === 'share' ||
      step === 'highlights'
    ) {
      const heading = panel.querySelector(':scope > h2, :scope > .ppi-tour-autosave-heading-row > h2');
      if (!heading) return;
      let row = heading.parentElement;
      if (!row.classList.contains('ppi-tour-autosave-heading-row')) {
        const wrapper = document.createElement('div');
        wrapper.className = 'ppi-tour-autosave-heading-row';
        wrapper.style.cssText = 'display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;';
        heading.before(wrapper);
        wrapper.append(heading);
        row = wrapper;
      }
      if (status.parentElement !== row || status !== row.lastElementChild) {
        row.append(status);
      }
    } else return;
    status.style.marginInline = '0';
    status.style.marginLeft = 'auto';
    status.style.fontSize = '12px';
    status.style.whiteSpace = 'normal';
    status.style.textAlign = 'right';
    status.style.maxWidth = '100%';
  }
  /* PPI TOUR AUTOSAVE TAB VISIBILITY FIX V2 2026-11-24 */
  // The autosave node exists once. Move it to the panel that is ACTUALLY visible.
  // This also covers tab changes outside setSetupStep and delayed DOM updates.
  function ppiSyncTourAutoStatusToVisibleTab() {

    if(!ppiTourAutoStatus[0])return;

    for(const step of [
      'highlights',
      'audio',
      'playback',
      'design',
      'share',
      'edit'
    ]){

      const panel=byId('ppi-step-'+step);

      if(panel && !panel.hidden){

        ppiPlaceTourAutoStatus(step);

        return;
      }
    }
  }
  // React to any source of panel visibility changes without observing DOM children:
  // moving the status itself cannot trigger a feedback loop.
  const ppiTourStatusPanels = [
    'ppi-step-edit',
    'ppi-step-highlights',
    'ppi-step-playback',
    'ppi-step-design',
    'ppi-step-audio',
    'ppi-step-share'
  ]
    .map(byId).filter(Boolean);
  const ppiTourStatusVisibilityObserver = new MutationObserver(() => {
    ppiSyncTourAutoStatusToVisibleTab();
  });
  for (const panel of ppiTourStatusPanels) {
    ppiTourStatusVisibilityObserver.observe(panel, {
      attributes: true, attributeFilter: ['hidden']
    });
  }

  // PPI PLAYBACK V5B1

  // V5G - route IDs only. Never sort active.images.
  let routeIds=null, routeRows=[], routeDrag=null;
  const routeBox=document.createElement('details');
  routeBox.className='pv-route-box';
  routeBox.style.gridColumn='1 / -1';
  routeBox.hidden=true;
  const routeTitle=document.createElement('summary');
  const routeHint=document.createElement('p');
  const routeList=document.createElement('div');
  const routeReset=document.createElement('button');
  routeReset.type='button';
  routeReset.textContent='Reihenfolge zurücksetzen';
  routeBox.append(routeTitle,routeHint,routeList,routeReset);
  byId('pv-options').append(routeBox);
  byId('pv-route').textContent='Die Route kannst du weiter unten bearbeiten.';
  function routeAll(){
    return (active?.images||[]).map(x=>Number(x.id)).filter(i=>Number.isSafeInteger(i)&&i>0);
  }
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

  let exits=[];
  let transit=[5,false];
  const branch=document.createElement('details');
  branch.style.gridColumn='1 / -1';
  branch.hidden=true;
  byId('pv-options').append(branch);
  // V5G.6.3
  const orderMenu=byId('pv-order');
  orderMenu.querySelector('option[value="links"]').textContent='Automatischer Rundgang';
  const helpOrder=document.createElement('p');
  orderMenu.after(helpOrder);
  const routeNotice=document.createElement('p');
  routeNotice.hidden=true;
  routeNotice.setAttribute('role','status');
  routeNotice.style.cssText='border-inline-start:3px solid #0075b9;padding-inline-start:10px;overflow-wrap:anywhere';
  byId('pv-route').after(routeNotice);
  function explainOrder(){
    const images=active?.images||[];
    const title=images.find(x=>Number(x.id)===Number(active?.display?.startImageId))||images[0];
    const first=orderMenu.value==='route' && routeIds?.length>=2
      ?images.find(x=>Number(x.id)===Number(routeIds[0])):null;
    const show=byId('pv-enabled').checked && first && title && Number(first.id)!==Number(title.id);
    const label=x=>x.name||'Panorama '+x.id;
    const note=show?'ⓘ Die Tour beginnt mit „'+label(first)+'“. Auf der Startseite bleibt „'+label(title)+'“ als Titelbild sichtbar.':'';
    routeNotice.hidden=!show;
    if(routeNotice.textContent!==note)routeNotice.textContent=note;
    helpOrder.hidden=orderMenu.value!=='overview';
    helpOrder.textContent='Alle Panoramen laufen in der Reihenfolge der Übersicht.';
    byId('pv-route').textContent='Du bestimmst unten die Reihenfolge und kannst Bilder überspringen.';
    byId('pv-links').textContent='Die Tour folgt deinen Wechselpunkten. Unten siehst du den Weg und kannst Ausgänge bevorzugen.';
  }
  const narrowWalk=matchMedia('(max-width:620px)');
  narrowWalk.addEventListener('change',()=>{
    if(!branch.hidden && branch.open && !byId('ppi-step-playback').hidden)showBranches();
  });
  function showBranches(){
    explainOrder();
    branch.hidden=orderMenu.value!=='links';
    if(branch.hidden || !active)return;
    const repeat=byId('pv-repeat').checked;
    const {path,edges,visited,loop}=linkPlan(active,exits,repeat);
    const names=new Map(active.images.map(x=>[Number(x.id),x.name||'Panorama '+x.id]));
    const prefs=new Map(exits);
    const mobile=narrowWalk.matches;
    const steps=loop?path.concat(path[0]):path;
    const unique=[...new Set(path)];
    const lastNew=path.indexOf(unique[unique.length-1]);
    branch.replaceChildren();
    branch.open=true;
    function put(parent,tag,txt='',css=''){
      const el=document.createElement(tag);
      el.style.cssText='min-width:0;overflow-wrap:anywhere;'+css;
      el.textContent=txt;
      parent.append(el);
      return el;
    }
    function photo(parent,id){
      const pic=put(parent,'img','','width:76px;height:38px;object-fit:cover;border-radius:6px;flex:none');
      pic.alt='';
      pic.loading='lazy';
      pic.src=previewUrl(id,160,80);
    }
    put(branch,'summary','Automatischer Rundgang · '+visited+' von '+names.size+' Panoramen');
    put(branch,'p','Die Tour sucht den kürzesten Weg zu einem noch nicht gezeigten Bild. Bei gleich kurzen Wegen entscheidet dein bevorzugter Ausgang.');
    if(path.length<2){
      put(branch,'p','Am Start fehlt ein Wechselpunkt zu einem anderen Panorama. Die automatische Tour bleibt inaktiv.');
    }
    const box=put(branch,'div','','display:flex;gap:6px;padding:8px 0;'+
      (mobile?'flex-direction:column;max-height:360px;overflow-y:auto':'flex-wrap:wrap;max-height:350px;overflow-y:auto'));
    box.setAttribute('aria-label','Reihenfolge der Wiedergabe');
    box.setAttribute('role','list');
    steps.forEach((id,i)=>{
      const restart=i===path.length;
      const title=!i?'Start':restart?'Neustart':i>lastNew?'Rückweg':path.indexOf(id)<i?'Durchgang':'Station';
      const cell=put(box,'div','','display:flex;align-items:center;gap:5px;'+(mobile?'':'flex:1 0 145px;max-width:190px'));
      cell.setAttribute('role','listitem');
      put(cell,'b',restart?'↻':i?(mobile?'↓':'→'):'▶','color:var(--color-primary-element);width:18px;text-align:center');
      const card=put(cell,'div','','display:flex;align-items:center;gap:6px;flex:1;padding:8px;border-radius:9px;border:1px solid '+(i&&!restart?'var(--color-border)':'#0075B9')+';'+(mobile?'':'flex-direction:column;text-align:center'));
      photo(card,id);
      const info=put(card,'div');
      put(info,'strong',(restart?'':(i+1)+' · ')+title,'display:block;font-size:13px;color:var(--color-primary-element)');
      const name=put(info,'div',names.get(id),'font-size:13px;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;overflow:hidden');
      name.title=names.get(id);
    });
    const status=put(branch,'p',path.length+' Stationen'+(loop?' · Zurück zum Start':repeat && path.length>1?' · Kein Rückweg zum Start. Die Tour endet hier.':' · Keine Wiederholung'));
    status.setAttribute('aria-live','polite');
    const missed=[...names.keys()].filter(i=>!unique.includes(i));
    if(missed.length)put(branch,'p','Bei dieser Auswahl ausgelassen: '+missed.map(i=>names.get(i)).join(', '));
    // V5G.6.4
    const stops=path.flatMap((id,i)=>path.indexOf(id)<i?[i+1]:[]);
    const panel=put(branch,'div','','margin:12px 0;padding:12px;border:1px solid var(--color-border);border-radius:10px');
    put(panel,'strong','Durchgangsstationen');
    put(panel,'p',stops.length?'Gilt für Station '+stops.join(', ')+'. Bereits besuchte Panoramen werden nur kurz gezeigt.':'Aktuell wird kein Panorama zweimal besucht.');
    const line=put(panel,'div','','display:flex;align-items:center;gap:12px');
    const caption=put(line,'label','Anzeigedauer','flex:1');
    const value=put(line,'output',transit[0]+' s');
    value.id='pv-transit-value';
    const slider=put(panel,'input','','width:100%');
    slider.type='range';
    slider.min='3';
    slider.max='30';
    slider.step='1';
    slider.id='pv-transit';
    slider.dataset.unit=' s';
    slider.value=String(transit[0]);
    caption.htmlFor=slider.id;
    slider.oninput=slider.onchange=()=>{
      transit[0]=Number(slider.value);
      value.textContent=slider.value+' s';
    };
    const label=put(panel,'label','Highlights erneut anzeigen');
    label.className='pv-line';
    const toggle=put(label,'input');
    toggle.type='checkbox';
    toggle.setAttribute('role','switch');
    toggle.checked=transit[1];
    toggle.oninput=toggle.onchange=()=>{transit[1]=toggle.checked;};
    put(panel,'p','Ohne Startzoom und Countdown. Eine laufende Beschreibung darf zu Ende angezeigt werden. Der Neustart bleibt eine vollständige Station.');
    put(branch,'strong','Welchen Ausgang bevorzugst du?','display:block;margin-top:16px');
    put(branch,'p','Automatisch bevorzugt bei Gleichstand Ziele mit weiteren Ausgängen. Danach zählt die Reihenfolge der Übersicht.');
    for(const id of unique.concat(missed)){
      const list=edges.get(id);
      if(list.length<2)continue;
      const fav=prefs.get(id);
      const section=put(branch,'div','','padding:12px 0;border-top:1px solid var(--color-border)');
      const head=put(section,'div','','display:flex;align-items:center;gap:9px;margin-bottom:6px');
      photo(head,id);
      put(head,'strong','Von '+names.get(id));
      const label=put(section,'label','Bevorzugt nach','display:block;font-size:13px');
      if(!path.includes(id))put(section,'p','Dieses Panorama kommt im aktuellen Rundgang nicht vor.');
      path.forEach((here,i)=>{
        if(here!==id)return;
        const dest=steps[i+1];
        const away=fav && fav!==dest;
        const line=put(section,'div','','margin-top:8px;border-left:3px solid '+(!dest?'#84929b':away?'#d18a20':'#23865c')+';padding:3px 9px');
        put(line,'strong','Station '+(i+1)+(dest?' → '+names.get(dest):' · Tourende'));
        let why;
        if(!dest)why=path.length<2?'Kein Start möglich.':repeat?'Kein Rückweg zum Start vorhanden.':'Wiederholung ist ausgeschaltet.';
        else if(i>=lastNew)why='Rückweg zum Start über die kürzeste Verbindung.';
        else if(path.indexOf(dest)<i)why='Durchgang auf dem Weg zu einem neuen Panorama.';
        else if(!fav)why='Automatisch ausgewählt.';
        else if(!away)why='Deine Auswahl wird verwendet.';
        else why=names.get(fav)+' wurde schon gezeigt. '+names.get(dest)+' ist noch neu.';
        put(line,'p',why);
      });
      const select=document.createElement('select');
      select.add(new Option('Automatisch',''));
      for(const dest of names.keys())if(list.includes(dest))select.add(new Option(names.get(dest),String(dest)));
      select.value=String(new Map(exits).get(id)||'');
      select.onchange=()=>{
        exits=exits.filter(pair=>pair[0]!==id);
        if(select.value)exits.push([id,Number(select.value)]);
        const key='pv-exit-'+id;
        showBranches();
        byId(key)?.focus({preventScroll:true});
        pvChange();
      };
      select.id='pv-exit-'+id;
      label.append(select);
    }
  }
  byId('pv-repeat').addEventListener('change',showBranches);
  function routeSync(){
    const graph=linkPlan(active,[],false).edges;
    exits=exits.filter(([a,b])=>graph.get(a)?.includes(b));
    const all=routeAll();
    const selected=byId('pv-order').value==='route';
    if(routeIds){
      routeIds=routeIds.filter(id=>all.includes(id));
      if(routeIds.length<2){
        routeIds=null;
        if(selected){
          byId('pv-enabled').checked=false;
          byId('pv-order').value='overview';
        }
      }
    }
    const option=byId('pv-order').querySelector('option[value="route"]');
    option.disabled=all.length<2;
    if(all.length<2 && byId('pv-order').value==='route')byId('pv-order').value='overview';
    if(!routeIds && byId('pv-order').value==='route')routeIds=all.slice();
    routeRows=routeRows.filter(id=>all.includes(id));
    for(const id of all)if(!routeRows.includes(id))routeRows.push(id);
  }
  function routeUpdate(ids,focus){
    routeIds=ids;
    routeDraw();
    pvChange();
    if(focus)byId(focus)?.focus({preventScroll:true});
  }
  function routeMove(id,to){
    const from=routeRows.indexOf(id);
    if(from<0 || to<0 || to>=routeRows.length || from===to)return;
    routeRows.splice(from,1);
    routeRows.splice(to,0,id);
    routeUpdate(routeRows.filter(i=>routeIds.includes(i)),
      'pv-move-'+id+'-'+(to===0?1:to===routeRows.length-1?-1:Math.sign(to-from)));
  }
  // V5G.4
  routeReset.style.marginTop='14px';
  const compactRoute=matchMedia('(max-width:620px)');
  const mouseRoute=matchMedia('(any-hover:hover) and (any-pointer:fine)');
  for(const media of [compactRoute,mouseRoute]){
    media.addEventListener('change',()=>{
      if(active && !routeBox.hidden && !byId('ppi-step-playback').hidden)routeDraw();
    });
  }
  function routeDraw(){
    routeDrag=null;
    routeList.replaceChildren();
    showBranches();
    routeBox.hidden=byId('pv-order').value!=='route' || !routeIds;
    if(routeBox.hidden)return;
    routeTitle.textContent='Individuelle Tourenroute · '+routeIds.length+' von '+routeRows.length+' aktiv';
    routeHint.textContent='Ziehe die Panoramen oder nutze die Pfeile. Mindestens zwei bleiben aktiv. Die Panorama-Übersicht bleibt unverändert.';
    routeRows.forEach((id,pos)=>{
      const item=active.images.find(x=>Number(x.id)===id);
      const n=routeIds.indexOf(id);
      const title=String(item.name||'Panorama '+id);
      const row=document.createElement('div');
      const small=compactRoute.matches;
      const drag=mouseRoute.matches;
      row.style.cssText='display:grid;align-items:center;column-gap:6px;row-gap:2px;padding:7px 0;border-top:1px solid var(--color-border)';
      row.style.gridTemplateColumns=(drag?'12px ':'')+(small
        ?'20px clamp(48px,16vw,72px) minmax(0,1fr) 44px'
        :'22px 100px minmax(0,1fr) auto 44px');
      row.draggable=drag;
      if(drag){
        const grip=document.createElement('span');
        grip.setAttribute('aria-hidden','true');
        grip.style.cssText='width:12px;height:18px;background:radial-gradient(circle,currentColor 1.4px,transparent 1.6px) 0 0/6px 6px;opacity:.55';
        row.style.cursor='grab';
        row.append(grip);
      }
      const idx=document.createElement('strong');
      idx.textContent=n<0?'–':String(n+1);
      idx.style.cssText='width:22px;text-align:center;color:var(--color-primary-element)';
      const pic=document.createElement('img');
      pic.alt='';
      pic.loading='lazy';
      pic.draggable=false;
      pic.style.cssText='width:clamp(58px,16vw,100px);height:auto;aspect-ratio:2;object-fit:cover;border-radius:6px;opacity:'+(n<0?'.5':'1');
      pic.style.width='100%';
      pic.src=previewUrl(id,200,100);
      const text=document.createElement('div');
      text.style.cssText='flex:1 1 98px;overflow-wrap:anywhere;min-width:0';
      const name=document.createElement('div');
      name.textContent=title;
      name.title=title;
      name.style.cssText='display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;overflow:hidden;overflow-wrap:anywhere;line-height:1.35;max-height:2.7em';
      if(n<0)name.style.opacity='.65';
      text.append(name);
      const sub=document.createElement('small');
      sub.style.display='block';
      sub.textContent=n<0?'Übersprungen':n===0?'Startpanorama':'Station '+(n+1);
      if(n===0){
        sub.style.color='#0075B9';
        sub.style.fontWeight='600';
      }
      text.append(sub);
      const group=document.createElement('div');
      group.style.cssText='display:flex;gap:5px;align-items:center;margin-left:auto';
      for(const d of [-1,1]){
        const btn=document.createElement('button');
        btn.type='button';
        btn.id='pv-move-'+id+'-'+d;
        btn.textContent=d<0?'↑':'↓';
        btn.style.cssText='font-size:19px;width:44px;height:44px;min-width:44px;min-height:44px;box-sizing:border-box;padding:0;margin:0';
        btn.title=title+(d<0?' nach oben':' nach unten');
        btn.setAttribute('aria-label',btn.title);
        btn.disabled=pos+d<0 || pos+d>=routeRows.length;
        btn.onclick=()=>routeMove(id,pos+d);
        group.append(btn);
      }
      const hit=document.createElement('label');
      hit.style.cssText='display:flex;align-items:center;justify-content:center;width:44px;height:44px;margin:0;padding:0;cursor:pointer';
      const toggle=document.createElement('input');
      toggle.type='checkbox';
      toggle.id='pv-use-'+id;
      toggle.checked=n>=0;
      toggle.setAttribute('role','switch');
      toggle.setAttribute('aria-label',title+' in der Tour');
      toggle.disabled=n>=0 && routeIds.length<=2;
      if(toggle.disabled)hit.style.opacity='.65';
      toggle.onchange=event=>{
        event.stopPropagation();
        routeUpdate(routeRows.filter(i=>i===id?toggle.checked:routeIds.includes(i)),toggle.id);
      };
      toggle.oninput=event=>event.stopPropagation();
      hit.append(toggle);
      if(small){
        group.style.gridColumn='1 / -1';
        group.style.gridRow='2';
        group.style.justifySelf='end';
      }
      row.append(idx,pic,text,group,hit);
      row.ondragstart=ev=>{
        routeDrag=id;
        ev.dataTransfer.setData('text/plain',String(id));
        ev.dataTransfer.effectAllowed='move';
      };
      row.ondragover=ev=>{
        if(routeDrag===null)return;
        ev.preventDefault();
        row.style.boxShadow='inset 0 2px #0075b9';
      };
      row.ondragleave=()=>{row.style.boxShadow='';};
      row.ondragend=()=>{routeDrag=null;row.style.boxShadow='';};
      row.ondrop=ev=>{
        ev.preventDefault();
        row.style.boxShadow='';
        if(routeDrag!==null)routeMove(routeDrag,pos);
        routeDrag=null;
      };
      routeList.append(row);
    });
  }
  routeReset.onclick=()=>{
    routeRows=routeAll();
    routeUpdate(routeRows.filter(i=>routeIds.includes(i)));
  };
  byId('pv-order').addEventListener('change',()=>{
    routeSync();
    routeBox.open=true;
    routeDraw();
  });

  // V5G.12 - interactive playback guide
  const pvGuide=(()=>{
    const host=document.createElement('div');
    host.id='pv-playback-guide';
    host.hidden=true;

    const panel=byId('ppi-step-playback');
    const editor=byId('ppi-tour-editor');
    const box=host.attachShadow({mode:'open'});

    const css=`
      *{box-sizing:border-box}
      :host{
        display:block;
        color:var(--color-main-text,#202b31);
        font:14px/1.5 system-ui,sans-serif;
        margin:16px 0 2px;
      }
      :host([hidden]){display:none!important}
      h2{font-size:16px;margin:0 0 6px}
      p{margin:0 0 16px}
      .scene{
        position:relative;
        height:160px;
        overflow:hidden;
        isolation:isolate;
        border-radius:10px;
        background:linear-gradient(
          #95c7ec,#f9dfae 58%,
          #83bdc6 58%,#216586
        );
      }
      .view{
        position:absolute;
        width:100%;
        height:100%;
      }
      .bar{
        display:flex;
        align-items:center;
        position:absolute;
        left:50%;
        transform:translateX(-50%);
        bottom:17px;
        border-radius:30px;
        background:linear-gradient(155deg,#254359bb,#061522c9);
        box-shadow:inset 0 0 0 1px #fff5,0 6px 14px #07202d50;
        backdrop-filter:blur(12px);
        -webkit-backdrop-filter:blur(12px);
        padding:4px 8px 7px;
        gap:1px;
        color:white;
      }
      button{
        cursor:pointer;
        background:none;
        color:inherit;
        font:inherit;
        border:0;
        padding:0;
      }
      .bar button{
        height:40px;
        min-width:40px;
        border-radius:22px;
        display:grid;
        place-items:center;
      }
      .bar button:hover,
      .bar button:focus-visible{
        background:#ffffff33;
      }
      .bar svg{
        width:18px;
        fill:currentColor;
      }
      #pos{
        font-size:12px;
        font-weight:600;
        white-space:nowrap;
        padding:0 7px;
        border-radius:0;
        border-left:1px solid #fff6;
        height:21px;
      }
      .ring{
        display:grid;
        place-items:center;
        width:34px;
        height:34px;
        border-radius:50%;
        border:3px solid #36d6b0;
        font:bold 17px system-ui;
      }
      .blue{border-color:#36b9ff}
      .track{
        position:absolute;
        bottom:4px;
        left:19px;
        width:calc(100% - 38px);
        height:3px;
        background:#ffffff55;
        border-radius:5px;
      }
      .track i{
        display:block;
        height:100%;
        background:#48bcff;
        border-radius:5px;
        transition:width 350ms ease;
      }
      .tag{
        position:absolute;
        top:10px;
        left:12px;
        border-radius:20px;
        padding:3px 10px;
        color:#184663;
        background:#ffffffbf;
        font-size:11px;
        font-weight:600;
      }
      aside{
        background:#eff7fc;
        border-radius:9px;
        padding:11px 14px;
        margin:10px 0 16px;
        color:#174e6d;
        min-height:84px;
      }
      .legend{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:14px 22px;
      }
      .legend div{
        display:flex;
        gap:10px;
        align-items:flex-start;
      }
      .legend span{font-size:13px}
      .legend b{
        display:block;
        margin-bottom:2px;
      }
      .icon{
        flex:none;
        display:grid;
        place-items:center;
        width:44px;
        height:36px;
        color:#14516e;
        background:#ecf5fa;
        border-radius:9px;
        font-weight:700;
        font-size:13px;
      }
      .icon.r{background:#233e51}
      .r .ring{
        color:white;
        width:26px;
        height:26px;
        font-size:13px;
        border-width:2px;
      }
      .icon svg{
        width:17px;
        fill:currentColor;
      }
      .example-track{
        width:29px;
        height:4px;
        border-radius:6px;
        background:linear-gradient(
          90deg,#0075b9 60%,#c6dae3 60%
        );
      }
      footer{
        margin-top:17px;
        border-top:1px solid #dde5e8;
        padding-top:12px;
        font-size:12px;
      }
      #demo{
        font-weight:650;
        color:#006aa5;
        margin-top:8px;
        min-height:30px;
        text-align:left;
      }
      #demo:hover{text-decoration:underline}
      button:focus-visible{
        outline:3px solid #ffab20;
        outline-offset:2px;
      }
      .bar button:focus-visible{outline-offset:0}
      #info{line-height:1.45}
      #digit{
        border:0;
      }
      #digit span{
        display:grid;
        place-items:center;
        width:28px;
        height:28px;
        border-radius:50%;
        background:#1d3545;
        color:white;
        font-size:17px;
      }
      @media(max-width:570px){
        .legend{grid-template-columns:1fr}
        .scene{height:140px}
        .bar{padding-inline:5px}
        .bar button{min-width:35px}
        #pos{padding-inline:4px;font-size:11px}
      }
      @media(max-width:430px){
        aside{min-height:120px}
      }
      @media(prefers-reduced-motion:reduce){
        .track i{transition:none}
      }
    `;

    box.innerHTML=`
      <section id="help">

        <h2>So funktioniert die automatische Tour</h2>

        <p>
          Die Tour führt deine Besucher von Panorama zu Panorama.
          Du legst die Route fest und entscheidest, wann das Bild
          wechselt – nach einer bestimmten Zeit, einer Drehung oder
          dem letzten Highlight. Drehung und Highlights lassen sich
          auch kombinieren.
        </p>

        <div class="scene">

          <svg class="view"
               viewBox="0 0 760 160"
               preserveAspectRatio="xMidYMid slice"
               aria-hidden="true">

            <defs>
              <linearGradient id="ridge" x2="0" y2="1">
                <stop stop-color="#4f8498"/>
                <stop offset="1" stop-color="#214f65"/>
              </linearGradient>

              <g id="tree">
                <path d="M0 0l-6 13h3l-6 10h4l-6 12h22L5 23h4L3 13h3Z"/>
                <path d="M-1 35h2v5h-2z"/>
              </g>
            </defs>

            <circle cx="465" cy="48" r="20" fill="#fff9dc"/>

            <path fill="#90aeb7"
              d="M0 88L113 27 171 51 214 36 324 75
                 366 60 458 82 531 41 558 50 640 15 760 66V96H0Z"/>

            <path fill="url(#ridge)"
              d="M0 23Q87 44 179 66T373 94H0Z
                 M760 27Q676 44 590 68T425 94H760Z"/>

            <path
              d="M0 93H760M415 98h90m-62 5h47m-37 6h20
                 m-86 10h115m-100 10h95m-250-26h57
                 m-112 18h89m275-13h60"
              stroke="#fff4cc"
              stroke-opacity=".6"
              stroke-width="2"/>

            <g fill="#17465a">
              <path d="M0 75Q130 90 255 148L310 160H0Z
                       M760 61Q641 76 536 139L490 160H760Z"/>
              <g id="forest"></g>
            </g>

            <path d="M327 36q5-4 9 2 4-6 10-4m-37 16q4-3 7 1 4-4 7-3"
              stroke="#39586c" fill="none" stroke-width="1.6"/>
          </svg>

          <span class="tag">Beispiel · Seerundgang</span>

          <div class="bar"
               role="group"
               aria-label="Wiedergabe ausprobieren">

            <button type="button" id="prev"
              title="Zurück"
              aria-label="Vorheriges Panorama"></button>

            <button type="button" id="play"
              aria-label="Abspielen"></button>

            <button type="button" id="next"
              title="Weiter"
              aria-label="Nächstes Panorama"></button>

            <button type="button" id="pos"
              aria-label="Position erklären">Pano 2/4</button>

            <button type="button" id="counter"
              aria-label="Ring erklären">
              <span class="ring" id="digit">
                <span id="number">3</span>
              </span>
            </button>

            <div class="track">
              <i id="fill"></i>
            </div>

          </div>
        </div>

        <aside>
          <div id="info" aria-live="polite">
            Drücke auf ▶, um den Ablauf zu testen.
            Mit den Pfeilen wechselst du das Panorama.
            Tippe auf die Zahl im Ring, um ihre Bedeutung zu sehen.
          </div>

          <button type="button" id="demo">
            Blauen Countdown ausprobieren
          </button>
        </aside>

        <div class="legend">

          <div>
            <strong class="icon" id="arrows"></strong>
            <span>
              <b>Zurück und weiter</b>
              Zum vorherigen oder nächsten Panorama der Route wechseln.
            </span>
          </div>

          <div>
            <strong class="icon" id="playicons"></strong>
            <span>
              <b>Start und Pause</b>
              Die Tour anhalten oder fortsetzen.
              Pause stoppt auch den Countdown.
            </span>
          </div>

          <div>
            <strong class="icon">2/4</strong>
            <span>
              <b>Position in der Tour</b>
              Du bist beim zweiten von vier Panoramen.
            </span>
          </div>

          <div>
            <strong class="icon">
              <i class="example-track"></i>
            </strong>
            <span>
              <b>Fortschrittsbalken</b>
              Zeigt, wie weit die Wiedergabe im aktuellen Panorama ist.
            </span>
          </div>

          <div>
            <strong class="icon r">
              <i class="ring">3</i>
            </strong>
            <span>
              <b>Türkis · Offene Highlights</b>
              Noch drei Highlights sind offen.
              Nach jedem abgeschlossenen Highlight sinkt die Zahl um eins.
            </span>
          </div>

          <div>
            <strong class="icon r">
              <i class="ring blue">5</i>
            </strong>
            <span>
              <b>Blau · Sekunden bis zum Wechsel</b>
              Bei 0 beginnt der Wechsel.
              Drücke auf Pause, wenn du länger bleiben möchtest.
            </span>
          </div>

        </div>

        <footer>
          Die Vorschau zeigt „Alle Highlights“ mit aktiviertem Countdown.
          Das Beispiel ändert keine Einstellungen.
        </footer>

      </section>
    `;

    try{
      const sheet=new CSSStyleSheet();
      sheet.replaceSync(css);
      box.adoptedStyleSheets=[sheet];
    }catch(e){
      const style=document.createElement('style');
      style.textContent=css;
      box.prepend(style);
    }

    byId('pv-options').before(host);

    box.addEventListener('click',ev=>{
      ev.stopPropagation();
    });

    box.addEventListener('keydown',ev=>{
      if(ev.key==='Enter'||ev.key===' '){
        ev.stopPropagation();
      }
    });

    const get=id=>box.getElementById(id);

    for(let i=0;i<60;i++){

      const x=i*4.4;
      const h=23+20*Math.sin(i*12.7);
      const y=80+x*x*.00095;

      for(const side of [0,1]){

        const tree=document.createElementNS(
          'http://www.w3.org/2000/svg','use'
        );

        tree.setAttribute('href','#tree');

        tree.setAttribute(
          'transform',
          'translate('+(side?760-x:x)+' '+(y-h)+') scale('+h/35+')'
        );

        get('forest').append(tree);
      }
    }

    const paths={
      prev:'M5 5h2v14H5z M19 5v14L8 12z',
      next:'M17 5h2v14h-2z M5 5l11 7-11 7z',
      play:'M6 3.5L20 12 6 20.5Z',
      pause:'M5 4h5v16H5z M14 4h5v16h-5z'
    };

    function icon(k){
      return '<svg viewBox="0 0 24 24" aria-hidden="true">'+
        '<path d="'+paths[k]+'"/></svg>';
    }

    for(const k of ['prev','next']){
      get(k).innerHTML=icon(k);
    }

    for(const [k,a,b] of [
      ['arrows','prev','next'],
      ['playicons','play','pause']
    ]){
      get(k).style.display='flex';
      get(k).style.justifyContent='center';
      get(k).innerHTML=icon(a)+icon(b);
    }

    let pano=2;
    let t=0;
    let run=false;
    let timer=null;

    const initial=get('info').textContent.trim();

    function reset(step){
      pano=(pano+step+3)%4+1;
      t=0;
    }

    function draw(text){

      const blue=t>=7;

      const n=blue
        ? 12-t
        : 3-Math.floor(t/2);

      const part=blue?n/5:n/3;

      get('pos').textContent='Pano '+pano+'/4';

      get('number').textContent=String(n);

      get('digit').style.background=
        'conic-gradient('+
        (blue?'#36b9ff':'#36d6b0')+
        ' '+part*100+'%,#ffffff38 0)';

      get('counter').setAttribute(
        'aria-label',
        (blue?'Sekunden bis zum Wechsel ':'Offene Highlights ')+n
      );

      get('fill').style.width=
        Math.min(100,t/6*100)+'%';

      get('play').innerHTML=icon(run?'pause':'play');

      get('play').setAttribute(
        'aria-label',
        run?'Pausieren':'Abspielen'
      );

      if(text!==undefined){

        const message=text||(
          blue
            ? 'Der blaue Ring zählt die Sekunden bis zum nächsten Panorama. Mit Pause kannst du den Wechsel anhalten.'
            : n
              ? 'Der türkise Ring zählt die offenen Highlights in diesem Panorama. Im Beispiel wird alle zwei Sekunden eines abgeschlossen.'
              : 'Alle Highlights sind erledigt. Gleich beginnt der Countdown.'
        );

        if(get('info').textContent!==message){
          get('info').textContent=message;
        }
      }
    }

    function shown(){
      return !host.hidden &&
        !panel.hidden &&
        !editor.hidden &&
        !document.hidden &&
        !byId('pv-enabled').checked &&
        host.isConnected;
    }

    function schedule(){

      clearInterval(timer);
      timer=null;

      if(run){

        timer=setInterval(()=>{

          if(!shown()){
            stop();
            return;
          }

          if(++t>=12){
            reset(1);
          }

          draw('');

        },1000);
      }
    }

    get('play').onclick=()=>{

      run=!run;

      draw(
        run?'':
        'Die Tour ist angehalten. Mit ▶ setzt du sie an dieser Stelle fort.'
      );

      schedule();
    };

    get('prev').onclick=()=>{

      reset(-1);

      draw(
        'Vorheriges Panorama der Route. Die Zählung beginnt von vorn.'
      );

      schedule();
    };

    get('next').onclick=()=>{

      reset(1);

      draw(
        'Nächstes Panorama der Route. Die Zählung beginnt von vorn.'
      );

      schedule();
    };

    get('pos').onclick=()=>{

      draw(
        'Panorama '+pano+
        ' von 4. Diese Zahl ändert sich erst beim Panoramawechsel.'
      );
    };

    get('counter').onclick=()=>draw('');

    get('demo').onclick=()=>{

      t=7;
      run=true;

      draw('');
      schedule();
    };

    function stop(){

      clearInterval(timer);

      timer=null;
      run=false;
      t=0;
      pano=2;

      draw(initial);
    }

    function sync(){

      host.hidden=byId('pv-enabled').checked;

      host.style.display=host.hidden?'none':'block';

      if(!shown())stop();
    }

    const observer=new MutationObserver(sync);

    for(const node of [editor,panel]){

      observer.observe(node,{
        attributes:true,
        attributeFilter:['hidden']
      });
    }

    document.addEventListener('visibilitychange',sync);
    window.addEventListener('pagehide',stop);

    stop();

    return {sync,stop};

  })();

  function ppiPlaybackRefresh(){
    explainOrder();

    const field=key=>byId('pv-'+key);
    const mode=field('mode').value;

    field('options').hidden=!field('enabled').checked;
    pvGuide.sync();

    field('angle-row').hidden=
      mode!=='angle' && mode!=='both';

    field('time-row').hidden=mode!=='time';
    pvHiddenBox.hidden=mode!=='highlights' && mode!=='both';

    field('resume').hidden=!field('pause').checked;

    field('seconds-row').hidden=!field('count').checked;

    field('route').hidden=field('order').value!=='route';

    field('links').hidden=field('order').value!=='links';

    field('hint').textContent={
      both:'Wechsel, sobald der Drehwinkel erreicht ist und alle Highlights gezeigt wurden.',
      angle:'Nur die automatische Drehung zählt.',
      time:'Die Anzeigedauer beginnt nach dem Startzoom.',
      highlights:'Wechsel nach dem letzten Highlight.'
    }[mode];

    for(const input of byId('pv-options').querySelectorAll('input[type=range]')){

      const value=input.value+input.dataset.unit;

      byId(input.id+'-value').textContent=value;

      input.setAttribute('aria-valuetext',value);
    }
  }



  /* PPI PLAYBACK PERSISTENCE V5C3 */

  const pvHiddenBox=document.createElement('div');
  pvHiddenBox.hidden=true;
  const pvHiddenLabel=document.createElement('label');
  pvHiddenLabel.className='pv-line';
  pvHiddenLabel.textContent='Unsichtbare Kameraziele berücksichtigen';
  const pvHiddenInput=document.createElement('input');
  pvHiddenInput.type='checkbox';
  pvHiddenInput.id='pv-hiddenTargets';
  pvHiddenInput.setAttribute('role','switch');
  pvHiddenInput.setAttribute('aria-describedby','pv-hidden-help');
  pvHiddenLabel.append(pvHiddenInput);
  const pvHiddenHelp=document.createElement('p');
  pvHiddenHelp.id='pv-hidden-help';
  pvHiddenHelp.textContent='Ausgeblendete Highlights zählen mit, wenn Kamera aktiv ist. Sind beide Haken aus, wird das Highlight übersprungen.';
  pvHiddenBox.append(pvHiddenLabel,pvHiddenHelp);
  byId('pv-hint').after(pvHiddenBox);

  const pvKeys=[
    'hiddenTargets',
    'enabled',
    'start',
    'order',
    'repeat',
    'mode',
    'angle',
    'time',
    'pause',
    'delay',
    'count',
    'seconds',
    'read'
  ];

  function pvValues(){

    const v={};

    for(const k of pvKeys){

      const el=byId('pv-'+k);

      v[k]=el.type==='checkbox'
        ? el.checked
        : el.type==='range'
          ? Number(el.value)
          : el.value;
    }

    if(routeIds)v.route=routeIds.slice();
    if(v.order==='links' || active?.playback?.transit || transit[0]!==5 || transit[1])v.transit=transit.slice();
    if(exits.length || v.order==='links')v.exits=exits.slice();
    return v;
  }

  let pvLast='';
  let pvTimer=null;
  let pvJob=null;

  function pvDirty(){

    return Boolean(
      active &&
      pvLast &&
      JSON.stringify(pvValues())!==pvLast
    );
  }

  async function pvWrite(session){

    while(ppiTourAutoBusy || ppiTourAutoManual){

      await new Promise(
        resolve=>setTimeout(resolve,40)
      );

      if(active!==session)return false;
    }

    if(active!==session)return false;

    if(!pvDirty())return true;

    ppiTourAutoBusy=true;

    try{

      const data=pvValues();

      ppiTourAutoMessage(
        'Wiedergabe wird gespeichert …'
      );

      const result=await request(
        api+'/'+encodeURIComponent(session.id),
        'POST',
        {
          name:'',
          playbackOnly:'1',
          playback:JSON.stringify(data)
        }
      );

      if(active!==session)return false;

      const saved=result.tour.playback;

      if(
        !saved ||
        JSON.stringify(saved.transit)!==JSON.stringify(data.transit) ||
        JSON.stringify(saved.exits)!==JSON.stringify(data.exits) ||
        JSON.stringify(saved.route)!==JSON.stringify(data.route) || pvKeys.some(k=>saved[k]!==data[k])
      ){
        throw new Error(
          'Wiedergabe nicht vollständig bestätigt.'
        );
      }

      session.playback=clone(saved);

      pvLast=JSON.stringify(data);

      ppiTourAutoMessage(
        pvDirty()
          ? 'Neuere Änderungen vorhanden.'
          : 'Gespeichert ✓'
      );

      return true;

    }catch(error){

      if(active===session){

        ppiTourAutoMessage(
          'Nicht gespeichert: '+error.message,
          true
        );
      }

      return false;

    }finally{

      ppiTourAutoBusy=false;

      if(active===session && !ppiTourAutoFailed){
        ppiTourAutoSchedule();
      }
    }
  }

  async function pvSave(){

    const session=active;

    if(!session)return false;

    do{

      clearTimeout(pvTimer);

      if(!pvJob){

        pvJob=pvWrite(session).finally(()=>{
          pvJob=null;
        });
      }

      if(!await pvJob || active!==session){
        return false;
      }

    }while(pvDirty());

    if(
      !ppiTourAutoBusy &&
      !ppiTourAutoFailed &&
      !ppiTourConflictedSessions.has(session) &&
      ppiTourAutoSignature(ppiTourAutoValues())
        ===ppiTourAutoLast
    ){
      ppiTourAutoMessage('Gespeichert ✓');
    }

    return true;
  }

  function pvChange(){

    if(!active)return;

    clearTimeout(pvTimer);

    if(pvDirty() || pvJob){

      ppiTourAutoMessage(
        'Wiedergabe geändert …'
      );

      pvTimer=setTimeout(pvSave,500);

    }else if(
      !ppiTourAutoFailed &&
      !ppiTourAutoBusy &&
      !ppiTourConflictedSessions.has(active) &&
      ppiTourAutoSignature(ppiTourAutoValues())
        ===ppiTourAutoLast
    ){

      ppiTourAutoMessage('Gespeichert ✓');
    }
  }

  for(const name of ['change','input']){

    byId('ppi-step-playback')
      .addEventListener(name,pvChange);
  }

  byId('ppi-playback-save')
    .addEventListener('click',pvSave);

  root.addEventListener('click',async event=>{

    const button=event.target.closest(
      '.ppi-setup-tab,#ppi-tour-back'
    );

    if(
      !button ||
      byId('ppi-step-playback').hidden ||
      !(pvDirty() || pvJob)
    )return;

    event.preventDefault();

    event.stopImmediatePropagation();

    const session=active;

    const ok=await pvSave();

    if(
      active!==session ||
      byId('ppi-step-playback').hidden
    )return;

    if(ok){

      button.click();

    }else if(
      button.id==='ppi-tour-back' &&
      confirm(
        'Speichern fehlgeschlagen. '+
        'Ungespeicherte Eingaben verwerfen '+
        'und zur Übersicht wechseln?'
      )
    ){

      clearTimeout(pvTimer);

      pvLast='';

      button.click();
    }

  },true);

  window.addEventListener('beforeunload',event=>{

    if(pvDirty() || pvJob){

      event.preventDefault();

      event.returnValue='';
    }
  });

  /* END PPI PLAYBACK PERSISTENCE V5C3 */

  function ppiPlaybackReset(){
    pvGuide.stop();

    const panel=byId('ppi-step-playback');

    for(const el of panel.querySelectorAll('input,select')){

      if(el.type==='checkbox'){
        el.checked=el.defaultChecked;
      }else if(el.tagName==='SELECT'){
        el.selectedIndex=0;
      }else{
        el.value=el.defaultValue;
      }
    }


    /* PPI PLAYBACK RESTORE V5C3 */

    clearTimeout(pvTimer);

    for(const k of pvKeys){

      if(!Object.prototype.hasOwnProperty.call(
        active.playback || {},k
      )){
        continue;
      }

      const el=byId('pv-'+k);

      if(el.type==='checkbox'){

        el.checked=active.playback[k];

      }else{

        el.value=active.playback[k];
      }
    }

    routeIds=Array.isArray(active.playback?.route)?active.playback.route.slice():null;
    transit=active.playback?.transit?.slice()||[5,false];
    exits=active.playback?.exits?.slice()||[];
    branch.replaceChildren();
    branch.hidden=true;
    routeRows=routeIds?.slice()||[];
    if(!routeIds && byId('pv-order').value==='route'){
      byId('pv-order').value='overview';
      byId('pv-enabled').checked=false;
    }
    routeSync();
    routeList.replaceChildren();
    routeBox.hidden=true;
    pvLast=JSON.stringify(pvValues());

    /* END PPI PLAYBACK RESTORE V5C3 */

    const mobile=window.matchMedia('(max-width:850px)').matches;

    panel.querySelectorAll('details').forEach((group,i)=>{
      group.open=i===0 ||
        (!mobile && !group.classList.contains('pv-wide'));
    });

    ppiPlaybackRefresh();
  }

  byId('ppi-step-playback').addEventListener(
    'input',ppiPlaybackRefresh
  );

  byId('ppi-step-playback').addEventListener(
    'change',ppiPlaybackRefresh
  );

  // END PPI PLAYBACK V5B1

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
  const musicNames=["Golden-Horizon","Mediterranean-Dream","Forest-Whisper","Above-the-Clouds","Modern-Living","Floating-Silence","Geisterstunde"];
  const musicSample=byId('ps-sample');
  function stopSample(){
    musicSample.pause();
    musicSample.removeAttribute('src');
    musicSample.load();
  }
  byId('ppi-tour-back').addEventListener('click',stopSample);
  function renderMusic(){
    stopSample();
    const item=id=>byId('ps-'+id);
    const settings={enabled:false,start:'start',mode:'loop',volume:40,fade:true,...active.display?.tourAudio};
    settings.tracks=[...(settings.tracks||[musicNames[0]])];
    if(settings.start==='cover')settings.start='start';
    const title=n=>settings.titles?.[n] || n.replaceAll('-',' ');
    const session=active;
    function saveMusic(){
      if(settings.titles){
        settings.titles=Object.fromEntries(settings.tracks.filter(n=>n.startsWith('nc:')).map(n=>[n,title(n)]));
        if(!Object.keys(settings.titles).length)delete settings.titles;
      }
      if(active!==session)return;
      active.display={...currentDesign(),tourAudio:{...settings,tracks:[...settings.tracks]}};
      ppiTourAutoSchedule();
    }
    function sync(){
      item('level').textContent=settings.volume+' %';

      item('enable').checked=settings.enabled;
      item('enable').disabled=!settings.tracks.length;
    }
    for(const k of ['enabled','start','mode','volume','fade']){
      const el=item(k==='enabled'?'enable':k);
      const prop=el.type==='checkbox'?'checked':'value';
      el[prop]=settings[k];
      el.oninput=()=>{
        settings[k]=k==='volume'?Number(el.value):el[prop];
        sync();saveMusic();
      };
    }
    musicSample.muted=false;musicSample.volume=settings.volume/100;
    let selected=null;
    const listen=item('listen'),position=item('position'),monitor=item('monitor'),sound=item('sound');
    const fmt=v=>Math.floor(v/60)+':'+String(Math.floor(v%60)).padStart(2,'0');
    function previewState(){
      const playing=!musicSample.paused && !musicSample.ended;
      const duration=musicSample.duration;
      const ready=!!selected && Number.isFinite(duration) && duration>0;
      const now=musicSample.currentTime||0;
      position.disabled=!ready;
      position.max=ready?duration:120;
      position.value=now;
      item('stamp').textContent=fmt(now)+' / '+(ready?fmt(duration):'–:––');
      position.setAttribute('aria-valuetext',item('stamp').textContent);
      listen.disabled=!selected;
      const silent=musicSample.muted || !musicSample.volume;
      musicIcon(listen,playing?'pause':'play',playing?'Vorhören pausieren':'Vorhören');
      musicIcon(sound,silent?'off':'sound',silent?'Ton einschalten':'Stummschalten');
      monitor.value=Math.round(musicSample.volume*100);
      for(const row of item('list').children){
        const same=row.dataset.song===selected;
        row.dataset.current=String(same);
        musicIcon(row.firstElementChild,same && playing?'pause':'play',
          (same && playing?'Pausieren':'Anhören')+' · '+title(row.dataset.song));
      }
    }
    function audition(name){
      if(!name)return;
      if(name===selected && !musicSample.paused){musicSample.pause();return;}
      if(name!==selected || musicSample.error)selectSample(name);
      if(musicSample.ended)musicSample.currentTime=0;
      musicSample.play().catch(e=>{
        if(e.name!=='AbortError' && name===selected)item('caption').textContent='Titel nicht verfügbar.';
      });
    }
    listen.onclick=()=>audition(selected);
    position.oninput=()=>{if(!position.disabled)musicSample.currentTime=Number(position.value);};
    monitor.oninput=()=>{musicSample.muted=false;musicSample.volume=Number(monitor.value)/100;};
    sound.onclick=()=>{
      if(!musicSample.volume){musicSample.muted=false;musicSample.volume=settings.volume/100||0.4;}
      else musicSample.muted=!musicSample.muted;
    };
    for(const ev of ['play','pause','ended','loadedmetadata','timeupdate','volumechange','emptied'])musicSample['on'+ev]=previewState;
    const picker=item('picker');
    let serial=0;
    async function folder(id,parents){
      const token=++serial;
      const list=item('files'),back=item('back'),info=item('info');
      list.replaceChildren();info.textContent='Ordner wird geladen …';
      back.disabled=!parents.length;
      back.onclick=()=>folder(parents.at(-1),parents.slice(0,-1));
      try{
        const url=new URL(filesApi,document.baseURI);
        url.searchParams.set('folderId',id);url.searchParams.set('psMusic','1');
        const result=await request(url.href);
        if(token!==serial || session!==active || !picker.open)return;
        info.textContent=result.entries.length?result.folder:'Keine passenden MP3s oder Unterordner.';
        for(const entry of result.entries){
          const button=document.createElement('button');
          button.type='button';
          button.textContent=(entry.key?'♫  ':'▸  ')+entry.name;
          button.disabled=!!entry.key && settings.tracks.includes(entry.key);
          button.onclick=()=>{
            if(!entry.key){folder(entry.id,[...parents,id]);return;}
            if(session!==active || settings.tracks.length>=20)return;
            settings.tracks.push(entry.key);
            settings.titles={...settings.titles,[entry.key]:entry.name};
            picker.close();draw();saveMusic();
          };
          list.append(button);
        }
      }catch{if(token===serial)info.textContent='Ordner konnte nicht geöffnet werden.';}
    }
    item('cloud').onclick=()=>{picker.showModal();folder(0,[]);};
    item('done').onclick=()=>picker.close();

    function selectSample(name){
      selected=name;
      if(!name){
        stopSample();
        item('caption').textContent='Füge einen Titel hinzu, um ihn vorzuhören.';
        return;
      }
      musicSample.preload='metadata';
      if(name.startsWith('nc:')){
        const url=new URL(imageApi,document.baseURI);
        url.searchParams.set('psMusic',name);
        musicSample.src=url.href;
      }else musicSample.src=root.dataset.music+name+'.mp3';
      item('caption').textContent=title(name);
    }
    musicSample.onerror=()=>{if(selected)item('caption').textContent='Titel nicht verfügbar.';};
    function draw(){
      sync();
      const names=settings.tracks;
      if(!names.includes(selected) || (musicSample.paused && musicSample.currentTime===0 && selected!==names[0])){
        selectSample(names[0]);
      }

      const list=item('list');
      list.replaceChildren();
      names.forEach((name,i)=>{
        const row=document.createElement('div');
        row.className='ps-track';row.dataset.song=name;
        function btn(symbol,label,fn,disabled=false){
          const b=document.createElement('button');
          b.type='button';b.textContent=symbol;b.title=label+' · '+title(name);
          b.setAttribute('aria-label',b.title);b.disabled=disabled;b.onclick=fn;row.append(b);
        }
        btn('▶','Anhören',()=>audition(name));
        const text=document.createElement('span');
        text.textContent=(i+1)+'. '+title(name);row.append(text);
        function move(delta){names.splice(i,1);names.splice(i+delta,0,name);draw();saveMusic();}
        btn('↑','Nach oben',()=>move(-1),!i);
        btn('↓','Nach unten',()=>move(1),i===names.length-1);
        btn('×','Entfernen',()=>{

          names.splice(i,1);if(!names.length)settings.enabled=false;
          draw();saveMusic();
        });
        list.append(row);
      });
      const available=musicNames.filter(n=>!names.includes(n));
      item('song').replaceChildren(...available.map(n=>new Option(title(n),n)));
      item('cloud').disabled=names.length>=20;
      item('add').disabled=item('song').disabled=!available.length || names.length>=20;
      previewState();
      item('add').onclick=()=>{names.push(item('song').value);draw();saveMusic();};
    }
    draw();
  }
  function setSetupStep(step) {
    ppiRefreshGraphInformation();

    const music=step==='audio';
    const playback=step==='playback',
          share=step==='share',
          design=step==='design',
          highlights=step==='highlights';

    if(!highlights &&
       !byId('ppi-step-highlights').hidden &&
       !ppiHighlightCanLeave()){
      return;
    }

    byId('ppi-step-highlights').hidden=!highlights;
    byId('ppi-step-audio').hidden=!music;
    if(music && active)renderMusic();
    else musicSample.pause();
    byId('ppi-step-playback').hidden=!playback;
    if(playback && active){
      routeSync();
      routeBox.open=true;
      routeDraw();
      ppiPlaybackRefresh();
      if(pvDirty())pvChange();
    }
    byId('ppi-playback-save').hidden=!playback;
    byId('ppi-step-share').hidden=!share;
    byId('ppi-step-design').hidden=!design;
    byId('ppi-step-edit').hidden=music||share||design||highlights||playback;

    if(music||share||design||highlights||playback){

      ppiGraphTaskPauseActive();
    }
    byId('ppi-tour-save').hidden=music||share||design||highlights||playback;
    byId('ppi-design-save').hidden=!design;
    if(design)renderDesign();
    if(highlights)ppiRenderHighlightInformation();
    if(!music && !playback && !share && !design && !highlights && active){

      ppiGraphTaskRestoreView();
    }
    for(const tab of root.querySelectorAll('.ppi-setup-tab')) {
      if (tab.dataset.step===step) tab.setAttribute('aria-current','step');
      else tab.removeAttribute('aria-current');
    }
    if(share) updateShareUi();
    ppiPlaceTourAutoStatus(step);
    ppiSyncTourAutoStatusToVisibleTab();
    requestAnimationFrame(ppiSyncTourAutoStatusToVisibleTab);
  }
  const sizeSteps=['xsmall','small','medium','large','xlarge'];
  const sizeNames=['Extra klein','Klein','Mittel','Groß','Extra groß'];
  // PPI HIGHLIGHT DESIGN V1
  function ppiNormalizeHighlightStyle(value){
    return ['glass','minimal','card','anchored','town-sign'].includes(value)?value:'glass';
  }

  /* PPI HIGHLIGHT DESIGN PREVIEW V38 */

  function ppiRenderUpdatedHighlightDesign(){

    const preview=byId('ppi-highlight-design-preview');

    if(!preview)return;

    const style=preview.dataset.highlightStyle;

    preview.classList.toggle(
      'ppi-highlight-custom-preview-v39',
      ['anchored','town-sign'].includes(style)
    );

    let layer=preview.querySelector(
      '.ppi-highlight-preview-v38'
    );

    if(layer)layer.remove();

    const original=preview.querySelector(
      '.ppi-highlight-design-sample'
    );

    if(original){
      original.hidden=false;
      original.style.removeProperty('display');
    }

    if(!['anchored','town-sign'].includes(style))return;

    if(original){
      original.style.setProperty(
        'display','none','important'
      );
    }

    layer=document.createElement('div');

    layer.className='ppi-highlight-preview-v38';

    layer.dataset.style=style;

    const ns='http://www.w3.org/2000/svg';

    const svg=document.createElementNS(ns,'svg');

    svg.setAttribute('viewBox','0 0 220 140');

    svg.setAttribute('aria-hidden','true');

    const add=(tag,attrs,text)=>{

      const element=document.createElementNS(ns,tag);

      for(const [key,value] of Object.entries(attrs)){
        element.setAttribute(key,String(value));
      }

      if(text!==undefined){
        element.textContent=text;
      }

      svg.append(element);

      return element;
    };

    if(style==='town-sign'){

      const outline=inset=>{

        const left=34+inset;
        const right=186-inset;

        const top=12+inset;
        const bottom=105-inset;

        return [
          'M '+left+' '+(top+6),
          'L '+right+' '+top,
          'L '+right+' '+bottom,
          'L '+left+' '+(bottom-6),
          'Z'
        ].join(' ');
      };

      // Metallic pole behind the sign.

      add('rect',{
        x:107,
        y:94,
        width:7,
        height:40,
        rx:1,
        fill:'#929c9e',
        stroke:'#d4dcdf',
        'stroke-width':.8
      });

      // Outer metal frame.

      add('path',{
        d:outline(0),
        fill:'#929c9e',
        stroke:'#d4dcdf',
        'stroke-width':2.5,
        'stroke-linejoin':'round'
      });

      // Yellow sign face.

      add('path',{
        d:outline(5),
        fill:'#ffbf00',
        stroke:'#202020',
        'stroke-width':2,
        'stroke-linejoin':'round'
      });

      add('path',{
        d:outline(9),
        fill:'none',
        stroke:'#202020',
        'stroke-width':1.4
      });

      // Perspective typography matching the
      // current foreground sign proportions.

      function perspectiveText(
        value,baseSize,baseline,min,max,tilt,weight
      ){

        const chars=Array.from(value);

        const canvas=document.createElement('canvas');
        const ctx=canvas.getContext('2d');

        const glyphs=chars.map((char,index)=>{

          const progress=index/
            Math.max(1,chars.length-1);

          const size=baseSize*(
            min+(max-min)*progress
          );

          if(ctx){
            ctx.font=weight+' '+size+'px Arial';
          }

          return {
            char,
            progress,
            size,
            width:ctx
              ? ctx.measureText(char).width
              : size*.55
          };
        });

        const total=glyphs.reduce(
          (sum,glyph)=>sum+glyph.width,0
        );

        const fit=Math.min(
          1,124/Math.max(1,total)
        );

        let x=110-total*fit/2;

        const text=add('text',{
          fill:'#161616',
          'font-family':'Arial, sans-serif',
          'font-weight':weight,
          'text-anchor':'start'
        });

        for(const glyph of glyphs){

          const span=document.createElementNS(
            ns,'tspan'
          );

          span.textContent=glyph.char;

          span.setAttribute('x',x.toFixed(2));

          span.setAttribute(
            'y',
            (
              baseline+
              tilt*(glyph.progress-.5)
            ).toFixed(2)
          );

          span.style.setProperty(
            'font-size',
            (glyph.size*fit).toFixed(2)+'px',
            'important'
          );

          text.append(span);

          x+=glyph.width*fit;
        }
      }

      perspectiveText(
        'Ortsname',21,49,.75,1.25,-2,700
      );

      perspectiveText(
        'Beschreibung',13,78,.60,1.40,4,400
      );

    }else{

      // Information board with connector and endpoint.

      add('line',{
        x1:110,
        y1:91,
        x2:110,
        y2:126,
        stroke:'#ffffff',
        'stroke-width':2.5
      });

      add('circle',{
        cx:110,
        cy:126,
        r:4,
        fill:'#ffffff'
      });

      add('rect',{
        x:16,
        y:25,
        width:188,
        height:67,
        rx:7,
        fill:'#20262c',
        'fill-opacity':.88,
        stroke:'#d8e1e6',
        'stroke-opacity':.8,
        'stroke-width':1.2
      });

      add('circle',{
        cx:37,
        cy:47,
        r:11,
        fill:'#ffffff',
        'fill-opacity':.13,
        stroke:'#ffffff',
        'stroke-opacity':.8
      });

      add('text',{
        x:37,
        y:52,
        fill:'#ffffff',
        'font-size':15,
        'font-weight':700,
        'text-anchor':'middle'
      },'i');

      add('text',{
        x:55,
        y:48,
        fill:'#ffffff',
        'font-family':'Arial, sans-serif',
        'font-size':14,
        'font-weight':700
      },'Infotafel');

      add('text',{
        x:55,
        y:67,
        fill:'#e6edf2',
        'font-family':'Arial, sans-serif',
        'font-size':10
      },'Beschreibung');

    }

    layer.append(svg);

    preview.append(layer);
  }

  /* END PPI HIGHLIGHT DESIGN PREVIEW V38 */

  // Indexed from ground to sky, matching the viewer's interpolation stops.
  const zonePanel=byId('ppi-hz'), scene=byId('ppi-hz-scene');
  const zoneControls=[], zoneSamples=[];
  const zoneAngles=ppiZoneAngles;
  const zoneNames=['Standort','Hof','Dorf','Kirche','Horizont','Hügel','Wolken','Himmel'];
  const zoneValues=()=>zoneControls.map(el=>Number(el.value));
  function readZones(values){
    zoneControls.forEach((el,i)=>{
      el.value=values?.[i]??ppiDefaultZones[i];
      el.nextElementSibling.textContent=el.value+' %';
    });
    renderZoneExamples();
  }
  function renderZoneExamples(focus=-1){
    if(!zonePanel.open)return;
    const source=byId('ppi-highlight-design-preview');
    const style=source.dataset.highlightStyle;
    const size=sizeSteps[Number(byId('ppi-design-highlight-size').value)];
    const zones=zoneValues();
    if(scene.dataset.style!==style || !zoneSamples.length){
      scene.dataset.style=style;
      const svg=source.querySelector('.ppi-highlight-preview-v38 svg');
      zoneSamples.forEach((marker,i)=>{
        if(svg && ['anchored','town-sign'].includes(style)){
          marker.replaceChildren(svg.cloneNode(true));
        }else marker.textContent='ⓘ '+zoneNames[i]+(style==='minimal'?'':'  ⌃');
      });
    }
    zoneSamples.forEach((marker,i)=>{
      const scale=ppiCombinedHighlightScale(zoneAngles[i]*Math.PI/180,size,zones);
      marker.style.transform='translate(-50%,-50%) scale('+scale+')';
      marker.classList.toggle('picked',i===focus);
      marker.parentNode.classList.toggle('selected',i===focus);
    });
  }
  function updateZones(i){
    if(!active)return;
    active.display={...currentDesign(),highlightZones:zoneValues()};
    if(i>=0)zoneControls[i].nextElementSibling.textContent=zoneControls[i].value+' %';
    renderZoneExamples(i);
    ppiTourAutoSchedule();
  }
  for(let i=7;i>=0;i--){
    const label=document.createElement('label');
    const angle=(zoneAngles[i]>0?'+':'')+zoneAngles[i]+'°';
    const input=document.createElement('input');
    const output=document.createElement('output');
    input.type='range';input.min='30';input.max='200';input.step='5';
    input.setAttribute('aria-label',zoneNames[i]+' '+angle);
    label.append(angle,input,output);
    byId('ppi-hz-list').append(label);
    const line=document.createElement('div');
    line.style.top=[89,78,69,60,51,39,24,10][i]+'%';
    const marker=document.createElement('span');
    marker.style.left=[34,72,29,69,27,72,32,65][i]+'%';
    line.append(marker);scene.append(line);
    zoneSamples[i]=marker;zoneControls[i]=input;
    input.oninput=()=>updateZones(i);
    input.onfocus=()=>renderZoneExamples(i);
    input.onblur=()=>renderZoneExamples();
  }
  zonePanel.addEventListener('toggle',()=>{
    if(!zonePanel.open)return;
    const pic=scene.querySelector('img');
    if(!pic.hasAttribute('src'))pic.src=pic.dataset.src;
    renderZoneExamples();
  });
  byId('ppi-hz-reset').onclick=()=>{
    readZones(ppiDefaultZones);
    updateZones(-1);
  };
  readZones();

  function ppiRefreshHighlightStyle(){
    byId('ppi-highlight-design-preview').dataset.highlightStyle=
      ppiNormalizeHighlightStyle(byId('ppi-design-highlight-style').value);
    ppiRenderUpdatedHighlightDesign();
    renderZoneExamples();

    const sizeIndex=Math.max(
      0,Math.min(
        4,Number(
          byId('ppi-design-highlight-size').value
        )||0
      )
    );

    byId('ppi-design-highlight-size-label').textContent=
      sizeNames[sizeIndex];

    byId('ppi-highlight-design-preview').style.setProperty(
      '--ppi-highlight-mini-scale',
      String([.72,.8,1,1.2,1.28][sizeIndex])
    );
  }
  function refreshDesignPreviews(){
    if(!active)return;
    ppiRefreshHighlightStyle();
    const blueImg=byId('ppi-design-style-preview');
    if(!blueImg.getAttribute('src'))blueImg.src=window.OC?.filePath ? window.OC.filePath('photosphere_photos_integration','img','hotspot-guide-blue.png') : '/custom_apps/photosphere_photos_integration/img/hotspot-guide-blue.png';
    const style=byId('ppi-design-style').value;
    const blue=style==='blue', classic=style==='classic';
    blueImg.hidden=!blue;
    blueImg.style.display=blue?'block':'none';
    const classicPreview=byId('ppi-design-classic-preview');
    classicPreview.hidden=!classic;
    classicPreview.style.display=classic?'block':'none';
    const pinPreview=byId('ppi-design-pin-preview');
    const isPin=['map-pin','label-pin','outline-pin','gps-pin','you-pin'].includes(style);
    const pinColor=byId('ppi-design-pin-color').value;
    // The color card remains visible in the top row; only SVG pin styles use its value.
    root.style.setProperty('--ppi-svg-pin-color',pinColor);
    byId('ppi-design-pin-color-hex').textContent=pinColor.toUpperCase();
    byId('ppi-design-color-chip').style.backgroundColor=pinColor;
    pinPreview.hidden=!isPin;
    pinPreview.style.display=isPin?'block':'none';
    if(isPin){
      const file=({ 'label-pin':'hotspot-label-pin.svg', 'outline-pin':'hotspot-outline-pin.svg', 'gps-pin':'hotspot-gps-pin.svg', 'you-pin':'hotspot-you-pin.svg' })[style] || 'hotspot-map-pin.svg';
      const path=window.OC?.filePath ? window.OC.filePath('photosphere_photos_integration','img',file) : '/custom_apps/photosphere_photos_integration/img/'+file;
      if(pinPreview.dataset.maskUrl!==path){pinPreview.dataset.maskUrl=path;pinPreview.style.webkitMaskImage=`url("${path}")`;pinPreview.style.maskImage=`url("${path}")`;}
    }
    const n=Math.max(0,Math.min(4,Number(byId('ppi-design-size').value)||0));
    byId('ppi-design-size-label').textContent=sizeNames[n];
    root.querySelector('.ppi-design-hotspot-preview')?.style.setProperty('--ppi-mini-scale',String([.72,.8,1,1.2,1.28][n]));
  }
  const designDefault = {panoramaTransition:'standard',panoramaTransitionDuration:800,watermarkEnabled:false,watermarkId:'none',startImageId:0,startYaw:0,showTitle:true,showNavigation:true,showHighlights:true,showLandingPreview:false,showLandingPinNames:true,highlightStyle:'glass',showFullscreen:true,highlightSize:'medium',hotspotSize:'medium',hotspotStyle:'label-pin',introText:'',svgPinColor:'#1687bc'};
  function currentDesign(){
    const d={...designDefault,...(active?.display||{})};

    d.panoramaTransitionDurations=
      ppiNormalizeTransitionDurations(d);

    d.panoramaTransition=
      ppiNormalizeTransition(d.panoramaTransition);

    if(d.panoramaTransition!=='standard'){
      d.panoramaTransitionDuration=
        d.panoramaTransitionDurations[d.panoramaTransition];
    }else{
      d.panoramaTransitionDuration=
        ppiNormalizeTransitionDuration(
          d.panoramaTransitionDuration
        );
    }

    return d;
  }

  /* PPI PANORAMA TRANSITION SETTINGS V4C */

  function ppiNormalizeTransition(value){
    return ['standard','fade','motion','iris'].includes(value)
      ? value : 'standard';
  }

  function ppiNormalizeTransitionDuration(value){
    if(
      !Number.isInteger(value) ||
      value < 200 ||
      value > 2500 ||
      value % 100 !== 0
    ){
      return 800;
    }

    return value;
  }

  /* PPI INDIVIDUAL TRANSITION DURATIONS V4E1 */

  function ppiNormalizeTransitionDurations(display){

    const legacy=ppiNormalizeTransitionDuration(
      display?.panoramaTransitionDuration
    );

    const result={
      fade:legacy,
      motion:legacy,
      iris:legacy
    };

    for(const mode of ['fade','motion','iris']){

      const value=
        display?.panoramaTransitionDurations?.[mode];

      if(
        Number.isInteger(value) &&
        value>=200 &&
        value<=2500 &&
        value%100===0
      ){
        result[mode]=value;
      }
    }

    return result;
  }

  function ppiTransitionSettingsForMode(
    display,mode,sliderValue
  ){

    mode=ppiNormalizeTransition(mode);

    const previousMode=ppiNormalizeTransition(
      display?.panoramaTransition
    );

    const durations=
      ppiNormalizeTransitionDurations(display);

    // A changed radio button must load the new duration,
    // never copy the previous mode's slider into it.
    if(
      mode!=='standard' &&
      mode===previousMode &&
      sliderValue!==undefined
    ){
      durations[mode]=
        ppiNormalizeTransitionDuration(sliderValue);
    }

    return {
      panoramaTransition:mode,
      panoramaTransitionDuration:
        mode==='standard'
          ? ppiNormalizeTransitionDuration(
              display?.panoramaTransitionDuration
            )
          : durations[mode],
      panoramaTransitionDurations:durations
    };
  }

  function ppiReadTransitionSettings(){

    const selected=root.querySelector(
      'input[name="ppi-design-transition"]:checked'
    );

    const duration=byId('ppi-design-transition-duration');

    return {
      tourAudio:currentDesign().tourAudio,
      littlePlanet:byId('ppi-planet-on').checked,
      planetSeconds:Number(byId('ppi-planet-seconds').value),
      planetTurn:Number(byId('ppi-planet-turn').value),
      ...ppiTransitionSettingsForMode(
      currentDesign(),
      selected?.value,
      Number(duration?.value ?? 800)
      )
    };
  }

  /* END PPI INDIVIDUAL TRANSITION DURATIONS V4E1 */

  function ppiRefreshTransitionDuration(){
    const duration=byId('ppi-design-transition-duration');
    const output=byId('ppi-transition-duration-value');

    if(!duration || !output)return;

    const value=ppiNormalizeTransitionDuration(
      Number(duration.value)
    );

    output.textContent=
      (value/1000).toFixed(1).replace('.',',')+' s';

    duration.setAttribute(
      'aria-valuetext',
      output.textContent
    );
  }

  function ppiRenderTransitionSettings(display){
    byId('ppi-planet-on').checked=display?.littlePlanet===true;
    byId('ppi-planet-options').hidden=!byId('ppi-planet-on').checked;
    byId('ppi-planet-seconds').value=String(display?.planetSeconds??6);
    byId('ppi-planet-turn').value=String(display?.planetTurn??90);
    byId('ppi-planet-time').textContent=byId('ppi-planet-seconds').value+' s';
    byId('ppi-planet-angle').textContent=byId('ppi-planet-turn').value+'°';
    const mode=ppiNormalizeTransition(
      display?.panoramaTransition
    );

    const durations=
      ppiNormalizeTransitionDurations(display);

    const duration=mode==='standard'
      ? ppiNormalizeTransitionDuration(
          display?.panoramaTransitionDuration
        )
      : durations[mode];

    for(const input of root.querySelectorAll(
      'input[name="ppi-design-transition"]'
    )){
      input.checked=input.value===mode;
    }

    byId('ppi-design-transition-duration').value=
      String(duration);

    ppiRefreshTransitionDuration();
  }

  function ppiConfirmTransitionSettings(result,sent){

    const display=result?.tour?.display;

    if(sent.tourAudio && Object.keys(sent.tourAudio).filter(k=>k!=='titles').some(k=>
      JSON.stringify(sent.tourAudio[k])!==JSON.stringify(display?.tourAudio?.[k])))
      throw new Error('Audio-Einstellungen wurden nicht bestätigt.');
    const expected=ppiNormalizeTransitionDurations(sent);

    for(const key of ['littlePlanet','planetSeconds','planetTurn']){
      if(sent[key]!==undefined && display?.[key]!==sent[key])
        throw new Error('Startanimation wurde nicht bestätigt.');
    }
    const actual=display?.panoramaTransitionDurations;

    if(
      !display ||
      display.panoramaTransition!==sent.panoramaTransition ||
      (
        sent.panoramaTransition!=='standard' &&
        display.panoramaTransitionDuration!==
          expected[sent.panoramaTransition]
      ) ||
      !actual ||
      ['fade','motion','iris'].some(
        mode=>actual[mode]!==expected[mode]
      )
    ){
      throw new Error(
        'Server hat die individuellen Übergangsdauern nicht bestätigt.'
      );
    }
  }

  /* END PPI PANORAMA TRANSITION SETTINGS V4C */
  /* PPI START PANORAMA CARD PICKER V1 2026-11-24 */
  // One persisted property for both editing tabs; no separate data model.
  let ppiStartPickMode = false;
  /* PPI TOUR SCROLL POSITION FIX V1 2026-11-24 */
  // Keep the scroll position of Nextcloud's content scroller AND the window.
  // Rebuilding a panorama graph removes the focused card and can otherwise
  // make Firefox scroll automatically. This does not touch the saved tour.
  function ppiKeepTourScroll(run) {
    const scrollers = [];
    const seen = new Set();
    const remember = element => {
      if (!element || seen.has(element)) return;
      seen.add(element);
      scrollers.push({element, top:element.scrollTop, left:element.scrollLeft});
    };
    remember(byId('ppi-tour-graph'));
    for (let element = root; element; element = element.parentElement) {
      remember(element);
    }
    remember(document.scrollingElement);
    const winLeft = window.scrollX;
    const winTop = window.scrollY;
    const restore = () => {
      for (const item of scrollers) {
        if (!item.element.isConnected) continue;
        item.element.scrollTop = item.top;
        item.element.scrollLeft = item.left;
      }
      window.scrollTo({left:winLeft, top:winTop, behavior:'instant'});
    };
    try {
      return run();
    } finally {
      restore();
      requestAnimationFrame(() => {
        restore();
        requestAnimationFrame(restore);
      });
    }
  }
  function ppiStartSelectedId() {
    if (!active || !Array.isArray(active.images)) return 0;
    const stored = Number(currentDesign().startImageId) || 0;
    if (active.images.some(image => Number(image.id) === stored)) return stored;
    return Number(active.images[0]?.id) || 0;
  }
  function ppiStartReconcileRemoved() {
    if (!active) return;
    const stored = Number(currentDesign().startImageId) || 0;
    if (stored && !active.images.some(img => Number(img.id) === stored)) {
      active.display = {...currentDesign(), startImageId: Number(active.images[0]?.id) || 0};
    }
  }
  const ppiStartPickButton = document.createElement('button');
  ppiStartPickButton.type = 'button';
  ppiStartPickButton.id = 'ppi-tour-start-pick-mode';
  ppiStartPickButton.textContent = '✓ Startpanorama auswählen';
  ppiStartPickButton.title = 'Startpanorama direkt in den Panoramavorschauen auswählen';
  const ppiStartAddButton = byId('ppi-tour-add');
  ppiStartAddButton.style.marginLeft = 'auto';
  ppiStartAddButton.insertAdjacentElement('afterend', ppiStartPickButton);
  function ppiStartUpdatePickButton() {
    ppiStartPickButton.textContent = ppiStartPickMode ? 'Auswahl abbrechen' : '✓ Startpanorama auswählen';
    ppiStartPickButton.setAttribute('aria-pressed', String(ppiStartPickMode));
    ppiStartPickButton.classList.toggle('ppi-tour-start-pick-active', ppiStartPickMode);
    root.classList.toggle('ppi-tour-start-picking', ppiStartPickMode);
  }
  function ppiStartChoiceButton(img) {
    const button = node('button', undefined, 'ppi-tour-card-delete ppi-tour-start-check');
    button.type = 'button';
    /* PPI START PANORAMA DESIGN V2 2026-11-24 */
    const ns = 'http://www.w3.org/2000/svg';
    const mark = document.createElementNS(ns, 'svg');
    mark.classList.add('ppi-start-check-glyph');
    mark.setAttribute('viewBox', '0 0 24 24');
    mark.setAttribute('aria-hidden', 'true');
    mark.setAttribute('focusable', 'false');
    const tick = document.createElementNS(ns, 'path');
    tick.setAttribute('d', 'M5 12l4.5 4.5L19 7');
    tick.setAttribute('fill', 'none');
    tick.setAttribute('stroke', 'currentColor');
    tick.setAttribute('stroke-width', '2.8');
    tick.setAttribute('stroke-linecap', 'round');
    tick.setAttribute('stroke-linejoin', 'round');
    mark.append(tick);
    button.append(mark);
    button.title = `Als Startpanorama festlegen: ${img.name}`;
    button.setAttribute('aria-label', button.title);
    button.addEventListener('click', event => {
      event.preventDefault();
      event.stopPropagation();
      ppiChooseStartPanorama(img);
    });
    return button;
  }

  function ppiChooseStartPanorama(img) {
    if (!active || !active.images.some(item =>
      Number(item.id) === Number(img.id))) return;

    active.display = {
      ...currentDesign(),
      startImageId: Number(img.id)
    };
      const select = byId('ppi-design-start');
      if ([...select.options].some(option => Number(option.value) === Number(img.id))) {
        select.value = String(img.id);
      }
      if (!byId('ppi-step-design').hidden) refreshDesignPreviews();
      ppiKeepTourScroll(() => {
        ppiStartPickMode = false;
        ppiStartUpdatePickButton();
        renderGraph();
      });
      // 0.4.64: Neues Startpanorama automatisch speichern.
      ppiTourAutoSchedule();
  }

  function ppiHandleStartPanoramaClick(img) {
    if (ppiStartPickMode) {
      ppiChooseStartPanorama(img);
    } else {
      previewImage(img);
    }
  }
  ppiStartPickButton.addEventListener('click', () => {
    if (!active?.images?.length) {
      notify('Bitte zuerst mindestens ein Panorama zur Tour hinzufügen.', true);
      return;
    }
    ppiKeepTourScroll(() => {
      ppiStartPickMode = !ppiStartPickMode;
      ppiStartUpdatePickButton();
      if (!byId('ppi-step-edit').hidden) renderGraph();
    });
  });
  // Changing the existing selector in tab 2 updates the very same value.
  // The existing delegated change handler then persists it via tour autosave.
  byId('ppi-design-start').addEventListener('change', () => {
    if (!active) return;
    const id = Number(byId('ppi-design-start').value);
    if (!active.images.some(image => Number(image.id) === id)) return;
    active.display = {...currentDesign(), startImageId: id};
    if (!byId('ppi-step-edit').hidden) renderGraph();
  });
  ppiStartUpdatePickButton();

  /* PPI HIGHLIGHT DESCRIPTIONS V1 */

  function ppiHighlightDescription(value){

    if(typeof value!=='string')return null;

    const text=value.replace(/\r\n?/g,'\n');

    if(Array.from(text).length>500 ||
       /[\p{Cc}\p{Cs}]/u.test(
         text.replace(/[\n\t]/g,'')
       )){
      return null;
    }

    return text.replace(/^[ \t\n]+|[ \t\n]+$/g,'');
  }

  function ppiHighlightWithDescription(view,value){

    const description=ppiHighlightDescription(value);

    if(description===null)return null;

    const result={...view};

    if(description){
      result.description=description;
    }else{
      delete result.description;
    }

    return result;
  }

  function ppiHighlightInfoSignature(tour){

    return JSON.stringify(
      (tour?.images||[]).map(image=>({
        id:image.id,
        name:image.name,
        highlights:image.highlights||[]
      }))
    );
  }

  // Reuse the existing serialized tour autosave.
  async function ppiHighlightInfoSave(
    tour,image,index,expected,value,
    operation='description'
  ){

    if(ppiHighlightInfoSave.busy){
      throw new Error(
        'Ein Highlight wird bereits gespeichert.'
      );
    }

    let updated=null;

    if(operation==='description'){

      updated=ppiHighlightWithDescription(
        expected,value
      );

      if(!updated){
        throw new Error(
          'Ungültiger Beschreibungstext.'
        );
      }

    }else if(operation==='camera'||operation==='visible'){

      if(typeof value!=='boolean'){
        throw new Error(
          'Ungültige Highlight-Einstellung.'
        );
      }

      updated={
        ...expected,
        [operation==='camera'
          ? 'cameraEnabled'
          : 'visible']:value
      };

    }else if(operation==='design'){

      /* PPI INDIVIDUAL HIGHLIGHT DESIGN V1 */

      if(typeof value!=='string' ||
         ppiPanoramaDesignValue(value)!==value){

        throw new Error(
          'Ungültiges Highlight-Design.'
        );
      }

      updated={...expected};

      if(value){
        updated.highlightStyle=value;
      }else{
        delete updated.highlightStyle;
      }

    }else if(operation==='rename'){

      updated=ppiHighlightRenameItems(
        [expected],0,value
      )?.[0];

      if(!updated){
        throw new Error(
          'Bitte maximal 80 Zeichen ohne Steuerzeichen eingeben.'
        );
      }

    }else if(operation!=='delete'){

      throw new Error(
        'Unbekannte Highlight-Aktion.'
      );
    }

    const tourId=String(tour.id);

    const valid=()=>
      active===tour &&
      String(ppiTourAutoId)===tourId &&
      !ppiTourAutoManual &&
      active.images.includes(image) &&
      image.highlights?.[index]===expected;

    if(!valid()){
      throw new Error(
        'Highlight wurde geändert. Bitte Verwaltung erneut öffnen.'
      );
    }

    ppiHighlightInfoSave.busy=true;

    let previous=null;
    let next=null;

    try{

      await ppiTourAutoWait();

      if(!valid() ||
         byId('ppi-step-highlights').hidden){

        throw new Error(
          'Tour oder Highlight-Verwaltung wurde gewechselt.'
        );
      }

      previous=image.highlights;
      next=[...previous];

      if(operation==='delete'){
        next.splice(index,1);
      }else{
        next[index]=updated;
      }

      image.highlights=next;
      ppiRefreshGraphInformation();

      const signature=
        ppiTourAutoSignature(ppiTourAutoValues());

      if(signature!==ppiTourAutoLast){

        await ppiTourAutoFlush();

        if(String(ppiTourAutoId)!==tourId ||
           ppiTourAutoFailed ||
           ppiTourAutoLast!==signature){

          throw new Error(
            'Server hat die Speicherung nicht bestätigt.'
          );
        }
      }

      return updated;

    }catch(error){

      if(previous &&
         active===tour &&
         image.highlights===next){

        image.highlights=previous;
        ppiRefreshGraphInformation();
      }

      throw error;

    }finally{

      ppiHighlightInfoSave.busy=false;

      if(active &&
         !ppiTourAutoFailed &&
         !ppiTourAutoManual){

        ppiTourAutoSchedule();
      }
    }
  }



  /* PPI HIGHLIGHT MANAGEMENT V2 */

  byId('ppi-tour-back').addEventListener('click',event=>{
    if(!byId('ppi-step-highlights').hidden &&
       !ppiHighlightCanLeave()){
      event.preventDefault();
      event.stopImmediatePropagation();
    }
  },true);

  function ppiHighlightCanLeave(){

    const panel=byId('ppi-design-highlight-information');

    if(!panel || panel.ppiTour!==active)return true;

    if(ppiHighlightInfoSave.busy){

      notify(
        'Ein Highlight wird gerade gespeichert.',
        true
      );

      return false;
    }

    const dirty=Array.from(
      panel.querySelectorAll('textarea')
    ).filter(
      field=>field.value!==field.defaultValue
    );

    if(!dirty.length)return true;

    if(!confirm(
      'Nicht gespeicherte Beschreibungstexte verwerfen?'
    ))return false;

    for(const field of dirty){

      field.value=field.defaultValue;

      field.dispatchEvent(
        new Event('input',{bubbles:true})
      );
    }

    return true;
  }


  /* PPI PANORAMA HIGHLIGHT DESIGN V1 */

  const ppiPanoramaDesignOptions=[
    ['','Standard der Tour'],
    ['glass','Transparent'],
    ['minimal','Minimalistisch'],
    ['card','Infokarte'],
    ['anchored','Infotafel'],
    ['town-sign','Ortsschild']
  ];

  function ppiPanoramaDesignValue(value){

    return ppiPanoramaDesignOptions.some(
      option=>option[0]===value
    ) ? value : '';
  }

  function ppiSyncPanoramaDesignControls(tour){

    if(!tour || active!==tour)return;

    const host=byId('ppi-step-highlights');

    if(!host)return;

    const globalStyle=ppiNormalizeHighlightStyle(
      tour.display?.highlightStyle
    );

    const globalName=ppiPanoramaDesignOptions.find(
      option=>option[0]===globalStyle
    )?.[1]||'Transparent';

    for(const input of host.querySelectorAll(
      '[data-ppi-panorama-design]'
    )){

      const image=tour.images.find(
        item=>String(item.id)===
          input.dataset.ppiPanoramaDesign
      );

      if(!image)continue;

      input.value=ppiPanoramaDesignValue(
        image.highlightStyle
      );

      input.options[0].textContent=
        'Standard ('+globalName+')';

      input.title=input.value
        ? 'Individuelles Highlight-Design: '+
          input.options[input.selectedIndex].textContent
        : 'Standard der Tour: '+globalName;

      input.disabled=Boolean(
        ppiHighlightInfoSave.busy
      );
    }
    ppiHighlightDesignSummarySync(tour);
  }

  function ppiCreatePanoramaDesignSelect(tour,image){

    const input=document.createElement('select');

    input.className='ppi-panorama-highlight-design';

    input.dataset.ppiPanoramaDesign=String(image.id);

    input.setAttribute(
      'aria-label',
      'Highlight-Design für '+(image.name||'Panorama')
    );

    for(const [value,label] of ppiPanoramaDesignOptions){

      const option=document.createElement('option');

      option.value=value;
      option.textContent=label;

      input.append(option);
    }

    const globalStyle=ppiNormalizeHighlightStyle(
      tour.display?.highlightStyle
    );

    const globalName=ppiPanoramaDesignOptions.find(
      option=>option[0]===globalStyle
    )?.[1]||'Transparent';

    input.options[0].textContent=
      'Standard ('+globalName+')';

    input.value=ppiPanoramaDesignValue(
      image.highlightStyle
    );

    input.title='Highlight-Design für dieses Panorama';

    input.addEventListener('change',async()=>{

      const id=input.dataset.ppiPanoramaDesign;

      const target=active===tour
        ? tour.images.find(
            item=>String(item.id)===id
          )
        : null;

      const value=ppiPanoramaDesignValue(
        input.value
      );

      if(!target ||
         ppiHighlightInfoSave.busy ||
         ppiTourAutoManual){

        ppiSyncPanoramaDesignControls(tour);
        return;
      }

      if(ppiPanoramaDesignValue(
        target.highlightStyle
      )===value)return;

      const tourId=String(tour.id);

      const valid=()=>
        active===tour &&
        String(ppiTourAutoId)===tourId &&
        !ppiTourAutoManual &&
        tour.images.includes(target) &&
        !byId('ppi-step-highlights').hidden;

      if(!valid()){

        ppiSyncPanoramaDesignControls(tour);
        return;
      }

      const hadProperty=
        Object.prototype.hasOwnProperty.call(
          target,'highlightStyle'
        );

      const previous=target.highlightStyle;

      const next=value||null;

      let applied=false;

      // Reuse the existing highlight save lock.

      ppiHighlightInfoSave.busy=true;

      ppiSyncPanoramaDesignControls(tour);

      input.value=value;

      try{

        await ppiTourAutoWait();

        if(!valid()){

          throw new Error(
            'Tour wurde gewechselt.'
          );
        }

        target.highlightStyle=next;
        applied=true;

        ppiTourAutoMessage('Speichere …');

        const signature=ppiTourAutoSignature(
          ppiTourAutoValues()
        );

        if(signature!==ppiTourAutoLast){

          await ppiTourAutoFlush();

          if(!valid() ||
             ppiTourAutoFailed ||
             ppiTourAutoLast!==signature){

            throw new Error(
              'Server hat das Design nicht bestätigt.'
            );
          }
        }

      }catch(error){

        // Restore only the affected panorama setting.

        if(applied &&
           active===tour &&
           tour.images.includes(target) &&
           target.highlightStyle===next){

          if(hadProperty){
            target.highlightStyle=previous;
          }else{
            delete target.highlightStyle;
          }
        }

        notify(
          'Highlight-Design konnte nicht gespeichert werden: '+
          error.message,
          true
        );

      }finally{

        ppiHighlightInfoSave.busy=false;

        ppiSyncPanoramaDesignControls(tour);

        if(input.isConnected){
          input.focus({preventScroll:true});
        }

        if(active===tour &&
           !ppiTourAutoFailed &&
           !ppiTourAutoManual){

          ppiTourAutoSchedule();
        }
      }
    });

    return input;
  }

  /* END PPI PANORAMA HIGHLIGHT DESIGN V1 */


  /* PPI HIGHLIGHT MANAGEMENT LAYOUT V2 */

  function ppiHighlightDesignName(control,image){

    const options=Array.from(control.options);

    const value=String(image?.highlightStyle??'');

    const option=options.find(
      item=>item.value===value
    ) || options.find(
      item=>item.value===''
    );

    return option?.textContent?.trim() || 'Standard';
  }

  function ppiHighlightDesignSummarySync(tour,control=null){

    const host=byId('ppi-step-highlights');

    if(!host || !tour)return;

    const source=control || host.querySelector(
      '.ppi-highlight-detail-design select'
    );

    if(!source)return;

    const images=Array.isArray(tour.images)
      ? tour.images : [];

    for(const label of host.querySelectorAll(
      '[data-ppi-highlight-design-summary]'
    )){

      const image=images.find(item=>
        String(item.id)===
        label.dataset.ppiHighlightDesignSummary
      );

      if(!image)continue;

      const name=ppiHighlightDesignName(source,image);

      label.textContent=name;
      label.title=name;
    }
  }

  function ppiHighlightArrangeDesign(
    tour,selected,sidebar,panel,heading,hint
  ){

    if(!selected)return;

    const selectedId=String(selected.id);

    const controls=Array.from(
      sidebar.querySelectorAll(
        'select[data-ppi-panorama-design]'
      )
    );

    const selectedControl=controls.find(control=>
      control.dataset.ppiPanoramaDesign===selectedId
    );

    if(!selectedControl)return;

    // Validate the existing card structure before
    // changing any of its elements.

    const entries=controls.map(control=>({

      control,

      image:tour.images.find(image=>
        String(image.id)===
        control.dataset.ppiPanoramaDesign
      ),

      text:control.closest(
        '.ppi-panorama-design-tile'
      )?.querySelector(
        '.ppi-highlight-panorama-card-text'
      )
    }));

    if(entries.some(entry=>!entry.text || !entry.image)){
      console.warn('Photo Sphere: Highlight-Layout nicht eindeutig.');
      return;
    }

    // Left: filename, count and current design.
    // The entire panorama card remains clickable.

    for(const entry of entries){

      const label=document.createElement('span');

      label.className=
        'ppi-highlight-panorama-card-design';

      label.dataset.ppiHighlightDesignSummary=
        String(entry.image.id);

      label.textContent=ppiHighlightDesignName(
        entry.control,entry.image
      );

      label.title=label.textContent;

      entry.text.append(label);

      // Keep the selected original control and
      // its original save event listener.

      entry.control.remove();
    }

    // The desktop and mobile layouts now share
    // the same selected panorama design control.

    byId('ppi-step-highlights')
      .querySelector('.ppi-panorama-mobile-design')
      ?.remove();

    const header=document.createElement('div');

    header.className='ppi-highlight-detail-header';

    const description=document.createElement('div');

    description.className=
      'ppi-highlight-detail-description';

    const design=document.createElement('label');

    design.className='ppi-highlight-detail-design';

    const label=document.createElement('span');

    label.textContent='Highlight-Design';

    design.append(label,selectedControl);

    panel.insertBefore(header,heading);

    description.append(heading,hint);

    header.append(description,design);

    ppiHighlightDesignSummarySync(
      tour,selectedControl
    );
  }

  /* END PPI HIGHLIGHT MANAGEMENT LAYOUT V2 */


  /* PPI HIGHLIGHT THUMBNAILS V1 */

  const ppiHtWidth=160;
  const ppiHtHeight=90;
  const ppiHtSources=new Map();
  const ppiHtMaxSources=2;

  let ppiHtObserver=null;
  let ppiHtQueue=Promise.resolve();

  function ppiHtValid(view){

    return view &&
      Number.isFinite(view.yaw) &&
      Number.isFinite(view.pitch) &&
      Number.isFinite(view.fov) &&
      Math.abs(view.yaw)<=Math.PI &&
      Math.abs(view.pitch)<=1.54 &&
      view.fov>0 &&
      view.fov<180;
  }

  function ppiHtProject(source,view,width,height){

    const result=new Uint8ClampedArray(
      width*height*4
    );

    const sw=source.width;
    const sh=source.height;
    const pixels=source.data;

    const sy=Math.sin(view.yaw);
    const cy=Math.cos(view.yaw);
    const sp=Math.sin(view.pitch);
    const cp=Math.cos(view.pitch);

    const scale=Math.tan(
      view.fov*Math.PI/360
    );

    const aspect=width/height;

    for(let y=0;y<height;y++){

      const dy=(
        1-2*(y+.5)/height
      )*scale/aspect;

      for(let x=0;x<width;x++){

        const dx=(
          2*(x+.5)/width-1
        )*scale;

        // Same camera basis as tour-sphere.js.

        const rx=sy*cp+cy*dx-sy*sp*dy;
        const ry=sp+cp*dy;
        const rz=-cy*cp+sy*dx+cy*sp*dy;

        const length=Math.hypot(rx,ry,rz);

        const longitude=Math.atan2(
          rx,-rz
        );

        const latitude=Math.asin(
          Math.max(-1,Math.min(1,ry/length))
        );

        let u=longitude/(2*Math.PI)+.5;

        u-=Math.floor(u);

        const v=.5-latitude/Math.PI;

        // Pixel-centred bilinear interpolation.
        // Wrap horizontally across the panorama seam.

        const sx=u*sw-.5;

        const yy=Math.max(
          0,Math.min(sh-1,v*sh-.5)
        );

        const ix=Math.floor(sx);
        const iy=Math.floor(yy);

        const ax=sx-ix;
        const ay=yy-iy;

        const x0=(ix%sw+sw)%sw;
        const x1=(x0+1)%sw;

        const y0=iy;
        const y1=Math.min(sh-1,iy+1);

        const a=(y0*sw+x0)*4;
        const b=(y0*sw+x1)*4;
        const c=(y1*sw+x0)*4;
        const d=(y1*sw+x1)*4;

        const out=(y*width+x)*4;

        for(let channel=0;channel<3;channel++){

          const top=
            pixels[a+channel]*(1-ax)+
            pixels[b+channel]*ax;

          const bottom=
            pixels[c+channel]*(1-ax)+
            pixels[d+channel]*ax;

          result[out+channel]=
            top*(1-ay)+bottom*ay;
        }

        result[out+3]=255;
      }
    }

    return result;
  }

  async function ppiHtLoadSource(id){

    const response=await fetch(
      previewUrl(id,1024,512),
      {
        credentials:'same-origin',
        cache:'no-cache',
        redirect:'error'
      }
    );

    if(!response.ok){
      throw new Error(
        'Panoramavorschau nicht verfügbar'
      );
    }

    const blob=await response.blob();

    if(!/^image\/(?:jpeg|png|webp)$/i.test(blob.type)){
      throw new Error(
        'Ungültiges Vorschauformat'
      );
    }

    if(blob.size>8*1024*1024){
      throw new Error(
        'Panoramavorschau zu groß'
      );
    }

    let image=null;
    let objectUrl=null;

    try{

      if(typeof createImageBitmap==='function'){

        try{
          image=await createImageBitmap(blob);
        }catch(_){}
      }

      if(!image){

        objectUrl=URL.createObjectURL(blob);

        image=await new Promise((resolve,reject)=>{

          const img=new Image();

          img.onload=()=>resolve(img);
          img.onerror=reject;

          img.src=objectUrl;
        });
      }

      const iw=image.width;
      const ih=image.height;

      // A cropped or non-spherical preview is not
      // suitable for reconstructing the camera view.

      if(!iw || !ih ||
         Math.abs(iw/ih-2)>.015 ||
         iw>2048 || ih>1024){

        throw new Error(
          'Keine geeignete 2:1-Panoramavorschau'
        );
      }

      const canvas=document.createElement('canvas');

      canvas.width=iw;
      canvas.height=ih;

      const ctx=canvas.getContext('2d',{
        willReadFrequently:true
      });

      if(!ctx){
        throw new Error(
          'Canvas nicht verfügbar'
        );
      }

      ctx.drawImage(image,0,0);

      const data=ctx.getImageData(0,0,iw,ih);

      canvas.width=0;
      canvas.height=0;

      return data;

    }finally{

      image?.close?.();

      if(objectUrl){
        URL.revokeObjectURL(objectUrl);
      }
    }
  }

  function ppiHtSource(image){

    const id=Number(image.id);

    if(!Number.isSafeInteger(id) || id<=0){
      return Promise.reject(
        new Error('Ungültige Bild-ID')
      );
    }

    const key=JSON.stringify([
      id,
      image.etag||'',
      image.mtime||'',
      image.name||''
    ]);

    let entry=ppiHtSources.get(key);

    if(entry &&
       Date.now()-entry.created<60000){

      ppiHtSources.delete(key);
      ppiHtSources.set(key,entry);

      return entry.promise;
    }

    ppiHtSources.delete(key);

    entry={
      created:Date.now(),
      promise:null
    };

    entry.promise=ppiHtLoadSource(id).then(
      data=>({
        data,
        thumbnails:new Map()
      })
    );

    ppiHtSources.set(key,entry);

    while(ppiHtSources.size>ppiHtMaxSources){

      const oldest=
        ppiHtSources.keys().next().value;

      ppiHtSources.delete(oldest);
    }

    return entry.promise;
  }

  async function ppiHtRender(element,image,view){

    if(!element.isConnected)return;

    try{

      const source=await ppiHtSource(image);

      if(!element.isConnected)return;

      const key=JSON.stringify([
        view.yaw,
        view.pitch,
        view.fov
      ]);

      let pixels=source.thumbnails.get(key);

      if(!pixels){

        pixels=ppiHtProject(
          source.data,
          view,
          ppiHtWidth,
          ppiHtHeight
        );

        if(source.thumbnails.size>=40){

          source.thumbnails.delete(
            source.thumbnails.keys().next().value
          );
        }

        source.thumbnails.set(key,pixels);
      }

      const canvas=document.createElement('canvas');

      canvas.width=ppiHtWidth;
      canvas.height=ppiHtHeight;

      canvas.setAttribute('aria-hidden','true');

      const ctx=canvas.getContext('2d');

      if(!ctx)throw new Error('Canvas fehlt');

      ctx.putImageData(
        new ImageData(
          pixels,ppiHtWidth,ppiHtHeight
        ),
        0,0
      );

      if(!element.isConnected)return;

      element.replaceChildren(canvas);

      element.dataset.state='ready';

      element.title='Gespeicherte Highlight-Ansicht';

    }catch(error){

      if(!element.isConnected)return;

      element.dataset.state='error';

      element.textContent='☆';

      element.title=
        'Highlight-Vorschau nicht verfügbar';
    }
  }

  function ppiHtSchedule(element){

    const task=element.ppiHtTask;

    if(!task)return;

    delete element.ppiHtTask;

    ppiHtQueue=ppiHtQueue.catch(()=>{}).then(
      ()=>new Promise(resolve=>{

        const run=()=>{
          ppiHtRender(
            element,task.image,task.view
          ).finally(resolve);
        };

        if(typeof requestIdleCallback==='function'){
          requestIdleCallback(run,{timeout:250});
        }else{
          setTimeout(run,0);
        }
      })
    );
  }

  function ppiHtResetObserver(){

    ppiHtObserver?.disconnect();

    ppiHtObserver=null;

    if(typeof IntersectionObserver==='function'){

      ppiHtObserver=new IntersectionObserver(
        entries=>{

          for(const entry of entries){

            if(!entry.isIntersecting)continue;

            ppiHtObserver?.unobserve(
              entry.target
            );

            ppiHtSchedule(entry.target);
          }
        },
        {rootMargin:'80px'}
      );
    }
  }

  function ppiHtCreate(image,view){

    const element=document.createElement('span');

    element.className='ppi-highlight-thumbnail';

    element.dataset.state='loading';

    element.setAttribute('aria-hidden','true');

    element.textContent='…';

    if(!ppiHtValid(view)){

      element.dataset.state='error';
      element.textContent='☆';

      return element;
    }

    // Snapshot the saved values, not the live camera.

    element.ppiHtTask={
      image,
      view:{
        yaw:view.yaw,
        pitch:view.pitch,
        fov:view.fov
      }
    };

    if(ppiHtObserver){

      ppiHtObserver.observe(element);

    }else{

      // Fallback for older browsers.
      ppiHtSchedule(element);
    }

    return element;
  }

  /* END PPI HIGHLIGHT THUMBNAILS V1 */

  function ppiRenderHighlightInformation(){

    const host=byId('ppi-step-highlights');

    const sidebar=byId('ppi-highlight-panorama-list');

    const select=byId('ppi-highlight-panorama-select');

    const content=byId('ppi-highlight-management-content');

    if(!host || !sidebar ||
       !select || !content || !active)return;

    const tour=active;

    // PPI HIGHLIGHT MANAGEMENT V2.1
    // Only list panoramas containing highlights.
    const images=Array.isArray(tour.images)
      ? tour.images.filter(image=>
          Array.isArray(image.highlights) &&
          image.highlights.length>0
        )
      : [];

    const tourId=String(tour.id);

    const count=image=>Array.isArray(image.highlights)
      ? image.highlights.length
      : 0;

    // Remember the selected panorama within the same tour.

    if(host.ppiTourId!==tourId){

      host.ppiTourId=tourId;
      host.ppiSelected=null;
    }

    let selected=images.find(
      image=>String(image.id)===host.ppiSelected
    );

    if(!selected){

      selected=images.find(
        image=>count(image)>0
      ) || images[0] || null;
    }

    const selectedId=selected
      ? String(selected.id)
      : '';

    host.ppiSelected=selectedId;

    ppiSyncPanoramaDesignControls(tour);

    const signature=ppiHighlightInfoSignature(tour);

    let panel=byId('ppi-design-highlight-information');

    if(panel &&
       panel.ppiTour===tour &&
       panel.ppiSignature===signature &&
       panel.ppiSelected===selectedId){

      return;
    }

    ppiHtResetObserver();

    const previousScroll=sidebar.scrollTop;
    sidebar.replaceChildren();
    select.replaceChildren();

    const total=images.reduce(
      (sum,image)=>sum+count(image),0
    );

    byId('ppi-highlight-management-summary')
      .textContent=
        images.length+' Panoramen · '+
        total+' Highlights';

    function choose(id,focusCard=false){

      if(id===host.ppiSelected)return true;

      if(!ppiHighlightCanLeave()){

        select.value=host.ppiSelected;
        return false;
      }

      host.ppiSelected=id;

      ppiRenderHighlightInformation();

      if(focusCard){

        sidebar.querySelector(
          '[aria-pressed="true"]'
        )?.focus({preventScroll:true});
      }

      return true;
    }

    for(const image of images){

      const id=String(image.id);

      const amount=count(image);

      const label=amount===1
        ? '1 Highlight'
        : amount+' Highlights';

      const option=document.createElement('option');

      option.value=id;

      option.textContent=
        (image.name||'Panorama')+' · '+label;

      select.append(option);

      const card=document.createElement('button');

      card.type='button';

      card.className='ppi-highlight-panorama-card';

      card.setAttribute(
        'aria-pressed',
        String(id===selectedId)
      );

      card.title=image.name||'Panorama';

      const picture=document.createElement('img');

      picture.loading='lazy';
      picture.decoding='async';
      picture.alt='';

      // Reuse the existing authenticated Nextcloud preview.
      // Never load a full panorama just for the list.

      picture.src=previewUrl(image.id,180,102);

      const text=document.createElement('span');

      text.className='ppi-highlight-panorama-card-text';

      const name=document.createElement('span');

      name.className='ppi-highlight-panorama-card-name';

      name.textContent=image.name||'Panorama';

      const number=document.createElement('span');

      number.className='ppi-highlight-panorama-card-count';

      number.textContent=label;

      text.append(name,number);

      card.append(picture,text);

      card.addEventListener('click',()=>choose(id,true));

      const tile=document.createElement('div');

      tile.className='ppi-panorama-design-tile';

      tile.dataset.selected=
        card.getAttribute('aria-pressed');

      tile.append(
        card,
        ppiCreatePanoramaDesignSelect(tour,image)
      );

      sidebar.append(tile);
    }

    sidebar.scrollTop=previousScroll;
    host.querySelector(
      '.ppi-panorama-mobile-design'
    )?.remove();

    if(selected){

      const mobileDesign=document.createElement('div');

      mobileDesign.className=
        'ppi-panorama-mobile-design';

      const label=document.createElement('span');

      label.textContent='Highlight-Design';

      mobileDesign.append(
        label,
        ppiCreatePanoramaDesignSelect(tour,selected)
      );

      select.after(mobileDesign);
    }

    select.value=selectedId;

    select.disabled=!images.length;

    select.onchange=()=>choose(select.value);
    // Keep the existing leave guard and selected panorama as the only source of truth.
    byId('ppi-hc')?.remove();
    if(selected){
      const nav=document.createElement('div');
      nav.id='ppi-hc';
      const index=images.indexOf(selected);
      const rail=document.createElement('div');
      rail.className='hc-rail';
      const grid=document.createElement('div');
      grid.className='hc-grid';grid.id='ppi-hc-grid';grid.hidden=true;
      const current=document.createElement('strong');
      current.textContent='Panorama '+(index+1)+' von '+images.length;
      current.setAttribute('aria-live','polite');
      function go(n){
        const id=String(images[(n+images.length)%images.length].id);
        if(id===selectedId){expand(false);return;}
        if(choose(id))byId('ppi-hc')?.focus({preventScroll:true});
      }
      function control(text,title,fn){
        const b=document.createElement('button');
        b.type='button';b.textContent=text;b.setAttribute('aria-label',title);
        b.onclick=fn;return b;
      }
      function tile(n){
        const image=images[n];
        const b=control('','Panorama '+(n+1)+' · '+count(image)+' Highlights',()=>go(n));
        b.className='hc-tile';
        b.setAttribute('aria-pressed',String(n===index));
        const pic=document.createElement('img');
        pic.alt='';pic.loading='lazy';pic.decoding='async';
        pic.src=previewUrl(image.id,180,102);
        const num=document.createElement('span'),stars=document.createElement('span');
        num.textContent=n+1;stars.textContent='★ '+count(image);
        b.append(pic,num,stars);return b;
      }
      const all=control('▦  Alle','Panoramaübersicht',()=>expand(grid.hidden));
      function expand(open){
        if(open && !grid.childElementCount)images.forEach((_,n)=>grid.append(tile(n)));
        grid.hidden=!open;rail.hidden=open;
        all.textContent=open?'Schließen':'▦  Alle';
        all.setAttribute('aria-expanded',String(open));
      }
      all.setAttribute('aria-controls',grid.id);
      nav.tabIndex=-1;
      const center=tile(index);
      center.onclick=()=>expand(true);
      center.setAttribute('aria-label',current.textContent+' · Übersicht öffnen');
      rail.append(center);
      if(images.length>1){
        for(const dir of [-1,1]){
          const side=tile((index+dir+images.length)%images.length);
          side.classList.add(dir<0?'left':'right');side.tabIndex=-1;
          const arrow=control(dir<0?'‹':'›',dir<0?'Vorheriges Panorama':'Nächstes Panorama',()=>go(index+dir));
          arrow.className=dir<0?'hc-back':'hc-next';
          rail.append(side,arrow);
        }
        let start=null;
        rail.onpointerdown=e=>{
          if(!e.isPrimary || e.button!==0){start=null;return;}
          start={id:e.pointerId,x:e.clientX,y:e.clientY};
        };
        rail.onpointercancel=()=>{start=null;};
        rail.ondragstart=()=>false;
        rail.onpointerup=e=>{
          if(!start||start.id!==e.pointerId)return;
          const dx=e.clientX-start.x,dy=e.clientY-start.y;start=null;
          if(Math.abs(dx)<36 || Math.abs(dx)<Math.abs(dy)*1.4)return;
          const mute=ev=>{ev.preventDefault();ev.stopImmediatePropagation();};
          rail.addEventListener('click',mute,{capture:true,once:true});
          setTimeout(()=>rail.removeEventListener('click',mute,true),400);
          go(index+(dx<0?1:-1));
        };
      }
      expand(false);
      nav.append(rail,current,all,grid);
      select.after(nav);
    }


    // Reuse the proven description editor, but render
    // only the selected panorama's highlights.

    content.replaceChildren();

    panel=document.createElement('section');

    panel.id='ppi-design-highlight-information';

    panel.ppiTour=tour;
    panel.ppiSignature=signature;
    panel.ppiSelected=selectedId;

    Object.assign(panel.style,{
      display:'block',
      boxSizing:'border-box',
      minWidth:'0',
      width:'100%',
      padding:'12px',
      border:'1px solid var(--color-border)',
      borderRadius:'9px'
    });

    const heading=document.createElement('h3');

    heading.textContent=selected
      ? selected.name||'Panorama'
      : 'Keine Highlights vorhanden';

    heading.style.overflowWrap='anywhere';
    heading.style.margin='0 0 8px';

    panel.append(heading);

    const panoramas=selected && count(selected)
      ? [selected]
      : [];

    const hint=document.createElement('p');

    hint.textContent=!selected
      ? 'Setze zuerst Highlights unter Tour bearbeiten.'
      : count(selected)
        ? 'Individuelle Informationstexte bearbeiten.'
        : 'Dieses Panorama enthält noch keine Highlights.';

    hint.style.opacity='.8';

    panel.append(hint);

    ppiHighlightArrangeDesign(
      tour,selected,sidebar,panel,heading,hint
    );


    /* PPI HIGHLIGHT CAMERA ENABLED V1 */

    function actionButton(title,text){

      const button=document.createElement('button');

      button.type='button';
      button.title=title;
      button.setAttribute('aria-label',title);
      button.textContent=text;

      return button;
    }

    function trashIcon(button){

      const ns='http://www.w3.org/2000/svg';

      const svg=document.createElementNS(ns,'svg');

      svg.setAttribute('viewBox','0 0 24 24');
      svg.setAttribute('width','16');
      svg.setAttribute('height','16');
      svg.setAttribute('fill','none');
      svg.setAttribute('stroke','currentColor');
      svg.setAttribute('stroke-width','1.8');
      svg.setAttribute('stroke-linecap','round');
      svg.setAttribute('stroke-linejoin','round');
      svg.setAttribute('aria-hidden','true');

      const path=document.createElementNS(ns,'path');

      path.setAttribute(
        'd',
        'M3 6h18 M9 6V3h6v3 M5 6l1 15h12l1-15 M10 10v7 M14 10v7'
      );

      svg.append(path);
      button.append(svg);
    }

    for(const image of panoramas){

      const group=document.createElement('div');

      group.className='ppi-highlight-action-group';

      const title=document.createElement('strong');

      title.textContent=image.highlights.length+
        (image.highlights.length===1
          ? ' Highlight'
          : ' Highlights');

      group.append(title);

      image.highlights.forEach((initial,index)=>{

        const row=document.createElement('div');

        row.className='ppi-highlight-action-row';

        const details=document.createElement('details');

        details.open=image.highlights.length===1;

        const summary=document.createElement('summary');

        const name=document.createElement('span');

        name.className='ppi-highlight-action-name';

        const status=document.createElement('small');

        status.className='ppi-highlight-action-description';

        const summaryBody=document.createElement('span');

        summaryBody.className=
          'ppi-highlight-thumbnail-summary';

        const summaryText=document.createElement('span');

        summaryText.className=
          'ppi-highlight-thumbnail-text';

        summaryText.append(name,status);

        summaryBody.append(
          ppiHtCreate(image,initial),
          summaryText
        );

        summary.append(summaryBody);
        details.append(summary);

        // Actions are siblings of details, not children
        // of summary. Clicking them cannot toggle details.

        const actions=document.createElement('div');

        actions.className='ppi-highlight-quick-actions';

        const camera=document.createElement('input');

        camera.type='checkbox';

        camera.title=
          'Automatische Kameraführung berücksichtigen';

        camera.setAttribute(
          'aria-label',camera.title
        );

        const rename=actionButton(
          'Highlight umbenennen','Aa'
        );

        const remove=actionButton(
          'Highlight löschen',''
        );

        remove.classList.add(
          'ppi-highlight-action-delete'
        );

        trashIcon(remove);

        /* PPI HIGHLIGHT VISIBILITY V3.2 */

        const visibility=document.createElement('input');

        visibility.type='checkbox';

        function toggleWithIcon(input,kind){

          const wrap=document.createElement('label');

          wrap.className='ppi-highlight-option';

          const ns='http://www.w3.org/2000/svg';

          const svg=document.createElementNS(ns,'svg');

          svg.setAttribute('viewBox','0 0 24 24');
          svg.setAttribute('width','14');
          svg.setAttribute('height','14');
          svg.setAttribute('fill','none');
          svg.setAttribute('stroke','currentColor');
          svg.setAttribute('stroke-width','1.8');
          svg.setAttribute('stroke-linecap','round');
          svg.setAttribute('stroke-linejoin','round');
          svg.setAttribute('aria-hidden','true');
          svg.setAttribute('focusable','false');

          const path=document.createElementNS(ns,'path');

          path.setAttribute(
            'd',
            kind==='camera'
              ? 'M3 5h12v14H3z M15 10l6-4v12l-6-4'
              : 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z'
          );

          svg.append(path);

          if(kind==='eye'){

            const circle=document.createElementNS(ns,'circle');

            circle.setAttribute('cx','12');
            circle.setAttribute('cy','12');
            circle.setAttribute('r','3');

            svg.append(circle);
          }

          wrap.append(svg,input);

          return wrap;
        }

        const cameraWrap=toggleWithIcon(camera,'camera');

        const visibilityWrap=toggleWithIcon(visibility,'eye');

        actions.append(
          cameraWrap,visibilityWrap,rename,remove
        );

        const descriptionEditor=document.createElement('div');

        descriptionEditor.className=
          'ppi-highlight-description-editor';

        const field=document.createElement('textarea');

        field.rows=4;
        field.maxLength=1000;

        field.value=initial.description||'';
        field.defaultValue=field.value;

        field.placeholder=
          'Individuellen Informationstext eingeben …';

        field.setAttribute(
          'aria-label',
          'Beschreibung des Highlights'
        );

        const footer=document.createElement('div');

        footer.className=
          'ppi-highlight-description-footer';

        const counter=document.createElement('small');

        const save=actionButton(
          'Beschreibung speichern','Speichern'
        );

        save.classList.add('primary');

        const cancel=actionButton(
          'Änderungen verwerfen','Abbrechen'
        );

        footer.append(counter,cancel,save);

        descriptionEditor.append(field,footer);

        details.append(descriptionEditor);

        /* PPI INDIVIDUAL HIGHLIGHT DESIGN CONTROL V1 */

        const designControl=document.createElement('label');

        designControl.className=
          'ppi-individual-highlight-design';

        const designLabel=document.createElement('span');

        designLabel.textContent='Highlight-Design';

        const designSelect=document.createElement('select');

        designSelect.setAttribute(
          'aria-label',
          'Design für '+ppiHighlightName(initial,index)
        );

        for(const [value,label] of ppiPanoramaDesignOptions){

          const option=document.createElement('option');

          option.value=value;

          option.textContent=value
            ? label
            : 'Panorama-Standard';

          designSelect.append(option);
        }

        designSelect.addEventListener('change',async()=>{

          await perform(
            'design',designSelect.value
          );
        });

        designControl.append(
          designLabel,designSelect
        );

        /* PPI INDIVIDUAL HIGHLIGHT LAYOUT V1.1 */

        const rightControls=document.createElement('div');

        rightControls.className=
          'ppi-highlight-right-controls';

        rightControls.append(actions,designControl);

        row.append(details,rightControls);

        group.append(row);

        function refresh(){

          const view=image.highlights?.[index];

          if(!view)return;

          name.textContent=
            '★ '+ppiHighlightName(view,index)+
            ' · '+Number(view.fov).toFixed(0)+'°';

          const drives=view.cameraEnabled!==false;
          const shows=view.visible!==false;

          const mode=drives
            ? (shows?'Anfahren & anzeigen':'Nur anfahren')
            : (shows?'Nur anzeigen':'Inaktiv');

          status.textContent=mode+
            (view.description?' · Text':'');

          status.title=mode+' · '+
            (view.description
              ? 'Beschreibung vorhanden'
              : 'Keine Beschreibung');

          camera.checked=view.cameraEnabled!==false;

          visibility.checked=view.visible!==false;

          designSelect.value=ppiPanoramaDesignValue(
            view.highlightStyle
          );

          designSelect.setAttribute(
            'aria-label',
            'Design für '+ppiHighlightName(view,index)
          );

          designControl.dataset.individual=
            String(Boolean(designSelect.value));

          visibility.title=visibility.checked
            ? 'Anzeigen aktiv – Anzeige deaktivieren'
            : 'Anzeigen inaktiv – Anzeige aktivieren';

          visibility.setAttribute(
            'aria-label',visibility.title
          );

          visibilityWrap.title=visibility.title;

          camera.title=camera.checked
            ? 'Kameraführung aktiv – deaktivieren'
            : 'Nur anzeigen – Kameraführung aktivieren';

          camera.title=camera.checked
            ? 'Anfahren aktiv – Kameraführung deaktivieren'
            : 'Anfahren inaktiv – Kameraführung aktivieren';

          camera.setAttribute(
            'aria-label',camera.title
          );

          cameraWrap.title=camera.title;
        }

        function updateField(){

          const length=Array.from(
            field.value.replace(/\r\n?/g,'\n')
          ).length;

          counter.textContent=length+' / 500';

          field.setCustomValidity('');

          const dirty=field.value!==field.defaultValue;

          const valid=ppiHighlightDescription(
            field.value
          )!==null;

          save.disabled=!dirty || !valid;
          cancel.disabled=!dirty;

          counter.style.color=valid
            ? ''
            : 'var(--color-error)';
        }

        async function perform(operation,value){

          if(ppiHighlightInfoSave.busy ||
             !panel.isConnected ||
             active!==tour){

            refresh();
            return false;
          }

          const expected=image.highlights?.[index];

          if(!expected)return false;

          panel.inert=true;

          try{

            const updated=await ppiHighlightInfoSave(
              tour,image,index,expected,value,operation
            );

            if(operation==='delete'){

              panel.ppiSignature=null;

              if(active===tour){
                ppiRenderHighlightInformation();
              }

            }else if(panel.isConnected){

              if(operation==='description'){

                field.value=updated.description||'';

                field.defaultValue=field.value;
              }

              panel.ppiSignature=
                ppiHighlightInfoSignature(tour);

              refresh();
              updateField();
            }

            return true;

          }catch(error){

            notify(
              'Highlight nicht gespeichert: '+
              error.message,
              true
            );

            refresh();

            return false;

          }finally{

            panel.inert=false;
          }
        }

        camera.addEventListener('change',async()=>{

          const value=camera.checked;

          await perform('camera',value);

          if(camera.isConnected){
            camera.focus({preventScroll:true});
          }
        });

        visibility.addEventListener('change',async()=>{

          const value=visibility.checked;

          await perform('visible',value);

          if(visibility.isConnected){
            visibility.focus({preventScroll:true});
          }
        });

        rename.addEventListener('click',async()=>{

          const view=image.highlights?.[index];

          if(!view || ppiHighlightInfoSave.busy)return;

          const value=window.prompt(
            'Highlight umbenennen (max. 80 Zeichen)',
            view.name||''
          );

          if(value===null)return;

          if(!ppiHighlightRenameItems(
            [view],0,value
          )){

            notify(
              'Bitte maximal 80 Zeichen ohne Steuerzeichen eingeben.',
              true
            );

            return;
          }

          await perform('rename',value);

          if(rename.isConnected){
            rename.focus({preventScroll:true});
          }
        });

        remove.addEventListener('click',async()=>{

          if(ppiHighlightInfoSave.busy)return;

          // Never destroy unsaved description drafts.

          const dirty=Array.from(
            panel.querySelectorAll('textarea')
          ).some(
            input=>input.value!==input.defaultValue
          );

          if(dirty){

            notify(
              'Bitte zuerst die geänderten Beschreibungen speichern oder verwerfen.',
              true
            );

            return;
          }

          const view=image.highlights?.[index];

          if(!view)return;

          if(!confirm(
            'Highlight „'+ppiHighlightName(view,index)+
            '“ einschließlich seiner Beschreibung löschen?'
          ))return;

          await perform('delete',null);
        });

        field.addEventListener('input',updateField);

        cancel.addEventListener('click',()=>{

          field.value=field.defaultValue;

          updateField();
        });

        save.addEventListener('click',async()=>{

          await perform(
            'description',field.value
          );
        });

        field.addEventListener('keydown',event=>{

          if(event.isComposing)return;

          if((event.ctrlKey||event.metaKey) &&
             event.key==='Enter'){

            event.preventDefault();

            if(!save.disabled)save.click();
          }
        });

        refresh();
        updateField();
      });

      panel.append(group);
    }

    /* END PPI HIGHLIGHT CAMERA ENABLED V1 */

    content.append(panel);
  }

  /* END PPI HIGHLIGHT DESCRIPTIONS V1 */

  byId('ppi-design-highlights').addEventListener(
    'change',event=>{

      if(!active)return;

      active.display={
        ...currentDesign(),
        showHighlights:event.target.checked
      };

      ppiTourAutoSchedule();
    }
  );

  /* PPI LANDING PREVIEW NAMES V1 */

  function ppiSyncLandingPinNames(){

    /* PPI TOUR PREVIEW MENU V29 */

    const highlightOption=byId(
      'ppi-landing-preview-highlights-option'
    );

    const namesOption=byId(
      'ppi-landing-preview-names-option'
    );

    const highlightField=byId(
      'ppi-design-landing-highlights-hidden'
    );

    const previewEnabled=byId(
      'ppi-design-landing-preview'
    ).checked;

    if(highlightOption && namesOption && highlightField){

      if(namesOption.nextElementSibling!==highlightOption){
        namesOption.after(highlightOption);
      }

      highlightField.disabled=!previewEnabled;

      highlightOption.style.opacity=
        previewEnabled ? '1' : '.45';
    }

    /* END PPI TOUR PREVIEW MENU V29 */



    const enabled=
      byId('ppi-design-landing-preview').checked;

    const field=byId('ppi-design-landing-names');

    field.disabled=!enabled;

    byId('ppi-landing-preview-names-option')
      .dataset.disabled=String(!enabled);
  }

  byId('ppi-design-landing-names').addEventListener(
    'change',event=>{

      if(!active)return;

      active.display={
        ...currentDesign(),
        showLandingPinNames:event.target.checked
      };

      ppiTourAutoSchedule();
    }
  );

  /* END PPI LANDING PREVIEW NAMES V1 */

  /* PPI LANDING PREVIEW SETTING V1 */

  byId('ppi-design-landing-preview').addEventListener(
    'change',event=>{

      if(!active)return;

      active.display={
        ...currentDesign(),
        showLandingPreview:event.target.checked
      };

      ppiSyncLandingPinNames();
      ppiTourAutoSchedule();
    }
  );

  /* END PPI LANDING PREVIEW SETTING V1 */

  byId('ppi-design-highlight-style').addEventListener('change',()=>{
    if(!active)return;
    const highlightStyle=ppiNormalizeHighlightStyle(byId('ppi-design-highlight-style').value);
    active.display={...currentDesign(),highlightStyle};
    ppiRefreshHighlightStyle();
    ppiTourAutoSchedule();
  });

  /* PPI LANDING HIGHLIGHT VISIBILITY V28 */

  byId('ppi-design-landing-highlights-hidden')
    .addEventListener('change',event=>{

      if(!active)return;

      active.display={
        ...currentDesign(),
        showLandingHighlights:event.target.checked
      };

      ppiTourAutoSchedule();
    });

  /* END PPI LANDING HIGHLIGHT VISIBILITY V28 */

  /* PPI TRANSITION CONTROL EVENTS V4C */

  function ppiTransitionControlChanged(){
    if(!active || byId('ppi-step-design').hidden)return;

    active.display={
      ...currentDesign(),
      ...ppiReadTransitionSettings()
    };

    ppiRenderTransitionSettings(active.display);
    ppiTourAutoSchedule();
  }

  root.querySelectorAll(
    'input[name="ppi-design-transition"]'
  ).forEach(input=>{
    input.addEventListener(
      'change',
      ppiTransitionControlChanged
    );
  });

  byId('ppi-design-transition-duration')
    .addEventListener(
      'input',
      ppiTransitionControlChanged
    );

  byId('ppi-planet').addEventListener('input',ppiTransitionControlChanged);
  /* END PPI TRANSITION CONTROL EVENTS V4C */

  /* PPI ANIMATED TRANSITION PREVIEWS V4G */

  function ppiPreviewDuration(mode,display){

    if(mode==='standard')return 1100;

    return ppiNormalizeTransitionDurations(
      display
    )[mode] || 800;
  }

  function ppiPreviewFrame(mode,progress){

    const p=Math.max(
      0,Math.min(1,progress)
    );

    const eased=
      p<0.5
        ? 2*p*p
        : 1-Math.pow(-2*p+2,2)/2;

    const frame={
      oldOpacity:1,
      newOpacity:1,
      oldScale:1,
      newScale:1,
      radius:0,
      spinnerOpacity:0,
      spinnerAngle:0
    };

    if(mode==='fade'){

      frame.oldOpacity=1-eased;

    }else if(mode==='motion'){

      frame.oldOpacity=1-eased;
      frame.oldScale=1+0.22*eased;
      frame.newScale=1.12-0.12*eased;

    }else if(mode==='iris'){

      frame.radius=
        (Math.hypot(180,76)/2+2)*eased;

    }else{

      frame.oldOpacity=
        p<0.55
          ? 1
          : Math.max(0,1-(p-0.55)/0.45);

      frame.spinnerOpacity=
        p<0.55
          ? Math.min(1,p*12)
          : Math.max(0,1-(p-0.55)/0.25);

      frame.spinnerAngle=p*540;
    }

    /* PPI PREVIEW EXACT ENDPOINT V4G1 */

    if(p===1){

      if(mode==='standard' || mode==='fade' || mode==='motion'){
        frame.oldOpacity=0;
      }

      frame.spinnerOpacity=0;
      frame.newScale=1;

      if(mode==='motion'){
        frame.oldScale=1.22;
      }
    }

    /* END PPI PREVIEW EXACT ENDPOINT V4G1 */

    return frame;
  }

  function ppiInstallTransitionPreviews(){

    const section=byId(
      'ppi-design-transition-section'
    );

    if(!section)return;

    if(section.dataset.ppiPreviewV4g==='1'){
      return;
    }

    section.dataset.ppiPreviewV4g='1';

    const svgNS='http://www.w3.org/2000/svg';

    const reduced=window.matchMedia(
      '(prefers-reduced-motion: reduce)'
    );

    let running=null;
    let sequence=0;

    function element(name,attributes={},parent=null){

      const node=document.createElementNS(
        svgNS,name
      );

      for(const [key,value] of Object.entries(
        attributes
      )){
        node.setAttribute(key,String(value));
      }

      if(parent)parent.appendChild(node);

      return node;
    }

    function landscape(parent,alternate){

      element('rect',{
        width:180,
        height:76,
        fill:alternate?'#b9dbe9':'#a5c9de'
      },parent);

      element('circle',{
        cx:alternate?145:34,
        cy:13,
        r:7,
        fill:'#fff0bc'
      },parent);

      element('path',{
        d:alternate
          ? 'M0 43L30 19L57 38L98 8L143 36L180 20V76H0Z'
          : 'M0 39L25 14L60 42L83 11L125 43L180 22V76H0Z',
        fill:alternate?'#819a9d':'#879e98'
      },parent);

      element('path',{
        d:alternate
          ? 'M0 49Q45 32 91 47T180 42V76H0Z'
          : 'M0 46Q48 31 90 47T180 43V76H0Z',
        fill:alternate?'#729c65':'#668d52'
      },parent);

      element('path',{
        d:alternate
          ? 'M0 58Q90 43 180 56V76H0Z'
          : 'M0 58Q75 43 180 59V76H0Z',
        fill:alternate?'#679eaf':'#8baa64'
      },parent);

      element('path',{
        d:alternate
          ? 'M0 68Q85 59 180 67V76H0Z'
          : 'M0 66Q85 55 180 65V76H0Z',
        fill:alternate?'#9eb879':'#94ad70'
      },parent);

      element('path',{
        d:alternate
          ? 'M63 76L87 61H94L119 76Z'
          : 'M49 76L83 46H91L125 76Z',
        fill:'#c9b99a'
      },parent);

      for(const x of (
        alternate?[20,154]:[35,145]
      )){

        element('path',{
          d:`M${x-7} 64L${x} 37L${x+7} 64Z`,
          fill:'#416b42'
        },parent);
      }
    }

    function stop(){

      const state=running;

      running=null;

      if(!state)return;

      if(state.raf){
        cancelAnimationFrame(state.raf);
        state.raf=0;
      }

      if(state.holdTimer){
        clearTimeout(state.holdTimer);
        state.holdTimer=0;
      }

      state.overlay.remove();
    }

    function centeredScale(scale){

      return 'translate(90 38) scale('+
        scale+') translate(-90 -38)';
    }

    function renderFrame(state,progress){

      const frame=ppiPreviewFrame(
        state.mode,progress
      );

      state.oldImage.setAttribute(
        'opacity',frame.oldOpacity
      );

      state.oldImage.setAttribute(
        'transform',
        centeredScale(frame.oldScale)
      );

      state.newImage.setAttribute(
        'transform',
        centeredScale(frame.newScale)
      );

      if(state.iris){

        state.iris.setAttribute(
          'r',frame.radius
        );
      }

      if(state.spinner){

        state.spinner.setAttribute(
          'opacity',frame.spinnerOpacity
        );

        state.spinner.setAttribute(
          'transform',
          'rotate('+frame.spinnerAngle+' 90 38)'
        );
      }
    }

    function start(card){

      if(
        !active ||
        document.hidden ||
        reduced.matches ||
        byId('ppi-step-design').hidden
      ){
        return;
      }

      const input=card.querySelector(
        'input[name="ppi-design-transition"]'
      );

      const art=card.querySelector(
        '.ppi-transition-art'
      );

      if(!input || !art)return;

      if(running?.card===card)return;

      stop();

      const mode=ppiNormalizeTransition(
        input.value
      );

      const duration=ppiPreviewDuration(
        mode,currentDesign()
      );

      const overlay=element('g',{
        'data-ppi-preview-v4g':'1',
        'aria-hidden':'true',
        'pointer-events':'none'
      });

      let iris=null;
      let spinner=null;
      let oldImage=null;
      let newImage=null;

      try{

        // The illustration is entirely local.
        // No network requests or WebGL resources.
        const defs=element('defs',{},overlay);

        const clipId=
          'ppi-preview-clip-v4g-'+(++sequence);

        const clip=element('clipPath',{
          id:clipId,
          clipPathUnits:'userSpaceOnUse'
        },defs);

        element('rect',{
          x:0,y:0,
          width:180,height:76
        },clip);

        const stage=element('g',{
          'clip-path':'url(#'+clipId+')'
        },overlay);

        if(mode==='iris'){

          oldImage=element('g',{},stage);

          landscape(oldImage,false);

          const irisId=
            'ppi-preview-iris-v4g-'+sequence;

          const irisClip=element('clipPath',{
            id:irisId,
            clipPathUnits:'userSpaceOnUse'
          },defs);

          iris=element('circle',{
            cx:90,cy:38,r:0
          },irisClip);

          newImage=element('g',{
            'clip-path':'url(#'+irisId+')'
          },stage);

          landscape(newImage,true);

        }else{

          newImage=element('g',{},stage);
          landscape(newImage,true);

          oldImage=element('g',{},stage);
          landscape(oldImage,false);
        }

        if(mode==='standard'){

          spinner=element('g',{
            opacity:0
          },stage);

          element('circle',{
            cx:90,cy:38,r:11,
            fill:'#17212c',
            opacity:.8
          },spinner);

          element('circle',{
            cx:90,cy:38,r:7,
            fill:'none',
            stroke:'#ffffff',
            'stroke-width':2,
            'stroke-dasharray':'22 22',
            'stroke-linecap':'round'
          },spinner);
        }

        const state={
          card,
          art,
          overlay,
          oldImage,
          newImage,
          iris,
          spinner,
          mode,
          duration,
          tour:active,
          raf:0,
          holdTimer:0,
          started:null
        };

        renderFrame(state,0);

        art.appendChild(overlay);

        running=state;

        function tick(timestamp){

          if(running!==state)return;

          if(
            document.hidden ||
            reduced.matches ||
            state.tour!==active ||
            !art.isConnected ||
            byId('ppi-step-design').hidden ||
            !art.getClientRects().length
          ){

            stop();
            return;
          }

          if(state.started===null){

            state.started=timestamp;
          }

          const elapsed=timestamp-state.started;

          /* PPI PREVIEW HOLD OPTIMIZATION V4H3 */

          if(elapsed>=state.duration){

            // Draw the final frame exactly once.
            renderFrame(state,1);

            state.raf=0;

            const remaining=Math.max(
              0,state.duration+350-elapsed
            );

            if(remaining===0){

              stop();

            }else{

              state.holdTimer=setTimeout(()=>{

                if(running===state){
                  stop();
                }

              },remaining);
            }

            return;
          }

          /* END PPI PREVIEW HOLD OPTIMIZATION V4H3 */

          renderFrame(
            state,
            elapsed/state.duration
          );

          state.raf=requestAnimationFrame(tick);
        }

        state.raf=requestAnimationFrame(tick);

      }catch(error){

        overlay.remove();

        stop();

        console.warn(
          'Photo Sphere: Uebergangsvorschau',
          error
        );
      }
    }

    for(const card of section.querySelectorAll(
      '.ppi-transition-card'
    )){

      const input=card.querySelector(
        'input[name="ppi-design-transition"]'
      );

      if(!input)continue;

      card.addEventListener(
        'pointerenter',
        event=>{

          if(
            event.pointerType==='mouse' ||
            event.pointerType==='pen'
          ){
            start(card);
          }
        }
      );

      card.addEventListener(
        'pointerleave',
        event=>{

          if(
            (
              event.pointerType==='mouse' ||
              event.pointerType==='pen'
            ) &&
            running?.card===card
          ){
            stop();
          }
        }
      );

      // Click also supports touch devices and replays
      // an already selected card without changing its value.
      input.addEventListener(
        'click',()=>start(card)
      );

      input.addEventListener(
        'focus',()=>{

          if(input.matches(':focus-visible')){
            start(card);
          }
        }
      );
    }

    document.addEventListener(
      'visibilitychange',()=>{

        if(document.hidden)stop();
      }
    );

    window.addEventListener(
      'pagehide',stop
    );

    reduced.addEventListener?.(
      'change',event=>{

        if(event.matches)stop();
      }
    );
  }

  ppiInstallTransitionPreviews();

  /* END PPI ANIMATED TRANSITION PREVIEWS V4G */

  function renderDesign(){
    const d=currentDesign();const select=byId('ppi-design-start');select.replaceChildren();
    ppiRenderTransitionSettings(d);
    for(const img of active.images){const opt=node('option',img.name);opt.value=String(img.id);select.append(opt);}
    select.value=String(active.images.some(img=>Number(img.id)===Number(d.startImageId))?d.startImageId:(active.images[0]?.id||''));
    byId('ppi-tour-name').value=String(active.name||'');

    byId('ppi-design-intro').value=String(d.introText||'');
    byId('ppi-design-size').value=String(Math.max(0,sizeSteps.indexOf(d.hotspotSize)));

    readZones(d.highlightZones);
    const highlightSizeIndex=
      sizeSteps.indexOf(d.highlightSize);

    byId('ppi-design-highlight-size').value=
      String(highlightSizeIndex<0?2:highlightSizeIndex);
    byId('ppi-design-pin-color').value=/^#[0-9a-fA-F]{6}$/.test(d.svgPinColor||'')?d.svgPinColor:'#1687bc';
    byId('ppi-design-style').value=d.hotspotStyle==='chat-pin'?'map-pin':(['classic','blue','map-pin','label-pin','outline-pin','gps-pin','you-pin'].includes(d.hotspotStyle)?d.hotspotStyle:'classic');
    byId('ppi-design-title').checked=Boolean(d.showTitle);
    byId('ppi-design-nav').checked=Boolean(d.showNavigation);
    byId('ppi-design-highlight-style').value=ppiNormalizeHighlightStyle(d.highlightStyle);
    byId('ppi-design-highlights').checked=d.showHighlights!==false;

    byId('ppi-design-landing-highlights-hidden').checked=
      d.showLandingHighlights!==false;


    const visibilityHost=
      byId('ppi-design-visitor-visibility');

    if(visibilityHost && active?.id){

      const tourId=active.id;

      mountTourVisitorMode(
        visibilityHost,
        active,
        ()=>active?.id===tourId
      );
    }

    byId('ppi-design-landing-preview').checked=
      d.showLandingPreview===true;

    byId('ppi-design-landing-names').checked=
      d.showLandingPinNames!==false;

    ppiSyncLandingPinNames();

    byId('ppi-design-watermark-enabled').checked=Boolean(d.watermarkEnabled);
    byId('ppi-design-watermark-choice').hidden=!d.watermarkEnabled;
    renderDesignWatermarks(d.watermarkId||'none');
    refreshDesignPreviews();
  }
  function renderDesignWatermarks(selectedId) {
    const wm = byId('ppi-design-watermark-id'); wm.replaceChildren();
    wm.disabled=Boolean(tourWatermarksRequest);
    wm.append(new Option('Wasserzeichen auswählen','none'));
    for (const entry of tourWatermarks) wm.append(new Option(entry.label,entry.id));
    if (selectedId!=='none' && !tourWatermarks.some(item=>item.id===selectedId)) {
      wm.append(new Option(tourWatermarksRequest?'Bisheriges Wasserzeichen':'Bisheriges Wasserzeichen – nicht mehr freigegeben',selectedId));
    }
    wm.value=selectedId;
    byId('ppi-design-watermark-info').textContent=tourWatermarksRequest?'Wasserzeichen werden geladen …'
      :tourWatermarks.length?'Nur vom Administrator freigegebene Wasserzeichen sind auswählbar.':'Aktuell wurden keine Wasserzeichen für Touren freigegeben.';
    refreshWatermarkThumbnail();
  }
  function refreshWatermarkThumbnail(){
    const enabled=byId('ppi-design-watermark-enabled').checked;
    const id=byId('ppi-design-watermark-id').value;
    const approved=enabled && tourWatermarks.some(entry=>entry.id===id);
    const img=byId('ppi-design-watermark-preview');
    const placeholder=byId('ppi-design-watermark-placeholder');
    img.hidden=!approved;
    placeholder.hidden=approved;
    if(approved){
      const endpoint=root.dataset.watermarkThumbnailUrl;
      const url=endpoint + (endpoint.includes('?')?'&':'?')+'id='+encodeURIComponent(id);
      if(img.getAttribute('src')!==url)img.src=url;
    } else {img.removeAttribute('src');}
    placeholder.textContent=!enabled?'Deaktiviert':id==='none'?'Kein Wasserzeichen':tourWatermarksRequest?'Vorschau wird geladen …':'Nicht freigegeben';
  }
  byId('ppi-design-watermark-enabled').addEventListener('change',()=>{
    byId('ppi-design-watermark-choice').hidden=!byId('ppi-design-watermark-enabled').checked;
    refreshWatermarkThumbnail();
  });
  byId('ppi-design-watermark-id').addEventListener('change',refreshWatermarkThumbnail);
  // Native color picker: Firefox may dispatch input, change or both.
  // Queue autosave only AFTER the input value is already updated.
  for (const eventType of ['input', 'change']) {
    byId('ppi-design-pin-color').addEventListener(eventType, () => {
      refreshDesignPreviews();
      ppiTourAutoSchedule();
    });
  }
  /* PPI SVG COLOR SINGLE CLICK 2026-11-24 */
  // Firefox may focus the fully transparent native color input on the first
  // click instead of opening its picker. Let the visible preview receive the
  // click and open the native picker directly while user activation is active.
  // The input remains in the DOM for keyboard access, color changes and autosave.
  {
    const colorInput = byId('ppi-design-pin-color');
    const colorPreview = colorInput.closest('.ppi-design-color-preview');
    if (!colorPreview) throw new Error('SVG-Farbvorschau nicht gefunden.');
    colorInput.style.pointerEvents = 'none';
    colorPreview.addEventListener('click', () => {
      try {
        if (typeof colorInput.showPicker === 'function') {
          colorInput.showPicker();
        } else {
          colorInput.click();
        }
      } catch (error) {
        // Older browsers may reject showPicker: use the native click fallback.
        colorInput.click();
      }
    });
  }

  root.querySelectorAll('[data-pin-color]').forEach(button=>button.addEventListener('click',()=>{
    byId('ppi-design-pin-color').value=button.dataset.pinColor;
    refreshDesignPreviews();
    ppiTourAutoSchedule();
  }));
  ['ppi-design-start','ppi-design-style','ppi-design-size'].forEach(id=>byId(id).addEventListener(id==='ppi-design-size'?'input':'change',refreshDesignPreviews));

  byId('ppi-design-highlight-size').addEventListener(
    'input',ppiRefreshHighlightStyle
  );

  // Lightweight description formatting: store only text, not user HTML.
  const descriptionField=byId('ppi-design-intro');
  const insertDescriptionText=(replacement)=>{
    const start=descriptionField.selectionStart,end=descriptionField.selectionEnd;
    if(descriptionField.value.length-(end-start)+replacement.length>descriptionField.maxLength){
      notify('Beschreibung: maximal 300 Zeichen.',true);return false;
    }
    descriptionField.setRangeText(replacement,start,end,'end');
    descriptionField.focus({preventScroll:true});
    descriptionField.dispatchEvent(new Event('input',{bubbles:true}));
    return true;
  };
  root.querySelectorAll('[data-intro-insert]').forEach(button=>button.addEventListener('click',()=>{
    const start=descriptionField.selectionStart,end=descriptionField.selectionEnd;
    const selected=descriptionField.value.slice(start,end);
    const action=button.dataset.introInsert;
    let insertion='';
    if(action==='bullet'||action==='number'){
      const lines=(selected||'Listenpunkt').split('\n');
      insertion=lines.map((line,i)=>(action==='bullet'?'- ':(i+1)+'. ')+line).join('\n');
      if(start>0&&descriptionField.value[start-1]!=='\n')insertion='\n'+insertion;
    }else if(action==='link'){
      const address=window.prompt('HTTPS- oder HTTP-Link eingeben:','https://');
      if(address===null)return;
      let url;
      try{url=new URL(address);if(!['http:','https:'].includes(url.protocol))throw Error('scheme');}
      catch(_e){notify('Bitte eine gültige HTTPS- oder HTTP-Adresse eingeben.',true);return;}
      insertion='['+(selected||'Linktext').replace(/[\[\]\r\n]/g,'')+']('+url.href+')';
    }
    if(insertion)insertDescriptionText(insertion);
  }));
  // Markdown list editing in the plain-text intro textarea.
  // Keep the stored description as text; the public renderer handles safe markup.
  descriptionField.addEventListener('keydown',event=>{
    if(event.defaultPrevented||event.isComposing||event.keyCode===229||
       (event.key!=='Enter'&&event.key!=='Backspace')||
       event.ctrlKey||event.metaKey||event.altKey||
       (event.key==='Enter'&&event.shiftKey))return;
    const start=descriptionField.selectionStart;
    if(start!==descriptionField.selectionEnd)return;
    const value=descriptionField.value;
    const lineStart=value.lastIndexOf('\n',start-1)+1;
    const lineEnd=value.indexOf('\n',start);
    const end=lineEnd<0?value.length:lineEnd;
    const before=value.slice(lineStart,start);
    const after=value.slice(start,end);
    const match=/^([ \t]*)([-*]|(\d+)[.)])([ \t]+)(.*)$/.exec(value.slice(lineStart,end));
    if(!match)return;
    const prefix=match[1]+match[2]+match[4];
    const empty=match[5].trim()==='';
    if(event.key==='Backspace'){
      // Empty list marker -> plain paragraph, preserving the line.
      if(empty&&start===lineStart+prefix.length){
        event.preventDefault();
        descriptionField.setRangeText('',lineStart,lineStart+prefix.length,'start');
        descriptionField.dispatchEvent(new Event('input',{bubbles:true}));
      }
      return;
    }
    if(start<lineStart+prefix.length)return;
    if(empty){
      // Enter on an empty list item leaves the list instead of adding another marker.
      event.preventDefault();
      descriptionField.setRangeText('',lineStart,lineStart+prefix.length,'start');
      descriptionField.dispatchEvent(new Event('input',{bubbles:true}));
      return;
    }
    const nextMarker=match[3]!==undefined
      ?String(Number(match[3])+1)+match[2].slice(-1)
      :match[2];
    const insertion='\n'+match[1]+nextMarker+match[4];
    if(value.length+insertion.length>descriptionField.maxLength){
      event.preventDefault();
      notify('Beschreibung: maximal 300 Zeichen.',true);
      return;
    }
    event.preventDefault();
    descriptionField.setRangeText(insertion,start,start,'end');
    descriptionField.dispatchEvent(new Event('input',{bubbles:true}));
  });
  const iconToggle=byId('ppi-intro-icons-toggle'),iconPanel=byId('ppi-intro-icons');
  iconToggle.addEventListener('click',()=>{
    iconPanel.hidden=!iconPanel.hidden;
    iconToggle.setAttribute('aria-expanded',String(!iconPanel.hidden));
  });
  root.querySelectorAll('[data-intro-icon]').forEach(button=>button.addEventListener('click',()=>{
    if(insertDescriptionText(button.dataset.introIcon)){
      iconPanel.hidden=true;iconToggle.setAttribute('aria-expanded','false');
    }
  }));

  byId('ppi-design-save').addEventListener('click',async()=>{
    if(!active)return;
    if(ppiTourAutoManual)return;
    const session=active;

    const id=String(active.id);

    const sameSession=()=>
      Boolean(
        active &&
        active===session &&
        String(active.id)===id
      );

    ppiTourAutoManual=true;
    try{

      await ppiTourAutoWait();

      if(!sameSession())return;
      if(descriptionField.value.trim().length>300){notify('Beschreibung: maximal 300 Zeichen. Bitte vorhandenen Text kürzen.',true);descriptionField.focus();return;}
      if(!byId('ppi-tour-name').value.trim()){notify('Bitte einen Namen für die Tour eingeben.',true);byId('ppi-tour-name').focus();return;}
      const display={...ppiReadTransitionSettings(),startImageId:Number(byId('ppi-design-start').value)||0,startYaw:Number(currentDesign().startYaw)||0,
        introText:byId('ppi-design-intro').value.trim(),highlightZones:zoneValues(),highlightSize:sizeSteps[Number(byId('ppi-design-highlight-size').value)]||'medium',hotspotSize:sizeSteps[Number(byId('ppi-design-size').value)]||'medium',hotspotStyle:byId('ppi-design-style').value,svgPinColor:byId('ppi-design-pin-color').value,showTitle:byId('ppi-design-title').checked,
        showNavigation:byId('ppi-design-nav').checked,
      highlightStyle:ppiNormalizeHighlightStyle(byId('ppi-design-highlight-style').value),
      showLandingPreview:byId('ppi-design-landing-preview').checked,
      showLandingPinNames:byId('ppi-design-landing-names').checked,
      showHighlights:byId('ppi-design-highlights').checked,
      showLandingHighlights:byId('ppi-design-landing-highlights-hidden').checked,showFullscreen:true,
        watermarkEnabled:byId('ppi-design-watermark-enabled').checked,watermarkId:byId('ppi-design-watermark-id').value};
      const snapshot=JSON.stringify({
        tour:active,
        values:ppiTourAutoValues(),
        name:byId('ppi-tour-name').value,
        intro:byId('ppi-design-intro').value
      });

      const sentImages=clone(active.images);

      const sentLinks=clone(active.links);

      const result=await request(`${api}/${encodeURIComponent(id)}`,'POST',{
        name:byId('ppi-tour-name').value,images:JSON.stringify(active.images),links:JSON.stringify(active.links),display:JSON.stringify(display)});
      if(!sameSession())return;

      if(
        !result?.tour ||
        String(result.tour.id)!==id ||
        !Array.isArray(result.tour.images) ||
        !Array.isArray(result.tour.links)
      ){
        throw new Error(
          'Server hat die Darstellung nicht bestätigt.'
        );
      }

      ppiConfirmTransitionSettings(result,display);

      const currentSnapshot=JSON.stringify({
        tour:active,
        values:ppiTourAutoValues(),
        name:byId('ppi-tour-name').value,
        intro:byId('ppi-design-intro').value
      });

      if(currentSnapshot!==snapshot){

        active.name=result.tour.name;

        active.display={
          ...active.display,
          introText:result.tour.display?.introText || ''
        };

        ppiTourAutoLast=ppiTourAutoSignature({
          name:result.tour.name,
          images:sentImages,
          links:sentLinks,
          display:result.tour.display
        });

        ppiTourAutoFailed=false;

        ppiTourAutoMessage(
          'Neuere Änderungen vorhanden.'
        );

        notify(
          'Darstellung gespeichert. Neuere Eingaben bleiben erhalten.'
        );

        return;
      }

      active=clone(result.tour);

      render();

      ppiTourAutoReset();

      notify('Darstellung erfolgreich gespeichert.');

      try{

        await refresh();

      }catch(error){

        console.warn(
          '[Photo Sphere] Tourübersicht konnte nicht aktualisiert werden.'
        );
      }
    }catch(e){

      if(sameSession()){

        ppiTourAutoFailed=true;

        notify(
          'Darstellung konnte nicht gespeichert werden: '+e.message,
          true
        );
      }
    }
    finally {ppiTourAutoManual=false;ppiTourAutoSchedule();}
  });
  root.querySelectorAll('.ppi-setup-tab:not(:disabled)').forEach(tab=>tab.addEventListener('click',()=>setSetupStep(tab.dataset.step)));
  async function openTour(tour,step='edit') {

    const ppiOpenSerial=
      ++ppiPersistentGraphOpenSerial;

    if(
      !ppiPersistentGraphReady ||
      (
        !ppiPersistentGraphDb &&
        ppiPersistentGraphCanConnect()
      )
    ){

      await ppiPersistentGraphLoad();

      if(
        ppiOpenSerial!==
          ppiPersistentGraphOpenSerial
      ){
        return;
      }
    }

    ppiGraphReleaseView();
    ppiStartPickMode=false;
    ppiStartUpdatePickButton();
    active=clone(tour);
    ppiPlaybackReset();
    ppiTourAutoId=null;
    tourWatermarks=[];
    const watermarkRequest=loadTourWatermarks();
    tourWatermarksRequest=watermarkRequest;
    show('editor');
    // The selected tab renders its own graph after becoming visible.
    render(false);
    setSetupStep(step);
    ppiTourAutoReset();
    const images=await watermarkRequest;
    if (
      tourWatermarksRequest!==watermarkRequest ||
      ppiOpenSerial!==ppiPersistentGraphOpenSerial ||
      !active ||
      String(active.id)!==String(tour.id)
    ) return;
    tourWatermarksRequest=null;
    tourWatermarks=images;
    if (active && !byId('ppi-step-design').hidden) {
      renderDesignWatermarks(byId('ppi-design-watermark-id').value);
    }
  }
  function renderExtraShareLinks() {
    const list=byId('ppi-extra-list');
    const expandedLinkIds = new Set(
      [...list.querySelectorAll('details[data-link-id][open]')]
        .map(el => el.dataset.linkId)
    );
    list.replaceChildren();
    const links=Array.isArray(active?.shareLinks)?active.shareLinks:[];
    if(!links.length){list.append(node('p','Noch keine zusätzlichen Freigabelinks.'));return;}
    for(const link of links){
      // PPI TOUR EXTRA SHARE ACCORDION V1
      const card=node(
        'details',undefined,
        'ppi-extra-entry ppi-startpage-extra-entry ppi-startpage-share-accordion'
      );
      card.dataset.linkId=String(link.id);
      card.open=expandedLinkIds.has(String(link.id));
      const expired=shareExpiredOn(link.expiresOn,active);
      const state=expired?'Abgelaufen':
        link.disabled?'Deaktiviert':
        link.passwordProtected?'Mit Passwort':'Ohne Passwort';

      const heading=node(
        'summary',undefined,'ppi-startpage-share-accordion-heading'
      );

      const linkNumber=links.indexOf(link)+2;

      heading.append(
        node('strong',link.name||'Freigabelink'),
        node(
          'span',
          'Link '+linkNumber+' · '+state+
          (link.expiresOn?' · Ablauf '+link.expiresOn:''),
          'ppi-startpage-share-accordion-state'
        )
      );

      card.append(heading);

      const actions=node(
        'div',undefined,'ppi-startpage-extra-actions'
      );
      const url=tourPublicUrl({publicToken:link.token});
      const linkRow=node('div',undefined,'ppi-extra-link');
      const urlInput=node('input');urlInput.type='text';urlInput.readOnly=true;urlInput.value=url;urlInput.setAttribute('aria-label','Freigabelink '+link.name);
      const copy=tourAction('Kopieren',async()=>{try{await navigator.clipboard.writeText(url);notify('Freigabelink kopiert.');}catch{urlInput.select();notify('Link markieren und kopieren.');}});
      const open=tourAction('Öffnen',()=>window.open(url,'_blank','noopener,noreferrer'));
      linkRow.append(urlInput,copy,open);card.append(linkRow);
      const fields=node('div',undefined,'ppi-extra-fields');
      const nameLabel=node('label','Bezeichnung');const name=node('input');name.value=link.name;name.maxLength=60;nameLabel.append(name);
      const dateLabel=node('label','Ablaufdatum (00:00 Uhr)');const date=node('input');date.type='date';date.value=link.expiresOn||'';date.min=earliestShareExpiry(active);dateLabel.append(date);
      const save=tourAction('Änderungen speichern',()=>extraAction(link.id,'settings',{name:name.value,expiresOn:date.value}));
      fields.append(nameLabel,dateLabel,save);card.append(fields);
      const passwordFields=node('div',undefined,'ppi-extra-fields');
      const passLabel=node('label','Eigenes Passwort');const pass=node('input');pass.type='password';pass.maxLength=128;pass.autocomplete='new-password';pass.placeholder='Neues Passwort';passLabel.append(pass);
      passwordFields.append(passLabel,tourAction(link.passwordProtected?'Passwort ändern':'Passwort setzen',async()=>{
        if(!pass.value){notify('Bitte Passwort eingeben.',true);return;}
        await extraAction(link.id,'password',{password:pass.value});pass.value='';
      }));
      if(link.passwordProtected){passwordFields.append(tourAction('Passwort entfernen',()=>{
        if(confirm('Passwortschutz für diesen Link entfernen?'))return extraAction(link.id,'removePassword');
      }));}
      card.append(passwordFields);
      if (!shareExpiredOn(link.expiresOn, active)) {
        actions.append(tourAction(link.disabled?'Link aktivieren':'Link deaktivieren',()=>{
          if(link.disabled || confirm('Diesen Link vorübergehend deaktivieren?'))return extraAction(link.id,link.disabled?'enable':'disable');
        }));
      }
      actions.append(tourAction('Token erneuern',()=>{
        if(confirm('Token für diesen Freigabelink erneuern? Der bisherige Link und seine Bild-URLs werden sofort ungültig. Passwort und Einstellungen bleiben erhalten.')){
          return extraAction(link.id,'rotate');
        }
      }));
      actions.append(tourAction('Diesen Link widerrufen',()=>{
        if(confirm('Diesen Freigabelink endgültig widerrufen? Andere Links bleiben gültig.'))return extraAction(link.id,'revoke');
      }));
      card.append(actions);
      list.append(card);
    }
  }
  /* PPI SHARE RESPONSE ISOLATION V4.15DF2 */

  function ppiApplyTourShareResponse(tour){

    if(
      !active ||
      !tour ||
      String(active.id)!==String(tour.id)
    ){

      throw new Error('Tour-Sitzung nicht mehr aktiv.');
    }

    const revision=ppiGetTourRevision(active);

    if(
      !ppiValidTourRevision(tour.contentRevision) ||
      tour.contentRevision!==revision
    ){

      ppiTourConflictedSessions.add(active);

      ppiTourAutoFailed=true;

      ppiTourAutoMessage(
        ppiTourConflictMessage,
        true
      );
    }

    // Only copy sharing metadata. Preserve the local
    // graph, name, display and revision of the draft.

    for(const key of [
      'publicToken',
      'shareExpiresOn',
      'shareExpiryTimezone',
      'sharePasswordProtected',
      'shareLinks'
    ]){

      if(Object.prototype.hasOwnProperty.call(tour,key)){

        active[key]=clone(tour[key]);

      }else{

        delete active[key];
      }
    }
  }

  /* END PPI SHARE RESPONSE ISOLATION V4.15DF2 */

  async function extraAction(linkId,action,fields={}){
    try{
      const response=await request(`${api}/${encodeURIComponent(active.id)}/share/links/${encodeURIComponent(linkId)}`,'POST',{action,...fields});
      ppiApplyTourShareResponse(response.tour);updateShareUi();await refresh();notify(action==='revoke'?'Freigabelink widerrufen.':'Freigabelink aktualisiert.');
    }catch(e){notify('Freigabelink konnte nicht geändert werden: '+e.message,true);}
  }
  byId('ppi-extra-create').addEventListener('click',async()=>{
    if(!active?.images?.length){notify('Bitte zuerst mindestens ein Panorama speichern.',true);return;}
    const name=byId('ppi-extra-name').value.trim();
    const expiresOn=byId('ppi-extra-expiry').value;
    const password=byId('ppi-extra-password').value;
    if(!name){notify('Bitte einen Namen für den zusätzlichen Link eingeben.',true);return;}
    if(!confirm('Neuen öffentlichen Link anlegen? Jeder mit diesem Link kann die gespeicherten Panoramen der Tour ansehen.'))return;
    try{
      const response=await request(`${api}/${encodeURIComponent(active.id)}/share/links`,'POST',{name,expiresOn,password});
      ppiApplyTourShareResponse(response.tour);
      byId('ppi-extra-name').value='';byId('ppi-extra-expiry').value='';byId('ppi-extra-password').value='';
      updateShareUi();await refresh();notify('Zusätzlicher Freigabelink erstellt.');
    }catch(e){notify('Freigabelink konnte nicht erstellt werden: '+e.message,true);}
  });
  function updateShareUi() {
    renderExtraShareLinks();
    byId('ppi-extra-expiry').min = earliestShareExpiry(active);
    const token = active?.publicToken || null;
    byId('ppi-share-state').textContent = token ? (shareExpiredOn(active?.shareExpiresOn, active) ? 'Abgelaufen' : 'Freigegeben') : 'Nicht freigegeben';
    byId('ppi-share-enable').hidden = Boolean(token);
    byId('ppi-share-disable').hidden = !token || shareExpiredOn(active?.shareExpiresOn, active);
    byId('ppi-share-link-wrap').hidden = !token;
    byId('ppi-share-expiry-save').hidden = !token;
    const protectedShare = Boolean(active?.sharePasswordProtected);
    byId('ppi-share-password-state').textContent = protectedShare ? 'Passwortschutz aktiv' : 'Kein Passwort eingerichtet';
    byId('ppi-share-password-save').disabled = !token;
    byId('ppi-share-password-remove').hidden = !token || !protectedShare;
    byId('ppi-share-custom-save').disabled = !token;
    byId('ppi-share-custom-token').disabled = !token;
    byId('ppi-share-custom-token').value = token || '';
    byId('ppi-share-expiry').value = active?.shareExpiresOn || '';
    byId('ppi-share-expiry').min = earliestShareExpiry(active);
    if (token) {
      byId('ppi-share-link').value = tourPublicUrl({publicToken:token});
    } else byId('ppi-share-link').value = '';
  }
  byId('ppi-share-enable').addEventListener('click', async () => {
    if (!active || !active.images.length) {notify('Bitte zuerst Panoramen hinzufügen und die Tour speichern.',true);return;}
    if (!confirm('Ein öffentlicher Link erlaubt jedem mit diesem Link Zugriff auf alle Bilder dieser Tour. Fortfahren?')) return;
    try {
      // Save current editor state first; only validated images can be published.
      const publishSession=active;

      const publishSnapshot=ppiManualSaveSnapshot();

      const saved = await request(`${api}/${encodeURIComponent(active.id)}`,'POST',{
        name:byId('ppi-tour-name').value,images:JSON.stringify(active.images),links:JSON.stringify(active.links)});
      if(
        active!==publishSession ||
        ppiManualSaveSnapshot()!==publishSnapshot
      ){

        throw new Error(
          'Tour wurde während der Speicherung geändert. '+
          'Bitte erneut speichern und freigeben.'
        );
      }

      active=clone(saved.tour);

      render();

      ppiTourAutoReset();
      const data=await request(`${api}/${encodeURIComponent(active.id)}/share`,'POST',
        {enabled:'1',expiresOn:byId('ppi-share-expiry').value});
      ppiApplyTourShareResponse(data.tour);updateShareUi();await refresh();
      if (data.url) byId('ppi-share-link').value=data.url;
      notify('Öffentlicher Testlink erstellt. Jeder mit dem Link kann die Bilder dieser Tour ansehen.');
    } catch(e){notify('Freigabe fehlgeschlagen: '+e.message,true);}
  });
  byId('ppi-share-disable').addEventListener('click', async () => {
    if (!active || !confirm('Öffentlichen Link wirklich deaktivieren?'))return;
    try {
      const data=await request(`${api}/${encodeURIComponent(active.id)}/share`,'POST',{enabled:'0'});
      ppiApplyTourShareResponse(data.tour);updateShareUi();await refresh();notify('Freigabe deaktiviert. Der bisherige Link ist ungültig.');
    }catch(e){notify('Freigabe konnte nicht deaktiviert werden: '+e.message,true);}
  });
  byId('ppi-share-expiry-save').addEventListener('click',async()=>{
    if(!active?.publicToken)return;
    try{
      const data=await request(`${api}/${encodeURIComponent(active.id)}/share`,'POST',
        {enabled:'1',expiresOn:byId('ppi-share-expiry').value});
      ppiApplyTourShareResponse(data.tour);updateShareUi();await refresh();notify('Ablaufdatum gespeichert.');
    }catch(e){notify('Ablaufdatum konnte nicht gespeichert werden: '+e.message,true);}
  });
  byId('ppi-share-rotate').addEventListener('click',async()=>{
    if(!active?.publicToken || !confirm('Token wirklich erneuern? Der bisherige Link und alle alten Bild-URLs werden sofort ungültig.'))return;
    try{
      const data=await request(`${api}/${encodeURIComponent(active.id)}/share`,'POST',
        {enabled:'1',rotate:'1',expiresOn:byId('ppi-share-expiry').value});
      ppiApplyTourShareResponse(data.tour);updateShareUi();await refresh();notify('Neuer Link erstellt. Alter Token widerrufen.');
    }catch(e){notify('Token konnte nicht erneuert werden: '+e.message,true);}
  });
  byId('ppi-share-custom-save').addEventListener('click',async()=>{
    if(!active?.publicToken)return;
    const wanted=byId('ppi-share-custom-token').value.trim().toLowerCase();
    if(!/^[a-z0-9][a-z0-9-]{4,62}[a-z0-9]$/.test(wanted)){
      notify('Token: 6 bis 64 Zeichen, nur Kleinbuchstaben, Zahlen und Bindestriche.',true);return;
    }
    if(wanted===active.publicToken){notify('Dieser Token ist bereits aktiv.');return;}
    if(!confirm('Wunsch-Token übernehmen? Der bisherige Link wird sofort ungültig. Leicht zu erratende Tokens sollten mit Passwort geschützt werden.'))return;
    try{
      const data=await request(`${api}/${encodeURIComponent(active.id)}/share`,'POST',
        {enabled:'1',customToken:wanted,expiresOn:byId('ppi-share-expiry').value});
      ppiApplyTourShareResponse(data.tour);updateShareUi();await refresh();notify('Wunsch-Token übernommen. Der alte Link ist ungültig.');
    }catch(e){notify('Wunsch-Token konnte nicht gespeichert werden: '+e.message,true);}
  });
  byId('ppi-share-password-save').addEventListener('click',async()=>{
    if(!active?.publicToken)return;
    const field=byId('ppi-share-password');
    if(!field.value || field.value.length>128){notify('Bitte ein Passwort mit höchstens 128 Zeichen eingeben.',true);return;}
    try{
      const data=await request(`${api}/${encodeURIComponent(active.id)}/share/password`,'POST',
        {action:'set',password:field.value});
      field.value='';ppiApplyTourShareResponse(data.tour);updateShareUi();await refresh();
      notify('Passwortschutz gespeichert. Bereits entsperrte Besucher müssen sich neu anmelden.');
    }catch(e){notify('Passwort konnte nicht gespeichert werden: '+e.message,true);}
  });
  byId('ppi-share-password-remove').addEventListener('click',async()=>{
    if(!active?.publicToken || !confirm('Passwortschutz wirklich entfernen? Jeder mit dem Link kann die Tour dann ohne Passwort öffnen.'))return;
    try{
      const data=await request(`${api}/${encodeURIComponent(active.id)}/share/password`,'POST',{action:'remove'});
      byId('ppi-share-password').value='';ppiApplyTourShareResponse(data.tour);updateShareUi();await refresh();
      notify('Passwortschutz entfernt. Der Link ist jetzt ohne Passwort erreichbar.');
    }catch(e){notify('Passwortschutz konnte nicht entfernt werden: '+e.message,true);}
  });
  byId('ppi-share-copy').addEventListener('click',async()=>{
    const url=byId('ppi-share-link').value;
    try { await navigator.clipboard.writeText(url);notify('Tour-Link kopiert.'); }
    catch {byId('ppi-share-link').select();notify('Link markieren und mit Strg+C kopieren.');}
  });
  byId('ppi-share-open').addEventListener('click',()=>{
    const url=byId('ppi-share-link').value;if(url)window.open(url,'_blank','noopener,noreferrer');
  });

  function selectOptions(select, images) {
    select.replaceChildren();
    for (const image of images) {const option=node('option',image.name);option.value=String(image.id);select.append(option);}
  }
  // On narrow displays use a readable touch list instead of a horizontally scrolling SVG.
  // Both renderers use the same active.images and active.links data model.
  function renderMobileGraph(container){
    if(!active.images.length){const empty=node('p','Noch keine Panoramen: Tippe auf „Panorama hinzufügen“.');empty.style.padding='14px';container.append(empty);return;}
    const list=node('div',undefined,'ppi-mobile-graph');
    const names=new Map(active.images.map(i=>[Number(i.id),i.name]));
    const startId=ppiStartSelectedId();
    active.images.forEach(img=>{
      const card=node('div',undefined,'ppi-mobile-pano');
      card.classList.toggle('ppi-tour-start-selected', Number(img.id) === startId);
      const photo=node('button',undefined,'ppi-mobile-pano-photo');photo.type='button';photo.title=ppiStartPickMode
        ? `Als Startpanorama festlegen: ${img.name}`
        : `Panorama öffnen: ${img.name}`;
      photo.append(
        imageThumb(img.id,420,240,'lazy'),
        ppiGraphPanoramaInformation(img)
      );
      photo.addEventListener('click',()=>
        ppiHandleStartPanoramaClick(img));
      const title=node('div',img.name,'ppi-mobile-pano-title');
      const linksBox=node('div',undefined,'ppi-mobile-pano-links');
      const outgoing=active.links.filter(l=>Number(l.from)===Number(img.id));
      if(!outgoing.length)linksBox.append(node('span','Noch keine Verbindungen von diesem Panorama.'));
      for(const link of outgoing){
        const line=node('div',undefined,'ppi-mobile-link');
        line.append(node('span','→ '+(names.get(Number(link.to))||'Panorama')));
        const del=node('button','×');del.type='button';del.title='Verbindung entfernen';
        del.setAttribute('aria-label',`Verbindung von ${img.name} zu ${names.get(Number(link.to))||'Panorama'} entfernen`);
        del.addEventListener('click',()=>{
          if(!confirm('Diese Verbindung wirklich entfernen?'))return;
          active.links=active.links.filter(item=>item!==link);
          render();notify('Verbindung entfernt (Entwurf). Bitte Änderungen speichern.');
        });
        line.append(del);linksBox.append(line);
      }
      const actions=node('div',undefined,'ppi-mobile-pano-actions');
      const open=node('button','360° öffnen');open.type='button';open.addEventListener('click',()=>
        ppiHandleStartPanoramaClick(img));
      const remove=node('button','Entfernen');remove.type='button';remove.classList.add('ppi-mobile-pano-remove');remove.addEventListener('click',()=>{
        if(!confirm(`„${img.name}“ aus dieser Tour entfernen? Zugehörige Verbindungen werden ebenfalls gelöscht. Die Originaldatei bleibt erhalten.`))return;
        active.images=active.images.filter(x=>Number(x.id)!==Number(img.id));
        active.links=active.links.filter(x=>Number(x.from)!==Number(img.id)&&Number(x.to)!==Number(img.id));
        render();notify('Panorama entfernt (Entwurf). Bitte Änderungen speichern.');
      });
      actions.append(open,remove);card.append(photo,title,linksBox,actions);
      if (ppiStartPickMode) card.append(ppiStartChoiceButton(img));
      list.append(card);
    });
    container.append(list);
  }
  // 0.4.44: Tour overview consists of interactive preview cards and editable arrows.

  /* PPI GRAPH PANORAMA INFORMATION V1 */


  /* PPI GRAPH INFORMATION LIVE UPDATE V1 */

  function ppiRefreshGraphInformation() {

    if (!active || !Array.isArray(active.images)) return;

    const graph = byId('ppi-tour-graph');
    if (!graph) return;

    const images = new Map(
      active.images.map(img => [String(img.id), img])
    );

    for (const bar of graph.querySelectorAll(
      '.ppi-graph-information-stack[data-panorama-id]'
    )) {

      const img = images.get(bar.dataset.panoramaId);
      if (!img) continue;

      const updated = ppiGraphPanoramaInformation(img);

      for (const item of updated.querySelectorAll(
        '.ppi-graph-information-item'
      )) {

        const current = bar.querySelector(
          '.ppi-graph-information-item[data-type="' +
          item.dataset.type + '"]'
        );

        if (!current) continue;

        const value = current.querySelector(
          '.ppi-graph-information-value'
        );

        const nextValue = item.querySelector(
          '.ppi-graph-information-value'
        );

        if (value && nextValue &&
            value.textContent !== nextValue.textContent) {

          value.textContent = nextValue.textContent;
        }

        current.title = item.title;

        current.setAttribute(
          'aria-label',
          item.getAttribute('aria-label')
        );
      }
    }
  }

  /* END PPI GRAPH INFORMATION LIVE UPDATE V1 */

  function ppiGraphPanoramaInformation(img) {

    const id = String(img.id);

    const validIds = new Set(
      active.images.map(item => String(item.id))
    );

    let outgoing = 0;
    let incoming = 0;

    for (const link of active.links || []) {

      const from = String(link.from);
      const to = String(link.to);

      if (from === to ||
          !validIds.has(from) ||
          !validIds.has(to)) continue;

      if (from === id) outgoing++;
      if (to === id) incoming++;
    }

    const highlights = Array.isArray(img.highlights)
      ? img.highlights.length : 0;

    const bar = node(
      'span', undefined, 'ppi-graph-information-stack'
    );

    bar.dataset.panoramaId = String(img.id);

    const connectionsBar = node(
      'span', undefined,
      'ppi-graph-information ppi-graph-information-connections'
    );

    const highlightsBar = node(
      'span', undefined,
      'ppi-graph-information ppi-graph-information-highlights'
    );

    bar.append(highlightsBar, connectionsBar);

    const values = [
      ['↑', outgoing, 'Ausgehende Verbindungen', 'out'],
      ['↓', incoming, 'Eingehende Verbindungen', 'in'],
      ['★', highlights, 'Highlights', 'highlights']
    ];

    for (const [symbol, count, label, type] of values) {

      const item = node(
        'span', undefined,
        'ppi-graph-information-item'
      );

      item.dataset.type = type;
      item.title = label + ': ' + count;

      item.setAttribute(
        'aria-label', label + ': ' + count
      );

      const icon = node(
        'span', symbol,
        'ppi-graph-information-icon'
      );

      icon.setAttribute('aria-hidden', 'true');

      const value = node(
        'span', String(count),
        'ppi-graph-information-value'
      );

      item.append(icon, value);
      if (type === 'highlights') {
        highlightsBar.append(item);
      } else {
        connectionsBar.append(item);
      }
    }

    return bar;
  }

  /* END PPI GRAPH PANORAMA INFORMATION V1 */

  /* PPI FINAL GRAPH CACHE V4.14.4 */

  const ppiFinalGraphCache=new Map();

  const ppiFinalGraphMaxLayouts=8;
  const ppiFinalGraphMaxRoutes=320;
  const ppiFinalGraphMaxChars=524288;

  const ppiFinalGraphStats={
    hits:0,
    misses:0,
    stores:0,
    evictions:0
  };

  const ppiFinalGraphKey=(
    tourId,width,height,positions,links
  )=>JSON.stringify([
    'V4.18.8',
    String(tourId),
    width,
    height,
    Array.from(
      positions,
      ([id,p])=>[String(id),p.x,p.y]
    ),
    links.map(link=>[
      String(link.from),
      String(link.to)
    ])
  ]);

  const ppiFinalGraphUsage=()=>{

    let routes=0;
    let chars=0;

    for(const entry of ppiFinalGraphCache.values()){
      routes+=entry.routes.length;
      chars+=entry.chars;
    }

    return {
      layouts:ppiFinalGraphCache.size,
      routes,
      chars
    };
  };

  const ppiFinalGraphRead=key=>{

    if(
      ppiPersistentGraphNamespace &&
      !ppiPersistentGraphContextCurrent()
    ){

      return null;
    }

    if(
      ppiGraphDeletedTours.has(
        ppiGraphTabTourId(key)
      ) ||
      ppiGraphTabInvalidatedKeys.has(key)
    ){
      return null;
    }

    const entry=ppiFinalGraphCache.get(key);

    if(!entry){
      ppiFinalGraphStats.misses++;

      const requested=JSON.parse(key);

      const alternatives=[];

      for(const existing of ppiFinalGraphCache.keys()){

        const stored=JSON.parse(existing);

        if(stored[1]!==requested[1])continue;

        alternatives.push({

          widthChanged:stored[2]!==requested[2],

          heightChanged:stored[3]!==requested[3],

          positionsChanged:
            JSON.stringify(stored[4])!==
            JSON.stringify(requested[4]),

          connectionsChanged:
            JSON.stringify(stored[5])!==
            JSON.stringify(requested[5]),

          storedWidth:stored[2],

          requestedWidth:requested[2],

          storedConnections:stored[5].length,

          requestedConnections:requested[5].length
        });
      }

      console.info(
        '[Photo Sphere] Final graph cache LOOKUP MISS',
        {
          tourId:requested[1],
          signature:key,
          alternatives,
          cachedLayouts:ppiFinalGraphCache.size
        }
      );

      return null;
    }

    ppiFinalGraphStats.hits++;

    ppiFinalGraphCache.delete(key);
    ppiFinalGraphCache.set(key,entry);

    ppiPersistentGraphMutate('touch',key);

    return entry.routes.map(route=>({...route}));
  };

  const ppiFinalGraphStore=(key,routes)=>{

    if(
      ppiGraphDeletedTours.has(
        ppiGraphTabTourId(key)
      ) ||
      (
        ppiPersistentGraphHydrating &&
        ppiGraphTabInvalidatedKeys.has(key)
      )
    ){
      return false;
    }

    if(typeof key!=='string' ||
       !Array.isArray(routes) ||
       !routes.length ||
       routes.length>ppiFinalGraphMaxRoutes){
      return false;
    }

    if(!routes.every((route,index)=>
      route &&
      route.index===index &&
      typeof route.from==='string' &&
      typeof route.to==='string' &&
      typeof route.path==='string' &&
      route.path.length>0 &&
      route.path.length<=16384 &&
      /^M\s/i.test(route.path) &&
      !/NaN|Infinity|undefined/i.test(route.path)
    )){
      return false;
    }

    const stored=routes.map(route=>({
      index:route.index,
      from:route.from,
      to:route.to,
      path:route.path
    }));

    const chars=key.length+
      JSON.stringify(stored).length;

    if(chars>ppiFinalGraphMaxChars)return false;

    ppiFinalGraphCache.delete(key);

    while(ppiFinalGraphCache.size){

      const usage=ppiFinalGraphUsage();

      if(
        usage.layouts<ppiFinalGraphMaxLayouts &&
        usage.routes+stored.length<=ppiFinalGraphMaxRoutes &&
        usage.chars+chars<=ppiFinalGraphMaxChars
      ){
        break;
      }

      const oldest=ppiFinalGraphCache.keys().next();

      if(oldest.done)break;

      ppiFinalGraphCache.delete(oldest.value);

      ppiFinalGraphStats.evictions++;
    }

    ppiFinalGraphCache.set(
      key,
      {routes:stored,chars}
    );

    if(!ppiPersistentGraphHydrating){

      ppiGraphTabInvalidatedKeys.delete(key);
    }

    ppiFinalGraphStats.stores++;

    ppiPersistentGraphSave(key,stored);

    return true;
  };

  const ppiFinalGraphReport=()=>({
    ...ppiFinalGraphUsage(),
    ...ppiFinalGraphStats
  });

  /* END PPI FINAL GRAPH CACHE V4.14.4 */

  /* PPI PERSISTENT GRAPH CACHE V4.15B2.3 */

  const ppiPersistentGraphFormat=
    'routing-v4.18.8-1';

  const ppiPersistentGraphDatabase=
    'photosphere-editor-graph-cache';

  const ppiPersistentGraphObjectStore=
    'layouts';

  const ppiPersistentGraphLoadTimeout=750;

  let ppiPersistentGraphDb=null;
  let ppiPersistentGraphNamespace=null;
  let ppiPersistentGraphLoadPromise=null;
  let ppiPersistentGraphReady=false;
  let ppiPersistentGraphHydrating=false;
  let ppiPersistentGraphOpenSerial=0;
  let ppiPersistentGraphWarningShown=false;

  const ppiPersistentGraphWarn=reason=>{

    if(ppiPersistentGraphWarningShown)return;

    ppiPersistentGraphWarningShown=true;

    console.warn(
      '[Photo Sphere] Persistent graph cache unavailable',
      {reason,fallback:'RAM'}
    );
  };

  const ppiPersistentGraphGetNamespace=()=>{

    try{

      const oc=window.OC;

      const user=oc?.getCurrentUser?.();

      const uid=user?.uid;

      if(
        typeof uid!=='string' ||
        !uid.trim() ||
        uid.length>512 ||
        typeof oc.webroot!=='string'
      ){
        return null;
      }

      return JSON.stringify([
        oc.webroot,
        uid
      ]);

    }catch(error){

      return null;
    }
  };

  const ppiPersistentGraphValidate=entry=>{

    if(
      !entry ||
      typeof entry.key!=='string' ||
      entry.key.length>32768 ||
      !Array.isArray(entry.routes) ||
      !entry.routes.length ||
      entry.routes.length>ppiFinalGraphMaxRoutes
    ){
      return null;
    }

    let signature;

    try{

      signature=JSON.parse(entry.key);

    }catch(error){

      return null;
    }

    if(
      !Array.isArray(signature) ||
      signature.length!==6 ||
      signature[0]!=='V4.18.8' ||
      typeof signature[1]!=='string' ||
      !signature[1] ||
      !Number.isFinite(signature[2]) ||
      signature[2]<540 ||
      !Number.isFinite(signature[3]) ||
      signature[3]<=0 ||
      !Array.isArray(signature[4]) ||
      !signature[4].length ||
      signature[4].length>24 ||
      !Array.isArray(signature[5]) ||
      signature[5].length!==entry.routes.length
    ){
      return null;
    }

    const ids=new Set();

    for(const point of signature[4]){

      if(
        !Array.isArray(point) ||
        point.length!==3 ||
        typeof point[0]!=='string' ||
        !point[0] ||
        point[0].length>128 ||
        ids.has(point[0]) ||
        !Number.isFinite(point[1]) ||
        !Number.isFinite(point[2])
      ){
        return null;
      }

      ids.add(point[0]);
    }

    const routes=[];

    for(
      let index=0;
      index<entry.routes.length;
      index++
    ){

      const route=entry.routes[index];

      const pair=signature[5][index];

      if(
        !route ||
        !Array.isArray(pair) ||
        pair.length!==2 ||
        !ids.has(pair[0]) ||
        !ids.has(pair[1]) ||
        pair[0]===pair[1] ||
        route.index!==index ||
        route.from!==pair[0] ||
        route.to!==pair[1] ||
        typeof route.path!=='string' ||
        !route.path.length ||
        route.path.length>16384 ||
        !/^M\s/i.test(route.path) ||
        !/^[MmLlHhVvCcSsQqTtAaZz0-9eE+.,\s-]+$/.test(
          route.path
        )
      ){
        return null;
      }

      routes.push({
        index,
        from:route.from,
        to:route.to,
        path:route.path
      });
    }

    const chars=
      entry.key.length+
      JSON.stringify(routes).length;

    if(chars>ppiFinalGraphMaxChars){

      return null;
    }

    return {
      key:entry.key,
      routes,
      chars,
      tourId:signature[1]
    };
  };

  const ppiPersistentGraphTrim=entries=>{

    const unique=new Map();

    for(const entry of entries){

      unique.delete(entry.key);

      unique.set(entry.key,entry);
    }

    const result=[...unique.values()];

    let chars=result.reduce(
      (sum,entry)=>sum+entry.chars,
      0
    );

    let routes=result.reduce(
      (sum,entry)=>sum+entry.routes.length,
      0
    );

    while(
      result.length>ppiFinalGraphMaxLayouts ||
      chars>ppiFinalGraphMaxChars ||
      routes>ppiFinalGraphMaxRoutes
    ){

      const removed=result.shift();

      if(!removed)break;

      chars-=removed.chars;

      routes-=removed.routes.length;
    }

    return result;
  };

  const ppiPersistentGraphDecode=record=>{

    if(
      !record ||
      record.format!==ppiPersistentGraphFormat ||
      !Array.isArray(record.entries) ||
      record.entries.length>ppiFinalGraphMaxLayouts
    ){
      return [];
    }

    const entries=[];

    for(const item of record.entries){

      const valid=ppiPersistentGraphValidate(item);

      if(valid){

        entries.push(valid);
      }
    }

    return ppiPersistentGraphTrim(entries);
  };

  const ppiPersistentGraphEncode=entries=>({

    format:ppiPersistentGraphFormat,

    entries:ppiPersistentGraphTrim(entries).map(
      entry=>({
        key:entry.key,
        routes:entry.routes
      })
    )
  });

  // Each write reads the latest persistent record
  // inside the same read/write transaction.
  // This avoids replacing another tab's entire
  // cache with a stale in-memory snapshot.


  /* PPI INDEXEDDB LIFECYCLE V4.15B3.1 */

  const ppiPersistentGraphRetryDelay=5000;

  const ppiPersistentGraphMaxRetries=3;

  const ppiPersistentGraphMaxPending=32;

  const ppiPersistentGraphMaxPendingChars=524288;

  let ppiPersistentGraphRetryAfter=0;

  let ppiPersistentGraphFailures=0;

  let ppiPersistentGraphSuspended=false;

  let ppiPersistentGraphGeneration=0;

  let ppiPersistentGraphOpening=null;

  let ppiPersistentGraphCancelOpening=null;

  let ppiPersistentGraphPending=[];

  let ppiPersistentGraphPendingChars=0;

  let ppiPersistentGraphFlushBusy=false;

  let ppiPersistentGraphQueueRevision=0;

  let ppiPersistentGraphContextInvalid=false;

  const ppiPersistentGraphResetPending=()=>{

    ppiPersistentGraphPending=[];

    ppiPersistentGraphPendingChars=0;

    ppiPersistentGraphQueueRevision++;
  };

  const ppiPersistentGraphContextCurrent=()=>{

    if(ppiPersistentGraphContextInvalid){

      return false;
    }

    const current=ppiPersistentGraphGetNamespace();

    if(
      ppiPersistentGraphNamespace &&
      current!==ppiPersistentGraphNamespace
    ){

      ppiPersistentGraphContextInvalid=true;

      ppiFinalGraphCache.clear();

      ppiPersistentGraphResetPending();

      ppiPersistentGraphDisconnect(
        'account-context-changed'
      );

      return false;
    }

    return Boolean(current);
  };

  const ppiPersistentGraphDisconnect=reason=>{

    ++ppiPersistentGraphGeneration;

    if(ppiPersistentGraphCancelOpening){

      ppiPersistentGraphCancelOpening();
    }

    const db=ppiPersistentGraphDb;

    ppiPersistentGraphDb=null;

    ppiPersistentGraphLoadPromise=null;

    ppiPersistentGraphReady=false;

    if(db){

      db.onversionchange=null;

      db.onclose=null;

      // close() allows already-created transactions
      // to finish. Do not explicitly abort writes.

      try{

        db.close();

      }catch(error){}
    }

    console.info(
      '[Photo Sphere] Persistent graph cache disconnected',
      {reason}
    );
  };

  const ppiPersistentGraphRegisterFailure=reason=>{

    ppiPersistentGraphFailures++;

    ppiPersistentGraphRetryAfter=
      Date.now()+ppiPersistentGraphRetryDelay;

    ppiPersistentGraphWarn(reason);
  };

  const ppiPersistentGraphCanConnect=()=>{

    return Boolean(

      !ppiPersistentGraphSuspended &&

      !ppiPersistentGraphContextInvalid &&

      ppiPersistentGraphContextCurrent() &&

      ppiPersistentGraphFailures<
        ppiPersistentGraphMaxRetries &&

      Date.now()>=ppiPersistentGraphRetryAfter
    );
  };

  const ppiPersistentGraphQueue=(
    operation,
    value
  )=>{

    if(
      !ppiPersistentGraphContextCurrent() ||
      ppiPersistentGraphHydrating
    ){

      return false;
    }

    if(
      operation!=='store' &&
      operation!=='forget' &&
      operation!=='delete-tour' &&
      operation!=='touch'
    ){

      return false;
    }

    // Touch operations are optional LRU updates.
    // Avoid accumulating them during outages.

    if(
      operation==='touch' &&
      (
        !ppiPersistentGraphDb ||
        ppiPersistentGraphSuspended ||
        ppiPersistentGraphPending.length
      )
    ){

      return false;
    }

    let chars;

    try{

      chars=JSON.stringify(value).length;

    }catch(error){

      return false;
    }

    if(chars>ppiPersistentGraphMaxPendingChars){

      return false;
    }

    // Preserve operation ordering. Remove only
    // obsolete cache stores and LRU touches.
    // Invalidations are never silently reordered.

    if(
      ppiPersistentGraphPending.length>=
        ppiPersistentGraphMaxPending ||

      ppiPersistentGraphPendingChars+chars>
        ppiPersistentGraphMaxPendingChars
    ){

      if(
        operation==='store' ||
        operation==='touch'
      ){

        return false;
      }

      // Fail safe: replace the pending cache work
      // with a namespace-local cache reset.
      // No actual tour data is affected.

      ppiPersistentGraphResetPending();

      ppiPersistentGraphPending.push({
        operation:'clear-cache',
        value:null,
        chars:0
      });

      console.warn(
        '[Photo Sphere] Persistent graph cache queue reset',
        {reason:'invalidation-queue-limit'}
      );

      return true;
    }

    ppiPersistentGraphPending.push({
      operation,
      value,
      chars
    });

    ppiPersistentGraphPendingChars+=chars;

    return true;
  };

  const ppiPersistentGraphFlush=async()=>{

    if(
      ppiPersistentGraphFlushBusy ||
      ppiPersistentGraphSuspended ||
      ppiPersistentGraphHydrating ||
      !ppiPersistentGraphContextCurrent()
    ){

      return;
    }

    ppiPersistentGraphFlushBusy=true;

    try{

      if(!ppiPersistentGraphDb){

        const connected=
          await ppiPersistentGraphLoad();

        if(!connected)return;
      }

      while(
        ppiPersistentGraphDb &&
        !ppiPersistentGraphSuspended &&
        ppiPersistentGraphPending.length &&
        ppiPersistentGraphContextCurrent()
      ){

        const item=
          ppiPersistentGraphPending[0];

        const revision=
          ppiPersistentGraphQueueRevision;

        const success=
          await ppiPersistentGraphWrite(
            item.operation,
            item.value
          );

        if(!success){

          break;
        }

        if(
          revision===
            ppiPersistentGraphQueueRevision &&
          ppiPersistentGraphPending[0]===item
        ){

          ppiPersistentGraphPending.shift();

          ppiPersistentGraphPendingChars-=
            item.chars;
        }
      }

    }finally{

      ppiPersistentGraphFlushBusy=false;
    }
  };

  const ppiPersistentGraphSuspend=()=>{

    ppiPersistentGraphSuspended=true;

    ++ppiPersistentGraphOpenSerial;

    ppiPersistentGraphDisconnect(
      'pagehide'
    );
  };

  const ppiPersistentGraphResume=()=>{

    ppiPersistentGraphSuspended=false;

    if(
      !ppiPersistentGraphNamespace ||
      !ppiPersistentGraphContextCurrent()
    ){

      return;
    }

    ppiPersistentGraphFailures=0;

    ppiPersistentGraphRetryAfter=0;

    ppiPersistentGraphWarningShown=false;

    void ppiPersistentGraphFlush();
  };

  /* END PPI INDEXEDDB LIFECYCLE V4.15B3.1 */



  /* PPI GRAPH TAB SYNC V4.15B3.2 */

  let ppiGraphTabChannel=null;
  let ppiGraphTabNamespace=null;

  const ppiGraphDeletedTours=new Set();
  const ppiGraphTabInvalidatedKeys=new Set();

  // Bounded protection against obsolete work.
  // If the protection budget is exceeded, disable
  // persistent writes until the next page load.

  let ppiGraphTabWritesBlocked=false;

  const ppiGraphTabRemember=(target,value)=>{

    if(target.has(value))return;

    if(target.size>=2048){

      ppiGraphTabWritesBlocked=true;

      return;
    }

    target.add(value);
  };

  const ppiGraphTabTourId=key=>{

    try{

      const signature=JSON.parse(key);

      return Array.isArray(signature)
        ? String(signature[1])
        : null;

    }catch(error){

      return null;
    }
  };

  const ppiGraphTabStoreAllowed=entry=>{

    return Boolean(
      entry &&
      !ppiGraphTabWritesBlocked &&
      !ppiGraphDeletedTours.has(
        String(entry.tourId)
      )
    );
  };

  const ppiGraphTabRemovePending=predicate=>{

    const retained=
      ppiPersistentGraphPending.filter(
        item=>!predicate(item)
      );

    if(
      retained.length===
        ppiPersistentGraphPending.length
    ){
      return;
    }

    ppiPersistentGraphPending=retained;

    ppiPersistentGraphPendingChars=
      retained.reduce(
        (sum,item)=>sum+item.chars,
        0
      );

    ppiPersistentGraphQueueRevision++;
  };

  const ppiGraphTabReceive=message=>{

    if(
      !message ||
      message.version!==1 ||
      message.namespace!==
        ppiPersistentGraphGetNamespace()
    ){
      return false;
    }

    if(
      message.operation==='forget' &&
      typeof message.value==='string' &&
      message.value.length<=32768 &&
      ppiGraphTabTourId(message.value)!==null
    ){

      const key=message.value;

      ppiGraphTabRemember(
        ppiGraphTabInvalidatedKeys,
        key
      );

      ppiFinalGraphCache.delete(key);

      ppiGraphTabRemovePending(
        item=>
          (
            item.operation==='store' &&
            item.value?.key===key
          ) ||
          (
            item.operation==='touch' &&
            item.value===key
          )
      );

      // Queue an idempotent disk invalidation.
      // It also removes a write already in progress.

      if(ppiPersistentGraphQueue('forget',key)){

        void ppiPersistentGraphFlush();
      }

      return true;
    }

    if(
      message.operation==='delete-tour' &&
      typeof message.value==='string' &&
      message.value.length>0 &&
      message.value.length<=512
    ){

      const id=message.value;

      ppiGraphTabRemember(
        ppiGraphDeletedTours,
        id
      );

      for(const key of [
        ...ppiFinalGraphCache.keys()
      ]){

        if(ppiGraphTabTourId(key)===id){

          ppiFinalGraphCache.delete(key);
        }
      }

      ppiGraphTabRemovePending(
        item=>
          (
            item.operation==='store' &&
            String(item.value?.tourId)===id
          ) ||
          (
            item.operation==='touch' &&
            ppiGraphTabTourId(item.value)===id
          )
      );

      if(ppiPersistentGraphQueue(
        'delete-tour',id
      )){

        void ppiPersistentGraphFlush();
      }

      return true;
    }

    return false;
  };

  const ppiGraphTabClose=()=>{

    if(ppiGraphTabChannel){

      ppiGraphTabChannel.onmessage=null;

      try{
        ppiGraphTabChannel.close();
      }catch(error){}
    }

    ppiGraphTabChannel=null;
    ppiGraphTabNamespace=null;
  };

  const ppiGraphTabConnect=()=>{

    const namespace=
      ppiPersistentGraphGetNamespace();

    if(
      !namespace ||
      ppiPersistentGraphSuspended ||
      ppiPersistentGraphContextInvalid
    ){

      ppiGraphTabClose();

      return;
    }

    if(
      ppiGraphTabChannel &&
      ppiGraphTabNamespace===namespace
    ){

      return;
    }

    ppiGraphTabClose();

    if(
      typeof window.BroadcastChannel!==
        'function'
    ){

      return;
    }

    try{

      const channel=new window.BroadcastChannel(
        'photosphere-graph-v1:'+namespace
      );

      ppiGraphTabChannel=channel;
      ppiGraphTabNamespace=namespace;

      channel.onmessage=event=>{

        if(ppiGraphTabChannel!==channel)return;

        ppiGraphTabReceive(event.data);
      };

    }catch(error){

      ppiGraphTabClose();
    }
  };

  const ppiGraphTabSend=(operation,value)=>{

    ppiGraphTabConnect();

    try{

      ppiGraphTabChannel?.postMessage({
        version:1,
        namespace:ppiGraphTabNamespace,
        operation,
        value
      });

    }catch(error){}
  };

  /* END PPI GRAPH TAB SYNC V4.15B3.2 */

  const ppiPersistentGraphWrite=(
    operation,
    value
  )=>new Promise(resolve=>{

    const db=ppiPersistentGraphDb;

    const namespace=
      ppiPersistentGraphNamespace;

    if(
      !db ||
      !namespace ||
      ppiPersistentGraphSuspended ||
      !ppiPersistentGraphContextCurrent()
    ){

      resolve(false);

      return;
    }

    let settled=false;

    const finish=success=>{

      if(settled)return;

      settled=true;

      resolve(success);
    };

    const failed=reason=>{

      if(ppiPersistentGraphDb===db){

        ppiPersistentGraphDisconnect(
          reason
        );

        ppiPersistentGraphRegisterFailure(
          reason
        );
      }

      finish(false);
    };

    try{

      const tx=db.transaction(
        ppiPersistentGraphObjectStore,
        'readwrite'
      );

      const store=tx.objectStore(
        ppiPersistentGraphObjectStore
      );

      const request=store.get(namespace);

      request.onsuccess=()=>{

        try{

          if(
            ppiPersistentGraphGetNamespace()!==
              namespace
          ){

            tx.abort();

            return;
          }

          let entries=
            ppiPersistentGraphDecode(
              request.result
            );

          if(operation==='store'){

            if(!ppiGraphTabStoreAllowed(value)){
              return;
            }

            entries=entries.filter(
              entry=>entry.key!==value.key
            );

            entries.push(value);

          }else if(operation==='forget'){

            entries=entries.filter(
              entry=>entry.key!==value
            );

          }else if(operation==='delete-tour'){

            entries=entries.filter(
              entry=>entry.tourId!==value
            );

          }else if(operation==='touch'){

            const index=entries.findIndex(
              entry=>entry.key===value
            );

            if(index<0)return;

            entries.push(
              entries.splice(index,1)[0]
            );

          }else if(operation==='clear-cache'){

            entries=[];

          }else{

            tx.abort();

            return;
          }

          store.put(
            ppiPersistentGraphEncode(entries),
            namespace
          );

        }catch(error){

          try{

            tx.abort();

          }catch(ignored){

            failed(
              'write-validation-failed'
            );
          }
        }
      };

      tx.oncomplete=()=>{

        if(operation==='store'){

          console.info(
            '[Photo Sphere] Persistent graph cache STORE',
            {
              tourId:value.tourId,
              connections:value.routes.length
            }
          );
        }

        if(operation==='delete-tour'){

          console.info(
            '[Photo Sphere] Persistent graph cache DELETE TOUR',
            {tourId:value}
          );
        }

        finish(true);
      };

      tx.onabort=()=>failed(
        'storage-transaction-aborted'
      );

      tx.onerror=()=>failed(
        'storage-transaction-failed'
      );

    }catch(error){

      failed('storage-unavailable');
    }
  });

  const ppiPersistentGraphMutate=(
    operation,
    value
  )=>{

    if(ppiPersistentGraphQueue(
      operation,
      value
    )){

      void ppiPersistentGraphFlush();
    }
  };

  const ppiPersistentGraphSave=(key,routes)=>{

    if(
      ppiPersistentGraphHydrating ||
      !ppiPersistentGraphContextCurrent()
    ){
      return;
    }

    try{

      const entry=ppiPersistentGraphValidate({
        key,
        routes
      });

      if(entry){

        ppiPersistentGraphMutate(
          'store',
          entry
        );
      }

    }catch(error){

      ppiPersistentGraphWarn(
        'save-validation-failed'
      );
    }
  };

  const ppiPersistentGraphForget=key=>{

    ppiGraphTabSend('forget',key);

    ppiFinalGraphCache.delete(key);

    ppiPersistentGraphMutate(
      'forget',
      key
    );
  };

  const ppiPersistentGraphDeleteTour=tourId=>{

    const id=String(tourId);

    ppiGraphTabRemember(
      ppiGraphDeletedTours,id
    );

    ppiGraphTabSend('delete-tour',id);

    for(const key of [
      ...ppiFinalGraphCache.keys()
    ]){

      try{

        if(JSON.parse(key)[1]===id){

          ppiFinalGraphCache.delete(key);
        }

      }catch(error){

        ppiFinalGraphCache.delete(key);
      }
    }

    ppiPersistentGraphMutate(
      'delete-tour',
      id
    );
  };


  const ppiPersistentGraphLoad=()=>{

    if(!ppiPersistentGraphContextCurrent()){

      ppiPersistentGraphReady=true;

      return Promise.resolve(false);
    }

    if(
      ppiPersistentGraphDb &&
      !ppiPersistentGraphSuspended
    ){

      return Promise.resolve(true);
    }

    if(ppiPersistentGraphLoadPromise){

      return ppiPersistentGraphLoadPromise;
    }

    if(!ppiPersistentGraphCanConnect()){

      ppiPersistentGraphReady=true;

      return Promise.resolve(false);
    }

    ppiPersistentGraphNamespace=
      ppiPersistentGraphGetNamespace();

    const namespace=
      ppiPersistentGraphNamespace;

    const generation=
      ++ppiPersistentGraphGeneration;

    let finish;

    const promise=new Promise(resolve=>{

      let settled=false;

      let db=null;

      let timer=null;

      const current=()=>
        generation===
          ppiPersistentGraphGeneration &&
        !ppiPersistentGraphSuspended &&
        ppiPersistentGraphGetNamespace()===
          namespace;

      finish=(
        success,
        reason=null
      )=>{

        if(settled)return;

        settled=true;

        if(timer!==null){

          clearTimeout(timer);
        }

        if(!success && db){

          try{

            db.close();

          }catch(error){}
        }

        if(current()){

          ppiPersistentGraphReady=true;

          if(!success && reason){

            ppiPersistentGraphRegisterFailure(
              reason
            );
          }
        }

        resolve(success);
      };

      timer=setTimeout(()=>{

        finish(
          false,
          'initial-load-timeout'
        );

      },ppiPersistentGraphLoadTimeout);

      try{

        const request=window.indexedDB.open(
          ppiPersistentGraphDatabase,
          1
        );

        request.onupgradeneeded=()=>{

          const upgradeDb=request.result;

          if(settled || !current()){

            try{

              request.transaction.abort();

            }catch(error){}

            return;
          }

          if(!upgradeDb.objectStoreNames.contains(
            ppiPersistentGraphObjectStore
          )){

            upgradeDb.createObjectStore(
              ppiPersistentGraphObjectStore
            );
          }
        };

        request.onblocked=()=>finish(
          false,
          'database-open-blocked'
        );

        request.onerror=()=>finish(
          false,
          'database-open-failed'
        );

        request.onsuccess=()=>{

          db=request.result;

          if(settled || !current()){

            db.close();

            finish(false);

            return;
          }

          try{

            const tx=db.transaction(
              ppiPersistentGraphObjectStore,
              'readonly'
            );

            const store=tx.objectStore(
              ppiPersistentGraphObjectStore
            );

            const read=store.get(namespace);

            let entries=[];

            read.onsuccess=()=>{

              if(settled || !current())return;

              try{

                entries=
                  ppiPersistentGraphDecode(
                    read.result
                  );

              }catch(error){

                entries=[];
              }
            };

            tx.onabort=()=>finish(
              false,
              'initial-read-aborted'
            );

            tx.onerror=()=>finish(
              false,
              'initial-read-failed'
            );

            tx.oncomplete=()=>{

              if(settled || !current()){

                finish(false);

                return;
              }

              // Never restore entries invalidated
              // by local work during the outage.

              for(const item of
                ppiPersistentGraphPending
              ){

                if(item.operation==='forget'){

                  entries=entries.filter(
                    entry=>entry.key!==item.value
                  );

                }else if(
                  item.operation==='delete-tour'
                ){

                  entries=entries.filter(
                    entry=>entry.tourId!==item.value
                  );

                }else if(
                  item.operation==='clear-cache'
                ){

                  entries=[];

                }else if(
                  item.operation==='store'
                ){

                  entries=entries.filter(
                    entry=>entry.key!==item.value.key
                  );
                }
              }

              const existing=[
                ...ppiFinalGraphCache.entries()
              ];

              ppiPersistentGraphHydrating=true;

              let restored=0;

              try{

                ppiFinalGraphCache.clear();

                for(const entry of entries){

                  if(
                    !ppiGraphTabStoreAllowed(entry) ||
                    ppiGraphTabInvalidatedKeys.has(entry.key)
                  ){
                    continue;
                  }

                  if(ppiFinalGraphStore(
                    entry.key,
                    entry.routes
                  )){

                    restored++;
                  }
                }

                // Preserve newer RAM entries and
                // their recency during reconnect.

                for(const [key,entry] of existing){

                  ppiFinalGraphStore(
                    key,
                    entry.routes
                  );
                }

              }catch(error){

                ppiFinalGraphCache.clear();

                for(const [key,entry] of existing){

                  ppiFinalGraphCache.set(
                    key,
                    entry
                  );
                }

                finish(
                  false,
                  'cache-hydration-failed'
                );

                return;

              }finally{

                ppiPersistentGraphHydrating=false;
              }

              ppiPersistentGraphDb=db;

              ppiPersistentGraphFailures=0;

              ppiPersistentGraphRetryAfter=0;

              ppiPersistentGraphWarningShown=false;

              const connectedDb=db;

              db.onversionchange=()=>{

                if(
                  ppiPersistentGraphDb!==
                    connectedDb
                ){

                  return;
                }

                ppiPersistentGraphDisconnect(
                  'versionchange'
                );
              };

              db.onclose=()=>{

                if(
                  ppiPersistentGraphDb!==
                    connectedDb
                ){

                  return;
                }

                ppiPersistentGraphDisconnect(
                  'unexpected-close'
                );
              };

              console.info(
                '[Photo Sphere] Persistent graph cache READY',
                {
                  restored,
                  pending:
                    ppiPersistentGraphPending.length,
                  ...ppiFinalGraphReport()
                }
              );

              finish(true);
            };

          }catch(error){

            finish(
              false,
              'initial-read-failed'
            );
          }
        };

      }catch(error){

        finish(
          false,
          'indexeddb-disabled'
        );
      }
    });

    ppiPersistentGraphOpening=promise;

    ppiPersistentGraphLoadPromise=promise;

    ppiPersistentGraphCancelOpening=()=>
      finish(false);

    void promise.then(success=>{

      if(
        ppiPersistentGraphOpening===promise
      ){

        ppiPersistentGraphOpening=null;

        ppiPersistentGraphCancelOpening=null;
      }

      if(
        ppiPersistentGraphLoadPromise===promise
      ){

        ppiPersistentGraphLoadPromise=null;
      }

      if(
        success &&
        generation===ppiPersistentGraphGeneration
      ){

        void ppiPersistentGraphFlush();
      }
    });

    return promise;
  };

  /* END PPI PERSISTENT GRAPH CACHE V4.15B2.3 */



  /* PPI GRAPH TASK LIFECYCLE V4.15B1 */

  /* PPI GRAPH TASK PAUSE RESUME V4.15B1.1 */

  let ppiGraphActiveTaskScope=null;

  const ppiGraphTaskScopeCreate=()=>({

    cancelled:false,

    paused:false,

    timers:new Set(),

    frames:new Set(),

    jobs:new Set(),

    snapshot:null,

    board:null
  });

  const ppiGraphTaskScopeCurrent=scope=>
    Boolean(

      scope &&

      !scope.cancelled &&

      ppiGraphActiveTaskScope===scope
    );

  const ppiGraphTaskDisarm=(scope,job)=>{

    // Invalidate queued native callbacks before
    // removing their browser handles.

    job.generation++;

    if(job.handle===null)return;

    if(job.kind==='timer'){

      clearTimeout(job.handle);

      scope.timers.delete(job.handle);

    }else{

      cancelAnimationFrame(job.handle);

      scope.frames.delete(job.handle);
    }

    job.handle=null;
  };

  const ppiGraphTaskArm=(scope,job)=>{

    if(
      !ppiGraphTaskScopeCurrent(scope) ||
      scope.paused ||
      !scope.jobs.has(job) ||
      job.handle!==null
    ){
      return;
    }

    const generation=++job.generation;

    const run=timestamp=>{

      if(
        generation!==job.generation ||
        !ppiGraphTaskScopeCurrent(scope) ||
        scope.paused ||
        !scope.jobs.has(job)
      ){
        return;
      }

      if(job.kind==='timer'){

        scope.timers.delete(job.handle);

      }else{

        scope.frames.delete(job.handle);
      }

      job.handle=null;

      scope.jobs.delete(job);

      job.callback(timestamp);
    };

    if(job.kind==='timer'){

      job.handle=setTimeout(
        run,
        job.delay
      );

      scope.timers.add(job.handle);

    }else{

      job.handle=requestAnimationFrame(run);

      scope.frames.add(job.handle);
    }
  };

  const ppiGraphTaskScopePause=scope=>{

    if(
      !ppiGraphTaskScopeCurrent(scope) ||
      scope.paused
    ){
      return false;
    }

    scope.paused=true;

    for(const job of scope.jobs){

      ppiGraphTaskDisarm(scope,job);
    }

    return true;
  };

  const ppiGraphTaskScopeResume=scope=>{

    if(
      !ppiGraphTaskScopeCurrent(scope) ||
      !scope.paused
    ){
      return false;
    }

    scope.paused=false;

    for(const job of scope.jobs){

      ppiGraphTaskArm(scope,job);
    }

    return true;
  };

  const ppiGraphTaskScopeCancel=scope=>{

    if(!scope || scope.cancelled){
      return;
    }

    scope.cancelled=true;

    for(const job of scope.jobs){

      ppiGraphTaskDisarm(scope,job);
    }

    scope.jobs.clear();

    scope.timers.clear();
    scope.frames.clear();

    scope.snapshot=null;
    scope.board=null;
  };

  const ppiGraphTaskCancelActive=()=>{

    const scope=ppiGraphActiveTaskScope;

    ppiGraphActiveTaskScope=null;

    if(!scope)return;

    const jobs=scope.jobs.size;

    ppiGraphTaskScopeCancel(scope);

    if(jobs){

      console.info(
        '[Photo Sphere] Graph tasks cancelled',
        {jobs}
      );
    }
  };

  const ppiGraphTaskScopeBegin=()=>{

    ppiGraphTaskCancelActive();

    const scope=ppiGraphTaskScopeCreate();

    ppiGraphActiveTaskScope=scope;

    return scope;
  };

  const ppiGraphTaskEnqueue=(
    scope,callback,kind,delay=0
  )=>{

    if(!ppiGraphTaskScopeCurrent(scope)){
      return null;
    }

    const job={

      callback,

      kind,

      delay,

      generation:0,

      handle:null
    };

    scope.jobs.add(job);

    ppiGraphTaskArm(scope,job);

    return job;
  };

  const ppiGraphTaskTimeout=(
    scope,callback,delay=0
  )=>
    ppiGraphTaskEnqueue(
      scope,callback,'timer',delay
    );

  const ppiGraphTaskFrame=(scope,callback)=>
    ppiGraphTaskEnqueue(
      scope,callback,'frame'
    );

  const ppiGraphTaskSnapshot=()=>{

    if(!active)return null;

    const container=byId('ppi-tour-graph');

    if(
      !container ||
      !container.isConnected ||
      !container.getClientRects().length ||
      container.clientWidth<=0
    ){
      return null;
    }

    const mobile=window.matchMedia(
      '(max-width:700px)'
    ).matches;

    return JSON.stringify({

      id:String(active.id),

      mobile,

      width:mobile
        ? 0
        : Math.max(
            540,
            Math.round(container.clientWidth-16)
          ),

      images:active.images,

      links:active.links,

      display:active.display??null
    });
  };

  const ppiGraphTaskRemember=()=>{

    const scope=ppiGraphActiveTaskScope;

    if(!ppiGraphTaskScopeCurrent(scope)){
      return;
    }

    const container=byId('ppi-tour-graph');

    scope.board=container?.querySelector(
      '.ppi-tour-board'
    )??null;

    scope.snapshot=ppiGraphTaskSnapshot();
  };

  const ppiGraphTaskCanReuse=()=>{

    const scope=ppiGraphActiveTaskScope;

    if(
      !ppiGraphTaskScopeCurrent(scope) ||
      !scope.board ||
      scope.board.parentNode!==
        byId('ppi-tour-graph') ||
      !scope.snapshot
    ){
      return false;
    }

    return (
      scope.snapshot===ppiGraphTaskSnapshot()
    );
  };

  const ppiGraphTaskPauseActive=()=>{

    const scope=ppiGraphActiveTaskScope;

    if(ppiGraphTaskScopePause(scope)){

      console.info(
        '[Photo Sphere] Graph tasks paused',
        {pendingJobs:scope.jobs.size}
      );
    }
  };

  const ppiGraphTaskResumeActive=()=>{

    const scope=ppiGraphActiveTaskScope;

    if(ppiGraphTaskScopeResume(scope)){

      console.info(
        '[Photo Sphere] Graph tasks resumed',
        {pendingJobs:scope.jobs.size}
      );
    }
  };

  const ppiGraphTaskRestoreView=()=>{

    if(!active)return;

    if(ppiGraphTaskCanReuse()){

      ppiGraphResizeRecord();

      ppiRefreshGraphInformation();

      if(
        !document.hidden &&
        previewDialog.hidden
      ){

        ppiGraphTaskResumeActive();
      }

      console.info(
        '[Photo Sphere] Existing graph retained'
      );

      return;
    }

    renderGraph();
  };

  /* END PPI GRAPH TASK PAUSE RESUME V4.15B1.1 */

  /* END PPI GRAPH TASK LIFECYCLE V4.15B1 */

  /* PPI GRAPH SNAPSHOT COMMIT V4.15B2.1 */

  const ppiGraphTaskCommitIncremental=(
    graphUpdated
  )=>{

    if(graphUpdated!==true){
      return false;
    }

    const scope=ppiGraphActiveTaskScope;

    if(
      !ppiGraphTaskScopeCurrent(scope) ||
      !scope.board ||
      !scope.snapshot ||
      !active
    ){
      return false;
    }

    const container=byId('ppi-tour-graph');

    if(
      !container ||
      scope.board.parentNode!==container ||
      container.querySelector(
        '.ppi-tour-board'
      )!==scope.board
    ){
      return false;
    }

    const current=ppiGraphTaskSnapshot();

    if(!current){
      return false;
    }

    let before;
    let after;

    try{

      before=JSON.parse(scope.snapshot);

      after=JSON.parse(current);

    }catch(error){

      return false;
    }

    if(
      !before ||
      !after ||
      before.id!==after.id ||
      before.mobile ||
      after.mobile ||
      before.width!==after.width ||
      JSON.stringify(before.images)!==
        JSON.stringify(after.images) ||
      JSON.stringify(before.display)!==
        JSON.stringify(after.display)
    ){
      return false;
    }

    if(
      !Array.isArray(before.links) ||
      !Array.isArray(after.links)
    ){
      return false;
    }

    const difference=
      after.links.length-before.links.length;

    if(Math.abs(difference)!==1){
      return false;
    }

    const oldLinks=before.links.map(
      link=>JSON.stringify(link)
    );

    const newLinks=after.links.map(
      link=>JSON.stringify(link)
    );

    const longer=
      difference===1?newLinks:oldLinks;

    const shorter=
      difference===1?oldLinks:newLinks;

    let cursor=0;
    let skipped=0;

    for(const entry of longer){

      if(
        cursor<shorter.length &&
        entry===shorter[cursor]
      ){

        cursor++;

      }else{

        skipped++;
      }
    }

    if(
      skipped!==1 ||
      cursor!==shorter.length
    ){
      return false;
    }

    scope.snapshot=current;

    console.info(
      '[Photo Sphere] Graph snapshot updated',
      {
        tourId:after.id,
        action:difference===1
          ? 'incremental-add'
          : 'incremental-delete',
        previousLinks:before.links.length,
        links:after.links.length
      }
    );

    return true;
  };

  /* END PPI GRAPH SNAPSHOT COMMIT V4.15B2.1 */

  /* PPI GRAPH EVENT LIFECYCLE V4.15B2.2 */

  let ppiGraphViewerResumeAfter=0;

  const ppiGraphViewerClosed=wasOpen=>{

    if(wasOpen){

      ppiGraphViewerResumeAfter=
        performance.now()+350;
    }
  };

  const ppiGraphReleaseView=()=>{

    ppiGraphTaskCancelActive();

    ppiGraphResizeCancel();

    const container=byId('ppi-tour-graph');

    if(container){

      container.replaceChildren();
    }

    ppiGraphViewerResumeAfter=0;
  };

  /* END PPI GRAPH EVENT LIFECYCLE V4.15B2.2 */

  /* PPI GRAPH IDLE OPTIMIZATION V4.18.8 */

  const ppiGraphIdleDelay=3000;

  const ppiGraphIdleAllowed=(
    panoramas,connections
  )=>
    panoramas>=2 &&
    panoramas<=24 &&
    connections>=2 &&
    connections<=60;

  const ppiGraphIdleSignature=tour=>
    JSON.stringify([
      String(tour.id),
      tour.images.map(image=>String(image.id)),
      tour.links.map(link=>[
        String(link.from),
        String(link.to)
      ])
    ]);

  const ppiGraphIdleCancel=scope=>{

    if(!scope || !scope.ppiIdleJob)return;

    const job=scope.ppiIdleJob;

    scope.ppiIdleJob=null;

    ppiGraphTaskDisarm(scope,job);

    scope.jobs.delete(job);
  };

  const ppiGraphIdleSchedule=(
    scope,tour,run
  )=>{

    if(
      !ppiGraphTaskScopeCurrent(scope) ||
      !tour
    )return false;

    ppiGraphIdleCancel(scope);

    if(!ppiGraphIdleAllowed(
      tour.images.length,
      tour.links.length
    ))return false;

    const tourId=String(tour.id);

    const signature=
      ppiGraphIdleSignature(tour);

    scope.ppiIdleJob=
      ppiGraphTaskTimeout(
        scope,
        ()=>{

          scope.ppiIdleJob=null;

          if(
            !ppiGraphTaskScopeCurrent(scope) ||
            !active ||
            String(active.id)!==tourId ||
            ppiGraphIdleSignature(active)!==
              signature
          )return;

          run(signature);

        },
        ppiGraphIdleDelay
      );

    return Boolean(scope.ppiIdleJob);
  };

  /* END PPI GRAPH IDLE OPTIMIZATION V4.18.8 */

  /* PPI RESPONSIVE GRAPH V4.15A3 */

  const ppiGraphResizeDelay=350;

  let ppiGraphResizeTimer=null;
  let ppiGraphResizeObserver=null;
  let ppiGraphResizeRendered=null;
  let ppiGraphResizePending=null;
  let ppiGraphResizePaused=false;

  const ppiGraphResizeMeasure=()=>{

    const container=byId('ppi-tour-graph');
    const step=byId('ppi-step-edit');

    if(
      !active ||
      !container ||
      !step ||
      step.hidden ||
      document.hidden ||
      !container.isConnected ||
      !container.getClientRects().length ||
      container.clientWidth<=0
    ){
      return null;
    }

    const mobile=window.matchMedia(
      '(max-width:700px)'
    ).matches;

    return {

      tourId:String(active.id),

      mobile,

      width:mobile
        ? 0
        : Math.max(
            540,
            Math.round(
              container.clientWidth-16
            )
          )
    };
  };

  const ppiGraphResizeSame=(a,b)=>
    Boolean(
      a &&
      b &&
      a.tourId===b.tourId &&
      a.mobile===b.mobile &&
      a.width===b.width
    );

  const ppiGraphResizeCancel=()=>{

    if(ppiGraphResizeTimer!==null){

      clearTimeout(
        ppiGraphResizeTimer
      );

      ppiGraphResizeTimer=null;
    }

    ppiGraphResizePending=null;
  };

  const ppiGraphResizeRecord=()=>{

    ppiGraphResizeCancel();

    ppiGraphResizeRendered=
      ppiGraphResizeMeasure();
  };

  const ppiGraphResizeSchedule=()=>{

    if(ppiGraphResizePaused)return;

    const measured=
      ppiGraphResizeMeasure();

    if(
      !measured ||
      ppiGraphResizeSame(
        measured,
        ppiGraphResizeRendered
      )
    ){

      ppiGraphResizeCancel();

      return;
    }

    // Ignore height-only observer callbacks and
    // repeated notifications for the same width.

    if(
      ppiGraphResizeTimer!==null &&
      ppiGraphResizeSame(
        measured,
        ppiGraphResizePending
      )
    ){
      return;
    }

    ppiGraphResizeCancel();

    ppiGraphResizePending=measured;

    const session=active;

    ppiGraphResizeTimer=setTimeout(()=>{

      ppiGraphResizeTimer=null;

      const expected=
        ppiGraphResizePending;

      ppiGraphResizePending=null;

      if(
        ppiGraphResizePaused ||
        active!==session
      ){
        return;
      }

      const current=
        ppiGraphResizeMeasure();

      if(
        !current ||
        ppiGraphResizeSame(
          current,
          ppiGraphResizeRendered
        )
      ){
        return;
      }

      // Another size change occurred without an
      // observer notification. Debounce again.

      if(
        !ppiGraphResizeSame(
          current,
          expected
        )
      ){

        ppiGraphResizeSchedule();

        return;
      }

      // Avoid replacing the graph while a panorama
      // preview is visible. Resume on its close event.

      if(!previewDialog.hidden){

        return;
      }

      const previous=
        ppiGraphResizeRendered;

      renderGraph();

      console.info(
        '[Photo Sphere] Responsive graph update',
        {

          tourId:current.tourId,

          previousWidth:
            previous?.width??null,

          width:current.width,

          mobile:current.mobile
        }
      );

    },ppiGraphResizeDelay);
  };

  const ppiGraphResizeConnect=()=>{

    if(ppiGraphResizeObserver){

      ppiGraphResizeObserver.disconnect();

      ppiGraphResizeObserver=null;
    }

    const container=byId(
      'ppi-tour-graph'
    );

    if(
      container &&
      typeof ResizeObserver==='function'
    ){

      ppiGraphResizeObserver=
        new ResizeObserver(()=>{

          ppiGraphResizeSchedule();
        });

      ppiGraphResizeObserver.observe(
        container
      );
    }
  };

  const ppiGraphResizePageHide=()=>{

    ppiGraphResizePaused=true;

    ppiGraphResizeCancel();

    if(ppiGraphResizeObserver){

      ppiGraphResizeObserver.disconnect();

      ppiGraphResizeObserver=null;
    }
  };

  const ppiGraphResizePageShow=()=>{

    ppiGraphResizePaused=false;

    ppiGraphResizeConnect();

    ppiGraphResizeSchedule();
  };

  /* END PPI RESPONSIVE GRAPH V4.15A3 */

  function renderGraph(forceOptimization=false) {
    const ppiGraphTaskScope=ppiGraphTaskScopeBegin();
    ppiGraphResizeRecord();
    const container=byId('ppi-tour-graph'); container.replaceChildren();
    if(window.matchMedia('(max-width:700px)').matches){renderMobileGraph(container);return;}
    if (!active.images.length) {
      const empty=node('p','Noch keine Panoramen: Klicke auf „Panorama hinzufügen“.');
      empty.style.padding='32px'; container.append(empty); return;
    }
    const count=active.images.length;
    // Keep cards, connecting paths and delete buttons in one shared pixel coordinate system.
    const w=Math.max(540,Math.round(container.clientWidth-16));
    const cols=count<=4?2:Math.min(3,Math.ceil(Math.sqrt(count)));
    const rows=Math.ceil(count/cols);
    const h=count===3?420:count<=2?250:rows*210+35;
    const board=node('div',undefined,'ppi-tour-board');
    board.style.width=w+'px';board.style.height=h+'px';
    const ns='http://www.w3.org/2000/svg';
    const el=(tag,attrs={})=>{
      const obj=document.createElementNS(ns,tag);
      for(const [key,value] of Object.entries(attrs))obj.setAttribute(key,String(value));
      return obj;
    };
    const svg=el('svg',{viewBox:`0 0 ${w} ${h}`,width:w,height:h,'aria-hidden':'true',class:'ppi-tour-arrows'});
    const defs=el('defs');
    const marker=el('marker',{id:'ppi-graph-arrow-046',viewBox:'0 0 16 16',refX:13,refY:8,markerWidth:13,markerHeight:13,orient:'auto',markerUnits:'userSpaceOnUse'});
    marker.append(el('path',{d:'M 1 1 L 14 8 L 1 15 Z',fill:'#147eae'}));defs.append(marker);svg.append(defs);
    const positions=new Map();
    active.images.forEach((img,i)=>{
      let x,y;
      if(count===1){x=w/2;y=120;}
      else if(count===2){x=w*.25+(i*.5*w);y=120;}
      else if(count===3){x=i===0?w*.23:i===1?w*.77:w*.5;y=i===2?315:115;}
      else {const column=i%cols,row=Math.floor(i/cols);x=110+(w-220)*(column/(cols-1));y=112+row*210;}
      positions.set(String(img.id),{x,y});
    });
    // Keep arrows equally spaced from all four edges of the 205px by roughly 151px cards.
    // The offset is measured from the actual card edge, not from its centre.
    const cardBoundary=(p,ux,uy)=>{
      const factor=Math.min(115/Math.max(Math.abs(ux),.0001),88/Math.max(Math.abs(uy),.0001));
      return {x:p.x+ux*factor,y:p.y+uy*factor};
    };
    const removeLink=(link)=>{
      ppiRemoveTourConnection(link);
    };
    const edgeButtons=[];
    // Keep a hovered delete control alive briefly while the pointer crosses a card.
    // Otherwise the underlying card makes the button vanish before it can be clicked.
    let edgeLeaveTimer=null;
    const activateEdge=selected=>{
      if(edgeLeaveTimer!==null){clearTimeout(edgeLeaveTimer);edgeLeaveTimer=null;}
      edgeButtons.forEach(({button,path})=>{
        const shown=button===selected;
        button.classList.toggle('ppi-edge-active',shown);
        path.classList.toggle('ppi-edge-active',shown);
      });
    };
    const scheduleEdgeLeave=()=>{
      if(edgeLeaveTimer!==null)clearTimeout(edgeLeaveTimer);
      edgeLeaveTimer=setTimeout(()=>{
        edgeLeaveTimer=null;
        if(!edgeButtons.some(({button})=>button.matches(':hover')||button===document.activeElement))activateEdge(null);
      },650);
    };
    // 0.4.55: Route each direction along its own curved lane. In contrast to
    // sorting endpoints independently by other-card position, paired links
    // receive matching offsets at both ends: no X-shaped crossings.
    const pairKeys=new Map();
    active.links.forEach((link,index)=>{
      const a=positions.get(String(link.from)),b=positions.get(String(link.to));
      if(!a||!b||String(link.from)===String(link.to))return;
      const key=String(link.from)+'>'+String(link.to);
      if(!pairKeys.has(key))pairKeys.set(key,[]);
      pairKeys.get(key).push(index);
    });
    const anchorOnCard=(p,other,normal,offset)=>{
      const dx=other.x-p.x,dy=other.y-p.y;
      const length=Math.hypot(dx,dy)||1;
      const ux=dx/length,uy=dy/length;
      const base=cardBoundary(p,ux,uy);
      // Slide along the card edge, not off it.
      if(Math.abs(ux)*88>=Math.abs(uy)*115){
        return {x:base.x,y:Math.max(p.y-61,Math.min(p.y+61,base.y+normal.y*offset))};
      }
      return {x:Math.max(p.x-89,Math.min(p.x+89,base.x+normal.x*offset)),y:base.y};
    };
    // 0.4.62.12: reserve separate attachment slots on each side of a card.
    // This is calculated for ALL endpoints before drawing the first route;
    // link order alone can no longer cause several arrowheads to coincide.
    // A direction key based on the unordered image pair ensures that opposite
    // directions use matching slot order at both ends (no accidental X).
    const attachmentGroups=new Map();
    const attachmentSlots=new Map();
    /* PPI FLEXIBLE GRAPH PORTS V4.3 */

    const ppiGraphPortLoad=new Map();

    const ppiGraphPortDirections=[
      {side:'right',x:1,y:0},
      {side:'left',x:-1,y:0},
      {side:'bottom',x:0,y:1},
      {side:'top',x:0,y:-1}
    ];

    const ppiGraphPortPoint=(p,side)=>{

      const direction=ppiGraphPortDirections.find(
        item=>item.side===side
      );

      return {
        x:p.x+direction.x*115,
        y:p.y+direction.y*88
      };
    };

    const ppiGraphChooseSide=(p,other,id)=>{

      const dx=other.x-p.x;
      const dy=other.y-p.y;
      const length=Math.hypot(dx,dy)||1;

      const ux=dx/length;
      const uy=dy/length;

      let best=null;

      for(const direction of ppiGraphPortDirections){

        const point=ppiGraphPortPoint(
          p,direction.side
        );

        const exit={
          x:point.x+direction.x*20,
          y:point.y+direction.y*20
        };

        // Avoid ports facing outside the graph.

        if(exit.x<4 || exit.x>w-4 ||
           exit.y<4 || exit.y>h-4){
          continue;
        }

        const alignment=
          direction.x*ux+direction.y*uy;

        // Never prefer a backwards exit merely
        // because another side is occupied.

        if(alignment<-.20)continue;

        const key=id+':'+direction.side;

        const load=ppiGraphPortLoad.get(key)||0;

        let score=
          Math.hypot(
            exit.x-other.x,
            exit.y-other.y
          )+
          (1-alignment)*65+
          load*24+
          load*load*4;

        // Prefer an open corridor near the card.

        for(const [otherId,position] of positions){

          if(otherId===id)continue;

          if(Math.abs(exit.x-position.x)<113 &&
             Math.abs(exit.y-position.y)<85){

            score+=10000;
          }
        }

        if(!best || score<best.score){

          best={
            side:direction.side,
            score
          };
        }
      }

      if(best)return best.side;

      // Preserve the established direction
      // if no alternative side is available.

      return Math.abs(dx)*81>=Math.abs(dy)*109
        ? (dx>=0?'right':'left')
        : (dy>=0?'bottom':'top');
    };

    const sideFor=(p,other,id)=>{

      const side=ppiGraphChooseSide(p,other,id);
      const key=id+':'+side;

      ppiGraphPortLoad.set(
        key,
        (ppiGraphPortLoad.get(key)||0)+1
      );

      return side;
    };

    /* END PPI FLEXIBLE GRAPH PORTS V4.3 */
    active.links.forEach((link,index)=>{
      const from=positions.get(String(link.from)),to=positions.get(String(link.to));
      if(!from||!to||String(link.from)===String(link.to))return;
      for(const [role,p,other,id] of [
        ['from',from,to,String(link.from)],['to',to,from,String(link.to)]
      ]){
        const side=sideFor(p,other,id),key=id+':'+side;
        const unorderedPair=[String(link.from),String(link.to)].sort().join('~');
        const forward=String(link.from)<String(link.to)?0:1;
        if(!attachmentGroups.has(key))attachmentGroups.set(key,[]);
        attachmentGroups.get(key).push({index,role,p,other,side,unorderedPair,forward});
      }
    });
    for(const group of attachmentGroups.values()){
      if(!group.length)continue;
      const vertical=group[0].side==='left'||group[0].side==='right';
      const halfSpan=vertical?61:89;
      group.sort((a,b)=>{
        const coordinate=(vertical? a.other.y-b.other.y : a.other.x-b.other.x);
        if(Math.abs(coordinate)>1)return coordinate;
        if(a.unorderedPair!==b.unorderedPair)return a.unorderedPair<b.unorderedPair?-1:1;
        return a.forward-b.forward||a.index-b.index;
      });
      // A comfortable minimum separation, but fit all endpoints inside the
      // available straight portion of the card edge for dense tours.
      const gap=group.length===1 ? 0 : Math.min(23,(halfSpan*2)/(group.length-1));
      group.forEach((item,i)=>{
        const delta=(i-(group.length-1)/2)*gap;
        const {p,side}=item;
        const point=side==='left'?{x:p.x-115,y:p.y+delta}
          :side==='right'?{x:p.x+115,y:p.y+delta}
          :side==='top'?{x:p.x+delta,y:p.y-88}
          :{x:p.x+delta,y:p.y+88};
        attachmentSlots.set(item.index+':'+item.role,point);
      });
    }
    // 0.4.62: obstacle-aware link routing. All measurements use graph pixels;
    // no tour data or saved hotspot coordinates are changed.
    const rectangles=[...positions].map(([id,p])=>({id,x1:p.x-113,y1:p.y-85,x2:p.x+113,y2:p.y+85}));
    const inside=(p,r)=>p.x>r.x1&&p.x<r.x2&&p.y>r.y1&&p.y<r.y2;
    const segmentCrossesRect=(a,b,r)=>{
      if(Math.max(a.x,b.x)<=r.x1||Math.min(a.x,b.x)>=r.x2||
        Math.max(a.y,b.y)<=r.y1||Math.min(a.y,b.y)>=r.y2)return false;
      // Liang-Barsky clipping, with open edges treated as blocked.
      let lo=0,hi=1;
      const dx=b.x-a.x,dy=b.y-a.y;
      for(const [p,q] of [[-dx,a.x-r.x1],[dx,r.x2-a.x],[-dy,a.y-r.y1],[dy,r.y2-a.y]]){
        if(Math.abs(p)<1e-9){if(q<=0)return false;continue;}
        const t=q/p;
        if(p<0)lo=Math.max(lo,t);else hi=Math.min(hi,t);
        if(lo>hi)return false;
      }
      return hi>Math.max(lo,0)&&lo<1;
    };
    const segHits=(a,b,obstacles)=>obstacles.some(r=>segmentCrossesRect(a,b,r));
    const qPoint=(a,c,b,t)=>({x:(1-t)*(1-t)*a.x+2*(1-t)*t*c.x+t*t*b.x,y:(1-t)*(1-t)*a.y+2*(1-t)*t*c.y+t*t*b.y});
    const curvePoints=(a,c,b)=>Array.from({length:25},(_,i)=>qPoint(a,c,b,i/24));
    const getSegments=points=>points.slice(1).map((p,i)=>[points[i],p]);
    const orient=(a,b,c)=>(b.x-a.x)*(c.y-a.y)-(b.y-a.y)*(c.x-a.x);
    const segmentsIntersect=(a,b,c,d)=>{
      const o1=orient(a,b,c),o2=orient(a,b,d),o3=orient(c,d,a),o4=orient(c,d,b);
      return o1*o2<-.0001&&o3*o4<-.0001;
    };
    // Index already drawn segments so scoring only inspects local crossings and
    // neighbours. Keep the same intersection tests and 16px proximity threshold.
    const plottedCells=new Map();
    const cellSize=64;
    const cellIndex=value=>Math.floor(value/cellSize);
    const visitNearbySegments=(x1,y1,x2,y2,visit)=>{
      const left=cellIndex(x1),top=cellIndex(y1);
      const right=cellIndex(x2),bottom=cellIndex(y2);
      for(let y=top;y<=bottom;y++){
        const row=plottedCells.get(y);
        if(!row)continue;
        for(let x=left;x<=right;x++){
          const segments=row.get(x);
          if(!segments)continue;
          for(const segment of segments){
            // Count a segment only in the first cell shared with the query.
            if(x===Math.max(left,segment.left)&&y===Math.max(top,segment.top))visit(segment);
          }
        }
      }
    };
    const indexPlottedSegments=points=>{
      for(const [a,b] of getSegments(points)){
        const left=cellIndex(Math.min(a.x,b.x)),top=cellIndex(Math.min(a.y,b.y));
        const right=cellIndex(Math.max(a.x,b.x)),bottom=cellIndex(Math.max(a.y,b.y));
        const segment={a,b,left,top};
        for(let y=top;y<=bottom;y++){
          if(!plottedCells.has(y))plottedCells.set(y,new Map());
          const row=plottedCells.get(y);
          for(let x=left;x<=right;x++){
            if(!row.has(x))row.set(x,[]);
            row.get(x).push(segment);
          }
        }
      }
    };
    // Penalize adjacent routes that run almost on top of each other. Ignore
    // the first/last short stretch: lines must still meet their own cards.
    const pointSegDistanceSquared=(p,a,b)=>{
      const dx=b.x-a.x,dy=b.y-a.y,den=dx*dx+dy*dy;
      const t=den?Math.max(0,Math.min(1,((p.x-a.x)*dx+(p.y-a.y)*dy)/den)):0;
      const x=p.x-(a.x+t*dx),y=p.y-(a.y+t*dy);
      return x*x+y*y;
    };
    /* PPI BALANCED GRAPH ROUTING V4.2 */

    const ppiGraphRouteLength=points=>{
      let length=0;

      for(let i=1;i<points.length;i++){
        length+=Math.hypot(
          points[i].x-points[i-1].x,
          points[i].y-points[i-1].y
        );
      }

      return length;
    };

    const ppiGraphResample=(points,spacing=8)=>{

      if(points.length<2)return points.slice();

      const lengths=[0];

      for(let i=1;i<points.length;i++){
        lengths.push(
          lengths[i-1]+Math.hypot(
            points[i].x-points[i-1].x,
            points[i].y-points[i-1].y
          )
        );
      }

      const total=lengths[lengths.length-1];

      if(total<.001)return points.slice();

      const count=Math.max(
        2,Math.ceil(total/spacing)+1
      );

      const result=[];
      let segment=1;

      for(let i=0;i<count;i++){

        const distance=total*i/(count-1);

        while(segment<lengths.length-1 &&
              lengths[segment]<distance){
          segment++;
        }

        const a=points[segment-1];
        const b=points[segment];

        const length=
          lengths[segment]-lengths[segment-1];

        const t=length>0
          ? (distance-lengths[segment-1])/length
          : 0;

        result.push({
          x:a.x+(b.x-a.x)*t,
          y:a.y+(b.y-a.y)*t
        });
      }

      return result;
    };

    /* END PPI BALANCED GRAPH ROUTING V4.2 */

    const closePenalty=points=>{

      if(!plottedCells.size ||
         points.length<2)return 0;

      const samples=ppiGraphResample(points,8);
      const segs=getSegments(samples);
      const total=ppiGraphRouteLength(samples);

      let cost=0;
      let travelled=0;

      for(const [a,b] of segs){

        const length=Math.hypot(
          b.x-a.x,b.y-a.y
        );

        const distance=travelled+length/2;
        travelled+=length;

        if(distance<18 ||
           total-distance<18)continue;

        const mid={
          x:(a.x+b.x)/2,
          y:(a.y+b.y)/2
        };

        let nearest=16*16;

        visitNearbySegments(
          mid.x-16,mid.y-16,
          mid.x+16,mid.y+16,
          ({a,b})=>{
            nearest=Math.min(
              nearest,
              pointSegDistanceSquared(mid,a,b)
            );
          }
        );

        if(nearest<16*16){

          const deficit=16-Math.sqrt(nearest);

          cost+=deficit*deficit*length*.045;
        }
      }

      return cost;
    };

    const crossingPenalty=points=>{
      let intersections=0;
      for(const [a,b] of getSegments(points)){
        visitNearbySegments(Math.min(a.x,b.x),Math.min(a.y,b.y),Math.max(a.x,b.x),Math.max(a.y,b.y),segment=>{
          if(segmentsIntersect(a,b,segment.a,segment.b))intersections++;
        });
      }
      return intersections;
    };
    const unobstructed=(points,obstacles)=>getSegments(points).every(([a,b])=>!segHits(a,b,obstacles));
    // When the short curved path is blocked, route around buffered card corners.
    // A visibility graph avoids routing through other panorama cards.
    const detour=(start,end,obstacles,balanced=false)=>{
      const nodes=[start,end];
      for(const r of obstacles){
        for(const pad of [10,28])for(const x of [r.x1-pad,r.x2+pad])for(const y of [r.y1-pad,r.y2+pad]){
          if(x>=4&&x<=w-4&&y>=4&&y<=h-4)nodes.push({x,y});
        }
      }
      if(balanced){

        for(let row=1;row<=5;row++){

          for(let column=1;column<=5;column++){

            const point={
              x:w*column/6,
              y:h*row/6
            };

            if(!obstacles.some(
              r=>inside(point,r)
            )){
              nodes.push(point);
            }
          }
        }
      }

      const size=nodes.length,dist=Array(size).fill(Infinity),done=Array(size).fill(false),prev=Array(size).fill(-1);
      dist[0]=0;
      for(let step=0;step<size;step++){
        let u=-1;
        for(let i=0;i<size;i++)if(!done[i]&&(u<0||dist[i]<dist[u]))u=i;
        if(u<0||!Number.isFinite(dist[u])||u===1)break;
        done[u]=true;
        for(let v=0;v<size;v++){
          if(u===v||done[v]||
             obstacles.some(r=>inside(nodes[v],r))||
             segHits(nodes[u],nodes[v],obstacles))continue;
          const length=Math.hypot(nodes[u].x-nodes[v].x,nodes[u].y-nodes[v].y);
          const candidatePoints=Array.from({length:9},(_,i)=>({x:nodes[u].x+(nodes[v].x-nodes[u].x)*i/8,y:nodes[u].y+(nodes[v].y-nodes[u].y)*i/8}));
          const penalty=
            crossingPenalty(candidatePoints)*
              (balanced?95:70)+
            closePenalty(candidatePoints)*
              (balanced?.85:.65);

          const candidate=
            dist[u]+length+penalty+
            ((v===1)?0:28);
          if(candidate<dist[v]){dist[v]=candidate;prev[v]=u;}
        }
      }
      if(!Number.isFinite(dist[1]))return null;
      const route=[];
      for(let i=1;i>=0;i=prev[i]){route.push(nodes[i]);if(i===0)break;}
      return route.reverse();
    };
    // 0.4.62.1: round obstacle-detour corners with variable-radius quadratic
    // curves. Sample the complete replacement curve and shorten a corner if
    // the smoothing would cut into another panorama card. Leave the final
    // approach to arrowheads straight so their direction stays precise.
    /* PPI HARMONIC GRAPH ROUTES V4.9.2 */

    const ppiHarmonicShape=points=>{

      let turns=0;
      let reversals=0;
      let sharpness=0;
      let previousTurn=0;

      for(let i=1;i<points.length-1;i++){

        const a=points[i-1];
        const b=points[i];
        const c=points[i+1];

        const ax=b.x-a.x;
        const ay=b.y-a.y;
        const bx=c.x-b.x;
        const by=c.y-b.y;

        const al=Math.hypot(ax,ay);
        const bl=Math.hypot(bx,by);

        if(al<.001 || bl<.001)continue;

        const angle=Math.atan2(
          ax*by-ay*bx,
          ax*bx+ay*by
        );

        const amount=Math.abs(angle);

        turns+=amount;
        sharpness+=amount*amount;

        if(amount>.025){

          const direction=Math.sign(angle);

          if(previousTurn &&
             previousTurn!==direction){
            reversals++;
          }

          previousTurn=direction;
        }
      }

      return {
        turns,
        reversals,
        sharpness,

        penalty:
          turns*18+
          reversals*30+
          sharpness*65
      };
    };


    const ppiHarmonicRadius=(lenIn,lenOut)=>
      Math.min(
        96,
        lenIn*.48,
        lenOut*.48
      );


    const ppiHarmonicSimplify=(
      points,obstacles,blocked
    )=>{

      if(points.length<3)return points.slice();

      const result=[points[0]];

      for(let i=1;i<points.length-1;i++){

        const a=result[result.length-1];
        const b=points[i];
        const c=points[i+1];

        const oldLength=
          Math.hypot(b.x-a.x,b.y-a.y)+
          Math.hypot(c.x-b.x,c.y-b.y);

        const directLength=
          Math.hypot(c.x-a.x,c.y-a.y);

        const saving=oldLength-directLength;

        // Only remove small unnecessary detours.
        // Preserve deliberately separated corridors.

        if(saving>=0 &&
           saving<=45 &&
           !blocked(a,c,obstacles)){

          // Do not collapse a valid route into
          // a zero-length segment.

          if(directLength>.001){
            continue;
          }
        }

        result.push(b);
      }

      result.push(points[points.length-1]);

      return result;
    };


    const ppiHarmonicAccept=(current,candidate)=>{

      if(!current || !candidate)return false;

      const fields=[
        'crossings',
        'endpointCrossings',
        'length',
        'congestion',
        'shapePenalty',
        'score'
      ];

      if(!fields.every(key=>
        Number.isFinite(current[key]) &&
        Number.isFinite(candidate[key])
      ))return false;

      if(candidate.crossings>
         current.crossings)return false;

      if(candidate.endpointCrossings>
         current.endpointCrossings)return false;

      if(candidate.score>=
         current.score-1)return false;

      // Preserve the established improvement rules
      // when the overall crossing count decreases.

      if(candidate.crossings<
         current.crossings)return true;

      // Equal crossing count: require visibly
      // better geometry and no new congestion.

      if(candidate.length>
         current.length*1.08+8)return false;

      if(candidate.shapePenalty>
         current.shapePenalty+2)return false;

      if(candidate.congestion>
         current.congestion+10)return false;

      return (
        candidate.endpointCrossings<
          current.endpointCrossings ||
        candidate.shapePenalty<
          current.shapePenalty-8 ||
        candidate.length<
          current.length-8
      );
    };


    const ppiHarmonicEndpointCrossings=points=>{

      if(points.length<2)return 0;

      let crossings=0;
      let travelled=0;

      const total=ppiGraphRouteLength(points);

      for(const [a,b] of getSegments(points)){

        const length=Math.hypot(
          b.x-a.x,b.y-a.y
        );

        const distance=travelled+length/2;

        travelled+=length;

        if(distance>75 &&
           total-distance>75)continue;

        visitNearbySegments(
          Math.min(a.x,b.x),
          Math.min(a.y,b.y),
          Math.max(a.x,b.x),
          Math.max(a.y,b.y),
          segment=>{

            if(segmentsIntersect(
              a,b,segment.a,segment.b
            )){
              crossings++;
            }
          }
        );
      }

      return crossings;
    };

    /* END PPI HARMONIC GRAPH ROUTES V4.9.2 */

    const pathForPoints=(points,obstacles)=>{
      points=ppiHarmonicSimplify(points,obstacles,segHits);

      if(points.length<3)return `M ${points[0].x} ${points[0].y} L ${points[1].x} ${points[1].y}`;
      let path=`M ${points[0].x} ${points[0].y}`;
      for(let i=1;i<points.length-1;i++){
        const prev=points[i-1],p=points[i],next=points[i+1];
        const lenIn=Math.hypot(p.x-prev.x,p.y-prev.y);
        const lenOut=Math.hypot(next.x-p.x,next.y-p.y);
        if(lenIn<.001||lenOut<.001){path+=` L ${p.x} ${p.y}`;continue;}
        const vi={x:(p.x-prev.x)/lenIn,y:(p.y-prev.y)/lenIn};
        const vo={x:(next.x-p.x)/lenOut,y:(next.y-p.y)/lenOut};
        // Do not smooth nearly collinear waypoints or U-turns.
        const dot=vi.x*vo.x+vi.y*vo.y;
        if(dot>.995||dot<-.95){path+=` L ${p.x} ${p.y}`;continue;}
        const maxRadius=ppiHarmonicRadius(lenIn,lenOut);
        let radius=maxRadius,entry,leave,ok=false;
        while(radius>=1.5){
          entry={x:p.x-vi.x*radius,y:p.y-vi.y*radius};
          leave={x:p.x+vo.x*radius,y:p.y+vo.y*radius};
          const rounded=Array.from({length:17},(_,j)=>qPoint(entry,p,leave,j/16));
          if(unobstructed(rounded,obstacles)&&!segHits(prev,entry,obstacles)&&!segHits(leave,next,obstacles)){
            ok=true;break;
          }
          radius*=.6;
        }
        if(ok)path+=` L ${entry.x.toFixed(2)} ${entry.y.toFixed(2)} Q ${p.x.toFixed(2)} ${p.y.toFixed(2)} ${leave.x.toFixed(2)} ${leave.y.toFixed(2)}`;
        else path+=` L ${p.x} ${p.y}`;
      }
      const end=points[points.length-1];
      return path+` L ${end.x} ${end.y}`;
    };
    /* PPI GRAPH ROUTE EVALUATION V4.2 */

    /* PPI NATURAL GRAPH ROUTES V4.3 */

    const ppiGraphShapePenalty=points=>{

      if(points.length<3)return 0;

      const first=points[0];
      const last=points[points.length-1];

      const direct=Math.hypot(
        last.x-first.x,last.y-first.y
      )||1;

      const actual=ppiGraphRouteLength(points);

      let turns=0;
      let backtracking=0;

      const ux=(last.x-first.x)/direct;
      const uy=(last.y-first.y)/direct;

      for(let i=1;i<points.length;i++){

        const dx=points[i].x-points[i-1].x;
        const dy=points[i].y-points[i-1].y;

        const projection=dx*ux+dy*uy;

        if(projection<0){
          backtracking-=projection;
        }
      }

      for(let i=1;i<points.length-1;i++){

        const a=points[i-1];
        const b=points[i];
        const c=points[i+1];

        const ax=b.x-a.x;
        const ay=b.y-a.y;

        const bx=c.x-b.x;
        const by=c.y-b.y;

        const al=Math.hypot(ax,ay);
        const bl=Math.hypot(bx,by);

        if(al<.001 || bl<.001)continue;

        const dot=Math.max(
          -1,Math.min(
            1,(ax*bx+ay*by)/(al*bl)
          )
        );

        turns+=Math.acos(dot);
      }

      return (
        Math.max(0,actual-direct)*.75+
        backtracking*1.7+
        turns*16
      );
    };

    /* END PPI NATURAL GRAPH ROUTES V4.3 */

    /* PPI SVG GEOMETRY CACHE V4.14.3 */

    const ppiGeometryCache=new Map();

    const ppiGeometryMaxEntries=512;
    const ppiGeometryMaxPoints=100000;

    let ppiGeometryPointCount=0;

    const ppiGeometryStats={
      hits:0,
      misses:0,
      evictions:0,
      oversized:0,
      savedPoints:0,
      measuredPoints:0,
      measurementMs:0
    };

    const ppiGeometryCopy=entry=>({
      length:entry.length,
      points:entry.points.map(
        point=>({x:point.x,y:point.y})
      )
    });

    const ppiGeometryLookup=(pathData,measure)=>{

      const cached=ppiGeometryCache.get(pathData);

      if(cached){

        ppiGeometryStats.hits++;
        ppiGeometryStats.savedPoints+=cached.points.length;

        ppiGeometryCache.delete(pathData);
        ppiGeometryCache.set(pathData,cached);

        return ppiGeometryCopy(cached);
      }

      ppiGeometryStats.misses++;

      const started=performance.now();

      let result;

      try{
        result=measure();
      }finally{
        ppiGeometryStats.measurementMs+=
          performance.now()-started;
      }

      if(!result)return null;

      ppiGeometryStats.measuredPoints+=result.points.length;

      if(!Number.isFinite(result.length) ||
         result.length<1 ||
         result.points.some(point=>
           !Number.isFinite(point.x) ||
           !Number.isFinite(point.y)
         )){
        return result;
      }

      if(result.points.length>ppiGeometryMaxPoints ||
         pathData.length>16384){

        ppiGeometryStats.oversized++;

        return result;
      }

      while(
        ppiGeometryCache.size>=ppiGeometryMaxEntries ||
        ppiGeometryPointCount+result.points.length>
          ppiGeometryMaxPoints
      ){

        const oldest=ppiGeometryCache.keys().next();

        if(oldest.done)break;

        const removed=ppiGeometryCache.get(oldest.value);

        ppiGeometryPointCount-=removed.points.length;

        ppiGeometryCache.delete(oldest.value);

        ppiGeometryStats.evictions++;
      }

      const stored=ppiGeometryCopy(result);

      ppiGeometryCache.set(pathData,stored);

      ppiGeometryPointCount+=stored.points.length;

      return result;
    };

    const ppiGeometryReport=()=>({

      entries:ppiGeometryCache.size,
      points:ppiGeometryPointCount,
      hits:ppiGeometryStats.hits,
      misses:ppiGeometryStats.misses,

      hitRate:Math.round(
        100*ppiGeometryStats.hits/
        Math.max(
          1,
          ppiGeometryStats.hits+
          ppiGeometryStats.misses
        )
      ),

      evictions:ppiGeometryStats.evictions,
      oversized:ppiGeometryStats.oversized,
      savedPoints:ppiGeometryStats.savedPoints,
      measuredPoints:ppiGeometryStats.measuredPoints,

      measurementMs:Math.round(
        ppiGeometryStats.measurementMs*100
      )/100
    });

    /* END PPI SVG GEOMETRY CACHE V4.14.3 */

    const ppiGraphEvaluatePath=(pathData,obstacles)=>{
      let temporary=null;

      try{

        const measured=ppiGeometryLookup(
          pathData,
          ()=>{
      temporary=el('path',{
        d:pathData,
        fill:'none',
        stroke:'none',
        visibility:'hidden',
        'pointer-events':'none'
      });

      svg.append(temporary);
        const length=temporary.getTotalLength();

        if(!Number.isFinite(length) ||
           length<1)return null;

        const count=Math.max(
          25,Math.ceil(length/5)+1
        );

        const points=Array.from(
          {length:count},(_,i)=>{

            const p=temporary.getPointAtLength(
              length*i/(count-1)
            );

            return {x:p.x,y:p.y};
          }
        );

            return {length,points};
          }
        );

        if(!measured)return null;

        const {length,points}=measured;

        if(points.some(p=>
          !Number.isFinite(p.x) ||
          !Number.isFinite(p.y) ||
          p.x<0 || p.y<0 ||
          p.x>w || p.y>h
        ))return null;

        if(!unobstructed(
          points,obstacles
        ))return null;

        const crossings=crossingPenalty(points);
        const congestion=closePenalty(points);

        const shapePenalty=
          ppiGraphShapePenalty(points)+
          ppiHarmonicShape(points).penalty;

        const endpointCrossings=
          ppiHarmonicEndpointCrossings(points);

        return {
          pathData,
          length,
          crossings,
          congestion,
          shapePenalty,
          endpointCrossings,

          score:length+
            crossings*ppiAdaptiveCrossingWeight(length)+
            endpointCrossings*65+
            congestion*.85+
            shapePenalty
        };

      }finally{
        temporary?.remove();
      }
    };

    /* END PPI GRAPH ROUTE EVALUATION V4.2 */

    const links=active.links.slice();

    let ppiFinalGraphSignature=ppiFinalGraphKey(
      active.id,w,h,positions,links
    );

    let ppiFinalGraphCached=null;

    if(links.length &&
       links.length<=ppiFinalGraphMaxRoutes &&
       count<=24){

      const cached=forceOptimization
        ? null
        : ppiFinalGraphRead(
            ppiFinalGraphSignature
          );

      if(
        cached &&
        cached.length===links.length &&
        cached.every((route,index)=>
          route.index===index &&
          route.from===String(links[index].from) &&
          route.to===String(links[index].to)
        )
      ){
        ppiFinalGraphCached=cached;
      }
    }

    let ppiFinalGraphCompleted=false;
    /* PPI FINAL GRAPH CACHE FIX V4.14.4C */

    let ppiFinalGraphFallbacks=0;

    const ppiFinalGraphReject=(reason,details={})=>{

      console.warn(
        '[Photo Sphere] Final graph cache REJECT',
        {
          reason,
          tourId:active?.id,
          width:w,
          height:h,
          panoramas:count,
          connections:links.length,
          initialFallbacks:ppiFinalGraphFallbacks,
          ...details
        }
      );

      return false;
    };

    /* END PPI FINAL GRAPH CACHE FIX V4.14.4C */

    const ppiFinalGraphComplete=reason=>{

      if(ppiFinalGraphCompleted)return;

      if(!ppiGraphWorkCurrent()){

        ppiFinalGraphReject(
          'graph-no-longer-current'
        );

        return;
      }

      /* PPI GRAPH IDLE COMPLETION V4.18.8 */

      if(
        reason==='incremental-add' ||
        reason==='incremental-delete'
      ){

        // First complete the visible incremental
        // graph and its internal attachment indexes.

        ppiFinalGraphCompleted=true;

        if(!ppiGraphSynchronizeIndexes()){

          ppiFinalGraphReject(
            'graph-index-inconsistent'
          );

          return;
        }

        // A provisional graph must never become
        // the persistent final layout.

        ppiGraphIdleSchedule(
          ppiGraphTaskScope,
          active,
          signature=>{

            ppiGraphScheduleWork(()=>{

              if(
                !ppiGraphWorkCurrent() ||
                !active ||
                ppiGraphIdleSignature(active)!==
                  signature
              )return;

              console.info(
                '[Photo Sphere] Idle optimization START V4.18.8',
                {
                  tourId:String(active.id),
                  connections:active.links.length,
                  delay:ppiGraphIdleDelay
                }
              );

              renderGraph(true);
            });
          }
        );

        console.info(
          '[Photo Sphere] Provisional graph V4.18.8',
          {
            reason,
            tourId:String(active.id),
            connections:active.links.length,
            scheduled:Boolean(
              ppiGraphTaskScope.ppiIdleJob
            )
          }
        );

        return;
      }

      /* END PPI GRAPH IDLE COMPLETION V4.18.8 */

      ppiActiveGraphRefine(reason);

      ppiReciprocalGraphRefine(reason);

      ppiReciprocalCorridorRefine(reason);

      ppiActiveLaneRefine(reason);

      ppiFinalGraphCompleted=true;

      if(!ppiGraphSynchronizeIndexes()){

        ppiFinalGraphReject(
          'graph-index-inconsistent'
        );

        return;
      }

      if(ppiFinalGraphCached)return;

      if(count>24){

        ppiFinalGraphReject(
          'panorama-limit'
        );

        return;
      }

      if(!links.length ||
         links.length>ppiFinalGraphMaxRoutes){

        ppiFinalGraphReject(
          'connection-limit'
        );

        return;
      }

      if(ppiGraphRouteRecords.length!==links.length){

        ppiFinalGraphReject(
          'incomplete-route-count',
          {
            expected:links.length,
            actual:ppiGraphRouteRecords.length
          }
        );

        return;
      }

      const currentPositions=new Map();

      for(const img of active.images){

        const id=String(img.id);
        const point=positions.get(id);

        if(!point){

          ppiFinalGraphReject(
            'panorama-changed',
            {panoramaId:id}
          );

          return;
        }

        currentPositions.set(id,point);
      }

      const currentWidth=Math.max(
        540,
        Math.round(container.clientWidth-16)
      );

      const currentSignature=ppiFinalGraphKey(
        active.id,
        currentWidth,
        h,
        currentPositions,
        active.links
      );

      if(currentSignature!==ppiFinalGraphSignature){

        ppiFinalGraphReject(
          'layout-changed-during-optimization',
          {
            originalWidth:w,
            currentWidth,
            originalSignature:ppiFinalGraphSignature,
            currentSignature
          }
        );

        return;
      }

      const routes=[];

      for(const record of ppiGraphRouteRecords){

        const path=record.curve.getAttribute('d');

        const hitPath=record.hit.getAttribute('d');

        if(!path || path!==hitPath){

          ppiFinalGraphReject(
            'inconsistent-visible-and-hit-path',
            {index:record.index}
          );

          return;
        }

        let length;

        try{
          length=record.curve.getTotalLength();
        }catch(error){

          ppiFinalGraphReject(
            'svg-measurement-failed',
            {index:record.index}
          );

          return;
        }

        if(!Number.isFinite(length) ||
           length<1){

          ppiFinalGraphReject(
            'invalid-final-path-length',
            {index:record.index}
          );

          return;
        }

        const expected=links[record.index];

        if(
          !expected ||
          String(expected.from)!==
            String(record.link.from) ||
          String(expected.to)!==
            String(record.link.to)
        ){

          ppiFinalGraphReject(
            'connection-identity-changed',
            {index:record.index}
          );

          return;
        }

        routes.push({

          index:record.index,
          from:String(record.link.from),
          to:String(record.link.to),
          path
        });
      }

      if(ppiFinalGraphStore(
        ppiFinalGraphSignature,routes
      )){

        console.info(
          '[Photo Sphere] Final graph cache STORE',
          {
            reason,
            tourId:active.id,
            width:w,
            height:h,
            connections:routes.length,
            initialFallbacks:ppiFinalGraphFallbacks,
            signature:ppiFinalGraphSignature,
            ...ppiFinalGraphReport()
          }
        );

      }else{

        ppiFinalGraphReject(
          'cache-storage-validation-failed',
          {
            routes:routes.length,
            ...ppiFinalGraphReport()
          }
        );
      }
    };
    const names=new Map(active.images.map(img=>[String(img.id),img.name]));
    let focusedCard=null;
    /* PPI GRAPH PERFORMANCE V4.8 */

    const ppiGraphEdgesByCard=new Map();

    const ppiGraphHoverStats={
      calls:0,
      changedEdges:0,
      maxMs:0,
      deferredFrames:0
    };

    let ppiGraphInteractionAt=-Infinity;

    const ppiGraphInteractionDelay=140;

    const ppiGraphMarkInteraction=()=>{
      ppiGraphInteractionAt=performance.now();
    };

    const ppiGraphInteractionPending=now=>
      now-ppiGraphInteractionAt<
        ppiGraphInteractionDelay;

    board.addEventListener(
      'pointermove',
      ppiGraphMarkInteraction,
      {passive:true}
    );

    board.addEventListener(
      'pointerdown',
      ppiGraphMarkInteraction,
      {passive:true}
    );

    board.addEventListener(
      'pointerover',
      ppiGraphMarkInteraction,
      {passive:true}
    );

    board.addEventListener(
      'pointerout',
      ppiGraphMarkInteraction,
      {passive:true}
    );

    board.addEventListener(
      'keydown',
      ppiGraphMarkInteraction
    );

    /* PPI GRAPH VIEWER PRIORITY V4.10.1 */

    const ppiGraphWorkStats={
      callbacks:0,
      viewerDeferrals:0,
      inputDeferrals:0,
      activeMs:0,
      longestMs:0,
      over8Ms:0,
      over16Ms:0,
      over50Ms:0
    };

    const ppiGraphWorkNotBefore=
      performance.now()+350;





    let ppiGraphOpeningUntil=0;

    const ppiGraphViewerVisible=()=>
      Boolean(
        previewDialog &&
        !previewDialog.hidden
      );

    const ppiGraphWorkCurrent=()=>
      ppiGraphTaskScopeCurrent(ppiGraphTaskScope) &&
      board.parentNode===container &&
      Boolean(active) &&
      active.id===tourId &&
      !byId('ppi-step-edit').hidden;

    const ppiGraphReportWork=reason=>{

      console.info(
        '[Photo Sphere] Graph V4.10.1',
        {
          reason,
          callbacks:
            ppiGraphWorkStats.callbacks,

          viewerDeferrals:
            ppiGraphWorkStats.viewerDeferrals,

          inputDeferrals:
            ppiGraphWorkStats.inputDeferrals,

          activeMs:Math.round(
            ppiGraphWorkStats.activeMs
          ),

          longestMs:Math.round(
            ppiGraphWorkStats.longestMs*100
          )/100,

          over8Ms:
            ppiGraphWorkStats.over8Ms,

          over16Ms:
            ppiGraphWorkStats.over16Ms,

          over50Ms:
            ppiGraphWorkStats.over50Ms
        }
      );
    };

    const ppiGraphWorkDelay=now=>{

      const blockedUntil=Math.max(
        ppiGraphWorkNotBefore,
        ppiGraphViewerResumeAfter,
        ppiGraphOpeningUntil
      );

      if(now<blockedUntil){

        return Math.max(
          16,
          blockedUntil-now
        );
      }

      if(ppiGraphInteractionPending(now)){

        ppiGraphWorkStats.inputDeferrals++;

        ppiGraphHoverStats.deferredFrames++;

        return 80;
      }

      return 0;
    };


    const ppiGraphScheduleWork=callback=>{

      const run=()=>{

        if(!ppiGraphWorkCurrent())return;

        if(ppiGraphViewerVisible()){

          ppiGraphWorkStats.viewerDeferrals++;

          ppiGraphTaskScopePause(
            ppiGraphTaskScope
          );

          ppiGraphTaskFrame(
            ppiGraphTaskScope,
            run
          );

          return;
        }

        const delay=ppiGraphWorkDelay(
          performance.now()
        );

        if(delay>0){

          ppiGraphTaskTimeout(ppiGraphTaskScope,
            ()=>{
              if(!ppiGraphWorkCurrent())return;

              ppiGraphTaskFrame(ppiGraphTaskScope,run);
            },
            delay
          );

          return;
        }

        const startedAt=performance.now();

        try{

          callback();

        }finally{

          const duration=
            performance.now()-startedAt;

          ppiGraphWorkStats.callbacks++;

          ppiGraphWorkStats.activeMs+=duration;

          ppiGraphWorkStats.longestMs=Math.max(
            ppiGraphWorkStats.longestMs,
            duration
          );

          if(duration>8){
            ppiGraphWorkStats.over8Ms++;
          }

          if(duration>16){
            ppiGraphWorkStats.over16Ms++;
          }

          if(duration>50){
            ppiGraphWorkStats.over50Ms++;

            console.warn(
              '[Photo Sphere] Slow graph task',
              {
                task:
                  callback.name||'anonymous',

                durationMs:Math.round(
                  duration*100
                )/100
              }
            );
          }
        }
      };

      // Yield before executing expensive routing.
      // Avoid chaining all expensive callbacks
      // directly into the rendering phase.

      ppiGraphTaskTimeout(ppiGraphTaskScope,
        ()=>{
          if(!ppiGraphWorkCurrent())return;

          ppiGraphTaskFrame(ppiGraphTaskScope,run);
        },
        0
      );
    };


    const ppiGraphPrepareViewerOpening=()=>{

      ppiGraphMarkInteraction();

      // Bridge the period between pointer input
      // and the actual opening of previewDialog.

      ppiGraphOpeningUntil=
        performance.now()+1000;

      ppiGraphReportWork(
        'panorama-opening-priority'
      );
    };

    /* END PPI GRAPH VIEWER PRIORITY V4.10.1 */

    const ppiGraphRegisterEdge=(path,from,to)=>{

      for(const id of new Set([
        String(from),
        String(to)
      ])){

        if(!ppiGraphEdgesByCard.has(id)){

          ppiGraphEdgesByCard.set(
            id,new Set()
          );
        }

        ppiGraphEdgesByCard.get(id).add(path);
      }
    };

    const ppiGraphFocusChanges=(
      index,previous,next
    )=>{

      const oldEdges=
        index.get(previous)||new Set();

      const newEdges=
        index.get(next)||new Set();

      const remove=[];
      const add=[];

      for(const edge of oldEdges){

        if(!newEdges.has(edge)){
          remove.push(edge);
        }
      }

      for(const edge of newEdges){

        if(!oldEdges.has(edge)){
          add.push(edge);
        }
      }

      return {remove,add};
    };

    /* END PPI GRAPH PERFORMANCE V4.8 */

    /* PPI ACTIVE GRAPH CONNECTIONS V4.18.2 */

    const ppiActiveSharedCards=(a,b)=>{

      const ids=new Set([
        String(b.from),
        String(b.to)
      ]);

      return [...new Set([
        String(a.from),
        String(a.to)
      ])].filter(id=>ids.has(id));
    };

    // Detect proper intersections and intersections
    // at sampled vertices. Also detect collinear
    // overlapping segments.

    const ppiActiveSegmentConflict=(a,b,c,d)=>{

      const epsilon=.000001;

      const min=(x,y)=>Math.min(x,y);
      const max=(x,y)=>Math.max(x,y);

      if(
        max(a.x,b.x)<min(c.x,d.x)-epsilon ||
        max(c.x,d.x)<min(a.x,b.x)-epsilon ||
        max(a.y,b.y)<min(c.y,d.y)-epsilon ||
        max(c.y,d.y)<min(a.y,b.y)-epsilon
      )return false;

      const orientation=(p,q,r)=>
        (q.x-p.x)*(r.y-p.y)-
        (q.y-p.y)*(r.x-p.x);

      const o1=orientation(a,b,c);
      const o2=orientation(a,b,d);
      const o3=orientation(c,d,a);
      const o4=orientation(c,d,b);

      if(
        o1*o2<0 &&
        o3*o4<0
      )return true;

      const on=(p,q,r)=>
        Math.abs(orientation(p,q,r))<epsilon &&
        r.x>=min(p.x,q.x)-epsilon &&
        r.x<=max(p.x,q.x)+epsilon &&
        r.y>=min(p.y,q.y)-epsilon &&
        r.y<=max(p.y,q.y)+epsilon;

      return (
        on(a,b,c) ||
        on(a,b,d) ||
        on(c,d,a) ||
        on(c,d,b)
      );
    };

    const ppiActivePathsConflict=(a,b)=>{

      if(a.length<2 || b.length<2)return false;

      for(let i=1;i<a.length;i++){

        for(let j=1;j<b.length;j++){

          if(ppiActiveSegmentConflict(
            a[i-1],a[i],
            b[j-1],b[j]
          ))return true;
        }
      }

      return false;
    };

    const ppiActiveConflictCounts=(
      link,points,neighbours
    )=>{

      const result=new Map([
        [String(link.from),0],
        [String(link.to),0]
      ]);

      for(const other of neighbours){

        const cards=ppiActiveSharedCards(
          link,other.link
        );

        if(!cards.length)continue;

        if(!ppiActivePathsConflict(
          points,other.points
        ))continue;

        for(const id of cards){

          result.set(id,(result.get(id)||0)+1);
        }
      }

      return result;
    };

    const ppiActiveConflictTotal=counts=>
      [...counts.values()].reduce(
        (sum,value)=>sum+value,0
      );

    const ppiActiveAccept=(before,after)=>{

      for(const [id,value] of after){

        if(value>(before.get(id)||0)){
          return false;
        }
      }

      return (
        ppiActiveConflictTotal(after)<
        ppiActiveConflictTotal(before)
      );
    };

    /* END PPI ACTIVE GRAPH CONNECTIONS V4.18.2 */

    /* PPI RECIPROCAL GRAPH PAIRS V4.18.3 */

    const ppiReciprocalPair=(a,b)=>
      String(a.from)!==String(a.to) &&
      String(a.from)===String(b.to) &&
      String(a.to)===String(b.from);

    const ppiReciprocalArrangements=(a,b)=>{

      const result=[];

      for(const swapStart of [false,true]){

        for(const swapEnd of [false,true]){

          result.push({

            startA:swapStart?b.end:a.start,

            endA:swapEnd?b.start:a.end,

            startB:swapEnd?a.end:b.start,

            endB:swapStart?a.start:b.end

          });
        }
      }

      return result;
    };

    const ppiReciprocalSmoothPath=(
      start,end,bend
    )=>{

      const dx=end.x-start.x;
      const dy=end.y-start.y;

      const length=Math.hypot(dx,dy)||1;

      const nx=-dy/length;
      const ny=dx/length;

      const cx=(start.x+end.x)/2+nx*bend;
      const cy=(start.y+end.y)/2+ny*bend;

      return `M ${start.x} ${start.y} Q ${cx} ${cy} ${end.x} ${end.y}`;
    };

    /* END PPI RECIPROCAL GRAPH PAIRS V4.18.3 */

    const ppiGraphRouteRecords=[];

    const ppiGraphStartedAt=performance.now();

    const drawConnection=(link,index,preparedRoute=null)=>{
      const a=positions.get(String(link.from)),b=positions.get(String(link.to));
      if(!a||!b)return;
      const dx=b.x-a.x,dy=b.y-a.y,d=Math.hypot(dx,dy);if(d<1)return;
      const ux=dx/d,uy=dy/d,nx=-uy,ny=ux;
      const n={x:nx,y:ny};
      const directionKey=String(link.from)+'>'+String(link.to);
      const sequence=pairKeys.get(directionKey)||[index];
      const lane=sequence.indexOf(index);
      const offset=18+lane*11;
      const aEdge=preparedRoute?.start||attachmentSlots.get(index+':from')||anchorOnCard(a,b,n,offset);
      const bEdge=preparedRoute?.end||attachmentSlots.get(index+':to')||anchorOnCard(b,a,n,offset);
      const ax=aEdge.x,ay=aEdge.y,bx=bEdge.x,by=bEdge.y;
      const startPoint={x:ax,y:ay},endPoint={x:bx,y:by};
      const obstacles=rectangles.filter(r=>r.id!==String(link.from)&&r.id!==String(link.to));
      let dPath;

      const cachedRoute=ppiFinalGraphCached?.[index];

      if(preparedRoute){
        dPath=preparedRoute.path;
      }else if(cachedRoute){
        dPath=cachedRoute.path;
      }else{
        const originalRoute=()=>{
          // Prefer near-straight strokes between neighbours. Reverse links naturally
          // curve to opposite sides because their direction normal is reversed.
          let best=null;
          const baseBend=Math.min(36,Math.max(7,d*.065))+lane*9;
          for(const bend of [baseBend,baseBend*.45,0,-baseBend*.45,-baseBend,baseBend*1.6,-baseBend*1.6]){
            const control={x:(ax+bx)/2+nx*bend,y:(ay+by)/2+ny*bend};
            const pts=curvePoints(startPoint,control,endPoint);
            if(!unobstructed(pts,obstacles))continue;
            const score=crossingPenalty(pts)*150+closePenalty(pts)*2.4+Math.abs(bend-baseBend)*.45;
            if(!best||score<best.score)best={score,control,pts};
          }
          let dPath;
          if(best){
            dPath=`M ${ax} ${ay} Q ${best.control.x} ${best.control.y} ${bx} ${by}`;

          }else{
            const route=detour(startPoint,endPoint,obstacles);
            dPath=pathForPoints(route||[startPoint,endPoint],obstacles);

          }
          return dPath;
        };

        /* PPI GRAPH ROUTE SELECTION V4.2 */

        const safeObstacles=rectangles;

        let best=null;

        const consider=(pathData,preference=0)=>{

          const result=ppiGraphEvaluatePath(
            pathData,safeObstacles
          );

          if(!result)return;

          result.score+=preference;

          if(!best ||
             result.score<best.score-1e-6){
            best=result;
          }
        };

        const baseBend=
          Math.min(36,Math.max(7,d*.065))+lane*9;

        const bends=[
          baseBend,
          baseBend*.45,
          0,
          -baseBend*.45,
          -baseBend,
          baseBend*1.6,
          -baseBend*1.6
        ];

        if(d>330){
          bends.push(
            baseBend*1.9,
            -baseBend*1.9
          );
        }

        for(const bend of bends){

          const control={
            x:(ax+bx)/2+nx*bend,
            y:(ay+by)/2+ny*bend
          };

          consider(
            `M ${ax} ${ay} Q ${control.x} ${control.y} ${bx} ${by}`,
            Math.abs(bend-baseBend)*.45
          );
        }

        const needsAlternative=
          !best ||
          best.crossings>0 ||
          best.congestion>65;

        if(needsAlternative){

          const route=detour(
            startPoint,endPoint,safeObstacles,false
          );

          if(route){
            consider(
              pathForPoints(route,safeObstacles),
              24
            );
          }

          if(count<=24 && (
            !best ||
            best.crossings>0 ||
            best.congestion>65
          )){

            const alternative=detour(
              startPoint,endPoint,
              safeObstacles,true
            );

            if(alternative){
              consider(
                pathForPoints(
                  alternative,safeObstacles
                ),
                18
              );
            }
          }
        }

        // Never silently remove a stored connection.
        // Keep the established route as a fallback.

        if(!best){
          ppiFinalGraphFallbacks++;
          console.warn(
            'Photo Sphere: Graph routing fallback',
            link.from,link.to
          );
        }

        dPath=best
          ? best.pathData
          : originalRoute();

        /* END PPI GRAPH ROUTE SELECTION V4.2 */
      }

      const curve=el('path',{d:dPath,fill:'none',stroke:'#147eae','stroke-width':3.5,'marker-end':'url(#ppi-graph-arrow-046)',class:'ppi-tour-edge-visible'});
      svg.append(curve);
      // Score later edges against the real smooth path, not the original
      // straight detour waypoints (these can differ substantially).
      const total=curve.getTotalLength();
      const sampleCount=Math.max(25,Math.ceil(total/13));
      const samples=Array.from({length:sampleCount},(_,i)=>{
        const pt=curve.getPointAtLength(total*i/(sampleCount-1));
        return {x:pt.x,y:pt.y};
      });
      indexPlottedSegments(samples);
      curve.dataset.from=String(link.from);
      curve.dataset.to=String(link.to);
      ppiGraphRegisterEdge(
        curve,link.from,link.to
      );
      curve.classList.toggle('ppi-edge-related',focusedCard===curve.dataset.from||focusedCard===curve.dataset.to);
      // Wide invisible hit stroke: only the hovered connection reveals its delete control.
      const hit=el('path',{d:dPath,fill:'none',stroke:'transparent','stroke-width':19,'pointer-events':'stroke'});
      hit.style.cursor='pointer';svg.append(hit);
      hit.dataset.from=String(link.from);hit.dataset.to=String(link.to);
      // Centre on the actual SVG path length, not at t=0.5 of the curve.
      const center=curve.getPointAtLength(total/2);
      const midx=center.x,midy=center.y;
      const source=names.get(String(link.from))||'Panorama';
      const target=names.get(String(link.to))||'Panorama';
      const del=node('button',undefined,'ppi-tour-edge-delete');del.type='button';del.append(node('span','×','ppi-delete-glyph'));
      del.style.left=midx+'px';del.style.top=midy+'px';
      del.title=`Verbindung löschen: ${source} → ${target}`;
      del.setAttribute('aria-label',del.title);
      del.addEventListener('click',event=>{event.stopPropagation();removeLink(link);});
      del.addEventListener('mouseenter',()=>activateEdge(del));
      del.addEventListener('mouseleave',scheduleEdgeLeave);
      del.addEventListener('focus',()=>activateEdge(del));
      del.addEventListener('blur',()=>activateEdge(null));
      hit.addEventListener('mouseenter',()=>activateEdge(del));
      hit.addEventListener('mouseleave',scheduleEdgeLeave);
      hit.addEventListener('click',()=>activateEdge(del));
      edgeButtons.push({button:del,path:curve});board.insertBefore(del,firstCard);

      ppiGraphRouteRecords.push({
        link,
        index,
        curve,
        hit,
        button:del,
        start:cachedRoute
          ? {x:samples[0].x,y:samples[0].y}
          : {...startPoint},
        end:cachedRoute
          ? {
              x:samples[samples.length-1].x,
              y:samples[samples.length-1].y
            }
          : {...endPoint},
        initialLength:total,
        points:samples
      });
    };
    /* PPI GLOBAL GRAPH OPTIMIZATION V4.4 */

    const ppiGlobalRouteSample=curve=>{

      const pathData=curve.getAttribute('d');

      if(pathData && ppiGeometryCache.has(pathData)){

        const measured=ppiGeometryLookup(
          pathData,
          ()=>null
        );

        if(measured)return measured.points;
      }


      const length=curve.getTotalLength();

      if(!Number.isFinite(length) ||
         length<1)return [];

      const count=Math.max(
        25,Math.ceil(length/5)+1
      );

      return Array.from(
        {length:count},(_,i)=>{

          const point=curve.getPointAtLength(
            length*i/(count-1)
          );

          return {
            x:point.x,
            y:point.y
          };
        }
      );
    };


    const ppiGlobalRebuildIndex=(excluded,second=null)=>{

      plottedCells.clear();

      for(const record of ppiGraphRouteRecords){

        if(record===excluded || record===second)continue;

        indexPlottedSegments(record.points);
      }
    };


    const ppiGlobalRouteAccept=(
      current,candidate,initialLength
    )=>{

      if(!current || !candidate)return false;

      if(!Number.isFinite(candidate.length) ||
         !Number.isFinite(candidate.crossings) ||
         !Number.isFinite(candidate.score)){
        return false;
      }

      // Never trade fewer crossings for
      // an excessively long detour.

      const maxLength=
        Math.min(
          initialLength*1.35+30,
          current.length*1.35+30
        );

      if(candidate.length>maxLength)return false;

      // The global crossing count must decrease.

      if(candidate.crossings>current.crossings){
        return false;
      }

      // Avoid replacing crossings with heavily
      // overlapping or unnecessarily complex paths.

      if(candidate.congestion>
         current.congestion+Math.max(
           80,current.congestion*.20
         )){
        return false;
      }

      return ppiHarmonicAccept(current,candidate);
    };


    /* PPI ADAPTIVE GRAPH CURVES V4.11 */

    const ppiAdaptiveGraphCurves=(
      start,end,budget=7
    )=>{

      const dx=end.x-start.x;
      const dy=end.y-start.y;

      const length=Math.hypot(dx,dy);

      if(!Number.isFinite(length) ||
         length<1)return [];

      const nx=-dy/length;
      const ny=dx/length;

      const point=(position,offset)=>({

        x:start.x+
          dx*position+
          nx*offset,

        y:start.y+
          dy*position+
          ny*offset
      });

      const format=p=>
        `${p.x.toFixed(3)} ${p.y.toFixed(3)}`;

      const prefix=`M ${format(start)}`;

      const suffix=format(end);

      const quadratic=offset=>{

        const control=point(.5,offset);

        return `${prefix} Q ${
          format(control)
        } ${suffix}`;
      };

      const cubic=(first,second)=>{

        const c1=point(.28,first);
        const c2=point(.72,second);

        return `${prefix} C ${
          format(c1)
        } ${format(c2)} ${suffix}`;
      };

      // Scale the offset according to the
      // actual connection length.

      const small=Math.min(
        36,
        Math.max(12,length*.10)
      );

      const medium=Math.min(
        76,
        Math.max(24,length*.19)
      );

      const large=Math.min(
        120,
        Math.max(40,length*.27)
      );

      const paths=[

        // Straight route.
        `${prefix} L ${suffix}`,

        // Gentle symmetric curves.
        quadratic(small),
        quadratic(-small),

        // Bend predominantly near the end.
        cubic(medium*.18,medium),
        cubic(-medium*.18,-medium),

        // Bend predominantly near the start.
        cubic(medium,medium*.18),
        cubic(-medium,-medium*.18)
      ];

      if(budget>=11){

        paths.push(

          // Wider symmetric alternatives.
          quadratic(large),
          quadratic(-large),

          // Smooth wider bypasses.
          cubic(large,large),
          cubic(-large,-large)
        );
      }

      return [...new Set(paths)].slice(
        0,budget
      );
    };


    const ppiAdaptiveCrossingWeight=(
      length
    )=>{

      // Crossings should cost more than
      // a modest additional route length.

      if(!Number.isFinite(length)){
        return 190;
      }

      return 190+
        Math.min(
          70,
          Math.max(0,length)*.08
        );
    };

    /* END PPI ADAPTIVE GRAPH CURVES V4.11 */

    const ppiGlobalRouteCandidates=record=>{

      const start=record.start;
      const end=record.end;

      const dx=end.x-start.x;
      const dy=end.y-start.y;

      const length=Math.hypot(dx,dy)||1;

      const nx=-dy/length;
      const ny=dx/length;

      const mx=(start.x+end.x)/2;
      const my=(start.y+end.y)/2;

      const paths=new Set();

      // Alternative smooth curves with the
      // same attachment points.

      for(const data of ppiAdaptiveGraphCurves(
        start,end,11
      )){
        paths.add(data);
      }

      // Search free corridors with the entire
      // remaining connection network indexed.

      for(const balanced of [false,true]){

        if(balanced && count>16)continue;

        const route=detour(
          start,end,rectangles,balanced
        );

        if(route){

          paths.add(
            pathForPoints(route,rectangles)
          );
        }
      }

      return [...paths];
    };


    const ppiGlobalOptimizeOne=record=>{

      ppiGlobalRebuildIndex(record);

      const currentPath=
        record.curve.getAttribute('d');

      const current=ppiGraphEvaluatePath(
        currentPath,rectangles
      );

      if(!current ||
         current.crossings===0){

        return false;
      }

      let best=null;

      for(const pathData of
          ppiGlobalRouteCandidates(record)){

        if(pathData===currentPath)continue;

        const candidate=ppiGraphEvaluatePath(
          pathData,rectangles
        );

        if(!ppiGlobalRouteAccept(
          current,candidate,
          record.initialLength
        )){
          continue;
        }

        if(!best ||
           candidate.crossings<best.crossings ||
           (
             candidate.crossings===best.crossings &&
             candidate.score<best.score
           )){

          best=candidate;
        }
      }

      if(!best)return false;

      // Update visible geometry and all editing
      // controls together. Preserve link identity.

      record.curve.setAttribute(
        'd',best.pathData
      );

      record.hit.setAttribute(
        'd',best.pathData
      );

      const total=
        record.curve.getTotalLength();

      const center=
        record.curve.getPointAtLength(total/2);

      record.button.style.left=center.x+'px';
      record.button.style.top=center.y+'px';

      record.points=ppiGlobalRouteSample(
        record.curve
      );

      return true;
    };


    const ppiGlobalCrossingCount=()=>{

      let total=0;

      for(const record of ppiGraphRouteRecords){

        ppiGlobalRebuildIndex(record);

        total+=crossingPenalty(record.points);
      }

      ppiGlobalRebuildIndex(null);

      // Every pair is counted twice.

      return Math.round(total/2);
    };


    /* PPI GRAPH PORT SWAP V4.5 */

    const ppiPortPairAccept=(before,after)=>{

      if(!before || !after)return false;

      if(![
        before.crossings,
        after.crossings,
        before.length,
        after.length,
        before.congestion,
        after.congestion,
        before.score,
        after.score
      ].every(Number.isFinite)){
        return false;
      }

      if(after.crossings>before.crossings){
        return false;
      }

      if(after.length>before.length*1.25+30){
        return false;
      }

      if(after.congestion>
         before.congestion+
         Math.max(100,before.congestion*.20)){
        return false;
      }

      return ppiHarmonicAccept(before,after);
    };


    const ppiPortReadPath=pathData=>{

      const temporary=el('path',{
        d:pathData,
        fill:'none',
        stroke:'none',
        visibility:'hidden',
        'pointer-events':'none'
      });

      svg.append(temporary);

      try{

        return ppiGlobalRouteSample(temporary);

      }finally{

        temporary.remove();
      }
    };


    const ppiPortPairEvaluate=(a,b)=>{

      const pa=ppiPortReadPath(a);
      const pb=ppiPortReadPath(b);

      if(pa.length<2 || pb.length<2){
        return null;
      }

      const ea=ppiGraphEvaluatePath(
        a,rectangles
      );

      const eb=ppiGraphEvaluatePath(
        b,rectangles
      );

      if(!ea || !eb)return null;

      let mutual=0;
      let mutualEndpoints=0;

      const totalA=ppiGraphRouteLength(pa);
      const totalB=ppiGraphRouteLength(pb);

      const nearEndpoint=(p,points)=>{

        const first=points[0];
        const last=points[points.length-1];

        return Math.min(
          Math.hypot(p.x-first.x,p.y-first.y),
          Math.hypot(p.x-last.x,p.y-last.y)
        )<=75;
      };

      for(const [p,q] of getSegments(pa)){

        for(const [r,s] of getSegments(pb)){

          if(segmentsIntersect(p,q,r,s)){
            mutual++;

            const midpoint={
              x:(p.x+q.x)/2,
              y:(p.y+q.y)/2
            };

            if(nearEndpoint(midpoint,pa) ||
               nearEndpoint(midpoint,pb)){
              mutualEndpoints++;
            }
          }
        }
      }

      let shared=0;

      const segments=getSegments(pb);

      for(const [p,q] of getSegments(pa)){

        const midpoint={
          x:(p.x+q.x)/2,
          y:(p.y+q.y)/2
        };

        let nearest=12*12;

        for(const [r,s] of segments){

          nearest=Math.min(
            nearest,
            pointSegDistanceSquared(
              midpoint,r,s
            )
          );
        }

        if(nearest<12*12){

          const deficit=
            12-Math.sqrt(nearest);

          shared+=deficit*deficit*
            Math.hypot(
              q.x-p.x,q.y-p.y
            )*.045;
        }
      }

      return {
        a:ea,
        b:eb,

        crossings:
          ea.crossings+
          eb.crossings+
          mutual,

        length:
          ea.length+eb.length,

        shapePenalty:
          ea.shapePenalty+
          eb.shapePenalty,

        endpointCrossings:
          ea.endpointCrossings+
          eb.endpointCrossings+
          mutualEndpoints,

        congestion:
          ea.congestion+
          eb.congestion+
          shared,

        score:
          ea.score+
          eb.score+
          mutual*240+
          mutualEndpoints*65+
          shared*.85
      };
    };


    const ppiPortCandidatePaths=(record,start,end)=>{

      const dx=end.x-start.x;
      const dy=end.y-start.y;

      const length=Math.hypot(dx,dy);

      if(length<1)return [];

      const nx=-dy/length;
      const ny=dx/length;

      const mx=(start.x+end.x)/2;
      const my=(start.y+end.y)/2;

      const paths=new Set();

      for(const data of ppiAdaptiveGraphCurves(
        start,end,7
      )){
        paths.add(data);
      }

      const route=detour(
        start,end,rectangles,false
      );

      if(route){

        paths.add(
          pathForPoints(
            route,rectangles
          )
        );
      }

      const valid=[];

      for(const data of paths){

        const result=ppiGraphEvaluatePath(
          data,rectangles
        );

        if(!result)continue;

        if(result.length>
           record.initialLength*1.35+30){
          continue;
        }

        valid.push(result);
      }

      valid.sort((a,b)=>
        a.crossings-b.crossings ||
        a.score-b.score
      );

      return valid.slice(0,3);
    };


    const ppiPortApply=(record,pathData,start,end)=>{

      record.curve.setAttribute(
        'd',pathData
      );

      record.hit.setAttribute(
        'd',pathData
      );

      const total=
        record.curve.getTotalLength();

      const center=
        record.curve.getPointAtLength(
          total/2
        );

      record.button.style.left=center.x+'px';
      record.button.style.top=center.y+'px';

      record.start={...start};
      record.end={...end};

      record.points=ppiGlobalRouteSample(
        record.curve
      );
    };


    const ppiPortSwap=(a,roleA,b,roleB)=>{

      if(a===b)return false;

      const idA=String(
        roleA==='start'
          ? a.link.from
          : a.link.to
      );

      const idB=String(
        roleB==='start'
          ? b.link.from
          : b.link.to
      );

      if(idA!==idB)return false;

      const pointA=a[roleA];
      const pointB=b[roleB];

      if(Math.hypot(
        pointA.x-pointB.x,
        pointA.y-pointB.y
      )<1)return false;

      ppiGlobalRebuildIndex(a,b);

      const before=ppiPortPairEvaluate(
        a.curve.getAttribute('d'),
        b.curve.getAttribute('d')
      );

      if(!before ||
         before.crossings===0){
        return false;
      }

      const startA=
        roleA==='start'?pointB:a.start;

      const endA=
        roleA==='end'?pointB:a.end;

      const startB=
        roleB==='start'?pointA:b.start;

      const endB=
        roleB==='end'?pointA:b.end;

      const pathsA=ppiPortCandidatePaths(
        a,startA,endA
      );

      const pathsB=ppiPortCandidatePaths(
        b,startB,endB
      );

      let best=null;

      for(const ca of pathsA){

        for(const cb of pathsB){

          const result=ppiPortPairEvaluate(
            ca.pathData,
            cb.pathData
          );

          if(!ppiPortPairAccept(
            before,result
          ))continue;

          if(!best ||
             result.crossings<best.crossings ||
             (
               result.crossings===best.crossings &&
               result.score<best.score
             )){

            best=result;
          }
        }
      }

      if(!best)return false;

      ppiPortApply(
        a,best.a.pathData,
        startA,endA
      );

      ppiPortApply(
        b,best.b.pathData,
        startB,endB
      );

      return true;
    };


    /* PPI FREE GRAPH PORTS V4.6 */

    // Generate independent attachment slots on
    // all four sides of the existing panorama card.

    const ppiFreePortSlots=(p,width,height,occupied)=>{

      const candidates=[];

      for(const delta of [
        0,-23,23,-46,46,-61,61
      ]){

        candidates.push(
          {x:p.x-115,y:p.y+delta,side:'left'},
          {x:p.x+115,y:p.y+delta,side:'right'}
        );
      }

      for(const delta of [
        0,-23,23,-46,46,-69,69,-89,89
      ]){

        candidates.push(
          {x:p.x+delta,y:p.y-88,side:'top'},
          {x:p.x+delta,y:p.y+88,side:'bottom'}
        );
      }

      return candidates.filter(candidate=>{

        if(candidate.x<8 ||
           candidate.y<8 ||
           candidate.x>width-8 ||
           candidate.y>height-8){
          return false;
        }

        return occupied.every(point=>
          Math.hypot(
            point.x-candidate.x,
            point.y-candidate.y
          )>=18
        );
      });
    };


    const ppiFreePortAccept=(
      current,candidate,initialLength
    )=>{

      if(!current || !candidate)return false;

      if(![
        current.length,
        current.crossings,
        current.congestion,
        current.score,
        candidate.length,
        candidate.crossings,
        candidate.congestion,
        candidate.score,
        initialLength
      ].every(Number.isFinite)){
        return false;
      }

      if(candidate.crossings>current.crossings){
        return false;
      }

      if(candidate.length>
         initialLength*1.35+30){
        return false;
      }

      if(candidate.length>
         current.length*1.25+30){
        return false;
      }

      if(candidate.congestion>
         current.congestion+
         Math.max(70,current.congestion*.20)){
        return false;
      }

      return ppiHarmonicAccept(current,candidate);
    };


    const ppiFreePortOccupied=(record,id)=>{

      const occupied=[];

      for(const other of ppiGraphRouteRecords){

        if(other===record)continue;

        if(String(other.link.from)===id){
          occupied.push(other.start);
        }

        if(String(other.link.to)===id){
          occupied.push(other.end);
        }
      }

      return occupied;
    };


    const ppiFreePortAlternatives=(
      record,role
    )=>{

      const id=String(
        role==='start'
          ? record.link.from
          : record.link.to
      );

      const center=positions.get(id);

      if(!center)return [];

      const current=record[role];

      const opposite=
        role==='start'
          ? record.end
          : record.start;

      const occupied=ppiFreePortOccupied(
        record,id
      );

      const slots=ppiFreePortSlots(
        center,w,h,occupied
      );

      const normals={
        left:{x:-1,y:0},
        right:{x:1,y:0},
        top:{x:0,y:-1},
        bottom:{x:0,y:1}
      };

      const ranked=[];

      for(const slot of slots){

        if(Math.hypot(
          slot.x-current.x,
          slot.y-current.y
        )<2)continue;

        const normal=normals[slot.side];

        const exit={
          x:slot.x+normal.x*18,
          y:slot.y+normal.y*18
        };

        // Avoid blocked and off-board exits.

        if(exit.x<4 ||
           exit.y<4 ||
           exit.x>w-4 ||
           exit.y>h-4){
          continue;
        }

        if(segHits(
          slot,exit,rectangles
        )){
          continue;
        }

        const distance=Math.hypot(
          opposite.x-exit.x,
          opposite.y-exit.y
        );

        const shift=Math.hypot(
          current.x-slot.x,
          current.y-slot.y
        );

        ranked.push({
          ...slot,
          score:distance+shift*.15
        });
      }

      ranked.sort((a,b)=>
        a.score-b.score ||
        a.x-b.x ||
        a.y-b.y
      );

      // Keep at least one candidate from
      // each usable attachment side.

      const selected=[];

      for(const side of [
        'left','right','top','bottom'
      ]){

        const candidate=ranked.find(
          item=>item.side===side
        );

        if(candidate){
          selected.push(candidate);
        }
      }

      for(const candidate of ranked){

        if(selected.length>=6)break;

        if(!selected.includes(candidate)){
          selected.push(candidate);
        }
      }

      return selected;
    };


    /* PPI OUTER GRAPH CORRIDORS V4.7 */

    const ppiOuterCorridorCandidates=(
      start,end,width,height,obstacles,blocked
    )=>{

      if(!obstacles.length)return [];

      const margin=8;
      const clearance=12;

      const minX=Math.min(
        ...obstacles.map(r=>r.x1)
      );

      const maxX=Math.max(
        ...obstacles.map(r=>r.x2)
      );

      const minY=Math.min(
        ...obstacles.map(r=>r.y1)
      );

      const maxY=Math.max(
        ...obstacles.map(r=>r.y2)
      );

      const xs=new Set([
        margin,
        width-margin,
        minX-clearance,
        maxX+clearance
      ]);

      const ys=new Set([
        margin,
        height-margin,
        minY-clearance,
        maxY+clearance
      ]);

      // Include free corridors along individual
      // cards and unoccupied grid positions.

      for(const r of obstacles){

        xs.add(r.x1-clearance);
        xs.add(r.x2+clearance);

        ys.add(r.y1-clearance);
        ys.add(r.y2+clearance);
      }

      const result=[];
      const seen=new Set();

      const consider=(raw,kind)=>{

        const points=[];

        for(const p of raw){

          const previous=points[
            points.length-1
          ];

          if(!previous ||
             Math.hypot(
               p.x-previous.x,
               p.y-previous.y
             )>.01){

            points.push(p);
          }
        }

        if(points.length<2)return;

        if(points.some(p=>
          !Number.isFinite(p.x) ||
          !Number.isFinite(p.y) ||
          p.x<0 ||
          p.y<0 ||
          p.x>width ||
          p.y>height
        ))return;

        let length=0;

        for(let i=1;i<points.length;i++){

          const a=points[i-1];
          const b=points[i];

          if(blocked(a,b,obstacles)){
            return;
          }

          length+=Math.hypot(
            b.x-a.x,b.y-a.y
          );
        }

        const key=points.map(
          p=>p.x.toFixed(2)+
             ','+
             p.y.toFixed(2)
        ).join(';');

        if(seen.has(key))return;

        seen.add(key);

        result.push({
          points,
          kind,
          length
        });
      };

      // Horizontal corridors.

      for(const y of ys){

        if(y<margin ||
           y>height-margin)continue;

        consider([
          start,
          {x:start.x,y},
          {x:end.x,y},
          end
        ],y<minY || y>maxY
          ? 'outer'
          : 'free');
      }

      // Vertical corridors.

      for(const x of xs){

        if(x<margin ||
           x>width-margin)continue;

        consider([
          start,
          {x,y:start.y},
          {x,y:end.y},
          end
        ],x<minX || x>maxX
          ? 'outer'
          : 'free');
      }

      result.sort((a,b)=>
        a.length-b.length
      );

      // Keep at most two outer and two internal
      // alternatives. Avoid another large search.

      return [
        ...result.filter(
          r=>r.kind==='outer'
        ).slice(0,2),

        ...result.filter(
          r=>r.kind==='free'
        ).slice(0,2)
      ];
    };


    const ppiOuterCorridorPaths=(start,end)=>{

      const candidates=
        ppiOuterCorridorCandidates(
          start,end,w,h,
          rectangles,segHits
        );

      const paths=new Set();

      for(const candidate of candidates){

        paths.add(
          pathForPoints(
            candidate.points,
            rectangles
          )
        );
      }

      return [...paths];
    };

    /* END PPI OUTER GRAPH CORRIDORS V4.7 */

    const ppiFreePortPaths=(
      start,end,slot,role
    )=>{

      const dx=end.x-start.x;
      const dy=end.y-start.y;

      const length=Math.hypot(dx,dy);

      if(length<1)return [];

      const nx=-dy/length;
      const ny=dx/length;

      const mx=(start.x+end.x)/2;
      const my=(start.y+end.y)/2;

      const paths=new Set();

      // Prefer simple, smooth connections.

      for(const data of ppiAdaptiveGraphCurves(
        start,end,7
      )){
        paths.add(data);
      }

      // Respect the chosen attachment side
      // by providing an outward lead segment.

      const normals={
        left:{x:-1,y:0},
        right:{x:1,y:0},
        top:{x:0,y:-1},
        bottom:{x:0,y:1}
      };

      const normal=normals[slot.side];

      const exit={
        x:slot.x+normal.x*22,
        y:slot.y+normal.y*22
      };

      if(exit.x>=4 &&
         exit.y>=4 &&
         exit.x<=w-4 &&
         exit.y<=h-4 &&
         !segHits(slot,exit,rectangles)){

        const route=role==='start'
          ? detour(exit,end,rectangles,false)
          : detour(start,exit,rectangles,false);

        if(route){

          const points=role==='start'
            ? [start,...route]
            : [...route,end];

          paths.add(
            pathForPoints(points,rectangles)
          );
        }
      }

      for(const data of
          ppiOuterCorridorPaths(start,end)){

        paths.add(data);
      }

      return [...paths];
    };


    const ppiHarmonicSimplePaths=(start,end)=>{

      const dx=end.x-start.x;
      const dy=end.y-start.y;

      const length=Math.hypot(dx,dy);

      if(length<1)return [];

      const nx=-dy/length;
      const ny=dx/length;

      const mx=(start.x+end.x)/2;
      const my=(start.y+end.y)/2;

      return [
        `M ${start.x} ${start.y} L ${end.x} ${end.y}`,

        ...[-18,18,-36,36].map(bend=>
          `M ${start.x} ${start.y} Q ${
            mx+nx*bend
          } ${my+ny*bend} ${end.x} ${end.y}`
        )
      ];
    };

    /* PPI ACTIVE GRAPH REFINEMENT V4.18.2 */

    const ppiActiveGraphRefine=(reason)=>{

      // Incremental deletion retains every remaining
      // route. Addition may improve the NEW route only.

      if(reason==='incremental-delete')return;

      if(
        count>24 ||
        ppiGraphRouteRecords.length>60 ||
        ppiGraphRouteRecords.length<2 ||
        ppiGraphRouteRecords.length!==links.length
      )return;

      if(!ppiGraphWorkCurrent())return;

      if(ppiFinalGraphCached)return;

      const started=performance.now();

      let accepted=0;
      let evaluated=0;

      const maxEvaluations=240;
      const maxDuration=120;

      const budgetAvailable=()=>
        evaluated<maxEvaluations &&
        performance.now()-started<maxDuration;

      const records=reason==='incremental-add'
        ? ppiGraphRouteRecords.slice(-1)
        : ppiGraphRouteRecords.slice();

      const ranked=records.map(record=>{

        const neighbours=ppiGraphRouteRecords.filter(
          other=>other!==record &&
            ppiActiveSharedCards(
              record.link,other.link
            ).length>0
        );

        const conflicts=ppiActiveConflictCounts(
          record.link,
          record.points,
          neighbours
        );

        return {
          record,
          conflicts:ppiActiveConflictTotal(conflicts)
        };

      }).filter(
        item=>item.conflicts>0
      ).sort(
        (a,b)=>
          b.conflicts-a.conflicts ||
          a.record.index-b.record.index
      );

      try{

        for(const item of ranked){

          if(!budgetAvailable())break;

          const record=item.record;

          const neighbours=ppiGraphRouteRecords.filter(
            other=>other!==record &&
              ppiActiveSharedCards(
                record.link,other.link
              ).length>0
          );

          const before=ppiActiveConflictCounts(
            record.link,
            record.points,
            neighbours
          );

          if(!ppiActiveConflictTotal(before))continue;

          ppiGlobalRebuildIndex(record);

          const currentPath=record.curve.getAttribute('d');

          const current=ppiGraphEvaluatePath(
            currentPath,rectangles
          );

          if(!current)continue;

          let best=null;

          const consider=(pathData,start,end)=>{

            if(!budgetAvailable())return;

            if(!pathData || pathData===currentPath)return;

            evaluated++;

            const result=ppiGraphEvaluatePath(
              pathData,rectangles
            );

            if(!result)return;

            // Preserve sensible route lengths.
            if(result.length>
                current.length*1.35+40)return;

            if(result.length>
                record.initialLength*1.45+40)return;

            // Do not exchange a crossing for a
            // heavily bundled or excessively long route.
            if(result.congestion>
                current.congestion+
                Math.max(100,current.congestion*.30)){
              return;
            }

            // Do not create a large number of new
            // crossings with background connections.
            if(result.crossings>current.crossings+3){
              return;
            }

            const geometry=ppiGeometryCache.get(pathData);

            if(!geometry || geometry.points.length<2)return;

            const after=ppiActiveConflictCounts(
              record.link,
              geometry.points,
              neighbours
            );

            if(!ppiActiveAccept(before,after))return;

            const conflicts=ppiActiveConflictTotal(after);

            if(
              !best ||
              conflicts<best.conflicts ||
              (
                conflicts===best.conflicts &&
                result.score<best.result.score
              )
            ){

              best={
                result,
                start,
                end,
                conflicts
              };
            }
          };

          // First try existing attachment points.
          for(const data of ppiHarmonicSimplePaths(
            record.start,record.end
          )){

            if(!budgetAvailable())break;

            consider(
              data,record.start,record.end
            );
          }

          if(!best || best.conflicts>0){

            for(const data of ppiOuterCorridorPaths(
              record.start,record.end
            )){

              if(!budgetAvailable())break;

              consider(
                data,record.start,record.end
              );
            }
          }

          // Use available alternative attachment
          // slots if smooth direct paths are insufficient.

          if(
            budgetAvailable() &&
            (!best || best.conflicts>0)
          ){

            for(const role of ['start','end']){

              if(!budgetAvailable())break;

              const slots=ppiFreePortAlternatives(
                record,role
              );

              for(const slot of slots){

                if(!budgetAvailable())break;

                const start=role==='start'
                  ? {x:slot.x,y:slot.y}
                  : record.start;

                const end=role==='end'
                  ? {x:slot.x,y:slot.y}
                  : record.end;

                // Reuse inexpensive smooth curves.
                // No extra visibility-graph searches.

                for(const data of ppiHarmonicSimplePaths(
                  start,end
                )){

                  if(!budgetAvailable())break;

                  consider(data,start,end);
                }

                if(best && best.conflicts===0)break;
              }

              if(best && best.conflicts===0)break;
            }
          }

          if(!best)continue;

          ppiPortApply(
            record,
            best.result.pathData,
            best.start,
            best.end
          );

          accepted++;
        }

      }finally{

        ppiGlobalRebuildIndex(null);
      }

      console.info(
        '[Photo Sphere] Active connections V4.18.2',
        {
          reason,
          affectedRoutes:ranked.length,
          accepted,
          evaluated,
          durationMs:Math.round(
            (performance.now()-started)*100
          )/100
        }
      );
    };

    /* END PPI ACTIVE GRAPH REFINEMENT V4.18.2 */

    /* PPI RECIPROCAL GRAPH REFINEMENT V4.18.3 */

    const ppiReciprocalGraphRefine=(reason)=>{

      if(reason==='incremental-delete')return;

      if(
        !ppiGraphWorkCurrent() ||
        ppiFinalGraphCached ||
        count>24 ||
        ppiGraphRouteRecords.length>60 ||
        ppiGraphRouteRecords.length!==links.length
      )return;

      const records=ppiGraphRouteRecords;

      const started=performance.now();

      let pairs=0;
      let repaired=0;
      let unresolved=0;
      let evaluated=0;

      const maxEvaluationsPerPair=56;

      let pairEvaluations=0;

      const available=()=>
        pairEvaluations<maxEvaluationsPerPair;

      const conflictsWithOthers=(
        record,points,others
      )=>{

        const conflicts=new Set();

        for(const other of others){

          if(!ppiActiveSharedCards(
            record.link,other.link
          ).length)continue;

          if(ppiActivePathsConflict(
            points,other.points
          )){

            conflicts.add(other);
          }
        }

        return conflicts;
      };

      const noNewConflicts=(before,after)=>
        [...after].every(
          record=>before.has(record)
        );

      const evaluate=(
        start,end,bend,record
      )=>{

        if(!available())return null;

        evaluated++;
        pairEvaluations++;

        const path=ppiReciprocalSmoothPath(
          start,end,bend
        );

        const result=ppiGraphEvaluatePath(
          path,rectangles
        );

        if(!result)return null;

        if(
          result.length>
          record.initialLength*1.50+50
        )return null;

        const geometry=ppiGeometryCache.get(path);

        if(!geometry ||
           geometry.points.length<2){

          return null;
        }

        return {
          result,
          points:geometry.points,
          start,
          end
        };
      };

      try{

        for(let i=0;i<records.length;i++){

          const a=records[i];

          for(let j=i+1;j<records.length;j++){

            const b=records[j];

            if(!ppiReciprocalPair(
              a.link,b.link
            ))continue;

            // When adding a connection, only its
            // reciprocal partner may be moved.

            if(
              reason==='incremental-add' &&
              a!==records[records.length-1] &&
              b!==records[records.length-1]
            )continue;

            pairs++;

            pairEvaluations=0;

            if(!ppiActivePathsConflict(
              a.points,b.points
            ))continue;

            const others=records.filter(
              item=>item!==a && item!==b
            );

            const beforeA=conflictsWithOthers(
              a,a.points,others
            );

            const beforeB=conflictsWithOthers(
              b,b.points,others
            );

            // Both members are excluded from the
            // spatial index while evaluating the pair.

            ppiGlobalRebuildIndex(a,b);

            let best=null;

            const arrangements=
              ppiReciprocalArrangements(a,b);

            for(const arrangement of arrangements){

              if(!available())break;

              const candidatesA=[];
              const candidatesB=[];

              for(const bend of [
                0,8,-8,16,-16,28,-28
              ]){

                if(!available())break;

                const ca=evaluate(
                  arrangement.startA,
                  arrangement.endA,
                  bend,a
                );

                if(ca){

                  const conflicts=
                    conflictsWithOthers(
                      a,ca.points,others
                    );

                  if(noNewConflicts(
                    beforeA,conflicts
                  )){

                    candidatesA.push(ca);
                  }
                }

                const cb=evaluate(
                  arrangement.startB,
                  arrangement.endB,
                  bend,b
                );

                if(cb){

                  const conflicts=
                    conflictsWithOthers(
                      b,cb.points,others
                    );

                  if(noNewConflicts(
                    beforeB,conflicts
                  )){

                    candidatesB.push(cb);
                  }
                }
              }

              for(const ca of candidatesA){

                for(const cb of candidatesB){

                  // Reciprocal routes must never
                  // cross or touch one another.

                  if(ppiActivePathsConflict(
                    ca.points,cb.points
                  ))continue;

                  // Keep sufficient distance at
                  // the centre of both routes.

                  const ma=ca.points[
                    Math.floor(ca.points.length/2)
                  ];

                  const mb=cb.points[
                    Math.floor(cb.points.length/2)
                  ];

                  const separation=Math.hypot(
                    ma.x-mb.x,
                    ma.y-mb.y
                  );

                  if(separation<12)continue;

                  const score=
                    ca.result.score+
                    cb.result.score+
                    Math.abs(
                      ca.result.length-
                      cb.result.length
                    )*.25+
                    Math.abs(separation-24)*1.5;

                  if(
                    !best ||
                    score<best.score
                  ){

                    best={ca,cb,score};
                  }
                }
              }
            }

            if(!best){

              unresolved++;
              continue;
            }

            // Preserve a rollback snapshot for both
            // members before updating visible geometry.

            const oldA={
              path:a.curve.getAttribute('d'),
              start:{...a.start},
              end:{...a.end}
            };

            const oldB={
              path:b.curve.getAttribute('d'),
              start:{...b.start},
              end:{...b.end}
            };

            try{

              ppiPortApply(
                a,
                best.ca.result.pathData,
                best.ca.start,
                best.ca.end
              );

              ppiPortApply(
                b,
                best.cb.result.pathData,
                best.cb.start,
                best.cb.end
              );

              if(ppiActivePathsConflict(
                a.points,b.points
              )){

                throw new Error(
                  'Reciprocal paths still intersect'
                );
              }

              if(
                !noNewConflicts(
                  beforeA,
                  conflictsWithOthers(
                    a,a.points,others
                  )
                ) ||
                !noNewConflicts(
                  beforeB,
                  conflictsWithOthers(
                    b,b.points,others
                  )
                )
              ){

                throw new Error(
                  'New active connection conflict'
                );
              }

              repaired++;

            }catch(error){

              ppiPortApply(
                a,oldA.path,
                oldA.start,oldA.end
              );

              ppiPortApply(
                b,oldB.path,
                oldB.start,oldB.end
              );

              unresolved++;

              console.warn(
                '[Photo Sphere] Reciprocal pair rollback',
                error.message
              );
            }
          }
        }

      }finally{

        ppiGlobalRebuildIndex(null);
      }

      console.info(
        '[Photo Sphere] Reciprocal pairs V4.18.3',
        {
          reason,
          pairs,
          repaired,
          unresolved,
          evaluated,
          durationMs:Math.round(
            (performance.now()-started)*100
          )/100,
          evaluationsPerPair:maxEvaluationsPerPair
        }
      );
    };

    /* END PPI RECIPROCAL GRAPH REFINEMENT V4.18.3 */

    /* PPI RECIPROCAL CORRIDORS V4.18.4 */

    const ppiReciprocalPortDistance=(a,b)=>
      Math.hypot(a.x-b.x,a.y-b.y);

    const ppiReciprocalPortsCompatible=(a,b)=>
      ppiReciprocalPortDistance(a.start,b.end)>=18 &&
      ppiReciprocalPortDistance(a.end,b.start)>=18;

    const ppiReciprocalSetUnion=(a,b)=>
      new Set([...a,...b]);

    const ppiReciprocalNoNewConflicts=(before,after)=>
      [...after].every(item=>before.has(item));

    // Measure clearance along the sampled curves,
    // rather than only at their middle points.

    const ppiReciprocalClearance=(a,b)=>{

      const distance=(p,u,v)=>{

        const dx=v.x-u.x;
        const dy=v.y-u.y;

        const den=dx*dx+dy*dy;

        const t=den
          ? Math.max(0,Math.min(
              1,
              ((p.x-u.x)*dx+(p.y-u.y)*dy)/den
            ))
          : 0;

        return Math.hypot(
          p.x-u.x-t*dx,
          p.y-u.y-t*dy
        );
      };

      const measure=(first,second)=>{

        let penalty=0;
        let minimum=Infinity;
        let samples=0;

        const stride=Math.max(
          1,Math.floor(first.length/32)
        );

        for(let i=0;i<first.length;i+=stride){

          let nearest=Infinity;

          for(let j=1;j<second.length;j++){

            nearest=Math.min(
              nearest,
              distance(
                first[i],
                second[j-1],
                second[j]
              )
            );
          }

          minimum=Math.min(minimum,nearest);

          penalty+=Math.max(
            0,18-nearest
          )**2;

          samples++;
        }

        return {
          minimum,
          penalty:penalty/Math.max(1,samples)
        };
      };

      const ab=measure(a,b);
      const ba=measure(b,a);

      return {
        minimum:Math.min(ab.minimum,ba.minimum),
        penalty:(ab.penalty+ba.penalty)/2
      };
    };

    /* PPI BALANCED PAIR SEARCH V4.18.5 */

    /* PPI RECIPROCAL PRIORITY V4.18.6 */

    const ppiReciprocalNewConflicts=(before,after)=>
      [...after].filter(
        item=>!before.has(item)
      );

    const ppiReciprocalBetter=(candidate,current)=>{

      if(!candidate)return false;

      if(!current)return true;

      const a=candidate.newConflicts??0;
      const b=current.newConflicts??0;

      if(a!==b)return a<b;

      return candidate.score<current.score;
    };

    const ppiReciprocalCanImprove=(
      candidate,current
    )=>{

      if(!current)return true;

      if(
        candidate.newConflicts<
        current.newConflicts
      )return true;

      if(
        candidate.newConflicts>
        current.newConflicts
      )return false;

      return candidate.score<current.score;
    };

    /* END PPI RECIPROCAL PRIORITY V4.18.6 */

    const ppiBalancedPairSearch=(
      streamA,streamB,evaluate,compare,limit
    )=>{

      const options=[[],[]];

      const streams=[streamA,streamB];

      const seen=[new Set(),new Set()];

      const attempted=[0,0];

      const finished=[false,false];

      let best=null;

      let compared=0;

      const maxOptions=48;

      for(let turn=0;turn<limit;turn++){

        for(let side=0;side<2;side++){

          if(finished[side])continue;

          let next=streams[side].next();

          while(
            !next.done &&
            seen[side].has(next.value.path)
          ){

            next=streams[side].next();
          }

          if(next.done){

            finished[side]=true;
            continue;
          }

          seen[side].add(next.value.path);

          attempted[side]++;

          const candidate=evaluate(
            next.value,side
          );

          if(!candidate)continue;

          // Compare immediately, before generating
          // additional alternatives.

          for(const other of options[1-side]){

            const a=side===0?candidate:other;
            const b=side===0?other:candidate;

            compared++;

            const result=compare(a,b,best);

            if(ppiReciprocalBetter(
              result,best
            )){

              best=result;
            }
          }

          options[side].push(candidate);

          options[side].sort((a,b)=>
            (a.newConflicts??0)-
              (b.newConflicts??0) ||
            a.conflicts.size-b.conflicts.size ||
            a.result.score-b.result.score
          );

          if(options[side].length>maxOptions){

            options[side].length=maxOptions;
          }
        }

        if(finished.every(Boolean))break;
      }

      return {
        best,
        compared,
        attempted,
        valid:options.map(items=>items.length)
      };
    };

    /* END PPI BALANCED PAIR SEARCH V4.18.5 */


    const ppiReciprocalCorridorRefine=reason=>{

      if(
        reason==='incremental-delete' ||
        !ppiGraphWorkCurrent() ||
        ppiFinalGraphCached ||
        count>24 ||
        ppiGraphRouteRecords.length>60 ||
        ppiGraphRouteRecords.length!==links.length
      )return;

      const records=ppiGraphRouteRecords;

      const started=performance.now();

      let evaluated=0;
      let compared=0;
      let repaired=0;
      let remaining=0;

      const stats={
        invalidGeometry:0,
        excessiveLength:0,
        occupiedPorts:0,
        mutualCrossing:0,
        newActiveConflicts:0,
        insufficientClearance:0,
        protectedPairRejected:0,
        inferiorCombinations:0,
        clearanceChecks:0,
        introducedConflicts:0
      };

      const conflicts=(record,points,others)=>{

        const result=new Set();

        for(const other of others){

          if(!ppiActiveSharedCards(
            record.link,other.link
          ).length)continue;

          if(ppiActivePathsConflict(
            points,other.points
          ))result.add(other);
        }

        return result;
      };

      const pointKey=p=>
        p.x.toFixed(3)+':'+p.y.toFixed(3);

      const unique=points=>
        [...new Map(
          points.map(p=>[pointKey(p),p])
        ).values()];

      function* candidates(record,partner){

        // Always consider the existing path first.
        yield {
          start:record.start,
          end:record.end,
          path:record.curve.getAttribute('d')
        };

        const arrangements=[];

        const seen=new Set();

        const add=(start,end)=>{

          const key=pointKey(start)+'>'+pointKey(end);

          if(seen.has(key))return;

          seen.add(key);

          arrangements.push({start,end});
        };

        // Existing and swapped attachment positions.
        for(const start of [
          record.start,partner.end
        ]){

          for(const end of [
            record.end,partner.start
          ])add(start,end);
        }

        const slotsStart=ppiFreePortAlternatives(
          record,'start'
        );

        const slotsEnd=ppiFreePortAlternatives(
          record,'end'
        );

        // Give every available attachment side
        // a chance before expanding combinations.
        for(const slot of slotsStart){

          add(slot,record.end);
          add(slot,partner.start);
        }

        for(const slot of slotsEnd){

          add(record.start,slot);
          add(partner.end,slot);
        }

        const combinations=[];

        for(const start of unique([
          record.start,partner.end,...slotsStart
        ])){

          for(const end of unique([
            record.end,partner.start,...slotsEnd
          ])){

            combinations.push({
              start,
              end,
              length:ppiReciprocalPortDistance(
                start,end
              )
            });
          }
        }

        combinations.sort(
          (a,b)=>a.length-b.length
        );

        for(const item of combinations){

          if(arrangements.length>=36)break;

          add(item.start,item.end);
        }

        // First pass:
        // Explore each attachment combination.
        for(const {start,end} of arrangements){

          yield {
            start,end,
            path:ppiReciprocalSmoothPath(
              start,end,0
            )
          };
        }

        // Second pass:
        // Explore obstacle-avoiding corridors.
        for(const {start,end} of arrangements){

          for(const path of ppiOuterCorridorPaths(
            start,end
          )){

            yield {start,end,path};
          }
        }

        // Third pass:
        // Explore smooth curve variants.
        for(const bend of [12,-12,28,-28]){

          for(const {start,end} of arrangements){

            yield {
              start,end,
              path:ppiReciprocalSmoothPath(
                start,end,bend
              )
            };
          }
        }
      }

      try{

        for(let i=0;i<records.length;i++){

          const a=records[i];

          for(let j=i+1;j<records.length;j++){

            const b=records[j];

            if(!ppiReciprocalPair(
              a.link,b.link
            ))continue;

            if(
              reason==='incremental-add' &&
              a!==records[records.length-1] &&
              b!==records[records.length-1]
            )continue;

            // Already repaired reciprocal pairs
            // are not changed by this refinement.
            if(!ppiActivePathsConflict(
              a.points,b.points
            ))continue;

            const others=records.filter(
              item=>item!==a && item!==b
            );

            const beforeA=conflicts(
              a,a.points,others
            );

            const beforeB=conflicts(
              b,b.points,others
            );

            const protectedPairs=[];

            for(const record of [a,b]){

              for(const other of others){

                if(
                  ppiReciprocalPair(
                    record.link,other.link
                  ) &&
                  !ppiActivePathsConflict(
                    record.points,other.points
                  )
                ){

                  protectedPairs.push({
                    record,other
                  });
                }
              }
            }

            ppiGlobalRebuildIndex(a,b);

            const evaluate=(item,side)=>{

              evaluated++;

              const record=side===0?a:b;

              const {start,end,path}=item;

              const result=ppiGraphEvaluatePath(
                path,rectangles
              );

              if(!result){

                stats.invalidGeometry++;
                return null;
              }

              if(
                result.length>
                  record.initialLength*1.65+60
              ){

                stats.excessiveLength++;
                return null;
              }

              const geometry=ppiGeometryCache.get(
                path
              );

              if(!geometry ||
                 geometry.points.length<2){

                stats.invalidGeometry++;
                return null;
              }

              const points=geometry.points;

              const newConflicts=conflicts(
                record,points,others
              );

              const before=side===0
                ? beforeA
                : beforeB;

              const introduced=
                ppiReciprocalNewConflicts(
                  before,newConflicts
                );

              // Never damage an already uncrossed
              // reciprocal connection.
              for(const other of introduced){

                if(ppiReciprocalPair(
                  record.link,other.link
                )){

                  stats.protectedPairRejected++;
                  return null;
                }
              }

              // Other active conflicts are ranked,
              // rather than rejected unconditionally.

              if(introduced.length){

                stats.newActiveConflicts++;
              }

              return {
                start,end,result,points,
                conflicts:newConflicts,
                newConflicts:introduced.length
              };
            };

            const compare=(ca,cb,best)=>{

              const newConflicts=
                ca.newConflicts+cb.newConflicts;

              // Strict preference for fewer new
              // conflicts among active connections.

              if(
                best &&
                newConflicts>best.newConflicts
              ){

                stats.inferiorCombinations++;
                return null;
              }

              if(!ppiReciprocalPortsCompatible(
                ca,cb
              )){

                stats.occupiedPorts++;
                return null;
              }

              // Clearance penalties are non-negative.
              // This is a lower bound for final score.

              const baseScore=
                ca.result.score+
                cb.result.score+
                (
                  ca.conflicts.size+
                  cb.conflicts.size
                )*350;

              if(!ppiReciprocalCanImprove(
                {
                  newConflicts,
                  score:baseScore
                },
                best
              )){

                stats.inferiorCombinations++;
                return null;
              }

              // Reciprocal routes may never
              // cross one another.

              if(ppiActivePathsConflict(
                ca.points,cb.points
              )){

                stats.mutualCrossing++;
                return null;
              }

              stats.clearanceChecks++;

              const clearance=ppiReciprocalClearance(
                ca.points,cb.points
              );

              if(clearance.minimum<6){

                stats.insufficientClearance++;
                return null;
              }

              const score=
                baseScore+
                clearance.penalty*15;

              return {
                ca,cb,score,newConflicts
              };
            };

            const search=ppiBalancedPairSearch(
              candidates(a,b),
              candidates(b,a),
              evaluate,
              compare,
              96
            );

            compared+=search.compared;

            const best=search.best;

            console.info(
              '[Photo Sphere] Reciprocal search V4.18.6',
              {
                from:String(a.link.from),
                to:String(a.link.to),
                attemptedA:search.attempted[0],
                attemptedB:search.attempted[1],
                validA:search.valid[0],
                validB:search.valid[1],
                compared:search.compared,
                solutionFound:!!best,
                selectedNewConflicts:
                  best?best.newConflicts:null
              }
            );

            if(!best){

              remaining++;
              continue;
            }

            const oldA={
              path:a.curve.getAttribute('d'),
              start:{...a.start},
              end:{...a.end}
            };

            const oldB={
              path:b.curve.getAttribute('d'),
              start:{...b.start},
              end:{...b.end}
            };

            try{

              ppiPortApply(
                a,best.ca.result.pathData,
                best.ca.start,best.ca.end
              );

              ppiPortApply(
                b,best.cb.result.pathData,
                best.cb.start,best.cb.end
              );

              if(ppiActivePathsConflict(
                a.points,b.points
              ))throw Error('Mutual crossing');

              const actualA=conflicts(
                a,a.points,others
              );

              const actualB=conflicts(
                b,b.points,others
              );

              if(
                !ppiReciprocalNoNewConflicts(
                  best.ca.conflicts,
                  actualA
                ) ||
                !ppiReciprocalNoNewConflicts(
                  best.cb.conflicts,
                  actualB
                )
              )throw Error('Unexpected active conflict');

              if(!ppiReciprocalPortsCompatible(
                a,b
              ))throw Error('Port clearance changed');

              for(const pair of protectedPairs){

                if(ppiActivePathsConflict(
                  pair.record.points,
                  pair.other.points
                ))throw Error('Protected pair changed');
              }

              stats.introducedConflicts+=
                ppiReciprocalNewConflicts(
                  beforeA,actualA
                ).length+
                ppiReciprocalNewConflicts(
                  beforeB,actualB
                ).length;

              repaired++;

            }catch(error){

              ppiPortApply(
                a,oldA.path,
                oldA.start,oldA.end
              );

              ppiPortApply(
                b,oldB.path,
                oldB.start,oldB.end
              );

              remaining++;

              console.warn(
                '[Photo Sphere] Corridor rollback',
                error.message
              );
            }
          }
        }

      }finally{

        ppiGlobalRebuildIndex(null);
      }

      console.info(
        '[Photo Sphere] Reciprocal corridors V4.18.6',
        {
          reason,
          repaired,
          remaining,
          evaluated,
          compared,
          durationMs:Math.round(
            (performance.now()-started)*100
          )/100,
          quotaPerDirection:96,
          ...stats
        }
      );
    };

    /* END PPI RECIPROCAL CORRIDORS V4.18.4 */

    /* PPI ACTIVE LANE REFINEMENT V4.18.7 */

    // Estimate crowding between paths sharing
    // an active panorama. Crossing segments are
    // considered separately by the conflict test.

    const ppiLaneCrowding=(points,neighbours)=>{

      let penalty=0;

      for(const other of neighbours){

        const clearance=ppiReciprocalClearance(
          points,other.points
        );

        penalty+=clearance.penalty;
      }

      return penalty;
    };

    const ppiLaneNewCrossings=(
      before,after
    )=>after.some(item=>!before.includes(item));

    const ppiLaneAccept=(current,candidate)=>{

      if(!current || !candidate)return false;

      if(![
        current.length,
        candidate.length,
        current.crowding,
        candidate.crowding,
        current.shape,
        candidate.shape,
        current.score,
        candidate.score
      ].every(Number.isFinite))return false;

      if(ppiLaneNewCrossings(
        current.conflicts,
        candidate.conflicts
      ))return false;

      if(candidate.length>
        current.length*1.12+12)return false;

      // Prefer less crowding without replacing
      // a short route with a long outer detour.

      const before=
        current.length+
        current.crowding*4+
        current.shape*.5;

      const after=
        candidate.length+
        candidate.crowding*4+
        candidate.shape*.5;

      if(
        candidate.conflicts.length<
        current.conflicts.length
      ){

        return after<=before*1.10+15;
      }

      if(candidate.crowding>
        current.crowding+1)return false;

      return after<before-8;
    };

    const ppiActiveLaneRefine=reason=>{

      // Preserve incremental add/delete behaviour.
      // This refinement runs only on complete layouts.

      if(
        reason==='incremental-add' ||
        reason==='incremental-delete' ||
        ppiFinalGraphCached ||
        !ppiGraphWorkCurrent() ||
        count>24 ||
        ppiGraphRouteRecords.length>60 ||
        ppiGraphRouteRecords.length!==links.length
      )return;

      const records=ppiGraphRouteRecords;

      const started=performance.now();

      let evaluated=0;
      let accepted=0;

      const maxRoutes=6;
      const maxCandidates=16;

      const neighboursFor=record=>
        records.filter(other=>
          other!==record &&
          ppiActiveSharedCards(
            record.link,other.link
          ).length>0
        );

      const conflictList=(points,neighbours)=>
        neighbours.filter(other=>
          ppiActivePathsConflict(
            points,other.points
          )
        );

      const measure=(
        points,result,neighbours
      )=>({

        length:result.length,

        shape:Number(
          result.shapePenalty||0
        ),

        score:result.score,

        crowding:ppiLaneCrowding(
          points,neighbours
        ),

        conflicts:conflictList(
          points,neighbours
        )
      });

      const rank=records.map(record=>{

        const neighbours=neighboursFor(record);

        const direct=Math.max(
          1,
          Math.hypot(
            record.end.x-record.start.x,
            record.end.y-record.start.y
          )
        );

        const length=
          record.curve.getTotalLength();

        const crowding=ppiLaneCrowding(
          record.points,neighbours
        );

        const conflicts=conflictList(
          record.points,neighbours
        ).length;

        return {
          record,
          priority:
            conflicts*250+
            crowding*4+
            Math.max(0,length-direct)*.5
        };

      }).filter(
        item=>item.priority>10
      ).sort(
        (a,b)=>
          b.priority-a.priority ||
          a.record.index-b.record.index
      ).slice(0,maxRoutes);

      try{

        for(const item of rank){

          if(!ppiGraphWorkCurrent())break;

          const record=item.record;

          const neighbours=
            neighboursFor(record);

          const protectedPartners=
            neighbours.filter(other=>
              ppiReciprocalPair(
                record.link,other.link
              ) &&
              !ppiActivePathsConflict(
                record.points,other.points
              )
            );

          ppiGlobalRebuildIndex(record);

          const originalPath=
            record.curve.getAttribute('d');

          const currentResult=
            ppiGraphEvaluatePath(
              originalPath,rectangles
            );

          if(!currentResult)continue;

          const current=measure(
            record.points,
            currentResult,
            neighbours
          );

          const seen=new Set([originalPath]);

          let best=null;
          let attempts=0;

          const consider=(path,start,end)=>{

            if(attempts>=maxCandidates)return;

            if(!path || seen.has(path))return;

            seen.add(path);

            attempts++;
            evaluated++;

            const result=
              ppiGraphEvaluatePath(
                path,rectangles
              );

            if(!result)return;

            if(result.length>
                current.length*1.12+12)return;

            const geometry=
              ppiGeometryCache.get(path);

            if(!geometry ||
                geometry.points.length<2)return;

            const points=geometry.points;

            // No repaired reciprocal route
            // may become crossed again.

            if(protectedPartners.some(
              partner=>ppiActivePathsConflict(
                points,partner.points
              )
            ))return;

            const quality=measure(
              points,result,neighbours
            );

            if(!ppiLaneAccept(
              current,quality
            ))return;

            const score=
              quality.length+
              quality.crowding*4+
              quality.shape*.5;

            const conflicts=
              quality.conflicts.length;

            if(
              !best ||
              conflicts<best.conflicts ||
              (
                conflicts===best.conflicts &&
                score<best.score
              )
            ){

              best={
                result,
                start,
                end,
                quality,
                score,
                conflicts
              };
            }
          };

          // First try short, smooth curves with
          // the existing endpoints.

          for(const bend of [
            0,12,-12,24,-24
          ]){

            consider(
              ppiReciprocalSmoothPath(
                record.start,
                record.end,
                bend
              ),
              record.start,
              record.end
            );
          }

          // Try alternative free corridors.

          for(const path of ppiOuterCorridorPaths(
            record.start,record.end
          )){

            consider(
              path,record.start,record.end
            );
          }

          // Use available free attachment slots.
          // Alternate start and end candidates.

          const starts=ppiFreePortAlternatives(
            record,'start'
          );

          const ends=ppiFreePortAlternatives(
            record,'end'
          );

          for(let index=0;
              index<Math.max(
                starts.length,ends.length
              );
              index++){

            if(attempts>=maxCandidates)break;

            for(const role of ['start','end']){

              const slot=role==='start'
                ? starts[index]
                : ends[index];

              if(!slot)continue;

              const start=role==='start'
                ? {x:slot.x,y:slot.y}
                : record.start;

              const end=role==='end'
                ? {x:slot.x,y:slot.y}
                : record.end;

              consider(
                ppiReciprocalSmoothPath(
                  start,end,0
                ),
                start,end
              );

              for(const path of
                ppiOuterCorridorPaths(
                  start,end
                )){

                if(attempts>=maxCandidates)break;

                consider(path,start,end);
              }
            }
          }

          if(!best)continue;

          const old={
            path:originalPath,
            start:{...record.start},
            end:{...record.end}
          };

          try{

            ppiPortApply(
              record,
              best.result.pathData,
              best.start,
              best.end
            );

            // Verify actual rendered geometry.

            const actualResult=
              ppiGraphEvaluatePath(
                record.curve.getAttribute('d'),
                rectangles
              );

            if(!actualResult){

              throw Error('Invalid rendered path');
            }

            const actual=measure(
              record.points,
              actualResult,
              neighbours
            );

            if(!ppiLaneAccept(
              current,actual
            )){

              throw Error('Lane quality rejected');
            }

            if(protectedPartners.some(
              partner=>ppiActivePathsConflict(
                record.points,partner.points
              )
            )){

              throw Error(
                'Protected reciprocal pair crossed'
              );
            }

            accepted++;

          }catch(error){

            ppiPortApply(
              record,
              old.path,
              old.start,
              old.end
            );

            console.warn(
              '[Photo Sphere] Active lane rollback',
              error.message
            );
          }
        }

      }finally{

        ppiGlobalRebuildIndex(null);
      }

      console.info(
        '[Photo Sphere] Active lanes V4.18.7',
        {
          reason,
          consideredRoutes:rank.length,
          evaluated,
          accepted,
          durationMs:Math.round(
            (performance.now()-started)*100
          )/100,
          maxRoutes,
          maxCandidates
        }
      );
    };

    /* END PPI ACTIVE LANE REFINEMENT V4.18.7 */

    const ppiFreePortOptimizeOne=record=>{

      ppiGlobalRebuildIndex(record);

      const current=ppiGraphEvaluatePath(
        record.curve.getAttribute('d'),
        rectangles
      );

      if(!current)return false;

      if(current.crossings===0 &&
         current.shapePenalty<65)return false;

      let best=null;

      // Cheap geometric alternatives first.

      for(const data of ppiHarmonicSimplePaths(
        record.start,record.end
      )){

        const result=ppiGraphEvaluatePath(
          data,rectangles
        );

        if(!ppiFreePortAccept(
          current,result,record.initialLength
        ))continue;

        if(!best ||
           result.crossings<best.result.crossings ||
           (
             result.crossings===best.result.crossings &&
             result.score<best.result.score
           )){

          best={
            result,
            start:record.start,
            end:record.end
          };
        }
      }

      // No expensive attachment search for
      // an already crossing-free connection.

      if(current.crossings===0){

        if(!best)return false;

        ppiPortApply(
          record,
          best.result.pathData,
          best.start,
          best.end
        );

        return true;
      }

      // Try alternative corridors with the
      // existing attachment points first.

      for(const data of ppiOuterCorridorPaths(
        record.start,record.end
      )){

        const result=ppiGraphEvaluatePath(
          data,rectangles
        );

        if(!ppiFreePortAccept(
          current,result,
          record.initialLength
        )){
          continue;
        }

        if(!best ||
           result.crossings<
             best.result.crossings ||
           (
             result.crossings===
               best.result.crossings &&
             result.score<
               best.result.score
           )){

          best={
            result,
            start:record.start,
            end:record.end
          };
        }
      }

      for(const role of ['start','end']){

        const candidates=
          ppiFreePortAlternatives(
            record,role
          );

        for(const slot of candidates){

          const start=
            role==='start'
              ? {x:slot.x,y:slot.y}
              : record.start;

          const end=
            role==='end'
              ? {x:slot.x,y:slot.y}
              : record.end;

          for(const data of ppiFreePortPaths(
            start,end,slot,role
          )){

            const result=ppiGraphEvaluatePath(
              data,rectangles
            );

            if(!ppiFreePortAccept(
              current,result,
              record.initialLength
            )){
              continue;
            }

            if(!best ||
               result.crossings<
                 best.result.crossings ||
               (
                 result.crossings===
                   best.result.crossings &&
                 result.score<
                   best.result.score
               )){

              best={
                result,
                start,
                end
              };
            }
          }
        }
      }

      if(!best)return false;

      // Preserve connection identity and keep
      // visible and interactive paths synchronized.

      ppiPortApply(
        record,
        best.result.pathData,
        best.start,
        best.end
      );

      return true;
    };


    const ppiFreePortOptimize=()=>{

      const isCurrent=()=>
        board.parentNode===container &&
        active &&
        active.id===tourId &&
        !byId('ppi-step-edit').hidden;

      if(!isCurrent())return;

      // Additional optimization is deliberately
      // bounded for predictable editor performance.

      if(count>16 ||
         ppiGraphRouteRecords.length>40 ||
         ppiGraphRouteRecords.length<2){

        console.info(
          '[Photo Sphere] Graph V4.9.2 skipped',
          {
            panoramas:count,
            connections:
              ppiGraphRouteRecords.length
          }
        );
        ppiFinalGraphComplete('free-port-skipped');

        return;
      }

      const refinementStartedAt=performance.now();

      let activeSearchMs=0;
      let longestSearchMs=0;

      const before=ppiGlobalCrossingCount();

      let pass=0;
      let cursor=0;
      let changes=0;
      let totalChanges=0;
      let attempts=0;
      let queue=[];

      const maxAttempts=32;

      const preparePass=()=>{

        queue=ppiGraphRouteRecords.map(record=>{

          ppiGlobalRebuildIndex(record);

          return {
            record,
            crossings:crossingPenalty(
              record.points
            ),

            shapePenalty:
              ppiGraphShapePenalty(record.points)+
              ppiHarmonicShape(record.points).penalty
          };
        }).filter(
          item=>
            item.crossings>0 ||
            item.shapePenalty>=65
        ).sort(
          (a,b)=>
            b.crossings-a.crossings ||
            b.shapePenalty-a.shapePenalty ||
            a.record.index-b.record.index
        );

        cursor=0;
        changes=0;
      };

      const finish=()=>{

        const after=ppiGlobalCrossingCount();

        console.info(
          '[Photo Sphere] Graph V4.9.2',
          {
            geometryCache:ppiGeometryReport(),
            connections:
              ppiGraphRouteRecords.length,
            crossingsBefore:before,
            crossingsAfter:after,
            acceptedMoves:totalChanges,
            attemptedMoves:attempts,
            passes:pass,

            graphElapsedMs:Math.round(
              performance.now()-ppiGraphStartedAt
            ),

            refinementElapsedMs:Math.round(
              performance.now()-refinementStartedAt
            ),

            activeSearchMs:Math.round(
              activeSearchMs
            ),

            longestSearchMs:Math.round(
              longestSearchMs
            ),

            deferredFrames:
              ppiGraphHoverStats.deferredFrames,

            hoverCalls:
              ppiGraphHoverStats.calls,

            hoverChangedEdges:
              ppiGraphHoverStats.changedEdges,

            hoverMaxJsMs:Math.round(
              ppiGraphHoverStats.maxMs*100
            )/100
          }
        );
        ppiFinalGraphComplete('optimized');
      };

      const step=()=>{

        if(!isCurrent())return;

        if(cursor<queue.length &&
           attempts<maxAttempts){

          const record=
            queue[cursor++].record;

          attempts++;

          const startedAt=performance.now();

          const improved=ppiFreePortOptimizeOne(
            record
          );

          const duration=
            performance.now()-startedAt;

          activeSearchMs+=duration;

          longestSearchMs=Math.max(
            longestSearchMs,duration
          );

          if(improved){

            changes++;
            totalChanges++;
          }

          ppiGraphScheduleWork(step);
          return;
        }

        pass++;

        if(pass>=2 ||
           attempts>=maxAttempts ||
           changes===0){

          finish();
          return;
        }

        preparePass();

        if(!queue.length){

          finish();
          return;
        }

        ppiGraphScheduleWork(step);
      };



      preparePass();

      if(queue.length){
        ppiGraphScheduleWork(step);
      }else{
        finish();
      }
    };

    /* END PPI FREE GRAPH PORTS V4.6 */

    const ppiPortOptimize=()=>{

      if(count>16 ||
         ppiGraphRouteRecords.length>40 ||
         ppiGraphRouteRecords.length<2){
        ppiFinalGraphComplete('port-skipped');
        return;
      }

      const isCurrent=()=>
        board.parentNode===container &&
        active &&
        active.id===tourId &&
        !byId('ppi-step-edit').hidden;

      if(!isCurrent())return;

      const before=ppiGlobalCrossingCount();

      const groups=new Map();

      for(const record of ppiGraphRouteRecords){

        for(const [role,id] of [
          ['start',String(record.link.from)],
          ['end',String(record.link.to)]
        ]){

          if(!groups.has(id)){
            groups.set(id,[]);
          }

          groups.get(id).push({
            record,role
          });
        }
      }

      const pairs=[];

      for(const group of groups.values()){

        for(let i=0;i<group.length;i++){

          for(let j=i+1;j<group.length;j++){

            if(group[i].record===
               group[j].record){
              continue;
            }

            pairs.push([
              group[i],
              group[j]
            ]);
          }
        }
      }

      let pass=0;
      let cursor=0;
      let changes=0;
      let totalChanges=0;
      let attempts=0;

      const maxAttempts=240;

      const finish=()=>{

        ppiGlobalRebuildIndex(null);

        console.info(
          '[Photo Sphere] Graph V4.5',
          {
            connections:
              ppiGraphRouteRecords.length,

            crossingsBefore:before,

            crossingsAfter:
              ppiGlobalCrossingCount(),

            acceptedSwaps:totalChanges,

            attemptedSwaps:attempts,

            passes:pass
          }
        );
        ppiGraphScheduleWork(ppiFreePortOptimize);
      };

      const step=()=>{

        if(!isCurrent())return;

        const deadline=performance.now()+8;

        while(cursor<pairs.length &&
              attempts<maxAttempts){

          const [a,b]=pairs[cursor++];

          attempts++;

          if(ppiPortSwap(
            a.record,a.role,
            b.record,b.role
          )){

            changes++;
            totalChanges++;
          }

          if(performance.now()>=deadline){
            break;
          }
        }

        if(attempts>=maxAttempts){

          finish();
          return;
        }

        /* PPI GRAPH ATTEMPT LIMIT FIX V4.14.1 */

        if(attempts>=maxAttempts){
          finish();
          return;
        }

        if(cursor<pairs.length){

          ppiGraphScheduleWork(step);
          return;
        }

        /* END PPI GRAPH ATTEMPT LIMIT FIX V4.14.1 */

        pass++;

        if(pass>=2 || changes===0){

          finish();
          return;
        }

        changes=0;
        cursor=0;

        ppiGraphScheduleWork(step);
      };

      if(before===0 || !pairs.length){

        finish();
        return;
      }

      ppiGraphScheduleWork(step);
    };

    /* END PPI GRAPH PORT SWAP V4.5 */

    const ppiGlobalOptimize=()=>{

      if(ppiGraphRouteRecords.length<2 ||
         ppiGraphRouteRecords.length>60 ||
         count>24){
        ppiFinalGraphComplete('global-skipped');
        return;
      }

      for(const record of ppiGraphRouteRecords){

        record.points=ppiGlobalRouteSample(
          record.curve
        );
      }

      const before=ppiGlobalCrossingCount();

      if(before===0){
        ppiGraphScheduleWork(ppiPortOptimize);
        return;
      }

      let pass=0;
      let cursor=0;
      let changes=0;
      let totalChanges=0;
      let queue=[];

      const isCurrent=()=>
        board.parentNode===container &&
        active &&
        active.id===tourId &&
        !byId('ppi-step-edit').hidden;

      const preparePass=()=>{

        queue=ppiGraphRouteRecords.map(record=>{

          ppiGlobalRebuildIndex(record);

          return {
            record,
            crossings:crossingPenalty(
              record.points
            )
          };
        }).filter(
          item=>item.crossings>0
        ).sort(
          (a,b)=>
            b.crossings-a.crossings ||
            a.record.index-b.record.index
        );

        cursor=0;
        changes=0;
      };

      const finish=()=>{

        ppiGlobalRebuildIndex(null);

        const after=ppiGlobalCrossingCount();

        console.info(
          '[Photo Sphere] Graph V4.4',
          {
            connections:
              ppiGraphRouteRecords.length,
            crossingsBefore:before,
            crossingsAfter:after,
            improvedRoutes:totalChanges,
            passes:pass
          }
        );
        ppiGraphScheduleWork(ppiPortOptimize);
      };

      const step=()=>{

        if(!isCurrent())return;

        const deadline=performance.now()+8;

        while(cursor<queue.length){

          const record=queue[cursor++].record;

          if(ppiGlobalOptimizeOne(record)){

            changes++;
            totalChanges++;
          }

          if(performance.now()>=deadline){
            break;
          }
        }

        if(cursor<queue.length){

          ppiGraphScheduleWork(step);
          return;
        }

        pass++;

        if(pass>=3 || changes===0){

          finish();
          return;
        }

        preparePass();

        if(!queue.length){

          finish();
          return;
        }

        ppiGraphScheduleWork(step);
      };

      preparePass();

      if(queue.length){
        ppiGraphScheduleWork(step);
      }else{
        finish();
      }
    };

    /* END PPI GLOBAL GRAPH OPTIMIZATION V4.4 */

    board.prepend(svg);
    const focusConnections=id=>{

      if(id===focusedCard)return;

      ppiGraphMarkInteraction();

      const started=performance.now();

      const previous=focusedCard;

      const changes=ppiGraphFocusChanges(
        ppiGraphEdgesByCard,
        previous,id
      );

      focusedCard=id;

      for(const path of changes.remove){

        path.classList.remove(
          'ppi-edge-related'
        );
      }

      for(const path of changes.add){

        path.classList.add(
          'ppi-edge-related'
        );
      }

      if((previous===null)!==(id===null)){

        svg.classList.toggle(
          'ppi-arrows-card-focused',
          id!==null
        );
      }

      ppiGraphHoverStats.calls++;

      ppiGraphHoverStats.changedEdges+=
        changes.remove.length+
        changes.add.length;

      ppiGraphHoverStats.maxMs=Math.max(
        ppiGraphHoverStats.maxMs,
        performance.now()-started
      );
    };
    let ppiGraphHoverReportTimer=null;

    board.addEventListener(
      'pointerleave',
      ()=>{

        clearTimeout(
          ppiGraphHoverReportTimer
        );

        ppiGraphHoverReportTimer=setTimeout(
          ()=>{

            if(board.parentNode!==container){
              return;
            }

            console.info(
              '[Photo Sphere] Graph V4.8 Hover',
              {
                calls:
                  ppiGraphHoverStats.calls,

                changedEdges:
                  ppiGraphHoverStats.changedEdges,

                deferredFrames:
                  ppiGraphHoverStats.deferredFrames,

                maxJsMs:Math.round(
                  ppiGraphHoverStats.maxMs*100
                )/100
              }
            );
          },
          200
        );
      },
      {passive:true}
    );

    const startId=ppiStartSelectedId();
    active.images.forEach(img=>{
      const p=positions.get(String(img.id));
      const card=node('div',undefined,'ppi-tour-graph-card');
      card.classList.toggle('ppi-tour-start-selected', Number(img.id) === startId);
      const imageId=String(img.id);
      card.dataset.ppiGraphImageId=imageId;
      card.addEventListener('mouseenter',()=>focusConnections(imageId));
      card.addEventListener('mouseleave',event=>{

        const next=event.relatedTarget;

        const nextCard=
          next instanceof Element
            ? next.closest(
                '.ppi-tour-graph-card'
              )
            : null;

        if(nextCard &&
           board.contains(nextCard)){

          const nextId=
            nextCard.dataset.ppiGraphImageId;

          if(nextId!==undefined){

            focusConnections(nextId);
            return;
          }
        }

        focusConnections(null);
      });
      card.addEventListener('focusin',()=>focusConnections(imageId));
      card.addEventListener('focusout',()=>{
        requestAnimationFrame(()=>{if(!card.contains(document.activeElement))focusConnections(null);});
      });
      card.style.left=p.x+'px';card.style.top=p.y+'px';
      const picture=node('button',undefined,'ppi-tour-graph-thumb');
      picture.type='button';
      picture.title=ppiStartPickMode
        ? `Als Startpanorama festlegen: ${img.name}`
        : `Panorama öffnen: ${img.name}`;
      picture.setAttribute('aria-label',picture.title);
      picture.append(imageThumb(img.id,420,240,'lazy'),node('span','🌐','ppi-thumb-fallback'));
      picture.append(ppiGraphPanoramaInformation(img));
      picture.addEventListener(
        'pointerdown',
        ()=>{

          if(!ppiStartPickMode){
            ppiGraphPrepareViewerOpening();
          }
        },
        {passive:true}
      );

      picture.addEventListener('click',()=>{

        if(!ppiStartPickMode){

          ppiGraphPrepareViewerOpening();
        }

        ppiHandleStartPanoramaClick(img);
      });
      const name=node('div',img.name,'ppi-tour-graph-name');name.title=img.path||img.name;
      const remove=node('button',undefined,'ppi-tour-card-delete');remove.type='button';remove.append(node('span','×','ppi-delete-glyph'));remove.title=`Panorama aus Tour entfernen: ${img.name}`;
      remove.setAttribute('aria-label',remove.title);
      remove.addEventListener('click',event=>{
        event.stopPropagation();
        if(!confirm(`„${img.name}“ aus dieser Tour entfernen? Zugehörige Verbindungen werden ebenfalls gelöscht. Die Originaldatei bleibt erhalten.`))return;
        active.images=active.images.filter(x=>Number(x.id)!==Number(img.id));
        active.links=active.links.filter(x=>Number(x.from)!==Number(img.id)&&Number(x.to)!==Number(img.id));
        render();notify('Panorama aus Tour entfernt (Entwurf). Bitte Änderungen speichern.');
      });
      card.append(picture,name,remove);
      if (ppiStartPickMode) card.append(ppiStartChoiceButton(img));
      board.append(card);
    });
    container.append(board);
    const firstCard=svg.nextSibling;
    const tourId=active.id;
    let nextLink=0;
    const drawConnectionBatch=()=>{

      if(!ppiGraphWorkCurrent())return;

      if(nextLink>=links.length)return;

      drawConnection(
        links[nextLink],
        nextLink
      );

      nextLink++;

      if(nextLink<links.length){

        ppiGraphScheduleWork(
          drawConnectionBatch
        );

        return;
      }

      ppiGraphReportWork(
        'initial-connections-ready'
      );

      ppiGraphScheduleWork(
        ppiGlobalOptimize
      );
    };
    /* PPI GRAPH INDEX SYNCHRONIZATION V4.15A1 */

    const ppiGraphSynchronizeIndexes=()=>{

      if(ppiGraphRouteRecords.length!==links.length){
        return false;
      }

      const nextPairs=new Map();
      const nextSlots=new Map();
      const nextGroups=new Map();
      const nextLoad=new Map();

      const finitePoint=point=>
        point &&
        Number.isFinite(point.x) &&
        Number.isFinite(point.y);

      for(let index=0;index<links.length;index++){

        const link=links[index];
        const record=ppiGraphRouteRecords[index];

        if(
          !record ||
          record.index!==index ||
          record.link!==link ||
          record.curve.parentNode!==svg ||
          record.hit.parentNode!==svg ||
          record.button.parentNode!==board
        ){
          return false;
        }

        const from=String(link.from);
        const to=String(link.to);

        const a=positions.get(from);
        const b=positions.get(to);

        if(
          from===to ||
          !finitePoint(a) ||
          !finitePoint(b) ||
          !finitePoint(record.start) ||
          !finitePoint(record.end)
        ){
          return false;
        }

        const pairKey=from+'>'+to;

        if(!nextPairs.has(pairKey)){
          nextPairs.set(pairKey,[]);
        }

        nextPairs.get(pairKey).push(index);

        const unorderedPair=[from,to]
          .sort()
          .join('~');

        const forward=from<to?0:1;

        for(const endpoint of [
          {
            id:from,
            role:'from',
            p:a,
            other:b,
            point:record.start
          },
          {
            id:to,
            role:'to',
            p:b,
            other:a,
            point:record.end
          }
        ]){

          const {id,role,p,other,point}=endpoint;

          // Determine the actual occupied side.
          // Compare against the same card geometry
          // used by the existing attachment logic.

          const dx=point.x-p.x;
          const dy=point.y-p.y;

          const sides=[
            {
              side:'left',
              distance:Math.abs(dx+115)
            },
            {
              side:'right',
              distance:Math.abs(dx-115)
            },
            {
              side:'top',
              distance:Math.abs(dy+88)
            },
            {
              side:'bottom',
              distance:Math.abs(dy-88)
            }
          ];

          sides.sort(
            (left,right)=>
              left.distance-right.distance
          );

          const side=sides[0].side;

          const key=id+':'+side;

          nextSlots.set(
            index+':'+role,
            {x:point.x,y:point.y}
          );

          if(!nextGroups.has(key)){
            nextGroups.set(key,[]);
          }

          nextGroups.get(key).push({
            index,
            role,
            p,
            other,
            side,
            unorderedPair,
            forward
          });

          nextLoad.set(
            key,
            (nextLoad.get(key)||0)+1
          );
        }
      }

      // Every connection must own exactly two
      // endpoint slots and two group memberships.

      if(nextSlots.size!==links.length*2){
        return false;
      }

      let memberships=0;

      for(const group of nextGroups.values()){
        memberships+=group.length;
      }

      if(memberships!==links.length*2){
        return false;
      }

      // Commit only fully validated registers.

      for(const [target,replacement] of [
        [pairKeys,nextPairs],
        [attachmentSlots,nextSlots],
        [attachmentGroups,nextGroups],
        [ppiGraphPortLoad,nextLoad]
      ]){

        target.clear();

        for(const [key,value] of replacement){
          target.set(key,value);
        }
      }

      return true;
    };

    /* END PPI GRAPH INDEX SYNCHRONIZATION V4.15A1 */

    /* PPI INCREMENTAL GRAPH PORTS V4.14.4D2 */

    const ppiIncrementalPortCandidates=(id,otherId)=>{

      const p=positions.get(String(id));
      const other=positions.get(String(otherId));

      if(!p || !other)return [];

      const occupied=[];

      for(const record of ppiGraphRouteRecords){

        if(String(record.link.from)===String(id)){
          occupied.push(record.start);
        }

        if(String(record.link.to)===String(id)){
          occupied.push(record.end);
        }
      }

      const length=Math.hypot(
        other.x-p.x,
        other.y-p.y
      )||1;

      const ux=(other.x-p.x)/length;
      const uy=(other.y-p.y)/length;

      const candidates=[];

      for(const direction of ppiGraphPortDirections){

        const alignment=
          direction.x*ux+
          direction.y*uy;

        for(const offset of [
          0,-24,24,-48,48,-66,66
        ]){

          const point={

            x:p.x+direction.x*115+
              direction.y*offset,

            y:p.y+direction.y*88+
              direction.x*offset
          };

          const exit={

            x:point.x+direction.x*20,

            y:point.y+direction.y*20
          };

          if(
            point.x<0 || point.x>w ||
            point.y<0 || point.y>h ||
            exit.x<4 || exit.x>w-4 ||
            exit.y<4 || exit.y>h-4
          ){
            continue;
          }

          if(
            rectangles.some(rect=>
              rect.id!==String(id) &&
              inside(exit,rect)
            )
          ){
            continue;
          }

          const nearest=occupied.length

            ? Math.min(
                ...occupied.map(port=>
                  Math.hypot(
                    point.x-port.x,
                    point.y-port.y
                  )
                )
              )

            : Infinity;

          // Never use an existing occupied port.

          if(nearest<18)continue;

          const score=
            Math.hypot(
              exit.x-other.x,
              exit.y-other.y
            )+
            (1-alignment)*65+
            Math.abs(offset)*.16+
            Math.max(0,42-nearest)*2;

          candidates.push({
            point,exit,score
          });
        }
      }

      candidates.sort(
        (a,b)=>a.score-b.score
      );

      return candidates.slice(0,6);
    };

    const ppiIncrementalChooseRoute=link=>{

      const starts=ppiIncrementalPortCandidates(
        link.from,link.to
      );

      const ends=ppiIncrementalPortCandidates(
        link.to,link.from
      );

      let best=null;

      const combinations=[];

      for(const start of starts){

        for(const end of ends){

          combinations.push({
            start,end,
            score:start.score+end.score
          });
        }
      }

      combinations.sort(
        (a,b)=>a.score-b.score
      );

      for(const candidate of combinations.slice(0,12)){

        const start=candidate.start.point;
        const end=candidate.end.point;

        const paths=ppiAdaptiveGraphCurves(
          start,end,7
        );

        for(const pathData of paths){

          const result=ppiGraphEvaluatePath(
            pathData,rectangles
          );

          if(!result)continue;

          const score=
            result.score+
            candidate.score*.08;

          if(!best || score<best.score){

            best={
              start,end,
              path:pathData,
              score,
              crossings:result.crossings
            };
          }
        }
      }

      if(!best || best.crossings>0){

        for(const candidate of combinations.slice(0,4)){

          const start=candidate.start.point;
          const end=candidate.end.point;

          const points=detour(
            candidate.start.exit,
            candidate.end.exit,
            rectangles,true
          );

          if(!points || !points.length)continue;

          const pathData=pathForPoints(
            [start,...points,end],
            rectangles
          );

          const result=ppiGraphEvaluatePath(
            pathData,rectangles
          );

          if(!result)continue;

          const score=
            result.score+
            candidate.score*.08;

          if(!best || score<best.score){

            best={
              start,end,
              path:pathData,
              score,
              crossings:result.crossings
            };
          }
        }
      }

      return best;
    };

    /* END PPI INCREMENTAL GRAPH PORTS V4.14.4D2 */

    /* PPI LIVE GRAPH DELETE V4.14.4D1 */

    ppiGraphDeleteHandlers.set(board,removedLink=>{

      if(!ppiGraphWorkCurrent())return false;

      if(!ppiFinalGraphCompleted)return false;

      if(ppiGraphRouteRecords.length!==links.length){
        return false;
      }

      if(String(active.id)!==String(tourId)){
        return false;
      }

      if(
        Math.max(
          540,
          Math.round(container.clientWidth-16)
        )!==w
      ){
        return false;
      }

      const imageIds=active.images.map(
        img=>String(img.id)
      );

      if(
        JSON.stringify(imageIds)!==
        JSON.stringify([...positions.keys()])
      ){
        return false;
      }

      const index=links.indexOf(removedLink);

      if(index<0)return false;

      const expected=links.filter(
        (_,i)=>i!==index
      );

      if(
        expected.length!==active.links.length ||
        !expected.every(
          (link,i)=>link===active.links[i]
        )
      ){
        return false;
      }

      const record=ppiGraphRouteRecords.find(
        item=>item.link===removedLink
      );

      if(!record)return false;

      if(
        !ppiGraphRouteRecords.every(
          (item,i)=>
            item.index===i &&
            item.link===links[i] &&
            item.curve.parentNode===svg &&
            item.hit.parentNode===svg &&
            item.button.parentNode===board
        )
      ){
        return false;
      }

      const edgeIndex=edgeButtons.findIndex(
        item=>item.button===record.button &&
              item.path===record.curve
      );

      if(edgeIndex<0)return false;

      if(
        ![...ppiGraphEdgesByCard.values()].every(
          edges=>edges instanceof Set
        )
      ){
        return false;
      }

      const oldSignature=ppiFinalGraphSignature;

      activateEdge(null);

      record.curve.remove();
      record.hit.remove();
      record.button.remove();

      edgeButtons.splice(edgeIndex,1);

      for(const [id,edges] of ppiGraphEdgesByCard){

        edges.delete(record.curve);

        if(!edges.size){
          ppiGraphEdgesByCard.delete(id);
        }
      }

      links.splice(index,1);

      ppiGraphRouteRecords.splice(
        ppiGraphRouteRecords.indexOf(record),
        1
      );

      ppiGraphRouteRecords.forEach(
        (item,i)=>{item.index=i;}
      );

      if(!ppiGraphSynchronizeIndexes()){
        return false;
      }

      ppiGlobalRebuildIndex(null);

      ppiPersistentGraphForget(oldSignature);

      ppiFinalGraphSignature=ppiFinalGraphKey(
        active.id,w,h,positions,links
      );

      ppiFinalGraphCached=null;
      ppiFinalGraphCompleted=false;

      nextLink=links.length;

      if(links.length){

        ppiFinalGraphComplete(
          'incremental-delete'
        );

      }else{

        ppiFinalGraphCompleted=true;
      }

      console.info(
        '[Photo Sphere] Incremental graph DELETE',
        {
          from:String(removedLink.from),
          to:String(removedLink.to),
          remainingConnections:links.length,
          retainedCards:count,
          remainingGeometryUnchanged:true
        }
      );

      // Keep all surviving routes unchanged.
      // No new optimization or drawing batch.

      return true;
    });

    /* END PPI LIVE GRAPH DELETE V4.14.4D1 */

    /* PPI LIVE GRAPH ADD V4.14.4D2 */

    ppiGraphAddHandlers.set(board,newLink=>{

      if(!ppiGraphWorkCurrent())return false;

      if(!ppiFinalGraphCompleted)return false;

      if(ppiGraphRouteRecords.length!==links.length){
        return false;
      }

      if(String(active.id)!==String(tourId)){
        return false;
      }

      if(
        Math.max(
          540,
          Math.round(container.clientWidth-16)
        )!==w
      ){
        return false;
      }

      if(
        JSON.stringify(
          active.images.map(img=>String(img.id))
        )!==JSON.stringify([...positions.keys()])
      ){
        return false;
      }

      if(
        active.links.length!==links.length+1 ||
        active.links[links.length]!==newLink ||
        !links.every(
          (link,i)=>link===active.links[i]
        )
      ){
        return false;
      }

      if(
        String(newLink.from)===String(newLink.to) ||
        !positions.has(String(newLink.from)) ||
        !positions.has(String(newLink.to))
      ){
        return false;
      }

      if(
        links.some(link=>
          String(link.from)===String(newLink.from) &&
          String(link.to)===String(newLink.to)
        )
      ){
        return false;
      }

      if(
        !ppiGraphRouteRecords.every(
          (record,i)=>
            record.index===i &&
            record.link===links[i] &&
            record.curve.parentNode===svg &&
            record.hit.parentNode===svg &&
            record.button.parentNode===board
        )
      ){
        return false;
      }

      const started=performance.now();

      // Rebuild the spatial index using the actual
      // optimized paths, not original candidate paths.

      ppiGlobalRebuildIndex(null);

      const preparedRoute=ppiIncrementalChooseRoute(
        newLink
      );

      if(!preparedRoute){

        console.warn(
          '[Photo Sphere] Incremental graph ADD fallback',
          {reason:'no-valid-route'}
        );

        return false;
      }

      const oldSignature=ppiFinalGraphSignature;

      const index=links.length;

      // Preserve current visible SVG paths.
      // Only the new connection will be drawn.

      ppiFinalGraphCached=null;
      ppiFinalGraphCompleted=false;

      links.push(newLink);

      pairKeys.clear();

      links.forEach((link,i)=>{

        const key=
          String(link.from)+'>'+
          String(link.to);

        if(!pairKeys.has(key)){
          pairKeys.set(key,[]);
        }

        pairKeys.get(key).push(i);
      });

      attachmentSlots.set(
        index+':from',
        preparedRoute.start
      );

      attachmentSlots.set(
        index+':to',
        preparedRoute.end
      );

      drawConnection(
        newLink,index,preparedRoute
      );

      if(
        ppiGraphRouteRecords.length!==links.length
      ){
        return false;
      }

      const record=ppiGraphRouteRecords[index];

      if(
        !record ||
        record.link!==newLink ||
        record.curve.getAttribute('d')!==
          preparedRoute.path
      ){
        return false;
      }

      if(!ppiGraphSynchronizeIndexes()){
        return false;
      }

      nextLink=links.length;

      ppiPersistentGraphForget(
        oldSignature
      );

      ppiFinalGraphSignature=ppiFinalGraphKey(
        active.id,w,h,positions,links
      );

      ppiGlobalRebuildIndex(null);

      // Store the complete visible layout immediately.
      // Existing paths have not been modified.

      ppiFinalGraphComplete(
        'incremental-add'
      );

      console.info(
        '[Photo Sphere] Incremental graph ADD',
        {
          from:String(newLink.from),
          to:String(newLink.to),
          retainedConnections:index,
          connections:links.length,
          retainedCards:count,
          crossings:preparedRoute.crossings,
          durationMs:Math.round(
            (performance.now()-started)*100
          )/100
        }
      );

      return true;
    });

    /* END PPI LIVE GRAPH ADD V4.14.4D2 */

    /* PPI FINAL GRAPH RESTORE V4.14.4 */

    if(ppiFinalGraphCached){

      const started=performance.now();

      for(let index=0;index<links.length;index++){
        drawConnection(links[index],index);
      }

      ppiFinalGraphCompleted=true;

      if(!ppiGraphSynchronizeIndexes()){

        ppiPersistentGraphForget(
          ppiFinalGraphSignature
        );

        ppiFinalGraphReject(
          'restored-graph-index-inconsistent'
        );
      }

      console.info(
        '[Photo Sphere] Final graph cache HIT',
        {
          tourId:active.id,
          connections:ppiGraphRouteRecords.length,
          width:w,
          height:h,
          signature:ppiFinalGraphSignature,
          restoreMs:Math.round(
            (performance.now()-started)*100
          )/100,
          ...ppiFinalGraphReport()
        }
      );

    }else if(links.length){

      console.info(
        '[Photo Sphere] Final graph cache MISS',
        {
          tourId:active.id,
          connections:links.length,
          ...ppiFinalGraphReport()
        }
      );

      // Keep the original scheduler for cold graphs.
      if(links.length){

        ppiGraphTaskFrame(
          ppiGraphTaskScope,
          ()=>ppiGraphScheduleWork(drawConnectionBatch)
        );
      }
    }

    if(!links.length){
      ppiFinalGraphCompleted=true;
    }

    /* END PPI FINAL GRAPH RESTORE V4.14.4 */

    ppiGraphTaskRemember();

    if(
      document.hidden ||
      !previewDialog.hidden
    ){

      ppiGraphTaskPauseActive();
    }
  }
  function render(drawGraph=true) {
    ppiRefreshGraphInformation();
    if(!active)return;
    ppiStartReconcileRemoved();
    // Keep the open panorama's available destinations synchronized after add/delete.
    if (!previewDialog.hidden && previewImageId && active.images.some(item => Number(item.id) === Number(previewImageId))) {
      updateAvailableTargets();
    }
    byId('ppi-tour-name').value=active.name;
    updateShareUi();
    selectOptions(byId('ppi-tour-from'),active.images);
    selectOptions(byId('ppi-tour-to'),active.images);
    // Saving display settings calls render() while this tab is hidden.
    // A hidden graph has clientWidth=0 and would overlap all panorama cards.
    if (drawGraph && !byId('ppi-step-edit').hidden){

      renderGraph();
    }
    if (!byId('ppi-step-highlights').hidden) {
      ppiRenderHighlightInformation();
    }
    ppiTourAutoSchedule();
  }

  let browseSerial = 0;
  let pickerFolderId = 0; // Target folder, including when its request is still loading.
  let pickerData = null;
  let pickerDebounce = null;
  let searchEditing = false;
  const pickerValue = id => byId(id).value;
  function renderPickerItems(updateFolders=true) {
    if (!pickerData) return;
    const folderBox=byId('ppi-picker-folders'), imageBox=byId('ppi-picker-images');
    const folders=pickerData.items.filter(item=>item.type==='folder');
    const tourIds=new Set((active?.images||[]).map(item=>Number(item.id)));
    const status=pickerValue('ppi-picker-status');
    const images=pickerData.items.filter(item=>item.type==='image' &&
      (status==='all'||(status==='used')===tourIds.has(Number(item.id))));
    // On live search, update only #ppi-picker-images. Never reconstruct folder navigation.
    if (updateFolders) {
      folderBox.replaceChildren();
      if(!folders.length)folderBox.append(node('p','Keine Unterordner.'));
      for(const item of folders){
        const button=node('button',undefined,'ppi-folder-tile');button.type='button';
        button.append(node('span','📁','ppi-folder-icon'),node('span',item.name));
        button.addEventListener('click',()=>browse(item.id));folderBox.append(button);
      }
    }
    imageBox.replaceChildren();
    if(!images.length)imageBox.append(node('p','Keine passenden JPEG-Bilder gefunden.'));
    for(const item of images){
      const card=node('label',undefined,'ppi-pano-card');
      const checkbox=node('input');checkbox.type='checkbox';checkbox.checked=selectedFiles.has(Number(item.id));
      checkbox.setAttribute('aria-label','Panorama '+item.name+' auswählen');
      checkbox.addEventListener('change',()=>{
        if(checkbox.checked)selectedFiles.set(Number(item.id),item);
        else selectedFiles.delete(Number(item.id));
        card.classList.toggle('ppi-selected',checkbox.checked);updateSelection();
      });
      card.classList.toggle('ppi-selected',checkbox.checked);
      const thumb=node('div',undefined,'ppi-picker-thumb');
      thumb.append(imageThumb(item.id,320,180),node('span','🌐','ppi-thumb-fallback'));
      const caption=node('span',item.name,'ppi-picker-filename');
      if(item.path && byId('ppi-picker-recursive').checked)caption.title=item.path;
      const quickView=node('button','Vorschau öffnen','ppi-picker-view');
      quickView.type='button';
      quickView.addEventListener('click',event=>{event.preventDefault();event.stopPropagation();previewImage(item);});
      card.append(checkbox,thumb,caption,quickView);imageBox.append(card);
    }
    // Count only recognized 360° panoramas, before and after the filters.
    const totalPanoramas=Number(pickerData.totalPanoramas);
    const filteredPanoramas=Number(pickerData.filteredPanoramas);
    const visiblePanoramas=images.filter(item=>item.isPanorama===true).length;
    const completeList=Number.isFinite(filteredPanoramas) &&
      pickerData.items.filter(item=>item.type==='image' && item.isPanorama===true).length===filteredPanoramas;
    const exactTotals=!pickerData.truncated && completeList && Number.isFinite(totalPanoramas);
    const resultsLabel=byId('ppi-picker-results');
    if (exactTotals) {
      const hiddenPanoramas=Math.max(0,totalPanoramas-visiblePanoramas);
      resultsLabel.textContent=visiblePanoramas+' Treffer · '+hiddenPanoramas+
        ' Panoramen ausgeblendet · '+totalPanoramas+' insgesamt';
    } else {
      resultsLabel.textContent=visiblePanoramas+' sichtbare Panoramen · Zählung unvollständig'+
        (Number.isFinite(totalPanoramas)?' · mindestens '+totalPanoramas+' erkannt':'');
    }
    const warning=byId('ppi-picker-limit-warning');
    warning.hidden=!pickerData.truncated;
    warning.textContent=pickerData.truncated
      ? 'Sehr viele Dateien gefunden. Die Ergebnisliste ist begrenzt; bitte Suche oder Ordner eingrenzen.'
      : '';
    updateSelection();
  }
  // The server applies the filename/date/size search before limiting results;
  // browsing into other folders keeps selected images from previous folders.
  async function browse(folderId=0, resetSelection=false, resultsOnly=false) {
    const serial=++browseSerial;
    pickerFolderId=Number(folderId)||0;
    if(resetSelection){selectedFiles.clear();updateSelection();}
    // Only focus/scroll the picker when opening it, never on live filter refresh.
    if (byId('ppi-tour-picker').hidden) show('picker');
    const folderBox=byId('ppi-picker-folders'), imageBox=byId('ppi-picker-images');
    // Keep existing folders, previews and search controls stable while loading.
    // This also avoids scroll/layout jumps when the user executes a search.
    const currentSearch = byId('ppi-picker-search');
    const restoreSearchFocus = searchEditing || document.activeElement === currentSearch;
    const caretStart = currentSearch.selectionStart;
    const caretEnd = currentSearch.selectionEnd;
    const retainSearchFocus = () => {
      if (!restoreSearchFocus || !currentSearch.isConnected || byId('ppi-tour-picker').hidden) return;
      // Restore focus even if a framework/background update has stolen it.
      if (document.activeElement !== currentSearch) currentSearch.focus({preventScroll:true});
      try { currentSearch.setSelectionRange(caretStart, caretEnd); } catch (_e) {}
    };
    if (!resultsOnly && !pickerData) {
      folderBox.replaceChildren(node('p','Ordner werden geladen …'));
      imageBox.replaceChildren();
    }
    byId('ppi-picker-results').setAttribute('aria-busy','true');
    const params=new URLSearchParams({
      folderId:String(folderId),
      q:pickerValue('ppi-picker-search').trim(),
      searchMode:pickerValue('ppi-picker-search-mode'),
      tagId:pickerValue('ppi-picker-search-mode')==='tags'?pickerValue('ppi-picker-tag'):'',
      sort:pickerValue('ppi-picker-sort'),
      date:pickerValue('ppi-picker-date'),
      size:pickerValue('ppi-picker-size'),
      recursive:byId('ppi-picker-recursive').checked?'1':'0',
      panoramaOnly:byId('ppi-picker-panorama-only').checked?'1':'0'
    });
    try {
      const data=await request(filesApi+(filesApi.includes('?')?'&':'?')+params.toString());
      if(serial!==browseSerial)return;
      // A stale PHP controller can silently ignore the search-mode parameter.
      // Never display misleading filename hits as tag-only results.
      if (data.searchMode !== params.get('searchMode') || String(data.tagId ?? '') !== params.get('tagId')) {
        throw new Error('Suchmodus wurde vom Server nicht bestätigt. Bitte den aktualisierten PHP-Controller der Test-App installieren.');
      }
      browsing={id:Number(data.folderId),path:data.path,parentId:Number(data.parentId||0)};
      pickerFolderId=browsing.id;
      pickerData=data;
      if (!resultsOnly) {
        byId('ppi-picker-path').textContent=data.path;
        byId('ppi-picker-up').disabled=Boolean(data.isRoot);
      }
      renderPickerItems(!resultsOnly);
      byId('ppi-picker-results').removeAttribute('aria-busy');
      retainSearchFocus();
      requestAnimationFrame(retainSearchFocus);
    }catch(e){
      if(serial!==browseSerial)return;
      byId('ppi-picker-results').removeAttribute('aria-busy');
      if (!resultsOnly && !pickerData) folderBox.replaceChildren(node('p','Ordner konnten nicht geladen werden: '+e.message));
      retainSearchFocus();
      requestAnimationFrame(retainSearchFocus);
      notify('Panorama-Auswahl: '+e.message,true);
    }
  }
  function reapplyPicker() {
    if(!byId('ppi-tour-picker').hidden)browse(pickerFolderId,false,true);
  }
  // Debounced live search. Only the image-results container is rerendered.
  // Invalidate any previous in-flight result as soon as the text changes.
  const searchInput=byId('ppi-picker-search');
  const searchMode=byId('ppi-picker-search-mode');
  const searchModeLabel=byId('ppi-picker-search-mode-label');
  const tagSelect=byId('ppi-picker-tag');
  const tagWrap=byId('ppi-picker-tag-wrap');
  const tagSearchControl=tagWrap.closest('.ppi-picker-search-control');
  const tagSearchGroup=tagWrap.closest('.ppi-picker-search-combined');
  const updateTagAppearance=()=>{
    const selected=searchMode.value==='tags' && tagSelect.value!=='';
    tagWrap.classList.toggle('ppi-tag-active',selected);
    tagSearchControl?.classList.toggle('ppi-has-selected-tag',selected);
    tagSearchGroup?.classList.toggle('ppi-has-selected-tag',selected);
  };
  let pickerTagRequest=null;
  async function loadPickerTags() {
    if (pickerTagRequest) return pickerTagRequest;
    const remembered=tagSelect.value;
    tagSelect.disabled=true;
    tagSelect.replaceChildren(new Option('Tags werden geladen …',''));
    pickerTagRequest=(async()=>{
      try {
        const data=await request(root.dataset.pickerTagsUrl);
        const options=[new Option('Alle Tags','')];
        for(const tag of data.tags||[]) {
          if (typeof tag.id !== 'string' || typeof tag.name !== 'string') continue;
          options.push(new Option(tag.name,tag.id));
        }
        if (options.length===1) options[0].textContent='Keine sichtbaren Tags';
        tagSelect.replaceChildren(...options);
        if ([...tagSelect.options].some(option=>option.value===remembered)) tagSelect.value=remembered;
        updateTagAppearance();
      } catch(e) {
        tagSelect.replaceChildren(new Option('Tags nicht verfügbar',''));
        notify('Nextcloud-Tags konnten nicht geladen werden: '+e.message,true);
      } finally {
        tagSelect.disabled=false;
        pickerTagRequest=null;
      }
    })();
    return pickerTagRequest;
  }
  const syncSearchModeLabel=()=>{
    searchModeLabel.textContent=searchMode.options[searchMode.selectedIndex]?.textContent || 'Suchbereich';
    const showTags=searchMode.value==='tags';
    tagWrap.hidden=!showTags;
    if (!showTags) tagSelect.value='';
    updateTagAppearance();
    searchInput.placeholder=showTags?'Tag-Name suchen (optional) …':'Suchbegriff eingeben …';
    if (showTags) loadPickerTags();
  };
  searchMode.addEventListener('change',()=>{
    syncSearchModeLabel();
    ++browseSerial;
    clearTimeout(pickerDebounce);
    reapplyPicker();
  });
  syncSearchModeLabel();
  tagSelect.addEventListener('change',()=>{
    updateTagAppearance();
    if (tagSelect.value) searchInput.value='';
    searchEditing=false;
    ++browseSerial;
    clearTimeout(pickerDebounce);
    reapplyPicker();
  });
  // Genuine user interaction elsewhere ends the typing session.
  root.addEventListener('pointerdown', event => {
    if (!searchInput.contains(event.target)) searchEditing = false;
  }, true);
  document.addEventListener('pointerdown', event => {
    if (!searchInput.contains(event.target)) searchEditing = false;
  }, true);
  searchInput.addEventListener('focus',()=>{searchEditing=true;});
  // Some Nextcloud themes/browser integrations blur inputs when the results settle.
  // Keep a real typing session focused unless the user intentionally moves elsewhere.
  searchInput.addEventListener('blur',()=>{
    if (!searchEditing) return;
    requestAnimationFrame(()=>{
      const current=document.activeElement;
      if (searchEditing && searchInput.isConnected && !byId('ppi-tour-picker').hidden
          && (!current || current === document.body || current === document.documentElement)) {
        searchInput.focus({preventScroll:true});
      }
    });
  });
  searchInput.addEventListener('input',()=>{
    searchEditing = true;
    ++browseSerial;
    clearTimeout(pickerDebounce);
    pickerDebounce=setTimeout(reapplyPicker,350);
  });
  searchInput.addEventListener('keydown',event=>{
    if (event.key === 'Tab') searchEditing = false;
    if(event.key==='Enter' && !event.isComposing){
      event.preventDefault();
      clearTimeout(pickerDebounce);
      reapplyPicker();
    }
  });
  for(const id of ['ppi-picker-sort','ppi-picker-date','ppi-picker-size','ppi-picker-recursive']){
    byId(id).addEventListener('change',()=>{
      ++browseSerial;
      clearTimeout(pickerDebounce);
      reapplyPicker();
    });
  }
  byId('ppi-picker-status').addEventListener('change',renderPickerItems);
  // This preference belongs to the Nextcloud user, not a browser-specific localStorage key.
  byId('ppi-picker-panorama-only').addEventListener('change',async()=>{
    const checkbox=byId('ppi-picker-panorama-only');
    const newValue=checkbox.checked, oldValue=!newValue;
    checkbox.disabled=true;
    // Refresh immediately, regardless of how long saving the preference takes.
    // The browse request carries the new filter state explicitly.
    clearTimeout(pickerDebounce);
    reapplyPicker();
    try {
      await request(root.dataset.pickerPreferencesUrl,'POST',{panoramaOnly:newValue?'1':'0'});
    } catch(e) {
      checkbox.checked=oldValue;
      reapplyPicker();
      notify('360°-Filter konnte nicht gespeichert werden: '+e.message,true);
    } finally {checkbox.disabled=false;}
  });
  byId('ppi-picker-reset-filters').addEventListener('click',()=>{
    clearTimeout(pickerDebounce);
    for(const id of ['ppi-picker-search','ppi-picker-search-mode','ppi-picker-sort','ppi-picker-status','ppi-picker-date','ppi-picker-size']){
      byId(id).selectedIndex!==undefined && byId(id).tagName==='SELECT'
        ? byId(id).selectedIndex=0 : byId(id).value='';
    }
    byId('ppi-picker-recursive').checked=false;
    syncSearchModeLabel();
    ++browseSerial;
    reapplyPicker();
  });

  // Independent private Startseitenverwaltung (phase 1).
  const startPagesApi = root.dataset.startPagesUrl;
  let startPages = [], activeStartPage = null, managementMode = 'tours';
  let savedStartPageSnapshot = '';
  /* PPI STARTPAGE SAFE NON-TEXT AUTOSAVE 2026-11-24 */
  let ppiAutoPageId = null;
  let ppiAutoLast = '';
  let ppiAutoTimer = null;
  let ppiAutoBusy = false;
  let ppiAutoManualBusy = false;
  let ppiAutoError = false;
  let ppiAutoStatus = null;
  const ppiAutoDesignKeys = ['layout','headingColor','descriptionColor','designEffect',
    'backgroundColor','headerBackgroundColor','backgroundFileId','tileColumns','mobileColumns','tourIds','tourShareBindings'];
  function ppiAutoPayload() {
    const values = startPageFormValues();
    const payload = {};
    for (const key of ppiAutoDesignKeys) payload[key] = values[key];
    return payload;
  }
  function ppiAutoSignature(values) { return JSON.stringify(values); }
  /* PPI STARTPAGE AUTOSAVE STATUS POSITION 2026-11-24 */
  // Move ONE status node between headings; never clone or create duplicates.
  function ppiAutoPositionStatus(tab) {
    if (!ppiAutoStatus) return;
    const help = byId('ppi-start-page-editor').querySelector(
      '.ppi-startpage-editor-panel[data-startpage-panel="share"] .ppi-share-help-disclosure');
    const preview = byId('ppi-startpage-dirty');
    if (tab === 'share') {
      // The status is directly before the help button on the same heading row.
      help.style.marginLeft = '0';
      ppiAutoStatus.style.marginLeft = 'auto';
      help.before(ppiAutoStatus);
    } else {
      help.style.marginLeft = '';
      ppiAutoStatus.style.marginLeft = 'auto';
      preview.after(ppiAutoStatus);
    }
  }
  function ppiAutoUpdateDirtyNotice() {
    const dirty = byId('ppi-startpage-dirty');
    const changed = JSON.stringify(startPageFormValues()) !== savedStartPageSnapshot;
    // Keep the warning for fields that require manual saving, but remove
    // 'Gespeicherter Stand' from the preview heading as requested.
    dirty.hidden = !changed;
    dirty.textContent = changed ? '● Ungespeicherte Änderungen' : '';
  }
  function ppiAutoSetStatus(value, error=false) {
    if (!ppiAutoStatus) {
      ppiAutoStatus = document.createElement('span');
      ppiAutoStatus.id = 'ppi-startpage-safe-autosave-status';
      ppiAutoStatus.style.cssText = 'font-size:12px;white-space:normal;max-width:100%;';
      ppiAutoStatus.setAttribute('role','status');
      ppiAutoPositionStatus('start');
    }
    ppiAutoStatus.textContent = value;
    ppiAutoStatus.style.color = error ? '#a83232' : '';
  }
  /* PPI STARTPAGE SHARE UNIFIED AUTOSAVE STATUS 2026-11-24 */
  function ppiShareAutosaveStatus(message) {
    // Display consistent wording for the same single top-of-page status node.
    const text = message === 'Tour-Auswahl gespeichert ✓' ? 'Gespeichert ✓'
      : message === 'Speichere Tour-Auswahl …' ? 'Speichern …' : message;
    ppiAutoSetStatus(text, /^(Nicht gespeichert|Bitte )/.test(text));
  }
  function ppiAutoReset(page) {
    if (ppiAutoTimer !== null) clearTimeout(ppiAutoTimer);
    ppiAutoTimer = null;
    ppiAutoPageId = page ? String(page.id) : null;
    ppiAutoLast = page ? ppiAutoSignature(ppiAutoPayload()) : '';
    ppiAutoError = false;
    ppiAutoSetStatus(page ? 'Gespeichert ✓' : '');
  }
  function ppiAutoSchedule() {
    if (!activeStartPage || String(activeStartPage.id) !== ppiAutoPageId || ppiAutoManualBusy) return;
    if (ppiAutoSignature(ppiAutoPayload()) === ppiAutoLast) return;
    if (ppiAutoTimer !== null) clearTimeout(ppiAutoTimer);
    ppiAutoTimer = setTimeout(() => { ppiAutoTimer = null; void ppiAutoFlush(); }, 350);
    ppiAutoSetStatus('Speichern …');
  }
  async function ppiAutoFlush() {
    if (ppiAutoBusy || ppiAutoManualBusy || !activeStartPage ||
        String(activeStartPage.id) !== ppiAutoPageId) return;
    const pageId = ppiAutoPageId;
    const values = ppiAutoPayload();
    const signature = ppiAutoSignature(values);
    if (signature === ppiAutoLast) return;
    // SaveStartPage needs a complete request. Never pass unfinished text fields:
    // use the last confirmed server values, not text currently being typed.
    const text = {
      name:activeStartPage.name,
      headline:activeStartPage.headline || '',
      description:activeStartPage.description || ''
    };
    ppiAutoBusy = true;
    try {
      const result = await request(startPagesApi+'/'+encodeURIComponent(pageId),'POST',{
        ...text,...values,tourIds:JSON.stringify(values.tourIds),
        tourShareBindings:JSON.stringify(values.tourShareBindings)
      });
      if (!result?.page ||
          String(result.page.id) !== pageId) {
        throw new Error(
          'Server hat die gespeicherte Startseite nicht bestätigt.'
        );
      }

      ppiAutoLast = signature;
      ppiAutoError = false;
      if (String(activeStartPage?.id) === pageId) {
        // Do not reset the editor, pending text input, or the share controls.
        activeStartPage = {...activeStartPage,...result.page};
        const saved = JSON.parse(savedStartPageSnapshot || '{}');
        savedStartPageSnapshot = JSON.stringify({...saved,...values});
        ppiAutoSetStatus('Gespeichert ✓');
        ppiAutoUpdateDirtyNotice();
        // The visible form may have changed during this request.
        if (ppiAutoSignature(ppiAutoPayload()) !== signature) ppiAutoSchedule();
      }
    } catch (error) {
      ppiAutoError = true;
      if (String(activeStartPage?.id) === pageId)
        ppiAutoSetStatus('Nicht gespeichert: '+error.message,true);
      // No retry loop; the next user change will retry.
    } finally {
      ppiAutoBusy = false;
      if (!ppiAutoError && String(activeStartPage?.id) === pageId &&
          ppiAutoSignature(ppiAutoPayload()) !== ppiAutoLast) {
        ppiAutoSchedule();
      }
    }
  }
  async function ppiAutoWaitForIdle() {
    while (ppiAutoBusy) await new Promise(resolve => setTimeout(resolve,40));
  }

  const startPageFields = ['ppi-start-page-name','ppi-start-page-headline','ppi-start-page-description',
    'ppi-start-page-layout','ppi-start-page-heading-color','ppi-start-page-description-color','ppi-start-page-background-color','ppi-start-page-header-color','ppi-start-page-tile-columns','ppi-start-page-effect'];
  let startPageBackgroundFileId = 0, startPageBgFolderParentId = 0;
  let startPageBgFolderId = 0, startPageBgRequestSerial = 0;
  function tourShortDescription(tour) {
    const raw = String(tour.display?.introText || '');
    return raw.replace(/\[([^\]]+)\]\(https?:\/\/[^\s)]+\)/g, '$1')
      .replace(/(?:^|\n)\s*(?:[-*]|\d+[.)])\s+/gm, ' ')
      .replace(/\s+/g, ' ').trim().slice(0, 140);
  }
  function startPageFormValues() {
    return {
      name:byId('ppi-start-page-name').value,
      headline:byId('ppi-start-page-headline').value,
      description:byId('ppi-start-page-description').value,
      layout:byId('ppi-start-page-layout').value,
      headingColor:byId('ppi-start-page-heading-color').value,
      descriptionColor:byId('ppi-start-page-description-color').value,
      designEffect:byId('ppi-start-page-effect').value,
      backgroundColor:byId('ppi-start-page-background-color').value,
      headerBackgroundColor:byId('ppi-start-page-header-color').value,
      backgroundFileId:startPageBackgroundFileId,
      tileColumns:byId('ppi-start-page-tile-columns').value,
      mobileColumns:byId('ppi-start-page-mobile-columns').value,
      tourIds:[...byId('ppi-start-page-tours').querySelectorAll('input[type="checkbox"]:checked')].map(input => input.value),
      tourShareBindings:Object.fromEntries([...byId('ppi-start-page-tours').querySelectorAll('.ppi-startpage-tour-option')]
        .filter(row=>row.querySelector('input[type="checkbox"]')?.checked)
        .map(row=>[row.dataset.tourId,row.querySelector('.ppi-startpage-link-select')?.value || 'main']))
    };
  }
  // Startpage presets are stored per user on the server (Nextcloud IConfig), never localStorage.
  const designPresetFields = ['layout','designEffect','tileColumns','headingColor','descriptionColor',
    'backgroundColor','headerBackgroundColor','backgroundFileId'];
  const presetUrl = startPagesApi.replace(/\/?$/, '/presets');
  let personalPresets = [];
  const presetDefaults = [
    {id:'builtin:classic',name:'Classic Blue',design:{layout:'hero',designEffect:'subtle',tileColumns:'auto',headingColor:'#ffffff',descriptionColor:'#f4f7fb',backgroundColor:'#183d59',headerBackgroundColor:'#183d59',backgroundFileId:0}},
    {id:'builtin:dark',name:'Dark Modern',design:{layout:'split',designEffect:'glass',tileColumns:'3',headingColor:'#ffffff',descriptionColor:'#e8e8e8',backgroundColor:'#222222',headerBackgroundColor:'#353535',backgroundFileId:0}},
    {id:'builtin:light',name:'Light Minimal',design:{layout:'gallery',designEffect:'subtle',tileColumns:'2',headingColor:'#292929',descriptionColor:'#444444',backgroundColor:'#f0eee8',headerBackgroundColor:'#f0eee8',backgroundFileId:0}},
    {id:'builtin:nature',name:'Nature Green',design:{layout:'hero',designEffect:'glossy',tileColumns:'auto',headingColor:'#ffffff',descriptionColor:'#f5f5ed',backgroundColor:'#253c30',headerBackgroundColor:'#476a50',backgroundFileId:0}}
  ];
  const presetSelect = byId('ppi-startpage-preset-select');
  const presetFeedback = byId('ppi-startpage-preset-feedback');
  const presetManager = byId('ppi-startpage-preset-manager');
  function presetNotice(message, error=false) {
    presetFeedback.textContent = message;
    presetFeedback.style.color = error ? 'var(--color-error)' : 'var(--color-text-maxcontrast)';
  }
  function designSnapshot() {
    const values = startPageFormValues();
    return Object.fromEntries(designPresetFields.map(key => [key, values[key]]));
  }
  function chosenPreset() {
    return [...presetDefaults,...personalPresets].find(p => p.id === presetSelect.value);
  }
  function renderPresetChoices(selected = presetSelect.value) {
    presetSelect.replaceChildren();
    const makeGroup = (title, presets) => {
      const group = document.createElement('optgroup');
      group.label = title;
      for (const preset of presets) {
        const option = document.createElement('option');
        option.value = preset.id; option.textContent = preset.name;
        group.append(option);
      }
      presetSelect.append(group);
    };
    makeGroup('Mitgelieferte Vorlagen',presetDefaults);
    if (personalPresets.length) makeGroup('Meine Vorlagen',personalPresets);
    if ([...presetSelect.options].some(option => option.value === selected)) presetSelect.value = selected;
  }
  const presetCards = byId('ppi-startpage-preset-cards');
  function renderPresetCards() {
    presetCards.replaceChildren();
    const selected = presetSelect.value;
    const groups = [
      ['Mitgelieferte Vorlagen', presetDefaults, 'Standardvorlage'],
      ['Meine Vorlagen', personalPresets, 'Eigene Vorlage']
    ];
    for (const [title, items, type] of groups) {
      if (!items.length) continue;
      const group = node('div', undefined, 'ppi-preset-card-group');
      group.append(node('h4', title, 'ppi-preset-card-group-title'));
      for (const preset of items) {
        const d = preset.design || {};
        const card = node('button', undefined, 'ppi-preset-card');
        card.type = 'button';
        card.dataset.presetId = preset.id;
        card.setAttribute('aria-pressed', String(preset.id === selected));
        card.setAttribute('aria-label', preset.name + ' auswählen und in der Live-Vorschau anzeigen');
        const scene = node('span', undefined, 'ppi-preset-card-scene');
        scene.dataset.layout = d.layout || 'hero';
        scene.dataset.effect = d.designEffect || 'subtle';
        const color = (val, fallback) => /^#[a-f0-9]{6}$/i.test(val || '') ? val : fallback;
        scene.style.setProperty('--preset-bg', color(d.backgroundColor,'#233b50'));
        scene.style.setProperty('--preset-header',color(d.headerBackgroundColor,'#233b50'));
        scene.style.setProperty('--preset-heading',color(d.headingColor,'#ffffff'));
        scene.style.setProperty('--preset-description',color(d.descriptionColor,'#eeeeee'));
        const colCount = Number(d.tileColumns);
        scene.style.setProperty('--preset-cols',String(Number.isInteger(colCount) && colCount >= 1 && colCount <= 4 ? colCount : 3));
        const fileId=Number(d.backgroundFileId);
        if (Number.isSafeInteger(fileId) && fileId > 0) {
          // Keep Nextcloud-backed preview images inside the current user's permissions.
          scene.style.setProperty('--preset-image', 'url("' + previewUrl(fileId, 480, 280) + '")');
        }
        const hero = node('span', undefined, 'ppi-preset-card-hero');
        hero.append(node('span', undefined, 'ppi-preset-card-titleline'),node('span',undefined,'ppi-preset-card-subline'));
        scene.append(hero);
        const tiles=node('span',undefined,'ppi-preset-card-tiles');
        for (let i=0;i<3;i++) tiles.append(node('span',undefined,'ppi-preset-card-tile'));
        scene.append(tiles);
        card.append(scene,node('span',preset.name,'ppi-preset-card-name'),node('span',type,'ppi-preset-card-type'));
        card.addEventListener('click',() => {
          presetSelect.value=preset.id;
          renderPresetCards();
          if (!activeStartPage) return;
          applyPresetDesign(preset.design);
          presetNotice('„'+preset.name+'“ wird in der Live-Vorschau angezeigt. Erst „Änderungen speichern“ übernimmt das Design dauerhaft.');
        });
        group.append(card);
      }
      presetCards.append(group);
    }
  }
  presetSelect.addEventListener('change',renderPresetCards);
  async function refreshPresets(selected) {
    const response = await request(presetUrl);
    personalPresets = Array.isArray(response.presets) ? response.presets : [];
    renderPresetChoices(selected);
    renderPresetCards();
  }
  function applyPresetDesign(design) {
    if (!design || !activeStartPage) return;
    setStartPageLayout(design.layout);
    setStartPageEffect(design.designEffect);
    chooseTileLayout(design.tileColumns);
    for (const [key,id] of [
      ['headingColor','ppi-start-page-heading-color'],['descriptionColor','ppi-start-page-description-color'],
      ['backgroundColor','ppi-start-page-background-color'],['headerBackgroundColor','ppi-start-page-header-color']
    ]) {
      if (/^#[0-9a-f]{6}$/i.test(design[key] || '')) byId(id).value = design[key];
    }
    startPageBackgroundFileId = Number.isSafeInteger(Number(design.backgroundFileId)) && Number(design.backgroundFileId) > 0
      ? Number(design.backgroundFileId) : 0;
    byId('ppi-start-page-bg-selected').textContent = startPageBackgroundFileId
      ? 'Bild aus Nextcloud ausgewählt (Datei-ID ' + startPageBackgroundFileId + ')' : 'Kein Bild ausgewählt';
    updateStartPagePreview();
  }
  byId('ppi-startpage-preset-load').addEventListener('click', () => {
    const preset = chosenPreset();
    if (!preset || !activeStartPage) { presetNotice('Bitte eine Vorlage auswählen.',true);return; }
    applyPresetDesign(preset.design);
    renderPresetCards();
    presetNotice('Vorlage geladen. Erst „Änderungen speichern“ übernimmt das Design dauerhaft.');
    notify('„'+preset.name+'“ in „'+activeStartPage.name+'“ geladen. Bitte Vorschau kontrollieren und speichern.');
  });
  byId('ppi-startpage-preset-copy').addEventListener('click',async () => {
    const preset=chosenPreset();if(!preset)return;
    const name=prompt('Name deiner eigenen Kopie:',preset.name+' – Kopie');
    if(name===null)return;
    try {
      const result=await request(presetUrl,'POST',{name:name.trim(),design:JSON.stringify(preset.design)});
      await refreshPresets(result.preset.id);
      presetNotice('Eigene Kopie gespeichert. Sie kann umbenannt, geändert und exportiert werden.');
    }catch(error){presetNotice(error.message,true);}
  });
  byId('ppi-startpage-preset-save').addEventListener('click', async () => {
    if (!activeStartPage) return;
    const name = prompt('Name für die neue Designvorlage (maximal 80 Zeichen):');
    if (name === null) return;
    try {
      const result = await request(presetUrl,'POST',{name:name.trim(),design:JSON.stringify(designSnapshot())});
      await refreshPresets(result.preset.id);
      presetNotice('Designvorlage gespeichert.');
    } catch(error) { presetNotice(error.message,true); }
  });
  function selectedPersonalPreset() {
    const preset = personalPresets.find(item => item.id === presetSelect.value);
    if (!preset) presetNotice('Bitte zuerst eine eigene Vorlage auswählen.',true);
    return preset;
  }
  byId('ppi-startpage-preset-update').addEventListener('click',async () => {
    const preset = selectedPersonalPreset();
    if (!preset || !activeStartPage || !confirm('„'+preset.name+'“ mit den aktuellen Layout-Einstellungen überschreiben?')) return;
    const design = designSnapshot();
    try {
      await request(presetUrl,'POST',{id:preset.id,name:preset.name,design:JSON.stringify(design)});
      await refreshPresets(preset.id);presetNotice('Vorlage aktualisiert.');
    } catch(error){presetNotice(error.message,true);}
  });
  byId('ppi-startpage-preset-rename').addEventListener('click',async () => {
    const preset = selectedPersonalPreset(); if (!preset) return;
    const name=prompt('Neuer Name:',preset.name); if (name===null) return;
    try {
      await request(presetUrl,'POST',{id:preset.id,name:name.trim(),design:JSON.stringify(preset.design)});
      await refreshPresets(preset.id);presetNotice('Vorlage umbenannt.');
    }catch(error){presetNotice(error.message,true);}
  });
  byId('ppi-startpage-preset-delete').addEventListener('click',async () => {
    const preset=selectedPersonalPreset();
    if (!preset || !confirm('Designvorlage „'+preset.name+'“ endgültig löschen? Startseiten bleiben erhalten.')) return;
    try {
      await request(presetUrl+'/'+encodeURIComponent(preset.id),'DELETE');
      await refreshPresets('builtin:classic');presetNotice('Vorlage gelöscht.');
    }catch(error){presetNotice(error.message,true);}
  });
  byId('ppi-startpage-preset-export').addEventListener('click', () => {
    const preset=selectedPersonalPreset();if (!preset) return;
    const blob=new Blob([JSON.stringify({format:'ppi-startpage-design-preset',version:1,name:preset.name,design:preset.design},null,2)],{type:'application/json'});
    const url=URL.createObjectURL(blob);
    const a=document.createElement('a');a.href=url;a.download='photo-sphere-preset.json';a.click();
    setTimeout(()=>URL.revokeObjectURL(url),1000);
  });
  const presetFile=byId('ppi-startpage-preset-file');
  byId('ppi-startpage-preset-import').addEventListener('click',()=>presetFile.click());
  presetFile.addEventListener('change',async () => {
    const file=presetFile.files?.[0];presetFile.value='';if(!file)return;
    if(file.size>4096){presetNotice('JSON-Datei zu groß (maximal 4 KB).',true);return;}
    try {
      const parsed=JSON.parse(await file.text());
      if(parsed.format!=='ppi-startpage-design-preset'||parsed.version!==1||typeof parsed.name!=='string'||!parsed.design)
        throw new Error('Ungültiges Preset-Format');
      const result=await request(presetUrl,'POST',{name:parsed.name,design:JSON.stringify(parsed.design)});
      await refreshPresets(result.preset.id);presetNotice('Vorlage importiert.');
    }catch(error){presetNotice(error.message,true);}
  });
  refreshPresets().catch(error=>presetNotice('Designvorlagen konnten nicht geladen werden: '+error.message,true));

  function isLightStartPageColor(hex) {
    const m = /^#([0-9a-f]{6})$/i.exec(hex || '');
    if (!m) return true;
    const c = [0,2,4].map(index => parseInt(m[1].slice(index,index+2),16)/255)
      .map(v => v <= .04045 ? v/12.92 : Math.pow((v+.055)/1.055,2.4));
    return .2126*c[0]+.7152*c[1]+.0722*c[2] >= .45;
  }
  const layoutModeButtons = [...root.querySelectorAll('[data-startpage-layout]')];
  function setStartPageLayout(layout) {
    if (!['hero','split','gallery'].includes(layout)) return;
    byId('ppi-start-page-layout').value = layout;
    for (const button of layoutModeButtons) {
      button.setAttribute('aria-pressed',String(button.dataset.startpageLayout === layout));
    }
    updateStartPagePreview();
  }
  for (const button of layoutModeButtons) {
    button.addEventListener('click',() => setStartPageLayout(button.dataset.startpageLayout));
  }
  const effectButtons = [...root.querySelectorAll('[data-startpage-effect]')];
  function setStartPageEffect(effect) {
    if (!['subtle','glass','glossy'].includes(effect)) return;
    byId('ppi-start-page-effect').value = effect;
    for (const button of effectButtons) {
      button.setAttribute('aria-pressed',String(button.dataset.startpageEffect === effect));
    }
    updateStartPagePreview();
  }
  for (const button of effectButtons) {
    button.addEventListener('click',() => setStartPageEffect(button.dataset.startpageEffect));
  }
  // Keep the description box aligned with the actual lower edge of the
  // adjacent live preview. ResizeObserver tracks changing tile composition.
  const startPageDescriptionField = byId('ppi-start-page-description');
  const descriptionPreview = byId('ppi-startpage-preview');
  let descriptionResizeQueued = false;
  function syncDescriptionToPreview() {
    if (!activeStartPage ||
        byId('ppi-start-page-editor').hidden ||
        byId('ppi-start-page-editor').querySelector('[data-startpage-panel="start"]').hidden) return;
    if (window.matchMedia('(max-width:900px)').matches) {
      startPageDescriptionField.style.removeProperty('--ppi-description-height');
      return;
    }
    const top = startPageDescriptionField.getBoundingClientRect().top;
    const bottom = descriptionPreview.getBoundingClientRect().bottom;
    if (!Number.isFinite(top) || !Number.isFinite(bottom) || bottom <= top) return;
    startPageDescriptionField.style.setProperty('--ppi-description-height',
      Math.max(180, Math.round(bottom - top)) + 'px');
  }
  function queueDescriptionResize() {
    if (descriptionResizeQueued) return;
    descriptionResizeQueued = true;
    window.requestAnimationFrame(() => {
      descriptionResizeQueued = false;
      syncDescriptionToPreview();
    });
  }
  if (typeof ResizeObserver !== 'undefined') {
    new ResizeObserver(queueDescriptionResize).observe(descriptionPreview);
  }
  window.addEventListener('resize', queueDescriptionResize);
  function updateStartPagePreview() {
    if (!activeStartPage) return;
    const values = startPageFormValues();
    const preview = byId('ppi-startpage-preview');
    preview.dataset.layout = values.layout;
    preview.dataset.effect = values.designEffect;
    preview.style.setProperty('--ppi-mobile-columns', values.mobileColumns);
    // The controls are presentation-only: never reset values when a picture hides a row.
    // The image replaces the full-page color in hero mode and the header color
    // in split mode; the lower tour area still needs its background color.
    const hasBackgroundImage = Number(values.backgroundFileId) > 0;
    // Only a picture-free split layout has a separate visible header color.
    // A background picture covers the background color in hero/gallery mode,
    // while split still uses that color for the tour area.
    byId('ppi-start-page-header-color-row').hidden = values.layout !== 'split' || hasBackgroundImage;
    byId('ppi-start-page-background-color-row').hidden = hasBackgroundImage && values.layout !== 'split';
    const header = preview.querySelector('.ppi-startpage-preview-header');
    const lightHeading = isLightStartPageColor(values.headingColor);
    const lightDescription = isLightStartPageColor(values.descriptionColor);
    // Opposing outline only; the cast shadow stays dark for either text color.
    header.style.setProperty('--ppi-startpage-shadow','rgba(0,0,0,.40)');
    header.style.setProperty('--ppi-startpage-stroke',lightHeading ? 'rgba(0,0,0,.50)' : 'rgba(255,255,255,.68)');
    header.style.setProperty('--ppi-startpage-shadow-soft','rgba(0,0,0,.20)');
    preview.style.setProperty('--ppi-startpage-divider',
      isLightStartPageColor(values.backgroundColor) ? 'rgba(0,0,0,.30)' : 'rgba(255,255,255,.60)');
    preview.style.setProperty('--ppi-startpage-bg', values.backgroundColor);
    preview.style.setProperty('--ppi-startpage-header-bg', values.headerBackgroundColor);
    preview.style.setProperty('--ppi-startpage-heading', values.headingColor);
    preview.style.setProperty('--ppi-startpage-description', values.descriptionColor);
    preview.style.setProperty('--ppi-startpage-image', values.backgroundFileId ? 'url("' + previewUrl(values.backgroundFileId, 1920, 1080) + '")' : 'none');
    byId('ppi-startpage-preview-title').textContent = values.headline || values.name || 'Meine 360°-Startseite';
    byId('ppi-startpage-preview-description').textContent = values.description;
    const grid = byId('ppi-startpage-preview-grid');
    grid.replaceChildren();
    grid.dataset.cols = values.tileColumns;
    for (const id of values.tourIds) {
      const tour = tours.find(item => item.id === id);
      if (!tour) continue;
      const tile = node('div', undefined, 'ppi-startpage-preview-tile');
      if (tour.images?.length) {
        const image = imageThumb(tourCoverImage(tour).id, 520, 293);
        image.alt = 'Vorschau: ' + tour.name;
        image.loading = 'lazy';
        const media = node('div',undefined,'ppi-startpage-tile-media');
        media.append(image);
        tile.append(media);
      } else {
        const media = node('div',undefined,'ppi-startpage-tile-media');
        media.append(node('div', '🌐', 'ppi-overview-placeholder'));
        tile.append(media);
      }
      const copy = node('div',undefined,'ppi-startpage-tile-copy');
      copy.append(node('strong', tour.name));
      const description = tourShortDescription(tour);
      copy.append(node('small', description || 'Keine Beschreibung hinterlegt'));
      tile.append(copy);
      grid.append(tile);
    }
    if (!grid.children.length) grid.append(node('p','Wähle unter „Touren wählen“ mindestens eine Tour aus.','ppi-startpage-preview-empty'));
    ppiAutoUpdateDirtyNotice();
    queueDescriptionResize();
    ppiAutoSchedule();
  }
  // Mobile layout is saved per start page, preview device is never saved.
  const mobileColumnsButtons = [...byId('ppi-start-page-mobile-columns-choices').querySelectorAll('[data-mobile-cols]')];
  function chooseMobileColumns(value, update=true) {
    if (!['auto','1','2','3'].includes(value)) return;
    byId('ppi-start-page-mobile-columns').value = value;
    for (const button of mobileColumnsButtons) button.setAttribute('aria-pressed',String(button.dataset.mobileCols===value));
    if (update) updateStartPagePreview();
  }
  for (const button of mobileColumnsButtons) button.addEventListener('click',()=>{ choosePreviewDevice('mobile'); chooseMobileColumns(button.dataset.mobileCols); });
  const previewDeviceButtons = [...byId('ppi-startpage-preview-device-choices').querySelectorAll('[data-preview-device]')];
  function choosePreviewDevice(value) {
    if (!['desktop','mobile'].includes(value)) return;
    byId('ppi-startpage-preview').dataset.ppiPreviewDevice = value;
    for (const button of previewDeviceButtons) button.setAttribute('aria-pressed',String(button.dataset.previewDevice===value));
  }
  for (const button of previewDeviceButtons) button.addEventListener('click',()=>choosePreviewDevice(button.dataset.previewDevice));
  choosePreviewDevice('desktop');
  const layoutPresetButtons = [...byId('ppi-start-page-tile-presets').querySelectorAll('[data-columns]')];
  function chooseTileLayout(value) {
    if (!['auto','2','3','4','5'].includes(value)) return;
    byId('ppi-start-page-tile-columns').value = value;
    for (const button of layoutPresetButtons) {
      button.setAttribute('aria-pressed', String(button.dataset.columns === value));
    }
    updateStartPagePreview();
  }
  for (const button of layoutPresetButtons) {
    button.addEventListener('click', () => { choosePreviewDevice('desktop'); chooseTileLayout(button.dataset.columns); });
  }
  function showStartPageTab(tab) {
    closeStartPageBackground();
    const tabs = ['start','tours','presets','layout','share'];
    if (!tabs.includes(tab)) return;
    byId('ppi-start-page-editor').querySelectorAll('[data-startpage-tab]').forEach(button => {
      if (button.dataset.startpageTab === tab) button.setAttribute('aria-current','step');
      else button.removeAttribute('aria-current');
    });
    byId('ppi-start-page-editor').querySelectorAll('[data-startpage-panel]').forEach(section => {
      section.hidden = section.dataset.startpagePanel !== tab;
    });
    const editor = byId('ppi-start-page-editor');
    const workspace = editor.querySelector('.ppi-startpage-workspace');
    const previewColumn = editor.querySelector('.ppi-startpage-preview-column');
    const presetPreviewSlot = byId('ppi-preset-preview-slot');
    // Move the *same* live-preview DOM, never clone it: no duplicated element IDs or stale data.
    if (tab === 'presets') {
      presetPreviewSlot.append(previewColumn);
    } else {
      workspace.append(previewColumn);
    }
    workspace.hidden = tab === 'presets';
    if (tab === 'presets') {
      refreshPresets().catch(error => presetNotice(error.message,true));
      updateStartPagePreview();
    }
    // The share tab is a dedicated full-width form, not a visual design step.
    workspace.classList.toggle('ppi-startpage-share-only', tab === 'share');
    byId('ppi-start-page-editor').querySelector('.ppi-startpage-preview-column').hidden = tab === 'share' || tab === 'tours';
    workspace.classList.toggle('ppi-startpage-link-editor', tab === 'tours');
    ppiAutoPositionStatus(tab);
    byId('ppi-start-page-editor').querySelector('.ppi-preset-preview-save').hidden = tab !== 'layout';
    if (tab === 'start') queueDescriptionResize();
  }
  byId('ppi-start-page-editor').querySelectorAll('[data-startpage-tab]').forEach(button => {
    button.addEventListener('click', () => showStartPageTab(button.dataset.startpageTab));
  });
  startPageFields.forEach(id => byId(id).addEventListener('input', updateStartPagePreview));
  byId('ppi-start-page-tours').addEventListener('change', updateStartPagePreview);
  const startPageBgOverlay = byId('ppi-start-page-bg-browser');
  const startPageBgDialog = startPageBgOverlay.querySelector('.ppi-startpage-bg-dialog');
  let startPageBgReturnFocus = null;
  let cleanupStartPageBgVirtual = () => {};
  function closeStartPageBackground() {
    if (startPageBgOverlay.hidden) return;
    cleanupStartPageBgVirtual();
    ++startPageBgRequestSerial;
    startPageBgOverlay.hidden = true;
    if (startPageBgReturnFocus?.isConnected) startPageBgReturnFocus.focus();
    startPageBgReturnFocus = null;
  }
  function openStartPageBackground() {
    if (!activeStartPage) return;
    startPageBgReturnFocus = document.activeElement;
    startPageBgOverlay.hidden = false;
    startPageBgDialog.focus();
    browseStartPageBackground(startPageBgFolderId);
  }
  byId('ppi-start-page-bg-close').addEventListener('click',closeStartPageBackground);
  startPageBgOverlay.addEventListener('click',event=>{
    if (event.target === startPageBgOverlay) closeStartPageBackground();
  });
  startPageBgOverlay.addEventListener('keydown',event=>{
    if (event.key === 'Escape') {
      event.preventDefault();
      closeStartPageBackground();
    } else if (event.key === 'Tab') {
      const focusable = [...startPageBgOverlay.querySelectorAll('button:not([disabled])')];
      if (!focusable.length) return;
      const first = focusable[0],last = focusable[focusable.length-1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();first.focus();
      } else if (document.activeElement === startPageBgDialog) {
        event.preventDefault();(event.shiftKey ? last : first).focus();
      }
    }
  });
  async function browseStartPageBackground(folderId = 0) {
    cleanupStartPageBgVirtual();
    const serial = ++startPageBgRequestSerial;
    const results = byId('ppi-start-page-bg-files');
    results.replaceChildren(node('p','Bilder werden geladen …'));
    const params = new URLSearchParams({folderId:String(folderId),panoramaOnly:'0'});
    try {
      const result = await request(filesApi + '?' + params);
      if (serial !== startPageBgRequestSerial) return;
      startPageBgFolderId = result.isRoot ? 0 : Number(result.folderId);
      startPageBgFolderParentId = Number(result.parentId) || 0;
      byId('ppi-start-page-bg-path').textContent = result.path || '/';
      byId('ppi-start-page-bg-up').disabled = !!result.isRoot;
      results.replaceChildren();
      const items = (result.items || [])
        .filter(item => item.type === 'folder' || item.type === 'image')
        .slice(0,160);
      const folders = items.filter(item => item.type === 'folder');
      const images = items.filter(item => item.type === 'image');

      for (const item of folders) {
        const button = node('button', undefined, 'ppi-bg-folder-option');
        button.type = 'button';
        button.append(node('span', '📁 ' + item.name));
        button.title = item.name;
        button.addEventListener('click', () => browseStartPageBackground(item.id));
        results.append(button);
      }

      // Virtual scrolling: only visible image tiles and a small buffer
      // exist in the DOM. No manual "load more" button is needed.
      if (images.length) {
        const gallery = node('div', undefined, 'ppi-bg-virtual-gallery');
        const windowGrid = node('div', undefined, 'ppi-bg-virtual-window');
        gallery.append(windowGrid);
        results.append(gallery);

        const rowHeight = 148;
        const gap = 7;
        const minColumnWidth = 135;
        const bufferRows = 2;

        let columns = 1;
        let previousStart = -1;
        let previousEnd = -1;
        let previousColumns = -1;
        let frame = 0;
        let visibleCards = new Map();

        // Prioritized and abortable Nextcloud preview requests.
        // All thumbnails still come from Nextcloud /core/preview.
        const MAX_PARALLEL_THUMBS = 3;
        const thumbJobs = new Map();
        let runningThumbs = 0;
        let visibleFirst = 0;
        let visibleLast = 0;
        let thumbQueueClosed = false;

        function isVisibleThumb(index) {
          return index >= visibleFirst && index < visibleLast;
        }

        function discardThumb(index) {
          const job = thumbJobs.get(index);
          if (!job) return;

          thumbJobs.delete(index);
          job.disposed = true;
          job.controller?.abort();

          if (job.objectUrl) {
            URL.revokeObjectURL(job.objectUrl);
            job.objectUrl = null;
          }

          job.image.removeAttribute('src');
        }

        async function startThumb(job) {
          if (job.disposed || thumbQueueClosed) return;

          const controller = new AbortController();
          job.controller = controller;
          job.state = 'loading';
          runningThumbs++;

          try {
            const response = await fetch(
              previewUrl(job.item.id, 260, 146),
              {
                credentials: 'same-origin',
                cache: 'default',
                signal: controller.signal,
                headers: {Accept: 'image/*'}
              }
            );

            if (!response.ok) {
              throw new Error(
                'Nextcloud-Vorschau HTTP ' + response.status
              );
            }

            const blob = await response.blob();

            if (!blob.type.startsWith('image/')) {
              throw new Error('Keine Bilddaten erhalten');
            }

            if (
              controller.signal.aborted ||
              job.disposed ||
              thumbQueueClosed ||
              serial !== startPageBgRequestSerial ||
              thumbJobs.get(job.index) !== job
            ) return;

            job.objectUrl = URL.createObjectURL(blob);
            job.state = 'loaded';
            job.image.src = job.objectUrl;

          } catch (error) {
            if (
              error?.name === 'AbortError' ||
              controller.signal.aborted
            ) {
              if (!job.disposed) job.state = 'queued';
            } else if (!job.disposed) {
              job.state = 'failed';
              job.image.parentElement?.classList.add(
                'ppi-bg-thumb-failed'
              );
              console.warn(
                '[Photo Sphere] Nextcloud-Vorschau:',
                job.item.id,
                error
              );
            }
          } finally {
            runningThumbs = Math.max(0, runningThumbs - 1);

            if (job.controller === controller) {
              job.controller = null;
            }

            if (!thumbQueueClosed) pumpThumbQueue();
          }
        }

        function pumpThumbQueue() {
          if (
            thumbQueueClosed ||
            startPageBgOverlay.hidden ||
            serial !== startPageBgRequestSerial
          ) return;

          const waitingVisible = [...thumbJobs.values()].some(
            job => job.state === 'queued' &&
              isVisibleThumb(job.index)
          );

          // If visible images are waiting, cancel requests
          // for buffered images outside the viewport first.
          if (
            waitingVisible &&
            runningThumbs >= MAX_PARALLEL_THUMBS
          ) {
            for (const job of thumbJobs.values()) {
              if (
                job.state === 'loading' &&
                !isVisibleThumb(job.index) &&
                job.controller &&
                !job.controller.signal.aborted
              ) {
                job.state = 'canceling';
                job.controller.abort();
              }
            }
          }

          const center = (visibleFirst + visibleLast) / 2;

          const waiting = [...thumbJobs.values()]
            .filter(job => job.state === 'queued')
            .sort((a, b) => {
              const aVisible = isVisibleThumb(a.index) ? 0 : 1;
              const bVisible = isVisibleThumb(b.index) ? 0 : 1;

              if (aVisible !== bVisible) {
                return aVisible - bVisible;
              }

              return Math.abs(a.index - center) -
                Math.abs(b.index - center);
            });

          while (
            runningThumbs < MAX_PARALLEL_THUMBS &&
            waiting.length
          ) {
            const job = waiting.shift();
            if (!job.disposed && job.state === 'queued') {
              void startThumb(job);
            }
          }
        }

        function makeBackgroundCard(item) {
          const button = node('button', undefined, 'ppi-bg-image-option');
          button.type = 'button';
          button.title = item.name;
          button.setAttribute(
            'aria-label', 'Hintergrundbild wählen: ' + item.name
          );

          const preview = node('div', undefined, 'ppi-bg-preview');
          const image = node('img');
          image.alt = '';
          image.loading = 'lazy';
          image.decoding = 'async';

          const fallback = node(
            'span', 'Bildvorschau nicht verfügbar', 'ppi-bg-thumb-fallback'
          );
          fallback.setAttribute('aria-hidden', 'true');

          image.addEventListener('error', () => {
            preview.classList.add('ppi-bg-thumb-failed');
          });

          preview.append(image, fallback);

          const filename = node('span', item.name, 'ppi-bg-image-name');
          button.append(preview, filename);

          button.addEventListener('click', () => {
            startPageBackgroundFileId = Number(item.id);
            byId('ppi-start-page-bg-selected').textContent =
              'Ausgewählt: ' + item.name;
            closeStartPageBackground();
            updateStartPagePreview();
          });

          return button;
        }

        function renderVirtualBackground() {
          if (
            serial !== startPageBgRequestSerial ||
            startPageBgOverlay.hidden
          ) return;

          const width = gallery.clientWidth;

          if (width <= 0) return;

          const nextColumns = Math.max(
            1, Math.floor((width + gap) / (minColumnWidth + gap))
          );

          columns = nextColumns;

          const rows = Math.ceil(images.length / columns);
          const pitch = rowHeight + gap;

          // The gallery has its full virtual height, keeping the
          // scrollbar stable even though most tiles do not exist.
          gallery.style.height =
            Math.max(0, rows * pitch - gap) + 'px';

          const resultsRect = results.getBoundingClientRect();
          const galleryRect = gallery.getBoundingClientRect();

          const galleryTop =
            galleryRect.top - resultsRect.top + results.scrollTop;

          const firstVisiblePixel = Math.max(
            0, results.scrollTop - galleryTop
          );

          const lastVisiblePixel = Math.max(
            0,
            results.scrollTop + results.clientHeight - galleryTop
          );

          const firstRow = Math.max(
            0, Math.floor(firstVisiblePixel / pitch) - bufferRows
          );

          const lastRow = Math.min(
            rows,
            Math.ceil(lastVisiblePixel / pitch) + bufferRows
          );

          const firstIndex = Math.min(
            images.length, firstRow * columns
          );

          const lastIndex = Math.min(
            images.length, lastRow * columns
          );

          visibleFirst = Math.min(
            images.length,
            Math.floor(firstVisiblePixel / pitch) * columns
          );

          visibleLast = Math.min(
            images.length,
            Math.ceil(lastVisiblePixel / pitch) * columns
          );

          if (
            firstIndex === previousStart &&
            lastIndex === previousEnd &&
            columns === previousColumns
          ) {
            pumpThumbQueue();
            return;
          }

          const nextCards = new Map();
          const fragment = document.createDocumentFragment();

          for (let index = firstIndex; index < lastIndex; index++) {
            const card = visibleCards.get(index) ||
              makeBackgroundCard(images[index]);

            nextCards.set(index, card);
            fragment.append(card);
          }

          // Reuse overlapping cards so their images are not restarted
          // while scrolling by only a few pixels.
          // Immediately abort and release previews whose cards
          // are no longer in the virtual window.
          for (const index of [...thumbJobs.keys()]) {
            if (!nextCards.has(index)) discardThumb(index);
          }

          // New cards enter the queue without starting their
          // own image request.
          for (const [index, card] of nextCards) {
            if (!thumbJobs.has(index)) {
              thumbJobs.set(index, {
                index,
                item: images[index],
                image: card.querySelector('img'),
                state: 'queued',
                controller: null,
                objectUrl: null,
                disposed: false
              });
            }
          }

          windowGrid.replaceChildren(fragment);
          windowGrid.style.top = firstRow * pitch + 'px';

          visibleCards = nextCards;
          previousStart = firstIndex;
          previousEnd = lastIndex;
          previousColumns = columns;

          // Visible images first; buffer images only when
          // there is available request capacity.
          pumpThumbQueue();
        }

        function scheduleVirtualBackground() {
          if (frame) return;

          frame = requestAnimationFrame(() => {
            frame = 0;
            renderVirtualBackground();
          });
        }

        results.addEventListener(
          'scroll', scheduleVirtualBackground, {passive:true}
        );

        const resizeObserver =
          typeof ResizeObserver === 'function'
            ? new ResizeObserver(scheduleVirtualBackground)
            : null;

        resizeObserver?.observe(results);

        // Fallback for browsers without ResizeObserver, and
        // additional safety for viewport orientation changes.
        window.addEventListener(
          'resize', scheduleVirtualBackground
        );

        cleanupStartPageBgVirtual = () => {
          thumbQueueClosed = true;

          for (const index of [...thumbJobs.keys()]) {
            discardThumb(index);
          }

          if (frame) cancelAnimationFrame(frame);
          frame = 0;

          results.removeEventListener(
            'scroll', scheduleVirtualBackground
          );

          window.removeEventListener(
            'resize', scheduleVirtualBackground
          );

          resizeObserver?.disconnect();
          visibleCards.clear();
          cleanupStartPageBgVirtual = () => {};
        };

        scheduleVirtualBackground();
      }

      if (!items.length) {
        results.append(node('p', 'Keine Bilder in diesem Ordner.'));
      }

      if (result.truncated) {
        const warning = node(
          'p',
          'Die Dateiliste ist serverseitig begrenzt. ' +
          'Weitere Bilder findest du gegebenenfalls in einem Unterordner.',
          'ppi-bg-limit-warning'
        );
        results.append(warning);
      }
    } catch (error) {
      if (serial === startPageBgRequestSerial) results.replaceChildren(node('p','Bilder nicht verfügbar: '+error.message));
    }
  }
  byId('ppi-start-page-bg-browse').addEventListener('click',openStartPageBackground);
  byId('ppi-start-page-bg-up').addEventListener('click',()=>browseStartPageBackground(startPageBgFolderParentId));
  byId('ppi-start-page-bg-remove').addEventListener('click',()=>{
    startPageBackgroundFileId = 0;
    byId('ppi-start-page-bg-selected').textContent = 'Kein Bild ausgewählt';
    closeStartPageBackground();
    updateStartPagePreview();
  });
  function startPagePublicUrl(page) {
    if (!page?.publicToken) return '';
    const path = '/apps/photosphere_photos_integration/startpage/' + encodeURIComponent(page.publicToken);
    return new URL(window.OC?.generateUrl ? window.OC.generateUrl(path) : '/index.php'+path, location.origin).href;
  }
  function currentStartPageTourIds() {
    return [...byId('ppi-start-page-tours').querySelectorAll('input[type="checkbox"]:checked')]
      .map(el=>el.value);
  }
  /* PPI STARTPAGE PASSWORD FILTER V26.2
   * Same date-only rule as TourController::shareExpiryReached(): the first
   * instant of expiresOn in the share owner's timezone is already expired.
   * UI filtering is advisory; the server remains the access authority.
   */
  function ppiStartPageShareExpired(expiry, timeZone) {
    if (!expiry) return false;
    if (typeof expiry !== 'string' || !/^\d{4}-\d{2}-\d{2}$/.test(expiry)) return true;
    const parsed = new Date(expiry + 'T00:00:00Z');
    if (Number.isNaN(parsed.getTime()) || parsed.toISOString().slice(0,10) !== expiry) return true;
    try {
      const parts = new Intl.DateTimeFormat('en-US', {
        timeZone: timeZone || 'UTC', year: 'numeric', month: '2-digit', day: '2-digit'
      }).formatToParts(new Date());
      const part = name => parts.find(item => item.type === name)?.value || '';
      const today = part('year') + '-' + part('month') + '-' + part('day');
      return expiry <= today;
    } catch (error) {
      // Fail closed on an invalid timezone rather than showing a stale grant.
      return true;
    }
  }
  function refreshStartPageTourPasswordSelection() {
    const mode = byId('ppi-start-page-tour-password-mode').value;
    // PPI DYNAMIC STARTPAGE PASSWORD DESCRIPTION 2026-11-24
    const passwordDescriptions = {
      keep: 'Jede Tour behält ihren eigenen Passwortschutz. Geschützte Touren verlangen beim Öffnen ihr eigenes Tour-Passwort. Direkte Tour-Links bleiben unverändert geschützt.',
      all: 'Nach der Anmeldung an der passwortgeschützten Startseite können Besucher alle eingebundenen Touren ohne zusätzliche Tour-Passwörter öffnen. Direkte Tour-Links bleiben unabhängig geschützt.',
      selected: 'Nach der Anmeldung an der passwortgeschützten Startseite werden nur die unten angehakten Touren ohne eigenes Tour-Passwort geöffnet. In der Auswahlliste erscheinen ausschließlich passwortgeschützte Touren. Touren ohne Passwort sind bereits öffentlich zugänglich und müssen nicht zusätzlich freigeschaltet werden. Nicht ausgewählte geschützte Touren benötigen weiterhin ihr eigenes Passwort – sofern sie auf der Startseite angezeigt werden.'
    };
    byId('ppi-start-page-tour-password-description').textContent = passwordDescriptions[mode] || passwordDescriptions.keep;
    const selection = byId('ppi-start-page-tour-password-selection');
    selection.hidden = mode !== 'selected';
    const list = byId('ppi-start-page-tour-password-list');
    const hadRenderedChoices = !!list.querySelector('input[type="checkbox"]');
    const hadChoices = !!list.querySelector('input[type="checkbox"]');
    const previous = new Set([...list.querySelectorAll('input:checked')].map(el=>el.value));
    const stored = new Set(activeStartPage?.tourPasswordSelected || []);
    list.replaceChildren();
    for (const id of currentStartPageTourIds()) {
      const tour = tours.find(item => item.id === id);
      if (!tour) continue;
      // The selected link, NOT the main link, defines whether a tour is protected.
      const chosen = byId('ppi-start-page-tours').querySelector(
        '.ppi-startpage-tour-option[data-tour-id="'+CSS.escape(id)+'"] .ppi-startpage-link-select');
      const binding = chosen?.value || activeStartPage?.tourShareBindings?.[id] || 'main';
      const chosenLink = binding === 'main' ? null : (tour.shareLinks || []).find(l=>('share:'+l.id)===binding);
      const protectedLink = binding === 'main' ? !!tour.sharePasswordProtected : !!chosenLink?.passwordProtected;
      const linkActive = binding === 'main'
        ? !!tour.publicToken
        : !!chosenLink && !!chosenLink.token && !chosenLink.disabled;
      const linkExpiry = binding === 'main' ? (tour.shareExpiresOn || '') : (chosenLink?.expiresOn || '');
      if (!protectedLink || !linkActive || ppiStartPageShareExpired(linkExpiry, tour.shareExpiryTimezone)) continue;
      const row = node('label',undefined,'ppi-startpage-tour-password-choice');
      const input = document.createElement('input');
      input.type='checkbox'; input.value=id;
      input.checked = hadRenderedChoices ? previous.has(id) : stored.has(id);
      // Kompaktes Layout unabhängig von allgemeinen Formularregeln.
      row.style.setProperty('display', 'flex', 'important');
      row.style.setProperty('flex-direction', 'row', 'important');
      row.style.setProperty('align-items', 'center', 'important');
      row.style.setProperty('justify-content', 'flex-start', 'important');
      row.style.setProperty('gap', '12px', 'important');
      row.style.setProperty('padding', '10px 12px', 'important');
      row.style.setProperty('margin', '3px 0', 'important');
      row.style.setProperty('width', '100%', 'important');
      row.style.setProperty('box-sizing', 'border-box', 'important');
      row.style.setProperty('border-radius', '8px', 'important');
      row.style.setProperty('cursor', 'pointer', 'important');

      input.style.setProperty('width', '18px', 'important');
      input.style.setProperty('min-width', '18px', 'important');
      input.style.setProperty('max-width', '18px', 'important');
      input.style.setProperty('height', '18px', 'important');
      input.style.setProperty('min-height', '18px', 'important');
      input.style.setProperty('flex', '0 0 18px', 'important');
      input.style.setProperty('margin', '0', 'important');
      input.style.setProperty('padding', '0', 'important');

      const name = node('span',tour.name);
      name.style.setProperty('flex', '1 1 auto', 'important');
      name.style.setProperty('min-width', '0', 'important');
      name.style.setProperty('overflow-wrap', 'anywhere', 'important');

      const updateHighlight = () => {
        row.style.setProperty(
          'background',
          input.checked ? 'rgba(35,115,170,.08)' : 'transparent',
          'important'
        );
      };

      input.addEventListener('change', updateHighlight);
      row.append(input,name);
      updateHighlight();
      list.append(row);
    }
    if (!list.children.length) list.append(node('p',
      currentStartPageTourIds().length
        ? 'Keine passwortgeschützten Touren vorhanden. Touren ohne Passwort benötigen keine zusätzliche Freischaltung.'
        : 'Bitte zuerst im Reiter „Touren wählen“ mindestens eine Tour auswählen.'));
    const protectedPage = !!activeStartPage?.passwordProtected || !!byId('ppi-start-page-share-password').value;
    byId('ppi-start-page-tour-password-notice').textContent = mode !== 'keep' && !protectedPage
      ? 'Vor dem Aktivieren muss ein Startseiten-Passwort gesetzt werden.' : '';
  }
  byId('ppi-start-page-tour-password-mode').addEventListener('change',refreshStartPageTourPasswordSelection);
  byId('ppi-start-page-share-password').addEventListener('input',refreshStartPageTourPasswordSelection);
  byId('ppi-start-page-tours').addEventListener('change',refreshStartPageTourPasswordSelection);
  /* PPI STARTPAGE SELECTION AUTOSAVE 2026-11-24 */
  // Auto-save only one setting, with the *stored* expiry. Never submit password
  // input or an unsaved expiry change while toggling tour checkboxes.
  // The Tour-Passwortregel and selected-tour checkboxes share the same top status.
  // Preserve the existing code paths by forwarding their status text; no extra node.
  const startPageSelectionMessage = {
    set textContent(message) { ppiShareAutosaveStatus(message); }
  };
  const oldSelectionMessage = byId('ppi-startpage-selection-save-status');
  if (oldSelectionMessage) oldSelectionMessage.remove();
  let selectionAutoSaveQueued = false;
  let selectionAutoSavePromise = null;
  const selectedTourIdsNow = () => [...byId('ppi-start-page-tour-password-list')
    .querySelectorAll('input[type="checkbox"]:checked')].map(el => el.value);

  async function flushStartPageSelection() {
    if (selectionAutoSavePromise) return selectionAutoSavePromise;
    selectionAutoSavePromise = (async () => {
      while (selectionAutoSaveQueued) {
        selectionAutoSaveQueued = false;
        const page = activeStartPage;
        if (!page?.publicToken || !page.passwordProtected) return;
        const mode = byId('ppi-start-page-tour-password-mode').value;
        if (!['keep','all','selected'].includes(mode)) return;
        // Do not accidentally save/ignore an unfinished password change.
        if (byId('ppi-start-page-share-password').value) {
          startPageSelectionMessage.textContent = 'Bitte neues Passwort zuerst über „Passwort setzen / ändern“ speichern.';
          return;
        }
        const pageId = page.id;
        const selectedIds = mode === 'selected' ? selectedTourIdsNow() : [];
        startPageSelectionMessage.textContent = 'Speichere Tour-Auswahl …';
        try {
          const result = await request(startPagesApi + '/' + encodeURIComponent(pageId) + '/share','POST',{
            enabled:'1',
            // Existing server endpoint resets expiry when missing; preserve its stored value.
            expiresOn:page.shareExpiresOn || '',
            tourPasswordMode:mode,
            tourPasswordSelected:JSON.stringify(selectedIds)
          });
          if (!activeStartPage || activeStartPage.id !== pageId) return;
          // Keep all other in-progress form fields untouched.
          activeStartPage.tourPasswordMode = result.page?.tourPasswordMode || mode;
          activeStartPage.tourPasswordSelected = [...(result.page?.tourPasswordSelected || selectedIds)];
          if (!selectionAutoSaveQueued) {
            startPageSelectionMessage.textContent = 'Tour-Auswahl gespeichert ✓';
          }
        } catch (error) {
          if (activeStartPage?.id === pageId) {
            startPageSelectionMessage.textContent = 'Nicht gespeichert: ' + error.message +
              ' – bitte erneut auswählen oder oben speichern.';
            notify('Tour-Auswahl konnte nicht automatisch gespeichert werden: '+error.message,true);
          }
          selectionAutoSaveQueued = false;
          return;
        }
      }
    })();
    try { await selectionAutoSavePromise; }
    finally { selectionAutoSavePromise = null; }
  }
  byId('ppi-start-page-tour-password-list').addEventListener('change',event => {
    if (!event.target.matches('input[type="checkbox"]')) return;
    if (!activeStartPage?.publicToken || !activeStartPage.passwordProtected) {
      startPageSelectionMessage.textContent =
        'Bitte zuerst einen aktiven Freigabelink mit Startseiten-Passwort erstellen.';
      return;
    }
    selectionAutoSaveQueued = true;
    void flushStartPageSelection();
  });
  /* PPI STARTPAGE AUTOSAVE INITIAL-MODE FIX 2026-11-24 */
  byId('ppi-start-page-tour-password-mode').addEventListener('change', () => {
    if (!activeStartPage?.publicToken || !activeStartPage.passwordProtected) {
      startPageSelectionMessage.textContent =
        'Bitte zuerst einen aktiven Freigabelink mit Startseiten-Passwort erstellen.';
      return;
    }
    selectionAutoSaveQueued = true;
    void flushStartPageSelection();
  });

  function refreshStartPageShareControls(page) {
    refreshStartPageExtraLinks(page);
    // PPI PROTECTED TOUR TILE VISIBILITY 2026-11-24
    byId('ppi-start-page-show-locked-tours').checked = page?.showPasswordProtectedTours !== false;
    byId('ppi-start-page-show-locked-status').textContent = '';
    byId('ppi-start-page-show-locked-status').hidden = true;
    // Shared status remains visible until the next save or page change.
    const shared = !!page?.publicToken;
    byId('ppi-start-page-share-expiry').value = page?.shareExpiresOn || '';
    byId('ppi-start-page-share-expiry').min = earliestShareExpiry(page);
    byId('ppi-startpage-extra-expiry').min = earliestShareExpiry(page);
    byId('ppi-start-page-tour-password-mode').value = ['keep','all','selected'].includes(page?.tourPasswordMode) ? page.tourPasswordMode : 'keep';
    byId('ppi-start-page-tour-password-list').replaceChildren();
    refreshStartPageTourPasswordSelection();
    byId('ppi-start-page-share-password').value = '';
    byId('ppi-start-page-share-status').textContent = shared
      ? (shareExpiredOn(page.shareExpiresOn, page) ? 'Abgelaufen' :
        (page.passwordProtected ? 'Link aktiv · Passwortgeschützt' : 'Link aktiv · Ohne Passwort'))
      : 'Kein aktiver Freigabelink';
    byId('ppi-start-page-share-url').value = startPagePublicUrl(page);
    byId('ppi-start-page-share-enable').textContent = shared ? 'Freigabeeinstellungen speichern' : 'Freigabelink erstellen';
    byId('ppi-start-page-share-disable').hidden = !shared || shareExpiredOn(page?.shareExpiresOn, page);
    byId('ppi-start-page-share-remove-password').hidden = !shared || !page.passwordProtected;
    byId('ppi-start-page-share-copy').disabled = !shared;
    byId('ppi-start-page-share-open').disabled = !shared;
  }
  // PPI PROTECTED TOUR TILE VISIBILITY 2026-11-24
  let protectedVisibilitySaving = false;
  byId('ppi-start-page-show-locked-tours').addEventListener('change', async () => {
    const input = byId('ppi-start-page-show-locked-tours');
    // Redirect visibility autosave to the same top status (no local message).
    const status = { set textContent(message) { ppiShareAutosaveStatus(message); } };
    if (protectedVisibilitySaving) return;
    const page = activeStartPage;
    if (!page?.publicToken) {
      status.textContent = 'Diese Einstellung wird beim Erstellen des Freigabelinks übernommen.';
      return;
    }
    protectedVisibilitySaving = true;
    input.disabled = true;
    status.textContent = 'Speichere …';
    const desired = input.checked;
    try {
      // Do not race an in-flight selection save; preserve existing expiry on the server.
      if (typeof selectionAutoSavePromise !== 'undefined' && selectionAutoSavePromise) {
        await selectionAutoSavePromise;
      }
      const result = await request(startPagesApi + '/' + encodeURIComponent(page.id) + '/share','POST',{
        enabled:'1',expiresOn:page.shareExpiresOn || '',
        showPasswordProtectedTours:desired ? '1' : '0'
      });
      if (activeStartPage?.id === page.id) {
        activeStartPage.showPasswordProtectedTours = result.page?.showPasswordProtectedTours !== false;
        input.checked = activeStartPage.showPasswordProtectedTours;
        status.textContent = 'Gespeichert ✓';
      }
    } catch(e) {
      if (activeStartPage?.id === page.id) {
        input.checked = page.showPasswordProtectedTours !== false;
        status.textContent = 'Nicht gespeichert: ' + e.message;
        notify('Sichtbarkeit konnte nicht gespeichert werden: ' + e.message, true);
      }
    } finally {
      protectedVisibilitySaving = false;
      input.disabled = false;
    }
  });
  byId('ppi-start-page-share-enable').addEventListener('click', async () => {
    if (selectionAutoSavePromise) await selectionAutoSavePromise;
    if (!activeStartPage) return;
    try {
      const result = await request(startPagesApi + '/' + encodeURIComponent(activeStartPage.id) + '/share','POST',{
        enabled:'1',
        expiresOn:byId('ppi-start-page-share-expiry').value,
        showPasswordProtectedTours:byId('ppi-start-page-show-locked-tours').checked ? '1' : '0',
        password:byId('ppi-start-page-share-password').value,
        tourPasswordMode:byId('ppi-start-page-tour-password-mode').value,
        tourPasswordSelected:JSON.stringify([...byId('ppi-start-page-tour-password-list').querySelectorAll('input:checked')].map(el=>el.value))
      });
      activeStartPage = {...activeStartPage,...result.page};
      refreshStartPageShareControls(activeStartPage);
      await refreshStartPages();
      notify('Freigabelink und Tour-Passwortregel gespeichert.');
    } catch(e) { notify('Freigabe konnte nicht gespeichert werden: '+e.message,true); }
  });
  byId('ppi-start-page-share-password-apply').addEventListener('click', () => {
    const password = byId('ppi-start-page-share-password');
    if (!password.value) {
      password.focus();
      notify('Bitte zuerst ein neues Startseiten-Passwort eingeben.', true);
      return;
    }
    // Uses the existing server-side Nextcloud policy and share-save handler.
    byId('ppi-start-page-share-enable').click();
  });
  byId('ppi-start-page-share-remove-password').addEventListener('click', async () => {
    if (selectionAutoSavePromise) await selectionAutoSavePromise;
    if (!activeStartPage || !confirm('Startseiten-Passwort entfernen? Jeder mit dem Link kann dann die Startseite öffnen.')) return;
    try {
      const result = await request(startPagesApi + '/' + encodeURIComponent(activeStartPage.id) + '/share','POST',{
        enabled:'1',expiresOn:byId('ppi-start-page-share-expiry').value,passwordAction:'remove',tourPasswordMode:'keep',tourPasswordSelected:'[]'
      });
      activeStartPage = {...activeStartPage,...result.page};
      refreshStartPageShareControls(activeStartPage);
      await refreshStartPages();
      notify('Startseiten-Passwort entfernt.');
    } catch(e) { notify(e.message,true); }
  });
  byId('ppi-start-page-share-disable').addEventListener('click', async () => {
    if (selectionAutoSavePromise) await selectionAutoSavePromise;
    if (!activeStartPage || !confirm('Startseiten-Link deaktivieren? Der bisherige Link wird sofort ungültig.')) return;
    try {
      const result = await request(startPagesApi + '/' + encodeURIComponent(activeStartPage.id) + '/share','POST',{enabled:'0'});
      // Die Serverantwort ist der vollständige aktuelle Zustand.
      // Nicht zusammenführen, da entfernte Tokens sonst erhalten bleiben.
      activeStartPage = {...result.page};
      refreshStartPageShareControls(activeStartPage);
      await refreshStartPages();
      notify('Startseiten-Link deaktiviert.');
    } catch(e) { notify(e.message,true); }
  });
  byId('ppi-start-page-share-copy').addEventListener('click', async () => {
    const url = byId('ppi-start-page-share-url').value;
    if (!url) return;
    try { await navigator.clipboard.writeText(url); notify('Startseiten-Link kopiert.'); }
    catch { byId('ppi-start-page-share-url').select(); notify('Link markieren und kopieren.'); }
  });
  byId('ppi-start-page-share-open').addEventListener('click',()=>{
    const url = byId('ppi-start-page-share-url').value;
    if (url) window.open(url,'_blank','noopener,noreferrer');
  });

  /* PPI STARTPAGE MULTISHARE V1 2026-11-24 */
  const extraLinkUrl = token => startPagePublicUrl({publicToken:token});
  const extraLinkApi = (pageId,linkId) => startPagesApi + '/' + encodeURIComponent(pageId) +
    '/share/links' + (linkId ? '/' + encodeURIComponent(linkId) : '');
  const extraStatus = byId('ppi-startpage-extra-status');
  /* PPI STARTPAGE EXTRA LINKS TOUR DESIGN V1 2026-11-24 */
  function refreshStartPageExtraLinks(page) {
    const list = byId('ppi-startpage-extra-list');
    const expandedLinkIds = new Set([...list.querySelectorAll('details[data-link-id][open]')].map(el=>el.dataset.linkId));
    list.replaceChildren();
    byId('ppi-start-page-main-rotate').hidden = !page?.publicToken;
    for (const link of page?.shareLinks || []) {
      const card = node('details', undefined, 'ppi-extra-entry ppi-startpage-extra-entry ppi-startpage-share-accordion');
      card.dataset.linkId = link.id;
      card.open = expandedLinkIds.has(String(link.id));
      const expired = shareExpiredOn(link.expiresOn, page);
      const state = expired ? 'Abgelaufen' : link.disabled ? 'Deaktiviert' :
        link.passwordProtected ? 'Mit Passwort' : 'Ohne Passwort';
      const heading = node('summary', undefined, 'ppi-startpage-share-accordion-heading');
      // PPI STARTPAGE EXTRA AUTOSAVE V26.3.4: status in header, before link status.
      const headerAutoStatus=node('span','Gespeichert ✓','ppi-startpage-extra-autosave');
      headerAutoStatus.setAttribute('role','status');
      headerAutoStatus.setAttribute('aria-live','polite');
      heading.append(node('strong', link.name || 'Freigabelink'),
        headerAutoStatus,
        node('span', 'Link ' + String((page?.shareLinks || []).indexOf(link)+2) + ' · ' + state +
          (link.expiresOn ? ' · Ablauf ' + link.expiresOn : ''), 'ppi-startpage-share-accordion-state'));
      card.append(heading);

      const url = node('input');
      url.type = 'text';
      url.readOnly = true;
      url.value = extraLinkUrl(link.token);
      url.setAttribute('aria-label', 'Freigabelink ' + (link.name || ''));
      const urlRow = node('div', undefined, 'ppi-extra-link');
      const copy = node('button', 'Kopieren');
      copy.type = 'button';
      copy.addEventListener('click', async () => {
        try {
          await navigator.clipboard.writeText(url.value);
          notify('Link kopiert.');
        } catch (_) {
          url.select();
          notify('Link markieren und kopieren.');
        }
      });
      const open = node('button', 'Öffnen');
      open.type = 'button';
      open.addEventListener('click', () => window.open(url.value, '_blank', 'noopener,noreferrer'));
      urlRow.append(url, copy, open);
      card.append(urlRow);

      const fields = node('div', undefined, 'ppi-extra-fields');
      const nameLabel = node('label', 'Bezeichnung');
      const name = node('input');
      name.type = 'text'; name.maxLength = 60; name.value = link.name || '';
      nameLabel.append(name);
      const dateLabel = node('label', 'Ablaufdatum (00:00 Uhr)');
      const expiry = node('input');
      expiry.type = 'date'; expiry.value = link.expiresOn || ''; expiry.min = earliestShareExpiry(page);
      dateLabel.append(expiry);
      const passwordFields = node('div', undefined, 'ppi-extra-fields');
      const passwordLabel = node('label', 'Eigenes Passwort');
      const password = node('input');
      password.type = 'password';
      password.maxLength = 128;
      password.autocomplete = 'new-password';
      password.placeholder = 'Neues Passwort';
      passwordLabel.append(password);
      passwordFields.append(passwordLabel);
      const actions = node('div', undefined, 'ppi-startpage-extra-actions');
      const status = node('small');
      status.setAttribute('role', 'status');
      status.setAttribute('aria-live', 'polite');

      const addAction = (caption, action, parent) => {
        const button = node('button', caption);
        button.type = 'button';
        button.addEventListener('click', async () => {
          const pageId = page?.id;
          if (!activeStartPage || String(activeStartPage.id) !== String(pageId)) return;
          if ((action === 'revoke' || action === 'rotate' || action === 'removePassword') &&
              !confirm(action === 'revoke' ? 'Link endgültig widerrufen?' :
                action === 'rotate' ? 'Token erneuern? Der bisherige Link wird ungültig.' :
                'Passwort entfernen?')) return;
          const payload = {action};
          if (action === 'settings') {
            payload.name = name.value;
            payload.expiresOn = expiry.value;
          }
          if (action === 'password') {
            if (!password.value) {
              status.textContent = 'Bitte ein neues Passwort eingeben.';
              password.focus({preventScroll:true});
              return;
            }
            payload.password = password.value;
          }
          button.disabled = true;
          status.textContent = 'Speichere …';
          try {
            const result = await request(extraLinkApi(pageId, link.id), 'POST', payload);
            if (String(activeStartPage?.id) !== String(pageId)) return;
            activeStartPage = {...activeStartPage, ...result.page};
            refreshStartPageExtraLinks(activeStartPage);
            await refreshStartPages();
            notify('Freigabelink aktualisiert.');
          } catch (error) {
            status.textContent = 'Nicht gespeichert: ' + error.message;
            notify(error.message, true);
          } finally {
            button.disabled = false;
          }
        });
        parent.append(button);
      };
      addAction('Änderungen speichern', 'settings', fields);
      fields.prepend(nameLabel, dateLabel);
      card.append(fields);
      addAction(link.passwordProtected ? 'Passwort ändern' : 'Passwort setzen', 'password', passwordFields);
      if (link.passwordProtected) addAction('Passwort entfernen', 'removePassword', passwordFields);
      card.append(passwordFields);
      // PPI STARTPAGE PER-LINK POLICY V26.3: every extra startpage link has its own policy.
      const policy = node('fieldset',undefined,'ppi-startpage-extra-policy');
      const legend = node('legend','Passwortschutz eingebundener Touren · nur dieser Link');
      const modeLabel = node('label','Tour-Passwortregel');
      const policyMode = document.createElement('select');
      for (const [value,caption] of [
        ['keep','Passwörter beibehalten'],['all','Alle Touren freischalten'],
        ['selected','Touren einzeln auswählen']]) {
        const opt=document.createElement('option');opt.value=value;opt.textContent=caption;policyMode.append(opt);
      }
      policyMode.value=['keep','all','selected'].includes(link.tourPasswordMode)?link.tourPasswordMode:'keep';
      modeLabel.append(policyMode);
      const visibleLabel=node('label',undefined,'ppi-startpage-extra-visible');
      const visibleInput=document.createElement('input');visibleInput.type='checkbox';
      visibleInput.checked=link.showPasswordProtectedTours!==false;
      visibleLabel.append(visibleInput,node('span','Passwortgeschützte Touren anzeigen'));
      const choices=node('div',undefined,'ppi-startpage-extra-policy-choices');
      const selected=new Set(link.tourPasswordSelected||[]);
      for(const id of currentStartPageTourIds()) {
        const tour=tours.find(t=>t.id===id);
        if(!tour)continue;
        const binding=byId('ppi-start-page-tours').querySelector(
          '.ppi-startpage-tour-option[data-tour-id="'+CSS.escape(id)+'"] .ppi-startpage-link-select')?.value
          ||activeStartPage?.tourShareBindings?.[id]||'main';
        const chosenLink=binding==='main'?null:(tour.shareLinks||[]).find(l=>('share:'+l.id)===binding);
        const protectedLink=binding==='main'?!!tour.sharePasswordProtected:!!chosenLink?.passwordProtected;
        const active=binding==='main'?!!tour.publicToken:!!chosenLink?.token&&!chosenLink.disabled;
        const expiry=binding==='main'?tour.shareExpiresOn:chosenLink?.expiresOn;
        if(!protectedLink||!active||ppiStartPageShareExpired(expiry||'',tour.shareExpiryTimezone))continue;
        const label=node('label',undefined,'ppi-startpage-extra-policy-choice');
        // Force a horizontal label even with older Nextcloud global form styles.
        label.style.setProperty('display','flex','important');
        label.style.setProperty('flex-direction','row','important');
        label.style.setProperty('align-items','center','important');
        label.style.setProperty('justify-content','flex-start','important');
        label.style.setProperty('gap','12px','important');
        label.style.setProperty('width','100%','important');
        const input=document.createElement('input');input.type='checkbox';input.value=id;
        input.style.setProperty('width','18px','important');
        input.style.setProperty('height','18px','important');
        input.style.setProperty('flex','0 0 18px','important');
        input.style.setProperty('margin','0','important');
        input.checked=selected.has(id);
        label.append(input,node('span',tour.name));choices.append(label);
      }
      if(!choices.children.length)choices.append(node('p','Keine gültigen passwortgeschützten Tourlinks ausgewählt.'));
      const policyInfo=node('p',undefined,'ppi-startpage-extra-policy-info');
      const policyStatus=node('small',undefined,'ppi-startpage-extra-policy-status');
      const renderPolicy=()=>{
        choices.hidden=policyMode.value!=='selected';
        policyInfo.textContent = policyMode.value==='keep'
          ? 'Die ausgewählten Tourlinks behalten ihre eigenen Passwörter. Der Startseitenlink ersetzt keine Tour-Passwörter.'
          : policyMode.value==='all'
            ? 'Nach Eingabe des Passworts für diesen Startseitenlink sind alle eingebundenen, gültigen Tourlinks ohne zusätzliches Tour-Passwort zugänglich. Direkte Tourlinks bleiben geschützt.'
            : 'Nach Eingabe des Passworts für diesen Startseitenlink werden nur die hier ausgewählten, gültigen Tourlinks ohne eigenes Tour-Passwort geöffnet. Andere geschützte Tourlinks bleiben gesperrt.';
        policyStatus.textContent=policyMode.value!=='keep'&&!link.passwordProtected
          ? 'Für diese Freischaltregel zuerst ein Passwort für diesen Startseitenlink setzen.' : '';
      };
      policyMode.addEventListener('change',renderPolicy);
      renderPolicy();
      // PPI STARTPAGE EXTRA AUTOSAVE V26.3.4
      // Only save policy fields; unfinished passwords, expiry and link name are NEVER sent.
      // Do not rebuild the link card on successful save (keeps focus and unsaved input).
      const visibilitySection=node('section',undefined,'ppi-startpage-extra-visibility-section');
      visibilitySection.append(node('strong','Sichtbarkeit geschützter Touren'),visibleLabel);
      const visibilityNote=node('p','Aus: Noch gesperrte Touren werden auf diesem Startseitenlink ausgeblendet. Freigeschaltete Touren bleiben sichtbar.','ppi-startpage-extra-visibility-help');
      visibilitySection.append(visibilityNote);
      let policyAutoTimer=null,policyAutoBusy=false;
      const currentPolicy=()=>({
        action:'tourPolicy',tourPasswordMode:policyMode.value,
        tourPasswordSelected:JSON.stringify([...choices.querySelectorAll('input:checked')].map(e=>e.value)),
        showPasswordProtectedTours:visibleInput.checked?'1':'0'
      });
      let savedPolicySignature=JSON.stringify({
        action:'tourPolicy',tourPasswordMode:policyMode.value,
        tourPasswordSelected:JSON.stringify([...selected]),
        showPasswordProtectedTours:visibleInput.checked?'1':'0'
      });
      // The persisted selected IDs may include old/invalid IDs, but those are not
      // present in the filtered choices; normalize only after a real user edit.
      const savePolicyNow=async()=>{
        if(policyAutoBusy||!card.isConnected)return;
        policyAutoBusy=true;
        try {
          while(card.isConnected && activeStartPage?.id===page.id){
            const payload=currentPolicy();
            const signature=JSON.stringify(payload);
            if(signature===savedPolicySignature)break;
            if(policyMode.value!=='keep'&&!link.passwordProtected){
              headerAutoStatus.textContent='Passwort erforderlich';
              policyStatus.textContent='Für diese Freischaltregel zuerst ein Passwort für diesen Startseitenlink setzen.';
              break;
            }
            headerAutoStatus.textContent='Speichern …';
            policyStatus.textContent='';
            try {
              const result=await request(extraLinkApi(page.id,link.id),'POST',payload);
              if(!card.isConnected||activeStartPage?.id!==page.id)break;
              activeStartPage={...activeStartPage,...result.page};
              savedPolicySignature=signature;
              headerAutoStatus.textContent='Gespeichert ✓';
            }catch(error){
              headerAutoStatus.textContent='Speichern fehlgeschlagen';
              policyStatus.textContent='Nicht gespeichert: '+error.message;
              // Do not retry failed saves in a tight loop.
              break;
            }
          }
        }finally{policyAutoBusy=false;}
      };
      const queuePolicySave=()=>{
        if(policyAutoTimer!==null)clearTimeout(policyAutoTimer);
        headerAutoStatus.textContent='Ungespeichert …';
        policyAutoTimer=setTimeout(()=>{
          policyAutoTimer=null;
          void savePolicyNow();
        },450);
      };
      policyMode.addEventListener('change',queuePolicySave);
      choices.addEventListener('change',queuePolicySave);
      visibleInput.addEventListener('change',queuePolicySave);
      policy.append(legend,modeLabel,policyInfo,choices,visibilitySection,policyStatus);
      card.append(policy);
      if (!expired) addAction(link.disabled ? 'Link aktivieren' : 'Link deaktivieren', link.disabled ? 'enable' : 'disable', actions);
      addAction('Diesen Link widerrufen', 'revoke', actions);
      // Die Startseiten können ihre einzelnen Link-Tokens zusätzlich erneuern.
      addAction('Token erneuern', 'rotate', actions);
      card.append(actions, status);
      list.append(card);
    }
    if (!list.children.length) list.append(node('p', 'Noch keine zusätzlichen Freigabelinks.'));
  }
  byId('ppi-startpage-extra-create').addEventListener('click',async()=>{
    const page=activeStartPage;if(!page)return;
    const btn=byId('ppi-startpage-extra-create');btn.disabled=true;extraStatus.textContent='Erstelle Link …';
    try{
      const result=await request(extraLinkApi(page.id),'POST',{
        name:byId('ppi-startpage-extra-name').value,
        expiresOn:byId('ppi-startpage-extra-expiry').value,
        password:byId('ppi-startpage-extra-password').value
      });
      activeStartPage={...activeStartPage,...result.page};
      byId('ppi-startpage-extra-name').value='';byId('ppi-startpage-extra-expiry').value='';
      byId('ppi-startpage-extra-password').value='';
      refreshStartPageExtraLinks(activeStartPage);await refreshStartPages();
      extraStatus.textContent='Zusätzlicher Link erstellt ✓';
    }catch(e){extraStatus.textContent='Nicht erstellt: '+e.message;notify(e.message,true);}
    finally{btn.disabled=false;}
  });
  byId('ppi-start-page-main-rotate').addEventListener('click',async()=>{
    if(!activeStartPage?.publicToken || !confirm('Hauptlink-Token erneuern? Der bisherige Link wird sofort ungültig.'))return;
    const btn=byId('ppi-start-page-main-rotate');btn.disabled=true;
    try{
      const result=await request(startPagesApi+'/'+encodeURIComponent(activeStartPage.id)+'/share/rotate','POST',{});
      activeStartPage={...activeStartPage,...result.page};
      refreshStartPageShareControls(activeStartPage);await refreshStartPages();
      notify('Neuer Hauptlink erstellt. Alter Link ist widerrufen.');
    }catch(e){notify('Token konnte nicht erneuert werden: '+e.message,true);}
    finally{btn.disabled=false;}
  });

  const orderedTourChoices = byId('ppi-start-page-tours');
  let draggingStartPageTour = null;

  // STARTPAGE GRID DROP FIX
  function startPageDropBefore(event, target) {
    const rect = target.getBoundingClientRect();
    const origin = draggingStartPageTour.getBoundingClientRect();

    // Gleiche Grid-Zeile: horizontale Reihenfolge
    if (Math.abs(rect.top - origin.top) < 20) {
      return origin.left > rect.left;
    }

    // Unterschiedliche Grid-Zeilen: vertikale Position
    return event.clientY < rect.top + rect.height / 2;
  }

  function updateStartPageTourMoveButtons() {
    const rows = [...orderedTourChoices.querySelectorAll('.ppi-startpage-tour-option')];
    rows.forEach((row,index) => {
      const buttons = row.querySelectorAll('.ppi-startpage-tour-move button');
      if (buttons.length === 2) {
        buttons[0].disabled = index === 0;
        buttons[1].disabled = index === rows.length-1;
      }
    });
  }
  function tourOrderChanged() {
    updateStartPageTourMoveButtons();
    updateStartPagePreview();
  }
  orderedTourChoices.addEventListener('click',event => {
    const button = event.target.closest('.ppi-startpage-tour-move button');
    if (!button) return;
    event.preventDefault();
    event.stopPropagation();
    const row = button.closest('.ppi-startpage-tour-option');
    if (!row) return;
    const buttons = row.querySelectorAll('.ppi-startpage-tour-move button');
    const isUp = button === buttons[0];
    const target = isUp ? row.previousElementSibling : row.nextElementSibling;
    if (!target) return;
    if (isUp) orderedTourChoices.insertBefore(row,target);
    else orderedTourChoices.insertBefore(target,row);
    tourOrderChanged();
    button.focus();
  });
  orderedTourChoices.addEventListener('dragstart',event => {
    const row = event.target.closest('.ppi-startpage-tour-option');
    if (!row || event.target.closest('input,button')) {
      event.preventDefault();return;
    }
    draggingStartPageTour = row;
    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('text/plain',row.dataset.tourId);
    row.classList.add('ppi-tour-dragging');
  });
  orderedTourChoices.addEventListener('dragover',event => {
    if (!draggingStartPageTour) return;
    const row = event.target.closest('.ppi-startpage-tour-option');
    if (!row || row === draggingStartPageTour) return;
    event.preventDefault();
    event.dataTransfer.dropEffect='move';
    orderedTourChoices.querySelectorAll('.ppi-startpage-tour-option').forEach(el => {
      el.classList.remove('ppi-tour-drop-before','ppi-tour-drop-after');
    });
    const before = startPageDropBefore(event,row);
    row.classList.add(before ? 'ppi-tour-drop-before' : 'ppi-tour-drop-after');
  });
  orderedTourChoices.addEventListener('drop',event => {
    const row = event.target.closest('.ppi-startpage-tour-option');
    if (!draggingStartPageTour || !row) return;
    event.preventDefault();
    if (row !== draggingStartPageTour) {
      const before = startPageDropBefore(event,row);
      orderedTourChoices.insertBefore(draggingStartPageTour,before ? row : row.nextSibling);
      tourOrderChanged();
    }
    orderedTourChoices.querySelectorAll('.ppi-startpage-tour-option').forEach(el => {
      el.classList.remove('ppi-tour-dragging','ppi-tour-drop-before','ppi-tour-drop-after');
    });
    draggingStartPageTour=null;
  });
  orderedTourChoices.addEventListener('dragend',() => {
    orderedTourChoices.querySelectorAll('.ppi-startpage-tour-option').forEach(el => {
      el.classList.remove('ppi-tour-dragging','ppi-tour-drop-before','ppi-tour-drop-after');
    });
    draggingStartPageTour=null;
  });


  /* PPI STARTPAGE TOUR QUICK ACTIONS V1 */

  function ppiStartPageOpenTourEditor(tour) {
    const url = new URL(window.location.href);

    url.searchParams.set('ppiEditTour', String(tour.id));
    url.hash = '';

    window.open(url.href, '_blank', 'noopener,noreferrer');
  }

  // Open the requested tour only from the authenticated user's tour list.
  // Never grant access based on a URL parameter alone.
  const ppiDirectEditId =
    new URLSearchParams(location.search).get('ppiEditTour');

  if (ppiDirectEditId) {
    let attempts = 0;

    const directEditTimer = setInterval(() => {
      attempts++;

      const tour = Array.isArray(tours)
        ? tours.find(item => String(item.id) === ppiDirectEditId)
        : null;

      if (tour) {
        clearInterval(directEditTimer);

        const url = new URL(location.href);
        url.searchParams.delete('ppiEditTour');
        history.replaceState(history.state, '', url.href);

        openTour(tour, 'edit').catch(error =>
          notify(error.message, true)
        );
      } else if (attempts >= 100) {
        clearInterval(directEditTimer);
        notify('Tour konnte nicht geöffnet werden.', true);
      }
    }, 100);

    window.addEventListener(
      'pagehide',
      ()=>clearInterval(directEditTimer),
      {once:true}
    );
  }


  function showStartPageEditor(page) {
    activeStartPage = clone(page);
    refreshStartPageShareControls(page);
    byId('ppi-start-page-name').value = page.name || '';
    byId('ppi-start-page-headline').value = page.headline || '';
    byId('ppi-start-page-description').value = page.description || '';
    const savedLayout = ['hero','split','gallery'].includes(page.layout) ? page.layout : 'hero';
    byId('ppi-start-page-layout').value = savedLayout;
    for (const button of layoutModeButtons) {
      button.setAttribute('aria-pressed',String(button.dataset.startpageLayout === savedLayout));
    }
    byId('ppi-start-page-heading-color').value = /^#[a-f\d]{6}$/i.test(page.headingColor || '') ? page.headingColor : '#ffffff';
    byId('ppi-start-page-description-color').value = /^#[a-f\d]{6}$/i.test(page.descriptionColor || '') ? page.descriptionColor : '#ffffff';
    const effect = ['subtle','glass','glossy'].includes(page.designEffect) ? page.designEffect : 'subtle';
    byId('ppi-start-page-effect').value = effect;
    for (const button of effectButtons) button.setAttribute('aria-pressed',String(button.dataset.startpageEffect === effect));
    byId('ppi-start-page-background-color').value = /^#[a-f\d]{6}$/i.test(page.backgroundColor || '') ? page.backgroundColor : '#000000';
    byId('ppi-start-page-header-color').value = /^#[a-f\d]{6}$/i.test(page.headerBackgroundColor || '') ? page.headerBackgroundColor : byId('ppi-start-page-background-color').value;
    const savedColumns = ['auto','2','3','4','5'].includes(page.tileColumns) ? page.tileColumns : 'auto';
    byId('ppi-start-page-tile-columns').value = savedColumns;
    for (const button of layoutPresetButtons) button.setAttribute('aria-pressed', String(button.dataset.columns === savedColumns));
    chooseMobileColumns(['auto','1','2','3'].includes(page.mobileColumns) ? page.mobileColumns : '1', false);
    startPageBackgroundFileId = Number(page.backgroundFileId) || 0;
    byId('ppi-start-page-bg-selected').textContent = startPageBackgroundFileId ? 'Bild aus Nextcloud ausgewählt (Datei-ID ' + startPageBackgroundFileId + ')' : 'Kein Bild ausgewählt';
    closeStartPageBackground();
    startPageBgFolderId = 0;
    const choices = byId('ppi-start-page-tours');
    choices.replaceChildren();
    // The saved order is authoritative. Unselected choices follow it in their normal order.
    const orderedTours = [...tours].sort((a,b) => {
      const ai = (page.tourIds || []).indexOf(a.id), bi = (page.tourIds || []).indexOf(b.id);
      if (ai < 0 && bi < 0) return 0;
      if (ai < 0) return 1;
      if (bi < 0) return -1;
      return ai-bi;
    });
    for (const tour of orderedTours) {
      const row = node('div', undefined, 'ppi-startpage-tour-option');
      row.dataset.tourId = tour.id;
      row.draggable = true;
      const checkbox = document.createElement('input');
      checkbox.type = 'checkbox';
      checkbox.value = tour.id;
      checkbox.setAttribute('aria-label','Tour '+tour.name+' auf dieser Startseite anzeigen');
      checkbox.checked = (page.tourIds || []).includes(tour.id);

      const previewButton = node(
        'button', undefined, 'ppi-startpage-tour-preview-button'
      );

      previewButton.type = 'button';
      previewButton.title = '360°-Tour ansehen';
      previewButton.setAttribute('aria-label',
        '360°-Tour ansehen: ' + tour.name);
      previewButton.draggable = false;

      const previewIcon = node(
        'span', '▶', 'ppi-startpage-tour-preview-icon'
      );

      previewIcon.setAttribute('aria-hidden', 'true');

      if (tour.images?.length) {
        const cover = tourCoverImage(tour);
        if (cover?.id) {
          const picture = imageThumb(cover.id,480,320);
          picture.loading = 'lazy';
          picture.alt = 'Vorschau: '+tour.name;
          picture.addEventListener('error', () => {
            picture.replaceWith(
              node('span','🌐','ppi-overview-placeholder')
            );
          }, {once:true});
          previewButton.append(picture);
        } else {
          previewButton.append(node('span','🌐','ppi-overview-placeholder'));
        }
      } else {
        previewButton.append(node('span','🌐','ppi-overview-placeholder'));
      }
      previewButton.append(previewIcon);
      row.append(previewButton);

      const info = node('span',undefined,'ppi-startpage-tour-info');
      info.append(node('strong',tour.name));
      info.append(node('small',tourShortDescription(tour) || 'Keine Beschreibung hinterlegt'));
      const mover = node('span',undefined,'ppi-startpage-tour-move');
      const grip = node('span','☰','ppi-startpage-tour-grip');
      grip.title = 'Tour an diesem Griff ziehen und verschieben';
      grip.setAttribute('aria-hidden','true');
      const up = node('button','↑','');
      up.type = 'button';
      up.title = 'Vorherige Position (links/oben)';
      up.setAttribute('aria-label',tour.name+' nach oben verschieben');
      const down = node('button','↓','');
      down.type = 'button';
      down.title = 'Nächste Position (rechts/unten)';
      down.setAttribute('aria-label',tour.name+' nach unten verschieben');
      mover.append(grip,up,down);
      row.prepend(mover);
      row.append(info,checkbox);

      const editButton = node(
        'button', undefined, 'ppi-startpage-tour-edit-button'
      );

      editButton.type = 'button';
      editButton.title = '360°-Tour bearbeiten';
      editButton.setAttribute('aria-label',
        '360°-Tour bearbeiten: ' + tour.name);

      editButton.draggable = false;

      const gear = document.createElementNS(
        'http://www.w3.org/2000/svg', 'svg'
      );

      gear.setAttribute('viewBox', '0 0 24 24');
      gear.setAttribute('width', '20');
      gear.setAttribute('height', '20');
      gear.setAttribute('fill', 'currentColor');
      gear.setAttribute('aria-hidden', 'true');

      const gearPath = document.createElementNS(
        'http://www.w3.org/2000/svg', 'path'
      );

      gearPath.setAttribute('d',
        'M19.43 12.98c.04-.32.07-.64.07-.98s-.03-.66-.08-.98l2.11-1.65a.5.5 0 0 0 .12-.64l-2-3.46a.5.5 0 0 0-.61-.22l-2.49 1a7.3 7.3 0 0 0-1.69-.98L14.5 2.42A.49.49 0 0 0 14 2h-4a.49.49 0 0 0-.49.42l-.38 2.65c-.61.24-1.17.57-1.69.98l-2.49-1a.49.49 0 0 0-.61.22l-2 3.46a.49.49 0 0 0 .12.64l2.11 1.65c-.05.32-.09.65-.09.98s.03.66.08.98l-2.11 1.65a.5.5 0 0 0-.12.64l2 3.46c.12.22.38.31.61.22l2.49-1c.52.4 1.08.73 1.69.98l.38 2.65c.04.24.24.42.49.42h4c.25 0 .46-.18.49-.42l.38-2.65c.61-.25 1.17-.57 1.69-.98l2.49 1c.23.09.49 0 .61-.22l2-3.46a.5.5 0 0 0-.12-.64l-2.11-1.65zM12 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7z'
      );

      gear.append(gearPath);
      editButton.append(gear);

      editButton.addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();
        ppiStartPageOpenTourEditor(tour);
      });

      row.append(editButton);
      // Each start page binds one stable share ID, never a position or fallback.
      const binding = page.tourShareBindings?.[tour.id] || 'main';
      const controls = node('div',undefined,'ppi-startpage-link-controls');
      const title = node('span','Freigabelink für diese Startseite','ppi-startpage-link-title');
      const select = document.createElement('select');
      select.className = 'ppi-startpage-link-select';
      select.setAttribute('aria-label','Freigabelink für '+tour.name);
      const links = [{value:'main',name:'Hauptlink',protected:!!tour.sharePasswordProtected,
        active:!!tour.publicToken,expires:tour.shareExpiresOn||''},
        ...(tour.shareLinks||[]).filter(l=>l&&l.id).map(l=>({
          value:'share:'+l.id,name:l.name||'Zusätzlicher Link',
          protected:!!l.passwordProtected,active:!l.disabled&&!!l.token,expires:l.expiresOn||''
        }))];
      const expired = value => ppiStartPageShareExpired(value, tour.shareExpiryTimezone);
      const describe = l => {
        const pass=l.protected?'🔒 Passwort':'🔓 Ohne Passwort';
        const validity=!l.active?' · Deaktiviert':expired(l.expires)?' · Abgelaufen':l.expires?' · Bis '+l.expires:'';
        return l.name+' · '+pass+validity;
      };
      for (const link of links) {
        const option=document.createElement('option');option.value=link.value;
        option.textContent=describe(link);select.append(option);
      }
      if (!links.some(l=>l.value===binding)) {
        const option=document.createElement('option');option.value=binding;
        option.textContent='⚠ Bisheriger Link entfernt – Tour nicht verfügbar';select.append(option);
      }
      select.value=binding;

      previewButton.addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();

        const binding = select.value;

        const chosenLink = binding === 'main'
          ? null
          : (tour.shareLinks || []).find(
              link => ('share:' + link.id) === binding
            );

        const token = binding === 'main'
          ? tour.publicToken
          : chosenLink?.token;

        const activeLink = binding === 'main'
          ? !!tour.publicToken
          : !!chosenLink?.token && !chosenLink.disabled;

        const expiry = binding === 'main'
          ? tour.shareExpiresOn
          : chosenLink?.expiresOn;

        if (!token || !activeLink ||
            ppiStartPageShareExpired(
              expiry || '', tour.shareExpiryTimezone
            )) {
          notify('Für diese Tour ist kein gültiger ausgewählter Freigabelink verfügbar.', true);
          return;
        }

        window.open(
          tourPublicUrl({publicToken:token}),
          '_blank',
          'noopener,noreferrer'
        );
      });

      const status=node('small',undefined,'ppi-startpage-link-status');
      const updateLink = () => {
        const link=links.find(l=>l.value===select.value);
        status.textContent=link
          ? (!link.active?'⚠ Link deaktiviert – Tour nicht verfügbar':expired(link.expires)?'⚠ Link abgelaufen – Tour nicht verfügbar':
            (link.protected?'🔒 Passwortgeschützt':'🔓 Ohne Tour-Passwort')+(link.expires?' · Ablauf: '+link.expires:''))
          : '⚠ Link gelöscht – kein automatischer Wechsel';
        controls.hidden=!checkbox.checked;
      };
      select.addEventListener('change',()=>{
        updateLink();refreshStartPageTourPasswordSelection();updateStartPagePreview();ppiAutoSchedule();
      });
      checkbox.addEventListener('change',updateLink);
      controls.append(title,select,status);
      row.append(controls);
      choices.append(row);
      updateLink();
    }
    updateStartPageTourMoveButtons();
    refreshStartPageTourPasswordSelection();
    // PPI EXTRA LINK INITIAL CHOICES V26.3.5
    // refreshStartPageShareControls() ran before this tour list was populated;
    // rebuild ONLY the additional-link cards now, using the real selected tours.
    // This does not save, change credentials, or grant access.
    refreshStartPageExtraLinks(activeStartPage);
    byId('ppi-start-pages-overview').hidden = true;
    byId('ppi-start-pages-overview').style.display = 'none';
    byId('ppi-start-page-editor').hidden = false;
    byId('ppi-start-page-editor').style.display = 'block';
    byId('ppi-start-page-create').hidden = true;
    byId('ppi-overview-switch').hidden = true;
    savedStartPageSnapshot = JSON.stringify(startPageFormValues());
    showStartPageTab('start');
    ppiAutoReset(page);
    updateStartPagePreview();
  }
  async function refreshStartPages() {
    const result = await request(startPagesApi);
    startPages = Array.isArray(result.pages) ? result.pages : [];
    const container = byId('ppi-start-pages-list');
    container.replaceChildren();
    container.classList.toggle('ppi-startpages-single', startPages.length === 1);
    container.classList.toggle('ppi-startpages-double', startPages.length === 2);
    container.classList.toggle('ppi-startpages-multi', startPages.length >= 3);
    if (!startPages.length) container.append(node('p', 'Noch keine Startseiten erstellt.'));
    for (const page of startPages) {
      const tile = node('article', undefined, 'ppi-overview-tile');
      tile.dataset.ppiName=page.name||'';tile.dataset.ppiModified=page.modified||page.created||'';tile.dataset.ppiOriginalIndex=String(container.querySelectorAll(':scope > .ppi-overview-tile').length);
      const cover = node('div',undefined,'ppi-startpage-overview-cover');
      if (Number(page.backgroundFileId) > 0) {
        const background = previewUrl(Number(page.backgroundFileId), 920, 520);
        cover.style.backgroundImage = 'linear-gradient(#0005,#0005),url("' + background + '")';
      } else {
        // The overview must reflect this start page's selected background color,
        // not a fixed blue gradient. Distinct stops also work for pure black.
        const base = /^#[0-9a-f]{6}$/i.test(page.backgroundColor || '')
          ? page.backgroundColor : '#000000';
        const rgb = [1,3,5].map(i => parseInt(base.slice(i,i+2),16));
        const tint = (toward, proportion) => '#'+rgb.map(channel => Math.round(channel*(1-proportion)+toward*proportion).toString(16).padStart(2,'0')).join('');
        cover.style.backgroundColor = base;
        cover.style.backgroundImage = 'linear-gradient(135deg,' + tint(255,.24) + ' 0%,' + base + ' 55%,' + tint(0,.42) + ' 100%)';
      }
      cover.append(node('div', '▦', 'ppi-overview-placeholder'));
      tile.append(cover);
      const body = node('div', undefined, 'ppi-overview-body');
      {
        /* PPI OVERVIEW TILE ALIGNMENT V1 */
        const overviewTitle = node(
          'h3', page.name, 'ppi-overview-name'
        );
        overviewTitle.title = overviewTitle.textContent || '';
        body.append(overviewTitle);
      }
      const visitorStatus = node('div', (page.publicToken ? '🌐 Freigegeben' : '🔒 Privater Entwurf') + ' · ' + (page.tourIds || []).length + ' Touren', 'ppi-overview-status');
      compactOverviewMetadata(visitorStatus);
      appendVisitorCounter(visitorStatus, page, 'startpage');
      body.append(visitorStatus);
      const actions = node('div', undefined, 'ppi-overview-actions');
      actions.append(tourAction('Bearbeiten', () => showStartPageEditor(page), true));
      actions.append(tourAction('Vorschau', () => {
        if (page.publicToken) {
          window.open(startPagePublicUrl(page), '_blank', 'noopener,noreferrer');
        } else {
          showStartPageEditor(page);
          showStartPageTab('share');
          notify('Diese Startseite ist noch privat. Bitte zuerst einen Freigabelink erstellen.');
        }
      }));
      if (page.publicToken) {
        actions.append(tourAction('Link kopieren', async () => {
          const url = startPagePublicUrl(page);
          try {
            await navigator.clipboard.writeText(url);
            notify('Startseiten-Link kopiert.');
          } catch {
            window.prompt('Startseiten-Link kopieren:', url);
          }
        }));
        actions.append(tourAction('Hauptlink deaktivieren', async () => {
          if (!confirm('Startseiten-Link deaktivieren? Der bisherige Link wird sofort ungültig.')) return;
          try {
            await request(startPagesApi + '/' + encodeURIComponent(page.id) + '/share', 'POST', {enabled:'0'});
            await refreshStartPages();
            notify('Startseiten-Link deaktiviert.');
          } catch(e) {
            notify('Freigabe konnte nicht deaktiviert werden: ' + e.message, true);
          }
        }));
      } else {
        actions.append(tourAction('Freigeben', () => {
          showStartPageEditor(page);
          showStartPageTab('share');
        }));
      }
      actions.append(tourAction('Freigabe verwalten', () => {
        showStartPageEditor(page);
        showStartPageTab('share');
      }));
      actions.append(tourAction('Startseite duplizieren', async () => {
        try {
          await request(startPagesApi + '/' + encodeURIComponent(page.id) + '/duplicate', 'POST', {});
          await refreshStartPages();
          notify('Startseite als privater Entwurf dupliziert.');
        } catch (e) { notify(e.message, true); }
      }));
      decorateCompactActions(actions);
      body.append(actions);
      tile.append(body);
      container.append(tile);
    }
  }
  async function setManagementMode(mode) {
    if (!['tours','startpages'].includes(mode)) return;
    managementMode = mode;
    const pages = mode === 'startpages';
    byId('ppi-section-icon').textContent = '🌐';
    byId('ppi-section-heading').textContent = pages ? 'Meine 360°-Startseiten' : 'Meine 360°-Touren';
    byId('ppi-section-subtitle').textContent = pages ?
      'Startseiten mit mehreren Panorama-Touren gestalten' : 'Touren aus deinen Nextcloud-Panoramen zusammenstellen';
    byId('ppi-mode-tours').setAttribute('aria-pressed', String(!pages));
    byId('ppi-mode-startpages').setAttribute('aria-pressed', String(pages));
    byId('ppi-tour-overview').hidden = pages;
    byId('ppi-tour-overview').style.display = pages ? 'none' : 'block';
    byId('ppi-start-pages-overview').hidden = !pages;
    byId('ppi-start-pages-overview').style.display = pages ? 'block' : 'none';
    byId('ppi-start-page-editor').hidden = true;
    byId('ppi-start-page-editor').style.display = 'none';
    byId('ppi-tour-create').hidden = pages;
    byId('ppi-start-page-create').hidden = !pages;
    byId('ppi-overview-switch').hidden = false;
    if (pages) {
      try { await refreshStartPages(); }
      catch (e) { notify('Startseiten konnten nicht geladen werden: ' + e.message, true); }
    } else {
      try { await refresh(); }
      catch (e) { notify('Touren konnten nicht aktualisiert werden: ' + e.message, true); }
    }
  }
  byId('ppi-mode-tours').addEventListener('click', () => setManagementMode('tours'));
  byId('ppi-mode-startpages').addEventListener('click', () => setManagementMode('startpages'));
  byId('ppi-start-page-create').addEventListener('click', async () => {
    const name = prompt('Wie soll die neue Startseite heißen?');
    if (name === null) return;
    try {
      const result = await request(startPagesApi, 'POST', {name});
      await refreshStartPages();
      showStartPageEditor(result.page);
      notify('Private Startseite erstellt.');
    } catch (e) { notify(e.message, true); }
  });
  byId('ppi-start-page-back').addEventListener('click', () => setManagementMode('startpages'));
  byId('ppi-start-page-save').addEventListener('click', async () => {
    if (!activeStartPage) return;
    ppiAutoManualBusy = true;
    if (ppiAutoTimer !== null) clearTimeout(ppiAutoTimer);
    ppiAutoTimer = null;
    await ppiAutoWaitForIdle();
    const values = startPageFormValues();
    try {
      const result = await request(startPagesApi + '/' + encodeURIComponent(activeStartPage.id), 'POST', {
        ...values,
        tourIds:JSON.stringify(values.tourIds),
         tourShareBindings:JSON.stringify(values.tourShareBindings)
      });
      activeStartPage = clone(result.page);
      refreshStartPageShareControls(activeStartPage);
      savedStartPageSnapshot = JSON.stringify(startPageFormValues());
      updateStartPagePreview();
      await refreshStartPages();
      notify('Startseite gespeichert. Übersicht und Vorschau sind aktualisiert.');
      ppiAutoLast = ppiAutoSignature(ppiAutoPayload());
      ppiAutoSetStatus('Gespeichert ✓');
    } catch (e) { notify(e.message, true); }
    finally { ppiAutoManualBusy = false; ppiAutoSchedule(); }
  });
  byId('ppi-start-page-delete').addEventListener('click', async () => {
    if (!activeStartPage || !confirm('Diese Startseite endgültig löschen? Touren bleiben erhalten.')) return;
    try {
      await request(startPagesApi + '/' + encodeURIComponent(activeStartPage.id), 'DELETE');
      activeStartPage = null;
      await setManagementMode('startpages');
      notify('Startseite gelöscht. Touren bleiben erhalten.');
    } catch (e) { notify(e.message, true); }
  });

  byId('ppi-tour-create').addEventListener('click',async()=>{
    const name=prompt('Wie soll die neue Tour heißen?');if(name===null)return;
    try{const data=await request(api,'POST',{name});await refresh();openTour(data.tour);notify('Tour erstellt. Jetzt Panoramen hinzufügen.');}catch(e){notify(e.message,true);}
  });
  byId('ppi-tour-back').addEventListener('click',()=>{++ppiPersistentGraphOpenSerial;tourWatermarksRequest=null;ppiGraphReleaseView();active=null;show('overview');refresh().catch(e=>notify(e.message,true));});
  byId('ppi-tour-add').addEventListener('click',event=>{
    event.preventDefault();
    // Always start a new picker session with panoramas not yet in this tour.
    // Keep any user-selected tour status while navigating within the open picker.
    byId('ppi-picker-status').value='unused';
    ppiKeepTourScroll(() => { void browse(0, true); });
  });
  byId('ppi-picker-close').addEventListener('click',()=>{++browseSerial;show('editor');});
  byId('ppi-picker-up').addEventListener('click',()=>browse(browsing?.parentId || 0));
  byId('ppi-tour-link').addEventListener('click',()=>{
    const from=Number(byId('ppi-tour-from').value),to=Number(byId('ppi-tour-to').value);
    if(!from||!to||from===to){notify('Bitte zwei unterschiedliche Panoramen wählen.',true);return;}
    if(active.links.some(x=>x.from===from&&x.to===to)){notify('Diese Verbindung existiert bereits.',true);return;}
    const newLink={from,to,yaw:0,pitch:-0.10};
    active.links.push(newLink);
    const graphUpdated=ppiGraphTryIncrementalAdd(newLink);
    const snapshotUpdated=
      ppiGraphTaskCommitIncremental(graphUpdated);
    render(!graphUpdated || !snapshotUpdated);notify('Verbindung hinzugefügt. Bitte Änderungen speichern.');
  });
  /* PPI MANUAL SAVE SAFETY V4.15A2 */

  const ppiManualSaveSnapshot=()=>{

    if(!active)return null;

    return JSON.stringify({

      tour:active,

      values:ppiTourAutoValues(),

      nameInput:byId('ppi-tour-name').value
    });
  };

  const ppiManualSaveCurrent=(session,id)=>
    Boolean(
      active &&
      active===session &&
      String(active.id)===id
    );

  const ppiManualSaveResponseState=(
    session,id,snapshot,result
  )=>{

    if(!ppiManualSaveCurrent(session,id)){
      return 'stale';
    }

    if(
      !result?.tour ||
      String(result.tour.id)!==id ||
      !Array.isArray(result.tour.images) ||
      !Array.isArray(result.tour.links)
    ){
      return 'invalid';
    }

    if(ppiManualSaveSnapshot()!==snapshot){
      return 'changed';
    }

    return 'unchanged';
  };

  const ppiManualSaveGraphSignature=tour=>
    JSON.stringify([

      String(tour.id),

      tour.images.map(
        img=>String(img.id)
      ),

      tour.links.map(link=>[
        String(link.from),
        String(link.to)
      ])
    ]);

  /* END PPI MANUAL SAVE SAFETY V4.15A2 */

  /* PPI GUARDED TOUR SAVE V4.15A2 */

  byId('ppi-tour-save').addEventListener('click',async()=>{

    if(!active || ppiTourAutoManual)return;

    const session=active;
    const id=String(session.id);

    const button=byId('ppi-tour-save');

    const wasDisabled=button.disabled;

    ppiTourAutoManual=true;
    button.disabled=true;

    try{

      // Do not race an existing automatic save.

      await ppiTourAutoWait();

      if(!ppiManualSaveCurrent(session,id)){
        return;
      }

      const values=ppiTourAutoValues();

      const name=byId('ppi-tour-name').value;

      const snapshot=ppiManualSaveSnapshot();

      const graphBefore=
        ppiManualSaveGraphSignature(active);

      const payload={

        name,

        images:JSON.stringify(values.images),

        links:JSON.stringify(values.links)
      };

      const result=await request(
        `${api}/${encodeURIComponent(id)}`,
        'POST',
        payload
      );

      const state=ppiManualSaveResponseState(
        session,id,snapshot,result
      );

      if(state==='stale'){

        console.info(
          '[Photo Sphere] Manual save response ignored',
          {reason:'tour-session-changed'}
        );

        return;
      }

      if(state==='invalid'){

        throw new Error(
          'Server hat die gespeicherte Tour nicht bestätigt.'
        );
      }

      if(state==='changed'){

        // The server saved the previous snapshot.
        // Never replace newer local edits with it.

        active.name=result.tour.name;

        const acknowledged={

          name:result.tour.name,

          images:values.images,

          links:values.links,

          display:result.tour.display
        };

        // Preserve the dirty-state comparison.
        // Force a follow-up save because the current
        // editor state was not acknowledged.

        ppiTourAutoLast=
          ppiTourAutoSignature(acknowledged);

        if(
          ppiTourAutoSignature(
            ppiTourAutoValues()
          )===ppiTourAutoLast
        ){

          ppiTourAutoLast='';
        }

        ppiTourAutoFailed=false;

        ppiTourAutoMessage(
          'Weitere Änderungen werden gespeichert …'
        );

        notify(
          'Tour gespeichert. Neuere Änderungen bleiben erhalten.'
        );

        console.info(
          '[Photo Sphere] Manual save retained newer edits'
        );

        return;
      }

      // No intervening local edits: the server
      // response may be applied normally.

      active=clone(result.tour);

      const appliedSession=active;

      const graphAfter=
        ppiManualSaveGraphSignature(active);

      console.info(
        '[Photo Sphere] Final graph cache SAVE',
        {

          topologyUnchanged:
            graphBefore===graphAfter,

          before:graphBefore,

          after:graphAfter
        }
      );

      // Update the editor and establish the saved
      // baseline before another asynchronous step.

      render();
      ppiTourAutoReset();

      notify('Tour erfolgreich gespeichert.');

      try{

        await refresh();

      }catch(error){

        if(
          ppiManualSaveCurrent(
            appliedSession,id
          )
        ){

          notify(
            'Tour gespeichert. Übersicht konnte nicht aktualisiert werden.',
            true
          );
        }
      }

    }catch(error){

      if(
        ppiManualSaveCurrent(session,id)
      ){

        // Do not mark the unsaved draft as saved.

        ppiTourAutoLast='';

        notify(
          'Tour konnte nicht gespeichert werden: '+
          error.message,
          true
        );
      }

    }finally{

      ppiTourAutoManual=false;

      button.disabled=wasDisabled;

      ppiTourAutoSchedule();
    }
  });

  /* END PPI GUARDED TOUR SAVE V4.15A2 */

  byId('ppi-tour-delete').addEventListener('click',async()=>{
    if(!confirm('Diese Tour wirklich löschen? Die Originalbilder bleiben erhalten.'))return;
    if(!active)return;

    const deletedTourId=String(active.id);

    try{

      await request(
        `${api}/${encodeURIComponent(deletedTourId)}`,
        'DELETE'
      );

      ppiPersistentGraphDeleteTour(
        deletedTourId
      );

      if(
        active &&
        String(active.id)===deletedTourId
      ){

        ppiGraphReleaseView();

        active=null;

        show('overview');
      }

      await refresh();

      notify('Tour gelöscht.');

    }
    catch(e){notify(e.message,true);}
  });
  /* PPI RESPONSIVE GRAPH EVENTS V4.15A3 */

  window.addEventListener(
    'resize',
    ppiGraphResizeSchedule
  );

  document.addEventListener(
    'visibilitychange',
    ()=>{

      if(document.hidden){

        ppiGraphResizeCancel();

      }else{

        ppiGraphResizeSchedule();
      }
    }
  );

  window.addEventListener(
    'pagehide',
    ppiGraphResizePageHide
  );

  window.addEventListener(
    'pageshow',
    ppiGraphResizePageShow
  );

  ppiGraphResizeConnect();

  /* END PPI RESPONSIVE GRAPH EVENTS V4.15A3 */

  /* PPI GRAPH PAUSE EVENTS V4.15B1.1 */

  let ppiGraphPauseObserver=null;

  const ppiGraphPauseSync=()=>{

    if(!active){

      ppiGraphTaskCancelActive();

      ppiGraphResizeCancel();

      return;
    }

    if(
      document.hidden ||
      !previewDialog.hidden ||
      byId('ppi-step-edit').hidden ||
      !byId('ppi-tour-graph').getClientRects().length
    ){

      ppiGraphTaskPauseActive();

      return;
    }

    if(
      active &&
      ppiGraphActiveTaskScope?.paused
    ){

      ppiGraphTaskRestoreView();
    }
  };

  const ppiGraphPauseConnect=()=>{

    ppiGraphPauseObserver?.disconnect();

    ppiGraphPauseObserver=null;

    if(typeof MutationObserver!=='function'){
      return;
    }

    ppiGraphPauseObserver=
      new MutationObserver(ppiGraphPauseSync);

    ppiGraphPauseObserver.observe(
      previewDialog,
      {
        attributes:true,
        attributeFilter:['hidden']
      }
    );

    ppiGraphPauseObserver.observe(
      byId('ppi-step-edit'),
      {
        attributes:true,
        attributeFilter:['hidden']
      }
    );

    ppiGraphPauseObserver.observe(
      byId('ppi-tour-editor'),
      {
        attributes:true,
        attributeFilter:['hidden','style']
      }
    );
  };

  document.addEventListener(
    'visibilitychange',
    ppiGraphPauseSync
  );

  window.addEventListener(
    'pagehide',
    ()=>{

      ppiGraphTaskPauseActive();

      ppiGraphPauseObserver?.disconnect();

      ppiGraphPauseObserver=null;
    }
  );

  window.addEventListener(
    'pageshow',
    ()=>{

      ppiGraphPauseConnect();

      ppiGraphPauseSync();
    }
  );

  ppiGraphPauseConnect();

  /* END PPI GRAPH PAUSE EVENTS V4.15B1.1 */

  /* PPI INDEXEDDB PAGE EVENTS V4.15B3.1 */

  window.addEventListener(
    'pagehide',
    ppiPersistentGraphSuspend
  );

  window.addEventListener(
    'pageshow',
    event=>{

      if(event.persisted){

        ppiPersistentGraphResume();
      }
    }
  );

  document.addEventListener(
    'visibilitychange',
    ()=>{

      if(
        !document.hidden &&
        !ppiPersistentGraphSuspended &&
        ppiPersistentGraphNamespace &&
        (
          ppiPersistentGraphPending.length ||
          !ppiPersistentGraphDb
        )
      ){

        void ppiPersistentGraphFlush();
      }
    }
  );

  /* END PPI INDEXEDDB PAGE EVENTS V4.15B3.1 */

  /* PPI GRAPH TAB EVENTS V4.15B3.2 */

  ppiGraphTabConnect();

  window.addEventListener(
    'pagehide',
    ppiGraphTabClose
  );

  window.addEventListener(
    'pageshow',
    event=>{

      if(event.persisted){

        // Another tab may have invalidated entries
        // while this page was frozen. Reload the
        // persistent cache before another tour opens.

        ppiFinalGraphCache.clear();

        ppiGraphTabConnect();
      }
    }
  );

  document.addEventListener(
    'visibilitychange',
    ()=>{

      if(!document.hidden){

        ppiGraphTabConnect();
      }
    }
  );

  /* END PPI GRAPH TAB EVENTS V4.15B3.2 */



  show('overview');
  refresh().catch(e=>notify('Touren konnten nicht geladen werden: '+e.message,true));
  setManagementMode('tours');
})();

/* PPI DESKTOP FIXED GRID PREVIEW SWITCH V20 – selection buttons switch live-preview device before rendering. */


/* PPI INLINE HEX COLOR V1 */
;(() => {
    'use strict';

    function initializeInlineHexColor() {
        const root = document.getElementById('ppi-tours-app');

        if (!root) return;

        const input = root.querySelector('#ppi-design-pin-color');
        const chip = root.querySelector('#ppi-design-color-chip');
        const preview = root.querySelector('.ppi-design-color-preview');

        if (!input || !chip || !preview) return;
        if (preview.dataset.ppiInlineHexInitialized === '1') return;

        const card = preview.closest('.ppi-design-mini');

        if (!card) return;

        const code = [...card.querySelectorAll('*')].find(
            el => el.children.length === 0 &&
            /^#[0-9a-f]{6}$/i.test(el.textContent.trim()) &&
            !preview.contains(el)
        );

        if (!code) return;

        preview.dataset.ppiInlineHexInitialized = '1';

        code.classList.add('ppi-inline-hex-code');
        preview.appendChild(code);

        function updateContrast() {
            const hex = input.value.toUpperCase();

            if (!/^#[0-9A-F]{6}$/.test(hex)) return;

            const rgb = [1, 3, 5].map(i => {
                const v = parseInt(
                    hex.slice(i, i + 2), 16
                ) / 255;

                return v <= 0.04045
                    ? v / 12.92
                    : Math.pow((v + 0.055) / 1.055, 2.4);
            });

            const luminance =
                0.2126 * rgb[0] +
                0.7152 * rgb[1] +
                0.0722 * rgb[2];

            code.style.setProperty(
                'color',
                luminance > 0.179
                    ? '#000000'
                    : '#FFFFFF',
                'important'
            );
        }

        input.addEventListener('input', updateContrast);
        input.addEventListener('change', updateContrast);

        const observer = new MutationObserver(updateContrast);

        observer.observe(code, {
            childList: true,
            characterData: true,
            subtree: true
        });

        observer.observe(chip, {
            attributes: true,
            attributeFilter: ['style']
        });

        updateContrast();
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeInlineHexColor,
            { once: true }
        );
    } else {
        initializeInlineHexColor();
    }
})();


/* PPI FEEDBACK HEADER V1 */

;(() => {

  'use strict';

  function initialize(){

    const root=document.getElementById('ppi-tours-app');

    if(!root)return;

    const wrap=root.querySelector('#ppi-feedback-header');
    const button=root.querySelector('#ppi-feedback-open');
    const panel=root.querySelector('#ppi-feedback-panel');

    if(!wrap || !button || !panel)return;

    if(wrap.dataset.ppiFeedbackInitialized==='true')return;

    wrap.dataset.ppiFeedbackInitialized='true';

    function close(restoreFocus=false){

      panel.hidden=true;
      button.setAttribute('aria-expanded','false');

      if(restoreFocus && button.offsetWidth>0){
        button.focus();
      }
    }

    function position(){

      panel.style.right='0';

      const rect=panel.getBoundingClientRect();
      const min=12;
      const max=document.documentElement.clientWidth-12;

      let shift=0;

      if(rect.left<min){
        shift=min-rect.left;
      }else if(rect.right>max){
        shift=max-rect.right;
      }

      if(shift){
        panel.style.right=`${-shift}px`;
      }
    }

    button.addEventListener('click',()=>{

      if(!panel.hidden){
        close();
        return;
      }

      panel.hidden=false;
      button.setAttribute('aria-expanded','true');

      position();
    });

    document.addEventListener('pointerdown',event=>{

      if(!panel.hidden &&
         !wrap.contains(event.target)){
        close();
      }
    });

    document.addEventListener('keydown',event=>{

      if(event.key==='Escape' && !panel.hidden){

        event.preventDefault();
        event.stopPropagation();

        close(true);
      }
    },true);

    wrap.addEventListener('focusout',event=>{

      if(!panel.hidden &&
         event.relatedTarget &&
         !wrap.contains(event.relatedTarget)){
        close();
      }
    });

    panel.addEventListener('click',event=>{

      if(event.target.closest('a')){
        close(true);
      }
    });

    window.addEventListener('resize',()=>{

      if(!panel.hidden){
        position();
      }
    });

  }

  if(document.readyState==='loading'){

    document.addEventListener(
      'DOMContentLoaded',
      initialize,
      {once:true}
    );

  }else{

    initialize();
  }

})();

/* END PPI FEEDBACK HEADER V1 */


/* PPI TOUR EDITOR FILENAME SIZE V1 */
(function(){
  function normalizeText(value){
    return String(value || '').replace(/\s+/g, ' ').trim();
  }

  function looksLikeFilename(text){
    return /\.(?:jpe?g|png|webp|gif|avif|bmp|tiff?)$/i.test(text);
  }

  function shrinkFileNames(){
    const root =
      document.getElementById('ppi-tour-editor')
      || document.getElementById('ppi-tours-app')
      || document.body;

    if(!root)return;

    root.querySelectorAll(
      'h1,h2,h3,h4,h5,h6,div,span,small,strong'
    ).forEach(el=>{

      if(el.children.length > 8)return;

      const text = normalizeText(el.textContent);

      if(!looksLikeFilename(text))return;

      const mainTitle =
        /^H[1-6]$/.test(el.tagName)
        || el.offsetWidth >= 260;

      el.style.setProperty(
        'font-size',
        mainTitle ? '16px' : '12px',
        'important'
      );

      el.style.setProperty(
        'line-height',
        '1.18',
        'important'
      );

      el.style.setProperty(
        'word-break',
        'break-word',
        'important'
      );
    });
  }

  function scheduleShrink(){
    window.requestAnimationFrame(shrinkFileNames);
  }

  function installShrink(){
    const root =
      document.getElementById('ppi-tour-editor')
      || document.getElementById('ppi-tours-app')
      || document.body;

    if(!root)return;

    if(root.dataset.ppiFilenameSizeV1 === '1'){
      scheduleShrink();
      return;
    }

    root.dataset.ppiFilenameSizeV1 = '1';

    new MutationObserver(scheduleShrink).observe(
      root,
      {
        subtree: true,
        childList: true,
        characterData: true
      }
    );

    document.addEventListener('click', scheduleShrink, true);
    document.addEventListener('change', scheduleShrink, true);
    window.addEventListener('resize', scheduleShrink, { passive: true });

    scheduleShrink();
  }

  if(document.readyState === 'loading'){
    document.addEventListener(
      'DOMContentLoaded',
      installShrink,
      { once: true }
    );
  } else {
    installShrink();
  }
})();
/* END PPI TOUR EDITOR FILENAME SIZE V1 */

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
