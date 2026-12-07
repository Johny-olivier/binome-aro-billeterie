<?php

declare(strict_types=1);

/**
 * Routes système : page provisoire du socle.
 * La route `/` sera remplacée par le catalogue public à l'étape B2-15.
 */

Flight::route('GET /', function (): void {
    Flight::render('provisoire', ['titre' => 'BilleterieApp'], 'contenu');
    Flight::render('layouts/principal', ['titre' => 'BilleterieApp']);
});
