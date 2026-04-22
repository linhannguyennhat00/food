<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Cafe Amian">
    <meta name="author" content="">
    <title>Admin Bán hàng</title>
    <!-- Bootstrap Core CSS -->
    <link href="<?php echo e(asset('source/admin/bower_components/bootstrap/dist/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="<?php echo e(asset('source/admin/bower_components/metisMenu/dist/metisMenu.min.css')); ?>" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo e(asset('source/admin/dist/css/sb-admin-2.css')); ?>" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="<?php echo e(asset('source/admin/bower_components/font-awesome/css/font-awesome.min.css')); ?>" rel="stylesheet" type="text/css">
    <!-- DataTables CSS -->
    <link href="<?php echo e(asset('source/admin/bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css')); ?>" rel="stylesheet">
    <!-- DataTables Responsive CSS -->
    <link href="<?php echo e(asset('source/admin/bower_components/datatables-responsive/css/dataTables.responsive.css')); ?>" rel="stylesheet">
    <?php echo $__env->yieldContent('css'); ?>
</head>
<body>
    <div id="wrapper">
        <?php echo $__env->make('admin.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    <script src="<?php echo e(asset('source/admin/bower_components/jquery/dist/jquery.js')); ?>"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="<?php echo e(asset('source/admin/bower_components/bootstrap/dist/js/bootstrap.min.js')); ?>"></script>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="<?php echo e(asset('source/admin/bower_components/metisMenu/dist/metisMenu.min.js')); ?>"></script>
    <!-- Custom Theme JavaScript -->
    <script src="<?php echo e(asset('source/admin/dist/js/sb-admin-2.js')); ?>"></script>
    
    <?php echo $__env->yieldContent('script'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/admin/master.blade.php ENDPATH**/ ?>