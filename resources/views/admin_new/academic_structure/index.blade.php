@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Accounts'))
@section('body')

<style>
.accordion-button::before {
    flex-shrink: 0;
    width: var(--bs-accordion-btn-icon-width);
    height: var(--bs-accordion-btn-icon-width);
    content: "";
    margin-right:5px;
    background-image: var(--bs-accordion-btn-icon);
    background-repeat: no-repeat;
    background-size: var(--bs-accordion-btn-icon-width);
    transition: var(--bs-accordion-btn-icon-transition);
}
.accordion-button:not(.collapsed)::before {
    background-image: var(--bs-accordion-btn-active-icon);
    transform: var(--bs-accordion-btn-icon-transform);
}
.accordion-button::after {
  display:none
}
.accordion.accordion-without-arrow .accordion-button::before {
  background-image: none !important;
  width: 0px;
}
</style>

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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{$client_name}} ( {{ $total_group }} )</h5>

      @if(permissionCheck(['academic_structure_group_create','All Permission']))

      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('academic_structure.group.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Account') }}">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Account") }}
      </a>
      @endif

    </div>
  </div>
</div>

<div class="accordion" id="account0" data-group-id="{{--$row->id--}}" data-client-id="0" data-struct-id="0">
</div>

{{--<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('academic_structure.group.index')}}" data-page="{{__('adminstaticword.Account')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>--}}


@endsection

@section('scripts')
<!-- <script>
var page = $('.card-datatable').data('page'),
    ajaxUrl = $('.card-datatable').data('ajax-url');
var config_2 = {
  url: ajaxUrl,
  language: {
    searchPlaceholder: "Search "+page.toLowerCase()+" here",
  },
  columns: [
    {data: 'academic_group_id', width: '5%'},
    {data: 'name', name: 'name', width: '50%'},
    {data: 'is_active', name: 'is_active', width: '30%'},
    {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
  ],
  columnDefs: [
    {
      targets: 0,
      searchable: false,
      orderable: false,
      render: function (data, type, full, meta) {
        return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
      },
      checkboxes: {
        selectRow: true,
        selectAllRender: '<input type="checkbox" class="form-check-input">'
      }
    },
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
  order: [],
  select: {
      style: 'multi'
    }
};
</script> -->
<script>
 // $('.level-button').tooltip({title: "Add Sub-Account", placement: "top"});
</script>
<script src='{{asset(theme."assets/page/academic_structure.js?v=".time())}}'></script>
@endsection
