@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.index') }}">Bulk Action</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.showimportdata',[$breadcrumbs->module_name,$breadcrumbs->bulk_import_header_id]) }}">{{$parent_title}}</a>
</li>
@endsection
@section('title', $title)
@section('body')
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
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>  
        </div>
        @endif
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label">Schedule</label>
                <input type="text" class="form-control" name="c1" 
                      value="{{ $row->c1 ?? old('c1') }}" disabled />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label">Program</label>
                <input type="text" class="form-control" name="c2" 
                      value="{{ $row->c2 ?? old('c2') }}" disabled />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label">Semester</label>
                <input type="text" class="form-control" name="c3" 
                      value="{{ $row->c3 ?? old('c3') }}" disabled />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label">Paper</label>
                <input type="text" class="form-control" name="c4" 
                      value="{{ $row->c4 ?? old('c4') }}" disabled />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label">Term</label>
                <input type="text" class="form-control" name="c4" 
                      value="{{ $row->c9 ?? old('c9') }}" disabled />
              </div>
            </div>
          
              <div class="col mb-6">
                <label for="start_date" class="form-label">Start Date </label>
                <div class="form-group">
                  <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                    <input type="text" id="c5" name="c5" class="form-control" placeholder="DD-MM-YYYY"  value="{{ !empty($row->c5) ? \Carbon\Carbon::parse($row->c5)->format('Y-m-d') : old('c5') }}" autocomplete="off" data-input>
                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                  </div>
                </div>
              </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Start Time</label>
                <input type="time" id="c6" name="c6" class="form-control flatpickr-input timepicker"
                    value="{{ !empty($row->c6) ? \Carbon\Carbon::parse($row->c6)->format('H:i:s') : old('c6') }}">

              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Duration (Minutes)</label>
                <input type="text" id="c7" class="form-control" placeholder="{{ __('adminstaticword.Duration') }} Name" name="c7"  @if(!empty($row->c7)) value="{{$row->c7}}" @else value="{{old('c7')}}" @endif />
              </div>
            </div>

              
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scripts')
<script>
</script>
<script src='{{asset(theme."assets/page/bulk_edit_exam_routine.js?v=".RELEASE_VERSION)}}'></script>
@endsection