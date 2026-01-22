@extends('main')
@section('content')
    <section class="product-detail p-to-top">
        <form action="/cart/add" method="POST">
          <div class="container">
            <div class="row-flex row-flex-product-detail">
              <p>Sản Phẩm</p>
              <i class="fa-solid fa-arrow-right"></i>
              <p>{{$product -> ten}}</p>
            </div>
            <div class="row-grid">
              <div class="product-detail-left">
                <img class="main-image" src="{{asset($product -> image)}}" alt="" />
                <div class="product-images-items">
                  @php
                    $product_images = explode("*", $product -> images);
                  @endphp
                  <img class="main-image" src="{{asset($product -> image)}}" alt="" />
                  @foreach ($product_images as $product_image)
                    <img src="{{asset($product_image)}}" alt="" />
                  @endforeach
                
  
                  <!-- <img src="./asset/img/product1.5.jpg" alt="" /> -->
                </div>
              </div>
              <div class="product-detail-right">
                <div class="product-detail-right-information">
                  <h1>{{$product -> ten}}</h1>
                  <span>{{$product -> chatlieu}}</span>
                  <div class="products-item-price">
                    <p>
                      {{number_format($product -> gia)}}<sup>đ</sup><span>{{number_format($product -> giamgia)}}</span><sup>đ</sup>
                    </p>
                  </div>
                </div>
  
                <div class="row-flex h2-heading">
                  <h2>Đặc điểm nổi bật:</h2>
                </div>
  
                <div class="product-detail-right-des">
                  {!!$product -> mota!!}
                </div>
                <div class="product-detail-right-quantity">
                  <h2>Số lượng:</h2>
                  <div class="product-detail-right-quantity-input">
                    <i class="fa-solid fa-minus"></i>
                    <input onkeydown="return false" class="quantity-input" name="product_qty" type="number"value="1" />
                    <input type="hidden" value="{{$product ->id}}" name="product_id" />
                    <i class="fa-solid fa-plus"></i>
                  </div>
                </div>
                <div class="product-detail-right-button">
                  <input type="submit" class="main-btn add-cart" value="Thêm vào giỏ hàng"/>
                </div>
              </div>
            </div>
  
            <div class="row-flex h2-heading">
              <h2>Chi Tiết Sản Phẩm</h2>
            </div>
  
            <div class="row-flex">
              <div class="product-detail-content">
                {!!$product -> noidung!!}
            
                </div>
              
            </div>
          </div>
          @csrf
        </form>
    </section>
@endsection