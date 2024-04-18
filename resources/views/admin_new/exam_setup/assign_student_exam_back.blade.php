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
      <h5 class="card-header">{{__('adminstaticword.Student')}}</h5>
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


              <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}">
              {{csrf_field()}}

                <div class="row">

                  <div class="col-12">

                    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">

                      <div class="col-md-2">

                        <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">

                          <option value="">Sort By</option>

                          <option value="id_desc">Relevance</option>

                          <option value="date_asc">Date (Old to Recent)</option>

                          <option value="date_desc">Date (Recent to Old)</option>

                        </select>

                      </div>

                   

                      <div class="float-end">
                      

                        <a href="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}" class="btn btn-warning waves-effect waves-light"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>&nbsp;
                        <button name="submit" value="delete" class="btn btn-danger waves-effect waves-light" ><i class="fa fa-fw fa-trash-o" aria-hidden="true"></i> {{ __('adminstaticword.Delete') }}</button>

                      </div>


                    </div>

                  </div>

                </div>



                <div class="card-datatable table-responsive">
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

              </form>

            </div>
            <div class="tab-pane fade" id="navs-justified-profile" role="tabpanel">

              <form id="exam_configuration_form" method="post" action="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}">
              {{csrf_field()}}

                <div class="row">

                  <div class="col-12">

                    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">

                      <div class="col-md-2">

                        <select id="sort_by_e" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">

                          <option value="">Sort By</option>

                          <option value="id_desc">Relevance</option>

                          <option value="date_asc">Date (Old to Recent)</option>

                          <option value="date_desc">Date (Recent to Old)</option>

                        </select>

                      </div>

                   

                      <div class="float-end">
                        <a href="{{route('exam_setup.assignStudentExam',$per_info->examination_id)}}" class="btn btn-warning waves-effect waves-light"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>&nbsp;

                        <button name="submit" value="submit" class="btn btn-primary waves-effect waves-light" ><i class="fa fa-plus" aria-hidden="true"></i> {{ __('adminstaticword.Assign') }}</button>
                      </div>


                    </div>

                </div>

                </div>

                <div class="card-datatable table-responsive">
                  <table class="datatables-ajax-2 table">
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
    ajaxUpdateStatusUrl = "";
    
</script>
<script src='{{asset(theme."assets/page/assign_student_exam.js")}}'></script>
@endsection  



  

