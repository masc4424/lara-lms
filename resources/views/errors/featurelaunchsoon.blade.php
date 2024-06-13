@extends(view_admin.'/layouts.master')

@section('body')

<div class="card d-flex align-items-center justify-content-center" style="width: 100%; height: 760px;">
    <div class="text-center">
        <img src="{{ asset('images/errors/featurecommingsoon.png') }}" alt="Feature Coming Soon" style="max-width: 100%; max-height: 100%;">
    </div>
    <div class="text-center" style="font-size: x-large;">
        {!! __('messages.features_launch_soon') !!}
    </div>
    <div class="text-center" style="font-size: medium;">
        {!! __('messages.features_launch_soon_2') !!}
    </div>
</div>


@endsection

@section('scripts')