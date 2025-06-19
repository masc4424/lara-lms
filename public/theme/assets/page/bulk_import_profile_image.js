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
      maxFilesize: 50,
      maxFiles: 1,
      addRemoveLinks: true,
      init: function() {
        this.on("addedfile", function(file) {
          if (file.type !== "application/zip" && file.name.slice(-4).toLowerCase() !== ".zip") {
            this.removeFile(file);
            toastr.error("Only ZIP files are allowed.");
          }
        });

        this.on("maxfilesexceeded", function(file) {
          this.removeFile(file);
          toastr.error("You can only upload one file.");          
        });
        
      }

    });

    // Form validation
    $.validator.setDefaults({
      submitHandler: function(form, event){
        event.preventDefault();
        for(var instanceName in CKEDITOR.instances) {
          CKEDITOR.instances[ instanceName ].updateElement();
        }
        var formData = new FormData(form);
        myDropzone.files.forEach((file, index) => {
            formData.append('file', file);
        });
        $.ajax({
          url: $(form).attr('action'),
          data: formData,
          processData: false,
          contentType: false,
          type: 'POST',
          success: function(response) {
            
            if(response.errors) {
              $('#publish-button').prop('disabled', false);
              Swal.fire({
                title: 'Warning',
                html:  ajaxError(response.errors),
                icon: 'warning',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              });
            } else {
              myDropzone.removeAllFiles(true);
              $('#publish-button').prop('disabled', false);
              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(function() {
                if(response.success)
                {
                  window.location = response.redirect_url;
                }
                
              });
            } 
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
            $('#publish-button').prop('disabled', false);
          }
        });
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