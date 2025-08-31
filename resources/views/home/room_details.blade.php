<!DOCTYPE html>
<html lang="ja">
<head>
   <base href="/public">
    @include('home.css')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style type="text/css">
      label
      {
         display: inline-block;
         with: 200px;
      }
      input
      {
         width: 100%;
      }
    </style>
</head>
<body>
    <div  class="our_room">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2>Our Room</h2>
                     <p>Lorem Ipsum available, but the majority have suffered </p>
                  </div>
               </div>
            </div>

            
            <div class="row">

               <div class="col-md-8 col-sm-6">
                  <div id="serv_hover"  class="room">
                     <div style="padding: 20px" class="room_img">
                        <figure>
                           <img
                              style="height:100px width:200px"
                              src="/room/{{$room->image}}" 
                              alt="#"/>
                        </figure>
                     </div>
                     <div class="bed_room">
                        <h2>{{$room->room_title}}</h2>
                        <p style="padding: 12px">{{$room->description}}</p>
                        <h4 style="padding: 12px">Free wifi : {{$room->wifi}}</h4>
                        <h4 style="padding: 12px">Room Type : {{$room->room_type}}</h4>
                        <h3 style="padding: 12px">Price : {{$room->price}}</h3>    
                     </div>
                  </div>
               </div>

               <div class="col-md-4">
                  <h1 style="font-size: 40px!important">Book Room</h1>

                  <div>
                     @if(session()->has('message'))

                     <div class="alert alert-success">
                        <button type="button" class="close" data-bs-dismiss="alert">X</button>
                        {{session()->get('message')}}
                     </div>
         
                     @endif
                  </div>

                  @if($errors)

                  @foreach($errors->all() as $errors)

                  <li style="color:red">
                     {{$errors}}
                  </li>

                  @endforeach

                  @endif

                  <form action="{{url('add_booking', $room->id)}}" method="POST">
                     @csrf
                     <div>
                        <label>Name</label>
                        <input type="text" name="name" 
                        @if(Auth::id())
                        value="{{Auth::user()->name}}"
                        @endif
                        >
                     </div>
                     <div>
                        <label>Email</label>
                        <input type="email" name="email"
                        @if(Auth::id())
                        value="{{Auth::user()->email}}"
                        @endif
                        >
                     </div>
                     <div>
                        <label>Phone</label>
                        <input type="number" name="phone"
                        @if(Auth::id())
                        value="{{Auth::user()->phone}}"
                        @endif
                        >
                     </div>
                     <div>
                        <label>Start Date</label>
                        <input type="date" name="startDate" id="startDate">
                     </div>
                     <div>
                        <label>End Date</label>
                        <input type="date" name="endDate" id="endDate">
                     </div>
                     <div style="padding-top: 20px">
                        <input 
                           style="background-color: green"
                           type="submit" 
                           class="btn btn-primary" 
                           value="Book Room">
                     </div>

                  </form>
               </div>
               
            </div>
         </div>
      </div>
   <!--  footer -->
     @include('home.footer')
   <!-- end footer -->
   
   <script type="text/javascript">
         // $(function() {
         //    var dtToday = new Date();
         //    var month = dtToday.getMonth()+1;
         //    var day = dtToday.getDate();
         //    var year = dtToday.getFullYear();

         //    if(month < 10)
         //       month = '0' + month.toString();
         //    if(day < 10)
         //       day = '0' + day.toString();

         //    var maxDate = year +  '-' + month + '-' + day;
         //    $('#startDate').attr('min', maxDate);
         //    $('#endDate').attr('min', maxDate;)
         // });

         const today = new Date();
         const yyyy = today.getFullYear();
         const mm = String(today.getMonth() + 1).padStart(2, '0');
         const dd = String(today.getDate()).padStart(2, '0');
         const minDate = `${yyyy}-${mm}-${dd}`;

         document.getElementById('startDate').min = minDate;
         document.getElementById('endDate').min = minDate;
      </script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>