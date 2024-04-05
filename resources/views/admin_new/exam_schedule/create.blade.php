@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('exam_schedule')}}">{{__('adminstaticword.Exam')}} {{__('adminstaticword.Schedule')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Add').' '.$title)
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-2">
      <h5 class="card-header">{{__('adminstaticword.Add')}} {{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form-3" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <h6>{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</h6>
            <hr class="mt-0" />
          </div>
          <div class="row">
            <div class="col-md-6 mb-2">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Group') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a group" >
                  <option value="">Select a group</option>
                  @foreach($academic_structure_group as $group)
                  <option value="{{$group->academic_group_id}}" {{(isset($row) && ($group->academic_group_id==$row->academic_group_id)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6 mb-2">
              <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                  <option value="">Select a level</option>
                  @if(isset($row) && $row->academic_struct_id)
                  @foreach($academic_structure as $struct)
                    <option value="{{$struct->academic_struct_id}}" {{($row->academic_struct_id == $struct->academic_struct_id) ? 'selected="selected"' : ''}}>{{$struct->struct_name}}</option>
                  @endforeach
                  @endif
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <h6>{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</h6>
            <hr class="mt-0" />
          </div>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }}<span class="text-danger">*</span></label>
                <input type="text" id="fname" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.FirstName') }}" name="fname" maxlength="32" @if(!empty($row->fname)) value="{{$row->fname}}" @else value="{{old('fname')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.MiddleName') }} </label>
                <input type="text" id="mname" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.MiddleName') }}" name="mname" maxlength="32" @if(!empty($row->mname)) value="{{$row->mname}}" @else value="{{old('mname')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.LastName') }}  <span class="text-danger">*</span></label>
                <input type="text" id="lname" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}" name="lname" maxlength="32" @if(!empty($row->lname)) value="{{$row->lname}}" @else value="{{old('lname')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }}  <span class="text-danger">*</span></label>
                <input type="email" id="email" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" name="email" maxlength="64" @if(!empty($row->email)) value="{{$row->email}}" @else value="{{old('email')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Mobile') }}  <span class="text-danger">*</span></label>
                <input type="text" id="mobile" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} 10-digit {{ __('adminstaticword.Mobile') }}" name="mobile" maxlength="10" @if(!empty($row->mobile)) value="{{$row->mobile}}" @else value="{{old('mobile')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.DOB') }} <span class="text-danger">*</span></label>
                <div class="input-group datepicker-disable-future">
                  <input type="text" id="dob" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.DOB') }} (DD/MM/YYYY)" name="dob" @if(!empty($row->dob)) value="{{date('d-m-Y',strtotime($row->dob))}}" @else value="{{old('dob')}}" @endif autocomplete="off" data-input/>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.rollNo') }}  
                  <!-- <span class="text-danger">*</span> -->
                </label>
                <input  type="text" id="roll_no" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.rollNo') }}" name="roll_no" maxlength="16" @if(!empty($program_students->roll_no)) value="{{$program_students->roll_no}}" @else value="{{old('roll_no')}}" @endif />
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{route('exam_schedule')}}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>


@endsection
@section('scripts')
<script>
  var totalQuestion = 1;
</script>
<script src='{{asset(theme."assets/page/poll.js?v=".time())}}'></script>
@endsection