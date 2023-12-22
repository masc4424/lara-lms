@extends(view_admin.'/layouts.master')
@section('parent_url', route('academic_structure.group.index'))
@section('parent_title', __('adminstaticword.AcademicStructure'))
@section('title', $title)
@section('stylesheets')
<style>
.switch .switch-input:checked ~ .switch-toggle-slider::after {
    left: 3.15rem;
}
</style>
@endsection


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
  <div class="col-4">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header title">{{__('adminstaticword.AcademicStructure')}}</h5>
    </div>
  </div>
  <div class="col-8">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.levels')}}</h5>
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('academic_structure.level.create', $row->academic_group_id)}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Level') }}">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Level") }}
      </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-4">
    <form id="validation-form-2" class="g-3" method="post" action="{{route('academic_structure.group.update', $row->academic_group_id)}}">
      {{ csrf_field() }}
      <div class="card">
        <div class="card-body">
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="formValidationName"> {{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
              <input type="text" id="name" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.name') }}" name="name" disabled="disabled" value="{{$row->name}}" />
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="description" disabled="disabled">{{$row->description}}</textarea>
            </div>
          </div>
          <div class="col-md-12">
            <label class="switch">
              <input type="checkbox" class="switch-input" name="is_active" value="y" disabled="disabled" {{$row->is_active == 'y' ? 'checked' : ''}}>
              <span class="switch-label px-0">{{ __('adminstaticword.Status') }}</span>
              <span class="switch-toggle-slider mx-2 w-px-75">
                <span class="switch-on">Active</span>
                <span class="switch-off">Inactive</span>
              </span>
            </label>
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end edit-mode d-none" data-bs-toggle="modal" data-bs-target="#pricingModal">
          Save Changes
        </button>
        <button class="btn btn-primary mt-3 me-2 waves-effect float-end edit-btn" type="button">{{__('adminstaticword.Edit')}}</button>
      </div>
    </form>
  </div>
  <div class="col-8">
    <div class="card">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('academic_structure.level.index', $row->academic_group_id)}}" data-page="{{__('adminstaticword.Level')}}">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.Name') }}</th>
              <th>{{ __('adminstaticword.Code') }}</th>
              <th>{{ __('adminstaticword.Status') }}</th>
              <th class="text-center">{{ __('adminstaticword.Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
var page = $('.card-datatable').data('page'),
    ajaxUrl = $('.card-datatable').data('ajax-url');
var config_2 = {
  url: ajaxUrl,
  language: {
    searchPlaceholder: "Search "+page.toLowerCase()+" here",
  },
  columns: [
    {data: 'struct_name', name: 'struct_name', width: '55%'},
    {data: 'code', name: 'code', width: '15%'},
    {data: 'is_active', name: 'is_active', width: '15%'},
    {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
  ],
  columnDefs: [
    {
      targets: 2,
      render: function (data, type, full, meta) {
        var $status_number = full['is_active'];
        var $status = {
          'y': { title: 'Active', class: ' bg-label-success' },
          'n': { title: 'Inactive', class: ' bg-label-danger' },
        };
        if (typeof $status[$status_number] === 'undefined') {
          return data;
        }
        return (
          '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
        );
      }
    },
    { 
      targets: 3, 
      orderable:  false
    }
  ],
  order: []
};
</script>
<script src='{{asset(theme."assets/page/academic_structure.js?v=".time())}}'></script>
@endsection