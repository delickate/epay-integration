<?php

namespace Modules\EPay\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EpayClientInfo extends Model
{
    protected $table = 'epay_client_info';
    protected $primaryKey = 'epay_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'epay_id',
        'epay_client_id',
        'epay_client_secret_key',
        'epay_token_type',
        'epay_access_token',
        'epay_last_updated',
        'deleted_by',
        'deleted_at',
    ];

     protected $casts = [
        'deleted_at' => 'datetime',
    ];
}
