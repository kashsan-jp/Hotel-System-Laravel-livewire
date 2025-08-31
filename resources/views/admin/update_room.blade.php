<!DOCTYPE html>
<html>
 <head>
    <base href="/public">
    @include('admin.css')

    <style type="text/css">
        .div_deg label
        {
            display: inline-block;
            width: 200px;
            font-size: 1.2rem;
        }
        .div_deg input
        {
            font-size: 1.2rem;
            color: black;
            width: 50%;
        }
        .div_deg textarea
        {
            font-size: 1.2rem;
            color: black;
            width: 80%;
        }
        .div_deg select
        {
            font-size: 1.2rem;
            color: black;
        }
        .div_deg
        {
            padding-top: 30px;
            vertical-align: top;
            font-size: 1rem;
            /* display: inline-block; */
        }
        .dev_center
        {
            /* text-align: center; */
            padding-top: 40px;
        }
       
    </style>
  </head>
  <body>
    @include('admin.header')
    @include('admin.sidebar')
    
    <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

            <div class="dev_center border border-white padding-bottom-sm">
                <h1 style="font-size: 30px; font-weight: bold; padding-left: 100px;">Update Room</h1>
                <form 
                    action="{{url('edit_room', $data->id)}}" 
                    method="POST" 
                    enctype="multipart/form-data">

                    @csrf
                 <div style="padding-left:100px">
                    <div class="div_deg">
                        <label">Room Title</label><br>
                        <input 
                            type="text" 
                            name="title" 
                            size="50"
                            style="font-size: 20px"
                            value="{{$data->room_title}}">
                    </div>
                    <div class="div_deg">
                        <label>Description</label><br>
                        <textarea name="description" cols="50" rows="5">
                            {{$data->description}}  
                        </textarea>
                    </div>

                    <div class="div_deg">
                        <label>Price</label><br>
                        <input 
                            type="text" 
                            name="price" 
                            value="{{$data->price}}">
                    </div>

                    <div class="div_deg">
                        <label>Room Type</label><br>
                        <select name="type">

                            <option selected value="{{$data->room_type}}">{{$data->room_type}}</option>

                            <option value="regular">Regular</option>
                            <option value="premium">Premium</option>
                            <option value="deluxe">Deluxe</option>
                        </select>
                    </div>

                    <div class="div_deg">
                        <label>Free Wifi</label><br>
                        <select name="wifi">
                            <option selected value="{{$data->wifi}}">{{$data->wifi}}</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>

                    <div class="div_deg" style="position: relative; width: 100px; height: 100px; " >
                        <label>Current Image</label>
                        <img style="margin: auto" width="100" src="/room/{{$data->image}}"style="position: absolute; top: 10px; left: 10px;">
                    </div>

                    <div class="div_deg" style="padding-top: 50px">
                        <label>Upload Image</label><br>
                        <input type="file" name="image" style="color:white">
                    </div>

                    <div class="div_deg">
                        <input 
                            class="btn btn-primary" 
                            type="submit" 
                            value="Update Room"
                            style="color:white">
                    </div>
                </div>
                </form>

            </div>

          </div>
        </div>
    </div>

  </body>
</html>