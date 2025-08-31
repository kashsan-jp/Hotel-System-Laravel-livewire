<!DOCTYPE html>
<html lang="ja">
 <head>
    @include('home.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
 </head>
<body>
    <div class="contact" style="background-color:bisque; padding-top: 20px">
         <div class="container">
            <div class="row" >
               <div class="col-md-12">
                    <div class="titlepage">
                        <h2>Contact Us</h2>
                    </div>
                    
                  @if (session()->has('message'))
                     <div class="alert alert-success">
                        <button type="button" class="close" data-bs-dismiss='alert'>X</button>
                        {{session()->get('message')}}
                     </div>
                  @endif
                </div>
            </div>
            <div class="row" style="margin: auto">
               <div class="col-md-6">
                  <form 
                     id="request" 
                     class="main_form" 
                     action="{{url('contact')}}" 
                     method="POST"
                     >

                     @csrf

                     <div class="row">
                        <div class="col-md-12 ">
                           <input 
                              class="contactus" 
                              placeholder="Name" 
                              type="type" 
                              name="name"
                              required
                              style="width: 200px"> 
                        </div>
                        <div class="col-md-12">
                           <input 
                              class="contactus" 
                              placeholder="Email" 
                              type="email" 
                              name="email"
                              required> 
                        </div>
                        <div class="col-md-12">
                           <input 
                              class="contactus" 
                              placeholder="Phone Number" 
                              type="number" 
                              name="phone"
                              required>                          
                        </div>
                        <div class="col-md-12"> 
                           <textarea 
                              class="textarea" 
                              {{-- placeholder="Message"  --}}
                              type="type" 
                              name="message"
                              required>
                              Message
                           </textarea>
                        </div>

                        {{-- Buttons --}}
                            <div class="col-md-12" style="margin-bottom: 20px; display:flex">
                                <button 
                                    type="submit"
                                    class="send_btn"
                                    style="margin-right:10px"
                                    >
                                    Send
                                </button>
                                <button 
                                    type="button" 
                                    onClick="history.back()" 
                                    style="
                                        width:150px;  
                                        background-color:green; 
                                        margin:auto;
                                        color:white;
                                        padding: 5px;
                                        border-radius: 10px;
                                        ";
                                        >
                                    戻る<br> Back to Home
                                </button>
                            </div>
                       
                        
                  </form>
               </div>
               {{-- <div class="col-md-6">
                  <div class="map_main">
                     <div class="map-responsive">
                        <iframe src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA0s1a7phLN0iaD6-UE7m4qP-z21pH0eSc&amp;q=Eiffel+Tower+Paris+France" width="600" height="400" frameborder="0" style="border:0; width: 100%;" allowfullscreen=""></iframe>
                     </div>
                  </div>
               </div> --}}
            </div>
         </div>
      </div>
</body>
</html>

 
 
 