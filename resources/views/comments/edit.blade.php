

 <x-app-layout>
  <x-slot name='header' class="">
   <h1 class = "" style="margin-left: 45%">Update Comments</h1>
  </x-slot>
  <div class=" m-auto d-block w-50 mt-4">
      @if(isset($comment))


    <form action="{{ route('comments.update',$comment->id)}}" method="POST" class="mb-3">
        @csrf
        @method('PUT')
        <textarea    placeholder="Content"  class="form-control mb-3"  style="height: 150px" name="body" >{{$comment->body}}</textarea>
        <button type="submit" class="m-auto d-block  btn btn-primary btn-lg"> Update</button>
    </form>
   @endif
  </div>

</x-app-layout>
