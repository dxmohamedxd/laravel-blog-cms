<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
     // return count user and post and category of items in chart formats
    function index(){
        $userCount =  User::count();
        $postCount = Post::count();
        $categoryCount = Category::count();

        return view('dashboard',compact('userCount','postCount','categoryCount'));
     }
}
