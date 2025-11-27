@section('title', 'Question Paper View')
@include('theme.head')



<style type="text/css">
.form-check-input, .form-check-label {
    cursor: pointer;
    display: flex;
}
</style>
@php $nagative_marks = $exam_settings->negative_marks; @endphp
<section class="exam-instruction pb-3" id="exam_panel" data-exam-type="snt" data-paused="n">
  <div class="bg-white">
    <div class="card">
      <div class="card-header bg-white">
        <div class="row">
          <div class="col-md-3">
            <div class="logo">
              @php
              $setting = App\Setting::first();
              @endphp
              <a href="{{ route('admin.index') }}">
              <img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
              </a>
            </div>
          </div>
          <div class="col-md-6 mt-2">
            <div class="exam-information text-center">
              <p>
                <strong class="text-uppercase">{{$exam_session['exam_name']}}</strong>
              </p>
            </div>
          </div>
          <div class="col-md-3 mt-3 mt-md-0 text-md-right text-sm-center">
            <div class="student-information">
              <p>
                @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && App\Helpers\ImageHelper::file_exists_check('profile_img/'.Auth::User()["user_img"]))
                  <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.Auth::User()["user_img"])}}" class="circle" alt="">
                @else
                    <img src="{{ asset('images/default/user.jpg')}}"  class="circle" alt="">
                @endif
                <span class="ml-2">{{Auth::user()->fname}} {{Auth::user()->lname}}</span>
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="card-body exam-card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="vertical-tabs paper-group">
              <ul class="nav nav-tabs mx-auto" role="tablist">
                @php
                    $hasGroupName = $examination_question_groups->contains(function ($group) {
                        return !is_null($group->group_name);
                    });
                    $firstActiveSet = false;
                @endphp
                @if($hasGroupName)
                  <li class="nav-item">
                    <a class="nav-link section-indicator" href="javascript:void(0)"><i class="fa fa-tag" aria-hidden="true"></i> {{ __('adminstaticword.Sections') }}</a>
                  </li>
                @endif
                @foreach($examination_question_groups as $group_key => $examination_question_group)
                    @if(!is_null($examination_question_group->group_name))
                    <li class="nav-item">
                        <a class="nav-link @if(!$firstActiveSet) active @php $firstActiveSet = true; @endphp @endif" data-toggle="tab" href="#subject-group-{{$examination_question_group->examination_configuration_details_id}}" data-subject-group="{{$examination_question_group->examination_configuration_details_id}}" role="tab" aria-controls="{{$examination_question_group->group_name}}">
                            {{$examination_question_group->group_name}}
                        </a>
                    </li>
                    @endif
                @endforeach
             {{--   <li class="nav-item">
                  <a class="nav-link" data-toggle="tab" href="#subject-group-9" data-subject-group="9" role="tab" aria-controls="Section 02">{{ __('adminstaticword.Section') }} 02</a>
                </li> !--}}               
              </ul>
              <div class="tab-content">
              @php $sequence_number = 1; @endphp
              @foreach($examination_question_groups as $group_key => $examination_question_group)            
                <div class="tab-pane  @if($group_key==0) active @endif" id="subject-group-{{$examination_question_group->examination_configuration_details_id}}" role="tabpanel">
                  <div class="sv-tab-panel">
                    <div class="question-wrapper">
                      <div class="exam-question-overview-section open">
                        <div class="overview-toggle-btn">
                          <i class="fa fa-chevron-right"></i>
                        </div>
                        <div class="card-header question-overview text-uppercase text-center">{{ __('frontstaticword.QuestionOverview') }}</div>
                        <div class="card-text">
                          <div class="exam_question_btn_container exam-question-all-btn single-paper">
                            <div class="exam-question-all-btn-desc mb-3">
                              <div class="row">
                                <div class="col-sm-6"><button type="button" class="btn btn-question-number-block-static btn-not-answered">0</button> {{ __('adminstaticword.Not') }} {{ __('frontstaticword.Marked') }}</div>
                                <div class="col-sm-6"><button type="button" class="btn btn-question-number-block-static btn-current">0</button> {{ __('frontstaticword.Currently_at') }}</div>
                              </div>
                              <div class="row">
                                <div class="col-sm-6 mt-3"><button type="button" class="btn btn-question-number-block-static btn-answered">0</button> {{ __('frontstaticword.Answered') }}</div>
                                <div class="col-sm-6 mt-3"><button type="button" class="btn btn-question-number-block-static btn-marked btn-not-answered">0</button> {{ __('frontstaticword.Marked') }}</div>
                              </div>
                              <div class="row">
                                <div class="col-sm-12 mt-3"><button type="button" class="btn btn-question-number-block-static btn-marked btn-answered">0</button> {{ __('frontstaticword.Marked') }} &amp; {{ __('frontstaticword.Answered') }}</div>
                              </div>
                            </div>
                          

                            @if($exam_settings->question_navigation=='y')
                            <div class="row question-navigation">
                              <div class="col-sm-12">
                              <p class="text-uppercase">{{ __('adminstaticword.Section') }}</p>
                              <h5 class="text-uppercase">{{$examination_question_group->group_name}}</h5>
                              </div>
                            </div>
                            <div class="row question-navigation">
                              @foreach($examination_question_group->examination_questions as $q_index => $question)
                              @php 
                                $current_question_number = $sequence_number + $q_index;
                              @endphp
                              <div class="col-sm-2">
                                <button type="button" data-question-btn-id="{{$current_question_number}}" class="btn btn-question-number-block @if($question->is_student_answered=='y') btn-answered @else btn-not-answered @endif @if(!empty($question->student_remark)) btn-marked @endif mb-2">{{$current_question_number}}</button>
                              </div>
                              @endforeach
                            </div>
                            @endif
                          </div>
                        </div>
                      </div>
                      <div class="exam-question-section">
                        @if(!is_null($examination_question_group->group_name))
                          <div class="card-header bg-white section-name">
                            <div class="pull-left">
                              <h5 class="text-uppercase">{{$examination_question_group->group_name}}</h5>
                            </div>
                            <div class="pull-right">
                            </div>
                            <div class="pull-right">
                            </div>
                            <div class="clearfix"></div>
                          </div>
                        @endif
                        @foreach($examination_question_group->examination_questions as $key => $question)
                        <div class="exam_question_container @if($question->is_student_answered=='y') qtn-answered @else qtn-not-answered @endif @if($sequence_number==1) active @endif @if(!empty($question->student_remark)) qtn-marked @endif" data-question-id="{{$sequence_number}}" data-question-type="{{$question->question_type_id}}" data-question-group="{{$examination_question_group->examination_configuration_details_id}}">

                          @php
                          //dd($question);
                          @endphp
                        @include('student_new.examination.exam_paper_question', [$question, $sequence_number, $nagative_marks])
                        </div>
                        @php $sequence_number++; @endphp
                        @endforeach
                      </div>
                    </div>

                  </div>

                </div>
              @endforeach
                
              </div>
                
            </div>

          </div>
        </div>
        <div class="exam-action-btn fixed-footer-button-group mt-3 bg-default">
          <div class="row">
            <div class="col-md-2 col-sm-12 text-md-left">
              <button type="button" class="btn btn-primary btn-question-action btn-prev-next mb-2 mr-1" id="prev"><i class="fa fa-chevron-left mr-2"></i> {{ __('frontstaticword.Previous') }}</button>
            </div>
            <div class="col-md-5 col-sm-12 text-md-center">
              <!-- <button type="button" class="btn btn-custom-primary btn-question-action mb-2 mr-1" id="mark_for_review"><i class="fa fa-pencil-square-o mr-1"></i> {{ __('frontstaticword.MarkForReview') }}</button>
              <button type="button" class="btn btn-custom-primary btn-question-action mb-2 mr-1" id="clear_answer"><i class="fa fa-eraser mr-1"></i> {{ __('frontstaticword.ClearResponse') }}</button> -->
            </div>
            <div class="col-md-2 col-sm-12 text-md-right">
              <button type="button" class="btn btn-primary btn-question-action btn-prev-next mb-2 mr-1" id="next">{{ __('frontstaticword.Next') }} <i class="fa fa-chevron-right ml-2"></i></button>
            </div>
            <div class="col-md-3 col-sm-12">
              <div class="row">
                <div class="col-md-2">
                  <!-- <button type="button" class="btn btn-custom-primary btn-question-action btn-instruction mb-2" id="instruction"><i class="fa fa-info-circle"></i></button> -->
                </div>
                <div class="col-md-5 px-2">
                    <a href="{{ $exam_session['route_exam'] }}" class="btn btn-custom-primary btn-block btn-question-action-2 mb-2" id="leave_exam" style="display: none;">
                        <i class="fa fa-sign-out fa-rotate-180 mr-1"></i> {{ __('frontstaticword.LeaveExam') }}
                    </a>
                </div>

                <div class="col-md-5 px-2">
                  <!-- <button type="button" class="btn btn-primary btn-block btn-save-finish btn-question-action-2 mb-2" id="save_finish"><i class="fa fa-check-circle-o mr-1"></i> {{ __('frontstaticword.SubmitExam') }}</button> -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modal -->
<div class="modal fade" id="MarkReviewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="exampleModalLabel">{{ __('frontstaticword.WriteYourReview') }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="message-text" class="col-form-label" id="review_question"></label>
          <textarea class="form-control mt-3" id="exam_question_review" name="exam_question_review" rows="6" placeholder="Write your review"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-question-action" data-dismiss="modal"><i class="fa fa-close mr-1"></i> {{ __('frontstaticword.close') }}</button>
        <button type="button" class="btn btn-primary btn-question-action btn-submit-review"><i class="fa fa-floppy-o mr-1"></i> {{ __('frontstaticword.SaveAndMarkReview') }}</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="InstructionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="exampleModalLabel">Instruction for Online Examination</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <section class="exam-instruction instruction-body pb-3">
          <div class="bg-white">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Please read the instruction carefully</h5>
                <div class="card-text">
                {{--  @include('front.exam_instruction_popup', compact('exam_session'))  !--}}
                </div>  
              </div>
            </div>
          </div>
        </section>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-question-action" data-dismiss="modal"><i class="fa fa-close mr-1"></i> {{ __('frontstaticword.close') }}</button>
      </div>
    </div>
  </div>
</div>

<div class="clearfix"></div>
@include('theme.scripts')
<script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>
<script src="{{ url('theme/assets/page/student/examination_result.js')}}"></script>