<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApnokacaMeta extends Model
{
    use HasFactory;

    protected $table = 'apnokaca_meta';
    protected $fillable = ['category_id', 'meta_title', 'meta_description', 'meta_tags', 'is_deleted'];

    public function category()
    {
        return $this->belongsTo(ApnokacaCategory::class, 'category_id');
    }
}
