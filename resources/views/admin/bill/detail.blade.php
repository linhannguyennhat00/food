@extends('admin.master')
@section('content')
<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Chi tiết đơn hàng
                    <small>#{{ $bill->id }}</small>
                </h1>
            </div>
            <!-- /.col-lg-12 -->
            <div class="col-md-6">
                <h4>Thông tin khách hàng</h4>
                <p><strong>Họ tên:</strong> {{ $bill->customer->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $bill->customer->email ?? 'N/A' }}</p>
                <p><strong>Số điện thoại:</strong> {{ $bill->customer->phone_number ?? 'N/A' }}</p>
                <p><strong>Địa chỉ:</strong> {{ $bill->customer->address ?? 'N/A' }}</p>
                <p><strong>Ghi chú:</strong> {{ $bill->note }}</p>
            </div>
            <div class="col-md-6">
                <h4>Thông tin thanh toán</h4>
                <p><strong>Phương thức:</strong> {{ $bill->payment }}</p>
                <p><strong>Ngày đặt:</strong> {{ $bill->date_order }}</p>
                <p><strong>Phí vận chuyển:</strong> {{ number_format($bill->shipping_fee) }}đ</p>
                <p><strong>Tổng cộng:</strong> {{ number_format($bill->total) }}đ</p>
                <p><strong>Trạng thái:</strong> {{ $bill->status }}</p>
            </div>
            
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr align="center">
                        <th>Sản phẩm</th>
                        <th>Hình ảnh</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bill->bill_detail as $detail)
                    <tr align="center">
                        <td>{{ $detail->product->name }}</td>
                        <td><img src="/source/image/product/{{ $detail->product->image }}" width="50px" alt=""></td>
                        <td>{{ number_format($detail->unit_price) }}đ</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>{{ number_format($detail->unit_price * $detail->quantity) }}đ</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="col-lg-12">
                <a href="{{ route('admin.billList') }}" class="btn btn-default">Quay lại danh sách</a>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- /#page-wrapper -->
@endsection
