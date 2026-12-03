// Shared severity thresholds — keep in sync with usage_stats_controller.php bucket endpoints
var USAGE_STATS_THRESHOLDS = {
    usage_high: 70,      // CPU / GPU % → danger
    usage_medium: 30,    // CPU / GPU % → warning
    watts_high: 20,      // package watts → warning
    watts_medium: 5,     // package watts → info
    load_high: 8,        // 1-min load avg → danger
    load_medium: 4       // 1-min load avg → warning
};

var usage_stats_usage_label_class = function(percent){
    if (percent >= USAGE_STATS_THRESHOLDS.usage_high) {
        return 'label-danger';
    }
    if (percent >= USAGE_STATS_THRESHOLDS.usage_medium) {
        return 'label-warning';
    }
    return 'label-success';
};

var usage_stats_watts_label_class = function(watts){
    if (watts >= USAGE_STATS_THRESHOLDS.watts_high) {
        return 'label-warning';
    }
    if (watts >= USAGE_STATS_THRESHOLDS.watts_medium) {
        return 'label-info';
    }
    return 'label-success';
};

var usage_stats_load_label_class = function(load1min){
    if (load1min >= USAGE_STATS_THRESHOLDS.load_high) {
        return 'label-danger';
    }
    if (load1min >= USAGE_STATS_THRESHOLDS.load_medium) {
        return 'label-warning';
    }
    return 'label-success';
};

var format_usage_stats_thermal_pressure = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text().trim();
    var thermalLower = colvar.toLowerCase();
    var labelClass = 'label-default';  // Default: Unknown = grey
    
    if (thermalLower === 'nominal') {
        labelClass = 'label-success';  // Nominal = green
    } else if (thermalLower === 'moderate') {
        labelClass = 'label-info';     // Moderate = blue
    } else if (thermalLower === 'heavy') {
        labelClass = 'label-warning';  // Heavy = yellow
    } else if (thermalLower === 'critical') {
        labelClass = 'label-danger';   // Critical = red
    }
    
    col.html('<span class="label ' + labelClass + '">' + colvar + '</span>')
}

var format_usage_stats_byte_rate = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar > 0){
        col.text(fileSize(parseFloat(colvar), 2)+'/s')
    } else {
        col.text("")
    }
}

var format_usage_stats_byte_size = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar > 0){
        col.text(fileSize(parseFloat(colvar), 2))
    } else {
        col.text("")
    }
}

var format_usage_stats_rate = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar > 0){
        col.text(parseFloat(colvar).toFixed(2)+'/s')
    } else {
        col.text("")
    }
}

var format_usage_stats_watts = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar !== "" && !isNaN(parseFloat(colvar))){
        var watts = parseFloat(colvar);
        col.html('<span class="label ' + usage_stats_watts_label_class(watts) + '">' + watts.toFixed(2) + ' Watts</span>')
    } else {
        col.text("")
    }
}

var format_usage_stats_mhz = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar > 0){
        col.text(((parseFloat(colvar)/1000000).toFixed(2))+'Mhz')
    } else {
        col.text("")
    }
}

var format_usage_stats_ghz = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar > 0){
        col.text(((parseFloat(colvar)/1000000000).toFixed(2))+'Ghz')
    } else {
        col.text("")
    }
}

var format_usage_stats_ratio = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar > 0){
        col.text((parseFloat(colvar*100)).toFixed(2)+'%')
    } else {
        col.text("")
    }
}

var format_usage_stats_cpu_idle = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar !== "" && !isNaN(parseFloat(colvar))){
        var value = parseFloat(colvar);
        var percent = value.toFixed(1);
        // Idle is inverted vs usage: high idle = low usage = success
        var labelClass = value >= (100 - USAGE_STATS_THRESHOLDS.usage_medium) ? 'label-success' :
                        value >= (100 - USAGE_STATS_THRESHOLDS.usage_high) ? 'label-warning' :
                        'label-danger';
        col.html('<span class="label ' + labelClass + '">' + percent + '%</span>')
    }
}

var format_usage_stats_cpu_usage_from_idle = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar !== "" && !isNaN(parseFloat(colvar))){
        var usageValue = 100 - parseFloat(colvar);
        var percent = usageValue.toFixed(1);
        col.html('<span class="label ' + usage_stats_usage_label_class(usageValue) + '">' + percent + '%</span>')
    }
}

var format_usage_stats_cpu_usage = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar !== "" && !isNaN(parseFloat(colvar))){
        var value = parseFloat(colvar);
        var percent = value.toFixed(1);
        col.html('<span class="label ' + usage_stats_usage_label_class(value) + '">' + percent + '%</span>')
    }
}

var format_usage_stats_gpu_busy = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    if (colvar !== "" && !isNaN(parseFloat(colvar))){
        var percentValue = parseFloat(colvar) * 100;
        var percent = percentValue.toFixed(1);
        col.html('<span class="label ' + usage_stats_usage_label_class(percentValue) + '">' + percent + '%</span>')
    }
}

var format_usage_stats_load_avg = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text().trim();
    if (colvar !== "" && !isNaN(parseFloat(colvar))){
        var load1min = parseFloat(colvar);
        col.html('<span class="label ' + usage_stats_load_label_class(load1min) + '">' + colvar + '</span>')
    }
}

// Listing filters for usage_stats report widget hash searches
// Boundaries match USAGE_STATS_THRESHOLDS / controller CASE buckets
var usage_stats_thermal_pressure_filter = function(colNumber, d){
    if (d.search.value.match(/^Critical$/i)) {
        d.columns[colNumber].search.value = '%ritical';
        d.search.value = '';
    } else if (d.search.value.match(/^Heavy$/i)) {
        d.columns[colNumber].search.value = '%eavy';
        d.search.value = '';
    } else if (d.search.value.match(/^Moderate$/i)) {
        d.columns[colNumber].search.value = '%oderate';
        d.search.value = '';
    } else if (d.search.value.match(/^Nominal$/i)) {
        d.columns[colNumber].search.value = '%ominal';
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_thermal_unknown$/i)) {
        if (!d.where || (typeof d.where === 'string' && d.where === '')) {
            d.where = [];
        }
        ['Nominal', 'Moderate', 'Heavy', 'Critical', 'nominal', 'moderate', 'heavy', 'critical'].forEach(function (label) {
            d.where.push({ table: 'usage_stats', column: 'thermal_pressure', operator: '!=', value: label });
        });
        d.search.value = '';
    }
}

var usage_stats_cpu_idle_filter = function(colNumber, d){
    // CPU usage is derived from idle: high usage (>= 70) => idle <= 30
    // Tablequery allows "< N", "> N", "<= N" (via = match), or BETWEEN
    var idleHighMax = 100 - USAGE_STATS_THRESHOLDS.usage_high;     // 30
    var idleMediumMax = 100 - USAGE_STATS_THRESHOLDS.usage_medium; // 70
    if (d.search.value.match(/^usage_stats_cpu_high$/)) {
        d.columns[colNumber].search.value = '<= ' + idleHighMax;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_cpu_medium$/)) {
        // Second clause must repeat the column (Tablequery prefixes only the first part)
        d.columns[colNumber].search.value = '> ' + idleHighMax + ' AND usage_stats.cpu_idle <= ' + idleMediumMax;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_cpu_low$/)) {
        d.columns[colNumber].search.value = '> ' + idleMediumMax;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_cpu_unknown$/)) {
        d.columns[colNumber].search.value = 'IS NULL';
        d.search.value = '';
    }
}

var usage_stats_package_watts_filter = function(colNumber, d){
    var high = USAGE_STATS_THRESHOLDS.watts_high;
    var medium = USAGE_STATS_THRESHOLDS.watts_medium;
    if (d.search.value.match(/^usage_stats_watts_high$/)) {
        d.columns[colNumber].search.value = '>= ' + high;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_watts_medium$/)) {
        d.columns[colNumber].search.value = '>= ' + medium + ' AND usage_stats.package_watts < ' + high;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_watts_low$/)) {
        d.columns[colNumber].search.value = '< ' + medium;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_watts_unknown$/)) {
        d.columns[colNumber].search.value = 'IS NULL';
        d.search.value = '';
    }
}

var usage_stats_gpu_busy_filter = function(colNumber, d){
    // gpu_busy is 0-1 ratio; Tablequery has no *100 — compare as fraction
    var high = USAGE_STATS_THRESHOLDS.usage_high / 100;     // 0.7
    var medium = USAGE_STATS_THRESHOLDS.usage_medium / 100; // 0.3
    if (d.search.value.match(/^usage_stats_gpu_high$/)) {
        d.columns[colNumber].search.value = '>= ' + high;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_gpu_medium$/)) {
        d.columns[colNumber].search.value = '>= ' + medium + ' AND usage_stats.gpu_busy < ' + high;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_gpu_low$/)) {
        d.columns[colNumber].search.value = '< ' + medium;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_gpu_unknown$/)) {
        d.columns[colNumber].search.value = 'IS NULL';
        d.search.value = '';
    }
}

var usage_stats_load_avg_filter = function(colNumber, d){
    // CAST of "1.23, 1.45, 1.67" uses the leading 1-minute value
    var high = USAGE_STATS_THRESHOLDS.load_high;
    var medium = USAGE_STATS_THRESHOLDS.load_medium;
    if (d.search.value.match(/^usage_stats_load_high$/)) {
        d.columns[colNumber].search.value = '>= ' + high;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_load_elevated$/)) {
        // >= 4 AND < 8 (BETWEEN 4 AND 7 drops 7.x that widget Elevated includes)
        d.columns[colNumber].search.value = '>= ' + medium + ' AND usage_stats.load_avg < ' + high;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_load_normal$/)) {
        d.columns[colNumber].search.value = '< ' + medium;
        d.search.value = '';
    } else if (d.search.value.match(/^usage_stats_load_unknown$/)) {
        d.columns[colNumber].search.value = 'IS NULL';
        d.search.value = '';
    }
}
