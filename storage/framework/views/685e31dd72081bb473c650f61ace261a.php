<?php $__env->startSection('content'); ?>
    <div class="rev-slider">
        <div class="fullwidthbanner-container">
            <div class="fullwidthbanner">
                <div class="bannercontainer">
                    <div class="banner">
                        <ul>
                            <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li data-transition="boxfade" data-slotamount="20" class="active-revslide"
                                style="width: 100%; height: 100%; overflow: hidden; z-index: 18; visibility: hidden; opacity: 0;">
                                <div class="slotholder" style="width:100%;height:100%;" data-duration="undefined"
                                    data-zoomstart="undefined" data-zoomend="undefined" data-rotationstart="undefined"
                                    data-rotationend="undefined" data-ease="undefined" data-bgpositionend="undefined"
                                    data-bgposition="undefined" data-kenburns="undefined" data-easeme="undefined"
                                    data-bgfit="undefined" data-bgfitend="undefined" data-owidth="undefined"
                                    data-oheight="undefined">
                                    <div class="tp-bgimg defaultimg" data-lazyload="undefined" data-bgfit="cover"
                                        data-bgposition="center center" data-bgrepeat="no-repeat"
                                        data-lazydone="undefined" src="/source/image/slide/<?php echo e($slide->image); ?>"
                                        data-src="/source/image/slide/<?php echo e($slide->image); ?>"
                                        style="background-color: rgba(0, 0, 0, 0); background-repeat: no-repeat; background-image: url('/source/image/slide/<?php echo e($slide->image); ?>'); background-size: cover; background-position: center center; width: 100%; height: 100%; opacity: 1; visibility: inherit;">
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>

                <div class="tp-bannertimer"></div>
            </div>
        </div>
        <!--slider-->
    </div>
    <div class="container">
        <div id="content" class="space-top-none">
            <div class="main-content">
                <div class="space60">&nbsp;</div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="beta-products-list">
                            <h4>New Products</h4>
                            <div class="beta-products-details">
                                <p class="pull-left"><?php echo e(count($new_products)); ?> sản phẩm được tìm thấy</p>
                                <div class="clearfix"></div>
                            </div>

                            <div class="row">
                                <?php $stt=0; ?>
                                <?php $__currentLoopData = $new_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $new_product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $stt++; ?>
                                <div class="col-sm-3">
                                    <div class="single-item">
                                        <?php if($new_product->promotion_price!=0): ?>
                                            <div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
                                        <?php elseif($new_product->new==1): ?>
                                            <div class="ribbon-wrapper"><div class="ribbon">New</div></div>
                                        <?php endif; ?>
                                        <div class="single-item-header">
                                            <a href="<?php echo e(route('banhang.chitiet',$new_product->id)); ?>"><img src="/source/image/product/<?php echo e($new_product->image); ?>" alt="" height="250px"></a>
                                        </div>
                                        <div class="single-item-body">
                                            <p class="single-item-title"><?php echo e($new_product->name); ?></p>
                                            <p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                                <?php if($new_product->promotion_price==0): ?>
                                                <span class="flash-sale"><?php echo e(number_format($new_product->unit_price)); ?> đồng</span>
                                                <?php else: ?>
                                                <span class="flash-del"><?php echo e(number_format($new_product->unit_price)); ?> đồng</span>
                                                <span class="flash-sale"><?php echo e(number_format($new_product->promotion_price)); ?> đồng</span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        <div class="single-item-caption">
                                            <a class="add-to-cart pull-left" href="<?php echo e(route('banhang.addtocart',$new_product->id)); ?>"><i class="fa fa-shopping-cart"></i></a>
                                            <a class="beta-btn primary" href="<?php echo e(route('banhang.chitiet',$new_product->id)); ?>">Chi tiết <i class="fa fa-chevron-right"></i></a>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- cá»© 4 sáº£n pháº©m thÃ¬ ngáº¯t dÃ²ng -->
                                <?php if($stt % 4==0): ?>
                                <div class="space40">&nbsp;</div>
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div> <!-- .beta-products-list -->

                        <div class="space50">&nbsp;</div>

                        <div class="beta-products-list">
                            <h4>Top Products</h4>
                            <div class="beta-products-details">
                                <p class="pull-left"><?php echo e(count($top_products)); ?> sản phẩm được tìm thấy</p>
                                <div class="clearfix"></div>
                            </div>
                            <div class="row">
                                <?php $stt=0; ?>
                                <?php $__currentLoopData = $top_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $top_product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $stt++; ?>
                                <div class="col-sm-3">
                                    <div class="single-item">
                                        <?php if($top_product->promotion_price!=0): ?>
                                            <div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
                                        <?php elseif($top_product->new==1): ?>
                                            <div class="ribbon-wrapper"><div class="ribbon">New</div></div>
                                        <?php endif; ?>
                                        <div class="single-item-header">
                                            <a href="<?php echo e(route('banhang.chitiet',$top_product->id)); ?>"><img src="/source/image/product/<?php echo e($top_product->image); ?>" alt="" height="250px"></a>
                                        </div>
                                        <div class="single-item-body">
                                            <p class="single-item-title"><?php echo e($top_product->name); ?></p>
                                            <p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                                <?php if($top_product->promotion_price==0): ?>
                                                <span class="flash-sale"><?php echo e(number_format($top_product->unit_price)); ?> đồng</span>
                                                <?php else: ?>
                                                <span class="flash-del"><?php echo e(number_format($top_product->unit_price)); ?> đồng</span>
                                                <span class="flash-sale"><?php echo e(number_format($top_product->promotion_price)); ?> đồng</span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        <div class="single-item-caption">
                                            <a class="add-to-cart pull-left" href="<?php echo e(route('banhang.addtocart',$top_product->id)); ?>"><i class="fa fa-shopping-cart"></i></a>
                                            <a class="beta-btn primary" href="<?php echo e(route('banhang.chitiet',$top_product->id)); ?>">Chi tiết <i class="fa fa-chevron-right"></i></a>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- cá»© 4 sáº£n pháº©m thÃ¬ ngáº¯t dÃ²ng -->
                                <?php if($stt % 4==0): ?>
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


<?php echo $__env->make('banhang.layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/banhang/index.blade.php ENDPATH**/ ?>