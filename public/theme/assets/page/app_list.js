'use strict';

$(function () {
  // Check if 'hasSenderApp' is true or false and hide/show the button
  if (hasSenderApp) {
    $('#addNewApp').hide();  // Hide the button if 'hasSenderApp' is true
  } else {
    $('#addNewApp').show();  // Show the button if 'hasSenderApp' is false
  }

  // App Registration Table Config
  var dt_app_table = '.app-credentials-table';
  if ($(dt_app_table).length > 0) {
    var currentAppType = $('#appTypeTabs .nav-link.active').data('app-type') || 'sso';
    var currentType = $('.type-filter.btn-primary').data('type') || 's';

    setDynamicTitle(currentAppType);
    
    // Initialize with the default app type and type
    loadFilteredApps(currentAppType, currentType);
  }

  // Initialize New App button handler
  $('#newAppButton').on('click', function () {
    var appType = $(this).attr('data-apptype');  // Retrieve the data-appType value
    var type = $(this).attr('data-type');        // Retrieve the data-type value
    openAppRegistrationModal(appType, type);
  });

  // App type tab click
  $(document).on('click', '#appTypeTabs .nav-link', function() {
    $('#appTypeTabs .nav-link').removeClass('active');
    $(this).addClass('active');
    
    currentAppType = $(this).data('app-type');
    setDynamicTitle(currentAppType);
    if (currentAppType === 'external_api') {
      $('#senderReceiverFilter').hide();
      $('#addNewApp').show();
      currentType = 'external_api';
    } else {
      $('#senderReceiverFilter').show();
      currentType = $('.type-filter.btn-primary').data('type') || 's';
    }
    // if (currentAppType === 'external_api') {
    //   // Hide sender/receiver filter for external_api
    //   $('#senderReceiverFilter').hide();
    //   // Show the external API add button
    //   $('#addNewApp').show();
    //   currentType = 'external_api'; // Set a default type for external API
      
    //   // Update the title for external API
    //   $('#dynamicTitle').text('External API Credentials');
    // } else {
    //   // Show sender/receiver filter for other app types
    //   $('#senderReceiverFilter').show();
    //   currentType = $('.type-filter.btn-primary').data('type') || 's';
      
    //   // Set dynamic title based on appType
    //   const title = currentAppType === 'sso' ? 'SSO App Credentials' : 'REST API App Credentials';
    //   $('#dynamicTitle').text(title);
    // }

    console.log('currentType', currentType);
    console.log('currentAppType', currentAppType);
    loadFilteredApps(currentAppType, currentType);
  });

  
  
  // Sender/Receiver filter click
  $(document).on('click', '.type-filter', function() {
    $('.type-filter').removeClass('btn-primary').addClass('btn-outline-primary');
    $(this).removeClass('btn-outline-primary').addClass('btn-primary');
    
    currentType = $(this).data('type');
    currentAppType = $('#appTypeTabs .nav-link.active').data('app-type') || 'sso';
    console.log('currentType', currentType);
    console.log('currentAppType', currentAppType);
    loadFilteredApps(currentAppType, currentType);
  });

  function setDynamicTitle(appType) {
    let title;
    switch(appType) {
      case 'external_api':
        title = 'External API Configuration';
        break;
      case 'sso':
        title = 'SSO App Credentials';
        break;
      case 'rest_api':
        title = 'REST API App Credentials';
        break;
      default:
        title = 'App Credentials';
    }
    $('#dynamicTitle').text(title);
  }

  // Handle Test API click
  $(document).on('click', '.test-api', function () {
    var api_key = $(this).data('secret'),
        receiver_code = $(this).data('code'),
        name = $(this).data('name');
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: test_api_route,
      type: 'post',
      dataType: "json",
      data: { api_key: api_key, receiver_code:receiver_code },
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
  
  // Handle Delete App click
  $(document).on('click', '.delete-app', function() {
    const appId = $(this).data('id');
    const appName = $(this).data('title');
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
  
    // Store the app type and type values from the current view
    const currentAppType = $('.nav-link.active').data('app-type');
    const currentType = $('.type-filter.btn-primary').data('type');
  
    Swal.fire({
      title: 'Are you sure?',
      text: `Do you want to delete ${appName}?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: deleteApp,
          type: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken
          },
          data: {
            id: appId
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                title: 'Deleted!',
                text: `${appName} has been deleted.`,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(() => {
                // Use the stored values instead of global variables
                loadFilteredApps(currentAppType, currentType);
              });
            } else {
              Swal.fire({
                title: 'Error!',
                text: response.message || 'Failed to delete app.',
                icon: 'error',
                customClass: {
                  confirmButton: 'btn btn-danger'
                },
                buttonsStyling: false
              });
            }
          },
          error: function() {
            Swal.fire({
              title: 'Error!',
              text: 'Failed to delete app. Please try again.',
              icon: 'error',
              customClass: {
                confirmButton: 'btn btn-danger'
              },
              buttonsStyling: false
            });
          }
        });
      }
    });
});
  
  // Handle Edit App click
  $(document).on('click', '.dropdown-item:has(.ti-edit)', function () {
    const appId = $(this).data('id');
    const appType = $(this).data('app_type');
    const type = $(this).data('type');

    openEditModal({
        id: appId,
        app_type: appType,
        type: type
    });
  });

  // Add custom method to validate API domain name
  $.validator.addMethod("validDomain", function(value, element) {
    return this.optional(element) || /^(https?:\/\/)[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}(\/.*)?$/.test(value);
  });

  $('#validation-form').validate({
    rules: {
      api_domain_name: {
        required: true,
        validDomain: true
      },
      api_endpoint: {
        required: true,
      },
      param_key: {
        required: true,
      },
      param_value: {
        required: true,
      }
    },
    messages: {
      api_domain_name: {
        required: "Please enter api domain name",
        validDomain: "Please enter a valid url"
      },
      api_endpoint: {
        required: "Please enter api endpoint",
      },
      param_key: {
        required: "Please enter param key",
      },
      param_value: {
        required: "Please enter param value",
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  // Set up form validation rules
  $.validator.setDefaults({
    submitHandler: function(form) {
      const $form = $(form);
      const formId = $form.attr('id');
      
      // Get current app type and type from form inputs
      const appType = $form.find('input[name="app_type"]').val();
      const type = $form.find('input[name="type"]').val();
      
      // Ensure no duplicate CSRF input is added
      $form.find('input[name="_token"]').remove();
      
      // Append CSRF token manually
      const csrfToken = $('meta[name="csrf-token"]').attr('content');
      $form.append(`<input type="hidden" name="_token" value="${csrfToken}">`);
      
      // Show loading state
      const submitBtn = $form.find('button[type="submit"]');
      const originalBtnText = submitBtn.html();
      const originalBtnClasses = submitBtn.attr('class');
      const originalBtnStyles = submitBtn.attr('style') || '';
      submitBtn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
      submitBtn.prop('disabled', true);
      
      // Serialize and send form data
      const formData = $form.serialize();
      const submitUrl = formId === 'registerAppForm' ? registerApp : updateAppRoute;
      
      $.ajax({
        url: submitUrl,
        type: 'POST',
        data: formData,
        success: function(response) {
          // Reset button
          submitBtn.html(originalBtnText);
          submitBtn.prop('disabled', false);
          submitBtn.attr('class', originalBtnClasses);
          submitBtn.attr('style', originalBtnStyles);
          
          // Close modal
          $('.modal[data-id="commonModal"]').modal('hide');
          
          // Show success message
          Swal.fire({
            title: 'Success!',
            text: formId === 'registerAppForm' ? 'App registered successfully!' : 'App updated successfully!',
            icon: 'success',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          }).then(() => {
            loadFilteredApps(appType, type);
          });
        },
        error: function(xhr) {
          // Reset button
          submitBtn.html(originalBtnText);
          submitBtn.prop('disabled', false);
          
          // Extract the error message from the response
          let errorMessage = 'Something went wrong. Please try again.';
          
          // Handle validation errors from server
          if (xhr.responseJSON && xhr.responseJSON.errors) {
            const errors = xhr.responseJSON.errors;
            
            // Display each validation error in the form
            Object.keys(errors).forEach(field => {
              const errorMsg = errors[field][0];
              const fieldElem = $(`[name="${field}"]`);
              
              fieldElem.addClass('is-invalid');
              
              // Add error message
              if (fieldElem.next('.invalid-feedback').length === 0) {
                fieldElem.after(`<div class="invalid-feedback">${errorMsg}</div>`);
              } else {
                fieldElem.next('.invalid-feedback').text(errorMsg);
              }
            });
            
            errorMessage = 'Please fix the validation errors.';
          } else if (xhr.responseJSON && xhr.responseJSON.error) {
            errorMessage = xhr.responseJSON.error;
          } else if (xhr.responseJSON && xhr.responseJSON.message) {
            errorMessage = xhr.responseJSON.message;
          }
          // Show error message in a generic alert
          Swal.fire({
            title: 'Error!',
            text: errorMessage,
            icon: 'error',
            customClass: {
              confirmButton: 'btn btn-danger'
            },
            buttonsStyling: false
          });
        }
      });
    }
  });

  // Define validation rules for app registration form

  function initAppFormValidation(formId) {
    $(formId).validate({
      rules: {
        app_name: {
          required: true,
          minlength: 3,
          maxlength: 50
        },
        description: {
          required: true,
          minlength: 10,
          maxlength: 255
        },
        register_key: {
          required: true,
          minlength: 10,
          maxlength: 100
        },
        receiverType: {
          required: function() {
            return $('#type').val() === 'r';
          }
        },
        receiver_code: {
          required: function() {
            const receiverTypeValue = $('#receiverType').val();
            return receiverTypeValue && receiverTypeValue === 'others';
          },
          minlength: 3,
          maxlength: 50
        }
      },
      messages: {
        app_name: {
          required: "Please enter a name for your app",
          minlength: "Name should be at least 3 characters long",
          maxlength: "Name cannot exceed 50 characters"
        },
        description: {
          required: "Please provide a description",
          minlength: "Description should be at least 10 characters long",
          maxlength: "Description cannot exceed 255 characters"
        },
        register_key: {
          required: "API Key is required",
          minlength: "API Key should be at least 10 characters long",
          maxlength: "API Key cannot exceed 100 characters"
        },
        receiverType: {
          required: "Please select a receiver type"
        },
        receiver_code: {
          required: function() {
            const receiverTypeValue = $('#receiverType').val();
            if (!receiverTypeValue) {
              return "Receiver code is required";
            } else if (receiverTypeValue === 'others') {
              return "Receiver code is required when 'Others' is selected";
            }
            return "Receiver code is required";
          },
          minlength: "Receiver code should be at least 3 characters long",
          maxlength: "Receiver code cannot exceed 50 characters"
        }
      },
      errorElement: 'span',
      errorPlacement: function(error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-group').append(error);
      },
      highlight: function(element) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function(element) {
        $(element).removeClass('is-invalid');
      }
    });
  }
  
  // Function to load filtered apps
  function loadFilteredApps(appType, type) {
    // Show the loader
    $('#arivooLoader').show();
  
    // Optionally clear container while loading
    $('#appsContainer').empty();

    setDynamicTitle(appType);

    // Set dynamic title based on appType
    // const title = appType === 'sso' ? 'SSO App Credentials' : 'REST API App Credentials';
    // $('#dynamicTitle').text(title);
  
    $.ajax({
      url: fetchFilteredApps,
      type: 'GET',
      data: { 
        app_type: appType,
        type: type
      },
      success: function(response) {
        // Hide the loader
        $('#arivooLoader').hide();

        let hasSenderApps = response.hasSenderApps;
        console.log('hasSenderApps', hasSenderApps);

        if (type === 's' && appType === 'sso' && hasSenderApps) {
          $('#addNewApp').hide();
        } else {
          $('#addNewApp').show();
        }
  
        // Load the content
        $('#appsContainer').html(response.html);
  
        updateNewButton(appType, type);
      },
      error: function() {
        // Hide the loader
        $('#arivooLoader').hide();
  
        // Show error message
        $('#appsContainer').html('<div class="col-12 text-center"><p class="text-danger">Failed to load apps. Please try again.</p></div>');
        toastr.error("Something went wrong! Please try again");
      }
    });
  }

  // Function to dynamically update the "New" button based on appType and type
  function updateNewButton(appType, type) {
    // Update the button's text and data attributes dynamically based on type and appType
    if (type === 's' && appType === 'sso') {
      $('#newAppButton').html('<i class="ti ti-plus me-1"></i> New');
      $('#newAppButton').attr('data-type', 's');
      $('#newAppButton').attr('data-appType', 'sso');
    } else if (type === 'r' && appType === 'sso') {
      $('#newAppButton').html('<i class="ti ti-plus me-1"></i> New');
      $('#newAppButton').attr('data-type', 'r');
      $('#newAppButton').attr('data-appType', 'sso');
    } else if (type === 's' && appType === 'rest_api') {
      $('#newAppButton').html('<i class="ti ti-plus me-1"></i> New');
      $('#newAppButton').attr('data-type', 's');
      $('#newAppButton').attr('data-appType', 'rest_api');
    } else if (type === 'r' && appType === 'rest_api') {
      $('#newAppButton').html('<i class="ti ti-plus me-1"></i> New');
      $('#newAppButton').attr('data-type', 'r');
      $('#newAppButton').attr('data-appType', 'rest_api');
    } else {
      $('#newAppButton').html('<i class="ti ti-plus me-1"></i> New');
      $('#newAppButton').attr('data-type', 'd');
      $('#newAppButton').attr('data-appType', '');
    }
  }

  // Function to open the modal dynamically based on appType and type
  function openAppRegistrationModal(appType, type) {
    $('.modal[data-id="commonModal"] form').trigger('reset');
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "get",
      url: getAppFormRoute,
      data: {
        app_type: appType,
        type: type
      },
      dataType: "json",
      beforeSend: function() {
        $('.modal[data-id="commonModal"] .modal-title').html('Register App');
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success: function(data) {
        if (data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action', data.action);
          $('.modal[data-id="commonModal"] form').attr('id', 'registerAppForm');
          $('.modal[data-id="commonModal"] .modal-title').html(data.title);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          
          // Initialize any plugins if needed
          if (typeof loadModalSelect2 === 'function') {
            loadModalSelect2();
          }

          // Show/hide receiver_code based on receiverType value
          $(document).off('change', '#receiverType').on('change', '#receiverType', function () {
            const receiverType = $(this).val();
            const receiverCodeField = $(this).closest('form').find('input[name="receiver_code"]').closest('.mb-3');
            
            if (receiverType === 'others') {
              receiverCodeField.show();
            } else {
              receiverCodeField.hide();
            }
          });

          // Trigger change once to apply logic on modal open
          setTimeout(() => {
            $('#receiverType').trigger('change');
            
            // Initialize form validation
            initAppFormValidation('#registerAppForm');
          }, 100);
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  }

  // Function to open the edit modal with app details
  function openEditModal(app) {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "get",
      url: getEditFormRoute,
      data: {
        app_id: app.id,
        app_type: app.app_type,
        type: app.type
      },
      dataType: "json",
      beforeSend: function () {
        $('.modal[data-id="commonModal"] .modal-title').html('Edit App');
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success: function (data) {
        if (data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action', data.action);
          $('.modal[data-id="commonModal"] form').attr('id', 'editAppForm');
          $('.modal[data-id="commonModal"] .modal-title').html(data.title);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
  
          if (typeof loadModalSelect2 === 'function') {
            loadModalSelect2();
          }
  
          // Handle conditional receiver_code logic
          $(document).off('change', '#receiverType').on('change', '#receiverType', function () {
            const receiverType = $(this).val();
            const receiverCodeField = $(this).closest('form').find('input[name="receiver_code"]').closest('.mb-3');
            receiverType === 'others' ? receiverCodeField.show() : receiverCodeField.hide();
          });
  
          // Increase timeout to ensure DOM is fully loaded
          setTimeout(() => {
            // Check if element exists before triggering
            if ($('#receiverType').length) {
              $('#receiverType').trigger('change');
            }
            
            // Initialize form validation
            initAppFormValidation('#editAppForm');
          }, 300);
        }
      },
      error: function () {
        toastr.error("Something went wrong! Please try again");
      }
    });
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
  })

  $(document).on('submit', '.modal[data-id="commonModal"] form', function(e) {
    e.preventDefault();

    var $form = $(this),
        formAction = $form.attr('action'),
        formData = $form.serialize();

    $.ajax({
        url: formAction,
        type: 'POST',
        data: formData,
        success: function(response) {
          if (response.status && response.redirect_url) {
            window.location.href = response.redirect_url;
          } else {
              $('.modal[data-id="commonModal"]').modal('hide');
              Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response.success_details || 'Updated successfully',
                confirmButtonText: 'OK'
              }).then(() => {
                location.reload();
              });
          }
        },
        error: function(xhr) {
          if (xhr.responseJSON && xhr.responseJSON.errors) {
              $.each(xhr.responseJSON.errors, function(key, value) {
                  toastr.error(value[0]);
              });
          } else {
              toastr.error("Something went wrong!");
          }
        }
    });
  });


  $(document).on('click', '.form-delete', function () {
    const externalApiCode = $(this).data('code');

    Swal.fire({
        title: 'Are you sure you want to delete this API details ?',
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
        $.ajax({
          url: '/external-api-delete/' + externalApiCode,
          method: 'POST',
          data: {
              _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) 
          {
            if(response.error) {
              toastr.error(response.error);
            } else {
              Swal.fire({
                title: response.success,
                text: response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(() => {
                  location.reload();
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

// Function to copy text to clipboard
function copyToClipboard(elementId) {
  // Get the text content from the element
  const element = document.getElementById(elementId);
  const textToCopy = element.textContent.trim();
  
  // Use the clipboard API if available
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(textToCopy)
      .then(() => {
        // Show feedback to the user
        showCopyNotification('Copied to clipboard!');
      })
      .catch((error) => {
        console.error('Failed to copy text: ', error);
        showCopyNotification('Failed to copy text');
      });
  } else {
    // Fallback for older browsers
    const textarea = document.createElement('textarea');
    textarea.value = textToCopy;
    textarea.style.position = 'fixed';  // Prevent scrolling to bottom
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    
    try {
      const successful = document.execCommand('copy');
      document.body.removeChild(textarea);
      if (successful) {
        showCopyNotification('Copied to clipboard!');
      } else {
        showCopyNotification('Failed to copy text');
      }
    } catch (err) {
      console.error('Failed to copy text: ', err);
      document.body.removeChild(textarea);
      showCopyNotification('Failed to copy text');
    }
  }
}

// Function to show a temporary notification
function showCopyNotification(message) {
  // Create notification element
  const notification = document.createElement('div');
  notification.textContent = message;
  notification.style.position = 'fixed';
  notification.style.bottom = '20px';
  notification.style.right = '20px';
  notification.style.padding = '10px 15px';
  notification.style.backgroundColor = '#4caf50';
  notification.style.color = 'white';
  notification.style.borderRadius = '4px';
  notification.style.zIndex = '9999';
  notification.style.opacity = '0';
  notification.style.transition = 'opacity 0.3s';
  
  // Add to document
  document.body.appendChild(notification);
  
  // Fade in
  setTimeout(() => {
    notification.style.opacity = '1';
  }, 10);
  
  // Remove after 2 seconds
  setTimeout(() => {
    notification.style.opacity = '0';
    setTimeout(() => {
      document.body.removeChild(notification);
    }, 300);
  }, 2000);
}

function toggleRemoveButtons() {
  const totalRows = $('#param-container .param-row').length;
  const removeButtons = $('.remove-param');

  if (totalRows <= 1) {
    removeButtons.prop('disabled', true);
  } else {
    removeButtons.prop('disabled', false);
  }
}

$(document).ready(function () {
  toggleRemoveButtons();
});

$(document).on('click', '#add-param-btn', function () {
  const paramCount = $('#param-container .input-group').length;

  if (paramCount >= 5) {
    toastr.error('You can only add up to 5 parameter rows.');
    return;
  }

  $.ajax({
    url: getParam,
    type: 'GET',
    success: function (response) {
      if (response.html) {
        $('#param-container').append(response.html);
        toggleRemoveButtons();
      }
    },
    error: function (xhr, status, error) {
      console.error("Error loading param row:", error);
      console.error("Response:", xhr.responseText);
    }
  });
});

$(document).on('click', '.remove-param', function () {
  $(this).closest('.param-row').remove();
  toggleRemoveButtons();
});

