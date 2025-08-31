
         <!-- header inner -->
         
            <div class="container" style="background-color:rgb(30, 141, 141); border-radius: 10px; width:80%; margin-top:10px">
               <div class="row" >
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
                     <div class="full">
                        <div class="center-desk" style="margin-top: 9px">
                           <div class="logo" style="">
                              <a href="{{url('/')}}"><img src="images/logo.png" alt="#" /></a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                     <nav class="navigation navbar navbar-expand-md navbar-dark ">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarsExample04" style="padding:5px">
                           <ul class="navbar-nav mr-auto">
                              <li class="nav-item active">
                                 <a class="nav-link" href="{{url('/')}}">Home</a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="{{url('about')}}">About</a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="{{url('our_rooms')}}">Our room</a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="{{url('our_gallary')}}">Gallery</a>
                              </li>
                              {{-- <li class="nav-item">
                                 <a class="nav-link" href="blog.html">Blog</a>
                              </li> --}}
                              <li class="nav-item">
                                 <a class="nav-link" href="{{url('contact_us')}}">Contact Us</a>
                              </li>
                              
                              
                            @if(Route::has('login'))
                                    @auth
                                       <div style="margin-top:10px">
                                          <a
                                                href="
                                                @if(Request::is('admin/index')){{url('/home')}}
                                                
                                             
                                                @elseif(Request::is('home/index')){{url('/dashboard')}}
                                             
                                                @else{{url('/dashboard')}}
                                          
                                                @endif
                                                "
                                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] 
                                                rounded-sm text-sm leading-normal text-white"
                                          >
                                                ようこそ {{Auth::user()->name}} さん
                                                
                                          </a>
                                       </div>
                                          
                                    @else
                                       <li class="nav-item" style="padding-right: 10px">
                                          <a class="btn btn-success" href="{{ url('login')}}">Login</a>
                                       </li>

                                    @if(Route::has('register'))
                                       <li class="nav-item">
                                          <a class="btn btn-primary" href="{{ url('register')}}">Register</a>
                                       </li>
                                    @endif
                                 @endauth
                           @endif



                              </li>
                           </ul>
                     </nav>
                  </div>
               </div>
            </div>
         
