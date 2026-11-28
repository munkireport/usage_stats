<?php

/**
 * usage_stats module class
 *
 * @package munkireport
 * @author tuxudo
 **/
class Usage_stats_controller extends Module_controller
{

    /*** Protect methods with auth! ****/
    function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }

    /**
    * Default method
    * @author AvB
    *
    **/
    function index()
    {
        echo "You've loaded the usage_stats module!";
    }

    /**
     * Columns allowed for get_scroll_widget (identifier spliced into SQL).
     * No stock widgets call this endpoint today; keep a tight categorical allowlist.
     *
     * @return array
     */
    private function scroll_widget_allowed_columns()
    {
        return [
            'thermal_pressure',
            'gpu_name',
            'kern_bootargs',
            'load_avg',
        ];
    }

    /**
     * Sanitize and allowlist a scroll-widget column name.
     *
     * @param string $column
     * @return string|null
     */
    private function sanitize_scroll_widget_column($column)
    {
        $column = preg_replace('/[^A-Za-z0-9_]+/', '', (string) $column);
        if ($column === '' || ! in_array($column, $this->scroll_widget_allowed_columns(), true)) {
            return null;
        }

        return $column;
    }

     /**
     * Get data for scroll widget
     *
     * @return void
     * @author tuxudo
     **/
    public function get_scroll_widget($column)
    {
        $column = $this->sanitize_scroll_widget_column($column);
        if ($column === null) {
            jsonView([]);
            return;
        }

        $sql = "SELECT COUNT(CASE WHEN `".$column."` <> '' AND `".$column."` IS NOT NULL THEN 1 END) AS count, `".$column."` 
                FROM usage_stats
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                AND `".$column."` <> '' AND `".$column."` IS NOT NULL 
                GROUP BY `".$column."`
                ORDER BY count DESC";

        $queryobj = new Usage_stats_model;
        jsonView($queryobj->query($sql));
    }

    /**
     * Get Thermal Pressure counts for button widget
     *
     * Returns JSON in the form:
     * [{ "label": "Nominal", "count": 123 }, ...]
     *
     * @return void
     **/
    public function get_thermal_pressure_stats()
    {
        $sql = "SELECT
                    COUNT(*) AS count,
                    CASE
                        WHEN LOWER(thermal_pressure) = 'nominal' THEN 'Nominal'
                        WHEN LOWER(thermal_pressure) = 'moderate' THEN 'Moderate'
                        WHEN LOWER(thermal_pressure) = 'heavy' THEN 'Heavy'
                        WHEN LOWER(thermal_pressure) = 'critical' THEN 'Critical'
                        ELSE 'Unknown'
                    END AS label
                FROM usage_stats
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                AND thermal_pressure <> '' AND thermal_pressure IS NOT NULL
                GROUP BY label
                ORDER BY count DESC";

        $queryobj = new Usage_stats_model;
        jsonView($queryobj->query($sql));
    }

    /**
     * CPU usage buckets from cpu_idle (at last report).
     * Thresholds match tab/listing labels: High >= 70%, Medium >= 30%, Low < 30%.
     **/
    public function get_cpu_usage_stats()
    {
        $sql = "SELECT
                    COUNT(*) AS count,
                    CASE
                        WHEN cpu_idle IS NULL OR cpu_idle = '' THEN 'Unknown'
                        WHEN (100 - CAST(cpu_idle AS DECIMAL(10,2))) >= 70 THEN 'High'
                        WHEN (100 - CAST(cpu_idle AS DECIMAL(10,2))) >= 30 THEN 'Medium'
                        ELSE 'Low'
                    END AS label
                FROM usage_stats
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                GROUP BY label
                ORDER BY count DESC";

        $queryobj = new Usage_stats_model;
        jsonView($queryobj->query($sql));
    }

    /**
     * Package watts buckets (at last report).
     * Thresholds match tab/listing labels: High >= 20W, Medium >= 5W, Low < 5W.
     **/
    public function get_package_watts_stats()
    {
        $sql = "SELECT
                    COUNT(*) AS count,
                    CASE
                        WHEN package_watts IS NULL THEN 'Unknown'
                        WHEN package_watts >= 20 THEN 'High'
                        WHEN package_watts >= 5 THEN 'Medium'
                        ELSE 'Low'
                    END AS label
                FROM usage_stats
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                GROUP BY label
                ORDER BY count DESC";

        $queryobj = new Usage_stats_model;
        jsonView($queryobj->query($sql));
    }

    /**
     * GPU busy buckets (at last report). gpu_busy is 0-1 ratio.
     * Thresholds match tab/listing labels: High >= 70%, Medium >= 30%, Low < 30%.
     **/
    public function get_gpu_busy_stats()
    {
        $sql = "SELECT
                    COUNT(*) AS count,
                    CASE
                        WHEN gpu_busy IS NULL THEN 'Unknown'
                        WHEN (gpu_busy * 100) >= 70 THEN 'High'
                        WHEN (gpu_busy * 100) >= 30 THEN 'Medium'
                        ELSE 'Low'
                    END AS label
                FROM usage_stats
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                GROUP BY label
                ORDER BY count DESC";

        $queryobj = new Usage_stats_model;
        jsonView($queryobj->query($sql));
    }

    /**
     * Load average buckets from 1-minute value (at last report).
     * Thresholds match tab/listing labels: High >= 8, Elevated >= 4, Normal < 4.
     **/
    public function get_load_avg_stats()
    {
        $sql = "SELECT
                    COUNT(*) AS count,
                    CASE
                        WHEN load_avg IS NULL OR load_avg = '' THEN 'Unknown'
                        WHEN CAST(load_avg AS DECIMAL(10,2)) >= 8 THEN 'High'
                        WHEN CAST(load_avg AS DECIMAL(10,2)) >= 4 THEN 'Elevated'
                        ELSE 'Normal'
                    END AS label
                FROM usage_stats
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                GROUP BY label
                ORDER BY count DESC";

        $queryobj = new Usage_stats_model;
        jsonView($queryobj->query($sql));
    }

    /**
     * Retrieve data in json format
     *
     **/
    public function get_data($serial_number = '')
    {
        $obj = new View();
        $usage = new Usage_stats_model($serial_number);
        $obj->view('json', array('msg' => $usage->rs));
    }

} // END class Usage_stats_controller
