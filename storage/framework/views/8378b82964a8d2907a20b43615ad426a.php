<?php $__env->startSection('content'); ?>
<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Chi tiết đơn hàng
                    <small>#<?php echo e($bill->id); ?></small>
                </h1>
            </div>
            <!-- /.col-lg-12 -->
            <div class="col-md-6">
                <h4>Thông tin khách hàng</h4>
                <p><strong>Họ tên:</strong> <?php echo e($bill->customer->name ?? 'N/A'); ?></p>
                <p><strong>Email:</strong> <?php echo e($bill->customer->email ?? 'N/A'); ?></p>
                <p><strong>Số điện thoại:</strong> <?php echo e($bill->customer->phone_number ?? 'N/A'); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo e($bill->customer->address ?? 'N/A'); ?></p>
                <p><strong>Ghi chú:</strong> <?php echo e($bill->note); ?></p>
            </div>
            <div class="col-md-6">
                <h4>Thông tin thanh toán</h4>
                <p><strong>Phương thức:</strong> <?php echo e($bill->payment); ?></p>
                <p><strong>Ngày đặt:</strong> <?php echo e($bill->date_order); ?></p>
                <p><strong>Phí vận chuyển:</strong> <?php echo e(number_format($bill->shipping_fee)); ?>đ</p>
                <p><strong>Tổng cộng:</strong> <?php echo e(number_format($bill->total)); ?>đ</p>
                <p><strong>Trạng thái:</strong> <?php echo e($bill->status); ?></p>
            </div>
            
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr align="center">
                        <th>Sản phẩm</th>
                        <th>Hình ảnh</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $bill->bill_detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr align="center">
                        <td><?php echo e($detail->product->name); ?></td>
                        <td><img src="/source/image/product/<?php echo e($detail->product->image); ?>" width="50px" alt=""></td>
                        <td><?php echo e(number_format($detail->unit_price)); ?>đ</td>
                        <td><?php echo e($detail->quantity); ?></td>
                        <td><?php echo e(number_format($detail->unit_price * $detail->quantity)); ?>đ</td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            
            <div class="col-lg-12">
                <a href="<?php echo e(route('admin.billList')); ?>" class="btn btn-default">Quay lại danh sách</a>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- /#page-wrapper -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/admin/bill/detail.blade.php ENDPATH**/ ?>