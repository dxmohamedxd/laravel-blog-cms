
<x-app-layout>
     <x-slot name='header'>
        <div class="d-flex justify-content-between">
            <div>
                @can('create',\App\Models\Post::class)
                 <a   href="{{route('posts.create')}}" class="btn btn-success fw-bolder" id='btn-link'>+</a>
                @endcan
            </div>
            {{-- <form action="{{route('posts.index')}}" method="GET" style="display: none">
                @csrf
                <div class="input-group">

                     <button type="submit" class="btn btn-primary" id='btn-id' >O</button>

                    <input type="text" class="form-control" value="{{request('search')}}" name="search">

                </div>
            </form> --}}

        </div>

     </x-slot>
   @isset($posts)


      @foreach ($posts as $post )


        <div class='m-auto d-block  mt-4 w-75 p-4  bg-white overflow-hidden shadow-sm sm:rounded-lg'>
            <h3 class="fw-bold text-center p-2">{{$post->title}}</h3>
            <p class="text-center p-2">{{$post->content}}</p>

            <div class="d-flex mt-4 gap-2" style="margin-left: 30%">
                        {{-- draft --}}
                     @if($post->status===\App\Models\Post::STATUS_DRAFT)
                     @can('update', $post)
                        <div class="d-flex gap-2">

                          <a href="{{route('posts.edit',$post)}}" class="btn  btn-sm btn-primary">Edit</a>
                        @endcan
                         @can('draft', $post)
                           <form action="{{route('posts.submit',$post)}}"  method="POST">
                            @csrf
                              @method('PATCH')
                               <button  type="submit" class="btn btn-sm btn-secondary">
                                 Send  For Review
                              </button>
                            </form>
                            @else
                         {{-- <span class="badge bg-sm bg-warning"> Send Review</span> --}}
                            @endcan
                      </div>

                   @endif
                   <div class="post-action">
                    {{-- pending --}}
                     @if($post->status === \App\Models\Post::STATUS_PENDING)
                       @can('publish', $post)
                         <form action="{{route('posts.publish',$post)}}"  method="POST">
                            @csrf
                            @method('PATCH')
                             <button  type="submit" class="btn btn-sm btn-warning">
                               Publish
                            </button>
                        </form>
                         @endcan
                         @endif
                         @if ($post->status === \App\Models\Post::STATUS_PENDING)
                        @can('revertToDraft', $post)
                            <form action="{{route('posts.revert',$post)}}"  method="POST">
                             @csrf
                             @method('PATCH')
                              <button class="btn btn-sm btn-warning"> Back To Draft</button>
                         @endcan
                         @endif
                        {{-- @if($post->status === \App\Models\Post::STATUS_PENDING)
                            @can('reject', $post)
                              <form action="{{route('posts.revert',$post)}}"  method="POST">
                              @csrf
                              @method('PATCH')
                              <button class="btn btn-sm btn-danger"> Reject </button>
                            @endcan
                         @endif --}}


                    {{-- published --}}
                     @if($post->status ===  \App\Models\Post::STATUS_PUbLISHED)
                        @can('unpublish', $post)

                          <form action="{{route('posts.unpublish',$post)}}"  method="POST">
                            @csrf
                            @method('PATCH')
                         <span class="badge bg-dark">{{$post->published_at->format('Y-m-d')}}</span>

                       <button  class="btn btn-sm btn-success" onclick="return confirm('Are You Sure Unpublished?','Unpublished')">
                             Published
                        </button>
                          </form>
                      @endcan
                     @endif
                </div>
                <div>
                    @can('delete', $post)
                      <form action="{{route('posts.destroy',$post->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn  btn-sm btn-danger btn-md" onclick="return confirm('delete item','Are You Sure Want To Delete?')"> Delete</button>
                      </form>
                      @endcan
                </div>
            </div>
        </div>

       @endforeach

    @endisset($condition)


        <div class="mt-3 fw-bolder">

          {{-- {{$posts->appends(['search'=>request('search')])->links() }} --}}
            {{$posts->links()}}
        </div>
</x-app-layout>


{{-- <x-modal-bootstrap id="updateModal" title="Add New Post" >
    <form action="{{ route('posts.store') }}" method="POST" class="mb-3">

  <input type="text" placeholder="Title" class="form-control mb-3" name='title' >
        <textarea    placeholder="Content"  class="form-control mb-3" style="height: 150px" name="content" ></textarea>
          <select id='status' name="status" class="form-control mb-3">

         </select>
         <input type="date" placeholder="" class="form-control mb-3" name="published_at" id="published_at" >

        <div class="flex items-center justify-center mt-4">


            <x-primary-button class="ms-4">
                   Add
            </x-primary-button>
        </div>
    </form>
</x-modal-bootstrap> --}}
