<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    
  </head>
  <body>
    @include('admin.header')
    @include( 'admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            <center>
                <h1 
                    style=
                    "font-size: 40px; font-weight: bold; color:white; padding-bottom: 20px;">
                    Gallary
                </h1>
               <div class="row">
                    @foreach($gallary as $gallary)
                    <div class="col-md-4" style="padding-bottom: 20px">
                        <img 
                        style= "height:200px!important; width:300px!important;; object-fit: cover"
                        src="/gallary/{{$gallary->image}}">
                        <a 
                            class="btn btn-danger" 
                            href="{{url('delete_gallary',$gallary->id)}}"
                            style="margin-top: 20px">
                            Delete Image
                        </a>
                    </div>
                    @endforeach
               </div>
                

                <form 
                    action="{{url('upload_gallary')}}" 
                    method="POST" 
                    enctype="multipart/form-data">
                    @csrf  
                    <div style="padding: 30px; margin-top: 10px;">
                        <label style="color: white; font-weight: bold">Upload Image</label>
                        <input type="file" name="image" required>
                        <input class="btn btn-outline-primary" type="submit" value="Add Image">
                    </div>
                    
                </form>
            </center>
          </div>
        </div>
      </div>
      
   
    {{-- @include('admin.footer')
     --}}
    <!-- JavaScript files-->
  </body>
</html>