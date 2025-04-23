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
    $('#appsContainer').html('<div class="col-12 text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
    
    $.ajax({
      url: fetchFilteredApps,
      type: 'GET',
      data: { 
        app_type: appType,
        type: type
      },
      success: function(response) {
        $('#appsContainer').html(response);

        // Set the "New" button visibility and its dynamic content
        updateNewButton(appType, type);
      },
      error: function() {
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
    let modalContent = '';

    // Generate form content based on appType and type
    if (appType === 'sso' && type === 's') {
        modalContent = `
            <form id="registerAppForm"> 
                <input type="hidden" name="app_type" value="${appType}">
                <input type="hidden" name="type" value="${type}">
                <div class="mb-3">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" name="app_name" placeholder="Enter App Name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Callback URL (Optional)</label>
                    <input type="url" class="form-control" name="callback_url" placeholder="Enter Callback URL">
                </div>
            </form>
        `;
    } else if (appType === 'sso' && type === 'r') {
        modalContent = `
            <form id="registerAppForm">
                <input type="hidden" name="app_type" value="${appType}">
                <input type="hidden" name="type" value="${type}">
                <div class="mb-3">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" name="app_name" placeholder="Enter App Name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Receiver Secret</label>
                    <input type="text" class="form-control" name="register_key" placeholder="Enter Receiver Secret" required>
                </div>
            </form>
        `;
    } else if (appType === 'rest_api' && type === 's') {
        modalContent = `
            <form id="registerAppForm">
                <input type="hidden" name="app_type" value="${appType}">
                <input type="hidden" name="type" value="${type}">
                <div class="mb-3">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" name="app_name" placeholder="Enter App Name" required>
                </div>
            </form>
        `;
    } else if (appType === 'rest_api' && type === 'r') {
        modalContent = `
            <form id="registerAppForm">
                <input type="hidden" name="app_type" value="${appType}">
                <input type="hidden" name="type" value="${type}">
                <div class="mb-3">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" name="app_name" placeholder="Enter App Name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Receiver Secret</label>
                    <input type="text" class="form-control" name="register_key" placeholder="Enter Receiver Secret" required>
                </div>
            </form>
        `;
    }

    // Show the modal
    Swal.fire({
        title: 'Register App',
        html: modalContent + `
            <button id="registerAppBtn" class="btn btn-primary mt-3">Register</button>
        `,
        showConfirmButton: false,
        showCloseButton: true
    });

    // Remove any previous click handler
    $(document).off('click', '#registerAppBtn');

    // Handle form submit
    $(document).on('click', '#registerAppBtn', function () {
        const form = $('#registerAppForm');

        // Ensure no duplicate CSRF input is added
        form.find('input[name="_token"]').remove();

        // Append CSRF token manually
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        form.append(`<input type="hidden" name="_token" value="${csrfToken}">`);

        // Serialize and send form data
        const formData = form.serialize();

        $.ajax({
            url: registerApp, // Replace with your actual route
            type: 'POST',
            data: formData,
            success: function (response) {
                Swal.fire('Success!', 'App registered successfully!', 'success').then(() => {
                    loadFilteredApps(appType, type);
                });
            },
            error: function () {
                Swal.fire('Error!', 'Something went wrong. Please try again.', 'error');
            }
        });
    });
  }

  $(document).on('click', '.dropdown-item:has(.ti-edit)', function() {
    const appId = $(this).data('id');
    const appName = $(this).data('title');
    
    // Fetch app details to populate the edit form
    $.ajax({
        url: getAppDetailsRoute, // You'll need to define this route in your Laravel app
        type: 'GET',
        data: { id: appId },
        success: function(app) {
            openEditModal(app);
        },
        error: function() {
            Swal.fire('Error!', 'Failed to fetch app details.', 'error');
        }
    });
  });

  // Function to open the edit modal with app details
  function openEditModal(app) {
    let modalContent = '';
    
    // Generate form content based on app type and type
    if (app.app_type === 'sso' && app.type === 's') {
        modalContent = `
            <form id="editAppForm"> 
                <input type="hidden" name="app_id" value="${app.id}">
                <input type="hidden" name="app_type" value="${app.app_type}">
                <input type="hidden" name="type" value="${app.type}">
                <div class="mb-3">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" name="app_name" value="${app.name}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Callback URL</label>
                    <input type="url" class="form-control" name="callback_url" value="${app.redirect === 'N/A' ? '' : app.redirect}">
                </div>
            </form>
        `;
    } else if (app.app_type === 'sso' && app.type === 'r') {
        modalContent = `
            <form id="editAppForm">
                <input type="hidden" name="app_id" value="${app.id}">
                <input type="hidden" name="app_type" value="${app.app_type}">
                <input type="hidden" name="type" value="${app.type}">
                <div class="mb-3">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" name="app_name" value="${app.name}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Receiver Secret</label>
                    <input type="text" class="form-control" name="register_key" value="${app.reciver_secret}" required>
                </div>
            </form>
        `;
    } else if (app.app_type === 'rest_api' && app.type === 's') {
        modalContent = `
            <form id="editAppForm">
                <input type="hidden" name="app_id" value="${app.id}">
                <input type="hidden" name="app_type" value="${app.app_type}">
                <input type="hidden" name="type" value="${app.type}">
                <div class="mb-3">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" name="app_name" value="${app.name}" required>
                </div>
            </form>
        `;
    } else if (app.app_type === 'rest_api' && app.type === 'r') {
        modalContent = `
            <form id="editAppForm">
                <input type="hidden" name="app_id" value="${app.id}">
                <input type="hidden" name="app_type" value="${app.app_type}">
                <input type="hidden" name="type" value="${app.type}">
                <div class="mb-3">
                    <label class="form-label">App Name</label>
                    <input type="text" class="form-control" name="app_name" value="${app.name}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Receiver Secret</label>
                    <input type="text" class="form-control" name="register_key" value="${app.reciver_secret}" required>
                </div>
            </form>
        `;
    }

    // Show the modal
    Swal.fire({
        title: 'Edit App',
        html: modalContent + `
            <button id="updateAppBtn" class="btn btn-primary mt-3">Update</button>
        `,
        showConfirmButton: false,
        showCloseButton: true
    });

    // Remove any previous click handler
    $(document).off('click', '#updateAppBtn');

    // Handle form submit
    $(document).on('click', '#updateAppBtn', function () {
        const form = $('#editAppForm');
        
        // Ensure no duplicate CSRF input is added
        form.find('input[name="_token"]').remove();

        // Append CSRF token manually
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        form.append(`<input type="hidden" name="_token" value="${csrfToken}">`);

        // Serialize and send form data
        const formData = form.serialize();

        $.ajax({
            url: updateAppRoute, // You'll need to define this route in your Laravel app
            type: 'POST',
            data: formData,
            success: function (response) {
                Swal.fire('Success!', 'App updated successfully!', 'success').then(() => {
                    // Reload the apps list with current filters
                    loadFilteredApps(app.app_type, app.type);
                });
            },
            error: function (xhr) {
                let errorMessage = 'Something went wrong. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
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