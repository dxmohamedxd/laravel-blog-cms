<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Post;
class Category extends Model
{
    use HasFactory;
    // a category  can contain more then one article
    function posts(){
      return $this->hasMany(Post::class);
    }
    protected $fillable=['name','slug'];
}
