@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{'Account Management'}}</a>
</li>
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{'Program'}}</a>
</li>
@endsection

@section('title', __('adminstaticword.ProgramOutcomes'))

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

<div class="chatify-d-flex chatify-justify-content-between chatify-align-items-center mb-2">
  <a href="{{route('universityprogram.index')}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.ProgramOutcomes')}} (PO) <br> <span class="form-label">{{$university_program_name->name}}</span>
      </h5>
      @if(permissionCheck(['po_create','All Permission']))
   {{--   <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('program.pso.pso_create',$university_program_id)}}"  data-bs-toggle="modal">
        <i class="ti ti-plus me-1"></i> PSO
      </a>  !--}}
      @endif



    </div>
  </div>
</div>
{{--
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="nav-align-top mb-4">
          <ul class="nav nav-tabs nav-fill me-0 ms-0" role="tablist">
            <li class="nav-item">
              <button
                type="button"
                class="nav-link"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-assigned-student"
                data-table="1"
                aria-controls="nav-assigned-student"
                aria-selected="true">
                Assigned POs (0)
              </button>
            </li>
            <li class="nav-item">
              <button
                type="button"
                class="nav-link"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-new-assign"
                data-table="2"
                aria-controls="nav-new-assign"
                aria-selected="false">
                Add new PO
              </button>
            </li>
          </ul>
          
          <div class="tab-content px-0">
              <form id="exam_configuration_form" method="post" action="">

                {{csrf_field()}}

                <input type="hidden" name="is_submit" value="delete">
                <div class="d-flex mb-2 gap-1">
                  <button type="button" class="btn btn-label-danger waves-effect waves-light w-px-150" data-bs-toggle="modal" data-bs-target="#removePOModal">
                    {{ __("adminstaticword.remove") }}
                  </button>
                  <input type="text" name="student_name" id="student_name" value="" placeholder="Search students here" class="form-control" maxlength="15">

                </div>
                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>PO Number</th>
                        <th>Details</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </form>
            </div>
            <div class="tab-pane fade" id="nav-new-assign" role="tabpanel">
             
              <form id="exam_configuration_form" method="post" action="">
                {{csrf_field()}}

                

                <div class="mt-2 mb-3 float-end">
                  <a href=""  class="btn btn-outline-primary waves-effect">
                    Clear All
                  </a>
                  <button type="submit" id="assignStudent" name="submit" value="submit" class="btn btn-secondary waves-effect" disabled>Assign</button>
                </div>
              </form>
            </div>
          </div>

          <div class="modal fade" id="removePOModal" tabindex="-1" aria-labelledby="removePOModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content text-center">
                <div class="modal-header">
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <p class="text-center fs-3 text-danger fw-bold">Remove PO</p>
                  <p>Are you sure you want to remove PO3 and PO6?</p>
                  <p>Removing them will also remove COs mapped in the courses assigned to {{$university_program_name}}.</p>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                  <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-dismiss="modal">No, Don't Remove</button>
                  <button type="button" class="btn btn-label-primary waves-effect" id="confirmRemove">Remove it</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
!--}}
<div class="container-xxl flex-grow-1 container-p-y">
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="nav-align-top mb-4">
          <ul class="nav nav-tabs nav-fill me-0 ms-0" role="tablist">
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'assing' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-assigned-student"
                data-table="1"
                aria-controls="nav-assigned-student"
                aria-selected="true">
                Assigned POs
              </button>
            </li>
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new != 'assing' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-new-assign"
                data-table="2"
                aria-controls="nav-new-assign"
                aria-selected="false">
                Add new PO
              </button>
            </li>
          </ul>
          <div class="tab-content px-0">
            <div class="tab-pane fade {{$is_new == 'assing' ? 'show active' : ''}}" id="nav-assigned-student" role="tabpanel">
              


              <form id="exam_configuration_form" method="post" action="{{route('program.pso.assignProgramOutcomes',$university_program_id)}}">

                {{csrf_field()}}

                <input type="hidden" name="is_submit" value="delete">
                <div class="d-flex justify-content-end mb-2">
                  @if(permissionCheck(['po_update','All Permission']))

                {{--    <button type="submit" name="submit" value="delete" class="btn btn-label-danger waves-effect waves-light float-end remove-student" disabled>
                      {{ __("adminstaticword.remove") }}
                    </button> !--}}
                  @endif
                </div>
                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Po') }} {{ __('adminstaticword.Number') }}</th>
                        <th>{{ __('adminstaticword.Details') }} </th>
                        <th>{{ __('adminstaticword.Status') }} </th>
                        <th>{{ __('adminstaticword.Action') }} </th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </form>
            </div>
            <div class="tab-pane fade {{$is_new != 'assing' ? 'show active' : ''}}" id="nav-new-assign" role="tabpanel">
              
              <form id="exam_configuration_form" method="post" action="{{route('program.pso.assignProgramOutcomes',$university_program_id)}}">
                {{csrf_field()}}

                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-2 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Po') }} {{ __('adminstaticword.Number') }}</th>
                        <th>{{ __('adminstaticword.Details') }} </th>
                      </tr>
                    </thead>
                  </table>
                </div>

                @if(permissionCheck(['po_update','All Permission']))

                  <div class="mt-2 mb-3 float-end">
                    <a href=""  class="btn btn-outline-primary waves-effect">
                      Clear All
                    </a>
                    <button type="submit" id="assignStudent" name="submit" value="submit" class="btn btn-secondary waves-effect" disabled>Assign</button>
                  </div>
                @endif
              </form>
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
<script src='{{asset(theme."assets/page/program_outcomes_new.js?v=".time())}}'></script>

<script>
var page = "PO & PSO",
    //ajaxUrl = "{{route('courseprogram.index')}}",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",
    university_program_id = "{!! $university_program_id !!}",
    is_new = "{!! $is_new !!}"
    ajaxUpdateStatusUrl = "";
    
</script>

@endsection