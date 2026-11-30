<?php
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/controllers/TripController.php';

Database::startDbSession();

$controller = new TripController();
$controller->handleRequest();