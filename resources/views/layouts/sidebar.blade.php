

     <!-- الشريط الجانبي -->
     <!-- زر إخفاء/إظهار الشريط الجانبي -->
    <button class="btn btn-secondary toggle-btn text-center" id="toggleSidebar">☰</button>

    <!-- الشريط الجانبي -->
    <div id="sidebar" class="sidebar position-fixed top-0 start-0 h-100 p-5">
        <h4 class="my-4">Dashboard</h4>
        @can('viewAny', \App\Models\User::class)
         <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">dashboard</a>
            </li>
             <li class="nav-item">
                <a href="{{route('users.index')}}" class="nav-link">Users</a>
            </li>
             <li class="nav-item">
                <a href="{{route('posts.index')}}" class="nav-link">Posts</a>
            </li>
            @can('viewAny',\App\Models\Category::class)
               <li class="nav-item">
                 <a href="{{route('categories.index')}}" class="nav-link">Categories</a>
               </li>
              @endcan
            <li class="nav-item">
                <a href="{{route('comments.index')}}" class="nav-link">Comments</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">Settings</a>
            </li>
            <li class="nav-item mt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link text-white text-start" onclick="return confirm('logout','Are You Sure logout?')" >Logout</button>
                </form>
            </li>
        </ul>
     @endcan
        {{-- <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">dashboard</a>
            </li>
             <li class="nav-item">
                <a href="{{route('users.index')}}" class="nav-link">Users</a>
            </li>
             <li class="nav-item">
                <a href="{{route('posts.index')}}" class="nav-link">Posts</a>
            </li>
             <li class="nav-item">
                <a href="{{route('categories.index')}}" class="nav-link">Categories</a>
            </li>
            <li class="nav-item">
                <a href="{{route('comments.index')}}" class="nav-link">Comments</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">Settings</a>
            </li>
            <li class="nav-item mt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link text-white text-start" onclick="return confirm('logout','Are You Sure logout?')" >Logout</button>
                </form>
            </li>
        </ul>
         @endif --}}
    </div>

