<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Post;
use App\Models\User;
class Comment extends Model
{
    use HasFactory;
     // the comment belong to  an article
    function post(){
        return $this->belongsTo(Post::class);
    }
     // the comment belong to user
    function user(){
        return $this->belongsTo(User::class);
    }
   protected $fillable=['body','post_id','user_id'];
}
