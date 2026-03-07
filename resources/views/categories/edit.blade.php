
<x-app-layout>
  <x-slot name='header' class="">
    <h1 class = "" style="margin-left: 45%">Update Category</h1>

   <div class=" m-auto d-block w-50 mt-4">

     <form action="{{ route('categories.update',$category->id) }}" method="POST" class="mb-3">
        @csrf
        @method('PUT')
        <input type="text" name="name" placeholder=" name" class="form-control py-2 my-3 "  value="{{$category->name}}" required>
        {{-- <input type="text" name="slug"  placeholder="slug" class="form-control py-2 my-3"  required> --}}
        <button type="submit" class="m-auto d-block  btn btn-primary btn-lg"> Save</button>
     </form>

   </div>
 </x-slot>

</x-app-layout>
