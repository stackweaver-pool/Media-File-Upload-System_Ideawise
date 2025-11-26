<?php
// backend/src/Enum/UploadStatus.php

namespace App\Enum;

enum UploadStatus: string
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
}
