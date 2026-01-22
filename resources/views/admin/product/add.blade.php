@extends('admin.main')
@section('content')
<form action="/admin/product/add" method="post">
  <div class="admin-content-main-content">
    <div class="admin-content-main-content-left" >
      <div class="admin-content-main-content-two-input">
          <input type="text" value="{{old('name')}}" name="ten" placeholder="Tên Sản Phẩm">
          <input type="text" value="{{old('chatlieu')}}"  name="chatlieu" placeholder="Chất Liệu">
      </div>
      <div class="admin-content-main-content-two-input">
          <input type="text" value="{{old('gia')}}"  name="gia" placeholder="Giá bán">
          <input type="text" value="{{old('giamgia')}}"  name="giamgia" placeholder="Giá giảm">
      </div>
      <textarea class="editor-des" value="{{old('mota')}}"  name="mota" id=""  placeholder="Đặc điểm nổi bật"></textarea><br>
      <textarea class="editor-content" value="{{old('noidung')}}"  name="noidung" id=""  placeholder="Mô tả sản phẩm"></textarea><br>
      <button type="submit" class="main-btn">Thêm Sản Phẩm</button>
    </div>
    <div class="admin-content-main-content-right">
      <div class="admin-content-main-content-right-image">
          <label style="display: inline-block;" class="image-lable" for="file">Ảnh Đại Diện</label>
          <input id="file" type="file">
          <input type="hidden" name="image" id="input-file-img-hiden">
          <div class="image-show" id="input-file-img">
    
          </div>
      </div>
      <div class="admin-content-main-content-right-images">
          <label class="images-lable" for="files">Ảnh Sản Phẩm</label>
          <input id="files" type="file" multiple>
          <div class="images-show" id="input-file-imgs">
    
          </div>
      </div>
    </div>
    </div>
    @csrf
</form>
@endsection



