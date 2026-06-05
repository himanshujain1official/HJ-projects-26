<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhishingLog extends Model
{
    protected $table = 'phishing_logs'; 
    protected $fillable = ['email', 'captured_password', 'ip_address'];
}
