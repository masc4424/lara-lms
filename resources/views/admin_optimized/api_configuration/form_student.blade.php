@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.api_configuration') }}">Api Configuration</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.viewLogdata',[$breadcrumbs->module_name,$breadcrumbs->api_import_header_id]) }}">{{$parent_title}}</a>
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
    <form id="validation-form-1" class="g-3" method="post" enctype="multipart/form-data">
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
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.FirstName') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c1" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.FirstName') }}" name="c1" maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.MiddleName') }} </label>
                <input type="text" id="c2" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.MiddleName') }}" name="c2" maxlength="32" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif />
              </div>
            </div>
            
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.LastName') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c3" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}" name="c3" maxlength="32" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Gender') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <select id="c10" name="c10" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_gender = isset($row->c10) ? $row->c10 : old('gender'); @endphp
                  @foreach(GenderHelper::get() as  $gender)
                  <option value="{{$gender->erp_id}}" {{($selected_gender==$gender->erp_id) ? 'selected="selected"' : ''}}>{{$gender->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="email" id="c4" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" name="c4" maxlength="64" @if(!empty($row->c4)) value="{{$row->c4}}" @else value="{{old('c4')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Mobile') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c6" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} 10-digit {{ __('adminstaticword.Mobile') }}" name="c6" maxlength="10" @if(!empty($row->c6)) value="{{$row->c6}}" @else value="{{old('c6')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.DOB') }} {{-- <span class="text-danger">*</span> !--}}</label>
                <div class="input-group datepicker-disable-future">
                  <input type="text" id="c7" class="form-control datepicker-disable-future" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.DOB') }} (DD/MM/YYYY)" name="c7" @if(!empty($row->c7)) value="{{date('d-m-Y',strtotime($row->c7))}}" @else value="{{old('c7')}}" @endif data-input  required  />
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>

           {{-- <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.rollNo') }}  
                  <span class="text-danger">*</span>
                </label>
                <input type="text" id="c8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.rollNo') }}" name="c8" maxlength="16" @if(!empty($row->c8)) value="{{$row->c8}}" @else value="{{old('c8')}}" @endif />
              </div>
            </div> --}}

            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Term') }}</label>
                <select id="c18" name="c18" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_term = old('c18', $row->c18 ?? null); @endphp
                  @foreach($term as $term_val)
                  <option value="{{ $term_val->erp_id }}" {{ (string)$selected_term === (string)$term_val->erp_id ? 'selected' : '' }}>
                      {{ $term_val->term_name }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
         
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }}</label>
                <select id="c19" name="c19" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_program = old('c19', $row->c19 ?? null); @endphp
                  @foreach($program as $program_val)
                  <option value="{{ $program_val->erp_id }}" {{ $selected_program == $program_val->erp_id ? 'selected' : '' }}>
                    {{ $program_val->name }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>


            


            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }}  </label>
                <select id="c20" name="c20" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_semester = isset($row->c20) ? $row->c20 : old('semester'); @endphp
                  @foreach($semesters as  $val)
                  <option value="{{ $val->erp_id }}" {{ (string)$selected_semester === (string)$val->erp_id ? 'selected' : '' }}>
                    {{ $val->name }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>

          {{--  <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }}  </label>
                <select id="c11" name="c11" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @php $selected_section = isset($row->c11) ? $row->c11 : old('section'); @endphp
                  @foreach($sections as  $val)
                  <option value="{{$val->name}}" {{($selected_section==$val->name) ? 'selected="selected"' : ''}}>{{$val->name}}</option>
                  @endforeach
                </select>
              </div>
            </div> --}}

            


            
            
            


           
           
            
           
           
           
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
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/edit_student.js?v=".time())}}'></script>
@endsection