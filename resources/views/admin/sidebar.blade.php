<div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="admin/img/kashsan.jpg" alt="..." class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">Kashsan_JP</h1>
            <p>Web Developer</p>
          </div>
        </div>
        <!-- Sidebar Navidation Menus-->
        <span class="heading">Main</span>
        <ul class="list-unstyled">
                <li>
                    {{-- <a 
                      href="#exampledropdownDropdown" 
                      aria-expanded="false" 
                      data-toggle="collapse"> 

                        <i class="icon-windows"></i>
                        Hotel Rooms
                    </a> --}}
                    <a href="{{url('/')}}">
                      <i class="icon-home"></i>
                      Home
                    </a>
                    <a href="{{url('create_room')}}">
                      <i class="icon-picture"></i>
                      Add Rooms
                    </a>
                    <a href="{{url('view_room')}}">
                      <i class="icon-chart"></i>
                      View Rooms
                      
                    </a>
                    <a href="{{url('bookings')}}">
                      <i class="icon-list"></i>
                      Bookings
                    </a>
                    <a href="{{url('view_gallary')}}">
                      <i class="icon-picture"></i>
                      Gallary
                    </a>
                    <a href="{{url('all_messages')}}">
                      <i class="icon-computer"></i>
                      Messages
                    </a>
                    {{-- <ul 
                      id="exampledropdownDropdown" 
                      class="collapse list-unstyled"
                    >
                        <li><a href="{{url('create_room')}}">Add Rooms</a></li>
                        <li><a href="#">Page</a></li>
                        <li><a href="#">Page</a></li>
                    </ul> --}}
                </li>
                
        </ul>
                
      </nav>
