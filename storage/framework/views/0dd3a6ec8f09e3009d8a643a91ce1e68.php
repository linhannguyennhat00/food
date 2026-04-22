<?php $__env->startSection('content'); ?>
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Hòm thư thông báo</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="<?php echo e(route('banhang.index')); ?>">Trang chủ</a> / <span>Thông báo</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <div class="row">
            <div class="col-sm-12">
                <h3>Tất cả thông báo của bạn</h3>
                <div class="space20">&nbsp;</div>
                
                <?php if(isset($all_notifications) && count($all_notifications) > 0): ?>
                    <div class="list-group">
                        <?php $__currentLoopData = $all_notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $noti): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('banhang.markRead', $noti->id)); ?>" class="list-group-item <?php echo e($noti->read_at ? '' : 'list-group-item-info'); ?>" style="padding: 20px; border-radius: 0; margin-bottom: 2px;">
                                <div class="row">
                                    <div class="col-sm-1 text-center">
                                        <i class="fa fa-<?php echo e($noti->read_at ? 'envelope-open-o' : 'bell'); ?> fa-2x" style="color: <?php echo e($noti->read_at ? '#999' : '#3498db'); ?>;"></i>
                                    </div>
                                    <div class="col-sm-11">
                                        <h4 class="list-group-item-heading" style="color: #333; font-weight: <?php echo e($noti->read_at ? 'normal' : 'bold'); ?>;"><?php echo e($noti->data['message']); ?></h4>
                                        <p class="list-group-item-text" style="color: #777; margin-top: 5px;">
                                            <i class="fa fa-clock-o"></i> <?php echo e($noti->created_at->format('d/m/Y H:i')); ?> (<?php echo e($noti->created_at->diffForHumans()); ?>)
                                            <?php if(!$noti->read_at): ?>
                                                <span class="label label-danger" style="margin-left: 10px;">Mới</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="row text-center">
                        <?php echo e($all_notifications->links()); ?>

                    </div>
                <?php else: ?>
                    <div class="alert alert-info">Bạn hiện tại chưa có thông báo nào.</div>
                <?php endif; ?>
                <div class="space50">&nbsp;</div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('banhang.layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/banhang/notifications.blade.php ENDPATH**/ ?>