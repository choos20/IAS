<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtpAttempt extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $primaryKey = 'email';
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'email',
        'attempts',
        'last_attempt',
    ];
}
