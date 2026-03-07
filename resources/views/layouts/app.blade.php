

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'blog') }}</title>
        {{-- <title>blog</title> --}}

        <!-- Fonts -->
        {{-- <link rel="preconnect" href="{{asset('https://fonts.bunny.net')}}"> --}}
        <link href="{{asset('https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap')}}" rel="stylesheet" />
         <link href="{{ asset('css/bootstrap.min.css')}}"  rel="stylesheet">

              {{-- <title>Clean Blog</title> --}}
        <link rel="icon" type="image/x-icon" href="{{asset('assets/favicon.ico')}}" />
        <!-- Font Awesome icons (free version)-->
        <script src="{{asset('https://use.fontawesome.com/releases/v6.3.0/js/all.js')}}" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="{{asset('https://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800')}}" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
       <link href="{{asset('css/css/styles.css')}}" rel="stylesheet" />

       @if(shouldShowDesign())
             @vite(['resources/css/app.css', 'resources/js/app.js'])
               <style>
        body {
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: #fff;
            transition: all 0.3s;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .sidebar.collapsed {
            margin-left: -250px;
        }

        .content {
            transition: margin-left 0.3s;
            margin-left: 250px;
        }

        .content.full {
            margin-left: 0;
        }

        .toggle-btn {
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 1001;
        }
    </style>
       @endif




         <script>
       function RemoveItems(item){

        var items = document.querySelectorAll(item);
           if(items){
               items.forEach(el => {
            el.style.display='none';

          });
           }

       }

        </script>
    </head>
    <body>
        <div>


            @include('layouts.nav')
           @if(shouldShowDesign())

              {{-- @if(Auth::user()->role=='admin')
                <script>

                  document.addEventListener('DOMContentLoaded',function() {

                           document.getElementById('btn-link').remove();
                   })

             </script>
              @endif --}}
                <script>
                      RemoveItems('#mainNav')
                </script>

          @include('layouts.sidebar')
           <div id="mainContent" class="content p-4">
             @include('layouts.navigation')
               @if (isset($header))
                <header class="">
                    <div class="">
                        {{ $header }}
                    </div>
                </header>
                 @endif
              <main>
                    {{ $slot }}
             </main>
          </div>
           @endif

         <!-- Page Heading -->



     @if(!shouldShowDesign())
        @if (isset($header))
                <header class="">
                    <div class="">
                        {{ $header }}
                    </div>
                </header>
         @endif
       <!-- Page Content -->
            <main class="">
                {{ $slot }}
            </main>
          @include('layouts.footer')
     @endif
   </div>
  {{-- @include('layouts.footer') --}}

    </body>
    <script>
        try{


        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('full');
        });
          }catch(e){

        }
    </script>
      <!-- Core theme JS-->
      <script src="{{asset('js/js/scripts.js')}}"></script>

      {{-- bootstrap js --}}
       <script src="{{ asset('js/bootstrap.bundle.min.js')}}"></script>
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</html>
