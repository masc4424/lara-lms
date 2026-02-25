@extends(view_teacher.'/layouts.master')

@section('body')

<div class="card d-flex align-items-center justify-content-center h-100">
    <div class="text-center">
        <img class="img-fluid" src="{{ asset('images/errors/featurecommingsoon.png') }}" alt="Feature Coming Soon">
    </div>
    <h3 class="text-center mb-0">
        {!! __('messages.features_launch_soon') !!}
    </h3>
    <p class="text-center">
        {!! __('messages.features_launch_soon_2') !!}
    </p>
</div>


@endsection

@section('scripts')