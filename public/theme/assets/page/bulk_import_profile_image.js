'use strict';

//Datatable
$(function () {

  loadSelect2();

    const previewTemplate = `<div class="dz-preview dz-file-preview">
      <div class="dz-details">
        <div class="dz-thumbnail">
          <img data-dz-thumbnail>
          <span class="dz-nopreview">No preview</span>
          <div class="dz-success-mark"></div>
          <div class="dz-error-mark"></div>
          <div class="dz-error-message"><span data-dz-errormessage></span></div>
          <div class="progress">
            <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" data-dz-uploadprogress></div>
          </div>
        </div>
        <div class="dz-filename" data-dz-name></div>
        <div class="dz-size" data-dz-size></div>
      </div>
      </div>`;

      var myDropzone = new Dropzone("#dropzone-multi", {
      url: "/upload",
      //autoProcessQueue: false, // Prevents automatic upload
      // Add other Dropzone configurations as needed
      previewTemplate: previewTemplate,
      parallelUploads: 100,
      maxFilesize: 5,
      maxFiles: 100,
      addRemoveLinks: true,
      init: function() {
        this.on("maxfilesexceeded", function(file) {
          this.removeFile(file);
          toastr.error("You can only upload 100 file.");          
        });
      }

    });

    // validation
    $.validator.setDefaults({
      submitHandler: function(form, event) {
        event.preventDefault();
      
        // Use FormData to submit files one by one to ensure correct filename association
        const formAction = $(form).attr('action');
        const totalFiles = myDropzone.files.length;
        let processedCount = 0;
        let successCount = 0;
        let errorMessages = [];
        let fileResults = {};
        
        // Disable submit button to prevent multiple submissions
        $('#publish-button, #submit').prop('disabled', true);
        
        // Process each file individually with delay between requests
        function processNextFile(index) {
          if (index >= totalFiles) {
            // All files processed
            $('#publish-button, #submit').prop('disabled', false);            
            if (errorMessages.length > 0) {
              Swal.fire({
                title: 'Warning',
                html: errorMessages.join('<br>'),
                icon: 'warning',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              });
            } 
            
            if (successCount > 0) {
              Swal.fire({
                title: 'Success',
                text: successCount + ' images were processed successfully.',
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(() => {
                // Reset form only after confirmation
                myDropzone.removeAllFiles(true);
                $('#user-form')[0].reset();
              });
            }
            
            return;
          }
          
          const file = myDropzone.files[index];
          const formData = new FormData();
          formData.append('_token', $('input[name="_token"]').val());
          
          // Clean filename before sending
          const cleanFileName = file.name.trim();
          
          // Create a new clean File object
          const cleanFile = new File([file], cleanFileName, {
            type: file.type,
            lastModified: file.lastModified
          });
          
          formData.append('file', cleanFile);
          
          setTimeout(() => {
            $.ajax({
              url: formAction,
              data: formData,
              processData: false,
              contentType: false,
              type: 'POST',
              success: function(response) {
                processedCount++;
                
                const fileId = cleanFileName.split('.')[0];
                fileResults[fileId] = response.success ? 'Success' : 'Failed';
                
                if (response.success) {
                  successCount++;
                }
                
                if (response.errors) {
                  if (Array.isArray(response.errors)) {
                    errorMessages = errorMessages.concat(response.errors);
                  } else {
                    errorMessages.push(response.errors);
                  }
                }
                
                // Process next file with delay
                setTimeout(() => processNextFile(index + 1), 500);
              },
              error: function(XMLHttpRequest) {
                processedCount++;
                
                const fileId = cleanFileName.split('.')[0];
                fileResults[fileId] = 'Error';
                                
                if (XMLHttpRequest.responseJSON && XMLHttpRequest.responseJSON.errors) {
                  errorMessages.push('Error with file ' + cleanFileName + ': ' + XMLHttpRequest.responseJSON.errors);
                } else {
                  errorMessages.push('Error uploading file: ' + cleanFileName);
                }
                
                setTimeout(() => processNextFile(index + 1), 500);
              }
            });
          }, 500);
        }
        
        // Start processing if there are files
        if (totalFiles > 0) {
          processNextFile(0);
        } else {
          toastr.error("Please select files to upload.");
          $('#publish-button, #submit').prop('disabled', false);
        }
      }
    });

    $('#user-form').validate({
      rules: {
        msg_title: {
          required: true,
        },
        msg_body: {
          required: true,
        },
        send_date_time: {
          required: true,
        },
      },
      messages: {
        msg_title: {
          required: "Please enter title",
        },
        msg_body: {
          required: "Please select a section",
        },
        send_date_time: {
          required: "Please choose publish date",
        },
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
});