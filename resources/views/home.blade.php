<!DOCTYPE html>
<html lang="vi">
  <head>
        @include('parts.head')
  </head>
  <body>
    <!-- header -->
        @include('parts.header')
    
    <!-- slider -->
    <section class="slider">
      <div class="slider-items">
        <div class="slider-item">
          <img src="{{asset('frontend/asset/img/LDP_CASUAL.webp')}}"alt="" />
        </div>

      </div>
      

    </section>

    

    <!-- hotproduct -->
   <section class="hot-products ">
      <div class="container">
        <div class="row-grid">
          <p class="heading-text">Sản Phẩm Mới</p>
        </div>
        <br />
          <div class="row-grid row-grid-hot-products">
            <!-- --- -->
            @foreach ($products as $product)
            <div class="hot-products-item">
              <a href="/product/{{$product -> id}}"><img src="{{asset($product -> image)}}" alt=""/></a>
              <p><a href="/product/{{$product -> id}}">{{$product -> ten}}</a></p>
              <span>{{$product -> chatlieu}}</span>
            <div class="products-item-price">
              <p>{{number_format($product -> giamgia)}}<sup>đ</sup><span>{{number_format($product -> gia)}}</span><sup>đ</sup></p>
            </div>
          </div>
            @endforeach
          
            <!-- --- -->
          </div>
        </div>
      </div>
    </section>
      

    <!-- foooter -->
        @include('parts.footer')
  
  </body>
</html>
