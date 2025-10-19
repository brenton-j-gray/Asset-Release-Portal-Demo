<?php
namespace App;
use MongoDB\Client;

class MongoClient {
  public static function db() {
    $uri = getenv('MONGO_URI') ?: 'mongodb://localhost:27017';
    $db  = getenv('MONGO_DB')  ?: 'portal';
    $client = new Client($uri);
    return $client->selectDatabase($db);
  }
}
