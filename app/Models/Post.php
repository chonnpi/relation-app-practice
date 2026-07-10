<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    //1対多comments
    public function comments()
    {
        return $this->hasmany(Comment::class);
    }
    //多対多tags
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
