@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('library')}}">{{  __('adminstaticword.Libraries') }}</a>
</li>
@endsection
{{-- @section('parent_url', route('library'))
@section('parent_title', __('adminstaticword.Libraries')) --}}
@section('title',$per_info->name)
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
    <div class="card">
    <!-- <h5 class="card-header">FormValidation</h5> -->
      <div class="card-body">



     
        <div class="nav-align-top  mb-4">
          <ul class="nav nav-tabs nav-fill me-0 ms-0" role="tablist">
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
                Assigned Questions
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
                Select new questions
              </button>
            </li>
            
          </ul>
          <div class="tab-content px-0">
            <div class="tab-pane fade {{$is_new == 'assing' ? 'show active' : ''}}" id="navs-justified-home" role="tabpanel">
              <form class="submit-no-disable" id="exam_configuration_form" method="post" action="{{route('library.integrated-question',$per_info->library_id)}}">
                {{csrf_field()}}
                <div class="d-flex justify-content-end mb-2">
                  <button type="submit" name="submit" value="delete" class="btn btn-label-danger waves-effect waves-light float-end remove-student" disabled>
                    {{ __("adminstaticword.remove") }} {{ __("adminstaticword.Question") }}
                  </button>
                </div>
                <div class="card-datatable card-datatable-1 table-responsive border" data-ajax-url="{{route('library.integrated-question-ajax',[$library_id,'assing'])}}" data-page="{{__('adminstaticword.Question')}}">
                  <table class="datatables-ajax-1 table">
                    <thead>
                      <tr>
                         <th></th>
                          <th>{{ __('adminstaticword.Question') }}</th>
                          <th>{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Type') }} </th>
                          <th>{{ __('adminstaticword.Action') }}</th>
                      </tr>
                    </thead>
                  </table>
                </div>



              </form>

            </div>
            <div class="tab-pane fade {{$is_new != 'assing' ? 'show active' : ''}}" id="navs-justified-profile" role="tabpanel">

              

                <div class="row">

                  <div class="col-12">

                    <div class="d-flex  gap-2 mb-3">



                      <div class="col-md-4">

                        <select id="course" name="course" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Course" style="width:100%">
                          <option value="">Course</option>
                           @foreach($course_list as $key=>$value)

                            <option value="{{$value->mst_courses_id}}">{{$value->title}}</option>
                           @endforeach

                         
                        </select>

                      </div>

                      <div class="col-md-4">

                        <select id="question_type_id" name="question_type_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Question Type" style="width:100%">
                          <option value="">Question Type</option>
                           @foreach($question_type_option as $key=>$value)
                            <option value="{{$value->type_id}}">{{$value->name}}</option>
                           @endforeach

                         
                        </select>

                      </div>



                    </div>

                  </div>

                </div>


                <form id="exam_configuration_form" method="post" action="{{route('library.integrated-question',$per_info->library_id)}}">
                {{csrf_field()}}

                  <div class="card-datatable card-datatable-2 table-responsive border" data-ajax-url="{{route('library.integrated-question-ajax',[$library_id,'new'])}}" data-page="{{__('adminstaticword.Question')}}">
                    <table class="datatables-ajax-2 table">
                      <thead>
                        <tr>
                          

                          <th></th>

                          <th>{{ __('adminstaticword.Question') }}</th>
                          <th>{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Type') }} </th>
                          <th>{{ __('adminstaticword.Action') }}</th>

                        </tr>
                      </thead>
                    </table>
                  </div>

                  <div class="mt-3 mb-3 float-end">
                    <a href=""  class="btn btn-outline-primary waves-effect">
                      Clear All
                    </a>
                    <button type="submit" name="submit" value="submit" class="btn btn-secondary waves-effect" disabled>Save Question</button>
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
  var is_new = "{!! $is_new !!}";
</script>
<script src='{{asset(theme."assets/page/libraries_integrated_question.js?v=".time())}}'></script>
@endsection  



  

