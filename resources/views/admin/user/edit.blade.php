@extends('admin.master')
@section('content')
<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Người dùng
                    <small>Chỉnh sửa</small>
                </h1>
            </div>
            <!-- /.col-lg-12 -->
            <div class="col-lg-7" style="padding-bottom:120px">
                @if(count($errors) > 0)
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $err)
                            {{ $err }}<br>
                        @endforeach
                    </div>
                @endif
                <form action="{{ route('admin.userPostEdit', $user->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Họ tên</label>
                        <input class="form-control" name="full_name" placeholder="Vui lòng nhập họ tên" value="{{ $user->full_name }}" />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Vui lòng nhập Email" value="{{ $user->email }}" readonly />
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu (Để trống nếu không muốn đổi)</label>
                        <input type="password" class="form-control" name="password" placeholder="Vui lòng nhập mật khẩu mới" />
                    </div>
                    <div class="form-group">
                        <label>Nhập lại mật khẩu</label>
                        <input type="password" class="form-control" name="re_password" placeholder="Vui lòng nhập lại mật khẩu mới" />
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <input class="form-control" name="phone" placeholder="Vui lòng nhập số điện thoại" value="{{ $user->phone }}" />
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ</label>
                        <input class="form-control" name="address" placeholder="Vui lòng nhập địa chỉ" value="{{ $user->address }}" />
                    </div>
                    <div class="form-group">
                        <label>Quyền hạn</label>
                        <label class="radio-inline">
                            <input name="level" value="1" @if($user->level == 1) checked @endif type="radio">Admin
                        </label>
                        <label class="radio-inline">
                            <input name="level" value="2" @if($user->level == 2) checked @endif type="radio">Kỹ thuật
                        </label>
                        <label class="radio-inline">
                            <input name="level" value="3" @if($user->level == 3) checked @endif type="radio">Khách hàng
                        </label>
                    </div>
                    <button type="submit" class="btn btn-default">Sửa người dùng</button>
                    <button type="reset" class="btn btn-default">Làm mới</button>
                </form>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- /#page-wrapper -->
@endsection
