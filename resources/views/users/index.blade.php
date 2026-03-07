


<x-app-layout>

     <x-slot name='header'>
        <div>
         {{-- @foreach ($users as $user ) --}}

        <div class="d-flex justify-content-between">
            @can('create', \App\Models\User::class)

              <div class="mt-3">
                <a   href="{{route('register')}}" class="btn btn-success fw-bolder" id='btn-link'>+</a>
              </div>

            @endcan
        </div>
   {{-- @endforeach --}}
     </x-slot>
  @isset($users)
       <table class="table m-3 w-100">
         <thead>
                <tr>
                   <th scope="col">#</th>
                   <th scope="col">Name</th>
                   <th scope="col">E-mail</th>
                   <th scope="col">Role</th>
                    <th scope="col-2">Action</th>
                </tr>
          </thead>
           <tbody>
               @foreach ($users as $user)

                  <tr>
                     <th scope='row'>{{$user->id}}</th>
                     <td>{{$user->name}}</td>
                     <td>{{$user->email}}</td>
                     <td>{{$user->role}}</td>
                     <td>
                        {{-- <a href="{{route('profile.edit',$user->id)}}" type='button' class='btn btn-primary'> Update</a> --}}
                        @can('update', $user)

                          <div>

                                 <button class='btn btn-md btn-primary btn-edit-user' data-bs-toggle="modal" data-bs-target="#updateModal"
                              data-id="{{$user->id}}" data-name="{{$user->name}}" data-email="{{$user->email}}" data-role="{{$user->role}}">Update </button>
                           </div>
                        @endcan
                    </td>

                     <td>
                        @can('delete', $user)

                          <form action="{{route('users.destroy',$user->id)}}" method="POST">
                             @csrf
                                @method('DELETE')
                                 <button type="submit" class="btn btn-md  btn-danger"
                                  onclick="return confirm('delete item','Are You Sure Want To Delete?')"> Delete</button>
                             </form>
                       @endcan
                       </td>
                  </tr>

               @endforeach
           </tbody>
         </table>
      @endisset($condition)
         <div class="mt-3 fw-bolder">
            {{$users->links()}}
        </div>

<x-modal-bootstrap id="updateModal" title="Update User..." >
 <form method="POST" action="{{ route('users.update') }}">
        @csrf
        @method('PUT')

        <input type="hidden"  id='user_id' name="id">
        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="user_name" class="block mt-1 w-full" type="text" name="name"  required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="user_email" class="block mt-1 w-full" type="email" name="email"  required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>


        <!-- role-->
        <div class="mt-4">
               @can('create', $user)
                   <x-input-label for="role" :value="__('Role')" />

                   @isset($roles)
                      <select id='user_role' name="role" class="form-control">

                        @foreach ($roles  as $role )
                            <option value="{{$role}}" {{$user->role==$role ? 'selected':''}}>{{$role}}</option>
                        @endforeach

                        </select>
                    @endisset
                 @endcan
        </div>

        <div class="flex items-center justify-center mt-4">


            <x-primary-button class="ms-4">
                   Update
            </x-primary-button>
        </div>
    </form>
</x-modal-bootstrap>

</x-app-layout>

<script>
   document.addEventListener('DOMContentLoaded',function loaded(){
     const btns = document.querySelectorAll('.btn-edit-user');


     btns.forEach( btn =>{
        btn.addEventListener('click',function(){

              document.getElementById('user_id').value = btn.dataset.id;
              document.getElementById('user_name').value = btn.dataset.name;
              document.getElementById('user_email').value = this.dataset.email;
            //  document.querySelector('#user_role option:checked').innerHTML=this.dataset.role
        })

     })

   })

 </script>
