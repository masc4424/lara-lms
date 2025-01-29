@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Users") }}</a>
</li>
@endsection
@section('title', 'Datatable')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css")}}' />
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
<div class="accordion mt-3" id="accordionExample">
  <div class="card accordion-item active">
    <h2 class="accordion-header" id="headingOne">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="true" aria-controls="accordionOne">
        Datatable 1
      </button>
    </h2>

    <div id="accordionOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="card-datatable table-responsive">
          <table class="datatables-one table display nowrap">
            <thead>
              <tr>
                @foreach($table_header as $th)
                <th>{{ $th }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody>
              @foreach($table_body1 as $tb)
              <tr>
                <td>{{$tb['id']}}</td>
                <td>{{$tb['name']}}</td>
                <td>{{$tb['email']}}</td>
                <td>{{$tb['mobile']}}</td>
                <td>{{$tb['status']}}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="card accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="false" aria-controls="accordionTwo">
        Datatable 2
      </button>
    </h2>
    <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="card-datatable table-responsive">
          <table class="datatables-two table display nowrap">
            <thead>
              <tr>
                @foreach($table_header as $th)
                <th>{{ $th }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody>
              @foreach($table_body2 as $tb)
              <tr>
                <td>{{$tb['id']}}</td>
                <td>{{$tb['name']}}</td>
                <td>{{$tb['email']}}</td>
                <td>{{$tb['mobile']}}</td>
                <td>{{$tb['status']}}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  $(function () {
  var columns = @json(range(0, count($table_header) - 1));
  $('.datatables-one').DataTable({
    order: [[1, 'desc']],
    dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6">>',
    displayLength: 100,
    lengthMenu: [10, 25, 50, 75, 100, 200],
    lengthChange:true,
    language: {
      searchPlaceholder: "Search here",
    },
    buttons: [
      {
        extend: 'collection',
        className: 'btn btn-label-primary dropdown-toggle',
        text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
        buttons: [
          {
            extend: 'csv',
            text: '<i class="ti ti-file-text me-1" ></i>Csv',
            className: 'dropdown-item',
            exportOptions: {
              columns: columns,
              // prevent avatar to be display
              format: {
                body: function (inner, coldex, rowdex) {
                  if (inner.length <= 0) return inner;
                  var el = $.parseHTML(inner);
                  var result = '';
                  $.each(el, function (index, item) {
                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                      //result = result + item.lastChild.firstChild.textContent;
                      result = result + item.querySelector('.emp_name').textContent;
                    } else if (item.innerText === undefined) {
                      result = result + item.textContent;
                    } else result = result + item.innerText;
                  });
                  return result;
                }
              }
            }
          },
          {
            extend: 'excel',
            text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
            className: 'dropdown-item',
            exportOptions: {
              columns: columns,
              // prevent avatar to be display
              format: {
                body: function (inner, coldex, rowdex) {
                  if (inner.length <= 0) return inner;
                  var el = $.parseHTML(inner);
                  var result = '';
                  $.each(el, function (index, item) {
                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                      //result = result + item.lastChild.firstChild.textContent;
                      result = result + item.querySelector('.emp_name').textContent;
                    } else if (item.innerText === undefined) {
                      result = result + item.textContent;
                    } else result = result + item.innerText;
                  });
                  return result;
                }
              }
            }
          },
          {
            extend: 'pdf',
            text: '<i class="ti ti-file-description me-1"></i>Pdf',
            className: 'dropdown-item',
            exportOptions: {
              columns: columns,
              // prevent avatar to be display
              format: {
                body: function (inner, coldex, rowdex) {
                  if (inner.length <= 0) return inner;
                  var el = $.parseHTML(inner);
                  var result = '';
                  $.each(el, function (index, item) {
                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                      //result = result + item.lastChild.firstChild.textContent;
                      result = result + item.querySelector('.emp_name').textContent;
                    } else if (item.innerText === undefined) {
                      result = result + item.textContent;
                    } else result = result + item.innerText;
                  });
                  return result;
                }
              }
            }
          },
        ]
      },
    ],
  });
  $('.datatables-two').DataTable({
    order: [[1, 'desc']],
    dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6">>',
    displayLength: 100,
    lengthMenu: [10, 25, 50, 75, 100, 200],
    lengthChange:true,
    language: {
      searchPlaceholder: "Search here",
    },
    buttons: [
      {
        extend: 'collection',
        className: 'btn btn-label-primary dropdown-toggle',
        text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
        buttons: [
          {
            extend: 'csv',
            text: '<i class="ti ti-file-text me-1" ></i>Csv',
            className: 'dropdown-item',
            exportOptions: {
              columns: columns,
              // prevent avatar to be display
              format: {
                body: function (inner, coldex, rowdex) {
                  if (inner.length <= 0) return inner;
                  var el = $.parseHTML(inner);
                  var result = '';
                  $.each(el, function (index, item) {
                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                      //result = result + item.lastChild.firstChild.textContent;
                      result = result + item.querySelector('.emp_name').textContent;
                    } else if (item.innerText === undefined) {
                      result = result + item.textContent;
                    } else result = result + item.innerText;
                  });
                  return result;
                }
              }
            }
          },
          {
            extend: 'excel',
            text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
            className: 'dropdown-item',
            exportOptions: {
              columns: columns,
              // prevent avatar to be display
              format: {
                body: function (inner, coldex, rowdex) {
                  if (inner.length <= 0) return inner;
                  var el = $.parseHTML(inner);
                  var result = '';
                  $.each(el, function (index, item) {
                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                      //result = result + item.lastChild.firstChild.textContent;
                      result = result + item.querySelector('.emp_name').textContent;
                    } else if (item.innerText === undefined) {
                      result = result + item.textContent;
                    } else result = result + item.innerText;
                  });
                  return result;
                }
              }
            }
          },
          {
            extend: 'pdf',
            text: '<i class="ti ti-file-description me-1"></i>Pdf',
            className: 'dropdown-item',
            exportOptions: {
              columns: columns,
              // prevent avatar to be display
              format: {
                body: function (inner, coldex, rowdex) {
                  if (inner.length <= 0) return inner;
                  var el = $.parseHTML(inner);
                  var result = '';
                  $.each(el, function (index, item) {
                    if (item.classList !== undefined && item.classList.contains('user-name')) {
                      //result = result + item.lastChild.firstChild.textContent;
                      result = result + item.querySelector('.emp_name').textContent;
                    } else if (item.innerText === undefined) {
                      result = result + item.textContent;
                    } else result = result + item.innerText;
                  });
                  return result;
                }
              }
            },
            customize: function (doc) {
              // Add Logo
              doc.content.splice(0, 0, {
                image: 'data:image/jpeg;base64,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',
                width: 100,
                alignment: 'center',
                margin: [0, 0, 0, 20]
              });
              // Adjust layout margins
              doc.pageMargins = [20, 60, 20, 30];
            }
          },
        ]
      },
    ],
  });
});
</script>
@endsection