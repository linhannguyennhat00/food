@extends('admin.master')
@section('content')
<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Loại sản phẩm
                    <small>Sửa</small>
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
                <form action="{{ route('admin.postCateEdit', $cate->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Tên loại sản phẩm</label>
                        <input class="form-control" name="name" placeholder="Vui lòng nhập tên loại sản phẩm" value="{{ $cate->name }}" />
                    </div>
                    <div class="form-group">
                        <label>Mô tả loại sản phẩm</label>
                        <textarea class="form-control" rows="3" name="description">{{ $cate->description }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Hình ảnh</label>
                        <div>
                             <img src="/source/image/product/{{ $cate->image }}" width="150px" alt="">
                        </div>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-default">Sửa loại</button>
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
