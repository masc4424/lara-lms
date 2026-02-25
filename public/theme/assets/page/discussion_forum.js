'use strict';

//Datatable
$(function () {
  // initCkeditor('discussiondtl');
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
      parallelUploads: 1,
      maxFilesize: 5,
      maxFiles: 1,
      addRemoveLinks: true,
      acceptedFiles: ".jpg,.jpeg,.png",
      init: function() {
        this.on("maxfilesexceeded", function(file) {
          this.removeFile(file);
          toastr.error("You can only upload one file.");          
        });
      }

    });

  // validation
  $.validator.setDefaults({
    submitHandler: function(form, event) {
        event.preventDefault();
        var formData = new FormData(form);
        
        if (myDropzone && myDropzone.files) {
            myDropzone.files.forEach((file) => {
                formData.append('img', file);
            });
        }

        $.ajax({
            url: $(form).attr('action'),
            data: formData,
            processData: false,
            contentType: false,
            type: 'POST',
            success: function(response) {
              if (response.success) {
                Swal.fire({
                    title: 'Success',
                    text: response.message, // Showing success message
                    icon: 'success',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    },
                    buttonsStyling: false
                }).then(() => {
                    window.location = response.redirect;
                });
            }
            },
            error: function(xhr, status, error) {
              $('button[type="submit"]').prop('disabled', false);
                
                if (xhr.status === 422) {
                    const response = xhr.responseJSON;
                    let errorMessage = '';
                    
                    if (response.errors) {
                        errorMessage = Array.isArray(response.errors) 
                            ? response.errors.join('<br>') 
                            : Object.values(response.errors).flat().join('<br>');
                    }

                    Swal.fire({
                        title: 'Warning',
                        html: errorMessage,
                        icon: 'warning',
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        },
                        buttonsStyling: false
                    });
                } else {
                    // Handle other errors
                    toastr.error("Something went wrong! Please try again");
                }
            }
        });
    }
  });

  // form submit
  // $.validator.setDefaults({

  //   submitHandler: function(form){
  //     for(var instanceName in CKEDITOR.instances) {
  //       CKEDITOR.instances[ instanceName ].updateElement();
  //     }
  //     $.ajax({
  //       url: $(form).attr('action'),
  //       data: $(form).serialize(),
  //       type: 'POST',
  //       success: function(response) {
  //         $('.modal[data-id=""]').modal('hide');
  //         if(response.errors) {
  //           Swal.fire({
  //             title: 'Warning',commonModal,
  //             html:  ajaxError(response.errors),
  //             icon: 'warning',
  //             customClass: {
  //               confirmButton: 'btn btn-primary'
  //             },
  //             buttonsStyling: false
  //           });
  //         } else {
  //           Swal.fire({
  //             title: response.success,
  //             text:  response.success_details,
  //             icon: 'success',
  //             customClass: {
  //               confirmButton: 'btn btn-primary'
  //             },
  //             buttonsStyling: false
  //           }).then(() => {
  //             // Redirect after user clicks OK
  //             if(response.redirect_url) {
  //               window.location.href = response.redirect_url;
  //             }
  //           });
  //         } 
  //       },
  //       error: function(XMLHttpRequest, textStatus, errorThrown) {
  //         toastr.error("Something went wrong! Please try again");
  //       }
  //     });
  //   }
  // });

  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      }

    },
    messages: {
      name: {
        required: "Please enter title",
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
})

 // Get Form
// $(document).on('click', '.form-open', function() {
//   var title = $(this).data('title'),
//       ajaxFormUrl = $(this).data('action');
//   $.ajax({
//     headers: {
//     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//     },
//     type:"get",
//     url: ajaxFormUrl,
//     dataType : "json",
//     beforeSend:function(){ 
//       $('.modal[data-id="commonModal"] .modal-title').html(title);
//       $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
//       $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
//       $('.modal[data-id="commonModal"]').modal('show');
//     },
//     success:function(data){
//       if(data.error) {
//         toastr.error(data.error);
//         $('.modal[data-id="commonModal"]').modal('hide');
//       } else {
//         $('.modal[data-id="commonModal"] form').attr('action',data.action)
//         $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
//         $('.modal[data-id="commonModal"] .modal-body').html(data.html);
//         $('.modal[data-id="commonModal"]').modal('show');
//         loadModalSelect2();
//         loadDatePicker();
//         initCkeditor('discussioneditdtl');
//       }

//     },
//     error: function(XMLHttpRequest, textStatus, errorThrown) {
//       toastr.error("Something went wrong! Please try again");
//     }
    
//   });  
   
// })
// $('.like-btn').click(function () {
//   var forumPostId = $(this).data('forum-id');
  
//   $.ajax({
//       url: likeRoute,
//       type: 'POST',
//       data: {
//           forum_post_id: forumPostId,
//           _token: $('meta[name="csrf-token"]').attr('content')
//       },
//       success: function (response) {
//           if (response.success) {
//               // Update the like count in the UI
//               $('#like-count-' + forumPostId).text(response.total_likes);

//               // Optionally, you can send a success message if needed
//               if (response.liked) {
//                   console.log("You liked this post!");
//               } else {
//                   console.log("You unliked this post!");
//               }
//           } else {
//               alert(response.message);
//           }
//       },
//       error: function () {
//           alert("Something went wrong!");
//       }
//   });
// });
