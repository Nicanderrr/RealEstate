<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'estate_id',
        'name',
        'phone',
        'email',
        'purpose',
    ];

    public function estate()
    {
        return $this->belongsTo(Estate::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }
}
