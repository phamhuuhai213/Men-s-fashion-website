@extends('main')
@section('content')
<section class="order-confirm p-to-top">
    <div class="container">
      <div class="row-flex row-flex-product-detail">
        <p>
       
          Xác nhận đơn hàng:
          <span style="font-weight: bolder">#{{ $order->id }} của {{ Auth::user()->name }}</span>
        </p>
      </div>
        <div class="row-flex">
            <div class="order-confirm-content">
                  <p>
                  Đơn hàng của bạn đã được gửi
                  <span style="font-weight: bolder">Thành Công!</span> <br />
                  <span span style="font-style: italic; font-size: small"
                  >Vui lòng check
                  <span style="font-weight: bolder">Email</span> Đã đăng ký để
                  nhận và xác nhận đơn hàng</span
                  >
                  </p>
                  <input type="button" value="Tiếp tục mua hàng" class="main-btn continue-to-buy">
              </div>
        </div>
        <br> <br>
      </div>
    </div>
  </section>
@endsection