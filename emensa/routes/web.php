<?php
/**
 * Mapping of paths to controllers.
 * Note, that the path only supports one level of directory depth:
 *     /demo is ok,
 *     /demo/subpage will not work as expected
 */

return array(
    '/'             => "HomeController@index",
    "/demo"         => "DemoController@demo",
    '/db_connect'    => 'DemoController@db_connect',
    '/debug'        => 'HomeController@debug',
    '/error'        => 'DemoController@error',
    '/requestdata'   => 'DemoController@requestdata',

    '/requestdata/test/args/arg1/arg2'   => 'DemoController@requestdata',
    '/requestdata/test/args/arg3/arg4'   => 'DemoController@requestdata',

    // M4 Aufgabe 7: Blade-Übungen
    '/m4_7a_queryparameter' => 'ExampleController@m4_7a_queryparameter',
    '/m4_7b_kategorie'      => 'ExampleController@m4_7b_kategorie',
    '/m4_7c_gerichte'       => 'ExampleController@m4_7c_gerichte',
    '/m4_7d_layout'         => 'ExampleController@m4_7d_layout',
);
