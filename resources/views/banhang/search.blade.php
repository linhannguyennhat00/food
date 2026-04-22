@extends('banhang.layout.master')
@section('content')
<div class="container">
    <div id="content" class="space-top-none">
        <div class="main-content">
            <div class="space60">&nbsp;</div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="beta-products-list">
                        <h4>Tìm kiếm</h4>
                        <div class="beta-products-details">
                            <p class="pull-left">Tìm thấy {{count($products)}} sản phẩm cho từ khóa "{{$keyword}}"</p>
                            <div class="clearfix"></div>
                        </div>

                        <div class="row">
                            @php $stt=0; @endphp
                            @foreach($products as $product)
                            @php $stt++; @endphp
                            <div class="col-sm-3">
                                <div class="single-item">
                                    @if($product->promotion_price != 0)
                                        <div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
                                    @elseif($product->new == 1)
                                        <div class="ribbon-wrapper"><div class="ribbon">New</div></div>
                                    @endif
                                    <div class="single-item-header">
                                        <a href="{{ route('banhang.chitiet', $product->id) }}"><img src="/source/image/product/{{$product->image}}" alt="" height="250px"></a>
                                    </div>
                                    <div class="single-item-body">
                                        <p class="single-item-title">{{$product->name}}</p>
                                        <p class="single-item-price" style="font-size: 15px; font-weight: bold;">
                                            @if($product->promotion_price == 0)
                                            <span class="flash-sale">{{ number_format($product->unit_price) }} đồng</span>
                                            @else
                                            <span class="flash-del">{{ number_format($product->unit_price) }} đồng</span>
                                            <span class="flash-sale">{{ number_format($product->promotion_price) }} đồng</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="single-item-caption">
                                        <a class="add-to-cart pull-left" href="{{ route('banhang.addtocart', $product->id) }}"><i class="fa fa-shopping-cart"></i></a>
                                        <a class="beta-btn primary" href="{{ route('banhang.chitiet', $product->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            @if($stt % 4 == 0)
                            <div class="space40">&nbsp;</div>
                            @endif
                            @endforeach
                        </div>
                    </div> <!-- .beta-products-list -->
                </div>
            </div> <!-- end section with sidebar and main content -->
        </div> <!-- .main-content -->
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
