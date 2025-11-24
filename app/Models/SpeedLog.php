<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpeedLog extends Model
{   
    use HasFactory;
    protected $fillable = [
        'isp',
        'internal_ip',
        'external_ip',
        'server_name',
        'server_location',
        'ping',
        'download',
        'upload',
        'result_url',
    ];
}
