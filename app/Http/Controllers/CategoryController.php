<?php

namespace App\Http\Controllers;

use App\Models\Category;
// use Dotenv\Util\Str;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user= auth()->user();
        $this->authorize('viewAny',$user);
      $categories = Category::latest()->paginate(10);
      return view('categories.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
            'name'=>'required|unique:categories|string'
       ]);
       Category::create([
          'name'=> $request->name,
          'slug'=>Str::slug($request->name,'-')
       ]);
       return redirect()->route('categories.index')->with( 'success','category created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        // $category = Category::where('slug',slug)->firstOrFail();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
       return view('categories.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        // return $request->all();
    //       $request->validate([
    //        'name'=>'required',
    //        'slug'=>'required'
    //    ]);
       Category::find($category->id)->update([
            'name'=> $request->name,
          'slug'=>Str::slug($request->name,'-')
       ]);
        return redirect()->route('categories.index')->with('success',' category updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
          $category->delete();
      return redirect()->route('categories.index')->with('success','deleted');
    }
}
