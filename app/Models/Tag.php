<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tag extends Model
{
    use HasFactory;
    //多対多posts
    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }
}
