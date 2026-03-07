
<x-app-layout>
  <x-slot name='header' class="">
    <h1 class = "" style="margin-left: 45%">Update Comments</h1>
  </x-slot>
  <div class=" m-auto d-block w-50 mt-4">

      <form action="{{ route('comments.store')}}" method="POST" class="mb-3">
        @csrf
        @method('PUT')
        <textarea    placeholder="Content"  class="form-control mb-3"  style="height: 150px" name="body" ></textarea>
        <button type="submit" class="m-auto d-block  btn btn-primary btn-lg"> Add</button>
    </form>
  </div>

</x-app-layout>
