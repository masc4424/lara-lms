'use strict';
$(function () {

  // To update "Select All" checkbox state and Apply button visibility
  function updateSelectAll(index) {
    const $selectAll = $(`#select-all-${index}`);
    const $allCheckboxes = $(`.course-checkbox-${index}`);
    const totalCheckboxes = $allCheckboxes.length;
    const checkedCheckboxes = $allCheckboxes.filter(':checked').length;
    const totalDisabled = $allCheckboxes.filter(':disabled').length;

    // Update Select All checkbox state
    if (totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes) {
      $selectAll.prop('checked', true);
      if (totalDisabled === totalCheckboxes) {
        $selectAll.prop('disabled', true);
      } else {
        $selectAll.prop('disabled', false);
      }
    } else {
      $selectAll.prop('checked', false).prop('disabled', false);
    }

    // Hide Apply button if all checkboxes are checked & disabled
    const $applyButton = $selectAll.closest('form').find('button[type="submit"]');
    if (totalCheckboxes > 0 && totalCheckboxes === totalDisabled) {
      $applyButton.hide();
    } else {
      $applyButton.show();
    }
  }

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
  });

  // Handle 'Select All' click
  $(document).on('change', '.select-all-checkbox', function () {
    const index = $(this).data('index');
    const isChecked = $(this).is(':checked');

    $(`.course-checkbox-${index}`).each(function () {
      if (!$(this).is(':disabled')) {
        $(this).prop('checked', isChecked);
      }
    });

    updateSelectAll(index);
  });

  // 'Select All' with individual checkboxes
  $(document).on('change', '.course-checkbox', function () {
    const $checkbox = $(this);
    const classes = $checkbox.attr('class').split(/\s+/);
    const checkboxClass = classes.find(c => c.startsWith('course-checkbox-'));
    const index = checkboxClass?.split('-').pop();

    if (!index) return;
    updateSelectAll(index);
  });

  // Prevent unchecking of checked+disabled checkboxes
  $(document).on('click', '.course-checkbox', function (e) {
    if ($(this).is(':disabled') && $(this).is(':checked')) {
      e.preventDefault();
      return false;
    }
  });

  // On page load, check initial state for all "Select All" checkboxes
  $(document).ready(function () {
    $('.select-all-checkbox').each(function () {
      const index = $(this).data('index');
      updateSelectAll(index);
    });
  });
});