



        <nav class="navbar navbar-expand-lg navbar-light" id="mainNav">
            <div class="container px-4 px-lg-5" style="">

                   <div class="hidden sm:flex sm:items-center sm:ms-6">


                          @if (Auth::check())

                             <form method="POST" action="{{ route('logout') }}">
                                     @csrf
                                        <button onclick="return confirm('logout','Are You Sure logout?')" class="text-white" style="background: none;border:none">
                                               {{ Auth::user()->name }}
                                        </button>
                                </form>


                             @else
                                   <a class="navbar-brand" href="{{route('register')}}">Register</a>
                                   <a class="navbar-brand" href="{{route('login')}}">Login</a>
                               @endif

                     </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars"></i>
                  </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{url('/')}}">Home</a></li>
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{url('/articles')}}">Post</a></li>
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{url('/category')}}">Category</a></li>

                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{url('/about')}}">About</a></li>
                        <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="{{url('/contact')}}">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
