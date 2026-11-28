<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Usage_stats_model::class, function (Faker\Generator $faker) {
    $clusters = [
        'E-Cluster0_active' => $faker->numberBetween(1, 40),
        'E-Cluster0_freq_Mhz' => $faker->numberBetween(600, 2000),
        'E-Cluster1_active' => $faker->numberBetween(1, 40),
        'E-Cluster1_freq_Mhz' => $faker->numberBetween(600, 2000),
        'P-Cluster0_active' => $faker->numberBetween(5, 90),
        'P-Cluster0_freq_Mhz' => $faker->numberBetween(2000, 4200),
        'P-Cluster1_active' => $faker->numberBetween(5, 90),
        'P-Cluster1_freq_Mhz' => $faker->numberBetween(2000, 4200),
    ];

    $processes = [
        [
            'pid' => '1',
            'proc' => 'launchd',
            'usr' => 'root',
            'cpu' => '0',
            'memp' => '0.1',
            'mem' => '14 MB',
            'path' => '/sbin/launchd',
        ],
        [
            'pid' => (string) $faker->numberBetween(200, 900),
            'proc' => 'WindowServer',
            'usr' => '_windowserver',
            'cpu' => (string) $faker->numberBetween(1, 25),
            'memp' => (string) $faker->randomFloat(1, 0.5, 4),
            'mem' => $faker->numberBetween(100, 400) . ' MB',
            'path' => '/System/Library/PrivateFrameworks/SkyLight.framework/Resources/WindowServer',
        ],
        [
            'pid' => (string) $faker->numberBetween(1000, 5000),
            'proc' => 'Google Chrome',
            'usr' => 'demo',
            'cpu' => (string) $faker->numberBetween(1, 40),
            'memp' => (string) $faker->randomFloat(1, 1, 8),
            'mem' => $faker->numberBetween(200, 900) . ' MB',
            'path' => '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        ],
        [
            'pid' => (string) $faker->numberBetween(1000, 5000),
            'proc' => 'Finder',
            'usr' => 'demo',
            'cpu' => (string) $faker->numberBetween(0, 5),
            'memp' => (string) $faker->randomFloat(1, 0.2, 2),
            'mem' => $faker->numberBetween(50, 200) . ' MB',
            'path' => '/System/Library/CoreServices/Finder.app/Contents/MacOS/Finder',
        ],
    ];

    // UI shows CPU used as (100 - cpu_idle). Keep user+sys+idle = 100.
    $cpu_used = $faker->randomFloat(1, 5, 85);
    $cpu_user = round($cpu_used * $faker->randomFloat(2, 0.55, 0.85), 1);
    $cpu_sys = round($cpu_used - $cpu_user, 1);
    if ($cpu_sys < 0.1) {
        $cpu_sys = 0.1;
        $cpu_user = round($cpu_used - $cpu_sys, 1);
    }
    $idle = round(100 - $cpu_used, 1);

    // gpu_busy is a 0–1 ratio (tab/widgets multiply by 100).
    $gpu_busy = round($faker->randomFloat(3, 0.01, 0.85), 3);

    return [
        'timestamp' => $faker->dateTimeBetween('-1 day')->format('U'),
        'thermal_pressure' => $faker->randomElement(['Nominal', 'Fair', 'Serious', 'Critical']),
        'backlight_max' => 1024,
        'backlight_min' => 0,
        'backlight' => $faker->numberBetween(100, 1024),
        'keyboard_backlight' => $faker->numberBetween(0, 255),
        'ibyte_rate' => $faker->randomFloat(2, 0, 5000000),
        'ibytes' => $faker->numberBetween(1000000, 900000000),
        'ipacket_rate' => $faker->randomFloat(2, 0, 5000),
        'ipackets' => $faker->numberBetween(1000, 9000000),
        'obyte_rate' => $faker->randomFloat(2, 0, 2000000),
        'obytes' => $faker->numberBetween(1000000, 500000000),
        'opacket_rate' => $faker->randomFloat(2, 0, 3000),
        'opackets' => $faker->numberBetween(1000, 5000000),
        'rbytes_per_s' => $faker->randomFloat(2, 0, 80000000),
        'rops_per_s' => $faker->randomFloat(2, 0, 5000),
        'wbytes_per_s' => $faker->randomFloat(2, 0, 40000000),
        'wops_per_s' => $faker->randomFloat(2, 0, 3000),
        'rbytes_diff' => $faker->numberBetween(1000, 90000000),
        'rops_diff' => $faker->numberBetween(10, 90000),
        'wbytes_diff' => $faker->numberBetween(1000, 50000000),
        'wops_diff' => $faker->numberBetween(10, 50000),
        'package_watts' => $faker->randomFloat(2, 2, 35),
        'package_joules' => $faker->randomFloat(2, 10, 500),
        'freq_hz' => $faker->numberBetween(600000000, 4200000000),
        'freq_ratio' => $faker->randomFloat(2, 0.1, 1),
        'gpu_name' => $faker->randomElement(['Apple M4', 'Apple M3 Pro', 'Apple M2']),
        'gpu_freq_hz' => $faker->numberBetween(400000000, 1600000000),
        'gpu_freq_mhz' => $faker->randomFloat(1, 400, 1600),
        'gpu_freq_ratio' => $faker->randomFloat(2, 0.1, 1),
        'gpu_busy' => $gpu_busy,
        'kern_bootargs' => '',
        'clusters' => json_encode($clusters),
        'processes' => json_encode($processes),
        'cpu_idle' => $idle,
        'cpu_sys' => $cpu_sys . '%',
        'cpu_user' => $cpu_user . '%',
        'load_avg' => $faker->randomFloat(2, 0.2, 6) . ', ' . $faker->randomFloat(2, 0.2, 5) . ', ' . $faker->randomFloat(2, 0.2, 4),
    ];
});
