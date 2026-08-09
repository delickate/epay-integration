<?php

namespace Modules\EPay\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EpayLogs extends Model
{
    use SoftDeletes;

    protected $table = 'epay_logs';
    protected $primaryKey = 'id';

    protected $fillable = [
        'request_url',
        'request_headers',
        'request_body',
        'request_method',
        'http_code',
        'response',
        'deleted_by',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];
}
