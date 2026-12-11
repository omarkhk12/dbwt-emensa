<?php

require_once dirname(__DIR__) . '/models/gericht.php';
require_once dirname(__DIR__) . '/models/kategorie.php';

class DemoController
{
    public function db_connect() {
        $data = db_gericht_select_all();
        // Frage Daten aus kategorie ab:
        // $data = db_kategorie_select_all();
        return view('demo.db_data', ['data' => $data]);
    }

    public function demo(RequestData $rd) {
        $vars = [
            'bgcolor' => $rd->query['bgcolor'] ?? 'ffffff',
            'name' => $rd->query['name'] ?? 'Dich',
            'rd' => $rd
        ];
        return view('demo.demo', $vars);
    }

    /**
     * error action for debug purposes
     * @throws Exception
     */
    public function error(RequestData $rd) {
        $test = $rd;
        throw new Exception("Not implemented".json_encode($test));
    }

    public function requestdata(RequestData $rd) {
        return view('demo.requestdata', ['rd' => $rd]);
    }
}
