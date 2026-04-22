<?php $__env->startSection('content'); ?>
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Lịch sử đơn hàng</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-body">
                <a href="<?php echo e(route('banhang.index')); ?>">Trang chủ</a> / <span>Lịch sử đơn hàng</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Phí ship</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#<?php echo e($bill->id); ?></td>
                    <td><?php echo e($bill->date_order); ?></td>
                    <td><?php echo e(number_format($bill->total)); ?>đ</td>
                    <td><?php echo e(number_format($bill->shipping_fee)); ?>đ</td>
                    <td><?php echo e($bill->payment); ?></td>
                    <td>
                        <?php if($bill->status == 'Pending'): ?> 
                            <span class="label label-warning">Đang xử lý</span>
                        <?php elseif($bill->status == 'Shipping'): ?>
                            <span class="label label-primary">Đang giao hàng</span>
                        <?php elseif($bill->status == 'Delivered'): ?>
                            <span class="label label-success">Đã giao</span>
                        <?php elseif($bill->status == 'Cancelled'): ?>
                            <span class="label label-danger">Đã hủy</span>
                        <?php else: ?>
                            <span class="label label-info"><?php echo e($bill->status); ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <ul>
                        <?php $__currentLoopData = $bill->bill_detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($detail->product->name); ?> x <?php echo e($detail->quantity); ?> (<?php echo e(number_format($detail->unit_price)); ?>đ)</li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div> <!-- #content -->
</div> <!-- .container -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('banhang.layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/banhang/order_history.blade.php ENDPATH**/ ?>