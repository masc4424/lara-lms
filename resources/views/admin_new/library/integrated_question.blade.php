@extends(view_admin.'/layouts.master')
@section('parent_url', route('library'))
@section('parent_title', __('adminstaticword.Libraries'))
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
      <h5 class="card-header">{{__('adminstaticword.Question')}}</h5>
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


              <form id="exam_configuration_form" method="post" action="{{route('library.integrated-question',$per_info->library_id)}}">
              {{csrf_field()}}

        


                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
                    <thead>

              


                      <tr>
                        

                         <th><input type="checkbox" name=""></th>

                          <th>{{ __('adminstaticword.Question') }}</th>
                          <th>{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Type') }} </th>
                          <th>{{ __('adminstaticword.Action') }}</th>

                      </tr>
                    </thead>
                  </table>
                </div>

                <div class="demo-inline-spacing mb-3 float-end">


                <a href="" class="btn btn-outline-primary waves-effect"> {{ __('adminstaticword.Reset') }}</a>&nbsp;
                <button name="submit" value="delete" class="btn btn-label-danger" > {{ __('adminstaticword.remove') }}</button>


                </div>



              </form>

            </div>
            <div class="tab-pane fade {{$is_new != 'assing' ? 'show active' : ''}}" id="navs-justified-profile" role="tabpanel">

              

                <div class="row">

                  <div class="col-12">

                    <div class="d-flex  gap-2 mb-3">



                      <div class="col-md-2">

                        <select id="course" name="course" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
                          <option value="">Course</option>
                           @foreach($course_list as $key=>$value)

                            <option value="{{$value->id}}">{{$value->title}}</option>
                           @endforeach

                         
                        </select>

                      </div>




                    </div>

                  </div>

                </div>


                <form id="exam_configuration_form" method="post" action="{{route('library.integrated-question',$per_info->library_id)}}">
                {{csrf_field()}}

                  <div class="card-datatable table-responsive border">
                    <table class="datatables-ajax-2 table">
                      <thead>
                        <tr>
                          

                          <th><input type="checkbox" name=""></th>

                          <th>{{ __('adminstaticword.Question') }}</th>
                          <th>{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Type') }} </th>
                          <th>{{ __('adminstaticword.Action') }}</th>

                        </tr>
                      </thead>
                    </table>
                  </div>

                  <div class="demo-inline-spacing mb-3 float-end">
                    <a href=""  class="btn btn-outline-primary waves-effect">
                      Clear All
                    </a>
                    <button type="submit" name="submit" value="submit" class="btn btn-secondary waves-effect">Save Question</button>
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
var page = "{{__('adminstaticword.Program')}}",
    //ajaxUrl = "{{route('courseprogram.index')}}",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",
    is_new = "{!! $is_new !!}"
    ajaxUpdateStatusUrl = "";
    
</script>
<script src='{{asset(theme."assets/page/libraries_integrated_question.js")}}'></script>
<script type="text/javascript">


  

</script>
@endsection  



  

