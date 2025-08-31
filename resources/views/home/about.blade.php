<!DOCTYPE html>
<html lang="ja">
<head>
    @include('home.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</head>
<body>
   <div class="about">
         <div class="container-fluid" 
            style="background-color:bisque; padding: 10px; width: 95%">
            <div class="row">
               <div class="col-md-5" style="margin:auto">
                  <div class="titlepage" >
                     <h2 style="font-size: 1.5rem">About Us</h2>
                     <p style="font-size: 1.2rem">
                        K-Ash.com は社会貢献のためのサービス作りを行なっております。<br><br>
                        We have comfortable rooms in Osaka
                        where You may be interested in.
                        Our hotels were all run by local people there.
                     </p>
                     <button 
                        type="button" 
                        onClick="history.back()" 
                        style="
                           width:150px;  
                           background-color:green; 
                           /* margin:auto; */
                           color:white;
                           padding: 5px;
                           border-radius: 10px;
                           ";
                           >
                        戻る<br> Back to Home
                     </button>
                  </div>
               </div>

               <div class="col-md-7" >
                  <div class="about_img" style="">
                     <figure>
                        <img 
                        src="images/japanease_room3.jpg" 
                        alt="#"
                        width="70%"
                        />
                     </figure>
                  </div>
               </div>

            </div>
        </div>
</div>
</body>
</html>

