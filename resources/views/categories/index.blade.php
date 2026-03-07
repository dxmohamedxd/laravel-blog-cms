

<x-app-layout>
     <x-slot name='header'>
        <div class="d-flex justify-content-between">
            <div>
                <a   href="{{route('categories.create')}}" class="btn btn-success fw-bolder" id='btn-link'>+</a>
            </div>

        </div>

     </x-slot>
      @isset($categories)
       <table class="table m-3">
         <thead>
                <tr>
                   <th scope="col">#</th>
                   <th scope="col">Name</th>
                   <th scope="col">Slug</th>
                   <th scope="col">Action</th>
                </tr>
          </thead>
           <tbody>
               @foreach ($categories as $category)

                  <tr>
                     <th scope='row'>{{$category->id}}</th>
                     <td>{{$category->name}}</td>
                     <td>{{$category->slug}}</td>
                     <td>
                        <a href="{{route('categories.edit',$category->id)}}" type='button' class='btn btn-primary'> Update</a>
                     </td>

                     <td>
                       <form action="{{route('categories.destroy',$category->id)}}" method="POST">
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
            {{$categories->links()}}
        </div>
</x-app-layout>
