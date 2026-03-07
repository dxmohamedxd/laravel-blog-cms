<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Console\Input\Input;
use App\Helpers\EnumHelper;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        //   $user = auth()->user();
          $search = $request->input('search');

            $this->authorize('viewAny',Post::class);
            $user=auth()->user();
            $posts = Post::query()->when(auth()->user()->role==='author',function($q){
                $q->where('user_id',auth()->id());
            })->latest()->paginate(5);

            return view('posts.index',compact('posts','user'));
    }
    public function revert(Post $post){
       $this->authorize('revertToDraft',$post);
       $post->update(['status'=>Post::STATUS_DRAFT]);
       return back()->with('success','Sent For Review');
    }
    public  function submit(Post $post){
        $this->authorize('draft',$post);
        $post->update(['status'=>Post::STATUS_PENDING]);
      return back()->with('success','Sent For Review');
    }
     function publish(Post $post){

         $this->authorize('publish',$post);
         $post->update(['status'=>Post::STATUS_PUbLISHED,'published_at'=>now()]);

         return redirect()->back()->with('success','Updated Post Status');
     }
      function unpublish(Post $post){
       $this->authorize('unpublish',$post);
       $post->update(['status'=>Post::STATUS_DRAFT,'published_at'=>null]);
        return redirect()->back()->with('success','Unpublished');

      }
     public function search(Request $request){

    }
    /**
     * Show the form for creating a new resource.
     */
    public function create(User $user)
    {
       $this->authorize('create',Post::class);
    //    $this->authorize('view',Post::class);
       $statuses = EnumHelper::getEnumValue('posts','status');
       $categories = Category::get();
        // $this->authorize('create');
      return view('posts.create',compact('statuses','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

     $validated = $request->validate([
        'title'       =>       'required|string|max:10',
        'content'     =>        'required|string|min:20',
        'category_id' =>        'required|
                                 integer|exists:categories,id',

         'status'     =>        'required|string',
       ]);
         $validated['user_id']= auth()->id();

          Post::create($validated);

        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //   $this->authorize('view',$post);
        //   $posts = Post::with('user')->latest()->paginate(5);
        //  return view('posts.index',compact('posts'));

    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
   $this->authorize('update',$post);


    $statuses = EnumHelper::getEnumValue('posts','status');
    $categories = Category::get();
    return view('posts.edit',compact('post','categories','statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {

        $validated = $request->validate([
      'title'       =>       'required|string|',
        'content'     =>        'required|string|',
        'category_id' =>        'required|
                                 integer|exists:categories,id',

         'status'     =>        'string',
       ]);
       $post->update($validated);
       return redirect()->route('posts.index')->with('success','Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete',$post);
         $post->delete();
         return redirect()->route('posts.index')->with('success','deleted');
    }
}
