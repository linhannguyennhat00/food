@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Thông tin cá nhân</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-body">
                <a href="{{ route('banhang.index') }}">Trang chủ</a> / <span>Hồ sơ</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <form action="{{ route('banhang.postprofile') }}" method="post" class="beta-form-checkout">
            @csrf
            <div class="row">
                <div class="col-sm-6">
                    <h4>Chỉnh sửa thông tin</h4>
                    <div class="space20">&nbsp;</div>

                    @if(Session::has('success'))
                        <div class="alert alert-success">{{ Session::get('success') }}</div>
                    @endif

                    @if(count($errors) > 0)
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $err)
                                {{ $err }}<br>
                            @endforeach
                        </div>
                    @endif

                    <div class="form-block">
                        <label for="full_name">Họ tên*</label>
                        <input type="text" name="full_name" value="{{ $user->full_name }}" required>
                    </div>

                    <div class="form-block">
                        <label for="email">Email*</label>
                        <input type="email" value="{{ $user->email }}" readonly>
                    </div>

                    <div class="form-block">
                        <label for="phone">Số điện thoại*</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" required>
                    </div>

                    <div class="form-block">
                        <label for="address">Địa chỉ*</label>
                        <input type="text" name="address" value="{{ $user->address }}" required>
                    </div>

                    <div class="form-block">
                        <label for="password">Mật khẩu mới (Để trống nếu không đổi)</label>
                        <input type="password" name="password">
                    </div>

                    <div class="form-block">
                        <label for="repassword">Nhập lại mật khẩu mới</label>
                        <input type="password" name="repassword">
                    </div>

                    <div class="form-block">
                        <button type="submit" class="btn btn-primary" style="background: #337ab7; color: white; padding: 10px 20px; border: none; border-radius: 5px;">Cập nhật</button>
                    </div>
                </div>
            </div>
        </form>
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
