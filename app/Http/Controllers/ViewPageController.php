<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
class ViewPageController extends Controller
{
    public  function index(){

         return view('blogs.index');

      }
    public  function contact(){


        return view('blogs.contact');

     }

 public   function about(){


        return view('blogs.about');
    }

 public   function article(){
    //  $query = Post::query();
    //    $posts = $query->where('status','published')->latest()->paginate(5);
    // $results = DB::table('posts')->join('comments','posts.id','=','comments.post_id')->
    // join('users','comments.user_id','=','users.id')->
    // select('posts.title as post_title','posts.content as post_content','comments.body as comment_body','users.name as user_name');
       $posts = Post::with('user','comments.user')->where('status','published')->latest()->paginate(5);
        return view('blogs.article',compact('posts'));
    }

public function category(){

    $categories = Category::latest()->paginate(10);
    return view('blogs.category',compact('categories'));
}



}

