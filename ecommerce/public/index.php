<?php

require __DIR__ . '/../vendor/autoload.php';

Flight::route('GET /', function () {
    echo 'FlightPHP fonctionne !';
});

Flight::start();
