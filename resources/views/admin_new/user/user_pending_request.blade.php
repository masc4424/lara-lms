@extends(view_admin.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">{{ __("adminstaticword.Users") }}</a>
</li>
@endsection

@section('title', $title)

@section('body')
<div class="col-md-3 mb-4">
  <select id="user_type" name="user_type" class="form-select select2" data-allow-clear="true" data-placeholder="User Type">
    <option value="">User Type</option>
    @foreach($userTypes as $type)
      <option value="{{ strtolower($type) }}">{{ $type }}</option>
    @endforeach
  </select>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table display nowrap">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>User Type</th>
          <th>{{ __('adminstaticword.Email') }}</th>
          <th>{{ __('adminstaticword.Mobile') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    var dt_ajax_table = '.datatables-ajax';

    var config = {
        ajax: {
            url: "{{ route('user.user-pending-request') }}",
            data: function(d) {
                d.user_type = $('#user_type').val(); // Send user_type parameter
            },
            type: 'GET',
        },
        language: {
            searchPlaceholder: "Search users here",
        },
        columns: [
            { data: 'id', name: 'id', width: '5%', searchable: false, orderable: false },
            { data: 'full_name', name: 'full_name', width: '20%' },
            { data: 'user_type', name: 'user_type', width: '20%' },
            { data: 'email', name: 'email', width: '20%' },
            { data: 'mobile', name: 'mobile', width: '10%' },
            { data: 'action', width: '10%', orderable: false, searchable: false, className: "text-center" }
        ],
        columnDefs: [
            {
                targets: 0,
                render: function (data, type, full, meta) {
                    return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
                },
                checkboxes: {
                    selectRow: false,
                    selectAllRender: '<input type="checkbox" class="form-check-input">'
                }
            }
        ],
        order: [],
        select: {
            style: 'multi'
        }
    };

    var table = $(dt_ajax_table).DataTable(config);

    $('#user_type').change(function() {
        table.ajax.reload(); // Reload the DataTable based on the selected user_type
    });

    loadSelect2();
});
</script>
@endsection
