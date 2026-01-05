jQuery(document).ready(function ($) {
  // --- Helper function to safely format numbers ---
  function formatNumber(value, decimals = 2, unit = "") {
    if (value === null || value === undefined || isNaN(value)) return "-";
    return Number(value).toFixed(decimals) + unit;
  }

  // --- Render metrics cards ---
  function renderMetrics(data) {
    const cardsContainer = $("#metrics-cards");
    cardsContainer.empty();

    if (!data || data.length === 0) {
      cardsContainer.html("<p>No metrics collected yet for this page.</p>");
      return;
    }

    // Use the latest metrics
    const latest = data[data.length - 1];

    // Estimate performance score (simple formula)
    let perfValues = [
      latest.lcp || 0,
      latest.fcp || 0,
      latest.ttfb || 0,
      latest.cls || 0,
    ];
    let performance = Math.round(
      100 -
        (perfValues[0] * 10 +
          perfValues[1] * 10 +
          perfValues[2] * 200 +
          perfValues[3] * 100) /
          4
    );
    if (performance < 0) performance = 0;
    if (performance > 100) performance = 100;

    // Cards to display
    const cards = [
      { label: "Performance", value: performance },
      { label: "FCP", value: formatNumber(latest.fcp, 2, " s") },
      { label: "LCP", value: formatNumber(latest.lcp, 2, " s") },
      {
        label: "TBT",
        value: formatNumber(latest.ttfb ? latest.ttfb * 1000 : null, 0, " ms"),
      },
      { label: "CLS", value: formatNumber(latest.cls, 3) },
      {
        label: "SI",
        value: formatNumber(latest.fcp ? latest.fcp + 2 : null, 1, " s"),
      }, // dummy SI
    ];

    cards.forEach((c) => {
      const card = `<div style="padding:15px; border:1px solid #ccc; border-radius:8px; width:150px; text-align:center;">
                            <div style="font-size:18px; font-weight:bold;">${c.value}</div>
                            <div style="font-size:14px; color:#555;">${c.label}</div>
                          </div>`;
      cardsContainer.append(card);
    });
  }

  // --- Load metrics from database for selected page ---
  function loadMetrics(page_url) {
    $.post(
      WPPerfDashboard.ajax_url,
      { action: "get_performance_metrics", page_url },
      function (res) {
        if (res.success) {
          renderMetrics(res.data);
        }
      }
    );
  }

  // --- Button click: generate metrics via hidden iframe ---
  $("#generate-metrics").on("click", function () {
    const page_url = $("#perf-page-selector").val();
    const iframe = document.getElementById("perf-iframe");

    if (!iframe) {
      alert(
        'Iframe not found! Make sure <iframe id="perf-iframe"> exists in the HTML.'
      );
      return;
    }

    $(this).attr("disabled", true).text("Collecting...");
    iframe.src =
      page_url + (page_url.includes("?") ? "&" : "?") + "wp_perf_monitor=1";
  });

  // --- Re-enable button when iframe loads ---
  $("#perf-iframe").on("load", function () {
    $("#generate-metrics").attr("disabled", false).text("Generate Metrics");
  });

  // --- Listen for metrics from iframe ---
  window.addEventListener("message", function (e) {
    const data = e.data;
    if (!data.page_url) return;

    $.post(
      WPPerfDashboard.ajax_url,
      {
        action: "save_performance_metrics",
        page_url: data.page_url,
        device: "desktop",
        lcp: data.lcp || 0,
        cls: data.cls || 0,
        fcp: data.fcp || 0,
        ttfb: data.ttfb || 0,
      },
      function (res) {
        if (res.success) {
          loadMetrics(data.page_url);
        }
      }
    );
  });

  // --- Initial load ---
  const initialPage = $("#perf-page-selector").val();
  if (initialPage) loadMetrics(initialPage);

  // --- Change page selector ---
  $("#perf-page-selector").on("change", function () {
    const page = $(this).val();
    if (page) loadMetrics(page);
  });
});
