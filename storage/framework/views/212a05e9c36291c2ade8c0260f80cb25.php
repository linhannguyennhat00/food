<?php $__env->startSection('content'); ?>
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
                <?php if(count($errors) > 0): ?>
                    <div class="alert alert-danger">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($err); ?><br>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <form action="<?php echo e(route('admin.userPostEdit', $user->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label>Họ tên</label>
                        <input class="form-control" name="full_name" placeholder="Vui lòng nhập họ tên" value="<?php echo e($user->full_name); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Vui lòng nhập Email" value="<?php echo e($user->email); ?>" readonly />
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
                        <input class="form-control" name="phone" placeholder="Vui lòng nhập số điện thoại" value="<?php echo e($user->phone); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ</label>
                        <input class="form-control" name="address" placeholder="Vui lòng nhập địa chỉ" value="<?php echo e($user->address); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Quyền hạn</label>
                        <label class="radio-inline">
                            <input name="level" value="1" <?php if($user->level == 1): ?> checked <?php endif; ?> type="radio">Admin
                        </label>
                        <label class="radio-inline">
                            <input name="level" value="2" <?php if($user->level == 2): ?> checked <?php endif; ?> type="radio">Kỹ thuật
                        </label>
                        <label class="radio-inline">
                            <input name="level" value="3" <?php if($user->level == 3): ?> checked <?php endif; ?> type="radio">Khách hàng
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/admin/user/edit.blade.php ENDPATH**/ ?>