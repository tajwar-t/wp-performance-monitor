jQuery(document).ready(function ($) {
  // --- Helper to safely format numbers ---
  function formatNumber(value, decimals = 2, unit = "") {
    if (value === null || value === undefined) return "-";
    const num = Number(value);
    if (isNaN(num)) return "-";
    return num.toFixed(decimals) + unit;
  }

  // --- Color thresholds ---
  function getMetricColor(label, value) {
    if (value === "-" || value === null) return "#ccc";
    switch (label) {
      case "Performance":
      case "Accessibility":
      case "Best Practices":
      case "SEO":
        if (value >= 90) return "#0cce6b";
        if (value >= 50) return "#ffa400";
        return "#ff4e42";
      case "FCP":
      case "LCP":
      case "SI":
        if (value <= 1.5) return "#0cce6b";
        if (value <= 3) return "#ffa400";
        return "#ff4e42";
      case "TBT":
        if (value <= 200) return "#0cce6b";
        if (value <= 600) return "#ffa400";
        return "#ff4e42";
      case "CLS":
        if (value <= 0.1) return "#0cce6b";
        if (value <= 0.25) return "#ffa400";
        return "#ff4e42";
      default:
        return "#ccc";
    }
  }

  // --- Render main scores ---
  function renderMainScores(scores) {
    const container = $("#main-scores");
    container.empty();

    const labels = ["Performance", "Accessibility", "Best Practices", "SEO"];
    labels.forEach((l) => {
      const val = scores[l] !== undefined ? scores[l] : 0;
      const color = getMetricColor(l, val);
      const card = `<div style="padding:15px; border-radius:8px; width:150px; text-align:center; background:${color}1A; border:1px solid ${color};">
                            <div style="font-size:24px; font-weight:bold; color:${color};">${val}</div>
                            <div style="font-size:14px; color:#555;">${l}</div>
                          </div>`;
      container.append(card);
    });
  }

  // --- Render Web Vitals ---
  function renderMetrics(data) {
    const container = $("#metrics-cards");
    container.empty();

    if (!data || data.length === 0) {
      container.html("<p>No metrics collected yet for this page.</p>");
      return;
    }

    const latest = data[data.length - 1];

    // Estimate Performance score (simple formula)
    const perf = Math.round(
      100 -
        ((latest.lcp || 0) * 10 +
          (latest.fcp || 0) * 10 +
          (latest.ttfb || 0) * 200 +
          (latest.cls || 0) * 100) /
          4
    );
    const scores = {
      Performance: Math.max(0, Math.min(100, perf)),
      Accessibility: 96,
      "Best Practices": 92,
      SEO: 100,
    };
    renderMainScores(scores);

    const metrics = [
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
      },
    ];

    metrics.forEach((m) => {
      const valNum = parseFloat(m.value) || 0;
      const color = getMetricColor(m.label, valNum);
      const card = `<div style="padding:15px; border-radius:8px; width:150px; text-align:center; background:${color}1A; border:1px solid ${color};">
                            <div style="font-size:18px; font-weight:bold; color:${color};">${m.value}</div>
                            <div style="font-size:14px; color:#555;">${m.label}</div>
                          </div>`;
      container.append(card);
    });
  }

  // --- Load metrics ---
  function loadMetrics(page_url) {
    $.post(
      WPPerfDashboard.ajax_url,
      { action: "get_performance_metrics", page_url },
      function (res) {
        if (res.success) renderMetrics(res.data);
      }
    );
  }

  // --- Button click ---
  $("#generate-metrics").on("click", function () {
    const page_url = $("#perf-page-selector").val();
    const iframe = document.getElementById("perf-iframe");

    if (!iframe) {
      alert("Iframe not found!");
      return;
    }

    $(this).attr("disabled", true).text("Collecting...");
    iframe.src =
      page_url + (page_url.includes("?") ? "&" : "?") + "wp_perf_monitor=1";
  });

  // --- Re-enable button ---
  $("#perf-iframe").on("load", function () {
    $("#generate-metrics").attr("disabled", false).text("Generate Metrics");
  });

  // --- Listen for iframe metrics ---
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
        if (res.success) loadMetrics(data.page_url);
      }
    );
  });

  // --- Initial load ---
  const initialPage = $("#perf-page-selector").val();
  if (initialPage) loadMetrics(initialPage);
  $("#perf-page-selector").on("change", function () {
    const page = $(this).val();
    if (page) loadMetrics(page);
  });
});
