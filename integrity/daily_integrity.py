import os, sys
from pymongo import MongoClient
from minio import Minio
from dotenv import load_dotenv
load_dotenv()

MONGO_URI = os.getenv("MONGO_URI","mongodb://localhost:27017")
DB = os.getenv("MONGO_DB","portal")
client = MongoClient(MONGO_URI)[DB]

minio = Minio("localhost:9000", access_key="minioadmin", secret_key="minioadmin123", secure=False)
bucket = os.getenv("MINIO_BUCKET","assets")

def exists(key):
    try:
        minio.stat_object(bucket, key); return True
    except: return False

def main():
    orphaned = 0
    for a in client.assets.find({}):
        if not exists(a["objectKey"]):
            client.assets.update_one({"_id": a["_id"]}, {"$set":{"status":"orphaned"}})
            orphaned += 1
    print(f"Integrity: orphaned flagged={orphaned}")

if __name__ == "__main__":
    main()
