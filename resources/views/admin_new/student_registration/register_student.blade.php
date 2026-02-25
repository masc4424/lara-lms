@extends(view_admin.'/layouts.master')

{{-- @section('parent_title', __('adminstaticword.Curriculum'))
@section('parent_url', __('#'))

@section('title',__('adminstaticword.student_registration')) --}}
@section('body')


@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif


@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">

      <div class="d-flex gap-2">
        <a class="btn btn-label-secondary waves-effect waves-light"><i class="ti ti-arrow-left me-1"></i></a>
      </div>
      
      <h5 class="card-header">{{__('adminstaticword.register')}} {{__('adminstaticword.student')}} </h5>


    {{-- 
      @if(permissionCheck(['student_registration']))

        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
            <a href="javascript:void(0);" class="btn btn-label-primary waves-effect waves-light" data-action="{{route('course.choose_term')}}" data-title="{{ __('adminstaticword.Choose') }} {{ __('adminstaticword.Terms') }}">
              {{__('adminstaticword.register')}}
            </a>

            <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light"  data-title="{{ __('adminstaticword.bulk_upload') }}">
              {{__('adminstaticword.bulk_upload')}}
            </a>
          </div>

      @endif

    --}}


    </div>
  </div>
</div>





@php $i = 1; @endphp

<form method="post" action="{{route('student-registration.register_student')}}" enctype="multipart/form-data">
{{ csrf_field() }}
@foreach($student_list_arr as $key=>$value)
  
  @foreach($value as $key1=>$value_1)
    <div class="accordion mt-2" id="accordionExample{{$i}}">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo">
          <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo{{$i}}" aria-expanded="true" aria-controls="accordionTwo{{$i}}">
            {{$value_1[0]->program_name}} | {{$value_1[0]->semester_name}}
          </button>
        </h2>
        <div id="accordionTwo{{$i}}" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample{{$i}}">
          <div class="accordion-body">


            
                <div class="card-datatable table-responsive pt-0">
                  <table class="datatables-basic table">
                    <thead>
                      <tr>
                        <th class="sorting_disabled dt-checkboxes-cell dt-checkboxes-select-all"  rowspan="1" colspan="1" data-col="0" style="width: 18px;" aria-label=""><input type="checkbox" class="form-check-input selectAll" style="margin: 0;"></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Register to</th>
                      </tr>
                    </thead>
                    <tbody>

                      @foreach ($value_1 as $key2=>$value_2) 
                      
                      
                        <tr>
                          <td><input type="checkbox" class="form-check-input row-checkbox" name="student_registration_data[temp_id][]" value="{{$value_2->temp_student_registration_id}}"></td>
                          <td>{{$value_2->full_name}}</td>
                          <td>{{$value_2->email}}</td>
                          <td>
                            <select  name="student_registration_data[program_id][]" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Select semester">
                            @foreach($programs as $program)
                              @if(!in_array($program->program_id,explode(',',$value_2->already_reg_program_id)))
                              <option value="{{$program->program_id}}">{{$program->name}}</option>
                              @endif
                                                            
                            @endforeach
                            </select>
                          </td>
                        </tr>

                      @endforeach
                    

                    </tbody>
                  </table>
                </div>
            
          </div>
        </div>
      </div>
    </div>
      @php $i++; @endphp
  @endforeach


@endforeach










{{-- 

<div class="accordion mt-2" id="accordionExample1">
  <div class="card accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo1" aria-expanded="true" aria-controls="accordionTwo1">
        M.Tech Computer Engineering | Semester 2
      </button>
    </h2>
    <div id="accordionTwo1" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample1">
      <div class="accordion-body">


        
            <div class="card-datatable table-responsive pt-0">
              <table class="datatables-basic table">
                <thead>
                  <tr>
                    <th class="sorting_disabled dt-checkboxes-cell dt-checkboxes-select-all"  rowspan="1" colspan="1" data-col="0" style="width: 18px;" aria-label=""><input type="checkbox" class="form-check-input selectAll" ></th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Register to</th>
                  </tr>
                </thead>
                <tbody>
                    
                    <tr>
                      <td><input type="checkbox" class="form-check-input row-checkbox" value="112"></td>
                      <td>Anjan Das</td>
                      <td>angan@gmail.com</td>
                      <td>
                        <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Select semester">
                            <option value="">Select semester</option>
                            <option value="1">Semester 1</option>
                            <option value="1">Semester 2</option>
                          </select>
                      </td>
                    </tr>
                    <tr>
                      <td><input type="checkbox" class="form-check-input row-checkbox" value="112"></td>
                      <td>Anjan Das</td>
                      <td>angan@gmail.com</td>
                      <td>
                        <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Select semester">
                            <option value="">Select semester</option>
                            <option value="1">Semester 1</option>
                            <option value="1">Semester 2</option>
                          </select>
                      </td>
                    </tr>
                </tbody>
              </table>
            </div>
        
      </div>
    </div>
  </div>
</div>

<div class="accordion mt-2" id="accordionExample2">
  <div class="card accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo2" aria-expanded="true" aria-controls="accordionTwo2">
        B.Tech Mechanical Engineering | Semester 5
      </button>
    </h2>
    <div id="accordionTwo2" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample2">
      <div class="accordion-body">


        
            <div class="card-datatable table-responsive pt-0">
              <table class="datatables-basic table">
                <thead>
                  <tr>
                    <th class="sorting_disabled dt-checkboxes-cell dt-checkboxes-select-all"  rowspan="1" colspan="1" data-col="0" style="width: 18px;" aria-label=""><input type="checkbox" class="form-check-input selectAll" ></th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Register to</th>
                  </tr>
                </thead>
                <tbody>
                    <tr>
                      <td><input type="checkbox" class="form-check-input row-checkbox" value="112"></td>
                      <td>Anjan Das</td>
                      <td>angan@gmail.com</td>
                      <td>
                        <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Select semester">
                            <option value="">Select semester</option>
                            <option value="1">Semester 1</option>
                            <option value="1">Semester 2</option>
                          </select>
                      </td>
                    </tr>
                    <tr>
                      <td><input type="checkbox" class="form-check-input row-checkbox" value="112"></td>
                      <td>Anjan Das</td>
                      <td>angan@gmail.com</td>
                      <td>
                        <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Select semester">
                            <option value="">Select semester</option>
                            <option value="1">Semester 1</option>
                            <option value="1">Semester 2</option>
                          </select>
                      </td>
                    </tr>
                </tbody>
              </table>
            </div>
        
      </div>
    </div>
  </div>
</div>

!--}}
















<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">

     <h5 class="card-header"></h5>

      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2 m-3">
            <a href="javascript:void(0);" class="btn btn-label-primary waves-effect waves-light" >
              Cancel
            </a>

            <button type="submit" class="btn btn-primary waves-effect waves-light"  data-title="">
              Confirm & Register
            </button>
        </div>

    </div>
  </div>
</div>

</form>








@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Course')}}",
    ajaxUrl = "{{route('course.index')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}";
    
</script>
<script src='{{asset(theme."assets/page/register_student.js?v=".time())}}'></script>
@endsection