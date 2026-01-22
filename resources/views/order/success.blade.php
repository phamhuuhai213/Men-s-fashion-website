@extends('main')
@section('content')
<section class="order-confirm p-to-top">
    <div class="container">
      <div class="row-flex row-flex-product-detail">
        <p>
          Xác nhận đơn hàng:
          <span style="font-weight: bolder">Thành Công!</span>
        </p>
      </div>
        <div class="row-flex">
            <div class="order-confirm-content">
                  <p>
                  Đơn hàng của bạn đã được xác nhận 
                  <span style="font-weight: bolder"> &lt;Mã đơn hàng&gt; Thành Công!</span> <br />
                  <span span style="font-style: italic; font-size: small"
                  >Chúng tôi sẽ
                  <span style="font-weight: bolder">Giao Hàng</span> Trong thời gian tối đa là <strong>3</strong> ngày kể từ ngày đặt hàng. </span
                  >
                  </p>
                  <input type="button" value="Tiếp tục mua hàng" class="main-btn">
              </div>
        </div>
        <br> <br>
      </div>
    </div>
</section>
@endsection