<!DOCTYPE html>
<html>
<head>
    <title>Xác nhận đơn hàng</title>
    <style>
        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; }
        .container { width: 80%; margin: 20px auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
        .header { text-align: center; border-bottom: 2px solid #f8b3bb; padding-bottom: 10px; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f8f8f8; }
        .total { text-align: right; font-weight: bold; font-size: 18px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Baker's Alley Cake Co.</h1>
            <p>Xác nhận đặt hàng thành công</p>
        </div>
        
        <p>Chào <strong><?php echo e($bill->customer->name); ?></strong>,</p>
        <p>Cảm ơn bạn đã tin tưởng và đặt hàng tại Baker's Alley. Đơn hàng của bạn đã được tiếp nhận và đang trong quá trình xử lý.</p>
        
        <h3>Thông tin đơn hàng #<?php echo e($bill->id); ?></h3>
        <p>
            Ngày đặt: <?php echo e($bill->date_order); ?><br>
            Địa chỉ nhận hàng: <?php echo e($bill->customer->address); ?><br>
            Số điện thoại: <?php echo e($bill->customer->phone_number); ?><br>
            Phương thức thanh toán: <?php echo e($bill->payment); ?>

        </p>
        
        <table>
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $bill->bill_detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($detail->product->name); ?></td>
                    <td><?php echo e($detail->quantity); ?></td>
                    <td><?php echo e(number_format($detail->unit_price)); ?> đ</td>
                    <td><?php echo e(number_format($detail->unit_price * $detail->quantity)); ?> đ</td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        
        <div class="total">
            <p>Phí vận chuyển: <?php echo e(number_format($bill->shipping_fee)); ?> đ</p>
            <p>Tổng cộng: <?php echo e(number_format($bill->total)); ?> đ</p>
        </div>
        
        <p>Chúng tôi sẽ sớm liên hệ với bạn để xác nhận thông tin giao hàng.</p>
        
        <div class="footer">
            <p>© 2024 Baker's Alley Cake Co. | 90-92 Lê Thị Riêng, Quận 1, TP.HCM</p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/emails/order_placed.blade.php ENDPATH**/ ?>