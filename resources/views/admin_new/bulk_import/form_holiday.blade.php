@extends(view_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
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
            <h6>Basic Information</h6>
            <hr class="mt-0" />
          </div>
          
        </div>
        @endif
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>Basic Information</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Holiday') }} {{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Course') }}" name="c1" required maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">

                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Holiday') }}  {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>

                <select id="c2" name="c2" class="form-select select2" data-allow-clear="true" data-placeholder="Select term" required>
                  <option value="">Select a {{ __('adminstaticword.Holiday') }}  {{ __('adminstaticword.Type') }}</option>
                  @foreach($holy_day_type as $hvalue)
                  <option value="{{$hvalue->name}}" {{(isset($row) && ($hvalue->name==$row->c2)) ? 'selected="selected"' : ''}}>{{$hvalue->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>

             <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.StartsOn') }} <span class="text-danger">*</span></label>
               

                <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="start_date" name="c3" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->c3)) : ''}}" autocomplete="off" data-input required>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>

              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.EndsOn') }} <span class="text-danger">*</span></label>

                <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="end_date" name="c4" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->c4)) : ''}}" autocomplete="off" data-input required>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>


              </div>
            </div>


            <div class="col-md-6">
              <div class="form-group mb-3">

                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Terms') }} <span class="text-danger">*</span></label>

                <select id="c5" name="c5" class="form-select select2" data-allow-clear="true" data-placeholder="Select term" required>
                  <option value="">Select a Term</option>
                  @foreach($term_list as $value)
                  <option value="{{$value->term_name}}" {{(isset($row) && ($value->term_name==$row->c5)) ? 'selected="selected"' : ''}}>{{$value->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>          
          
            <div class="col-md-6">
              <div class="form-group mb-3">

                <label class="form-label" for="formValidationName">{{ __('adminstaticword.IsMultipleDays') }}<span class="text-danger">*</span></label>

                <select id="c6" name="c6" class="form-select select2" data-allow-clear="true" data-placeholder="Select term" required>
                  <option value="">Select {{ __('adminstaticword.IsMultipleDays') }}</option>
                  
                  <option value="Yes" {{(isset($row) && ($row->c6 == 'Yes')) ? 'selected="selected"' : ''}}>Yes</option>
                  <option value="No" {{(isset($row) && ($row->c6 == 'No')) ? 'selected="selected"' : ''}}>No</option>
                  
                </select>
              </div>
            </div>          
         
           
          </div>

        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
  loadDatePicker();
</script>
@endsection