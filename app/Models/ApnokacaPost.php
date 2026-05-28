<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApnokacaPost extends Model
{
    use HasFactory;

    protected $table = 'apnokaca_posts';

    protected $fillable = [
        'blog_title',
        'blog_heading',
        'slug',
        'created_by_alias',
        'synopsis',
        'intro_image',
        'content',
        'image',
        'category',
        'type',
        'is_deleted',
        'status',
        'published_at',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'meta_image',
        'tags',
    ];

    public function category()
    {
        return $this->belongsTo(ApnokacaCategory::class, 'category', 'id');
    }

    public function categoryRelation()
    {
        return $this->belongsTo(ApnokacaCategory::class, 'category', 'id');
    }

    public function viewData()
    {
        return $this->hasOne(ApnoCaKaViewBlog::class, 'post_id', 'id');
    }

    public function meta()
    {
        return $this->hasOne(ApnokacaMeta::class, 'post_id', 'id');
    }

    public function getCategoryNameAttribute()
    {
        return $this->category->name ?? null;
    }

    public function comments()
    {
        return $this->hasMany(BlogCommentApnoKaCa::class, 'post_id', 'id');
    }
}
