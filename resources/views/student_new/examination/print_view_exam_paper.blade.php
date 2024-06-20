@section('title', 'Question Paper Print View')
@include('theme.head')



<style type="text/css">
.form-check-input, .form-check-label {
    cursor: pointer;
    display: flex;
}
</style>

<section class="exam-instruction1 pb-3" id="exam_panel1">
  <div class="bg-white">
    <div class="card">
      <div class="card-header bg-white">
        <div class="d-flex">
          <div class="col-md-3 text-md-left">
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
                <strong class="text-uppercase">{{ __('adminstaticword.HalfYearlyExamination') }}</strong>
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
              
              <div class="tab-content">



                <div class="tab-pane active" id="subject-group-8" role="tabpanel">
                  <div class="sv-tab-panel">
                    <div class="question-wrapper">
                     
                      <div class="exam-question-section1">
                        <div class="card-header bg-white section-name">
                          <div class="pull-left">
                            <h5 class="text-uppercase">{{-- {{$examination_question_group->group_name}}   !--}} {{ __('adminstaticword.Section') }} 01</h5>
                          </div>
                          <div class="pull-right">
                          {{--    <button type="button" class="btn btn-primary btn-save-section btn-question-action" data-section="">{{ __('frontstaticword.SubmitSection') }}</button>  !--}}
                          </div>
                          <div class="pull-right">
                        
                          </div>
                          <div class="clearfix"></div>
                        </div>


                        <div class="exam_question_container  qtn-not-answered active" data-question-id="1" data-question-type="1" data-question-group="8">
                          <div class="card-header bg-white question-number">
                            <div class="question_number pull-left">
                              <h5 class="question-heading text-uppercase">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.No') }}: 1</h5>
                              <div class="question"><p>{{ __('adminstaticword.agreement') }}</p></div>
                            </div>
                            <div class="pull-right">
                            {{ __('adminstaticword.Marks') }} <button type="button" class="btn btn-question-number-block btn-answered">+1</button>
                            </div>
                            <div class="clearfix"></div>
                          </div>
                          <div class="card-text">                            
                              <div class="row">
                                <div class="col-md-12">
                                  <h5 class="response-text text-uppercase mt-3">{{ __('adminstaticword.Response') }}</h5>
                                    <div class="answer-block">


                                      <div class="form-group mb-2 student-response">
                                        <div class="d-flex">
                                          <div class="form-check answer-option-block col-sm-8">
                                            <input type="radio" class="answer-option form-check-input" id="answer_option21" name="answer_option[2]" value="35">
                                            <label class="form-check-label" for="answer_option21"><b>{{ __('adminstaticword.a') }}</b> <span class="answer"><p>{{ __('adminstaticword.valid') }}</p></span></label>
                                          </div>
                                          <div class="col-sm-4 response-msg"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourResponse') }}</div>
                                        </div>
                                      </div>

                                      <div class="form-group mb-2">
                                        <div class="d-flex">
                                          <div class="form-check answer-option-block col-sm-8">
                                            <input type="radio" class="answer-option form-check-input" id="answer_option22" name="answer_option[2]" value="34">
                                            <label class="form-check-label" for="answer_option22"><b>{{ __('adminstaticword.b') }}</b> <span class="answer"><p>{{ __('adminstaticword.unlawful') }}</p></span></label>
                                          </div>
                                          <div class="col-sm-4 response-msg"></div>
                                        </div>
                                      </div>
                                      
                                      <div class="form-group mb-2 correct-answer">
                                        <div class="d-flex">
                                          <div class="form-check answer-option-block col-sm-8">
                                            <input type="radio" class="answer-option form-check-input" id="answer_option23" name="answer_option[2]" value="33">
                                            <label class="form-check-label" for="answer_option23"><b>{{ __('adminstaticword.c') }}</b> <span class="answer"><p>{{ __('adminstaticword.unlawfulpublicpolicy') }}</p></span></label>
                                          </div>
                                          <div class="col-sm-4 response-msg"><i class="fa fa-check-circle"></i> {{ __('adminstaticword.Correct') }} {{ __('adminstaticword.Answer') }}</div>
                                        </div>
                                      </div>


                                    </div>
                                </div>
                              </div>
                          </div>
                          <div class="question_review mt-2"></div>
                        </div>


                        <div class="exam_question_container  qtn-not-answered active" data-question-id="2" data-question-type="1" data-question-group="8">
                          <div class="card-header bg-white question-number">
                            <div class="question_number pull-left">
                              <h5 class="question-heading text-uppercase">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.No') }}: 2</h5>
                              <div class="question"><p>{{ __('adminstaticword.contractpay') }}</p></div>
                            </div>
                            <div class="pull-right">
                            {{ __('adminstaticword.Marks') }} <button type="button" class="btn btn-question-number-block btn-answered">+1</button>
                            </div>
                            <div class="clearfix"></div>
                          </div>
                          <div class="card-text">
                              <div class="row">
                                <div class="col-md-12">
                                  <h5 class="response-text text-uppercase mt-3">{{ __('adminstaticword.Response') }}</h5>
                                    <div class="answer-block">


                                      <div class="form-group mb-2">
                                        <div class="d-flex">
                                          <div class="form-check answer-option-block col-sm-8">
                                            <input type="radio" class="answer-option form-check-input" id="answer_option31" name="answer_option[3]" value="40">
                                            <label class="form-check-label" for="answer_option31"><b>{{ __('adminstaticword.a') }}</b> <span class="answer"><p>{{ __('adminstaticword.contractofguarantee') }}</p></span></label>
                                          </div>
                                        </div>
                                      </div>

                                      <div class="form-group mb-2 student-response">
                                        <div class="d-flex">
                                          <div class="form-check answer-option-block col-sm-8">
                                            <input type="radio" class="answer-option form-check-input" id="answer_option32" name="answer_option[3]" value="39">
                                            <label class="form-check-label" for="answer_option32"><b>{{ __('adminstaticword.b') }}</b> <span class="answer"><p>{{ __('adminstaticword.contingentcontract') }}</p></span></label>
                                          </div>
                                          <div class="col-sm-4 response-msg"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourResponse') }}</div>
                                        </div>
                                      </div>

                                      <div class="form-group mb-2">
                                        <div class="d-flex">
                                          <div class="form-check answer-option-block col-sm-8">
                                            <input type="radio" class="answer-option form-check-input" id="answer_option33" name="answer_option[3]" value="38">
                                            <label class="form-check-label" for="answer_option33"><b>{{ __('adminstaticword.c') }}</b> <span class="answer"><p>{{ __('adminstaticword.wageringagreement') }}</p></span></label>
                                          </div>
                                        </div>
                                      </div>

                                      <div class="form-group mb-2 correct-answer">
                                        <div class="d-flex">
                                          <div class="form-check answer-option-block col-sm-8">
                                            <input type="radio" class="answer-option form-check-input" id="answer_option34" name="answer_option[3]" value="37">
                                            <label class="form-check-label" for="answer_option34"><b>{{ __('adminstaticword.d') }}</b> <span class="answer"><p>{{ __('adminstaticword.void') }}</p></span></label>
                                          </div>
                                          <div class="col-sm-4 response-msg"><i class="fa fa-check-circle"></i> {{ __('adminstaticword.Correct') }} {{ __('adminstaticword.Answer') }}</div>
                                        </div>
                                      </div>

                                      <div class="form-group mb-2">
                                        <div class="d-flex">
                                          <div class="form-check answer-option-block col-sm-8">
                                            <input type="radio" class="answer-option form-check-input" id="answer_option35" name="answer_option[3]" value="36">
                                            <label class="form-check-label" for="answer_option35"><b>{{ __('adminstaticword.e') }}</b> <span class="answer"><p>{{ __('adminstaticword.wageringagreement') }}</p></span></label>
                                          </div>
                                        </div>
                                      </div>



                                    </div>
                                </div>
                              </div>
                          </div>
                          <div class="question_review mt-2"></div>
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
</section>



<div class="clearfix"></div>


 <script type="text/javascript">
      window.onload = function() { window.print(); }
 </script>