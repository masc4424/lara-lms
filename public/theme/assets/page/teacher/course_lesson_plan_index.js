'use strict';

//Datatable
$(function () {

  $(document).on('submit', '.course-lesson-form-delete', function(event) {
    event.preventDefault();
    console.log('Form submission detected');
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    console.log('Action URL:', action);
    console.log('Form data:', data);
    Swal.fire({
      title: 'Are you sure ? All the lesson plans will be removed from the routines. You again have to map it from the start.',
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

      if (result.dismiss === Swal.DismissReason.cancel) {
    //alert('Cancelled!');
      $('.course-lesson-form-delete button').prop('disabled', false);
    }

      if (result.value) {
        $.ajax({
          url: action,
          data: data,
          type: 'POST',
          success: function(response) {
            if(response.status == 'true')
            {
              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then((result) => {
                if (result.isConfirmed) {
                  location.reload(); // This reloads the current page
                }
              }); 
            }
            else if(response.status == 'countfalse')
            {
              $('.course-lesson-form-delete button').prop('disabled', false);
              toastr.error(response.error);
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
