@extends('admin.main')
@section('content')
<form action="" method="post">
  <div class="admin-content-main-content">
    <div class="admin-content-main-content-left" >
      <div class="admin-content-main-content-two-input">
          <input type="text" value="{{$product -> ten}}" name="ten" placeholder="Tên Sản Phẩm">
          <input type="text" value="{{$product -> chatlieu}}"  name="chatlieu" placeholder="Chất Liệu">
      </div>
      <div class="admin-content-main-content-two-input">
          <input type="text" value="{{$product -> gia}}"  name="gia" placeholder="Giá bán">
          <input type="text" value="{{$product -> giamgia}}"  name="giamgia" placeholder="Giá giảm">
      </div>
      <textarea class="editor-des" value=""  name="mota" id=""  placeholder="Đặc điểm nổi bật">{{$product -> mota}}</textarea><br>
      <textarea class="editor-content" value=""  name="noidung" id=""  placeholder="Mô tả sản phẩm">{{$product -> noidung}}</textarea><br>
      <button type="submit" class="main-btn">Cập Nhật Sản Phẩm</button>
    </div>
    <div class="admin-content-main-content-right">
      <div class="admin-content-main-content-right-image">
          <label style="display: inline-block;" class="image-lable" for="file">Ảnh Đại Diện</label>
          <input id="file" type="file">
          <input type="hidden" name="image" value="{{$product -> image}}" id="input-file-img-hiden">
          <div class="image-show" id="input-file-img">
              <img src="{{asset($product ->image)}}" alt="">
          </div>
      </div>
      <div class="admin-content-main-content-right-images">
          <label class="images-lable" for="files">Ảnh Sản Phẩm</label>
          <input id="files" type="file" multiple>
          <div class="images-show" id="input-file-imgs">
              @php
                $product_images = explode("*", $product ->images);
              @endphp
              @foreach ($product_images as  $product_image)
                <img src="{{asset($product_image)}}" alt="">
                <input type="hidden" name="images[]" value="{{$product_image}}" id="input-file-img-hiden">
              @endforeach
          </div>
      </div>
    </div>
    </div>
    @csrf
</form>
@endsection



