'use strict';

//Datatable
$(function () {
  initCkeditor('discussiondtl');
})

 // Get Form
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
        initCkeditor('discussioneditdtl');
      }

    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
    
  });  
   
})
$('.like-btn').click(function () {
  var forumPostId = $(this).data('forum-id');
  
  $.ajax({
      url: likeRoute,
      type: 'POST',
      data: {
          forum_post_id: forumPostId,
          _token: $('meta[name="csrf-token"]').attr('content')
      },
      success: function (response) {
          if (response.success) {
              // Update the like count in the UI
              $('#like-count-' + forumPostId).text(response.total_likes);

              // Optionally, you can send a success message if needed
              if (response.liked) {
                  console.log("You liked this post!");
              } else {
                  console.log("You unliked this post!");
              }
          } else {
              alert(response.message);
          }
      },
      error: function () {
          alert("Something went wrong!");
      }
  });
});

$(document).on('submit', '.form-delete', function(event) {
  event.preventDefault();
  var termText = $(this).data('title'),
      action = $(this).attr('action'),
      data = $(this).serialize();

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
    if (result.value) {
      $.ajax({
        url: action,
        type: 'POST',
        data: data,
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(() => {
              location.reload(); 
            });
          } else {
            toastr.error(response.message);
          }
        },
        error: function() {
          toastr.error("Something went wrong! Please try again.");
        }
      });
    }
  });
});
