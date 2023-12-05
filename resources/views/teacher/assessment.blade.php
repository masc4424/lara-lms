s@extends('admin.layouts.master')
@section('title', 'Assessment - Teacher')
@section('body')

<style type="text/css">
  .subjective-response{
    overflow-y: auto; max-height: 800px; overflow-x: hidden; padding-right: 20px;
  }

</style>

<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.Assessment') }} <i class="fa fa-snowflake-o" aria-hidden="true"></i> <small>{{$per_info->fname}}</small> 
        
    </h3>

    <ol class="breadcrumb">
      <li><i class="fa fa-home"></i><a href="{{Route('admin.index')}}"> {{ __('adminstaticword.Dashboard') }}</a></li>
    </ol>
  </section>
  <div class="box-body">
    @if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
  </div>
  @include('admin.message')    
</div>


<section class="content teacher-dashboard teacher-assessment">

  <div class="row">
    <div class="col-lg-3 col-xs-6">
      <!-- small box -->
      <div class="info-box">
        <span class="info-box-icon bg-aqua"><i class="ion ion-ios-contact"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Student Name</span>
          <span class="info-box-number">{{$per_info->fname}} {{$per_info->lname}}</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-xs-6">
      <!-- small box -->
      <div class="info-box">
        <span class="info-box-icon bg-aqua"><i class="ion ion-ios-book-outline"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Course</span>
          <span class="info-box-number">{{$per_info->course_title}}</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-xs-6">
      <!-- small box -->
      <div class="info-box">
        <span class="info-box-icon bg-aqua"><i class="ion ion-ios-list-outline"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Exam Name</span>
          <span class="info-box-number">{{$per_info->exam_name}}</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-xs-6">
      <!-- small box -->
      <div class="info-box">
        <span class="info-box-icon bg-aqua"><i class="ion ion-clipboard"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Total Marks</span>
          <span class="info-box-number">{{$total_value->ecd_total_marks}}</span>
        </div>
      </div>
    </div>
  </div>
	<!-- Main row -->

  <div class="row">
    <div class="col-md-6">
      <div class="box box-widget widget-user">
        <div class="box-body border-radius-3 bg-white">
          <div class="row">
            <div class="col-xs-4 border-right">
              <div class="description-block">
                <h5 class="description-header text-primary">Total Questions</h5>
                <span class="description-text">{{$total_value->ecd_max_attempt_question}}</span>
              </div>
            </div>
            <div class="col-xs-4 border-right">
              <div class="description-block">
                <h5 class="description-header text-danger">To Be Marked</h5>
                <span class="description-text">{{$markd_question ? ($total_value->ecd_max_attempt_question - $markd_question) : 'All'}}</span>
              </div>
            </div>
            <div class="col-xs-4">
              <div class="description-block">
                <h5 class="description-header text-success">Questions Marked</h5>
                <span class="description-text">{{$markd_question ? $markd_question : 'None'}}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="box box-widget widget-user">
        <div class="box-body border-radius-3 bg-white">
          <div class="row">
            <div class="col-xs-6 border-right">
              <div class="description-block">
                <h5 class="description-header text-primary">Total Marks Obtained</h5>
                <span class="description-text">{{$total_obtin_marks->total_obtin_marks}}</span>
              </div>
            </div>
            <div class="col-xs-6">
              <div class="description-block">
                @if($total_value->ecd_max_attempt_question != $markd_question)
                <span class="custom-badge text-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{$markd_question ? $markd_question : 'No questions marked'}}  </span>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-sm-12">
      <div class="box box-solid">
        <div class="box-body">
          <div class="vertical-tabs">
            <ul class="nav nav-tabs mb-2  text-center" role="tablist">
              <li class="nav-item {{$tab == 'student-response' ? 'active' : ''}}">
                <a class="nav-link"  href="{{Route('teacher.assessment',$per_info->assign_exam_teacher_student_id)}}?tab=student-response" role="tab" aria-controls="Alloted Papers">Student Response</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{$tab == 'view-files' ? 'active' : ''}}"  href="{{Route('teacher.assessment',$per_info->assign_exam_teacher_student_id)}}?tab=view-files" role="tab" aria-controls="Completed Papers">View Files</a>
              </li>
            </ul>
            <div class="tab-content">

              <div class="tab-pane {{$tab == 'student-response' ? 'active' : ''}}" id="student-response" role="tabpanel">
                <div class="sv-tab-panel">
                  <form action="{{route('teacher.assessment-store',$per_info->assign_exam_teacher_student_id) }}" method="POST" id="myForm" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="subjective-response">
                      

                      @foreach($question_info as $key=>$value)

                      <div class="scroll-sec">
                        <div class="row">
                          <div class="col-xs-6">
                            <div class="form-group">
                              <label>Question {{$key+1}} :</label>
                            </div>
                            <div class="form-group">
                              <label>
                                <p>{!! $value->question_txt !!}</p>
                                
                              </label>
                            </div>
                          </div>
                          <div class="col-xs-6">
                            <div class="form-group mb-5">
                              <div class="row">
                                <div class="col-md-10 col-xs-8">
                                  <label class="mt-6 pull-right">Marks</label>
                                </div>
                                <div class="col-md-2 col-xs-4">
                                  <input class="form-control bg-black text-center" type="text" name="weightage[{{$value->question_id}}]" value="{{$value->weightage}}" readonly>
                                </div>
                              </div>
                            </div>
                            <div class="form-group">
                              <div class="row">
                                <div class="col-md-10 col-xs-8">
                                  <label class="mt-6 pull-right">Enter Marks Scored</label>
                                </div>
                                <div class="col-md-2 col-xs-4">
                                  <input class="form-control text-center" type="text" name="scored[{{$value->question_id}}]" value="{{$value->marks}}">
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                         
                          <div class="col-xs-12">
                            <div class="form-group mb-5 pull-right">
                              <button type="button" class="btn btn-primary addFeedback">ADD A FEEDBACK</button>
                              <button type="button" class="btn btn-warning">VIEW RUBRIC</button>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-xs-12">
                            <div class="box box-primary subjective-answer">
                              <div class="box-body">
                                <p>{!! $value->desc_ans1 !!}</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      @endforeach
                    



                      <input type="hidden" name="action_type" id="action_type" value="">
                      
                    </div>

                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group text-center">
                          <button type="button" class="btn btn-warning"  id="save">Save Assessment</button>
                          <button type="button" class="btn btn-primary"  id="final" >Final Submit Assessment</button>
                        </div>
                      </div>
                    </div>
                  </form>

                </div>
              </div>



              <div class="tab-pane {{$tab == 'view-files' ? 'active' : ''}}" id="view-files" role="tabpanel">

                <form action="{{route('teacher.assessment-store',$per_info->assign_exam_teacher_student_id) }}" method="POST" id="myFormpdf" enctype="multipart/form-data">
                {{ csrf_field() }}

                  <div class="sv-tab-panel">
                    <div class="vertical-tabs subjective-question">
                      <ul class="nav nav-tabs mb-2  text-center" role="tablist">
                        @foreach($question_info as $key=>$value)
                        <li class="nav-item @if($key==0) active @endif">
                          <a class="nav-link" data-toggle="tab" href="#question{{$key}}" role="tab" aria-controls="Alloted Papers">Question- {{$key+1}}</a>
                        </li>
                        @endforeach
                      </ul>
                      <div class="tab-content">
                        @foreach($question_info as $key=>$value)
                        <div class="tab-pane @if($key==0) active @endif" id="question{{$key}}" role="tabpanel">
                          <div class="sv-tab-panel">
                            <div class="scroll-sec">
                              <div class="row">
                                <div class="col-xs-6">
                                  
                                  <div class="form-group">
                                    <label>
                                      <p>{!! $value->question_txt !!}</p>
                                      
                                    </label>
                                  </div>
                                </div>
                                <div class="col-xs-6">
                                  <div class="form-group mb-5">
                                    <div class="row">
                                      <div class="col-md-10 col-xs-8">
                                        <label class="mt-6 pull-right">Marks</label>
                                      </div>
                                      <div class="col-md-2 col-xs-4">
                                        <input class="form-control bg-black text-center" type="text" name="weightage[{{$value->question_id}}]" value="{{$value->weightage}}" readonly>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <div class="row">
                                      <div class="col-md-10 col-xs-8">
                                        <label class="mt-6 pull-right">Enter Marks Scored</label>
                                      </div>
                                      <div class="col-md-2 col-xs-4">
                                        <input class="form-control text-center" type="text" name="scored[{{$value->question_id}}]" value="{{$value->marks}}">
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>


                              <div class="row">
                               
                                <div class="col-xs-12">
                                  <div class="form-group mb-5 pull-right">
                                    <button type="button" class="btn btn-primary addFeedback">ADD A FEEDBACK</button>
                                    <button type="button" class="btn btn-warning">VIEW RUBRIC</button>
                                  </div>
                                </div>
                              </div>


                             
                            </div>
                          </div>
                        </div>
                        @endforeach

                        <div class="row">
                          <div class="col-xs-12">
                            <div class="box box-primary subjective-answer">
                              <div class="box-body">


                              <iframe
                                  src="{{AWS_PATH_SHOW}}/{{$per_info->all_question_one_file_upload}}#toolbar=0&navpanes=0&scrollbar=0"
                                  frameBorder="0"
                                  scrolling="auto"
                                  height="320px"
                                  width="100%"
                              ></iframe>
                              </div>
                            </div>
                          </div>
                        </div>

                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group text-center">

                          <input type="hidden" name="action_type" id="action_typepdf" value="">

                          <button type="button" class="btn btn-warning"  id="savepdf">Save Assessment</button>
                          <button type="button" class="btn btn-primary"  id="finalpdf" >Final Submit Assessment</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </form>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>



  <div class="modal fade" id="addFeedback" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <label class="modal-title" id="exampleModalLabel">Avik Basak's Feedback123</label>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-10">
              <label for="message-text" class="col-form-label" id="feedback_question">
                <p>Question 1</p>
                <p>Write an Essay on any one of the following topics mentioned below</p>
                <p style="line-height:10px">1. National Sport</p>
                <p style="line-height:10px">2. National Bird</p>
                <p style="line-height:10px">3. Politics</p>
                <p style="line-height:10px">4. Poverty across the World</p> 
              </label>
            </div>
            <div class="col-md-2">
              <div class="form-group">
              <a href="javascript:void(0);" class="hideQuestion">Hide Question</a>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label class="fs-14">Your Feedback</label>
                <textarea class="form-control mt-3" id="examAnswerFeedback" name="exam_answer_feedback" rows="6" placeholder="Write your feedback"></textarea>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-info btn-question-action" data-dismiss="modal"><i class="fa fa-close mr-1"></i> Close</button>
          <button type="button" class="btn btn-primary btn-question-action btn-submit-review"><i class="fa fa-floppy-o mr-1"></i> Save Feedback</button>
        </div>
      </div>
    </div>
  </div>



</section>
@endsection

@section('scripts')
<script>
  $(".addFeedback").on('click', function() {
    $("#addFeedback").modal();
    CKEDITOR.replace('examAnswerFeedback');
  })
  $(".hideQuestion").on('click', function() {
    $("#feedback_question").toggle();
    ($(this).text() === "Hide Question") ? $(this).text("Show Question") : $(this).text("Hide Question");
  });


  /*final submit*/
  $('#final').on('click',function(){
    $('#action_type').val('');

    Swal.fire({
      title: 'Warning!',text: 'Do you want to final submit?',icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
    }).then((result) => {        /* Read more about isConfirmed, isDenied below */        if (result.isConfirmed) { 
        $('#action_type').val('final');         
        $('form#myForm').submit();       
      }      
    })
  });

  $('#save').on('click',function(){

    $('#action_type').val('save');

    $('form#myForm').submit();

   
  });


  /*final submit PDF*/
  $('#finalpdf').on('click',function(){
    $('#action_typepdf').val('');

    Swal.fire({
      title: 'Warning!',text: 'Do you want to final submit?',icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
    }).then((result) => {        /* Read more about isConfirmed, isDenied below */        if (result.isConfirmed) { 
        $('#action_typepdf').val('final');         
        $('form#myFormpdf').submit();       
      }      
    })
  });

  $('#savepdf').on('click',function(){

    $('#action_typepdf').val('save');

    $('form#myFormpdf').submit();

   
  });
</script>
@endsection  