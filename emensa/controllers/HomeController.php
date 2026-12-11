<?php
/**
 * Praktikum DBWT. Autoren:
 * Khashman Alturki
 * Team: 605
 * Meilenstein 4, Aufgabe 8: Hauptseite der E-Mensa
 */

require_once dirname(__DIR__) . '/models/gericht.php';

class HomeController
{
    public function index(RequestData $request) {
        // Whitelist: nur 'ASC' oder 'DESC' gehen an das Model
        $sortierung = (($request->query['sort'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';

        $gerichte  = db_gericht_mit_allergenen($sortierung);
        $allergene = db_allergene_von_gerichten(array_column($gerichte, 'id'));

        return view('home', [
            'gerichte'           => $gerichte,
            'allergene'          => $allergene,
            'anzahlSpeisen'      => db_gericht_anzahl(),
            'sortierung'         => $sortierung,
            'naechsteSortierung' => ($sortierung === 'ASC') ? 'desc' : 'asc',
        ]);
    }

    public function debug(RequestData $request) {
        return view('debug');
    }
}
