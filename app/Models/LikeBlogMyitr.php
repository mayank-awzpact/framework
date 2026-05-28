<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LikeBlogMyitr extends Model
{
    use HasFactory;

    protected $table = 'like_blog_myitr';
    protected $fillable = ['post_id', 'like'];
}
