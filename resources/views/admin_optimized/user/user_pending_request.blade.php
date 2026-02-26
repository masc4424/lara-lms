@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Users") }}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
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
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<form class="form-send-onboarding-mail" id="form_send_onboarding_mail" action="{{route('user.send_onboarding_mail')}}" method="post">
  {{ csrf_field() }}
  <input type="hidden" name="user_type" value="{{$user_type}}"/>
  <input type="hidden" name="action" value="bulk"/>
  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
    <h5 class="card-header">{{ $title }}</h5>
    @if(permissionCheck(['send_onboarding_mail','All Permission'])) 
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        <button type="submit" class="btn btn-primary"><i class="ti ti-mail me-1"></i>Send Email</button>
      </div>
    @endif
  </div>
  <div class="row g-2 mb-2">
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="true"
            aria-controls="accordionTwo">
            {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
          </button>
        </h2>
        <div
          id="accordionTwo"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">   
              <div class="col-md-3 mb-2">
                <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
                  <option value="">Select Term</option>
                  @foreach($terms as $key=>$value)
                  <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                  @foreach($university_programs as $program)
                  <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Semester" style="width:100%">
                  <option value="">Select {{ __('adminstaticword.Semester') }}</option>
                </select>
              </div> 
            </div>
            <div class="justify-content-center mt-3 text-center">
              <a href="" class="btn btn-label-primary waves-effect">
                Reset
              </a>
              <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('adminstaticword.Search') }}</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-datatable table-responsive">
      <table class="datatables-ajax table display nowrap">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Email') }}</th>
            <th>{{ __('adminstaticword.Mobile') }}</th>
            <th>{{ __('adminstaticword.Verification') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</form>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
@endsection
@section('scripts')
<script>
$(document).ready(function() {
    var dt_ajax_table = '.datatables-ajax';
    var config = {
        url: "{{ route('user.user-pending-request',$user_type) }}",
        language: {
            searchPlaceholder: "Search users here",
        },
        columns: [
            { data: 'id', name: 'id', width: '5%', searchable: false, orderable: false },
            { data: 'full_name', name: 'full_name', width: '20%' },
            { data: 'email', name: 'email', width: '20%' },
            { data: 'mobile', name: 'mobile', width: '10%' },
            {data: 'verified', width: '10%', searchable: false},
        ],
        columnDefs: [
            
                {
                  targets: 0,
                  render: function (data, type, full, meta) {
                      return '<input type="checkbox" class="dt-checkboxes form-check-input" name="email[]" value="'+full.email+'">';
                  },
                  checkboxes: {
                      selectRow: false,
                      selectAllRender: '<input type="checkbox" class="form-check-input">'
                  }
                },
                {
                  targets: 4,
                  render: function (data, type, full, meta) {
                    var $status_number = full['verified'];
                    var $status = {
                      '1': { title: 'Done', class: ' bg-label-success' },
                      '0': { title: 'Pending', class: ' bg-label-warning' },
                    };
                    if (typeof $status[$status_number] === 'undefined') {
                      return data;
                    }
                    return (
                      '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
                    );
                  }
                },
        ],
        order: [],
        select: {
            style: 'multi'
        }
    };
    loadDT(dt_ajax_table,config);
    $('#user_type').change(function() {
      config.data = {
        user_type: $('#user_type').val(),
        datatable:true
      };
      loadDT(dt_ajax_table,config); 
    });
    loadSelect2();

    $(document).on('click', '#search', function() {
    config.data = {
      term_id : $('#term_id').val(),
      program_id : $('#program_id').val(),
      university_program_id : $('#university_program_id').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });
});
</script>
@endsection
