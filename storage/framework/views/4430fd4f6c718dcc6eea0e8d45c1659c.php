<?php $__env->startSection('content'); ?>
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
                <?php if(count($errors) > 0): ?>
                    <div class="alert alert-danger">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($err); ?><br>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <form action="<?php echo e(route('admin.postCateEdit', $cate->id)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label>Tên loại sản phẩm</label>
                        <input class="form-control" name="name" placeholder="Vui lòng nhập tên loại sản phẩm" value="<?php echo e($cate->name); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Mô tả loại sản phẩm</label>
                        <textarea class="form-control" rows="3" name="description"><?php echo e($cate->description); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Hình ảnh</label>
                        <div>
                             <img src="/source/image/product/<?php echo e($cate->image); ?>" width="150px" alt="">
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/admin/category/cate_edit.blade.php ENDPATH**/ ?>