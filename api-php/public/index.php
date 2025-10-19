<?php
require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\AssetService;

// Load .env from project root (.. from /public)
$root = realpath(__DIR__ . '/..');
if ($root === false) {
  die(json_encode(['error' => 'Root path resolution failed']));
}
if (!is_file($root.'/.env')) {
  // Helpful log for Windows
  error_log("WARN: .env not found at $root/.env");
}

// Prefer safeLoad to avoid exceptions if .env missing
$dotenv = Dotenv::createImmutable($root);
$dotenv->safeLoad(); // won’t fatal if .env is absent

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// (optional) assert critical envs, with sensible defaults
$MONGO_URI = getenv('MONGO_URI') ?: 'mongodb://localhost:27017';
$MONGO_DB  = getenv('MONGO_DB')  ?: 'portal';
if (!$MONGO_URI) {
  http_response_code(500);
  echo json_encode(['error' => 'MONGO_URI missing']); exit;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$svc = new AssetService(); // will read envs via getenv()
