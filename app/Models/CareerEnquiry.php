<?php

namespace App\Models;

use App\Models\BaseModel;

class CareerEnquiry extends BaseModel
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'department',
        'location',
        'message',
        'resume',
        'status',
        'remark'
    ];
}
