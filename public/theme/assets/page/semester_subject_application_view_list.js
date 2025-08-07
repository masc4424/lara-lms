'use strict';
//Datatable
$(function () {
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
          $('.modal[data-id="appoveModal"]').modal('hide');
        } else {
          $('.modal[data-id="appoveModal"] form').attr('action', data.action);
          $('.modal[data-id="appoveModal"] .modal-footer button[type="submit"]').prop('disabled', false);
          $('.modal[data-id="appoveModal"] .modal-body').html(data.html);
          $('.modal[data-id="appoveModal"]').modal('show');
        }
      },
      error: function (xhr, status, error) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });

  $(document).on('submit', '.modal[data-id="appoveModal"] form', function(e) {
    e.preventDefault();
    
    var form = $(this);
    var formData = new FormData(this);
    
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: form.attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function() {
            form.find('button[type="submit"]').prop('disabled', true);
        },
        success: function(response) {
            if(response.status === 'true') {
                toastr.success(response.success);
                $('.modal[data-id="appoveModal"]').modal('hide');
                location.reload();
            } else {
                toastr.error(response.error || 'Something went wrong');
            }
        },
        error: function(xhr, status, error) {
            toastr.error('Something went wrong! Please try again');
        },
        complete: function() {
            form.find('button[type="submit"]').prop('disabled', false);
        }
    });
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
});