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
      <h5 class="card-header">Register Students (July 2024 - December 2024 )</h5>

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

    </div>
  </div>
</div>







<form>
<div class="accordion mt-2" id="accordionExample">
  <div class="card accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
        B.Tech Civil Engineering | Semester 1
      </button>
    </h2>
    <div id="accordionTwo" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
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