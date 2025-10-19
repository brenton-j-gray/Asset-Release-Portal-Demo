<?php
namespace App;

require_once __DIR__ . '/../vendor/autoload.php';

class AssetService {
  private $col;
  private $s3;
  private $bucket;

  public function __construct() {
    $this->col = MongoClient::db()->selectCollection('assets');
    $this->s3 = MinioClient::s3();
    $this->bucket = getenv('MINIO_BUCKET');
  }

  public function listAssets() {
    return $this->col->find([], ['sort'=>['_id'=>-1]])->toArray();
  }

  public function create($file, $name, $owner, $version) {
    $key = time() . "_" . preg_replace('/\s+/', '_', $file['name']);
    $this->s3->putObject([
      'Bucket' => $this->bucket,
      'Key'    => $key,
      'SourceFile' => $file['tmp_name'],
      'ContentType' => $file['type'] ?? 'application/octet-stream'
    ]);
    $doc = [
      'name' => $name ?: $file['name'],
      'owner'=> $owner ?: 'unassigned',
      'status' => 'uploaded',
      'version'=> $version ?: '1.0.0',
      'objectKey' => $key,
      'releaseVersion' => null,
      'releaseReadyDate' => null,
      'hotfixIncluded' => false,
      'createdAt'=> gmdate('c')
    ];
    $this->col->insertOne($doc);
    return $doc;
  }
  public function update($id, $patch) {
    if (!class_exists('MongoDB\\BSON\\ObjectId')) {
      throw new \RuntimeException('MongoDB extension not installed or enabled (ext-mongodb)');
    }
    $objectIdClass = 'MongoDB\\BSON\\ObjectId';
    $oid = new $objectIdClass($id);
    $this->col->updateOne(['_id'=>$oid], ['$set'=>$patch]);
      return $this->col->findOne(['_id'=>$oid]);
    }
  }
