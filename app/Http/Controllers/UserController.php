<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Helpers\EnumHelper;
class UserController extends Controller
{
 public function index(){

    // if(auth()->user()->role === 'editor'){
    //      //
    //      $users = User::latest()->where('id','=',auth()->user()->id)->paginate(0);

    // }else{

    //      $users = User::latest()->where('id','!=',auth()->user()->id)->paginate(10);

    // }
       $this->authorize('viewAny',User::class);
       $users = User::query()->when(auth()->user()->role ==='author',
       function($q){
        $q->where('id',auth()->id());
       })->when(auth()->user()->role === 'admin',function($q){
        $q->where('id','!=',auth()->id());
       })->latest()->paginate(10);
    // $users = User::latest()->paginate(10);
       $roles = EnumHelper::getEnumValue('users','role');
    return view('users.index',compact('users','roles'));
 }

  public function  update(Request $request,User $user){
    //   $request->validate([
    //        'id'=>'required |exsits:users,id'
    //       ]);
    //    return $request->all();


    $this->authorize('update',$user);
     User::update($request->all());
     return redirect()->route('users.index')->with('success','Updated');
  }



  public function destroy(User $user){
    $this->authorize('delete',$user);
    $user->delete();
    return redirect()->route('users.index');
 }
}
