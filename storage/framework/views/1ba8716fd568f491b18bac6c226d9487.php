<?php $__env->startSection('content'); ?>
	<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Product</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb font-large">
					<a href="<?php echo e(route('banhang.index')); ?>">Home</a> / <span>Product</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>

	<div class="container">
		<div id="content">
			<div class="row">
				<div class="col-sm-9">

					<div class="row">
						<div class="col-sm-4">
							<img src="/source/image/product/<?php echo e($sanpham->image); ?>" alt="" height="250px">
						</div>
						<div class="col-sm-8">
							<div class="single-item-body">
								<p class="single-item-title"><?php echo e($sanpham->name); ?></p>
								<p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                    <?php if($sanpham->promotion_price==0): ?>
                                        <span class="flash-sale"><?php echo e(number_format($sanpham->unit_price)); ?> đồng</span>
                                    <?php else: ?>
                                        <span class="flash-del"><?php echo e(number_format($sanpham->unit_price)); ?> đồng</span>
                                        <span class="flash-sale"><?php echo e(number_format($sanpham->promotion_price)); ?> đồng</span>
                                    <?php endif; ?>
								</p>
							</div>

							<div class="clearfix"></div>
							<div class="space20">&nbsp;</div>

							<div class="single-item-desc">
								<p><?php echo e($sanpham->description); ?></p>
							</div>
							<div class="space20">&nbsp;</div>

							<p>Options:</p>
							<div class="single-item-options">
								<select class="wc-select" name="size">
									<option>Size</option>
									<option value="XS">XS</option>
									<option value="S">S</option>
									<option value="M">M</option>
									<option value="L">L</option>
									<option value="XL">XL</option>
								</select>
								<select class="wc-select" name="color">
									<option>Color</option>
									<option value="Red">Red</option>
									<option value="Green">Green</option>
									<option value="Yellow">Yellow</option>
									<option value="Black">Black</option>
									<option value="White">White</option>
								</select>
								<select class="wc-select" name="color">
									<option>Qty</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
								</select>
								<a class="add-to-cart" href="<?php echo e(route('banhang.addtocart',$sanpham->id)); ?>"><i class="fa fa-shopping-cart"></i></a>
								<div class="clearfix"></div>
							</div>
						</div>
					</div>

					<div class="space40">&nbsp;</div>
					<div class="woocommerce-tabs">
						<ul class="tabs">
							<li><a href="#tab-description">Description</a></li>
							<li><a href="#tab-reviews">Reviews (0)</a></li>
						</ul>

						<div class="panel" id="tab-description">
							<p>Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet.</p>
							<p>Consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequaturuis autem vel eum iure reprehenderit qui in ea voluptate velit es quam nihil molestiae consequr, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur? </p>
						</div>
						<div class="panel" id="tab-reviews">
							<p>No Reviews</p>
						</div>
					</div>
					<div class="space50">&nbsp;</div>
					<div class="beta-products-list">
						<h4>Related Products</h4>

						<div class="row">
                            <?php $__currentLoopData = $related_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<div class="col-sm-4">
								<div class="single-item">
                                    <?php if($sp->promotion_price!=0): ?>
                                    <div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
                                    <?php endif; ?>
									<div class="single-item-header">
										<a href="<?php echo e(route('banhang.chitiet',$sp->id)); ?>"><img src="/source/image/product/<?php echo e($sp->image); ?>" alt="" height="250px"></a>
									</div>
									<div class="single-item-body">
										<p class="single-item-title"><?php echo e($sp->name); ?></p>
										<p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                            <?php if($sp->promotion_price==0): ?>
                                                <span class="flash-sale"><?php echo e(number_format($sp->unit_price)); ?> đồng</span>
                                            <?php else: ?>
                                                <span class="flash-del"><?php echo e(number_format($sp->unit_price)); ?> đồng</span>
                                                <span class="flash-sale"><?php echo e(number_format($sp->promotion_price)); ?> đồng</span>
                                            <?php endif; ?>
										</p>
									</div>
									<div class="single-item-caption">
										<a class="add-to-cart pull-left" href="<?php echo e(route('banhang.addtocart',$sp->id)); ?>"><i class="fa fa-shopping-cart"></i></a>
										<a class="beta-btn primary" href="<?php echo e(route('banhang.chitiet',$sp->id)); ?>">Details <i class="fa fa-chevron-right"></i></a>
										<div class="clearfix"></div>
									</div>
								</div>
							</div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</div>
					</div> <!-- .beta-products-list -->
				</div>
				<div class="col-sm-3 aside">
					<div class="widget">
						<h3 class="widget-title">Best Sellers</h3>
						<div class="widget-body">
							<div class="beta-sales beta-lists">
                                <?php $__currentLoopData = $top_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<div class="media beta-sales-item">
									<a class="pull-left" href="<?php echo e(route('banhang.chitiet',$sp->id)); ?>"><img src="/source/image/product/<?php echo e($sp->image); ?>" alt=""></a>
									<div class="media-body">
										<?php echo e($sp->name); ?>

										<span class="beta-sales-price"><?php if($sp->promotion_price==0): ?><?php echo e(number_format($sp->unit_price)); ?> <?php else: ?> <?php echo e(number_format($sp->promotion_price)); ?> <?php endif; ?> đồng</span>
									</div>
								</div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</div>
						</div>
					</div> <!-- best sellers widget -->
					<div class="widget">
						<h3 class="widget-title">New Products</h3>
						<div class="widget-body">
							<div class="beta-sales beta-lists">
                                <?php $__currentLoopData = $new_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<div class="media beta-sales-item">
									<a class="pull-left" href="<?php echo e(route('banhang.chitiet',$sp->id)); ?>"><img src="/source/image/product/<?php echo e($sp->image); ?>" alt=""></a>
									<div class="media-body">
										<?php echo e($sp->name); ?>

										<span class="beta-sales-price"><?php if($sp->promotion_price==0): ?><?php echo e(number_format($sp->unit_price)); ?> <?php else: ?> <?php echo e(number_format($sp->promotion_price)); ?> <?php endif; ?> đồng</span>
									</div>
								</div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</div>
						</div>
					</div> <!-- best sellers widget -->
				</div>
			</div>
		</div> <!-- #content -->
	</div> <!-- .container -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('banhang.layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/banhang/product-detail.blade.php ENDPATH**/ ?>