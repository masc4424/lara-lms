@extends(view_admin.'/layouts.master')
@section('parent_url', route('exam_setup'))
@section('parent_title', __('adminstaticword.Examination'))
@section('title', __('adminstaticword.Student'))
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
      <h5 class="card-header">Teacher : {{$instruction_info->fname}} {{$instruction_info->lname}} ( {{$instruction_info->email}} )</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start  justify-content-start flex-md-row flex-column mt-2 mb-4">
      <a class="btn" href="{{route('exam_setup.assignTeacherExam',$primary_info->examination_id)}}"><i class="ti ti-arrow-left"></i></a>
      <h5 class="card-header m-lg-2 mb-2">Assign Student</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
    <!-- <h5 class="card-header">FormValidation</h5> -->
      <div class="card-body">



     
        <div class="nav-align-top  mb-4">
          <ul class="nav nav-tabs nav-fill" role="tablist">
            <li class="nav-item">

              <button
                type="button"
                class="nav-link {{$is_new == 'assing' ? 'active' : ''}}"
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
                class="nav-link {{$is_new != 'assing' ? 'active' : ''}}"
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
            <div class="tab-pane fade {{$is_new == 'assing' ? 'show active' : ''}}" id="navs-justified-home" role="tabpanel">


              <form id="exam_configuration_form1" method="post" action="{{route('exam_setup.assignTeacherExamDetails',$primary_info->assign_exam_teacher_id)}}">
              {{csrf_field()}}

        


                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
                    <thead>

              


                      <tr>
                        

                        <th><input type="checkbox" name=""></th>

               
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Mobile') }}</th>

                      </tr>
                    </thead>
                  </table>
                </div>

                <div class="demo-inline-spacing mb-3 float-end">


                <a href="" class="btn btn-outline-primary waves-effect"> {{ __('adminstaticword.Reset') }}</a>&nbsp;
                <button name="submit" type="submit" value="delete" class="btn btn-label-danger submit-btn" > {{ __('adminstaticword.remove') }}</button>


                </div>



              </form>

            </div>
            <div class="tab-pane fade {{$is_new != 'assing' ? 'show active' : ''}}" id="navs-justified-profile" role="tabpanel">

              

                <div class="row">

                  <div class="col-12">

                    <div class="d-flex  gap-2 mb-3">

                      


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


                <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignTeacherExamDetails',$primary_info->assign_exam_teacher_id)}}">
                {{csrf_field()}}

                  <div class="card-datatable table-responsive border">
                    <table class="datatables-ajax-2 table">
                      <thead>
                        <tr>
                          

                          <th><input type="checkbox" name=""></th>

                          <th>{{ __('adminstaticword.Name') }}</th>
                          <th>{{ __('adminstaticword.EmailId') }} </th>
                          <th>{{ __('adminstaticword.Mobile') }}</th>

                        </tr>
                      </thead>
                    </table>
                  </div>

                  <div class="demo-inline-spacing mb-3 float-end">
                    <a href=""  class="btn btn-outline-primary waves-effect">
                      Clear All
                    </a>
                    <button type="submit" name="submit" value="save" class="btn btn-secondary waves-effect">Save</button>
                  </div>
                </form>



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
var page = "{{__('adminstaticword.Semester')}}",
    //ajaxUrl = "{{route('courseprogram.index')}}",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",
    is_new = "{!! $is_new !!}"
    ajaxUpdateStatusUrl = "";
    
</script>
<script src='{{asset(theme."assets/page/view_teacher_student.js")}}'></script>
@endsection  



  

