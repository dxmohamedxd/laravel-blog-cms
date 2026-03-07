<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    // public function before(User $user ,$ability){
    //   if ($user->role==='admin') return true;
    // }
    public function viewAny(User $user): bool
    {

      return in_array($user->role,['admin','author']);
      }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Post $post): bool
    {
        // if ($user->role === 'admin') {
        //    return true;
        // }
        if ( $post->user_id === $user->id && $post->status === Post::STATUS_DRAFT) {
           return true;
        }
       return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
       return in_array($user->role,['admin','author']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Post $post): bool
    {
        if ($user->role === 'admin') return true;


            return $post->user_id === $user->id && $post->status=== Post::STATUS_DRAFT;

    }
      public function draft(User $user, Post $post){

            return $post->user_id === $user->id && $post->status === Post::STATUS_DRAFT;

      }
    public function publish(User $user , Post $post){
         return $user->role === 'admin' && $post->status === Post::STATUS_PENDING;
    }
    public function unpublish(User $user , Post $post){
         return $user->role === 'admin' && $post->status === Post::STATUS_PUbLISHED;
    }
     public function revertToDraft(User $user,Post $post){

          return $user->id === $post->user_id&& $post->status === Post::STATUS_PENDING;

     }
    public  function ControllerStatus(User $user,Post $post){
        if ($user->role==='admin') {
           return true;
        }
        if ( $post->user_id === $user->id && $post->status === Post::STATUS_DRAFT) {
           return true;
        }
       return false;
    }
    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Post $post): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Post $post): bool
    {
        //
    }
}
