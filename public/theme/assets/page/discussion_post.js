$(document).on('click', '.replyPersonal, #replyButton', function () {
  let personalReplyBox;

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



// $('#replyButton').on('click', function () {
//   let replyBox = $('.reply-box');

//   // If reply box already has content, toggle visibility
//   if (replyBox.children().length > 0) {
//       replyBox.toggle(); // Just toggle visibility
//   } else {
//       // Fetch content first
//       $.ajax({
//           url: replyRoute,
//           type: "GET",
//           dataType: "json",
//           success: function (response) {
//               if (response.success) {
//                   replyBox.html(response.html).show(); // Load content & show
//               }
//           },
//           error: function () {
//               alert("Something went wrong. Please try again.");
//           }
//       });
//   }
// });

// $('#replyPersonal').on('click', function () {
//   let personalReplyBox = $('.personal-reply-box');

//   // If personal reply box already has content, toggle visibility
//   if (personalReplyBox.children().length > 0) {
//       personalReplyBox.toggle();
//   } else {
//       $.ajax({
//           url: replyRoute,
//           type: "GET",
//           dataType: "json",
//           success: function (response) {
//               if (response.success) {
//                   personalReplyBox.html(response.html).show(); // Load content & show
//               }
//           },
//           error: function () {
//               alert("Something went wrong. Please try again.");
//           }
//       });
//   }
// });
