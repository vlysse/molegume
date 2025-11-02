<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../vendor/autoload.php';
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    header("Access-Control-Allow-Origin: *");  // Accepte toutes les origines
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");  // Méthodes autorisées
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");  // En-têtes autorisés
    exit(0);  // Arrêter le traitement de la requête OPTIONS
}
use App\App;
use App\Controllers\acController;
use App\Controllers\homeController;
use App\Controllers\prodController;
use App\Controllers\cartController;
use App\Controllers\adminController;
use App\Controllers\miscControllers;
session_start();
$config = require dirname(__DIR__ ). DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'config.php';
$dbconfig = $config['db'];
$app = new App([homeController::class, prodController::class, acController::class, cartController::class, adminController::class, miscControllers::class], $dbconfig);
$app -> run( $_SERVER['REQUEST_URI'],$_SERVER['REQUEST_METHOD']);
