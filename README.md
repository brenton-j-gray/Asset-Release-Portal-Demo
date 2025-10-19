# Asset Release Portal — Demo

This is a small, end‑to‑end demo of an “Asset Release Portal” that lets you upload binary assets, store the files in S3‑compatible object storage (MinIO), track metadata in MongoDB, and run a daily integrity check. A minimal Hack/HHVM script is included to validate asset shapes during pipelines.

The project is intentionally lightweight and focuses on clear, local development workflows.

**Repo Layout**
- `docker-compose.yml:1` — local MongoDB and MinIO services.
- `api-php/:1` — PHP API (Composer, Dotenv, MongoDB driver, AWS SDK for S3/MinIO).
- `client-react/:1` — React + Vite web UI (upload and list assets).
- `integrity/:1` — Python integrity job that flags orphaned objects in storage.
- `hack/validate_asset.hack:1` — optional Hack validator for asset JSON.

**Tech Stack**
- Backend: PHP 8.x, Composer, `mongodb/mongodb`, `aws/aws-sdk-php`, `vlucas/phpdotenv`.
- Frontend: React + Vite (development server with HMR).
- Storage: MinIO (S3 compatible).
- Database: MongoDB.
- Integrity job: Python 3.x using `minio` and `pymongo`.
- Optional validation: Hack/HHVM script for shape checks.

**Data Model**
Assets are stored in MongoDB with fields like the following (see `api-php/src/AssetService.php:1`).
- `name` string
- `owner` string
- `status` string (e.g., `uploaded`, `orphaned`)
- `version` string (semantic version string)
- `objectKey` string (MinIO object key)
- `releaseVersion` nullable string
- `releaseReadyDate` nullable string
- `hotfixIncluded` boolean
- `createdAt` ISO‑8601 string
- `_id` MongoDB ObjectId (server‑generated)

The frontend reads/creates assets via a simple REST API. The integrity job flags documents whose `objectKey` no longer exists in MinIO as `status = "orphaned"` (see `integrity/daily_integrity.py:1`).

**Quick Start (Local)**
Prerequisites: Docker, PHP 8.2+, Composer, Node 18+, Python 3.10+ (or newer). HHVM is optional.

1) Start infra (MongoDB + MinIO)
- From repo root: `docker compose up -d` (see `docker-compose.yml:1`).
- MinIO console: http://127.0.0.1:9001 (user: `minioadmin`, pass: `minioadmin123`).
- Create a bucket named `assets` in MinIO.

2) Configure API
- Copy or edit environment variables in `api-php/.env:1` (defaults are provided):
  - `MONGO_URI` (e.g., `mongodb://localhost:27017`)
  - `MONGO_DB` (e.g., `portal`)
  - `MINIO_ENDPOINT` (e.g., `http://localhost:9000`)
  - `MINIO_KEY` / `MINIO_SECRET` (match MinIO credentials)
  - `MINIO_BUCKET` (e.g., `assets` — must exist)
- Install dependencies:
  - `cd api-php`
  - `composer install` (or `php composer.phar install`)
- Run the dev server (built‑in PHP server):
  - `php -S 127.0.0.1:8080 -t public`

3) Run the frontend
- `cd client-react`
- `npm install`
- `npm run dev`
- Open the printed local URL. The UI calls the API at `http://127.0.0.1:8080` (see `client-react/src/pages/Upload.jsx:1`, `client-react/src/pages/List.jsx:1`).

4) Integrity job (optional)
- `cd integrity`
- Create a virtual env and install deps:
  - Windows (PowerShell):
    - `python -m venv .venv`
    - `.venv\Scripts\Activate.ps1`
  - macOS/Linux:
    - `python -m venv .venv`
    - `source .venv/bin/activate`
  - `pip install -r requirements.txt`
- Configure `integrity/.env:1` or rely on defaults.
- Run once: `python daily_integrity.py`.
- Schedule via cron/Task Scheduler to run daily in production‑like environments.

5) Hack validator (optional)
- Validate an asset JSON object shape with HHVM:
  - `echo '{"name":"n","objectKey":"k","status":"uploaded","version":"1.0.0"}' | hhvm hack/validate_asset.hack`

**API Overview**
The frontend expects the following minimal endpoints provided by the PHP API (served from `api-php/public/index.php:1` and services in `api-php/src/:1`).
- `GET /api/assets` — return an array of asset documents.
- `POST /api/assets` — multipart form upload with fields:
  - `file` (binary body)
  - `name` (optional display name)
  Returns the created document with keys like above.

Notes
- CORS is enabled in the PHP entrypoint for local development.
- The API uses MinIO via the AWS SDK S3 client (see `api-php/src/MinioClient.php:1`).
- MongoDB access is via the PHP MongoDB driver (see `api-php/src/MongoClient.php:1`).

**Environment Variables**
Backend (`api-php/.env:1`):
- `MONGO_URI` — e.g., `mongodb://localhost:27017`
- `MONGO_DB` — database name, e.g., `portal`
- `MINIO_ENDPOINT` — e.g., `http://localhost:9000`
- `MINIO_KEY`, `MINIO_SECRET` — MinIO credentials
- `MINIO_BUCKET` — existing bucket, e.g., `assets`

Integrity job (`integrity/.env:1`):
- `MONGO_URI`, `MONGO_DB`, `MINIO_BUCKET` (if overriding defaults)

**Troubleshooting**
- MongoDB connection failures
  - Ensure `docker compose up -d` is running and `MONGO_URI` points to it.
- MinIO upload failures
  - Ensure the `assets` bucket exists and credentials match `MINIO_KEY/SECRET`.
- PHP MongoDB extension
  - The driver is required. Install via `pecl install mongodb` and enable it in `php.ini` (restart your PHP server). Composer packages reference the extension.
- CORS or mixed content
  - Keep API on `http://127.0.0.1:8080` for local dev, or adjust the frontend fetch URLs accordingly.

**Production Notes**
- Replace development credentials; do not commit secrets.
- Use managed MongoDB and S3‑compatible storage with proper IAM policies.
- Put the PHP API behind a proper web server (e.g., nginx/Apache) and add authentication/authorization.
- Store artifacts in versioned buckets and add lifecycle policies if needed.

**License**
This is a demo repository; no license is provided. Add one if you intend to distribute.

