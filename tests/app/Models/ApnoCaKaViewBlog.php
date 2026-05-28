<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApnoCaKaViewBlog extends Model
{
    use HasFactory;

    protected $table = 'apno_ca_ka_view_blogs';

    protected $fillable = ['post_id', 'view', 'like'];


    public function post()
    {
        return $this->belongsTo(ApnokacaPost::class, 'post_id', 'id');
    }
}
