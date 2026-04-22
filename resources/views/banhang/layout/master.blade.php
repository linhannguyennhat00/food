<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel </title>
    <link href='http://fonts.googleapis.com/css?family=Dosis:300,400' rel='stylesheet' type='text/css'>
    <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="http://netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="/source/assets/dest/css/font-awesome.min.css">
    <link rel="stylesheet" href="/source/assets/dest/vendors/colorbox/example3/colorbox.css">
    <link rel="stylesheet" href="/source/assets/dest/rs-plugin/css/settings.css">
    <link rel="stylesheet" href="/source/assets/dest/rs-plugin/css/responsive.css">
    <link rel="stylesheet" title="style" href="/source/assets/dest/css/style.css">
    <link rel="stylesheet" href="/source/assets/dest/css/animate.css">
    <link rel="stylesheet" title="style" href="/source/assets/dest/css/huong-style.css">
    <style>
        /* Badge alignment fix */
        .notification-link { position: relative; display: inline-block; }
        .notification-link .badge { background-color: red; position: absolute; top: -8px; right: -8px; font-size: 10px; padding: 2px 5px; z-index: 10; border-radius: 50%; color: white; }
        
        /* Modal Inbox Styling */
        .modal-header { background-color: #f8b3bb; color: white; border-top-left-radius: 5px; border-top-right-radius: 5px; }
        .notification-item { border-bottom: 1px solid #f2f2f2; }
        .notification-item:hover { background-color: #f9f9f9; }
        .notification-item a { display: block; padding: 15px !important; text-decoration: none; color: #333; }
        .notification-unread { background-color: #f0f7fd; }

        /* Voucher Wallet Styling */
        .voucher-ticket { border: 2px dashed #f8b3bb; border-radius: 10px; margin-bottom: 15px; display: flex; overflow: hidden; background: #fff; transition: all 0.3s; }
        .voucher-ticket:hover { transform: scale(1.02); box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .voucher-left { background: #f8b3bb; color: white; padding: 20px; display: flex; flex-direction: column; justify-content: center; align-items: center; min-width: 100px; text-align: center; }
        .voucher-value { font-size: 24px; font-weight: bold; }
        .voucher-right { padding: 15px; flex-grow: 1; display: flex; flex-direction: column; justify-content: center; }
        .voucher-code { font-weight: bold; color: #333; font-size: 16px; margin-bottom: 5px; }
        .voucher-condition { font-size: 13px; color: #666; margin-bottom: 10px; }
        .btn-use-voucher { background: #f8b3bb; color: #fff; border: none; padding: 5px 15px; border-radius: 20px; font-weight: bold; }
        .btn-use-voucher:hover { background: #e08e99; color: #fff; }
    </style>
</head>

<body>
    <div id="header">
        <div class="header-top">
            <div class="container">
                <div class="pull-left auto-width-left">
                    <ul class="top-menu menu-beta l-inline">
                        <li><a href=""><i class="fa fa-home"></i> 90-92 Lê Thị Riêng, Bến Thành, Quận 1</a></li>
                        <li><a href=""><i class="fa fa-phone"></i> 0163 296 7751</a></li>
                    </ul>
                </div>
                <div class="pull-right auto-width-right">
                    <ul class="top-details menu-beta l-inline">
                        @if(Auth::check())
                            <li><a href="{{ route('banhang.profile') }}"><i class="fa fa-user"></i>Chào {{ Auth::user()->full_name }}</a></li>
                            
                            <!-- Notification Modal Trigger -->
                            <li>
                                <a href="#" data-toggle="modal" data-target="#notificationModal" class="notification-link">
                                    <i class="fa fa-bell"></i> Thông báo 
                                    @if(isset($notifications) && count($notifications) > 0)
                                        <span class="badge">{{ count($notifications) }}</span>
                                    @endif
                                </a>
                            </li>

                            @if(Auth::user()->level == 3)
                                <li><a href="{{ route('banhang.orderhistory') }}"><i class="fa fa-history"></i> Lịch sử đơn hàng</a></li>
                            @endif
                            @if(Auth::user()->level == 1 || Auth::user()->level == 2)
                                <li><a href="{{ route('admin.getCateList') }}"><i class="fa fa-cog"></i> Quản trị</a></li>
                            @endif
                            <li><a href="{{ route('getlogout') }} "><i class="fa fa-sign-out"></i> Đăng xuất</a></li>
                        @else
                            <li><a href="{{ route('getsignin') }}">Đăng kí</a></li>
                            <li><a href="{{ route('getlogin') }}">Đăng nhập</a></li>
                        @endif
                    </ul>
                </div>
                <div class="clearfix"></div>
            </div> <!-- .container -->
        </div> <!-- .header-top -->
        <div class="header-body">
            <div class="container beta-relative">
                <div class="pull-left">
                    <a href="{{ route('banhang.index') }}" id="logo"><img src="/source/assets/dest/images/logo-cake.png" width="200px"
                            alt=""></a>
                </div>
                <div class="pull-right beta-components space-left ov">
                    <div class="space10">&nbsp;</div>
                    <div class="beta-comp">
                        <form role="search" method="get" id="searchform" action="{{ route('banhang.search') }}">
                            <input type="text" value="" name="s" id="s" placeholder="Nhập từ khóa..." />
                            <button class="fa fa-search" type="submit" id="searchsubmit"></button>
                        </form>
                    </div>

                    <div class="beta-comp">
                        @if(Session::has('cart'))
                        <div class="cart">
                            <div class="beta-select"><i class="fa fa-shopping-cart"></i> Giỏ hàng (@if(Session::has('cart')){{ Session('cart')->totalQty }}
                                @else Trống @endif) <i class="fa fa-chevron-down"></i></div>
                           
                                <div class="beta-dropdown cart-body">
                                    @foreach($productCarts as $product)
                                    <div class="cart-item">
                                        <a class="cart-item-delete" href="{{ route('banhang.xoagiohang',$product['item']['id']) }}"><i class="fa fa-times"></i>
                                        </a>
                                        <div class="media">
                                            <a class="pull-left" href="#"><img src="/source/image/product/{{ $product['item']['image'] }}" alt=""></a>
                                            <div class="media-body">
                                                <span class="cart-item-title">{{ $product['item']['name'] }}</span>
                                                <span class="cart-item-amount">
                                                    <a href="{{ route('banhang.reducetocart', $product['item']['id']) }}" style="padding: 0 5px; border: 1px solid #ccc; margin-right: 5px;">-</a>
                                                    {{ $product['qty'] }}
                                                    <a href="{{ route('banhang.addtocart', $product['item']['id']) }}" style="padding: 0 5px; border: 1px solid #ccc; margin-left: 5px;">+</a>
                                                    *<span>
                                                    @if($product['item']['promotion_price']==0)
                                                    {{ number_format($product['item']['unit_price']) }}
                                                    @else
                                                    {{ number_format($product['item']['promotion_price']) }}
                                                    @endif
                                                </span></span>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                    <div class="cart-caption">
                                        <div class="cart-total text-right">Tổng tiền: <span class="cart-total-value">{{ number_format($cart->totalPrice) }} đồng</span></div>
                                        <div class="clearfix"></div>

                                        <div class="center">
                                            <div class="space10">&nbsp;</div>
                                            <a href="{{ route('banhang.getdathang') }}" class="beta-btn primary text-center">Đặt hàng <i class="fa fa-chevron-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                        </div> <!-- .cart -->
                        @endif
                    </div>
                </div>
                <div class="clearfix"></div>
            </div> <!-- .container -->
        </div> <!-- .header-body -->
        <div class="header-bottom" style="background-color: #0277b8;">
            <div class="container">
                <a class="visible-xs beta-menu-toggle pull-right" href="#"><span
                        class='beta-menu-toggle-text'>Menu</span> <i class="fa fa-bars"></i></a>
                <div class="visible-xs clearfix"></div>
                <nav class="main-menu">
                    <ul class="l-inline ov">
                        <li><a href="{{ route('banhang.index') }}">Trang chủ</a></li>
                        <li><a href="#">Sản phẩm</a>
                            <ul class="sub-menu">
                                @foreach($loai_sp as $loai)
                                <li><a href="{{ route('banhang.loaisanpham', $loai->id) }}">{{$loai->name}}</a></li>
                                @endforeach
                            </ul>
                        </li>
                        <li><a href="{{ route('banhang.gioithieu') }}">Giới thiệu</a></li>
                        <li><a href="{{ route('banhang.lienhe') }}">Liên hệ</a></li>
                    </ul>
                    <div class="clearfix"></div>
                </nav>
            </div> <!-- .container -->
        </div> <!-- .header-bottom -->
    </div> <!-- #header -->
    @yield('content')

    <div id="footer" class="color-div">
        <div class="container">
            <div class="row">
                <div class="col-sm-3">
                    <div class="widget">
                        <h4 class="widget-title">Instagram Feed</h4>
                        <div id="beta-instagram-feed">
                            <div></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="widget">
                        <h4 class="widget-title">Thông tin</h4>
                        <div>
                            <ul>
                                <li><a href="#"><i class="fa fa-chevron-right"></i> Chính sách bảo mật</a></li>
                                <li><a href="#"><i class="fa fa-chevron-right"></i> Điều khoản sử dụng</a></li>
                                <li><a href="#"><i class="fa fa-chevron-right"></i> Hướng dẫn mua hàng</a></li>
                                <li><a href="#"><i class="fa fa-chevron-right"></i> Chính sách đổi trả</a></li>
                                <li><a href="#"><i class="fa fa-chevron-right"></i> Tuyển dụng</a></li>
                                <li><a href="#"><i class="fa fa-chevron-right"></i> Khuyến mãi</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="col-sm-10">
                        <div class="widget">
                            <h4 class="widget-title">Liên hệ chúng tôi</h4>
                            <div>
                                <div class="contact-info">
                                    <i class="fa fa-map-marker"></i>
                                    <p>90-92 Lê Thị Riêng, Bến Thành, Quận 1. ĐT: 0163 296 7751</p>
                                    <p>Chúng tôi luôn sẵn sàng lắng nghe và giải đáp mọi thắc mắc của bạn về sản phẩm và dịch vụ của Baker's Alley Cake Co.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="widget">
                        <h4 class="widget-title">Đăng ký nhận tin</h4>
                        <form action="#" method="post">
                            <input type="email" name="your_email" placeholder="Nhập email của bạn...">
                            <button class="pull-right" type="submit">Đăng ký <i
                                    class="fa fa-chevron-right"></i></button>
                        </form>
                    </div>
                </div>
            </div> <!-- .row -->
        </div> <!-- .container -->
    </div> <!-- #footer -->
    <div class="copyright">
        <div class="container">
            <p class="pull-left">Chính sách bảo mật. (&copy;) 2024 Baker's Alley Cake Co.</p>
            <p class="pull-right pay-options">
                <a href="#"><img src="/source/assets/dest/images/pay/master.jpg" alt="" /></a>
                <a href="#"><img src="/source/assets/dest/images/pay/pay.jpg" alt="" /></a>
                <a href="#"><img src="/source/assets/dest/images/pay/visa.jpg" alt="" /></a>
                <a href="#"><img src="/source/assets/dest/images/pay/paypal.jpg" alt="" /></a>
            </p>
            <div class="clearfix"></div>
        </div> <!-- .container -->
    </div> <!-- .copyright -->


    <!-- include js files -->
    <script src="/source/assets/dest/js/jquery.js"></script>
    <script src="/source/assets/dest/vendors/jqueryui/jquery-ui-1.10.4.custom.min.js"></script>
    <script src="http://netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
    <script src="/source/assets/dest/vendors/bxslider/jquery.bxslider.min.js"></script>
    <script src="/source/assets/dest/vendors/colorbox/jquery.colorbox-min.js"></script>
    <script src="/source/assets/dest/vendors/animo/Animo.js"></script>
    <script src="/source/assets/dest/vendors/dug/dug.js"></script>
    <script src="/source/assets/dest/js/scripts.min.js"></script>
    <script src="/source/assets/dest/rs-plugin/js/jquery.themepunch.tools.min.js"></script>
    <script src="/source/assets/dest/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>
    <script src="/source/assets/dest/js/waypoints.min.js"></script>
    <script src="/source/assets/dest/js/wow.min.js"></script>
    <!--customjs-->
    <script src="/source/assets/dest/js/custom2.js"></script>
    <script>
        $(document).ready(function ($) {
            $(window).scroll(function () {
                if ($(this).scrollTop() > 150) {
                    $(".header-bottom").addClass('fixNav')
                } else {
                    $(".header-bottom").removeClass('fixNav')
                }
            })
        })
    </script>

    @if(Auth::check())
    <!-- Notification Modal -->
    <div class="modal fade" id="notificationModal" tabindex="-1" role="dialog" aria-labelledby="notificationModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="notificationModalLabel"><i class="fa fa-envelope"></i> Hòm thư thông báo</h4>
                </div>
                <div class="modal-body" style="padding: 0; max-height: 500px; overflow-y: auto;">
                    @if(isset($notifications) && count($notifications) > 0)
                        <div class="notification-list">
                            @foreach($notifications as $noti)
                                <div class="notification-item {{ $noti->read_at ? '' : 'notification-unread' }}">
                                    <a href="{{ route('banhang.markRead', $noti->id) }}">
                                        <div class="media">
                                            <div class="media-left" style="padding-right: 15px; padding-left: 15px;">
                                                <i class="fa fa-bell text-info fa-2x"></i>
                                            </div>
                                            <div class="media-body">
                                                <p style="margin-bottom: 5px; font-weight: {{ $noti->read_at ? 'normal' : 'bold' }}; color: #333;">{{ $noti->data['message'] }}</p>
                                                <small class="text-muted"><i class="fa fa-clock-o"></i> {{ $noti->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center" style="padding: 50px;">
                            <i class="fa fa-envelope-o fa-4x" style="color: #eee; margin-bottom: 20px;"></i>
                            <p style="color: #999;">Bạn không có thông báo mới nào.</p>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <a href="{{ route('banhang.notifications') }}" class="btn btn-default btn-block">Xem tất cả thông báo</a>
                </div>
            </div>
        </div>
    </div>
    @endif
</body>

</html>