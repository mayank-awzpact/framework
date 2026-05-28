<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApnokacaCategory extends Model
{
    use HasFactory;

    protected $table = 'apnokaca_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'status'
    ];


   public function posts()
{
    return $this->hasMany(ApnokacaPost::class, 'category', 'id');
}

    public function meta()
    {
        return $this->hasOne(ApnokacaMeta::class, 'category_id', 'id');
    }
}
