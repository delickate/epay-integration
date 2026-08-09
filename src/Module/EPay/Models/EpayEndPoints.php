<?php

namespace Modules\EPay\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EpayEndPoints extends Model
{
    protected $table = 'epay_end_points';
    protected $primaryKey = 'id';
    //public $incrementing = false;
    //public $timestamps = false;

    protected $fillable = [
        'id',
        'method',
        'base_url',
        'remaining_url',
        'payloads',
        'created_at',
        'deleted_by',
        'deleted_at',
    ];

     protected $casts = [
        'deleted_at' => 'datetime',
    ];
}
