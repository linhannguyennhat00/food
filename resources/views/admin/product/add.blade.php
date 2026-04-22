@extends('admin.master')
@section('content')
<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Sản phẩm
                    <small>Thêm</small>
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
                <form action="{{ route('admin.productPostAdd') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Loại sản phẩm</label>
                        <select class="form-control" name="id_type">
                            <option value="">Vui lòng chọn loại sản phẩm</option>
                            @foreach($categories as $cate)
                            <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tên sản phẩm</label>
                        <input class="form-control" name="name" placeholder="Vui lòng nhập tên sản phẩm" />
                    </div>
                    <div class="form-group">
                        <label>Mô tả sản phẩm</label>
                        <textarea class="form-control" rows="3" name="description"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Giá gốc</label>
                        <input class="form-control" name="unit_price" placeholder="Vui lòng nhập giá gốc" />
                    </div>
                    <div class="form-group">
                        <label>Giá khuyến mãi</label>
                        <input class="form-control" name="promotion_price" placeholder="Vui lòng nhập giá khuyến mãi" />
                    </div>
                    <div class="form-group">
                        <label>Đơn vị tính</label>
                        <input class="form-control" name="unit" placeholder="Ví dụ: cái, hộp, kg..." />
                    </div>
                    <div class="form-group">
                        <label>Trạng thái (Mới)</label>
                        <label class="radio-inline">
                            <input name="new" value="1" checked="" type="radio">Mới
                        </label>
                        <label class="radio-inline">
                            <input name="new" value="0" type="radio">Cũ
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Sản phẩm nổi bật (Top)</label>
                        <label class="radio-inline">
                            <input name="top" value="1" type="radio">Nổi bật
                        </label>
                        <label class="radio-inline">
                            <input name="top" value="0" checked="" type="radio">Bình thường
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Hình ảnh sản phẩm</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-default">Thêm sản phẩm</button>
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
