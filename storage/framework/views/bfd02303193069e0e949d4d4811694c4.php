<!DOCTYPE html>
<html>
<head>
    <title>Cập nhật trạng thái đơn hàng</title>
    <style>
        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; }
        .container { width: 80%; margin: 20px auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
        .header { text-align: center; border-bottom: 2px solid #5cb85c; padding-bottom: 10px; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
        .status-box { background-color: #f9f9f9; padding: 20px; border-left: 5px solid #5cb85c; margin: 20px 0; }
        .status-text { font-size: 20px; font-weight: bold; color: #5cb85c; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Baker's Alley Cake Co.</h1>
            <p>Thông báo cập nhật trạng thái đơn hàng</p>
        </div>
        
        <p>Chào <strong><?php echo e($bill->customer->name); ?></strong>,</p>
        <p>Baker's Alley xin thông báo trạng thái đơn hàng <strong>#<?php echo e($bill->id); ?></strong> của bạn đã có thay đổi mới.</p>
        
        <div class="status-box">
            Trạng thái hiện tại: <span class="status-text"><?php echo e($bill->status); ?></span>
        </div>
        
        <p>Bạn có thể theo dõi hành trình đơn hàng tại website của chúng tôi.</p>
        
        <div class="footer">
            <p>© 2024 Baker's Alley Cake Co. | 90-92 Lê Thị Riêng, Quận 1, TP.HCM</p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/emails/status_updated.blade.php ENDPATH**/ ?>