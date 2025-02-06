$('#replyButton, .replyPersonal').click(function () {
  let personalReplyBox;
  const forumPostId = $(this).data('forum-id'); // Get the forum_post_id from the button data attribute

  if (!forumPostId) {
      alert("Forum post ID is missing.");
      return;
  }

  if ($(this).hasClass('replyPersonal')) {
      // If clicked from within a card, find the closest reply box inside the card
      let card = $(this).closest('.card');
      personalReplyBox = card.find('.personal-reply-box');
  } else {
      // If clicked from the sidebar, find the first .personal-reply-box outside any card
      personalReplyBox = $('.container .personal-reply-box').last();
  }

  // If the reply box already has content, toggle visibility
  if (personalReplyBox.children().length > 0) {
      personalReplyBox.toggle();
  } else {
      // Send the forum_post_id in the query parameters
      $.ajax({
          url: replyRoute + '?forum_post_id=' + forumPostId,  // Add forum_post_id to the URL
          type: "GET",
          dataType: "json",
          success: function (response) {
              console.log(response);
              if (response.html) {
                  personalReplyBox.html(response.html).show(); // Load content & show
              }
          },
          error: function () {
              alert("Something went wrong. Please try again.");
          }
      });
  }
});
