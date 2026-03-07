


<x-app-layout>
     <x-slot name='header'>
        <div class="d-flex justify-content-between">


        </div>

     </x-slot>
      @isset($comments)
       <table class="table m-3">
         <thead>
                <tr>
                   {{-- <th scope="col">#</th> --}}
                     <th scope="col">Username</th>
                   <th scope="col"> Post</th>
                   <th scope="col">Comment</th>
                   <th scope="col">Operation</th>
                </tr>
          </thead>
           <tbody>
               @foreach ($comments as $comment)

                  <tr>
                     {{-- <th scope='row'>{{$comment->id}}</th> --}}
                     <td scope='row'>{{$comment->user->name}}</td>
                     <td>{{$comment->post->title}}</td>
                     <td>{{$comment->body}}</td>
                     <td class="d-flex">
                        <a href="{{route('comments.edit',$comment->id)}}" type='button' class='btn btn-primary mr-2'> Update</a>

                       <form action="{{route('comments.destroy',$comment->id)}}" method="POST">
                           @csrf
                            @method('DELETE')
                         <button type="submit" class="btn btn-danger" onclick="return confirm('delete item','Are You Sure Want To Delete?')"> Delete</button>
                      </form>
                       </td>
                  </tr>

               @endforeach
           </tbody>
         </table>
      @endisset($condition)
         <div class="mt-3 fw-bolder">
            {{$comments->links()}}
        </div>
</x-app-layout>
