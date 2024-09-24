@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('terms_details.index')}}">{{__('adminstaticword.Terms')}} {{ __("adminstaticword.details") }}</a>
</li>
@endsection
@section('title', __('adminstaticword.Terms') . ' ' . __('adminstaticword.wise') . ' ' . __('adminstaticword.program') . ' ' . __('adminstaticword.details'))
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif


@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Terms')}}  {{ __("adminstaticword.wise") }}  {{ __("adminstaticword.program") }}  {{ __("adminstaticword.list") }}</h5>      
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <!-- <th></th> -->
          <th>{{ __('adminstaticword.program') }} {{ __('adminstaticword.name') }}</th>
          <th>{{ __('adminstaticword.Department') }}</th>
          <th>{{ __('adminstaticword.Course') }}</th>
        {{--  <th>Un {{ __('adminstaticword.allocated') }} {{ __('adminstaticword.Student') }}</th> !--}}
          
        </tr>
      </thead>
      <tbody>

        @foreach($programs_list as $key => $value)
        <tr>
          <td>{{$value->name}}</td>
          <td>{{$value->department}}</td>
          <td>
            <a href="{{ route('terms_details.course_view_by_program',[$value->university_program_id,$value->term_id]) }}" class="btn-info"><i class="ti ti-eye me-1"></i></a>
          </td>
          {{--<td>
            
          </td>!--}}
          


     
        </tr>
       @endforeach 
       
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var title = "{{ __('adminstaticword.Terms') . ' ' . __('adminstaticword.details') }}";
  var columns = [0,1];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection