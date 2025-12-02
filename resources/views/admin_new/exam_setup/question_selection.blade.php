@extends(view_admin.'/layouts.master')
@section('parent_url', route('exam_setup'))
@section('parent_title', __('adminstaticword.Examination').' '. __('adminstaticword.Center'))
@section('title',$per_info->name)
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
      <h5 class="card-header">{{__('adminstaticword.Assign')}} {{__('Question')}}</h5>
      <div class="d-flex gap-2 float-end">
        <a href="javascript:void(0);" class="btn btn-label-danger d-none" id="bulk-delete-btn">
          <i class="ti ti-trash me-1"></i> {{ __("adminstaticword.remove") }}
        </a>
        <form id="exam_configuration_form" method="post" action="{{ route('exam_setup.assignQuestionSelection',$per_info->examination_id) }}">
          {{csrf_field()}}
          <input type="hidden" name="examination_id" value="{{$per_info->examination_id}}">
          <button type="submit" name="submit" value="submit" class="btn btn-success"><i class="fa fa-info-circle me-2"></i> Generate Exam</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div id="wizard-validation" class="bs-stepper linear">
  <div class="bs-stepper-header">
    <div class="step" data-target="#account-details-validation">
      <a href="{{ route('exam_setup.edit',$per_info->examination_id) }}" class="step-trigger" aria-selected="false">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label mt-1">
          <span class="bs-stepper-title">{{ __('adminstaticword.exam_configuration') }}</span>
          <span class="bs-stepper-subtitle">Setup Exam Settings</span>
        </span>
      </a>
    </div>
    <div class="line">
      <i class="ti ti-chevron-right"></i>
    </div>
    <div class="step active" data-target="#personal-info-validation">
      <button type="button" class="step-trigger" aria-selected="true">
        <span class="bs-stepper-circle">2</span>
        <span class="bs-stepper-label">
          <span class="bs-stepper-title">{{ __('adminstaticword.add_questions') }}</span>
          <span class="bs-stepper-subtitle">Add Questions to exam paper</span>
        </span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content" id="exam_configuration_tab">
    <div class="nav-align-top mb-4">
    <ul class="nav nav-pills mb-4" role="tablist">
      @php
      $ch = 1;
      @endphp
      @foreach($examination_configuration_details_get as $key_psd=>$value_psd)
      <li class="nav-item section-group" role="presentation">
        <a href="{{route('exam_setup.assignQuestionSelection',[$per_info->examination_id,$value_psd->examination_configuration_details_id])}}" class="nav-link d-flex @if($value_psd->examination_configuration_details_id==$examination_configuration_details_id) active @endif" role="tab">
          {!!$value_psd->group_name ? $value_psd->group_name : $per_info->name!!} <p class="ms-1">( <small><b> {{count($group_question[$value_psd->examination_configuration_details_id])}} / {{ $value_psd->total_number_question }}</b></small> )</p>
          <!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger ms-1">12</span> -->
        </a>
      </li>
      @endforeach
    </ul>
    </div>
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
              data-bs-target="#navs-justified-home"
              data-table="1"
              aria-controls="navs-justified-home"
              aria-selected="true">
              Assigned Question
              
            </button>
          </li>
          <li class="nav-item">
            <button
              type="button"
              class="nav-link {{$active == 'new' ?  'active' : ''}}"
              role="tab"
              data-bs-toggle="tab"
              data-bs-target="#navs-justified-profile"
              data-table="2"
              aria-controls="navs-justified-profile"
              aria-selected="false">
              Add New Question
            
          </li>
        
        </ul>
        <div class="tab-content px-0">
          <div class="tab-pane fade  {{$active != 'new' ?  'show active' : ''}}" id="navs-justified-home" role="tabpanel">
            <div class="card-datatable table-responsive border">
              <table class="datatables-ajax-1 table">
                <thead>
                  <tr>
                    <th></th>
                    <th>{{ __('adminstaticword.question') }}</th>
                    <th>{{ __('adminstaticword.Type') }}</th>
                    <th>{{ __('adminstaticword.Marks') }}</th>
                    <th>{{ __('adminstaticword.Action') }}</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
          <div class="tab-pane fade {{$active == 'new' ?  'show active' : ''}}" id="navs-justified-profile" role="tabpanel">
            
            

            <!-- ====================== -->

              <div class="row g-2 mb-2">
                <div class="accordion mt-2" id="accordionExample">
                <div class="card accordion-item">
                  <h2 class="accordion-header" id="headingTwo">
                    <button
                      type="button"
                      class="accordion-button collapsed"
                      data-bs-toggle="collapse"
                      data-bs-target="#accordionTwo"
                      aria-expanded="true"
                      aria-controls="accordionTwo">
                      Advance Search
                    </button>
                  </h2>
                  <div
                    id="accordionTwo"
                    class="accordion-collapse collapse"
                    aria-labelledby="headingTwo"
                    data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                      <div class="justify-content-center1">

                      

                        <!-- ============================== -->

                        <div class="form-check form-check-inline mt-3 mb-3">
                          <input
                            class="form-check-input"
                            type="radio"
                            name="inlineRadioOptions"
                            id="inlineRadio1"
                            value="option1" checked/>
                          <label class="form-check-label" for="inlineRadio1">From Question Bank</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input
                            class="form-check-input"
                            type="radio"
                            name="inlineRadioOptions"
                            id="inlineRadio2"
                            value="option2" />
                          <label class="form-check-label" for="inlineRadio2">From Library</label>
                        </div>

                        <div class="row">
                          <div class="col-12">
                            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                              <div class="col-md-12">
                                <div class="row">


                                  <div class="col-md-3 question">
                                    <select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="Examination Name" style="width:100%">
                                      <option value="">Examination Name</option>

                                      @foreach($examinations_list as $key=>$value)
                                      <option value="{{$value->examination_name_id}}">{{$value->name}}</option>
                                      @endforeach
                                    
                                    </select>
                                  </div>

                                  <div class="col-md-3 mb-3">
              

                                    <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-allow-clear="true" data-placeholder="All Terms" style="width:100%" data-next-url="{{route('ajax.getProgramListByTerm')}}">
                      
                      
                                      <option value="">Term</option>
                      
                                      @foreach($term_list as $value)
                                        <option value="{{$value->term_id}}">{{$value->term_name}}</option>
                                      @endforeach
                      
                                     
                                    </select>
                                  </div>

                                  <div class="col-md-3 mb-3">
                                    <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-allow-clear="true" data-placeholder="All {{ __('adminstaticword.Semester') }}" style="width:100%" data-next-url="{{route('ajax.program_term_mst_course')}}">
                                      <option value="">Programme</option>
                      
                                      @foreach($programs as $value)
                                        <option value="{{$value->program_id}}">{{$value->name}}</option>
                                      @endforeach
                      
                      
                                     
                                    </select>
                                  </div>

                                  <div class="col-md-3 question">
                                    <select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="Courses" data-row="1"  next-url="{{route('ajax.getCourseTagging')}}" style="width:100%">
                                      <option value="">Course</option>

                                      @foreach($course_list as $key=>$value)
                                      <option value="{{$value->mst_courses_id}}">{{$value->title}} ({{$value->course_code}})</option>
                                      @endforeach
                                    
                                    </select>
                                  </div>

                                  <div id="dynamic_course_Structure">
                                  </div>

                                  <div class="col-md-3 question">
                                    <select id="question_difficulty_id" name="question_difficulty_id" class="form-select select2" data-allow-clear="true" data-placeholder="Difficulty" style="width:100%">
                                      <option value="">Difficulty</option>
                                      @foreach($question_difficulty_option as $key=>$value)
                                      <option value="{{$value->id}}">{{$value->name}}</option>
                                      @endforeach
                                    </select>
                                  </div>

                                  <div class="col-md-3 question">
                                    <select id="question_type_id" name="question_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Question Type" style="width:100%">
                                      <option value="">Question Type</option>

                                      @foreach($question_type_option as $key=>$value)
                                      <option value="{{$value->type_id}}">{{$value->name}}</option>
                                      @endforeach
                                    
                                    </select>
                                  </div>
                                {{-- </div> --}}
                                <br>

                                {{-- <div class="row"> --}}

                                  <div class="col-md-3 question">
                                    
                                    <input type="text" name="marks" id="marks" value="" placeholder="Marks" class="form-control" maxlength="30">
                                  </div>

                                  {{-- <div class="col-md-3 question">
                                    <select name="remark_search_key_id" id="remark_search_key_id" class="select2 form-select" data-allow-clear="true"  data-placeholder="Your Remark Word">
                                      <option value=""> 
                                      Select Your Remark Word
                                      </option>
                                      @foreach($remark_search_key_list as $key=>$value)
                                      <option value="{{$value->remark_search_key_id}}">{{$value->key_word}}</option>
                                      @endforeach
                                    </select>
                                  </div> --}}

                                 <div class="col-md-3 question ">
                                    <select name="co_id" id="co_id" class="select2 form-select" data-allow-clear="true"  data-placeholder="CO">
                                      <option value="">CO</option>
                                      @foreach($co_list as $key=>$value)
                                      <option value="{{$value->co_id}}">{{$value->co_name}}</option>
                                      @endforeach
                                    </select>
                                  </div>

                                  <div class="col-md-3 question mt-3">
                                    <select name="blooms_taxonomy_level_id" id="blooms_taxonomy_level_id" class="select2 form-select" data-allow-clear="true"  data-placeholder="Blooms Taxonomy">
                                      <option value="">Blooms Taxonomy</option>
                                      @foreach($btl_list as $key=>$value)
                                      <option value="{{$value->blooms_taxonomy_level_id}}">{{$value->btl_name}}</option>
                                      @endforeach
                                    </select>
                                  </div> 
                                  {{-- //as asked by Sabir da --}}
                                  

                                  <div class="col-md-3 library d-none">
                                    <select id="library_id" name="library_id" class="form-select select2" data-allow-clear="true" data-placeholder="Library" style="width:100%">
                                      <option value="">Library</option>
                                      @foreach($library_list as $key=>$value)

                                      <option value="{{$value->id}}">{{$value->name}}</option>
                                      
                                      @endforeach
                                    </select>
                                  </div>
                                </div>
                                {{-- </div> --}}
                              </div>
                            
                            </div>
                          </div>
                        </div>



                      
                      <!-- ================================== -->
                      
                      </div>
                      <div class="justify-content-center mt-3 text-center">
                        <a href="" class="btn btn-label-primary waves-effect">
                          Reset
                        </a>
                        <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>



            <!-- ====================== -->
            
            







          <form action="{{route('exam_setup.addQuestionSelection',$examination_configuration_details_id)}}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="examination_configuration_details_id" value="{{$examination_configuration_details_id}}">
            <div class="card-datatable table-responsive border">
              <table class="datatables-ajax-2 table">
                <thead>
                  <tr>
                    
                    <th></th>

                    <th>{{ __('adminstaticword.question') }}</th>
                    <th>{{ __('adminstaticword.Type') }}</th>
                    <th>{{ __('adminstaticword.Marks') }}</th>
                  
                    <th>{{ __('adminstaticword.Action') }}</th>

                  </tr>
                </thead>
              </table>
            </div>
            <div class="mt-2 mb-3 float-end">
              <button type="reset" class="btn btn-outline-primary waves-effect">Clear All</button>
              <button type="submit" name="submit" value="submit" class="btn btn-primary waves-effect">Save Question</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')


<script>
var page = "{{__('adminstaticword.Question')}}",
    //ajaxUrl = "{{route('courseprogram.index')}}",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",
    tab_name = "{!! $active !!}",
    ajaxUpdateStatusUrl = "";
    bulkdelete = "{{ route('exam_setup.bulk_delete_exam_question') }}"
</script>
<script src='{{asset(theme."assets/page/assign_question_exam.js?v=".time())}}'></script>


@endsection  
