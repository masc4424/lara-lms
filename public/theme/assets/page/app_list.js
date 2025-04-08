'use strict';

$(function () {
  var dt_ajax_table = '#ssoAppsTable';

  if ($(dt_ajax_table).length > 0) {
    var config = {
      url: applistajax,
      processing: true,
      serverSide: true,
      columns: [
        { data: 'client_name', name: 'client_name' },
        { data: 'name', name: 'app_name' },
        { data: 'secret', name: 'client_secret' },
        { data: 'redirect', name: 'callback_url' },
        { 
          data: null,
          orderable: false,
          searchable: false,
          render: function(data, type, row) {
            return `
              <div class="dropdown">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="ti ti-dots-vertical"></i>
                </button>
                <div class="dropdown-menu">
                  <a href="javascript:void(0)" class="dropdown-item text-danger delete-app" 
                    data-id="${row.id}" data-title="${row.name}">
                    <i class="ti ti-trash me-1"></i> Delete
                  </a>
                </div>
              </div>
            `;
          }
        }
      ],
      language: {
        searchPlaceholder: "Search apps here",
      },
      order: [],
      columnDefs: []
    };

    loadDT(dt_ajax_table, config);
  }
  
  $('#clientAppForm').on('submit', function(e) {
    e.preventDefault();
    
    // Get the CSRF token from the meta tag
    var token = $('meta[name="csrf-token"]').attr('content');
    
    // Create form data
    var formData = {
      _token: token,
      app_name: $('#app_name').val()
    };
    
    // Only add callback_url if it has a value
    if ($('#callback_url').val()) {
      formData.callback_url = $('#callback_url').val();
    }
  
    $.ajax({
      url: create_app,
      method: 'POST',
      data: formData,
      success: function(response) {
        Swal.fire({
          title: 'App Registered!',
          html: `
            <div style="text-align:left;">
              <strong>Client Secret:</strong> <code>${response.client_secret}</code>
            </div>
          `,
          icon: 'success',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false,
          confirmButtonText: 'OK'
        }).then(() => {
          window.location.href = app_list_route; // Make sure this variable is defined in your view
        });
      },
      error: function(xhr) {
        if (xhr.status === 419) {
          // CSRF token mismatch
          $('#result').html('<div class="alert alert-danger">Session expired. Please refresh the page and try again.</div>');
        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
          let errors = xhr.responseJSON.errors;
          let errorHtml = '<div class="alert alert-danger"><ul>';
          for (let key in errors) {
            errorHtml += `<li>${errors[key][0]}</li>`;
          }
          errorHtml += '</ul></div>';
          $('#result').html(errorHtml);
        } else {
          $('#result').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
        }
      }
    });
  });
  
  // Delete app functionality
  $(document).on('click', '.delete-app', function(event) {
    var id = $(this).data('id'),
        termText = $(this).data('title');
    
    Swal.fire({
      title: 'Are you sure you want to delete '+termText+' ?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
          url: delete_app_route,
          data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id: id
          },
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              loadDT(dt_ajax_table, config);
              Swal.fire({
                title: response.success,
                text: response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });
});