@extends('admin.master')
@section('content')
<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Đơn hàng
                    <small>Danh sách</small>
                </h1>
            </div>
            <!-- /.col-lg-12 -->
            @if(Session::has('thongbao'))
                <div class="alert alert-success">
                    {{ Session::get('thongbao') }}
                </div>
            @endif
            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th>ID</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Chi tiết</th>
                        <th>Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bills as $bill)
                    <tr class="odd gradeX" align="center">
                        <td>{{ $bill->id }}</td>
                        <td>{{ $bill->customer->name ?? 'N/A' }}</td>
                        <td>{{ $bill->date_order }}</td>
                        <td>{{ number_format($bill->total) }}đ</td>
                        <td>{{ $bill->payment }}</td>
                        <td>
                            <form action="{{ route('admin.billUpdateStatus', $bill->id) }}" method="POST">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="form-control">
                                    <option value="Pending" @if($bill->status == 'Pending') selected @endif>Đang xử lý</option>
                                    <option value="Shipping" @if($bill->status == 'Shipping') selected @endif>Đang giao hàng</option>
                                    <option value="Delivered" @if($bill->status == 'Delivered') selected @endif>Đã giao</option>
                                    <option value="Cancelled" @if($bill->status == 'Cancelled') selected @endif>Đã hủy</option>
                                </select>
                            </form>
                        </td>
                        <td class="center">
                            <i class="fa fa-info-circle fa-fw"></i>
                            <a href="{{ route('admin.billDetail', $bill->id) }}"> Xem</a>
                        </td>
                        <td class="center"><i class="fa fa-trash-o  fa-fw"></i><a href="{{ route('admin.billDelete', $bill->id) }}"> Xóa</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- /#page-wrapper -->
@endsection

@section('script')
<script src="{{ asset('source/admin/bower_components/DataTables/media/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('source/admin/bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.min.js') }}"></script>
<script>
$(document).ready(function() {
    $('#dataTables-example').DataTable({
            responsive: true
    });
});
</script>
@endsection
