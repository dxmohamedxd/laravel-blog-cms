
<x-app-layout>
  <x-slot name='header' class="">
    <h1 class = "mt-3" style="margin-left: 45%">Add Post</h1>

  {{-- <div class=" m-auto d-block w-50 mt-4">

    <form action="{{ route('posts.store') }}" method="POST" class="mb-3">
        @csrf
        <input type="text" placeholder="Title" class="form-control mb-3" name='title' >
        <textarea    placeholder="Content"  class="form-control mb-3" style="height: 150px" name="content" ></textarea>
          <select id='status' name="status" class="form-control mb-3">
                @foreach ($statuses as $status )
                     <option value="{{$status}}">{{$status}}</option>
               @endforeach
         </select>
         <input type="date" placeholder="" class="form-control mb-3" name="published_at" id="published_at" >
        <button type="submit" class="m-auto d-block  btn btn-primary btn-lg"> Save</button>
    </form>

  </div> --}}
   <form method="POST" action="{{ route('posts.store') }}" class="m-auto d-block w-50">
        @csrf

        <!-- Title -->
        <div class="mt-2">
            <x-input-label for="name" :value="__('Title')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="title" required autofocus autocomplete="title" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Content -->
        <div class="mt-2">
            <x-input-label for="content" :value="__('Content')" />
        <textarea  class="block mt-1 w-full" style="height: 150px" name="content" required autofocus autocomplete="title"  ></textarea>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

          <!-- categories-->
        <div class="mt-2">
            {{-- <x-input-label for="status" :value="__('status')" /> --}}
          <select id='category' name="category_id" class="form-control mb-3">
                @foreach ($categories as $category )
                     <option value="{{$category->id}}">{{$category->name}}</option>
               @endforeach
         </select>
        <!-- status-->
        <div class="mt-2">
            {{-- <x-input-label for="status" :value="__('status')" /> --}}
          <select id='status' name="status" class="form-control mb-3" aria-readonly="true">


             @foreach ($statuses as $status )
                 {{-- @can('ControllerStatus', App\Models\Post::class) --}}
                     <option value="{{$status}}">{{$status}}</option>
                 {{-- @endcan --}}
               @endforeach

         </select>


            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- published_at -->
        <div class="mt-2">
            {{-- <x-input-label for="published_at" :value="__('Published Data')" /> --}}

            <x-text-input id="published_at" class="block mt-1 w-full"
                            type="date"
                            name="published_at" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">

            <x-primary-button class="m-auto d-block " style="text-align: center">
                {{ __('Add') }}
            </x-primary-button>
        </div>

    </form>

    </x-slot>
</x-app-layout>

