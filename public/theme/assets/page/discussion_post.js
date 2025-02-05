$('#replyButton').on('click', function () {
  let replyBox = $('.reply-box');

  // If reply box already has content, toggle visibility
  if (replyBox.children().length > 0) {
      replyBox.toggle(); // Just toggle visibility
  } else {
      // Fetch content first
      $.ajax({
          url: replyRoute,
          type: "GET",
          dataType: "json",
          success: function (response) {
              if (response.success) {
                  replyBox.html(response.html).show(); // Load content & show
              }
          },
          error: function () {
              alert("Something went wrong. Please try again.");
          }
      });
  }
});

$('#replyPersonal').on('click', function () {
  let personalReplyBox = $('.personal-reply-box');

  // If personal reply box already has content, toggle visibility
  if (personalReplyBox.children().length > 0) {
      personalReplyBox.toggle();
  } else {
      $.ajax({
          url: replyRoute,
          type: "GET",
          dataType: "json",
          success: function (response) {
              if (response.success) {
                  personalReplyBox.html(response.html).show(); // Load content & show
              }
          },
          error: function () {
              alert("Something went wrong. Please try again.");
          }
      });
  }
});
