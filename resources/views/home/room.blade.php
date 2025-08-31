<div  class="our_room">
         <div class="container" style="margin-top: 40px">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2>Our Rooms</h2>
                     <p>
                        We introduce you Japanese cool house here!
                     </p>
                  </div>
               </div>
            </div>

            
            <div class="row">
               @foreach($room as $rooms)

               <div class="card col-md-4 col-sm-6" style="padding-top:10px">
                  <div id="serv_hover"  class="card-body room" >
                     <div class="room_img" style="width:100%; height: 30%; object-fit: cover;">
                        <figure>
                           <img
                              style="height:100px; width:200px"
                              src="room/{{$rooms->image}}" 
                              alt="#"/>
                        </figure>
                     </div>
                     <div class="bed_room">
                        <h3 style="line-height: 1.8rem">{{$rooms->room_title}}</h3>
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