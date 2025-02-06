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
      }

    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
    
  });  
   
})
$('.like-btn').click(function () {
  var forumPostId = $(this).data('forum-id');
  console.log("Liking post ID:", forumPostId); // Debugging log

  $.ajax({
      url: likeRoute,
      type: 'POST',
      data: {
          forum_post_id: forumPostId,
          _token: $('meta[name="csrf-token"]').attr('content')
      },
      success: function (response) {
          if (response.success) {
              $('#like-count-' + forumPostId).text(response.total_likes);
          } else {
              alert(response.message);
          }
      },
      error: function () {
          alert("Something went wrong!");
      }
  });
});


