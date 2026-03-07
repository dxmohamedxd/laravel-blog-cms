
<x-app-layout>
    <!-- Page Header-->
        <header class="masthead" style="background-image: url('assets/img/post-bg.jpg')">
            <div class="container position-relative px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-10 col-lg-8 col-xl-7">
                        <div class="post-heading">
                            <h1>Man must explore, and this is exploration at its greatest</h1>
                            <h2 class="subheading">Problems look mighty small from 150 miles up</h2>
                            <span class="meta">
                                Posted by
                                <a href="#!">Start Bootstrap</a>
                                on August 24, 2023
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Post Content-->
        <article class="mb-4" >
         <div  class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">

                    <div class="col-md-10 col-lg-8 col-xl-7 mb-2">
                       @isset($posts)


                        @foreach ($posts as $post )
                      <div class='m-auto d-block  mt-4 w-100 p-3  bg-white overflow-hidden shadow-sm sm:rounded-lg'>
                             <h3 class="fw-bold text-center p-2">{{$post->title}}</h3>
                             <p class="text-center p-2">{{$post->content}}</p>

                               <p>Author:

                                     <span class="h5">{{$post->user->name}}</span>


                               </p>

                        <p>publication date :<span>{{$post->published_at?$post->published_at:now()}}</span></p>


                            {{-- <button id='showBtn' class="btn btn-outline-primary btn-sm mb-2">Add Comment</button> --}}
                                  <div id='showCommentForm' >
                                     <form  action="{{ route('comments.store')}}" method="POST" class="mb-3">
                                           @csrf
                                           <input type="hidden" name='post_id' value="{{$post->id}}">
                                              <textarea    placeholder=""  class="form-control mb-3"  style="height: 150px" name="body" required ></textarea>
                                               <button type="submit" class="m-auto d-block  btn btn-primary btn-sm"> Add</button>
                                        </form>
                                  </div>

                            @foreach($post->comments as $comment)
                            <div class=" p-2 bg-light overflow-hidden shadow-sm sm:rounded-lg">

                              <p  style="font-size: 25px">{{$comment->user->name}}</p>
                              <p>{{$comment->body}}</p>
                            </div>
                            @endforeach
                      </div>
                    <hr></hr>
              @endforeach
              @endisset

                </div>
             </div>
                      <div class="mt-3 fw-bolder">
            {{$posts->links()}}
        </div>
            </div>

        </article>

</x-app-layout>
   {{-- <script>
    let btn = document.getElementById('showBtn');
    let form = document.querySelector('#showCommentForm');
  btn.addEventListener('click',function(){

          form.style.display=form.style.display==='none'?'block':'none';


  })
    </script> --}}
