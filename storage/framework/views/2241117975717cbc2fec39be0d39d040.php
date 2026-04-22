<!-- Navigation -->
<nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="#">Khu vực quản trị - Cafe Amian</a>
    </div>
    <!-- /.navbar-header -->

    <ul class="nav navbar-top-links navbar-right">
        <li><a href="<?php echo e(route('banhang.index')); ?>"><i class="fa fa-home fa-fw"></i> Quay lại trang chủ</a></li>
        <!-- /.dropdown -->
        <li class="dropdown">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                <i class="fa fa-user fa-fw"></i>  <i class="fa fa-caret-down"></i>
            </a>
            <ul class="dropdown-menu dropdown-user">
                <?php if(Auth::check()): ?>
                    <li><a href="#"><i class="fa fa-user fa-fw"></i> <?php echo e(Auth::user()->full_name); ?></a>
                    </li>
                    <li><a href="#"><i class="fa fa-gear fa-fw"></i> Cài đặt</a>
                    </li>
                    <li class="divider"></li>
                    <li><a href="<?php echo e(url('/admin/dangxuat')); ?>"><i class="fa fa-sign-out fa-fw"></i> Đăng xuất</a>
                    </li>
                <?php endif; ?>
            </ul>
            <!-- /.dropdown-user -->
        </li>
        <!-- /.dropdown -->
    </ul>
    <!-- /.navbar-top-links -->

    <div class="navbar-default sidebar" role="navigation">
        <div class="sidebar-nav navbar-collapse">
            <ul class="nav" id="side-menu">
                <li class="sidebar-search">
                    <div class="input-group custom-search-form">
                        <input type="text" class="form-control" placeholder="Tìm kiếm...">
                        <span class="input-group-btn">
                            <button class="btn btn-default" type="button">
                                <i class="fa fa-search"></i>
                            </button>
                        </span>
                    </div>
                    <!-- /input-group -->
                </li>
                <li>
                    <a href="#"><i class="fa fa-dashboard fa-fw"></i> Bảng điều khiển</a>
                </li>
                <li>
                    <a href="<?php echo e(route('admin.billList')); ?>"><i class="fa fa-shopping-cart fa-fw"></i> Quản lý đơn hàng 
                        <?php if(isset($count_pending_bill) && $count_pending_bill > 0): ?>
                            <span class="label label-danger pull-right"><?php echo e($count_pending_bill); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li>
                    <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> Loại sản phẩm<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo e(route('admin.getCateList')); ?>">Danh sách loại</a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.getCateAdd')); ?>">Thêm loại sản phẩm</a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>
                <li>
                    <a href="#"><i class="fa fa-cube fa-fw"></i> Sản phẩm<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo e(route('admin.productList')); ?>">Danh sách sản phẩm</a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.productAdd')); ?>">Thêm sản phẩm</a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>
                <li>
                    <a href="#"><i class="fa fa-users fa-fw"></i> Người dùng<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo e(route('admin.userList')); ?>">Danh sách người dùng</a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.userAdd')); ?>">Thêm người dùng</a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>
            </ul>
        </div>
        <!-- /.sidebar-collapse -->
    </div>
    <!-- /.navbar-static-side -->
</nav>
<?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/admin/header.blade.php ENDPATH**/ ?>