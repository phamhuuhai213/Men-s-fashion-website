<header class="header">
    <div class="container">
      <div class="row-flex">
        <div class="header-bar-icon">
          <i class='bx bx-menu'></i>
        </div>
        <div class="header-logo" >
          <a href="/"><img style="height: 50px;" src="{{asset('frontend/asset/img/logo.png')}}" alt="Logo" /></a>
        </div>
        <div class="header-logo-mobile"><img src="{{asset('frontend/asset/img/logo-mobile.png')}}" alt="Logo-Mobile" /></div>
        <div class="header-nav">
          <nav>
            <ul >
              <li ><a href="./sanpham.html"style=" text-decoration: none ">SẢN PHẨM</a></li>
              <li>
                <a  href="./dolot.html" style=" text-decoration: none ">ĐỒ LÓT </a>
              </li>
              <li>
                <a  href="./machangngay.html"style=" text-decoration: none ">MẶC HÀNG NGÀY</a>
              </li>
              <li>
                <a  href="./chaybo.html"style=" text-decoration: none ">ĐỒ THỂ THAO</a>
              </li>
            </ul>
          </nav>
        </div>
        
        <div class="header-search" >
           <input type="text" placeholder="Tìm Kiếm" >
            <i class='bx bx-search'></i>
        </div>

        <div class="user-info">
          @if(Auth::check())
              <span>Xin chào, {{ Auth::user()->name }}</span> <br>
              <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #007bff; cursor: pointer;">Đăng xuất</button>
            </form>
          @else
              <a href="/login">Đăng nhập</a>
          @endif
        </div>


        @php
        // Lấy giỏ hàng từ session
        $cart = Session::get('cart', []); 
      
        // Lấy số lượng sản phẩm trong giỏ hàng (nếu có sản phẩm)
        $totalItems = 0;
        foreach ($cart as $productId => $quantity) {
            $totalItems += $quantity;  // Cộng dồn số lượng sản phẩm
        }
        @endphp
        
        <div class="header-cart">
              <i class="bx bx-cart" style="font-size: 30px;" number='{{ $totalItems }}'></i>
        </div>
        
    
        
        
        
      
        

      </div>
    
    </div> 
  </div>  
</header>