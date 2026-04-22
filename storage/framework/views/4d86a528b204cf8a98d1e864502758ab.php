<?php $__env->startSection('content'); ?>
    <div class="inner-header">
        <div class="container">
            <div class="pull-left">
                <h6 class="inner-title">Đặt hàng</h6>
            </div>
            <div class="pull-right">
                <div class="beta-breadcrumb">
                    <a href="<?php echo e(route('banhang.index')); ?>">Trang chủ</a> / <span>Đặt hàng</span>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>

    <div class="container">
        <div id="content">
            <!-- Hidden form for coupon -->
            <form action="<?php echo e(route('banhang.coupon')); ?>" method="post" id="coupon-form-id">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="coupon_code" id="hidden_coupon_code">
            </form>

            <!-- Voucher Wallet Modal -->
            <div class="modal fade" id="voucherWalletModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title"><i class="fa fa-ticket"></i> Kho mã giảm giá của bạn</h4>
                        </div>
                        <div class="modal-body" style="background: #fdfdfd; max-height: 500px; overflow-y: auto;">
                            <?php if(isset($coupons) && count($coupons) > 0): ?>
                                <?php $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="voucher-ticket">
                                        <div class="voucher-left">
                                            <div class="voucher-value">
                                                <?php if($cp->type == 'percent'): ?>
                                                    <?php echo e($cp->value); ?>%
                                                <?php else: ?>
                                                    <?php echo e(number_format($cp->value/1000)); ?>k
                                                <?php endif; ?>
                                            </div>
                                            <div style="font-size: 10px;">OFF</div>
                                        </div>
                                        <div class="voucher-right">
                                            <div class="voucher-code">Mã: <?php echo e($cp->code); ?></div>
                                            <div class="voucher-condition">
                                                * Giá trị giảm: <?php if($cp->type == 'percent'): ?> <?php echo e($cp->value); ?>% <?php else: ?> <?php echo e(number_format($cp->value)); ?>đ <?php endif; ?>
                                                <br>* Đơn tối thiểu: <?php echo e(number_format($cp->min_order_value)); ?>đ
                                                <br>* HSD: <?php echo e(date('d/m/Y', strtotime($cp->expiry_date))); ?>

                                            </div>
                                            <div style="margin-top: 10px;">
                                                <form action="<?php echo e(route('banhang.coupon')); ?>" method="post">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="coupon_code" value="<?php echo e($cp->code); ?>">
                                                    <button type="submit" class="btn-use-voucher">Dùng ngay</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="text-center" style="padding: 30px;">Hiện tại không có mã giảm giá nào khả dụng.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
           
            <form action="<?php echo e(route('banhang.postdathang')); ?>" method="post" class="beta-form-checkout">
                    <?php echo csrf_field(); ?>
                <div class="row">
                    <!--session('success') sinh ra từ hàm postDatHang trong PageController -->
                    <?php if(Session::has('success')): ?>
                        <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
                    <?php endif; ?>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <h4>Đặt hàng</h4>
                        <div class="space20">&nbsp;</div>
                        <div class="form-block">
                            <label for="name">Họ tên*</label>
                            <input type="text" id="name" placeholder="Họ tên" name="name" required>
                        </div>
                        <div class="form-block">
                            <label>Giới tính </label>
                            <input id="gender" type="radio" class="input-radio" name="gender" value="nam" checked="checked" style="width: 10%"><span style="margin-right: 10%">Nam</span>
                            <input id="gender" type="radio" class="input-radio" name="gender" value="nữ" style="width: 10%"><span>Nữ</span>
                                       
                        </div>

                        <div class="form-block">
                            <label for="email">Email*</label>
                            <input type="email" id="email" required placeholder="expample@gmail.com" name="email">
                        </div>

                        <div class="form-block">
                            <label for="adress">Địa chỉ*</label>
                            <input type="text" id="adress" placeholder="Street Address" name="address" required>
                        </div>
                       

                        <div class="form-block">
                            <label for="phone">Điện thoại*</label>
                            <input type="text" id="phone" name="phone_number" required>
                        </div>
                       
                        <div class="form-block">
                            <label for="notes">Ghi chú</label>
                            <textarea id="notes" name="notes"></textarea>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="your-order">
                            <div class="your-order-head"><h5>Đơn hàng của bạn</h5></div>
                            <div class="your-order-body" style="padding: 0px 10px">
                                <div class="your-order-item">
                                    <div>
                                    <?php if(Session::has('cart')): ?>
                                        <?php $__currentLoopData = $productCarts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <!--one item -->
                                    <div class="media">
                                        <img width="25%" src="/source/image/product/<?php echo e($product['item']['image']); ?>" alt="" class="pull-left">
                                        <div class="media-body">
                                            <p class="font-large"><?php echo e($product['item']['name']); ?></p>
                                            <span class="cart-item-amount"><?php echo e($product['qty']); ?>*<span>
                                            <?php if($product['item']['promotion_price']==0): ?>
                                                <?php echo e(number_format($product['item']['unit_price'])); ?><?php else: ?>
                                                <?php echo e(number_format($product['item']['promotion_price'])); ?>

                                            <?php endif; ?>
                                        </span></span>
                                        <?php
                                        $dongia=$product['item']['promotion_price']==0?$product['item']['unit_price']:$product['item']['promotion_price'];
                                        $thanhtien=$dongia * $product['qty'];
                                        ?>
                                        <div class="clearfix"></div>
                                        <span class="color-gray your-order-info">Số lượng: <?php echo e($product['qty']); ?> </span>
                                        <span class="color-gray your-order-info">Thành tiền: <?php echo e(number_format($thanhtien)); ?> đồng</span>
                                    </div>
                                </div>
                                <!--end one item -->
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                               
                                   
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="your-order-item">
                                    <div class="pull-left"><p class="your-order-f18">Tổng tiền sản phẩm:</p></div>
                                    <div class="pull-right"><h5 class="color-black"><?php echo e(number_format($cart->totalPrice)); ?> đồng</h5></div>
                                    <div class="clearfix"></div>
                                </div>
                                
                                <!-- Coupon Input Section -->
                                <div class="your-order-item" style="padding: 15px 0;">
                                    <div class="coupon-form">
                                        <div class="pull-right" style="margin-bottom: 5px;">
                                            <a href="#" data-toggle="modal" data-target="#voucherWalletModal" style="color: #f8b3bb; font-weight: bold; font-size: 14px;">
                                                <i class="fa fa-ticket"></i> Xem kho mã giảm giá
                                            </a>
                                        </div>
                                        <div class="input-group">
                                            <input type="text" name="coupon_code" id="coupon_code_input" class="form-control" placeholder="Mã giảm giá" style="height: 35px;" form="coupon-form-id">
                                            <span class="input-group-btn">
                                                <button class="btn btn-primary" type="submit" form="coupon-form-id" style="height: 35px; background: #f8b3bb; border: none;">Áp dụng</button>
                                            </span>
                                        </div>
                                    </div>
                                    <?php if(Session::has('error')): ?>
                                        <div class="alert alert-danger" style="margin-top: 10px; padding: 5px 10px; font-size: 13px;"><?php echo e(Session::get('error')); ?></div>
                                    <?php endif; ?>
                                    <?php if(Session::has('success_coupon')): ?>
                                        <div class="alert alert-success" style="margin-top: 10px; padding: 5px 10px; font-size: 13px;"><?php echo e(Session::get('success_coupon')); ?></div>
                                    <?php endif; ?>
                                </div>

                                <?php
                                    $ship = ($cart->totalPrice < 1000000) ? 30000 : 0;
                                    $discount = $cart->discount ?? 0;
                                    $total_checkout = ($cart->totalPrice - $discount) + $ship;
                                ?>

                                <div id="discount-row" class="your-order-item" <?php if($discount <= 0): ?> style="display:none;" <?php endif; ?>>
                                    <div class="pull-left"><p class="your-order-f18">Giảm giá (<span id="summary-coupon-code"><?php if($cart->couponCode): ?> <?php echo e($cart->couponCode); ?> <?php endif; ?></span>):</p></div>
                                    <div class="pull-right"><h5 class="color-black text-success" style="color: green;">-<span id="summary-discount"><?php echo e(number_format($discount)); ?></span> đồng</h5></div>
                                    <div class="clearfix"></div>
                                </div>

                                <div class="your-order-item">
                                    <div class="pull-left"><p class="your-order-f18">Phí vận chuyển:</p></div>
                                    <div class="pull-right"><h5 class="color-black"><span id="summary-ship"><?php echo e(number_format($ship)); ?></span> đồng</h5></div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="your-order-item">
                                    <div class="pull-left"><p class="your-order-f18">Tổng thanh toán:</p></div>
                                    <div class="pull-right"><h5 class="color-black" style="color: red; font-size: 20px;"><span id="summary-total"><?php echo e(number_format($total_checkout)); ?></span> đồng</h5></div>
                                    <div class="clearfix"></div>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="your-order-head"><h5>Hình thức thanh toán</h5></div>
                           
                            <div class="your-order-body">
                                <ul class="payment_methods methods">
                                    <li class="payment_method_bacs">
                                        <input id="payment_method_bacs" type="radio" class="input-radio" name="payment_method" value="COD" checked="checked" data-order_button_text="">
                                        <label for="payment_method_bacs">Thanh toán khi nhận hàng </label>
                                        <div class="payment_box payment_method_bacs" style="display: block;">
                                            Cửa hàng sẽ gửi hàng đến địa chỉ của bạn, bạn xem hàng rồi thanh toán tiền cho nhân viên giao hàng
                                        </div>                        
                                    </li>

                                    <li class="payment_method_cheque">
                                        <input id="payment_method_cheque" type="radio" class="input-radio" name="payment_method" value="ATM" data-order_button_text="">
                                        <label for="payment_method_cheque">Chuyển khoản </label>
                                        <div class="payment_box payment_method_cheque" style="display: none;">
                                            Chuyển tiền đến tài khoản sau:
                                            <br>Số tài khoản: 123 456 789
                                            <br>Chủ TK: Nguyễn A
                                            <br>Ngân hàng ACB, Chi nhánh TPHCM
                                        </div>                        
                                    </li>
                                   
                                    <li class="payment_method_cheque"><input id="payment_method_cheque2" type="radio" class="input-radio" name="payment_method" value="VNPAY" data-order_button_text="">
                                        <label for="payment_method_cheque2">Thanh toán online</label>
                                    </li>
                                                                       
                                </ul>
                            </div>

                            <div class="text-center"><button type="submit" class="beta-btn primary">Đặt hàng <i class="fa fa-chevron-right"></i></button></div>
                        </div> <!-- .your-order -->
                    </div>
                </div>
            </form>
        </div> <!-- #content -->
    </div> <!-- .container -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <!--customjs-->
    <script type="text/javascript">
    $(function() {
        // this will get the full URL at the address bar
        var url = window.location.href;

        // passes on every "a" tag
        $(".main-menu a").each(function() {
            // checks if its the same on the address bar
            if (url == (this.href)) {
                $(this).closest("li").addClass("active");
                $(this).parents('li').addClass('parent-active');
            }
        });
    });  
</script>
<script>
     jQuery(document).ready(function($) {
        'use strict';
        
        // color box

        //color
        jQuery('#style-selector').animate({
            left: '-213px'
        });

        jQuery('#style-selector a.close').click(function(e){
            e.preventDefault();
            var div = jQuery('#style-selector');
            if (div.css('left') === '-213px') {
                jQuery('#style-selector').animate({
                    left: '0'
                });
                jQuery(this).removeClass('icon-angle-left');
                jQuery(this).addClass('icon-angle-right');
            } else {
                jQuery('#style-selector').animate({
                    left: '-213px'
                });
                jQuery(this).removeClass('icon-angle-right');
                jQuery(this).addClass('icon-angle-left');
            }
        });
    });

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('banhang.layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/banhang/checkout.blade.php ENDPATH**/ ?>