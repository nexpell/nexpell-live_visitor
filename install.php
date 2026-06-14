<?php

if (!function_exists('safe_query')) {
    die('Access denied');
}

global $plugin;

PluginInstallerHelper::install([

    'modulname'  => 'live_visitor',
    'name'       => 'Live Visitor',
    'version'    => (string)($plugin['version'] ?? '0.0.0'),
    'author'     => 'T-Seven',
    'website'    => 'https://www.nexpell.de',
    'path'       => 'includes/plugins/live_visitor/',

    'admin_file' => '',
    'index_link' => 'live_visitor',
    'sidebar'    => 'deactivated',

    'languages' => [
        'plugin_info_live_visitor' => [
            'de' => 'Mit diesem Plugin könnt ihr eure Live-Besucher, Who is Online und Besucherstatistiken anzeigen lassen.',
            'en' => 'With this plugin you can display your live visitors, Who is Online and visitor statistics.',
            'it' => 'Con questo plugin puoi visualizzare i visitatori in tempo reale, Who is Online e le statistiche dei visitatori.'
        ]
    ],

    'permissions' => [
        'live_visitor'
    ],

    'website_navigation' => [
        [
            'url'        => 'index.php?site=live_visitor',
            'mnavID'     => 3,
            'sort'       => 1,
            'indropdown' => 1,
            'labels' => [
                'de' => 'Live-Besucher',
                'en' => 'Live Visitors',
                'it' => 'Visitatori in tempo reale'
            ]
        ]
    ]

]);
