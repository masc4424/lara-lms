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
        { data: 'action', name: 'action', orderable: false, searchable: false }
      ],
      language: {
        searchPlaceholder: "Search apps here",
      },
      order: [],
      columnDefs: []
    };

    loadDT(dt_ajax_table, config);
  }

  var receiverTable = '#ssorecieverkeyTable';

  if ($(receiverTable).length > 0) {
    var receiverConfig = {
      url: receiverkeyajax,
      processing: true,
      serverSide: true,
      columns: [
        { data: 'client_name', name: 'client_name' },
        { data: 'name', name: 'app_name' },
        { data: 'reciver_secret', name: 'receiver_key' },
        { data: 'action', name: 'action', orderable: false, searchable: false }
      ],
      language: {
        searchPlaceholder: "Search receiver keys",
      },
      order: [],
      columnDefs: []
    };

    loadDT(receiverTable, receiverConfig);
  }

  var receiverTable = '#restrecieverkeyTable';

  if ($(receiverTable).length > 0) {
    var receiverConfig = {
      url: restreceiverkeyajax,
      processing: true,
      serverSide: true,
      columns: [
        { data: 'client_name', name: 'client_name' },
        { data: 'name', name: 'app_name' },
        { data: 'reciver_secret', name: 'receiver_key' },
        { data: 'action', name: 'action', orderable: false, searchable: false }
      ],
      language: {
        searchPlaceholder: "Search receiver keys",
      },
      order: [],
      columnDefs: []
    };

    loadDT(receiverTable, receiverConfig);
  }

  var restapitable = '#restapitable';
  if ($(restapitable).length > 0) {
    var receiverConfig = {
      url: restapikey,
      processing: true,
      serverSide: true,
      columns: [
        { data: 'client_name', name: 'client_name' },
        { data: 'name', name: 'app_name' },
        { data: 'secret', name: 'receiver_key' },
        { data: 'action', name: 'action', orderable: false, searchable: false }
      ],
      language: {
        searchPlaceholder: "Search receiver keys",
      },
      order: [],
      columnDefs: []
    };

    loadDT(restapitable, receiverConfig);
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
              <strong>API Key:</strong> <code>${response.client_secret}</code>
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

  $('#addRegisterKey').on('submit', function(e) {
    e.preventDefault();
    
    // Get the CSRF token from the meta tag
    var token = $('meta[name="csrf-token"]').attr('content');
    
    // Create form data
    var formData = {
      _token: token,
      app_name: $('#app_name').val(),
      register_key: $('#register_key').val()
    };
  
    $.ajax({
      url: register_app_key,
      method: 'POST',
      data: formData,
      success: function(response) {
        Swal.fire({
          title: 'App Registered!',
          html: `
            <div style="text-align:left;">
              <strong>API Key:</strong> <code>${response.client_secret}</code>
            </div>
          `,
          icon: 'success',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false,
          confirmButtonText: 'OK'
        }).then(() => {
          window.location.href = receiver_key_list_route; // Make sure this variable is defined in your view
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

  $('#generateRestApiKey').on('submit', function(e) {
    e.preventDefault();
  
    var token = $('meta[name="csrf-token"]').attr('content');
  
    // Create form data
    var formData = {
      _token: token,
      app_name: $('#app_name').val(),
      reciver: $('#reciver').val()
    };
  
    $.ajax({
      url: generate_rest_app_key, // Make sure this is defined globally in your Blade view
      method: 'POST',
      data: formData,
      success: function(response) {
        Swal.fire({
          title: 'App Registered!',
          icon: 'success',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false,
          confirmButtonText: 'OK'
        }).then(() => {
          window.location.href = rest_api_key_list;
        });
      },
      error: function(xhr) {
        if (xhr.status === 419) {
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

  $('#addRestApiRegisterKey').on('submit', function(e) {
    e.preventDefault();
  
    var token = $('meta[name="csrf-token"]').attr('content');
  
    var formData = {
      _token: token,
      app_name: $('#app_name').val(),
      register_key: $('#register_key').val(),
      receiver: $('#receiver').val() || null
    };
  
    $.ajax({
      url: register_rest_api_app_key,
      method: 'POST',
      data: formData,
      success: function(response) {
        Swal.fire({
          title: 'App Registered!',
          html: `
            <div style="text-align:left;">
              <strong>API Key:</strong> <code>${response.client_secret}</code>
            </div>
          `,
          icon: 'success',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false,
          confirmButtonText: 'OK'
        }).then(() => {
          window.location.href = receiver_rest_api_key_list_route;
        });
      },
      error: function(xhr) {
        if (xhr.status === 419) {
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

  $(document).on('click', '.delete-reciver-key', function(event) {
    var id = $(this).data('id');
    var title = $(this).data('title');
  
    Swal.fire({
      title: 'Are you sure you want to delete "' + title + '"?',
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
          url: delete_reciver_key,
          data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id: id
          },
          type: 'POST',
          success: function(response) {
            if (response.error) {
              toastr.error(response.error);
            } else {
              $('#ssorecieverkeyTable').DataTable().ajax.reload();
              Swal.fire({
                title: response.success,
                text: '"' + title + '" key is deleted successfully.',
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              });
            }
          },
          error: function() {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });
  });

  //test api function
  $(document).on('click', '.test-api', function () {
    var api_key = $(this).data('secret'),
        name = $(this).data('name');
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: test_api_route, // Make sure this is defined in the blade
      type: 'post',
      dataType : "json",
      data: { api_key: api_key },
      success: function (response) {
        // Parse the JSON string to object
        let parsed = JSON.parse(response);
        // Format it as pretty-printed JSON
        let formatted = JSON.stringify(parsed, null, 2); // 2-space indentation
        Swal.fire({
          title: 'Test API Response',
          html: `<pre style="text-align:left; background:#f4f4f4; padding:1em; border-radius:5px;"><code>${formatted}</code></pre>`,
          icon: 'info',
          confirmButtonText: 'OK',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false
        });
      },
      error: function () {
        Swal.fire({
          title: 'API Test Failed',
          text: `Could not verify API for ${name}`,
          icon: 'error',
          confirmButtonText: 'Close',
          customClass: {
            confirmButton: 'btn btn-danger'
          },
          buttonsStyling: false
        });
      }
    });
  });
  
});