<?php

use App\Controllers\InterventionController;
use App\Controllers\HomeController;

Flight::route('GET /', [HomeController::class, 'index']);
Flight::route('GET /intervention/ajouter',  [InterventionController::class, 'create']);
Flight::route('POST /intervention/store',   [InterventionController::class, 'store']);

Flight::route('GET /liste',                 [InterventionController::class, 'listeParJour']);