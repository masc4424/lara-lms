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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.Assign')}} {{__('Question')}}</h5>


      <div class="float-end">
        <form id="exam_configuration_form" method="post" action="{{ route('exam_setup.assignQuestionSelection',$per_info->examination_id) }}">
        {{csrf_field()}}
        <input type="hidden" name="examination_id" value="{{$per_info->examination_id}}">

          <button type="submit" name="submit" value="submit" class="btn btn-success"><i class="fa fa-info-circle"></i> Generate Exam</button>
        </form>

      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
    <!-- <h5 class="card-header">FormValidation</h5> -->
      <div class="card-body">

        <div class="vertical-tabs">
          <ul class="nav nav-tabs mb-2 text-center" role="tablist">
            <li class="nav-item active">
              <a class="nav-link"  href="{{ route('exam_setup.edit',$per_info->examination_id) }}" role="tab" aria-controls="Exam Configuration">{{ __('adminstaticword.exam_configuration') }}</a>
            </li>
            <li class="nav-item">
              <a class="nav-link"  href="{{route('exam_setup.assignQuestionSelection',$per_info->examination_id)}}" aria-controls="quiz_list">{{ __('adminstaticword.question_selection') }}</a>
            </li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane active" id="exam_configuration_tab" role="tabpanel">

              <ul class="nav nav-pills nav-fill mb-4" role="tablist">

                @php
                $ch = 1;
                @endphp
                @foreach($examination_configuration_details_get as $key_psd=>$value_psd)


                <li class="" role="presentation">
                  <a href="{{route('exam_setup.assignQuestionSelection',[$per_info->examination_id,$value_psd->examination_configuration_details_id])}}">
                  <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#examination_list" data-exam-type="e" aria-controls="examination_list" aria-selected="true">
                    {{$value_psd->group_name ? $value_psd->group_name : $per_info->name}} ( <small><b> {{count($group_question[$value_psd->examination_configuration_details_id])}} / {{ $value_psd->total_number_question }}</b></small> )
                    <!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger ms-1">12</span> -->
                  </button>
                  </a>
                </li>

                @endforeach
               
              </ul>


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
                    <div class="tab-content">

                      <div class="tab-pane fade  {{$active != 'new' ?  'show active' : ''}}" id="navs-justified-home" role="tabpanel">

                        <div class="card-datatable table-responsive border">
                          <table class="datatables-ajax-1 table">
                            <thead>
                              <tr>
                                

                                <th><input type="checkbox" name=""></th>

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


                        <div class="form-check form-check-inline mt-3 mb-3">
                          <input
                            class="form-check-input"
                            type="radio"
                            name="inlineRadioOptions"
                            id="inlineRadio1"
                            value="option1" />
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
                                  <div class="col-md-3">
                                    <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                                      <option value="">Course</option>
                                      <option value="id_desc">Relevance</option>
                                      <option value="date_asc">Date (Old to Recent)</option>
                                      <option value="date_desc">Date (Recent to Old)</option>
                                    </select>
                                  </div>
                                  <div class="col-md-3">
                                    <select id="result_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Results" style="width:100%">
                                      <option value="">Difficulty</option>
                                      <option value="published">Published</option>
                                      <option value="unpublished">Unpublished</option>
                                    </select>
                                  </div>

                                  <div class="col-md-3">
                                    <select id="result_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Results" style="width:100%">
                                      <option value="">Marks</option>
                                      <option value="published">Published</option>
                                      <option value="unpublished">Unpublished</option>
                                    </select>
                                  </div>

                                </div>
                              </div>
                            
                            </div>
                          </div>
                        </div>

                      <form action="{{route('exam_setup.addQuestionSelection',$examination_configuration_details_id)}}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
                      {{ csrf_field() }}

                      <input type="hidden" name="examination_configuration_details_id" value="{{$examination_configuration_details_id}}">


                        <div class="card-datatable table-responsive border">
                          <table class="datatables-ajax-2 table">
                            <thead>
                              <tr>
                                
                                <th><input type="checkbox" name=""></th>

                                <th>{{ __('adminstaticword.question') }}</th>
                                <th>{{ __('adminstaticword.Type') }}</th>
                                <th>{{ __('adminstaticword.Marks') }}</th>
                               
                                <th>{{ __('adminstaticword.Action') }}</th>

                              </tr>
                            </thead>
                          </table>
                        </div>


                      <div class="demo-inline-spacing mb-3 float-end">
                        <button type="button" class="btn btn-outline-primary waves-effect">Clear All</button>
                        <button type="submit" name="submit" value="submit" class="btn btn-secondary waves-effect">Save Question</button>
                      </div>

                      </form>

                      </div>
                    
                    </div>
                  </div>
                </div>
                
              </div>
                

              
            </div>
          </div>
        </div>

       
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')


<script>
var page = "{{__('adminstaticword.Program')}}",
    //ajaxUrl = "{{route('courseprogram.index')}}",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",
    tab_name = "{!! $active !!}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/assign_question_exam.js")}}'></script>


@endsection  
