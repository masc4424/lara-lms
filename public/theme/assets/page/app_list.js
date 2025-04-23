$(document).ready(function() {

  // Check if 'hasSenderApp' is true or false and hide/show the button
  if (hasSenderApp) {
    $('#addNewApp').hide();  // Hide the button if 'hasSenderApp' is true
  } else {
    $('#addNewApp').show();  // Show the button if 'hasSenderApp' is false
  }

  $('#newAppButton').on('click', function () {
    var appType = $(this).attr('data-apptype');  // Retrieve the data-appType value
    var type = $(this).attr('data-type');        // Retrieve the data-type value

    console.log('appType', appType);
    console.log('type', type);


    openAppRegistrationModal(appType, type);  // Pass the values to the function
  });

  // App type tab click
  $(document).on('click', '#appTypeTabs .nav-link', function() {
    $('#appTypeTabs .nav-link').removeClass('active');
    $(this).addClass('active');
    
    currentAppType = $(this).data('app-type');
    loadFilteredApps(currentAppType, currentType);
  });
  
  // Sender/Receiver filter click
  $(document).on('click', '.type-filter', function() {
    $('.type-filter').removeClass('btn-primary').addClass('btn-outline-primary');
    $(this).removeClass('btn-outline-primary').addClass('btn-primary');
    
    currentType = $(this).data('type');
    loadFilteredApps(currentAppType, currentType);
  });
  
  // Function to load filtered apps
  function loadFilteredApps(appType, type) {
    // Show the loader
    $('#arivooLoader').show();
  
    // Optionally clear container while loading
    $('#appsContainer').empty();

    // Set dynamic title based on appType
    const title = appType === 'sso' ? 'SSO App Credentials' : 'REST API App Credentials';
    $('#dynamicTitle').text(title);
  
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
  
        // Load the content
        $('#appsContainer').html(response);
  
        // Set the "New" button visibility and its dynamic content
        updateNewButton(appType, type);
      },
      error: function() {
        // Hide the loader
        $('#arivooLoader').hide();
  
        // Show error message
        $('#appsContainer').html('<div class="col-12 text-center"><p class="text-danger">Failed to load apps. Please try again.</p></div>');
      }
    });
  }   

  // Function to dynamically update the "New" button based on appType and type
  function updateNewButton(appType, type) {
    // Hide or show the "New" button
    if (type === 's' && appType === 'sso') {
        $('#addNewApp').hide();  // Example: hide the button for specific conditions
    } else {
        $('#addNewApp').show();  // Show the button otherwise
    }

    // Update the button's text and data attributes dynamically based on type and appType
    if (type === 's' && appType === 'sso') {
        $('#newAppButton').text('New');
        $('#newAppButton').attr('data-type', 's');
        $('#newAppButton').attr('data-appType', 'sso');
    } else if (type === 'r' && appType === 'sso') {
        $('#newAppButton').text('New');
        $('#newAppButton').attr('data-type', 'r');
        $('#newAppButton').attr('data-appType', 'sso');
    } else if (type === 's' && appType === 'rest_api') {
        $('#newAppButton').text('New');
        $('#newAppButton').attr('data-type', 's');
        $('#newAppButton').attr('data-appType', 'rest_api');
    } else if (type === 'r' && appType === 'rest_api') {
        $('#newAppButton').text('New');
        $('#newAppButton').attr('data-type', 'r');
        $('#newAppButton').attr('data-appType', 'rest_api');
    } else {
        $('#newAppButton').text('New');
        $('#newAppButton').attr('data-type', 'd');
        $('#newAppButton').attr('data-appType', '');
    }
}
    
  // Handle Test API click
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
  
  // Handle Delete App click
  $(document).on('click', '.delete-app', function() {
    const appId = $(this).data('id');
    const appName = $(this).data('title');
    const csrfToken = $('meta[name="csrf-token"]').attr('content');  // Get CSRF token
  
    Swal.fire({
      title: 'Are you sure?',
      text: `Do you want to delete ${appName}?`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: deleteApp,
          type: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken  // Set token in headers
          },
          data: {
            id: appId
          },
          success: function(response) {
            if (response.success) {
              Swal.fire('Deleted!', `${appName} has been deleted.`, 'success').then(() => {
                loadFilteredApps(currentAppType, currentType);
              });
            } else {
              Swal.fire('Error!', response.message || 'Failed to delete app.', 'error');
            }
          },
          error: function() {
            Swal.fire('Error!', 'Failed to delete app. Please try again.', 'error');
          }
        });
      }
    });
  });  

  // Function to open the modal dynamically based on appType and type
  function openAppRegistrationModal(appType, type) {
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
            $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader); // You should define this loader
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
              }, 100);
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
        }
    });

    // Remove any previous form submit handler
    $(document).off('submit', '.modal[data-id="commonModal"] form#registerAppForm');

    $(document).on('submit', '.modal[data-id="commonModal"] form#registerAppForm', function(e) {
      e.preventDefault();
      
      // Get current app type and type from form inputs
      const appType = $(this).find('input[name="app_type"]').val();
      const type = $(this).find('input[name="type"]').val();
      
      // Ensure no duplicate CSRF input is added
      $(this).find('input[name="_token"]').remove();
      
      // Append CSRF token manually
      const csrfToken = $('meta[name="csrf-token"]').attr('content');
      $(this).append(`<input type="hidden" name="_token" value="${csrfToken}">`);
      
      // Serialize and send form data
      const formData = $(this).serialize();
      
      $.ajax({
          url: registerApp,
          type: 'POST',
          data: formData,
          success: function(response) {
              // Close modal
              $('.modal[data-id="commonModal"]').modal('hide');
              
              // Show success message
              Swal.fire('Success!', 'App registered successfully!', 'success').then(() => {
                  loadFilteredApps(appType, type);
              });
          },
          error: function(xhr) {
              // Extract the error message from the response
              let errorMessage = 'Something went wrong. Please try again.';
              
              if (xhr.responseJSON && xhr.responseJSON.error) {
                  errorMessage = xhr.responseJSON.error;
              } else if (xhr.responseJSON && xhr.responseJSON.message) {
                  errorMessage = xhr.responseJSON.message;
              }
              
              Swal.fire('Error!', errorMessage, 'error');
          }
      });
    });
  }

  $(document).on('click', '.dropdown-item:has(.ti-edit)', function () {
    const appId = $(this).data('id');
    const appType = $(this).data('app_type');  // make sure this is present in your HTML
    const type = $(this).data('type');         // make sure this is present in your HTML

    openEditModal({
        id: appId,
        app_type: appType,
        type: type
    });
  });

  // Function to open the edit modal with app details
  function openEditModal(app) {
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "get",
        url: getEditFormRoute, // You need to define this route in Laravel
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
      
              // Handle conditional receiver_code logic - make sure to use proper event delegation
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
              }, 300);
          }
        },
        error: function () {
            toastr.error("Something went wrong! Please try again");
        }
    });

    // Remove any previous handler
    $(document).off('submit', '.modal[data-id="commonModal"] form#editAppForm');

    // Add submit logic
    $(document).on('submit', '.modal[data-id="commonModal"] form#editAppForm', function (e) {
        e.preventDefault();

        const form = $(this);
        const appType = form.find('input[name="app_type"]').val();
        const type = form.find('input[name="type"]').val();

        // Ensure CSRF token is appended
        form.find('input[name="_token"]').remove();
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        form.append(`<input type="hidden" name="_token" value="${csrfToken}">`);

        const formData = form.serialize();

        $.ajax({
            url: updateAppRoute, // You must define this
            type: 'POST',
            data: formData,
            success: function (response) {
                $('.modal[data-id="commonModal"]').modal('hide');
                Swal.fire('Success!', 'App updated successfully!', 'success').then(() => {
                    loadFilteredApps(appType, type);
                });
            },
            error: function (xhr) {
                let errorMessage = 'Something went wrong. Please try again.';
                if (xhr.responseJSON?.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire('Error!', errorMessage, 'error');
            }
        });
    });
  }
});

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