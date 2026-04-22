@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Lịch sử đơn hàng</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-body">
                <a href="{{ route('banhang.index') }}">Trang chủ</a> / <span>Lịch sử đơn hàng</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Phí ship</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bills as $bill)
                <tr>
                    <td>#{{ $bill->id }}</td>
                    <td>{{ $bill->date_order }}</td>
                    <td>{{ number_format($bill->total) }}đ</td>
                    <td>{{ number_format($bill->shipping_fee) }}đ</td>
                    <td>{{ $bill->payment }}</td>
                    <td>
                        @if($bill->status == 'Pending') 
                            <span class="label label-warning">Đang xử lý</span>
                        @elseif($bill->status == 'Shipping')
                            <span class="label label-primary">Đang giao hàng</span>
                        @elseif($bill->status == 'Delivered')
                            <span class="label label-success">Đã giao</span>
                        @elseif($bill->status == 'Cancelled')
                            <span class="label label-danger">Đã hủy</span>
                        @else
                            <span class="label label-info">{{ $bill->status }}</span>
                        @endif
                    </td>
                    <td>
                        <ul>
                        @foreach($bill->bill_detail as $detail)
                            <li>{{ $detail->product->name }} x {{ $detail->quantity }} ({{ number_format($detail->unit_price) }}đ)</li>
                        @endforeach
                        </ul>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
