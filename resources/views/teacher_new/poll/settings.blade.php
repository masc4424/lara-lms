@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
@if(isset($course_title))
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Curriculum</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.index')}}">Active Course</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('teacher.course.content',$cid)}}">{{$course_title}}</a>
</li>
@endif
@endsection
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
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-10 pr-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Poll Settings</h5>
    </div>
  </div>
  @if($ccid)
  <div class="col-2">
    <a class="btn btn-outline-primary badge bg-label-primary float-end" href="{{route('teacher.course.view_content',[$cid,$ccid])}}">
      <i class="ti ti-sunglasses me-1"></i>
      Preview
    </a>
  </div>
  @endif
</div>

<div class="col-md-12">
<form id="validation-form" class="row g-1" method="post">
  {{ csrf_field() }}
  <div class="card mb-3">
    <div class="card-header pt-1">
      <ul class="nav nav-tabs card-header-tabs" role="tablist">
        <li class="nav-item" role="presentation">          
          <a href="{{route('teacher.poll.update',[$pid,$cid,$sid,$ccid])}}" class="nav-link" role="tab">
          Update Poll
          </a>
        </li>
        <li class="nav-item" role="presentation">
          <a href="javascript:void(0)" class="nav-link active" role="tab">
          Settings
          </a>
        </li>
      </ul>
    </div>
    <div class="card-body card-action">
      <div class="row g-3 mt-2">
        <div class="col-sm-6 ">
          <label class="form-label" for="username">Poll Publish Date & Time</label>
            <div class="input-group datetimepicker-disable-past has-end-datetimepicker" id="datetimepickerStart" data-enddatetimepicker=".end-datetimepicker">
              <input type="text" id="publish_on" name="publish_on" class="form-control flatpickr-input" placeholder="" value="{{($pollSettingsData->publish_on) ? date('d-m-Y H:i',strtotime($pollSettingsData->publish_on)) : ''}}" autocomplete="off" data-input="" readonly="readonly">
              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
            </div>
        </div>
        <div class="col-sm-6">
          <label class="form-label" for="email">Poll Expiry Date & Time</label>
            <div class="input-group datetimepicker-disable-past has-end-datetimepicker" id="datetimepickerEnd">
              <input type="text" id="expires_at" name="expires_at" class="form-control flatpickr-input active" placeholder="" value="{{($pollSettingsData->expires_at) ? date('d-m-Y H:i',strtotime($pollSettingsData->expires_at)) : ''}}" autocomplete="off" data-input="" required="" readonly="readonly">
              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
            </div>
        </div>
        
        <div class="mb-0">
          <label class="switch switch-success">
            <input type="checkbox" class="switch-input" name="peer_response" @if($pollSettingsData->peer_response=='y') checked @endif >
            <span class="switch-toggle-slider">
              <span class="switch-on"></span>
              <span class="switch-off"></span>
            </span>
            <span class="switch-label">Show peer response</span>
          </label>
        </div>                            
      </div>
      
    </div>
  </div>
  <div class="col-12">
      <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
        Save
      </button>
      {{-- <button class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</button> --}}
      <a href="{{ route('teacher.course.content', ['id' => $cid]) }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
    </div>
</form>

</div>


@endsection

@section('scripts')
<script>
loadDateTimePicker();
</script>

@endsection
