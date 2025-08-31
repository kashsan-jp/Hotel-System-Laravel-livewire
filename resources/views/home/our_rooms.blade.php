<!DOCTYPE html>
<html lang="ja">
<head>
    @include('home.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</head>

<div  class="our_room">
         <div class="container" 
         style="background-color:bisque; padding: 20px; width:95%">
            <div class="row">
               <div class="col-md-12" style="margin:auto">
                  <div class="titlepage">
                     <h2>Our Room</h2>
                     <p>Lorem Ipsum available, but the majority have suffered </p>
                     <button 
                        type="button" 
                        onClick="history.back()" 
                        style="
                            width:150px;  
                            background-color:green; 
                            margin-top:20px;
                            color:white;
                            padding: 5px;
                            border-radius: 10px;
                            ";
                            >
                        戻る<br> Back to Home
                    </button>
                  </div>
               </div>
            </div>

            <div style="margin-bottom: 20px">
             
            </div>
             

            <div class="row">
               @foreach($room as $rooms)

               <div class="card col-md-4 col-sm-6">
                  <div id="serv_hover"  class="room">
                     <div class="room_img">
                        <figure>
                           <img
                              style="height:100px width:200px"
                              src="room/{{$rooms->image}}" 
                              alt="#"/>
                        </figure>
                     </div>
                     <div class="bed_room">
                        <h3>{{$rooms->room_title}}</h3>
                        <p style="padding:10px">
                           {!!Str::limit($rooms->description,100)!!}
                        </p>

                        <a 
                           class="btn btn-primary" 
                           href="{{url('room_details',$rooms->id)}}">
                        Room Details
                        </a>
                     </div>
                  </div>
               </div>

               @endforeach
               
            </div>
         </div>
      </div>
</html>