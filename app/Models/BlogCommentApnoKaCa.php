<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCommentApnoKaCa extends Model
{
    use HasFactory;

    protected $table = 'blog_comment_apno_ka_ca';

    protected $fillable = [
        'name',
        'email',
        'comment',
        'post_id',
    ];

    public function post()
    {
        return $this->belongsTo(ApnokacaPost::class, 'post_id', 'id')->withDefault();
    }
}
