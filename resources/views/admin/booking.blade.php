 <!DOCTYPE html>
<html>
  <head>
    {{-- <base href="/public"> --}}
    @include('admin.css')

    <style type="text/css">
        .th_deg
        {
            background-color: rgb(1, 128, 178);
            padding: 5px;
        }
        .table_deg
        {
            border: 2px solid white;
            /* margin: auto; */
            width: 80%;
            text-align: center;
            margin-top: 40px;
            color: white;
            /* padding:10px; */
        }
        .dev_center
        {
            text-align: center;
            padding-top: 40px;
        }
        tr
        {
          border: 3px solid white;
          padding: 15px;
        }
        td
        {
          padding: 10px;
        }
    </style>
  </head>
  <body>
    @include('admin.header')
    @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            <h1 style="font-size: 30px; color: white;
                font-weight: bold; padding-left: 100px">
                Bookings (お客様予約)
            </h1>
            <table class="table_deg">
                <tr>
                    <th class="th_deg">Room_id</th>
                    <th class="th_deg">Customer name</th>
                    <th class="th_deg">Email</th>
                    <th class="th_deg">Phone</th>
                    <th class="th_deg">Arrival Date</th>
                    <th class="th_deg">Leaving Date</th> 
                    <th class="th_deg">Status</th>
                    <th class="th_deg">Room Title</th>
                    <th class="th_deg">Price</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Delete</th>
                    <th class="th_deg">Status Update</th>
                </tr>

             @foreach ($data as $data)
             
                <tr>
                    <td>{{$data->room_id}}</td>
                    <td>{{$data->name}}</td>
                    <td>{{$data->email}}</td>
                    <td>{{$data->phone}}</td>
                    <td>{{$data->start_date}}</td>
                    <td>{{$data->end_date}}</td>
                    <td>{{$data->status}}</td>
                    <td>{{$data->room->room_title}}</td>
                    <td>
                        @if($data->status == 'approve')
                            <span style="color: skyblue">Approved</span>
                        @endif

                        @if($data->status == 'rejected')
                            <span style="color: red">Rejected</span>
                        @endif

                        @if($data->status == 'waiting')
                            <span style="color: yellow">Waiting</span>
                        @endif
                    </td>
                    <td>
                        {{-- <img style="width: 200!important" src="room/{{$data->room->image}}"> --}}
                    </td>
                    <td>
                        <a 
                            onClick="return confirm('Are you sure to delete this');"
                            class="btn btn-danger" 
                            href="{{
                             url('delete_booking',
                             $data->id)}}">
                            Delete
                        </a>
                    </td>
                    <td>
                        <span style="padding-bottom:10px">
                            <a 
                                class="btn btn-success" 
                                href="{{url('approve_book',$data->id)}}"
                            >
                                Approved
                            </a>
                        </span>
                        
                        <a 
                            class="btn btn-warning" 
                            href="{{url('reject_book',$data->id)}}">Rejected</a>
                    </td>
                </tr>

             @endforeach
               
            </table>
         </div>
        </div>
      </div>
    
    {{-- @include('admin.footer') --}}
    
    <!-- JavaScript files-->
  </body>
</html>
