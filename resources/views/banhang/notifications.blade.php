@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Hòm thư thông báo</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{ route('banhang.index') }}">Trang chủ</a> / <span>Thông báo</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <div class="row">
            <div class="col-sm-12">
                <h3>Tất cả thông báo của bạn</h3>
                <div class="space20">&nbsp;</div>
                
                @if(isset($all_notifications) && count($all_notifications) > 0)
                    <div class="list-group">
                        @foreach($all_notifications as $noti)
                            <a href="{{ route('banhang.markRead', $noti->id) }}" class="list-group-item {{ $noti->read_at ? '' : 'list-group-item-info' }}" style="padding: 20px; border-radius: 0; margin-bottom: 2px;">
                                <div class="row">
                                    <div class="col-sm-1 text-center">
                                        <i class="fa fa-{{ $noti->read_at ? 'envelope-open-o' : 'bell' }} fa-2x" style="color: {{ $noti->read_at ? '#999' : '#3498db' }};"></i>
                                    </div>
                                    <div class="col-sm-11">
                                        <h4 class="list-group-item-heading" style="color: #333; font-weight: {{ $noti->read_at ? 'normal' : 'bold' }};">{{ $noti->data['message'] }}</h4>
                                        <p class="list-group-item-text" style="color: #777; margin-top: 5px;">
                                            <i class="fa fa-clock-o"></i> {{ $noti->created_at->format('d/m/Y H:i') }} ({{ $noti->created_at->diffForHumans() }})
                                            @if(!$noti->read_at)
                                                <span class="label label-danger" style="margin-left: 10px;">Mới</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    <div class="row text-center">
                        {{ $all_notifications->links() }}
                    </div>
                @else
                    <div class="alert alert-info">Bạn hiện tại chưa có thông báo nào.</div>
                @endif
                <div class="space50">&nbsp;</div>
            </div>
        </div>
    </div>
</div>
@endsection
