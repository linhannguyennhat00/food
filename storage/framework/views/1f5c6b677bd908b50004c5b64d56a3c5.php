<?php $__env->startSection('content'); ?>
<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Sản phẩm
                    <small>Sửa</small>
                </h1>
            </div>
            <!-- /.col-lg-12 -->
            <div class="col-lg-7" style="padding-bottom:120px">
                <?php if(count($errors) > 0): ?>
                    <div class="alert alert-danger">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($err); ?><br>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <form action="<?php echo e(route('admin.productPostEdit', $product->id)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label>Loại sản phẩm</label>
                        <select class="form-control" name="id_type">
                            <option value="">Vui lòng chọn loại sản phẩm</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cate->id); ?>" <?php if($product->id_type == $cate->id): ?> selected <?php endif; ?>><?php echo e($cate->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tên sản phẩm</label>
                        <input class="form-control" name="name" placeholder="Vui lòng nhập tên sản phẩm" value="<?php echo e($product->name); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Mô tả sản phẩm</label>
                        <textarea class="form-control" rows="3" name="description"><?php echo e($product->description); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Giá gốc</label>
                        <input class="form-control" name="unit_price" placeholder="Vui lòng nhập giá gốc" value="<?php echo e($product->unit_price); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Giá khuyến mãi</label>
                        <input class="form-control" name="promotion_price" placeholder="Vui lòng nhập giá khuyến mãi" value="<?php echo e($product->promotion_price); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Đơn vị tính</label>
                        <input class="form-control" name="unit" placeholder="Ví dụ: cái, hộp, kg..." value="<?php echo e($product->unit); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Trạng thái (Mới)</label>
                        <label class="radio-inline">
                            <input name="new" value="1" <?php if($product->new == 1): ?> checked <?php endif; ?> type="radio">Mới
                        </label>
                        <label class="radio-inline">
                            <input name="new" value="0" <?php if($product->new == 0): ?> checked <?php endif; ?> type="radio">Cũ
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Hình ảnh sản phẩm</label>
                        <div>
                             <img src="/source/image/product/<?php echo e($product->image); ?>" width="150px" alt="">
                        </div>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-default">Sửa sản phẩm</button>
                    <button type="reset" class="btn btn-default">Làm mới</button>
                </form>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- /#page-wrapper -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/admin/product/edit.blade.php ENDPATH**/ ?>