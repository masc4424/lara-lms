@extends(view_admin.'/layouts.master')
@section('title', 'Course Completion')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')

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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Course')}} {{__('adminstaticword.Completion')}}</h5>
      @if($route_export != null)
        <button type="button" 
            class="btn btn-label-primary waves-effect form-export" 
            data-action="{{ $route_export }}"
            data-title="Export {{ $title }} as XLS file">
          <i class="ti ti-file-export me-1"></i> Export {{ $title }}
        </button>    
      @endif
    </div>
  </div>
</div>


<div class="accordion" id="accordionExample">
    <div class="card accordion-item">
        <h6 class="accordion-header" id="headingTwo">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                Search
            </button>
        </h6>
        <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
            <div class="accordion-body">
                <div class="row justify-content-center1">
                    <select id="academic_type_id" style="display:none;" class="filter_multi">
                        <option value="{{$academic_type_id}}" selected>{{$academic_type_id}}</option>
                    </select>
                    <div class="col-md-3 mb-2">
                        <label for="term_id">{{__('adminstaticword.Term')}}<span class="text-danger">*</span></label>
                        <select id="term_id" name="term_id" 
                            class="form-select select2 filter_multi" 
                            data-allow-clear="true" 
                            data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}" 
                            data-next-id="rcountry_id" 
                            data-next-url="{{route('ajax.getAcademicStructByType')}}">
                            <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
                            @foreach($terms as $index => $term)
                                <option value="{{$term->term_id}}" {{$index == 0 ? 'selected' : ''}}>{{$term->term_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="rcountry_id">{{ __('adminstaticword.Country') }}</label>
                        <select id="rcountry_id" name="rcountry_id" class="form-select select2 filter_data" 
                            data-id="parent_academic_struct_id"
                            data-next-url="{{ route('ajax.getStatesFromCountry') }}" 
                            data-next-id="rstate_id" 
                            data-allow-clear="true" 
                            data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Country') }}">
                            <option value="">{{ __('adminstaticword.Select') }}</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="rstate_id">{{ __('adminstaticword.State') }}</label>
                        <select id="rstate_id" name="rstate_id" class="form-select select2 filter_data" 
                            data-id="parent_academic_struct_id"
                            data-next-url="{{ route('ajax.getStatesFromCountry') }}" 
                            data-next-id="rcity_id" 
                            data-allow-clear="true" 
                            data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.State') }}">
                            <option value="">{{ __('adminstaticword.Select') }}</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="rcity_id">{{ __('adminstaticword.City') }}</label>
                       
                        <select id="rcity_id" name="rcity_id" 
                            class="form-select select2 filter_data"
                            data-id="parent_academic_struct_id"
                            data-next-url="{{ route('ajax.getInstitutesFromCity') }}"
                            data-next-id="institute_id"
                            data-allow-clear="true"
                            data-placeholder="Select City">
                            <option value="">Select</option>
                            @foreach ($cities as $c)
                                <option value="{{ $c->academic_struct_id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label" for="institute_id">Institute</label>
                        <select id="institute_id" name="institute_id"
                            class="form-select select2 filter_data"
                            data-allow-clear="true"
                            data-placeholder="Select Institute">
                            <option value="">Select</option>
                        </select>

                    </div>

                </div>
                
                <div class="justify-content-center mt-3 text-center">
                    <a href="{{route('reports.course_completion')}}" class="btn btn-label-primary waves-effect">Reset</a>
                    <button type="submit" id="search" name="search" class="btn btn-primary waves-effect waves-light text-white m-1">Search</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-datatable table-responsive" data-ajax-url="{{route('reports.course_completion')}}" data-page="Course Completion Report">
        <table class="datatables-ajax table">
            <thead>
                <tr>
                    <th>{{__('adminstaticword.Institute')}}</th>
                    <th>{{__('adminstaticword.Section')}}</th>
                    <th>{{__('adminstaticword.Students')}}</th>
                    <th>{{__('adminstaticword.Course')}} {{__('adminstaticword.Completion')}}</th>
                    <th>{{__('adminstaticword.Attendance')}}</th>
                    <th>{{__('adminstaticword.Certificate')}} {{__('adminstaticword.Issued')}}</th>
                    <th>{{__('adminstaticword.Assignment')}}</th>
                    <th>{{__('adminstaticword.Quiz')}}</th>
                    <th>{{__('adminstaticword.Exam')}}</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/apex-charts/apexcharts.js")}}'></script>
@endsection
@section('scripts')
<script>

</script>
<script src='{{asset(theme."assets/page/course_completion.js?v=".time())}}'></script>
@endsection