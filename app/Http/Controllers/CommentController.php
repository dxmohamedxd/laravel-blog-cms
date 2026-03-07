<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        if(auth()->user()->role == 'admin'){
          $comments = Comment::with('user','post')->latest()->paginate(8);

        }else{
         $comments = Comment::whereHas('post',function($query) use ($user){
                $query->where('user_id',$user->id);
         })->with(['post','user'])->latest()->paginate(10);
        }
        return view('comments.index',compact('comments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('comments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
           'post_id'=>'required |exists:posts,id',
           'body'=>'required|string|max:1000'
          ]);
          Comment::create([
               'post_id'=>$request->post_id,
               'user_id'=>Auth::id(),
               'body'=>$request->body
          ]);
          return back()->with('success','Comment Has Been Sent Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
       return view('comments.edit',compact('comment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        // return $request->all();
    //    $request->validate([
    //        'post_id'=>'required',
    //        'body'=>'required|string|max:1000'
    //       ]);

          Comment::find($comment->id)->update( ['body'=>$request->body]);
          return redirect()->route('comments.index')->with('success',' Updated Comment Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
  return back()->with('success',' Deleted Comment');
    }
}
