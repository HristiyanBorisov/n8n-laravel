<?php

namespace App\Enums;

enum StatusEnum : string
{
    case PENDING = 'pending';

    case PROCESSING = 'processing';

    case COMPLETED = 'completed';

    case FAILED = 'failed';

    case TIMED_OUT = 'timed_out';
}
