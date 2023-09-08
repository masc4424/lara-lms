@extends(view_admin.'/layouts.master')
@section('parent_url', route('exam_setup'))
@section('parent_title', __('adminstaticword.Examination'))
@section('title', __('adminstaticword.Assign'))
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
      <h5 class="card-header">{{__('adminstaticword.Teacher')}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
    <!-- <h5 class="card-header">FormValidation</h5> -->
      <div class="card-body">



     
        <div class="nav-align-top nav-tabs-shadow mb-4">
          <ul class="nav nav-tabs nav-fill" role="tablist">
            <li class="nav-item">

              <button
                type="button"
                class="nav-link active"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-home"
                data-table="1"
                aria-controls="navs-justified-home"
                aria-selected="true">
                <i class="tf-icons ti ti-home ti-xs me-1"></i> {{ __('adminstaticword.Already') }} {{ __('adminstaticword.Assign')}}
              </button>
            </li>

            <li class="nav-item">
              <button
                type="button"
                class="nav-link"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-profile"
                data-table="2"
                aria-controls="navs-justified-profile"
                aria-selected="false">
                <i class="tf-icons ti ti-user ti-xs me-1"></i> {{ __('adminstaticword.New') }} {{ __('adminstaticword.Assign') }}
              </button>
            </li>
            
          </ul>
          <div class="tab-content">
            <div class="tab-pane fade show active" id="navs-justified-home" role="tabpanel">








              <div class="row">
                <div class="col-md-12 col-xl-12">
                  <div class="card shadow-none bg-transparent border border-primary mb-3">
                    <div class="card-body">
                      
                      <h5 class="card-title">How do you prefer to assign student to the teacher ? </h5>
                      

                   

                      <div class="demo-inline-spacing mb-3">
               
                        <div class="switch mb-3">
                          
                          <input type="radio" class="calculate_process" name="season" mata-student="{{$count_student}}" mata-teacher="{{count($teacher_info)}}"  value="Manually">
                          
                          <span class="switch-label">Manually</span>
                        </div>

                        <div class="switch mb-3">
                          
                          <input type="radio" class="calculate_process" name="season" mata-student="{{$count_student}}" mata-teacher="{{count($teacher_info)}}"  value="Automatic">
                          
                          <span class="switch-label">Automatic</span>
                        </div>
                      </div>

                  
                      <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignExamTeacherStudent',$per_info->examination_id)}}">
                      {{csrf_field()}}
                        <div class="table-responsive">
                      
                          

                          <table class="table">

                            <thead>
                              <tr>
                                
                                <th>Teacher Name</th>
                                <th>No. OF STUDENT</th>
                                <th>Action</th>
                              </tr>
                              

                            </thead>

                           
                            <tbody>
                              @foreach($teacher_info as $key=>$value)
                              <tr>
                                <td>{{$value->fname}} {{$value->lname}} : [{{$value->id}}] <br>
                                  <small>{{$value->email}}</small>
                                </td>
                          
                                <td><input type="text" name="assigned_teacher_student[{{$value->assign_exam_teacher_id}}]"  value="{{$value->student_count}}" class="assigned_student_amount"></td>
                                <td>
                                  <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                      <i class="ti ti-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                      <a class="dropdown-item" href="{{route('exam_setup.assignTeacherExamDetails',$value->assign_exam_teacher_id)}}"
                                        ><i class="ti ti-pencil me-1"></i> Edit</a
                                      >
                                      <a class="dropdown-item"  href="{{route('exam_setup.assignTeacherExamDelete',$value->assign_exam_teacher_id)}}"
                                        ><i class="ti ti-trash me-1"></i> Delete</a
                                      >
                                    </div>
                                  </div>
                                </td>
                              </tr>
                              @endforeach

                            
                                    
                            </tbody>
                          </table>





                            
                        </div>
                        <br>


                        <div class="float-end mb-3">

                        <a href="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}" class="btn btn-outline-primary waves-effect">{{ __('adminstaticword.Reset') }}</a>&nbsp;

                        <button  type="submit" name="submit" value="submit" class="btn btn-label-primary" title=""> {{ __('adminstaticword.Integrated') }} {{__('adminstaticword.Teacher')}}  & {{__('adminstaticword.Student')}}</button>


                        </div>
                      </form>
                    </div>

                    
                  </div>
                </div>
              </div>

  

            </div>





            <div class="tab-pane fade" id="navs-justified-profile" role="tabpanel">

               <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}">
                {{csrf_field()}}


                                <div class="row">

                  <div class="col-12">

                    <div class="d-flex  gap-2 mb-3">

                      <div class="col-md-2">

                        <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">

                          <option value="">Term</option>

                        </select>

                      </div>



                         <div class="col-md-2">

                        <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">

                          <option value="">Programme</option>

                        </select>

                      </div>


                         <div class="col-md-2">

                        <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">

                          <option value="">Course</option>

                        </select>

                      </div>


                         <div class="col-md-2">

                        <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">

                          <option value="">Section</option>

                        </select>

                      </div>



                    </div>

                  </div>

                </div>

                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
                    <thead>
                      <tr>
                        

                        <th><input type="checkbox" name=""></th>

                        <th>{{ __('adminstaticword.UserId') }}</th>
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Action') }}</th>

                      </tr>
                    </thead>
                  </table>
                </div>

                <div class="demo-inline-spacing mb-3 float-end">
                  <a href="{{route('exam_setup.assignTeacherExam',$per_info->examination_id)}}"  class="btn btn-outline-primary waves-effect">
                    Clear All
                  </a>
                  <button type="submit" name="submit" value="submit" class="btn btn-secondary waves-effect">Save Question</button>
                </div>


            </div>

            {{-- End Next tab !--}}





            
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

 
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Program')}}",

    ajaxUrl = "{!! $dt_ajax_url_new !!}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/assign_teacher_exam.js")}}'></script>

<script type="text/javascript">
  $('.calculate_process').on('change',function(){
  var calculate_process = $(this).val();
  $('.assigned_student_amount').val('');

  if(calculate_process == 'Automatic')
  {

    var student_count = Number($(this).attr('mata-student'));
    var teacher_count = Number($(this).attr('mata-teacher'));
    var remainder = student_count % teacher_count;
    var devided_val = parseInt(student_count / teacher_count);
    var lastRecode = devided_val + remainder;
    var ch = 0;
    $('.assigned_student_amount').each(function($i){
      if(ch == 0)
      {
        $(this).val(lastRecode);
      }
      else
      {
        $(this).val(devided_val);
      }
      
      $ch = 1;
    });


  }
  
  //console.log(calculate_process,',',student_count,',',teacher_count);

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

</script>
@endsection  



  

