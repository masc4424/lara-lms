'use strict';
loadSelect2()

//Datatable
$(function () {
  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);

  // Function to toggle bulk approve button visibility
  function toggleBulkApproveButton() {
    const hasCheckedBoxes = $('.course-checkbox:checked').length > 0;
    const bulkApproveBtn = $('.btn-primary.waves-effect.waves-light');
    
    if (hasCheckedBoxes) {
      bulkApproveBtn.removeClass('d-none');
    } else {
      bulkApproveBtn.addClass('d-none');
    }
  }

  // Handle 'Select All' click
  $(document).on('change', '.select-all-checkbox', function () {
    const index = $(this).data('index');
    const isChecked = $(this).is(':checked');

    $(`.course-checkbox-${index}`).each(function () {
      if (!$(this).is(':disabled')) {
        $(this).prop('checked', isChecked);
      }
    });
    
    toggleBulkApproveButton();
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
    
    toggleBulkApproveButton();
  });

  // Prevent unchecking of checked+disabled checkboxes
  $(document).on('click', '.course-checkbox', function (e) {
    if ($(this).is(':disabled') && $(this).is(':checked')) {
      e.preventDefault();
      return false;
    }
  });

  // Bulk Approve Button Click Handler
  $(document).on('click', '.btn-primary.waves-effect.waves-light:not(.d-none)', function(e) {
    e.preventDefault();
    
    const checkedBoxes = $('.course-checkbox:checked');
    
    if (checkedBoxes.length === 0) {
      Swal.fire({
        icon: 'warning',
        title: 'No Selection',
        text: 'Please select at least one application to approve.',
        customClass: {
          confirmButton: 'btn btn-primary me-3'
        }
      });
      return;
    }

    // Validate that all checked items have sections selected
    let missingSection = false;
    const applications = [];
    
    checkedBoxes.each(function() {
      const applicationId = $(this).closest('tr').find('.approve-btn').data('application-id');
      const sectionSelect = $(`#section_${applicationId}`);
      const selectedSectionId = sectionSelect.val();
      
      applications.push({
        application_id: applicationId,
        section_id: selectedSectionId
      });
    });

    if (missingSection) {
      Swal.fire({
        icon: 'warning',
        title: 'Section Required',
        text: 'Please select a section for all selected applications before approving.',
        customClass: {
          confirmButton: 'btn btn-primary me-3'
        }
      });
      return;
    }

    // Show confirmation dialog
    Swal.fire({
      title: `Are you sure you want to approve ${applications.length} application(s)?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'Cancel',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then((result) => {
      if (result.isConfirmed) {
        const bulkBtn = $(this);
        const originalText = bulkBtn.text();
              
        $.ajax({
          url: bulkApprove,
          type: 'POST',
          data: {
            applications: applications,
            _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            if (response.status === 'true') {
              Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response.success,
                confirmButtonColor: '#3085d6',
              }).then(() => {
                if (response.redirect_url) {
                  window.location.href = response.redirect_url;
                } else {
                  location.reload();
                }
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.error || 'Something went wrong. Please try again.',
                confirmButtonColor: '#3085d6',
              });
            }
          },
          error: function(xhr) {
            console.error(xhr);
            let errorMessage = 'An error occurred. Please try again.';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
              errorMessage = xhr.responseJSON.message;
            }
            
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: errorMessage,
              confirmButtonColor: '#3085d6',
            });
          }
        });
      }
    });
  });

  // Individual approve button functionality (existing code)
  $('.approve-btn').on('click', function(e) {
    e.preventDefault();
    
    const applicationId = $(this).data('application-id');
    const approveUrl = $(this).data('approve-url');
    const sectionSelect = $('#section_' + applicationId);
    const selectedSectionId = sectionSelect.val();
    const approveBtn = $(this);

    if (!selectedSectionId) {
      Swal.fire({
        icon: 'warning',
        title: 'Section Required',
        text: 'Please select a section before approving.',
        customClass: {
          confirmButton: 'btn btn-primary me-3'
        }
      });
      return;
    }
    
    Swal.fire({
      title: 'Are you sure?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
          approveBtn.prop('disabled', true);
          $.ajax({
              url: approveUrl,
              type: 'POST',
              data: {
                  section_id: selectedSectionId,
                  _token: $('meta[name="csrf-token"]').attr('content')
              },
              success: function(response) {
                if (response.status === 'true') {
                  Swal.fire({
                    icon: 'success',
                    title: 'Approved!',
                    text: response.success,
                    confirmButtonColor: '#3085d6',
                  }).then(() => {
                      if (response.redirect_url) {
                        window.location.href = response.redirect_url;
                      } else {
                          location.reload();
                      }
                  });
                } else {
                    Swal.fire({
                      icon: 'error',
                      title: 'Error',
                      text: 'Something went wrong. Please try again.',
                      confirmButtonColor: '#3085d6',
                    });
                }
              },
              error: function(xhr) {
                console.error(xhr);
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: 'An error occurred. Please try again.',
                  confirmButtonColor: '#3085d6',
                });
              }
          });
        }
    });
  });
  toggleBulkApproveButton();
});