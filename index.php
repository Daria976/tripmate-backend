<?php

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/models/TripModel.php';
require_once __DIR__ . '/controllers/TripController.php';

Database::startDbSession();

$db         = Database::getConnection();
$tripModel  = new TripModel($db);
$controller = new TripController($tripModel);
$controller->handleRequest();