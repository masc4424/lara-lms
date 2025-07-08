@php

use App\common\Utils;
@endphp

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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-2">
      <h5 class="card-header">{{__('adminstaticword.Assign')}} {{__('Question')}}</h5>
      <div class="float-end">
       
        
          <a href="{{ route('myexams.questionPaperTemplate',[$per_info->examination_id,'preview']) }}"><button  class="btn btn-success"><i class="fa fa-info-circle me-2"></i> Question Pre View </button></a>
       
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
      <li class="nav-item" role="presentation">
        <a href="{{route('exam_setup.assignQuestionSelection',[$per_info->examination_id,$value_psd->examination_configuration_details_id])}}" class="nav-link @if($value_psd->examination_configuration_details_id==$examination_configuration_details_id) active @endif" role="tab" title="{!! strip_tags($value_psd->group_name ? $value_psd->group_name : $per_info->name) !!}">

          {!! Utils::getSmallReadModeStrOnly(strip_tags($value_psd->group_name)) !!}
          
          <!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger ms-1">12</span> -->
        </a>
      </li>
      @endforeach
    </ul>
    </div>


        <div class="row">
          <div class="col-12">
            <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data" action="{{route('exam_setup.create_offline_questionPaper')}}">
              {{ csrf_field() }}
              <input type="hidden" value="{{$examination_configuration_details_id}}" name="examination_configuration_details_id" id="examination_configuration_details_id">
              <input type="hidden" value="{{$examination_id}}" name="examination_id" id="examination_id">
              <!-- Numbering -->
              <div class="card">
                <div class="card-body">
                  <div class="col-12">
                    <h6>{{ __('adminstaticword.offline_question_paper')}} - Numbering</h6>
                    <hr class="mt-0" />
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group mb-3">
                        <label class="form-label" for="formValidationName">Question {{ __('adminstaticword.serial_no') }}  <span class="text-danger">*</span></label>
                        <input type="number" id="sl_no" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} Question {{ __('adminstaticword.serial_no') }}" name="sl_no"  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group mb-3">
                        <label class="form-label" for="formValidationName">Question {{ __('adminstaticword.serial_title') }} </label>
                        <input type="text" id="question_sl_txt" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} Question {{ __('adminstaticword.serial_title') }}" name="question_sl_txt" maxlength="32" />
                      </div>
                    </div>

                    

                    <div class="col-md-3">
                      <div class="form-group mb-3">
                        <label class="form-label" for="formValidationName">{{ __('adminstaticword.marks_division') }}  </label>
                        <input type="text" id="marks_division" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.marks_division') }}" name="marks_division" maxlength="32" />
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group mb-3">
                        <label class="form-label" for="formValidationName">{{ __('adminstaticword.total_marks') }}  </label>
                        <input type="number" id="total_marks" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.total_marks') }}" name="total_marks" maxlength="32" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
                      </div>
                    </div>                    
                  </div>                  
                </div>
              </div>
              
              <!-- Labeling -->
              <div class="card">
                <div class="card-body">
                  <div class="col-12">
                    <h6>{{ __('adminstaticword.offline_question_paper')}} - Labeling</h6>
                    <hr class="mt-0" />
                  </div>


                  <div class="row">

                    <div class="col-md-6 col-xs-12">
                      
                      <div class="card card-hover-border-gray mb-3">
                        <div class="card-body">
                          <div class="col-md-12">
                            <div class="form-group mb-3">
                              <label class="form-label" for="formValidationName">{{ __('adminstaticword.Label_order') }}  </label>
                              <input type="number" id="lebel_order_no" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Label_order') }}" name="lebel_order_no"  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
                            </div>
                          </div>                    

                          <div class="col-md-12">
                            <div class="form-group mb-3">
                              <label class="form-label" for="formValidationName">{{ __('adminstaticword.marks_division') }}  </label>
                              <input type="text" id="lable_marks_division" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.marks_division') }}" name="lable_marks_division" maxlength="32" />
                            </div>
                          </div>

                          <div class="col-md-12">
                            <div class="form-group mb-3">
                              <label class="form-label" for="formValidationName">{{ __('adminstaticword.total_marks') }}  </label>
                              <input type="number" id="lable_total_marks" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.total_marks') }}" name="lable_total_marks" maxlength="32" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
                            </div>
                          </div> 
                        </div>
                      </div>

                    </div>


                    
                    
                    <div class="col-md-6 col-xs-12">
                      <h6>{{ __('adminstaticword.Label_name') }}</h6>
                      <div class="form-group mb-3">
                        <textarea id="lebel_txt" rows="8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="lebel_txt"></textarea>
                      </div>
                    </div>
 


                  </div> 


                </div>
              </div>

              <div class="col-12">
                
                <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
                  Next
                </button>
                <button type="reset" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</button>
              </div>
            </form>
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
</script>
<script src='{{asset(theme."assets/page/offline_question_paper.js?v=".time())}}'></script>


@endsection  
