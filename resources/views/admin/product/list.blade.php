@extends('admin.main')
@section('content')
<div class="admin-content-main-content-product-list">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên Sản Phẩm</th>
                <th>Giá Bán</th>
                <th>Giá Giảm</th>
                <th>Ngày Đăng</th>
                <th>Tùy Chỉnh</th>
            </tr>
        </thead>
        <tbody>
            <!-- ---- -->
           @foreach ($products as $product)
                <tr>
                    <td>{{$product -> id}}</td>
                    <td><img style="width: 70px;" src="{{asset($product -> image)}}" alt=""></td>
                    <td>{{$product -> ten}}</td>
                    <td>{{number_format($product -> gia)}}</td>
                    <td>{{number_format($product -> giamgia)}}</td>
                    <td>{{$product -> created_at}}</td>
                    <td>
                        <a href="/admin/product/edit/{{$product ->id}}" class="edit-class">Sửa</a>
                        |
                        <a onclick="removeRow(product_id = {{$product -> id}},url='/admin/product/delete')"  class="delete-class" href="#">Xóa</a>
                    </td>
                </tr>
           @endforeach
        </tbody>
    </table>
</div>
@endsection