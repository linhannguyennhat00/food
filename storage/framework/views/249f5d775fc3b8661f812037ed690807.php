<?php $__env->startSection('content'); ?>
<div class="container">
    <div id="content" class="space-top-none">
        <div class="main-content">
            <div class="space60">&nbsp;</div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="beta-products-list">
                        <h4>Tìm kiếm</h4>
                        <div class="beta-products-details">
                            <p class="pull-left">Tìm thấy <?php echo e(count($products)); ?> sản phẩm cho từ khóa "<?php echo e($keyword); ?>"</p>
                            <div class="clearfix"></div>
                        </div>

                        <div class="row">
                            <?php $stt=0; ?>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $stt++; ?>
                            <div class="col-sm-3">
                                <div class="single-item">
                                    <?php if($product->promotion_price != 0): ?>
                                        <div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
                                    <?php elseif($product->new == 1): ?>
                                        <div class="ribbon-wrapper"><div class="ribbon">New</div></div>
                                    <?php endif; ?>
                                    <div class="single-item-header">
                                        <a href="<?php echo e(route('banhang.chitiet', $product->id)); ?>"><img src="/source/image/product/<?php echo e($product->image); ?>" alt="" height="250px"></a>
                                    </div>
                                    <div class="single-item-body">
                                        <p class="single-item-title"><?php echo e($product->name); ?></p>
                                        <p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                            <?php if($product->promotion_price == 0): ?>
                                            <span class="flash-sale"><?php echo e(number_format($product->unit_price)); ?> đồng</span>
                                            <?php else: ?>
                                            <span class="flash-del"><?php echo e(number_format($product->unit_price)); ?> đồng</span>
                                            <span class="flash-sale"><?php echo e(number_format($product->promotion_price)); ?> đồng</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="single-item-caption">
                                        <a class="add-to-cart pull-left" href="<?php echo e(route('banhang.addtocart', $product->id)); ?>"><i class="fa fa-shopping-cart"></i></a>
                                        <a class="beta-btn primary" href="<?php echo e(route('banhang.chitiet', $product->id)); ?>">Chi tiết <i class="fa fa-chevron-right"></i></a>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            <?php if($stt % 4 == 0): ?>
                            <div class="space40">&nbsp;</div>
                            <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div> <!-- .beta-products-list -->
                </div>
            </div> <!-- end section with sidebar and main content -->
        </div> <!-- .main-content -->
    </div> <!-- #content -->
</div> <!-- .container -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('banhang.layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/banhang/search.blade.php ENDPATH**/ ?>