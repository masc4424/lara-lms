@section('title', 'Question Paper View')
@include('theme.head')



<style type="text/css">
.form-check-input, .form-check-label {
    cursor: pointer;
    display: flex;
}
</style>

<section class="exam-instruction pb-3" id="exam_panel">
  <div class="bg-white">
    <div class="card">
      <div class="card-header bg-white">
        <div class="row">
          <div class="col-md-3">
            <div class="logo">
              @php
              $setting = App\Setting::first();
              @endphp
              @if(Auth::user()->role=='admin')
              <a href="{{ route('exam_setup') }}">
              @else
              <a href="{{ route('myexams.show') }}">
              @endif
              <img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
              </a>
            </div>
          </div>
          <div class="col-md-6 mt-2">
            <div class="exam-information text-center">
              <p>
                <strong class="text-uppercase">Half Yearly Examination</strong>
              </p>
            </div>
          </div>
          <div class="col-md-3 mt-3 mt-md-0 text-md-right text-sm-center">
            <div class="student-information">
              <p>
                @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && @file_get_contents('images/user_img/'.Auth::user()['user_img']))
                  <img src="{{ url('/images/user_img/'.Auth::User()->user_img) }}" class="circle" alt="">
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
                <li class="nav-item">
                  <a class="nav-link section-indicator" href="javascript:void(0)"><i class="fa fa-tag" aria-hidden="true"></i> Sections</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link  active " data-toggle="tab" href="#subject-group-8" data-subject-group="8" role="tab" aria-controls="Section 01">Section 01</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-toggle="tab" href="#subject-group-9" data-subject-group="9" role="tab" aria-controls="Section 02">Section 02</a>
                </li>                
              </ul>
              <div class="tab-content">             
                <div class="tab-pane active" id="subject-group-8" role="tabpanel">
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
                                <div class="col-sm-6"><button type="button" class="btn btn-question-number-block-static btn-not-answered">17</button> Not Answered</div>
                                <div class="col-sm-6"><button type="button" class="btn btn-question-number-block-static btn-current">1</button> Currently at</div>
                              </div>
                              <div class="row">
                                <div class="col-sm-6 mt-3"><button type="button" class="btn btn-question-number-block-static btn-answered">0</button> Answered</div>
                                <div class="col-sm-6 mt-3"><button type="button" class="btn btn-question-number-block-static btn-marked btn-not-answered">0</button> Marked</div>
                              </div>
                              <div class="row">
                                <div class="col-sm-12 mt-3"><button type="button" class="btn btn-question-number-block-static btn-marked btn-answered">0</button> Marked &amp; Answered</div>
                              </div>
                            </div>
                            <div class="row question-navigation">
                              <div class="col-sm-12">
                                <p class="text-uppercase">Section</p>
                                <h5 class="text-uppercase">Section 01</h5>
                              </div>
                            </div>
                            <div class="row question-navigation">
                              <div class="col-sm-2">
                                <button type="button" data-question-btn-id="1" class="btn btn-question-number-block  btn-not-answered   mb-2  btn-current">1</button>
                              </div>
                              <div class="col-sm-2">
                                <button type="button" data-question-btn-id="2" class="btn btn-question-number-block  btn-not-answered   mb-2">2</button>
                              </div>
                             
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="exam-question-section">
                        <div class="card-header bg-white section-name">
                          <div class="pull-left">
                            <h5 class="text-uppercase">{{-- {{$examination_question_group->group_name}}   !--}} Section 01</h5>
                          </div>
                          <div class="pull-right">
                          {{--    <button type="button" class="btn btn-primary btn-save-section btn-question-action" data-section="">{{ __('frontstaticword.SubmitSection') }}</button>  !--}}
                          </div>
                          <div class="pull-right">
                        {{--    <p class="mr-3 mt-1">
                             
                              <span id="exam_timer_8">30:00</span>

                               mins </p>  !--}}
                          </div>
                          <div class="clearfix"></div>
                        </div>                        
                        @include('student_new.examination.exam_paper_question')
                        
                      </div>
                    </div>
                  </div>
                </div>
                <div class="tab-pane" id="subject-group-9" role="tabpanel">---------------Section 2---------------</div>
              </div>
            </div>     
          </div>
        </div>
        <div class="exam-action-btn fixed-footer-button-group mt-3 bg-default">
          <div class="row">
            <div class="col-md-2 col-sm-6 col-xs-6 text-md-left">
              <button type="button" class="btn btn-primary btn-question-action btn-prev-next mb-2 mr-1" id="prev"><i class="fa fa-chevron-left mr-2"></i> {{ __('frontstaticword.Previous') }}</button>
            </div>
          <div class="col-md-5 col-sm-12 text-md-center">
           {{--       <button type="button" class="btn btn-custom-primary btn-question-action mb-2 mr-1" id="mark_for_review"><i class="fa fa-pencil-square-o mr-1"></i> {{ __('frontstaticword.MarkForReview') }}</button>
              <button type="button" class="btn btn-custom-primary btn-question-action mb-2 mr-1" id="clear_answer"><i class="fa fa-eraser mr-1"></i> {{ __('frontstaticword.ClearResponse') }}</button>!--}}
            </div>  
            <div class="col-md-5 col-sm-6 col-xs-6 text-md-right">
              <button type="button" class="btn btn-primary btn-question-action btn-prev-next mb-2 mr-1" id="next">{{ __('frontstaticword.Next') }} <i class="fa fa-chevron-right ml-2"></i></button>
            </div>
          {{--  <div class="col-md-3 text-md-right ">
              <button type="button" class="btn btn-custom-primary btn-question-action btn-instruction mb-2 mr-1" id="instruction"><i class="fa fa-info-circle"></i></button>
             
              <button type="button" class="btn btn-primary btn-save-finish btn-question-action mb-2" id="save_finish"><i class="fa fa-check-circle-o mr-1"></i> {{ __('frontstaticword.SubmitExam') }}</button>
            </div> !--}}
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
<script src="{{ url('admin/bower_components/ckeditor/ckeditor.js')}}"></script>
<script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>
<script src="{{ url('student/js/view_exam_paper_common.js')}}"></script>
<script src="{{ url('student/js/view_exam_paper_sectional_timed.js')}}"></script>