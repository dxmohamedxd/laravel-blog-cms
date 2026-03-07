
 <x-app-layout>
     <header class="masthead" style="background-image: url('assets/img/about-bg.jpg')">
            <div class="container position-relative px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-10 col-lg-8 col-xl-7">
                        <div class="page-heading">
                            <h1>categories</h1>
                            <span class="subheading">This is what I do.</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        @foreach ($categories as  $category)
          <div>
            <h1>{{$category->slug}}</h1>
           <p> {{$category->name}}</p>

          </div>

        @endforeach
        {{$categories->links()}}
 </x-app-layout>
