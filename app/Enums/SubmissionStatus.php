<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Approved = 'approved';
    case NeedsReview = 'needs_review';
    case Rejected = 'rejected';
}
