<!DOCTYPE html>
<html lang="ja">
<head>
    @include('home.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</head>
<div class="gallery">
         <div class="container" 
         style="background-color:bisque; padding: 10px; width: 90%"
         >
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2>gallery</h2>
                  </div>
               </div>
            </div>
            <div class="row">

               @foreach ($gallary as $gallary)
                  <div class="col-md-3 col-sm-6">
                     <div class="gallery_img">
                        <figure><img src="/gallary/{{$gallary->image}}" alt="#"/></figure>
                     </div>
                  </div>
               @endforeach

            </div>
            <div style="margin-bottom:30px;">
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
         </div>
      </div>
      
</html>