@extends('main')
@section('content')
    <section class="cart-section p-to-top">
        <form action="/cart/send" method="post">
          <div class="container">
            <div class="row-flex row-flex-product-detail">
              <p>Giỏ Hàng</p>
            </div>
            <div class="row-grid">
              <div class="cart-section-left">
                <h2 class="main-h2">Chi Tiết Đơn Hàng</h2>
                <div class="cart-section-left-detail">
                  <table>
                    <thead>
                      <tr>
                        <th>Ảnh</th>
                        <th>Sản Phẩm</th>
                        <th>Thành Tiền</th>
                        <th>Xóa</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- ---- -->
                        @php
                          $tongtienfull =0;
                        @endphp
                      @foreach ($products as $product)
                        @php
                          $tongtien = $product -> giamgia * Session::get('cart')[$product ->id];
                          $tongtienfull = $tongtienfull + $tongtien; 
                        @endphp
                        <tr>
                          <td>
                            <img class="cart-img" style="width: 70px" src="{{asset($product -> image)}}" alt="" />
                          </td>
                          <td>
                            <div class="product-detail-right-information">
                              <h1>{{$product -> ten}}</h1>
  
                              <div class="products-item-price">
                                <p>
                                  {{number_format($product -> giamgia)}}<sup>đ</sup><span>{{number_format($product ->gia)}}</span><sup>đ</sup>
                                </p>
                              </div>
                            </div>
                            <div class="product-detail-right-quantity-input">
                              <i class="fa-solid fa-minus"></i>
                              <input onkeydown="return false" class="quantity-input" name="product_id[{{$product -> id}}]" type="number" value="{{Session::get('cart')[$product ->id]}}" />
                              <i class="fa-solid fa-plus"></i>
                            </div>
                          </td>
                          <td>
                            <p>{{number_format($tongtien)}}<sup>đ</sup></p>
                          </td>
                          <td><a href="/cart/delete/{{$product -> id}}"><i class="ri-delete-bin-2-fill"></i></a></td>
                        </tr>
                      @endforeach
                      <tr>
                        <td style="font-weight: bold" colspan="2">Tổng Tiền</td>
                        <td style ="font-weight: bold; text-align:center">{{number_format($tongtienfull)}} <sup>đ</sup></td>
                        <td></td>
                      </tr>
                      <!-- ----- -->
                    </tbody>
                  </table>
                  <br />
                  <button formaction="/cart/update" class="main-btn">Cập Nhật Giỏ Hàng</button>
                  <a style="font-style: italic" href="/">>>Tiếp tục mua hàng</a>
                </div>
                <br> <br>
              </div>
              <div class="cart-section-right">
                <h2 class="main-h2">Thông Tin Giao Hàng</h2>
                <div class="cart-section-right-input-name-phone">
                  <input type="text" required name="ten" placeholder="Tên" id="" />
                  <input type="tel" required name="dienthoai" placeholder="Điện Thoại" id="" />
                </div>
                <div class="cart-section-right-input-email">
                  <input style="width: 100%" type="email"  required name="email" placeholder="Email"  id="" />
                </div>
                <div class="cart-section-right-select">
                  <select name="thanhpho" required id="city" >
                    <option value="">Tỉnh/Tp</option>
                  </select>
                  <select name="quanhuyen" required id="district">
                    <option value="">Quận /huyện</option>
                  </select>
                  <select name="phuongxa"  required id="ward">
                    <option value="">Phường/xã</option>
                  </select>
                </div>
                <div class="cart-section-right-input-adress">
                  <input style="width: 100%" type="text" name="diachi" required placeholder="Địa Chỉ" id="" />
                </div>
                <div class="cart-section-right-input-note">
                  <input style="width: 100%" type="text" name="ghichu" required placeholder="Ghi Chú" id="" />
                </div>
                <button class="main-btn">Gửi Đơn Hàng</button>
              </div>
            </div>
          </div>
          @csrf
        </form>
    </section>
@endsection
@section('footer')
    <!-- API Tinh Thanh -->
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"
      referrerpolicy="no-referrer"
    ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>
    <script src="{{asset('frontend/asset/js/apiprovince.js')}}"></script>
@endsection