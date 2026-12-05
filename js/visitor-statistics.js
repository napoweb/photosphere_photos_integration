(() => {
  'use strict';

  // PPI VISITOR STATISTICS CLIENT V1

  if (window.PPIVisitorStatistics) {
    return;
  }

  const states = new WeakMap();

  function requestToken() {
    const candidates = [
      window.OC?.requestToken,
      document.head?.getAttribute('data-requesttoken'),
      document.querySelector('meta[name="requesttoken"]')?.content
    ];

    return candidates.find(
      value => typeof value === 'string' && value.length > 0
    ) || '';
  }

  function record(root) {
    if (!(root instanceof HTMLElement)) {
      return;
    }

    const endpoint = root.dataset.visitorUrl;

    if (!endpoint || states.has(root)) {
      return;
    }

    let url;

    try {
      url = new URL(endpoint, window.location.href);

      if (
        url.origin !== window.location.origin ||
        url.username ||
        url.password
      ) {
        return;
      }
    } catch {
      return;
    }

    const state = {
      attempted: false
    };

    states.set(root, state);

    const send = async () => {
      if (
        state.attempted ||
        document.visibilityState !== 'visible' ||
        document.prerendering === true
      ) {
        return;
      }

      state.attempted = true;

      document.removeEventListener(
        'visibilitychange', send
      );

      document.removeEventListener(
        'prerenderingchange', send
      );

      const token = requestToken();

      // Never send an unprotected fallback request.
      if (!token) {
        return;
      }

      try {
        const response = await fetch(url.href, {
          method: 'POST',
          credentials: 'same-origin',
          cache: 'no-store',
          redirect: 'error',
          referrerPolicy: 'no-referrer',
          headers: {
            'Accept': 'application/json',
            'requesttoken': token
          },
          keepalive: true
        });

        if (response.ok) {
          const result = await response.json();

          if (result?.success === true) {

            /* PPI VISITOR COMPLETION EVENT V1 */

            root.dispatchEvent(new CustomEvent(
              'ppi:visitor-record-complete'
            ));

            /* PPI STARTPAGE VISITOR REFRESH CLIENT V1 */

            if (root.id === 'ppi-public-startpage') {

              const badge = root.querySelector(
                '#ppi-public-start-visitor-summary'
              );

              const label = root.querySelector(
                '#ppi-public-start-visitor-value'
              );

              if (badge && label) {

                if (
                  Number.isSafeInteger(result.visitorTotal) &&
                  result.visitorTotal >= 0
                ) {

                  label.textContent =
                    new Intl.NumberFormat().format(
                      result.visitorTotal
                    ) +
                    (result.visitorTotal === 1
                      ? ' Aufruf'
                      : ' Aufrufe');

                  badge.hidden = false;

                } else {

                  badge.hidden = true;
                  label.textContent = '';
                }
              }
            }

            /* END PPI STARTPAGE VISITOR REFRESH CLIENT V1 */



            /* END PPI VISITOR COMPLETION EVENT V1 */
          }
        }

      } catch {
        // Optional statistics must never interrupt playback.
        // No automatic retry to avoid uncertain duplicate counts.
      }
    };

    document.addEventListener(
      'visibilitychange', send
    );

    document.addEventListener(
      'prerenderingchange', send
    );

    void send();
  }

  window.PPIVisitorStatistics = Object.freeze({
    record
  });

  function initializeStartPage() {
    const root = document.getElementById(
      'ppi-public-startpage'
    );

    if (
      root &&
      root.querySelector('.ppi-public-start-inner')
    ) {
      requestAnimationFrame(() => {
        requestAnimationFrame(() => record(root));
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener(
      'DOMContentLoaded',
      initializeStartPage,
      {once: true}
    );
  } else {
    initializeStartPage();
  }
})();
