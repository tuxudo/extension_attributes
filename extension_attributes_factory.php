<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Extension_attributes_model::class, function (Faker\Generator $faker) {
    $attrs = [
        ['name' => 'FileVault Status', 'result' => $faker->randomElement(['Enabled', 'Disabled']), 'category' => 'Security', 'datatype' => 'string'],
        ['name' => 'SIP Status', 'result' => 'Enabled', 'category' => 'Security', 'datatype' => 'string'],
        ['name' => 'Battery Cycle Count', 'result' => (string) $faker->numberBetween(50, 800), 'category' => 'Hardware', 'datatype' => 'integer'],
        ['name' => 'Last User', 'result' => 'demo', 'category' => 'Inventory', 'datatype' => 'string'],
        ['name' => 'Gatekeeper Status', 'result' => 'App Store and identified developers', 'category' => 'Security', 'datatype' => 'string'],
        ['name' => 'macOS Version', 'result' => $faker->randomElement(['14.7', '15.2', '15.3']), 'category' => 'Inventory', 'datatype' => 'string'],
        ['name' => 'SSV Enabled', 'result' => $faker->randomElement(['true', 'false']), 'category' => 'Security', 'datatype' => 'string'],
    ];
    $a = $faker->randomElement($attrs);

    return [
        'displayname' => $a['name'],
        'result' => $a['result'],
        'displayincategory' => $a['category'],
        'datatype' => $a['datatype'],
    ];
});
