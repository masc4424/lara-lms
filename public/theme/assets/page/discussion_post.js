$('#replyButton, .replyPersonal').click(function () {
  let personalReplyBox;
  const forumPostId = $(this).data('forum-id');
  const parentCommentId = $(this).data('comment-id') || 0; 

  if (!forumPostId) {
      alert("Forum post ID is missing.");
      return;
  }

  if ($(this).hasClass('replyPersonal')) {
     
      let card = $(this).closest('.card');
      personalReplyBox = card.find('.personal-reply-box');
  } else {
     
      personalReplyBox = $('.container-reply .personal-reply-box').last();
  }

  
  if (personalReplyBox.children().length > 0) {
      personalReplyBox.toggle();
  } else {
      $.ajax({
          url: replyRoute + '?forum_post_id=' + forumPostId + '&parent_forum_post_comment=' + parentCommentId, 
          type: "GET",
          dataType: "json",
          success: function (response) {
              console.log(response);
              if (response.html) {
                  personalReplyBox.html(response.html).show();
                  
                  $('#parentCommentId').val(parentCommentId);
              }
          },
          error: function () {
              alert("Something went wrong. Please try again.");
          }
      });
  }
});


$('#commentForm').submit(function () {
  if ($('#parentCommentId').val() === "0") {
      $('#parentCommentId').val(0);
  }
});



