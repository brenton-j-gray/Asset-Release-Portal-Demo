<?php
namespace App;
use Aws\S3\S3Client;

class MinioClient {
  public static function s3() {
    return new S3Client([
      'version' => 'latest',
      'region'  => 'us-east-1',
      'endpoint'=> getenv('MINIO_ENDPOINT'),
      'credentials' => [
        'key'    => getenv('MINIO_KEY'),
        'secret' => getenv('MINIO_SECRET')
      ],
      'use_path_style_endpoint' => true
    ]);
  }
}
