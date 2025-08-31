<!DOCTYPE html>
<html>
  <head>
    {{-- <base href="/public"> --}}
    @include('admin.css')

    <style type="text/css">
        .th_deg
        {
            background-color: rgb(1, 128, 178);
            padding: 15px;
        }
        .table_deg
        {
            border: 2px solid white;
            margin: auto;
            width: 90%;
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
                View Rooms (取り扱い家屋)
            </h1>
            <table class="table_deg">
                <tr>
                    <th class="th_deg">Room Title</th>
                    <th class="th_deg">Description</th>
                    <th class="th_deg">Price</th>
                    <th class="th_deg">Wifi</th>
                    <th class="th_deg">Room Type</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Delete</th>
                    <th class="th_deg">Update</th>
                </tr>

                @foreach($data as $data)
                <tr>
                    <td>{{$data->room_title}}</td>
                    <td>{!! Str::limit($data->description, 100)!!}</td>
                    <td>$ {{$data->price}}</td>
                    <td>{{$data->wifi}}</td>
                    <td>{{$data->room_type}}</td>
                    <td>
                        <img width="100" src="room/{{$data->image}}"
                    </td>
                    <td>
                        <a
                            onclick="return confirm('Are you sure to delete this data');"
                            class="btn btn-danger" 
                            href="{{url('room_delete', $data->id)}}"
                        >
                        Delete
                        </a>
                    </td>

                    <td>
                        <a
                           
                            class="btn btn-warning" 
                            href="{{url('room_update', $data->id)}}"
                        >
                        Update
                        </a>
                    </td>
                </tr>
                @endforeach
            </table>
          </div>
        </div>
      </div>
    
    @include('admin.footer')
    
    <!-- JavaScript files-->
  </body>
</html>