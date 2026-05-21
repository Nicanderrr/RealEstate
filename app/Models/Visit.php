<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
        'estate_id',
        'visitor_id',
        'resident_id',
        'visit_code',
        'purpose',
        'qr_token_hash',
        'status',
        'expected_time',
        'expiry_time',
        'approved_at',
        'approved_by',
        'approved_by_role',
        'rejected_at',
    ];

    protected $casts = [
        'expected_time' => 'datetime',
        'expiry_time' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_CHECKED_OUT = 'checked_out';
    public const STATUS_EXPIRED = 'expired';

    public function estate()
    {
        return $this->belongsTo(Estate::class);
    }

    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }

    public function resident()
    {
        return $this->belongsTo(User::class, 'resident_id');
    }

    public function accessLog()
    {
        return $this->hasOne(AccessLog::class);
    }
}
