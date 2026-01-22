@extends('main')
@section('content')

<div class="p-to-top">
        {{-- <h1>Trang Login</h1>
        <form action="/check_login" method="POST"  >
            <input type="text" name="email" placeholder="Email"> <br>
            <input type="password" name="password" placeholder="Password"> <br>
            <button type="submit">Login</button>
            @csrf
        </form> --}}
        <div class="dangnhap">
            <div class="wrapper">
                <div class="wrapper-heading">
                  <h1>Đăng Ký</h1>
                </div>
                <form action="/register/send" method="POST">
                  <div class="input-box">
                    <input id="username" name="email"  type="text" placeholder="Email" required />
                    <i class="bx bxs-user"></i>
                  </div>
          
                  <div class="input-box">
                    <input
                      id="password"
                      type="password" 
                      name="password"
                      class="input"
                      placeholder="Password"
                      required
                    />
                    <i class="bx bxs-lock-alt" style="cursor: pointer"></i>
                    <i
                      class="bx bx-lock-open-alt"
                      style="display: none; cursor: pointer"
                    ></i>
                  </div>
                  
          
                  <p>&nbsp;</p>
                  <div class="remember-forgot">
                    <label> <input type="checkbox" />Nhớ mật khẩu</label>
                    <a href="#">Quên mật khẩu?</a>
                  </div>
          
                  <button id="btnSignup" type="submit" class="btn">ĐĂNG KÝ</button>
                  
          
                  <div class="register-link">
                    <p>
                      Bạn chưa có tài khoản?
                      <a href="/login">Đăng nhập</a>
                    </p>
                    <p style="color: red">{{ session('success') }}</p>
                  </div>
                  @csrf
                </form>
              </div>
        </div>
        
    
</div>
@endsection

<style>
  .dangnhap {
  display: flex;
  justify-content: center;
  align-items: center;
  background: rgb(255, 255, 255);
  background-size: cover;
  background-position: center;
  }

  .wrapper {
  width: 420px;
  background: rgba(194, 188, 188, 0.2);
  border: 2px solid rgba(54, 4, 4, 0.2);
  backdrop-filter: blur(20px);
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
  color: #000000;
  border-radius: 10px;
  padding: 30px 40px;
  }

  .wrapper h1 {
  font-size: 36px;
  text-align: center;
  }

  .wrapper .input-box {
  position: relative;
  width: 100%;
  height: 50px;
  margin: 30px 0;
  }

  .input-box input {
  width: 100%;
  height: 100%;
  background: transparent;
  border: none;
  outline: none;
  border: 2px solid rgba(159, 148, 148, 0.2);
  border-radius: 40px;
  font-size: 16px;
  color: #000000;
  padding: 30px 20px 30px 20px;
  }

  .input-box input::placeholder {
  color: #000000;
  }

  .input-box i {
  position: absolute;
  right: 20px;
  top: 50%;
  transform: translateY(-10%);
  font-size: 20px;
  }

  .bx-lock-open-alt,
  .bxs-lock-alt {
  color: rgb(0, 0, 0);
  }

  .wrapper .remember-forgot {
  display: flex;
  justify-content: space-between;
  font-size: 14.5px;
  margin: -15px 0 15px;
  }

  .remember-forgot label input {
  accent-color: #000000;
  margin-right: 3px;
  }

  .remember-forgot a {
  color: #000000;
  text-decoration: none;
  }

  .remember-forgot a:hover {
  text-decoration: underline;
  }

  .wrapper .btn {
  width: 100%;
  height: 45px;
  background: #ffffff;
  border: none;
  outline: none;
  border-radius: 40px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  cursor: pointer;
  font-size: 16px;
  color: #333;
  font-weight: 600;
  }

  .wrapper .register-link {
  font-size: 14.5;
  text-align: center;
  margin: 20px 0 15px;
  }

  .register-link p a {
  color: #000000;
  text-decoration: none;
  font-weight: 600;
  }

  .register-link p a:hover {
  text-decoration: underline;
  }
</style>

