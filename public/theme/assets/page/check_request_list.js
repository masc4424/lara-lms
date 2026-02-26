'use strict';
loadSelect2();

$(function () {
  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  
  // DataTable configurations
  var config1 = {
    url: ajaxUrl,
    columns: [
      {data: 'mentee_name', name: 'mentee_name', width: '30%'},
      {data: 'current_mentor', name: 'current_mentor', width: '30%'},
      {data: 'date_time', name: 'date_time', width: '25%'},
      {data: 'action', name: 'action', width: '15%'},
    ],
    columnDefs: [
      { 
        targets: 3, 
        orderable: false,
      }
    ],
    order: [],
    select: {
      style: 'multi',
      selector: 'td:first-child .dt-checkboxes'
    }
  };

  var config2 = {
    url: ajaxUrl2,
    columns: [
      {data: 'mentee_name', name: 'mentee_name', width: '30%'},
      {data: 'current_mentor', name: 'current_mentor', width: '30%'},
      {data: 'date_time', name: 'date_time', width: '25%'},
      {data: 'status', name: 'status', width: '15%'},
    ],
    order: [],
    select: {
      style: 'multi',
      selector: 'td:first-child .dt-checkboxes'
    }
  };

  // Initialize the correct table based on is_new value
  if (is_new == 'pending') {
    loadDT(dt_ajax_table1, config1);
  } else if (is_new == 'reviewed') {
    loadDT(dt_ajax_table2, config2);
  } else {
    // Default to pending
    loadDT(dt_ajax_table1, config1);
  }

  // Handle tab switching
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table");
    
    // Destroy existing DataTables before creating new ones
    if ($.fn.DataTable.isDataTable(dt_ajax_table1)) {
      $(dt_ajax_table1).DataTable().destroy();
    }
    if ($.fn.DataTable.isDataTable(dt_ajax_table2)) {
      $(dt_ajax_table2).DataTable().destroy();
    }

    if (table == 2) {
      loadDT(dt_ajax_table2, config2);
    } else {
      loadDT(dt_ajax_table1, config1);
    }
  });

  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
        console.log(ajaxFormUrl);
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
          let $modal = $('.modal[data-id="commonModal"]');
    
          $modal.find('form').attr('action', data.action);
    
          $modal.find('.modal-footer button').prop('disabled', false);
    
          $modal.find('.modal-body').html(data.html);
    
          $modal.find('.modal-footer').html(`
            <button type="button" class="btn btn-danger btn-reject">Reject</button>
            <button type="button" class="btn btn-success btn-approve">Approve</button>
          `);
    
          $modal.modal('show');
          loadModalSelect2();
          loadDatePicker();
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  function validateApprove() {
    const mentorSelect = document.querySelector('select[name="mentor_id"]');
    if (!mentorSelect || !mentorSelect.value) {
      toastr.error('Please select a teacher before approving');
      return false;
    }
    return true;
  }

  function validateReject() {
    const reasonInput = document.querySelector('textarea[name="rejection_reason"], input[name="rejection_reason"]');
    if (!reasonInput || !reasonInput.value.trim()) {
      toastr.error('Please provide a rejection reason');
      return false;
    }
    return true;
  }

  // Approve
  $(document).on('click', '.btn-approve', function (e) {
    e.preventDefault();

    if (!validateApprove()) {
      return;
    }

    let $form = $('.modal[data-id="commonModal"] form');

    Swal.fire({
      title: 'Are you sure you want to approve?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Yes, Approve',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-success me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.isConfirmed) {
        $('<input>').attr({
          type: 'hidden',
          name: 'action_type',
          value: 'approve'
        }).appendTo($form);

        submitMentorChangeForm($form);
      }
    });
  });

  // Reject
  $(document).on('click', '.btn-reject', function (e) {
    e.preventDefault();

    if (!validateReject()) {
      return;
    }
    
    let $form = $('.modal[data-id="commonModal"] form');

    Swal.fire({
      title: 'Are you sure you want to reject?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, Reject',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-danger me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.isConfirmed) {
        $('<input>').attr({
          type: 'hidden',
          name: 'action_type',
          value: 'reject'
        }).appendTo($form);

        submitMentorChangeForm($form);
      }
    });
  });

  function submitMentorChangeForm($form) {
    $.ajax({
      url: $form.attr('action'),
      type: 'POST',
      data: $form.serialize(),
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function (response) {
        if (response.status === 'true') {
          toastr.success(response.success);
          $('.modal[data-id="commonModal"]').modal('hide');
          window.location.href = response.redirect_url;
        } else {
          toastr.error(response.message || "Something went wrong!");
        }
      },
      error: function (xhr) {
        toastr.error("Error: " + xhr.responseJSON?.message || "Something went wrong!");
      }
    });
  }

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});