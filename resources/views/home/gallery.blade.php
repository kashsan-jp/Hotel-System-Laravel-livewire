<div  class="gallery" style="margin-top:30px">
         <div class="container">
            <div class="row" style="margin-bottom:20px">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2>gallery</h2>
                  </div>
               </div>
            </div>
            <div class="row">

               @foreach ($gallary as $gallary)
                  <div class="col-md-4 col-sm-6" >
                     <div class="gallery_img" style="object-fit: cover; max-width:100%; height: auto">
                        <figure><img src="/gallary/{{$gallary->image}}" alt="#"/></figure>
                     </div>
                  </div>
               @endforeach

            </div>
         </div>
      </div>