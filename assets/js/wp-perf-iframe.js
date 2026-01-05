(function () {
  function sendMetrics(data) {
    if (window.parent) {
      window.parent.postMessage(data, "*");
    }
  }

  // Load Web Vitals script
  const script = document.createElement("script");
  script.src = "https://unpkg.com/web-vitals@3/dist/web-vitals.iife.js";
  script.onload = function () {
    webVitals.getLCP((lcp) => {
      webVitals.getFCP((fcp) => {
        webVitals.getCLS((cls) => {
          webVitals.getTTFB((ttfb) => {
            sendMetrics({
              page_url: window.location.href,
              lcp: lcp.value,
              fcp: fcp.value,
              cls: cls.value,
              ttfb: ttfb.value,
            });
          });
        });
      });
    });
  };
  document.head.appendChild(script);
})();
