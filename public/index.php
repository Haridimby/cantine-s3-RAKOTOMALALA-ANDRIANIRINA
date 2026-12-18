<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Saisies.php';

use App\Controllers\ReservationController;

Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('GET /', [ReservationController::class, 'accueil']);
Flight::route('POST /reserver', [ReservationController::class, 'reserver']);

Flight::start();
