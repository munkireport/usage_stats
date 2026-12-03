<h2><span data-i18n="usage_stats.processes"></span></h2>

<div id="processes-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
<div id="processes"></div>

<!--Brains live in usage_stats_tab; re-paint if that tab already ran before this chrome existed.-->
<script>
$(document).on('appReady', function() {
    if (typeof window.mrPaintUsageStatsProcesses === 'function') {
        window.mrPaintUsageStatsProcesses();
    }
});
</script>
