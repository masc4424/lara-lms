'use strict';
loadSelect2()
//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'program_student_id', name: 'program_student_id', width: '1%'},
        {data: 'student_name', name: 'student_name', width: '20%'},
        {data: 'program_name', name: 'program_name', width: '20%'},
        {data: 'semester_name', name: 'semester_name', width: '10%'},
        {data: 'term_name', name: 'term_name', width: '20%'},
        {data: 'course_codes', name: 'course_codes', width: '20%'},
        {data: 'action', name: 'action', width: '10%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input row-checkbox" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        },
        { 
          targets: 5, 
          orderable:  false
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
  }

  function toggleAssignButton() {
    let selectedCount = $('.row-checkbox:checked').length;
    if (selectedCount > 0) {
      $('#assignToCourseBtn').removeClass('d-none');
    } else {
      $('#assignToCourseBtn').addClass('d-none');
    }
  }

  $(document).on('change', '.row-checkbox', function () {
    toggleAssignButton();
  });

  $(document).on('change', 'thead .dt-checkboxes-select-all input', function () {
    toggleAssignButton();
  });

  $(document).on('click', '#assignToCourseBtn', function () {
    let selectedIds = $('.row-checkbox:checked').map(function () {
      return $(this).val();
    }).get();

    if (selectedIds.length === 0) {
      toastr.warning("Please select at least one record");
      return;
    }

    $.ajax({
      url: assignTocourse,
      method: 'POST',
      data: {
        _token: $('meta[name="csrf-token"]').attr('content'),
        program_student_id: selectedIds
      },
      success: function (response) {
        toastr.success(response.message || "Assigned successfully");
        $('.row-checkbox').prop('checked', false);
        $('#assignToCourseBtn').addClass('d-none');
        $(dt_ajax_table).DataTable().ajax.reload(null, false);
        location.reload();
      },
      error: function () {
        toastr.error("Something went wrong!");
      }
    });
  });

  $(document).on('click', '#search', function() {
    config.data = {
      term_id : $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      program_id : $('#program_id').val(),
      student_name : $('#student_name').val(),
      code : $('#code').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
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
  }, 500);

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

  // Handle 'Select All' click
  $(document).on('change', '.select-all-checkbox', function () {
    const index = $(this).data('index');
    const isChecked = $(this).is(':checked');

    $(`.course-checkbox-${index}`).each(function () {
      if (!$(this).is(':disabled')) {
        $(this).prop('checked', isChecked);
      }
    });
  });

  // Sync 'Select All' with individual checkboxes
  $(document).on('change', '.course-checkbox', function () {
    const $checkbox = $(this);
    const classes = $checkbox.attr('class').split(/\s+/);
    const checkboxClass = classes.find(c => c.startsWith('course-checkbox-'));
    const index = checkboxClass?.split('-').pop();

    if (!index) return;

    // Count how many are checked (excluding disabled)
    const totalCheckboxes = $(`.course-checkbox-${index}`).not(':disabled').length;
    const checkedCheckboxes = $(`.course-checkbox-${index}:checked`).not(':disabled').length;

    const isAllChecked = totalCheckboxes === checkedCheckboxes;

    $(`#select-all-${index}`).prop('checked', isAllChecked);
  });

  // Prevent unchecking of checked+disabled checkboxes
  $(document).on('click', '.course-checkbox', function (e) {
    if ($(this).is(':disabled') && $(this).is(':checked')) {
      e.preventDefault();
      return false;
    }
  });

  $(document).on('click', '.open-approve-modal', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: 'get',
      url: ajaxFormUrl,
      dataType: 'json',
      beforeSend: function () {
        $('.modal[data-id="appoveModal"] .modal-title').html(title);
        $('.modal[data-id="appoveModal"] .modal-footer button[type="submit"]').prop('disabled', true);
        $('.modal[data-id="appoveModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="appoveModal"]').modal('show');
      },
      success: function (data) {
        if (data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action', data.action);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
        }
      },
      error: function (xhr, status, error) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });
});