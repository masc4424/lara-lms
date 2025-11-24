@extends(view_admin.'/layouts.master')
@section('title', $title)
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row justify-content-center1">
  <div class="col-md-3 mb-3">
    <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
      <option value="">Select Term</option>
      @foreach($terms as $key=>$value)
      <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3 mb-3">
    <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}">
      <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
      @foreach($university_programs as $program)
      <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3 mb-3">
    <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}" style="width:100%">
      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
    </select>
  </div>
  <div class="col-md-3 mt-xxl-n1">
    <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1" onclick="window.location.href='{{ route('application_course.courselist') }}'">
      {{ __('adminstaticword.Search') }}
    </button>
  </div>
</div>

@endsection
