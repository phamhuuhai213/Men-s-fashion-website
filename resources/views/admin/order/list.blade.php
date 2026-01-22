@extends('admin.main')
@section('content')
<div class="admin-content-main-content-order-list">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Điện Thoại</th>
                <th>Email</th>
                <th>Địa chỉ</th>
                <th>Ghi Chú</th>
                <th>Chi Tiết</th>
                <th>Ngày</th>
                <th>Trạng Thái</th>
                <th>Tùy Biến</th>
            </tr>
        </thead>
        <tbody>
            <!-- ---- -->
           @foreach ($orders as $order )
                <tr>
                    <td>{{$order -> id}}</td>
                    <td>{{$order -> ten}}</td>
                    <td>{{$order -> dienthoai}}</td>
                    <td>{{$order -> email}}</td>
                    <td>{{$order -> diachi}}, {{$order -> thanhpho}}</td>
                    <td>{{$order -> ghichu}}</td>
                    <td>
                        <a href="/admin/order/detail/{{$order -> chitiet}}" class="edit-class">Chi Tiết</a>
                    </td>
                    <td>{{$order -> created_at}}</td>
                    <td><a class="non_confirm-order" href="">Chưa Xác Nhận</a></td>
                    <td>
                        <a class="delete-class" href="">Xóa</a>
                    </td>
                </tr>
           @endforeach
         
        
          

            
        </tbody>
    </table>
</div>
@endsection