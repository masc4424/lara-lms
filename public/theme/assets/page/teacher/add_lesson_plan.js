'use strict';
$(function () {
  $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    
    var form = $(this);
    var termText = form.find("button[data-title]").data('title');
    var action = form.attr('action');
    var data = form.serialize();
    
    Swal.fire({
      title: 'Are you sure you want to delete ' + termText + ' ?',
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
      if (result.isConfirmed) {
        $.ajax({
          url: action,
          type: 'POST',
          data: data,
          success: function(response) {
            if (response.status === 'true') {
              Swal.fire({
                title: response.success,
                text: response.success_details,
                icon: 'success',
                customClass: { confirmButton: 'btn btn-primary' },
                buttonsStyling: false
              }).then(() => {
                location.reload(); // Refresh page after deletion
              });
            } else {
              toastr.error(response.error);
            }
          },
          error: function() {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });
  });

  $(document).on('click', '.side_modal_open', function() {
    //var title = $(this).data('title'),
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){         
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })
});
