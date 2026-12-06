<?php

namespace App\Models;

use Database\Factories\CollaborationInquiryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollaborationInquiry extends Model
{
    /** @use HasFactory<CollaborationInquiryFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'organization',
        'email',
        'phone',
        'segment',
        'interest_area',
        'message',
        'status',
    ];
}
