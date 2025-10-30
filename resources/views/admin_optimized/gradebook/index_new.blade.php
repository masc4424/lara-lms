@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Result</a>
</li>
@endsection
@section('title',  __('adminstaticword.gradebook'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body')
<div class="row">
  <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h4 class="card-header">{{ __('adminstaticword.gradebook') }}</h4>
      </div>
  </div>
</div>
@if ($gd_scheme == 0)
<div class="card d-flex align-items-center justify-content-center mb-2">
  <h5 class="text-center mb-2 mt-4">You can not view gradebook before applying marking scheme to course</h5>
  <div class="text-center mb-2 mt-2"><img class="w-75" src="{{ asset('images/default/grading_illustration.png') }}" alt=""></div>
  <p class="text-center mb-4 mt-2">
    <a href="{{route('grading-certificate.marking-scheme')}}" class="btn btn-primary waves-effect waves-light"><i class="ti ti-plus me-1"></i>Marking Scheme</a>
  </p>
</div>
@else
<div class="row g-2 mb-2">
  <div class="col">
    
      <div class="accordion" id="accordionExample">
        <div class="card accordion-item">
          <h6 class="accordion-header" id="headingTwo">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
              <span id="accordionHeaderText">Select the following to get the list of students -</span>
            </button>
          </h6>
          <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                  <div class="row justify-content-center1">
                      <div class="col-md-6 mb-2">
                          <label for="term_id">Term <span class="text-danger">*</span></label>
                          <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTerm')}}"  required>
                              @foreach($terms as $term)
                              <option value="{{$term->term_id}}" >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                              @endforeach
                          </select>
                      </div>
                      <div class="col-md-6 mb-2">
                          <label for="university_program_id">Program <span class="text-danger">*</span></label>
                          <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select" data-next-id="course_id" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" required >
                              <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>

                          </select>
                      </div>
                      <div class="col-md-6 mb-2">
                          <label for="course">Course <span class="text-danger">*</span></label>
                          <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select" required>
                              <option value="">Course</option>

                          </select>
                      </div>
                      {{-- @if(permissionCheck(['under_development','All Permission'])) --}}
                        <!-- <div class="col-md-6 mb-2">
                          <label for="section_id">Section <span class="text-danger">*</span></label>
                          <select id="section_id" name="section_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Section" required>
                            <option value="">Select Section</option>

                          </select>
                        </div> -->
                      {{-- @endif --}}
                  </div>
                  <div class="justify-content-center mt-3 text-center">
                      <a href="{{route('grading-certificate.gradebook.index')}}" class="btn btn-label-primary waves-effect">Reset</a>
                      <button type="button" id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Get Students</button>
                  </div>
              </div>
          </div>
        </div>
      </div>
    

    <!-- New  -->


    <div class="card px-4">
    <div class="card-body mb-xl-n4">
    <div class="row">
      <div class="col-xl-12">
        <div class="nav-align-top  mb-4">
          <ul class="nav nav-tabs nav-fill" role="tablist">
            
          
            
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$active != 'new' ?  'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-home1"
                data-table="3"
                aria-controls="navs-justified-home1"
                aria-selected="ture">
                Provisional  
              </button>
            </li>
            
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$active == 'new' ?  'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-profile1"
                data-table="4"
                aria-controls="navs-justified-profile1"
                aria-selected="false">
                Final
              </button>
            </li>


            
          </ul>
          <div class="tab-content px-0">

            

            <!-- ======================== -->

            <div class="tab-pane fade  {{$active == 'provisional' ?  'show active' : ''}}"  id="navs-justified-home1" role="tabpanel">
              <div class="row g-2 mb-2 mt-2">
                <div class="col">
                  
                      <div class="mt-3">
                          <div class="card-datatable table-responsive border">
                              <table class="datatables-ajax-3 table">
                                  <thead>
                                      <tr>
                                          <th></th>
                                          <th>{{ __('adminstaticword.name') }}</th>
                                          <th>{{ __('adminstaticword.Email') }}</th>
                                          <th>{{ __('adminstaticword.Actual_Score') }}</th>
                                          <th>{{ __('adminstaticword.credit_score') }}</th>
                                          <th>{{ __('adminstaticword.Grade') }}</th>
                                      </tr>
                                  </thead>
                              </table>
                          </div>
                      </div>
                  </form>
                </div>
              
              </div>
            </div>

            <div class="tab-pane fade  {{$active != 'provisional' ?  'show active' : ''}} " id="navs-justified-profile1" role="tabpanel">
              <div class="row g-2 mb-2 mt-2">
                <div class="col">
                  
                  <div class="mt-3" id="results-container" >
                    
                      <div class="card-datatable table-responsive">
                        <table class="datatables-ajax-4 table border">
                          <thead>
                            <tr>
                              <th></th>
                              <th>{{ __('adminstaticword.name') }}</th>
                              <th>{{ __('adminstaticword.Email') }}</th>
                              <th>{{ __('adminstaticword.Actual_Score') }}</th>
                              <th>{{ __('adminstaticword.credit_score') }}</th>
                              <th>{{ __('adminstaticword.Grade') }}</th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      
                  </div>
                </div>
              </div>
            </div>

            <!-- ======================== -->
            
            
          </div>
        </div>
      </div>
    </div>
    </div>
    </div>

<!-- New -->





  </div>
</div>
@endif
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')


<script>
  var title = '';
  var page = "Courses",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",

    tab_name = "{!! $active !!}",
    type = "{!! $active !!}"

  </script>
<script src='{{asset(theme."assets/page/gradebook_index_new.js?v=".RELEASE_VERSION)}}'></script>
@endsection
