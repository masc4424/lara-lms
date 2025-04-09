'use strict';

$(function () {
  var dt_ajax_table = '.datatables-ajax';
  
  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search student here",
      },
      columns: [
        {data: 'name', name: 'u.fname', width: '25%'},
        {data: 'is_active', width: '10%'},
        {data: 'marks', width: '10%'},
        {data: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          targets: 2,
          render: function (data, type, full, meta) {
            return (data) ? data : '-'
          }
        },
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: []
    };
    loadDT(dt_ajax_table, config);
    loadSelect2();
  }

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        data: {id:id,status:status},
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

  var dt_basic_table = $('.datatables-basic'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      scrollX: true,
      dom:
        '<"card-header row align-items-center mb-2"<"col-md-6 d-flex justify-content-start"f><"col-md-6 dt-action-buttons text-end"B>>' +
        't<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      language: {
        searchPlaceholder: "Search student here",
      },
      searching: true,
      buttons: [
        {
          className: 'btn btn-label-primary btn-sm',
          text: '<i class="ti ti-pencil me-sm-1"></i>',
          action: function(e, dt, node, config) {
            var id = window.location.pathname.split('/').pop();
            window.location.href = '/teacher/assignments/edit_student_summary/' + id;
          }
        },
      ],
    });
  }  

  loadSelect2();

  // Delete Record
  $('.datatables-basic tbody').on('click', '.delete-record', function () {
    dt_basic.row($(this).parents('tr')).remove().draw();
  });

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  $(document).on('change', '.search-data', function() {
    config.data = {
      sort_by : $('#sort_by').val(),
      section : $('#section').val(),
      status : $('#status').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $('#list-view-btn').on('click', function () {
    $('#list-view-section').show();
    $('#image-view-section').hide();

    $(this).removeClass('bg-label-primary').addClass('bg-primary text-white');
    $('#image-view-btn').removeClass('bg-primary text-white').addClass('bg-label-primary');
  });

  $('#image-view-btn').on('click', function () {
    $('#list-view-section').hide();
    $('#image-view-section').show();

    $(this).removeClass('bg-label-primary').addClass('bg-primary text-white');
    $('#list-view-btn').removeClass('bg-primary text-white').addClass('bg-label-primary');
  });

  

  

});