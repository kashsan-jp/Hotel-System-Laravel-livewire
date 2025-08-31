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
            color:white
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
            vertical-align: middle;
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
      <!-- Sidebar Navigation end-->
       <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            <div class="dev_center border border-white p-5">
                <h1 style="font-size: 30px; font-weight: bold; color:white">
                    Mail send to {{$data->name}}
                </h1>
                <form action="{{url('email', $data->id)}}" method="POST">

                    @csrf

                    <div class="div_deg">
                        <label>Greeting</label>
                        <input type="text" name="greeting">
                    </div>
                    <div class="div_deg">
                        <label>Mail Body</label>
                        <textarea name="body"></textarea>
                    </div>

                    <div class="div_deg">
                        <label>Action Text</label>
                        <input type="text" name="action_text">
                    </div>

                    <div class="div_deg">
                        <label>Action Url</label>
                        <input type="text" name="action_url">
                    </div>

                    <div class="div_deg">
                        <label>End Line</label>
                        <input type="text" name="end_line">
                    </div>

                    

                    <div class="div_deg">
                        <input 
                            class="btn btn-primary" 
                            type="submit" 
                            value="Send Mail">
                    </div>
                </form>
            </div>
          </div>
        </div>
       </div>
  
    @include('admin.footer')
    
    <!-- JavaScript files-->
  </body>
</html>