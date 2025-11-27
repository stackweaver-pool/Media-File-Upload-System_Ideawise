# Media File Upload System (Web + Mobile + Backend)

A cross-platform media upload system supporting:

- Chunked uploads (1MB)
- Resume support (Redis tracker)
- Concurrent uploads (client-side)
- Magic number file validation
- File deduplication (MD5)
- Cleanup of incomplete uploads
- Cleanup of old files
- Rate-limiting
- Audit logging
- Web (React) + Mobile (React Native) + PHP/Symfony backend

---

## 📦 Backend Stack

- Symfony 6.4 LTS
- Doctrine ORM 3.x
- Redis (resumable chunk tracking)
- MySQL 8 (file session storage)
- Predis client

---

## 🚀 API Endpoints

### 1. Initiate upload
`POST /api/uploads/initiate`

### 2. Upload chunk
`POST /api/uploads/{uploadId}/chunk?index=N`

Binary body = chunk content.

### 3. Finalize upload
`POST /api/uploads/{uploadId}/finalize`

### 4. Poll status
`GET /api/uploads/{uploadId}/status`

---

## 🧹 Cleanup

php bin/console uploads:cleanup


Handles:
- Incomplete uploads older than 30 mins
- Stored files older than 30 days

---

## 🧪 Testing

Unit tests target:
- ChunkReceiver
- UploadInitiator
- MagicNumberValidator
- UploadFinalizer
- StatusService

E2E workflow:
1. Initiate
2. Upload chunks
3. Finalize
4. Poll status

---

## 🗂 Folder structure (src)

Controller/
DTO/
Entity/
Enum/
Infrastructure/
Logging/
Repository/
Security/
Service/
Storage/
Upload/


---

## 🛠 Environment

DATABASE_URL=mysql://root:@127.0.0.1:3306/media_upload
REDIS_DSN=redis://127.0.0.1:6379