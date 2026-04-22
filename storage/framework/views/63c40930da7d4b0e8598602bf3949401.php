<?php $__env->startSection('content'); ?>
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
            <?php if(Session::has('thongbao')): ?>
                <div class="alert alert-success">
                    <?php echo e(Session::get('thongbao')); ?>

                </div>
            <?php endif; ?>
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
                    <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="odd gradeX" align="center">
                        <td><?php echo e($bill->id); ?></td>
                        <td><?php echo e($bill->customer->name ?? 'N/A'); ?></td>
                        <td><?php echo e($bill->date_order); ?></td>
                        <td><?php echo e(number_format($bill->total)); ?>đ</td>
                        <td><?php echo e($bill->payment); ?></td>
                        <td>
                            <form action="<?php echo e(route('admin.billUpdateStatus', $bill->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <select name="status" onchange="this.form.submit()" class="form-control">
                                    <option value="Pending" <?php if($bill->status == 'Pending'): ?> selected <?php endif; ?>>Đang xử lý</option>
                                    <option value="Shipping" <?php if($bill->status == 'Shipping'): ?> selected <?php endif; ?>>Đang giao hàng</option>
                                    <option value="Delivered" <?php if($bill->status == 'Delivered'): ?> selected <?php endif; ?>>Đã giao</option>
                                    <option value="Cancelled" <?php if($bill->status == 'Cancelled'): ?> selected <?php endif; ?>>Đã hủy</option>
                                </select>
                            </form>
                        </td>
                        <td class="center">
                            <i class="fa fa-info-circle fa-fw"></i>
                            <a href="<?php echo e(route('admin.billDetail', $bill->id)); ?>"> Xem</a>
                        </td>
                        <td class="center"><i class="fa fa-trash-o  fa-fw"></i><a href="<?php echo e(route('admin.billDelete', $bill->id)); ?>"> Xóa</a></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- /#page-wrapper -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="<?php echo e(asset('source/admin/bower_components/DataTables/media/js/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(asset('source/admin/bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.min.js')); ?>"></script>
<script>
$(document).ready(function() {
    $('#dataTables-example').DataTable({
            responsive: true
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/admin/bill/list.blade.php ENDPATH**/ ?>