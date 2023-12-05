@extends(view_teacher.'/layouts.master')

@section('parent_title', __('adminstaticword.Assessment'))
@section('parent_url', __('#'))

@section('title', $per_info->fname .' '. $per_info->lname)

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
      <h5 class="card-header">{{ __('adminstaticword.Assessment') }}</h5>
     
    </div>
  </div>
</div>

<div class="row">
  <div class="row mb-3">

    <div class="col-md">
      <div class="card mb-3">
        <div class="row g-0">
          <div class="col-md-2">
          <div class="col-sm-5 text-sm-end mt-sm-0 mt-2">
            <span class="badge bg-label-success rounded-circle p-2">
              <i class="ti ti-user ti-lg"></i>
            </span>
          </div>
          </div>
          <div class="col-md-10">
            <div class="card-body">
              <h5 class="card-title">Student Name</h5>
              <p class="card-text">
               {{$per_info->fname}} {{$per_info->lname}}
              </p>
              
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md">
      <div class="card mb-3">
        <div class="row g-0">
          <div class="col-md-2">
          <div class="col-sm-5 text-sm-end mt-sm-0 mt-2">
            <span class="badge bg-label-success rounded-circle p-2">
              <i class="ti ti-book ti-lg"></i>
            </span>
          </div>
          </div>
          <div class="col-md-10">
            <div class="card-body">
              <h5 class="card-title">Course</h5>
              <p class="card-text">
               {{$per_info->course_title ? $per_info->course_title : '.'}}
              </p>
              
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md">
      <div class="card mb-3">
        <div class="row g-0">
          <div class="col-md-2">
          <div class="col-sm-5 text-sm-end mt-sm-0 mt-2">
            <span class="badge bg-label-success rounded-circle p-2">
              <i class="ti ti-clipboard-check ti-lg"></i>
            </span>
          </div>
          </div>
          <div class="col-md-10">
            <div class="card-body">
              <h5 class="card-title">Exam Name</h5>
              <p class="card-text">
               {{$per_info->exam_name }}
              </p>
              
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md">
      <div class="card mb-3">
        <div class="row g-0">
          <div class="col-md-2">
          <div class="col-sm-5 text-sm-end mt-sm-0 mt-2">
            <span class="badge bg-label-success rounded-circle p-2">
              <i class="ti ti-file-spreadsheet ti-lg"></i>

            </span>
          </div>
          </div>
          <div class="col-md-10">
            <div class="card-body">
              <h5 class="card-title">Total Marks</h5>
              <p class="card-text">
               {{$total_value->ecd_total_marks}}
              </p>
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="row">
    <div class="col-md-6">  

      <div class="card-group mb-5">
        <div class="card">
          
          <div class="card-body">
            <h7>Total Questions</h7>
            <p class="card-text">
              {{$total_value->ecd_max_attempt_question}}
            </p>
          </div>
         
        </div>

         <div class="card">
          
          <div class="card-body">
            <h7>To Be Marked</h7>
            <p class="card-text">
             {{$markd_question ? ($total_value->ecd_max_attempt_question - $markd_question) : 'All'}}
            </p>
          </div>
         
        </div>

         <div class="card">
          
          <div class="card-body">
            <h7 style="font-size: 12px;">Questions Marked</h7>
            <p class="card-text">
             {{$markd_question ? $markd_question : 'None'}}
            </p>
          </div>
         
        </div>
      </div>
    </div>

    <div class="col-md-6">  

      <div class="card-group mb-5">
        <div class="card">
          
          <div class="card-body">
            <h7>Total Marks Obtained</h7>
            <p class="card-text">
              {{$total_obtin_marks->total_obtin_marks}}
            </p>
          </div>
         
        </div>

         <div class="card">
          
          <div class="card-body">
           @if($total_value->ecd_max_attempt_question != $markd_question)
                <span class="custom-badge text-danger"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{$markd_question ? $markd_question : 'No questions marked'}}  </span>
                @endif
          </div>
         
        </div>

        
      </div>
    </div>
    
  </div>
</div>



<div class="col-xl-12">
  
  <div class="nav-align-top nav-tabs-shadow mb-4">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <button
          type="button"
          class="nav-link active"
          role="tab"
          data-bs-toggle="tab"
          data-bs-target="#navs-justified-home"
          aria-controls="navs-justified-home"
          aria-selected="true">
          <i class="tf-icons ti ti-pencil ti-xs me-1"></i> Student Response
          
        </button>
      </li>
      
      <li class="nav-item">
        <button
          type="button"
          class="nav-link"
          role="tab"
          data-bs-toggle="tab"
          data-bs-target="#navs-justified-messages"
          aria-controls="navs-justified-messages"
          aria-selected="false">
          <i class="tf-icons ti ti-file-spreadsheet ti-xs me-1"></i> View Files
        </button>
      </li>
    </ul>
    <div class="tab-content">



      <div class="tab-pane fade show active" id="navs-justified-home" role="tabpanel">

        <form action="{{route('teacher.assessment-store',$per_info->assign_exam_teacher_student_id) }}" method="POST" id="myForm" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="col-md-12 col-sm-12">
          <div class="card overflow-hidden mb-4" style="height: 400px">

            
            
              <div class="card-body vertical-example" id="vertical-example">
                @foreach($question_info as $key=>$value)
                  
                  <div class="col-xl-12 col-md-12 col-12 mb-md-0 mb-4">
                    <div
                      class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column m-sm-3 m-0">
                      <div class="mb-xl-0 mb-4">
                
                        <h4 class="fw-medium mb-2">Question {{$key+1}} :</h4>
                        <p class="mb-2">{!! $value->question_txt !!}</p>
                       
                      </div>
                      <div>
                        
                      <div class="d-flex mb-2 pt-1">

                        <span class="input-group-text">Marks</span>
                        <input type="text" aria-label="First name" class="form-control bg-gradient-light" type="text" name="weightage[{{$value->question_id}}]" value="{{$value->weightage}}" readonly>
                     
                      </div>

                      <div class="d-flex mb-2 pt-1">
                      
                        <span class="input-group-text">Enter Marks Scored</span>
                        <input type="text" aria-label="First name" class="form-control" type="text" name="scored[{{$value->question_id}}]" value="{{$value->marks}}">

                      </div>
                        
                      </div>
                    </div>
                  </div>


                  
                  <div class="col-xl-12 col-md-12 col-12 mb-md-0 mb-4">
                        
                    <div class="float-end demo-inline-spacing">
                      <button type="button" class="btn btn-primary waves-effect waves-light">ADD A FEEDBACK</button>
                      <button type="button" class="btn btn-warning waves-effect waves-light">VIEW RUBRIC</button>
                    </div>

                    <div class="clearfix"></div>
                    
                    <div class="overflow-hidden border mt-3 mb-12 px-3" style="height: 400px">
                      <p>{!! $value->desc_ans1 !!}</p>
                    </div>
                  </div>
                            


                  <hr class="my-0" />


                @endforeach  
              </div>

          </div>
        </div>

        <input type="hidden" name="action_type" id="action_type" value="">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group text-center">

      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('academic_structure.group.create')}}" data-title="">
        Save Assessment
      </a>

              <button type="button" class="btn btn-primary waves-effect waves-light form-open"  id="final" >Final Submit Assessment</button>
            </div>
          </div>
        </div>
      </form>

      </div>


      <div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.AcademicStructure')}}</h5>
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('academic_structure.group.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.AcademicStructure") }}
      </a>
    </div>
  </div>
</div>





           
      <div class="tab-pane fade" id="navs-justified-messages" role="tabpanel">
    
        <div class="col-md-12 col-sm-12">
          <div class="card overflow-hidden mb-4" style="height: 300px">
            <div class="card-body vertical-example" id="vertical-example1">


              <div class="row invoice-preview">
                <!-- Invoice -->
                <div class="col-xl-12 col-md-12 col-12 mb-md-0 mb-4">
                  <div class="card invoice-preview-card">
                  
                      <div
                        class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column m-sm-3 m-0">
                        <div class="mb-xl-0 mb-4">
                  
                          <h4 class="fw-medium mb-2">INVOICE #86423</h4>
                          <p class="mb-2">Office 149, 450 South Brand Brooklyn</p>
                          <p class="mb-2">San Diego County, CA 91905, USA</p>
                          <p class="mb-0">+1 (123) 456 7891, +44 (876) 543 2198</p>
                        </div>
                        <div>
                          <h4 class="fw-medium mb-2">INVOICE #86423</h4>
                          <div class="mb-2 pt-1">
                            <span>Date Issues:</span>
                            <span class="fw-medium">April 25, 2021</span>
                          </div>
                          <div class="pt-1">
                            <span>Date Due:</span>
                            <span class="fw-medium">May 25, 2021</span>
                          </div>
                        </div>
                      </div>
                    
                    <hr class="my-0" />
                   
                  </div>
                </div>
                
              </div>

            </div>
          </div>
        </div>
        
      </div>


      <div class="modal fade" id="backDropModal" data-id="academicStructureModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="validation-form" method="post" action="">
      {{ csrf_field() }}
      <div class="modal-header justify-content-center">
        <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      
      </div>
      <div class="modal-footer justify-content-center">
        <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
        <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">
          {{ __('adminstaticword.cancel') }}
        </button>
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

  var verticalExample = document.getElementById('vertical-example');
  if (verticalExample) {
    new PerfectScrollbar(verticalExample, {
      wheelPropagation: false
    });
  }

</script>

@endsection