<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasUuid;

    protected $fillable = [
        'category_id',
        'name',
        'content',
        'variables',
    ];

    protected $casts = [
        'variables' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(TemplateCategory::class, 'category_id');
    }
}
