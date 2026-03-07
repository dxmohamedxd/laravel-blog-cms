
<x-app-layout>
  <x-slot name='header' class="">
    <h1 class = "" style="margin-left: 45%">Update Post</h1>

  <div class=" m-auto d-block w-50 mt-4">
    @if(isset($post))


    <form action="{{ route('posts.update',$post->id)}}" method="POST" class="mb-3">
        @csrf
        @method('PUT')
        <!-- Title -->
        <div class="mt-2">
            <x-input-label for="name" :value="__('Title')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" value='{{$post->title}}' name="title" required autofocus autocomplete="title" />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <!-- Content -->
        <div class="mt-2">
            <x-input-label for="content" :value="__('Content')" />
        <textarea  class="block mt-1 w-full" style="height: 150px"  name="content" required autofocus autocomplete="content"  > {{$post->content}}</textarea>
            <x-input-error :messages="$errors->get('content')" class="mt-2" />
        </div>

          <!-- categories-->
        <div class="mt-2">
            {{-- <x-input-label for="status" :value="__('status')" /> --}}
          <select id='category' name="category_id" class="form-control mb-3">
                @foreach ($categories as $category )
                     <option value="{{$category->id}}" {{$post->category_id==$category->id?'selected':''}}>{{$category->name}}</option>
               @endforeach
         </select>
        <!-- status-->
        <div class="mt-2">
            {{-- <x-input-label for="status" :value="__('status')" /> --}}
          <select id='status' name="status" class="form-control mb-3" readonly>


                @foreach ($statuses as $status )
                     <option value="{{$status}}">{{$status}}</option>
               @endforeach
                {{-- @endcan --}}
         </select>


            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>

        <!-- published_at -->
        <div class="mt-2">
            {{-- <x-input-label for="published_at" :value="__('Published Data')" /> --}}

            <x-text-input id="published_at" class="block mt-1 w-full"
                            type="date"
                            name="published_at" value='{{$post->published_at}}' />

            <x-input-error :messages="$errors->get('published data')" class="mt-2"  />
        </div>

        <div class="flex items-center justify-end mt-4">

            <x-primary-button class="m-auto d-block " style="text-align: center">
                {{ __('Update') }}
            </x-primary-button>
        </div>

    </form>
    @endif
  </div>
    </x-slot>
</x-app-layout>

