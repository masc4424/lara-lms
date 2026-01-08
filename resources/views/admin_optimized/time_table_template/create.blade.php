@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
    <span class="text-black">{{ __("adminstaticword.Setup") }} </span>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('time_table_template.index') }}">TimeTable Template </a>
</li>
@endsection
@section('title', 'Create TimeTable Template')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/tagify/tagify.css")}}' />
@endsection
@section('body')
@if(Session::has('success') || Session::has('error'))
    @if(Session::has('success'))
        <div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
            <span class="alert-icon alert-icon-lg text-success me-2">
                <i class="ti ti-check ti-sm"></i>
            </span>
            <div class="d-flex flex-column ps-1">
                <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @else
        <div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
            <span class="alert-icon alert-icon-lg text-danger me-2">
                <i class="fa-solid fa-xmark"></i>
            </span>
            <div class="d-flex flex-column ps-1">
                <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @php Session::forget('success'); Session::forget('error'); @endphp
@endif
<form id="validation-form" class="g-3" method="post" data-action="{{ route('time_table_template.create') }}">
    {{ csrf_field() }}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label fs-6" for="name">
                    {{ __('adminstaticword.Enter') }} {{ __('adminstaticword.TimeTable') }} {{ __('adminstaticword.Name') }} 
                    <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control w-50" name="name" id="name" required>
            </div>
        </div>
    </div>
    <div class="card mt-2">
        <div class="card-body">
            <p>Enter Working Days</p>
            <div class="row">
                @foreach($weekdays as $key => $weekday)
                    <div class="col-md mb-md-0">
                        <div class="form-check custom-option custom-option-icon mb-2">
                            <label class="form-check-label custom-option-content" for="customCheckboxIcon{{$key}}">
                            <span class="custom-option-body">
                                <span class="custom-option-title"> {{ucfirst($weekday)}} </span>
                            </span>
                            <input class="form-check-input repetition_week" type="checkbox" name="{{$weekday}}" value="y" id="customCheckboxIcon{{$key}}"  
                            @if(empty(old($weekday)))
                                ""
                            @elseif(!empty(old($weekday)) && old($weekday) == 'y')
                                checked = "checked"
                            @endif
                            >
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div id="evaluation-container" class="mt-3"></div>
    <div class="d-flex justify-content-around mt-4">
        <button type="button" class="btn btn-primary" id="add-slot"><i class="ti ti-plus"></i> Slots</button>
    </div>

    <div class="d-flex gap-3 mt-5 justify-content-end">
        <a href="#" class="btn btn-label-primary text-left reset">
        {{ __('adminstaticword.cancel') }}
        </a>
        <button type="submit" id="save-button" class="btn btn-md btn-primary">
            {{ __('adminstaticword.Save') }}
        </button>
    </div>
</form>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var createSlot = "{{ route('time_table_template.slot_create') }}",
    ajaxUrl = "{{ route('time_table_template.index') }}";
</script>
<script src='{{asset(theme."assets/page/slot_create.js")}}'></script>
@endsection