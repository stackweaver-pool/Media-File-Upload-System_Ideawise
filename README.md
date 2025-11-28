# Media File Upload System

A production-ready, cross-platform media file upload solution supporting web and mobile platforms with robust file handling, chunked uploads, resumable transfers, and comprehensive monitoring.

## 🎯 Features

### Core Functionality
- **Chunked Uploads**: Fixed 1MB chunks for reliable large file transfers
- **Resumable Uploads**: Automatic resume of interrupted uploads using Redis tracking
- **Concurrent Processing**: Up to 3 parallel chunk uploads per file
- **File Deduplication**: MD5 checksum-based deduplication to save storage
- **Smart Rate Limiting**: Per-operation rate limits (20 initiate, 60 chunks, 20 finalize per minute)

### File Validation
- **Client-Side**: Instant validation of file type, size (max 500MB), and quantity (max 10 files)
- **Server-Side**: Magic number validation for file type verification
- **MIME Type Whitelist**: Strict validation for `image/*` and `video/*` types
- **Supported Formats**: JPEG, PNG, GIF, WebP, MP4, WebM, MOV, AVI

### User Experience
- **Drag & Drop**: Intuitive file drop zone with visual feedback
- **Real-Time Progress**: Individual file progress bars with overall status
- **Pause/Resume/Cancel**: Full control over upload operations
- **Error Handling**: Categorized error messages (validation, network, rate-limit)
- **Upload History**: Persistent upload history with localStorage
- **Notifications**: Real-time toast notifications for user feedback

### Monitoring & Logging
- **Real-Time Dashboard**: Upload success rate, active uploads, system load
- **Audit Logging**: Request logging with IP, user agent, and operation type
- **System Metrics**: CPU and memory monitoring
- **Log Rotation**: Daily rotation with 30-day retention

### Security
- **Rate Limiting**: Per-IP rate limiting with automatic retry
- **File Type Validation**: Magic number detection prevents file type spoofing
- **CORS Configuration**: Secure cross-origin resource sharing
- **Input Sanitization**: Comprehensive DTO validation

## 🏗️ Architecture

### Tech Stack

**Backend (PHP/Symfony 6)**
- Symfony 6.4 LTS
- Doctrine ORM 3.x
- Redis (chunk tracking & rate limiting)
- PostgreSQL/MySQL (session storage)
- Monolog (logging)

**Frontend (React/TypeScript)**
- React 18 with TypeScript
- Vite (build tool)
- Material-UI (components)
- React Dropzone (file handling)
- Axios (HTTP client)

**Infrastructure**
- Redis for chunk tracking and rate limiting
- Organized file storage (by date: YYYY/MM/DD)
- Automatic cleanup of incomplete uploads (30 min) and old files (30 days)

## 📁 Project Structure

```
media-upload-system/
├── backend/                 # Symfony 6 backend
│   ├── src/
│   │   ├── Controller/      # API endpoints
│   │   ├── Service/         # Business logic
│   │   │   ├── Upload/      # Upload services
│   │   │   ├── Storage/     # File storage
│   │   │   └── Monitoring/  # Metrics & monitoring
│   │   ├── Entity/          # Doctrine entities
│   │   ├── DTO/             # Data transfer objects
│   │   ├── Security/        # Rate limiting
│   │   └── Logging/         # Audit logging
│   ├── config/              # Symfony configuration
│   ├── migrations/          # Database migrations
│   └── tests/               # PHPUnit tests
│
├── web-client/              # React web application
│   ├── src/
│   │   ├── api/             # API client
│   │   ├── components/      # React components
│   │   ├── hooks/           # Custom hooks
│   │   ├── services/        # Business logic
│   │   ├── pages/           # Page components
│   │   └── utils/           # Utilities
│   └── cypress/             # E2E tests
│
└── mobile-client/           # React Native app (in development)
```

## 🚀 Quick Start

### Prerequisites
- PHP 8.1+
- Node.js 18+
- Redis
- PostgreSQL/MySQL
- Composer
- npm/yarn

### Backend Setup

```bash
cd backend

# Install dependencies
composer install

# Configure environment
cp .env.example .env
# Edit .env with your database and Redis credentials

# Run migrations
php bin/console doctrine:migrations:migrate

# Start Symfony server
symfony server:start
# Or: php -S localhost:8000 -t public
```

### Frontend Setup

```bash
cd web-client

# Install dependencies
npm install

# Start development server
npm run dev
```

### Redis Setup

```bash
# Start Redis (Docker)
docker run -d -p 6379:6379 redis:alpine

# Or install locally
redis-server
```

## 📡 API Endpoints

### Initiate Upload
```http
POST /api/uploads/initiate
Content-Type: application/json

{
  "filename": "example.jpg",
  "sizeBytes": 1048576,
  "mimeType": "image/jpeg"
}

Response:
{
  "uploadId": "uuid",
  "chunkSizeBytes": 1048576,
  "totalChunks": 1
}
```

### Upload Chunk
```http
POST /api/uploads/{uploadId}/chunk?index=0
Content-Type: application/octet-stream

[Binary chunk data]

Response:
{
  "ok": true
}
```

### Finalize Upload
```http
POST /api/uploads/{uploadId}/finalize

Response:
{
  "uploadId": "uuid",
  "status": "completed",
  "checksum": "md5_hash",
  "storedPath": "/path/to/file",
  "completedAt": "2025-01-01T12:00:00Z"
}
```

### Get Upload Status
```http
GET /api/uploads/{uploadId}/status

Response:
{
  "uploadId": "uuid",
  "status": "uploading",
  "progress": 45,
  "uploadedChunks": 9,
  "totalChunks": 20
}
```

### Monitoring Metrics
```http
GET /api/monitoring/metrics

Response:
{
  "success": 150,
  "failed": 5,
  "active": 3,
  "successRate": 96.77,
  "systemLoad": {
    "cpu": 25.5,
    "memory": 52428800,
    "peakMemory": 67108864
  }
}
```

## 🧪 Testing

### Backend Tests
```bash
cd backend

# Run unit tests
composer test

# Run with coverage
composer run test:coverage

# View coverage report
open var/coverage/index.html
```

### Frontend Tests
```bash
cd web-client

# Run E2E tests
npm run test:e2e

# Run in headed mode
npm run test:e2e:headed
```

## 🧹 Maintenance

### Cleanup Command
```bash
cd backend

# Clean up incomplete uploads (30 min) and old files (30 days)
php bin/console uploads:cleanup
```

### Scheduled Cleanup
Add to cron:
```bash
# Run cleanup daily at 2 AM
0 2 * * * cd /path/to/backend && php bin/console uploads:cleanup
```

## 📊 Performance Metrics

### Target Metrics
- **First Load Time**: < 2s
- **Chunk Upload Latency**: < 300ms
- **File Reassembly Speed**: ≥ 50MB/s

### Rate Limits
- **Initiate Upload**: 20 requests/minute
- **Chunk Upload**: 60 requests/minute
- **Finalize Upload**: 20 requests/minute
- **Status Check**: 30 requests/minute

## 🔒 Security Considerations

1. **File Type Validation**: Magic number detection prevents MIME type spoofing
2. **Rate Limiting**: Per-IP rate limiting prevents abuse
3. **Input Validation**: Comprehensive DTO validation on all endpoints
4. **CORS**: Configured for specific origins
5. **File Size Limits**: 500MB maximum per file
6. **File Quantity Limits**: Maximum 10 files per batch

## 🐛 Troubleshooting

### Uploads Not Resuming
- Check Redis connection and persistence
- Verify chunk tracking keys in Redis
- Check browser localStorage for upload state

### Rate Limit Issues
- Increase rate limits in `RateLimiter.php` if needed
- Check Redis for rate limit keys: `rate:*:*`
- Monitor rate limit headers in responses

### File Validation Failures
- Verify file magic numbers match declared MIME type
- Check file size limits (500MB)
- Ensure file type is in whitelist

## 📝 Development Guidelines

### Commit Message Format
```
type(scope): subject

body (optional)

footer (optional)
```

Types: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`

### Code Style
- Backend: PSR-12
- Frontend: ESLint + Prettier
- PHPUnit for backend tests
- Cypress for E2E tests

## 🤝 Contributing

1. Create a feature branch
2. Make your changes
3. Write/update tests
4. Ensure all tests pass
5. Submit a pull request

## 📄 License

Proprietary - All rights reserved

## 👥 Authors

Senior Development Team

---

**Last Updated**: January 2025




