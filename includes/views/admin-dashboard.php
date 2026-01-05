<div class="wrap">
    <h1>Site Performance Monitor</h1>
    <p>Select a page to view metrics:</p>

    <div style="margin-bottom:15px;">
        <select id="perf-page-selector">
            <?php foreach($pages as $p): ?>
                <option value="<?php echo esc_url(get_permalink($p->ID)); ?>"><?php echo esc_html(get_the_title($p->ID)); ?></option>
            <?php endforeach; ?>
        </select>
        <button id="generate-metrics" class="button button-primary">Generate Metrics</button>
    </div>

    <!-- Metrics -->
    <div id="metrics-summary" style="margin-top:20px;">
        <div id="main-scores" style="display:flex; gap:15px; flex-wrap:wrap;"></div>
        <h2 style="margin-top:30px;">Web Vitals</h2>
        <div id="metrics-cards" style="display:flex; gap:15px; flex-wrap:wrap;"></div>
        <p style="margin-top:10px; font-size:12px; color:#555;">
            Values are estimated and may vary. Performance score is calculated directly from these metrics.
        </p>
    </div>

    <!-- Hidden iframe for metrics collection -->
    <iframe id="perf-iframe" style="display:none;width:0;height:0;"></iframe>
</div>
