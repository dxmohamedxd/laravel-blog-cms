<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Comment;
class Post extends Model
{
    use HasFactory;


    const STATUS_DRAFT =  'draft' ;
   const STATUS_PENDING =  'pending' ;
   const STATUS_PUbLISHED=  'published' ;
   const STATUS_ARCHIVED=  'archived' ;
    protected $fillable    =
    [ 'title','content','user_id','category_id','status','published_at'];
    protected $casts = [
        'published_at' => 'datetime',
    ];
 // the article belongs to one user
     public function user(){
       return $this->belongsTo(User::class);
    }
    // the article belongs to one category
    function category(){
        return $this->belongsTo(Category::class);
    }
    // the article can more then one comment
    function comments(){
       return $this->hasMany(Comment::class) ;
    }

}
