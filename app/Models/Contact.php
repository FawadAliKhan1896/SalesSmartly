<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'company',
        'notes',
        'tags',
        'status',
        'user_id',
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
