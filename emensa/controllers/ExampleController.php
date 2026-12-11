<?php
/**
 * Praktikum DBWT. Autoren:
 * Khashman Alturki
 * Team: 605
 * Meilenstein 4, Aufgabe 7
 */

require_once dirname(__DIR__) . '/models/kategorie.php';
require_once dirname(__DIR__) . '/models/gericht.php';

class ExampleController
{
    // 7a) /m4_7a_queryparameter?name=...
    public function m4_7a_queryparameter(RequestData $rd) {
        $name = $rd->query['name'] ?? '';

        return view('examples.m4_7a_queryparameter', ['name' => $name]);
    }

    // 7b) /m4_7b_kategorie
    public function m4_7b_kategorie(RequestData $rd) {
        $kategorien = db_kategorie_namen_sortiert();

        return view('examples.m4_7b_kategorie', ['kategorien' => $kategorien]);
    }

    // 7c) /m4_7c_gerichte
    public function m4_7c_gerichte(RequestData $rd) {
        $gerichte = db_gericht_intern_ueber_2_euro();

        return view('examples.m4_7c_gerichte', ['gerichte' => $gerichte]);
    }

    // 7d) /m4_7d_layout?no=1 oder ?no=2 (ohne Parameter: 1)
    public function m4_7d_layout(RequestData $rd) {
        $no = $rd->query['no'] ?? '1';

        if ($no === '2') {
            return view('examples.pages.m4_7d_page_2', ['title' => 'Seite 2 – Speiseplan']);
        }
        return view('examples.pages.m4_7d_page_1', ['title' => 'Seite 1 – Willkommen']);
    }
}
