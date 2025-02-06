$('#replyButton').on('click', function () {
  let personalReplyBox;
  


      // If clicked from the sidebar, find the first .personal-reply-box outside any card
  personalReplyBox = $('.container .personal-reply-box').last();
  

  // If the reply box already has content, toggle visibility
  if (personalReplyBox.children().length > 0) {
      personalReplyBox.toggle();
  } else {
      $.ajax({
          url: replyRoute,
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

