@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.index') }}">{{ __('adminstaticword.BulkAction') }}</a> 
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
        <!-- <h5 class="card-header">FormValidation</h5> -->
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
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Registration') }} {{ __('adminstaticword.No') }}</label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Registration') }} {{ __('adminstaticword.No') }}" name="c1"  maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Name') }}</label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Name') }}" name="c2"  maxlength="32" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif />
              </div>
            </div>

             <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Father') }} {{ __('adminstaticword.Name') }}</label>
                <input type="text" id="c3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Father') }} {{ __('adminstaticword.Name') }}" name="c3"  maxlength="c3" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif />
              </div>
            </div>

             <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Mother') }} {{ __('adminstaticword.Name') }}</label>
                <input type="text" id="c4" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Mother') }} {{ __('adminstaticword.Name') }}" name="c4"  maxlength="c4" @if(!empty($row->c4)) value="{{$row->c4}}" @else value="{{old('c4')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Phone') }} {{ __('adminstaticword.No') }}.</label>
                <input type="text" id="c5" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Phone') }} {{ __('adminstaticword.No') }}." name="c5"  maxlength="c5" @if(!empty($row->c5)) value="{{$row->c5}}" @else value="{{old('c5')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Pin') }}</label>
                <input type="text" id="c6" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Pin') }}" name="c6"  maxlength="c6" @if(!empty($row->c6)) value="{{$row->c6}}" @else value="{{old('c6')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.State') }}</label>
                <input type="text" id="c7" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.State') }}" name="c7"  maxlength="c7" @if(!empty($row->c7)) value="{{$row->c7}}" @else value="{{old('c7')}}" @endif />
              </div>
            </div>

             <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.District') }}</label>
                <input type="text" id="c8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.District') }}" name="c8"  maxlength="c8" @if(!empty($row->c8)) value="{{$row->c8}}" @else value="{{old('c8')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.City') }}</label>
                <input type="text" id="c9" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.City') }}" name="c9"  maxlength="c9" @if(!empty($row->c9)) value="{{$row->c9}}" @else value="{{old('c9')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">

                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }}</label>

                <select id="c10" name="c10" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}" >
                  <option value="">Select {{ __('adminstaticword.Semester') }}</option>
                  @foreach($semester_details as $hvalue)
                  <option value="{{$hvalue->semester}}" {{(isset($row) && ($hvalue->semester==$row->c10)) ? 'selected="selected"' : ''}}>{{$hvalue->semester}}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">

                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }}</label>

                <select id="c11" name="c11" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Program') }}" >
                  <option value="">Select {{ __('adminstaticword.Program') }}</option>
                  @foreach($program_details as $hvalue)
                  <option value="{{$hvalue->program}}" {{(isset($row) && ($hvalue->program==$row->c11)) ? 'selected="selected"' : ''}}>{{$hvalue->program}}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Sub_1') }}</label>
                <input type="text" id="c12" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Sub_1" name="c12"  maxlength="c12" @if(!empty($row->c12)) value="{{$row->c12}}" @else value="{{old('c12')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Sub_2') }}</label>
                <input type="text" id="c13" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Sub_2" name="c13"  maxlength="c13" @if(!empty($row->c13)) value="{{$row->c13}}" @else value="{{old('c13')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Sub_3') }}</label>
                <input type="text" id="c14" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Sub_3" name="c14"  maxlength="c14" @if(!empty($row->c14)) value="{{$row->c14}}" @else value="{{old('c14')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Sub_4') }}</label>
                <input type="text" id="c15" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Sub_4" name="c15"  maxlength="c15" @if(!empty($row->c15)) value="{{$row->c15}}" @else value="{{old('c15')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Sub_5') }}</label>
                <input type="text" id="c16" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Sub_5" name="c16"  maxlength="c16" @if(!empty($row->c16)) value="{{$row->c16}}" @else value="{{old('c16')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Sub_6') }}</label>
                <input type="text" id="c17" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Sub_6" name="c17"  maxlength="c17" @if(!empty($row->c17)) value="{{$row->c17}}" @else value="{{old('c17')}}" @endif />
              </div>
            </div> 

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Sub_7') }}</label>
                <input type="text" id="c18" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Sub_7" name="c18"  maxlength="c18" @if(!empty($row->c18)) value="{{$row->c18}}" @else value="{{old('c18')}}" @endif />
              </div>
            </div>    
         
           
          </div>

        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.cancel') }}</a>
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