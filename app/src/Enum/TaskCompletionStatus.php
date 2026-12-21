<?php

namespace App\Enum;

enum TaskCompletionStatus: string
{
    case ALL = 'all';
    case COMPLETED = 'completed';
    case NOT_COMPLETED = 'not_completed';
}
