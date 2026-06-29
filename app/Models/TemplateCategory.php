<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class TemplateCategory extends Model
{
    use HasUuid;

    protected $fillable = ['name'];

    public function templates()
    {
        return $this->hasMany(Template::class, 'category_id');
    }
}
