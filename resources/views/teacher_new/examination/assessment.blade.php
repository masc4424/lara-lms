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

<div class="row g-3">
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
          <div>
            <h5 class="mb-2 text-uppercase">Student Name</h5>
            <p class="mb-0 fw-medium">{{$per_info->fname}} {{$per_info->lname}}</p>
          </div>
          <span class="avatar">
            <span class="avatar-initial bg-label-primary rounded-pill">
              <i class="ti-md ti ti-users text-body"></i>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
          <div>
            <h5 class="mb-2 text-uppercase">Course</h5>
            <p class="mb-0 fw-medium">{{$per_info->course_title ? $per_info->course_title : 'All'}}</p>
          </div>
          <span class="avatar">
            <span class="avatar-initial bg-label-primary rounded-pill">
              <i class="ti-md ti ti-book text-body"></i>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
          <div>
            <h5 class="mb-2 text-uppercase">Exam Name</h5>
            <p class="mb-0 fw-medium">{{$per_info->exam_name }}</p>
          </div>
          <span class="avatar">
            <span class="avatar-initial bg-label-primary rounded-pill">
              <i class="ti-md ti ti-clipboard-check text-body"></i>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
          <div>
            <h5 class="mb-2 text-uppercase">Total Marks</h5>
            <p class="mb-0 fw-medium">{{$total_value->ecd_total_marks ? $total_value->ecd_total_marks : 'Not given'}}</p>
          </div>
          <span class="avatar">
            <span class="avatar-initial bg-label-primary rounded-pill">
              <i class="ti-md ti ti-file-spreadsheet text-body"></i>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>  
</div>

<div class="row g-3">
  <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
    <div class="card mt-2 mb-4">
      <div class="card-widget-separator-wrapper">
        <div class="card-body card-widget-separator">
          <div class="row gy-4 gy-sm-1">
            <div class="col-sm-12 col-lg-4">
              <div class="d-flex justify-content-between align-items-start card-widget-2 border-end pb-3 pb-sm-0">
                <div>
                  <h6 class="mb-2 text-uppercase text-primary">Total Questions</h6>
                  <p class="mb-0 fw-medium">{{$total_value->ecd_max_attempt_question}}</p>
                </div>
              </div>
              <hr class="d-none d-sm-block d-lg-none">
            </div>
            <div class="col-sm-12 col-lg-4">
              <div class="d-flex justify-content-between align-items-start border-end pb-3 pb-sm-0 card-widget-2">
                <div>
                  <h6 class="mb-2 text-uppercase text-danger">To be Marked</h6>
                  <p class="mb-0 fw-medium">{{$markd_question ? ($total_value->ecd_max_attempt_question - $markd_question) : 'All'}}</p>
                </div>
              </div>
              <hr class="d-none d-sm-block d-lg-none">
            </div>
            <div class="col-sm-12 col-lg-4">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h6 class="mb-2 text-uppercase text-success">Questions Marked</h6>
                  <p class="mb-0 fw-medium">{{$markd_question ? $markd_question : 'None'}}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
    <div class="card mt-2 mb-4">
      <div class="card-widget-separator-wrapper">
        <div class="card-body card-widget-separator">
          <div class="row gy-4 gy-sm-1">
            <div class="col-sm-12 col-lg-6">
              <div class="d-flex justify-content-between align-items-start pb-3 pb-sm-0 card-widget-2">
                <div>
                  <h6 class="mb-2 text-uppercase">Total Marks Obtained</h6>
                  <p class="mb-0 fw-medium">{{$total_obtin_marks->total_obtin_marks}}</p>
                </div>
              </div>
              <hr class="d-none d-sm-block d-lg-none">
            </div>
            <div class="col-sm-12 col-lg-6">
              <div class="d-flex justify-content-md-end align-items-start">
                <div>
                  @if($total_value->ecd_max_attempt_question != $markd_question)
                  <h4 class="m-0 badge bg-label-danger fs-6 rounded-pill"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{$markd_question ? $markd_question : 'No questions marked'}}</h4>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="col-xl-12">
  <div class="nav-align-top mb-4">
    <ul class="nav nav-pills nav-fill mb-2" role="tablist">
      <li class="nav-item">
        <button
          type="button"
          class="nav-link text-uppercase active"
          role="tab"
          data-bs-toggle="tab"
          data-bs-target="#navs-justified-home"
          aria-controls="navs-justified-home"
          aria-selected="true">
          Student Response
        </button>
      </li>
      
      <li class="nav-item">
        <button
          type="button"
          class="nav-link text-uppercase"
          role="tab"
          data-bs-toggle="tab"
          data-bs-target="#navs-justified-messages"
          aria-controls="navs-justified-messages"
          aria-selected="false">
          View Files
        </button>
      </li>
    </ul>
    <div class="tab-content px-0">
      <div class="tab-pane fade show active" id="navs-justified-home" role="tabpanel">
        <form action="{{route('teacher.assessment-store',$per_info->assign_exam_teacher_student_id) }}" method="POST" id="myForm" enctype="multipart/form-data">
        {{ csrf_field() }}
          <div class="col-md-12 col-sm-12">
            <div class="card overflow-hidden mb-4 shadow-none" style="height: 400px">
              <div class="card-body vertical-example" id="vertical-example">
                @foreach($question_info as $key=>$value)
                  <div class="col-xl-12 col-md-12 col-12 mb-md-0 mb-4">
                    <div class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column m-0">
                      <div class="mb-xl-0 mb-4">
                        <h4 class="fw-medium mb-2">Question {{$key+1}} :</h4>
                        <p class="mb-2">{!! $value->question_txt !!}</p>
                      </div>
                      <div>
                        <div class="input-group">
                          <span class="input-group-text" id="basic-addon11">Marks</span>
                          <input type="text" aria-label="First name" class="form-control bg-gradient-light" type="text" name="weightage[{{$value->question_id}}]" value="{{$value->weightage}}" readonly>
                        </div>
                        <div class="input-group mt-2">
                          <span class="input-group-text" id="basic-addon11">Enter Marks Scored</span>
                          <input type="text" aria-label="First name" class="form-control" type="text" name="scored[{{$value->question_id}}]" value="{{$value->marks}}">
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-xl-12 col-md-12 col-12 mt-3 mb-4">   
                    <div class="float-end">
                      <button type="button" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('teacher.add_feedback',[$per_info->assign_exam_teacher_student_id,$value->question_id])}}" data-title="{!! $value->question_txt !!}">ADD A FEEDBACK</button>
                      <button type="button" class="btn btn-warning waves-effect waves-light">VIEW RUBRIC</button>
                    </div>
                    <div class="clearfix"></div>
                    <div class="overflow-hidden border mt-3 px-3" style="height: 400px">
                      <p>{!! $value->desc_ans1 !!}</p>
                    </div>
                  </div>
                @endforeach  
              </div>

            </div>
          </div>

          <input type="hidden" name="action_type" id="action_type" value="">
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
      <div class="tab-pane fade" id="navs-justified-messages" role="tabpanel">
        <form action="{{route('teacher.assessment-store',$per_info->assign_exam_teacher_student_id) }}" method="POST" id="myFormpdf" enctype="multipart/form-data">
          {{ csrf_field() }}
          <div class="row">
            <div class="col-xl-12">
              <div class="card overflow-hidden mb-4 shadow-none">
                <div class="card-body">
                  <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3" role="tablist">
                      @foreach($question_info as $key=>$value)
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link {{$key == 0 ? 'active':''}}"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#Question_{{$key+1}}"
                          aria-controls="navs-pills-top-home"
                          aria-selected="true">
                          Question {{$key+1}} :
                        </button>
                      </li>
                      @endforeach
                    
                    </ul>
                    <div class="tab-content px-0 shadow-none">
                      @foreach($question_info as $key=>$value)
                      <div class="tab-pane fade show {{$key == 0 ? 'active':''}}" id="Question_{{$key+1}}" role="tabpanel">
                        <div class="col-xl-12 col-md-12 col-12 mb-md-0 mb-4">
                          <div class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column m-0">
                            <div class="mb-xl-0 mb-4">
                              <h4 class="fw-medium mb-2">Question {{$key+1}} :</h4>
                              <p class="mb-2">{!! $value->question_txt !!}</p>
                            </div>
                            <div>
                              <div class="input-group">
                                <span class="input-group-text" id="basic-addon11">Marks</span>
                                <input type="text" aria-label="First name" class="form-control bg-gradient-light" type="text" name="weightage[{{$value->question_id}}]" value="{{$value->weightage}}" readonly>
                              </div>
                              <div class="input-group mt-2">
                                <span class="input-group-text" id="basic-addon11">Enter Marks Scored</span>
                                <input type="text" aria-label="First name" class="form-control" type="text" name="scored[{{$value->question_id}}]" value="{{$value->marks}}">
                              </div>                              
                            </div>
                          </div>
                        </div>

                        <div class="col-xl-12 col-md-12 col-12 mt-3 mb-4">    
                          <div class="float-end">
                            <button type="button" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('teacher.add_feedback',[$per_info->assign_exam_teacher_student_id,$value->question_id])}}" data-title="{!! $value->question_txt !!}">ADD A FEEDBACK</button>
                            <button type="button" class="btn btn-warning waves-effect waves-light">VIEW RUBRIC</button>
                          </div>
                          <div class="clearfix"></div>
                        </div>
                      </div>
                      @endforeach
                      <div class="border p-2">
                      <iframe
                      src="{{AWS_PATH_SHOW}}/{{$per_info->all_question_one_file_upload}}#toolbar=0&navpanes=0&scrollbar=0"
                      frameBorder="0"
                      scrolling="auto"
                      height="320px"
                      width="100%"> 
                      </iframe>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <input type="hidden" name="action_type" id="action_type" value="">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group text-center">
                <input type="hidden" name="action_type" id="action_typepdf" value="">
                <button type="button" class="btn btn-warning"   id="savepdf">Save Assessment</button>
                <button type="button" class="btn btn-primary"  id="finalpdf" >Final Submit Assessment</button>
              </div>
            </div>
          </div>
        </form>






              
        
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





         




@endsection

@section('scripts')


<script>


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



  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="academicStructureModal"] .modal-title').html(title);
        $('.modal[data-id="academicStructureModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="academicStructureModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="academicStructureModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="academicStructureModal"]').modal('hide');
        } else {
          $('.modal[data-id="academicStructureModal"] form').attr('action',data.action)
          $('.modal[data-id="academicStructureModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="academicStructureModal"] .modal-body').html(data.html);
          $('.modal[data-id="academicStructureModal"]').modal('show');
          loadModalSelect2();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  var verticalExample = document.getElementById('vertical-example');
  if (verticalExample) {
    new PerfectScrollbar(verticalExample, {
      wheelPropagation: false
    });
  }

</script>

@endsection