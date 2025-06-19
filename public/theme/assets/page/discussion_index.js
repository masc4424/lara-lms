
'use strict';

//Datatable
$(function () {
 
  loadDatePicker();
  loadSelect2();


});

$('.like-btn').click(function () {
    var forumPostId = $(this).data('forum-id');
    var likeButton = $(this);
    
    $.ajax({
        url: likeRoute,
        type: 'POST',
        data: {
            forum_post_id: forumPostId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            if (response.success) {
                if (response.user_has_liked) {
                    likeButton.removeClass('text-secondary').addClass('badge bg-label-warning p-2 px-3 rounded-pill');
                    likeButton.html('<i class="fa fa-thumbs-up"></i> <small>Liked</small>');
                } else {
                    likeButton.removeClass('badge bg-label-warning p-2 px-3 rounded-pill').addClass('text-secondary');
                    likeButton.html('<i class="text-black fs-5 ti ti-thumb-up"></i>');
                }
                
                $('.liked-users-' + forumPostId).text(response.liked_users_text);
                
                var imageContainer = $('.liked-users-' + forumPostId).parent().find('img');
                var avatarContainer = $('.liked-users-' + forumPostId).parent().find('.avatar:not(img.avatar)');
                
                if (response.total_likes > 0) {
                    if (response.liker_image) {
                        var tempImg = new Image();
                        tempImg.onload = function() {
                            avatarContainer.remove(); 
                            
                            if (imageContainer.length) {
                                imageContainer.attr('src', AWS_PATH_SHOW + response.liker_image);
                            } else {
                                var newImage = $('<img>').attr({
                                    'src': AWS_PATH_SHOW + response.liker_image,
                                    'alt': 'user-avatar',
                                    'class': 'avatar me-2 rounded-circle',
                                    'id': 'uploadedAvatar',
                                    'style': 'width:20px; height:20px'
                                });
                                $('.liked-users-' + forumPostId).parent().prepend(newImage);
                            }
                        };
                        
                        tempImg.onerror = function() {
                            createDefaultAvatar();
                        };
                        
                        tempImg.src = AWS_PATH_SHOW + response.liker_image;
                    } else {
                        createDefaultAvatar();
                    }
                } else {
                    imageContainer.remove();
                    avatarContainer.remove();
                }
                
                function createDefaultAvatar() {
                    imageContainer.remove();
                    
                    if (avatarContainer.length === 0) {
                        var firstLetter = response.liker_name ? response.liker_name.charAt(0).toUpperCase() : 'U';
                        var defaultAvatar = $('<div>').attr({
                            'class': 'avatar me-2 rounded-circle avatar_size',
                            'id': 'uploadedAvatar',
                            'style': 'width:20px; height:20px; display:flex; align-items:center; justify-content:center; background-color:#' + generateColorCode(firstLetter) + '; color:white; font-size:10px;'
                        }).text(firstLetter);
                        
                        $('.liked-users-' + forumPostId).parent().prepend(defaultAvatar);
                    }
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

function generateColorCode(letter) {
    var hash = 0;
    if (letter.length === 0) return hash.toString(16).padStart(6, '0');
    
    hash = letter.charCodeAt(0);
    var r = (hash * 11) % 150 + 50;
    var g = (hash * 13) % 150 + 50;
    var b = (hash * 17) % 150 + 50;
    
    return ((r << 16) | (g << 8) | b).toString(16).padStart(6, '0');
}


// $('.like-btn').click(function () {
//     var forumPostId = $(this).data('forum-id');
//     var likeButton = $(this); // Store reference to the clicked button
//     console.log('here ',AWS_PATH_SHOW);
    
//     $.ajax({
//         url: likeRoute,
//         type: 'POST',
//         data: {
//             forum_post_id: forumPostId,
//             _token: $('meta[name="csrf-token"]').attr('content')
//         },
//         success: function (response) {
//             if (response.success) {
//                 // Update the like button appearance
//                 if (response.user_has_liked) {
//                     // User has liked the post
//                     likeButton.removeClass('text-secondary').addClass('badge bg-label-warning p-2 px-3 rounded-pill');
//                     likeButton.html('<i class="fa fa-thumbs-up"></i> <small>Liked</small>');
//                 } else {
//                     // User has unliked the post
//                     likeButton.removeClass('badge bg-label-warning p-2 px-3 rounded-pill').addClass('text-secondary');
//                     likeButton.html('<i class="text-black fs-5 ti ti-thumb-up"></i>');
//                 }
                
//                 // Update the likers text
//                 $('.liked-users-' + forumPostId).text(response.liked_users_text);
                
//                 // Get the liker image container
//                 var imageContainer = $('.liked-users-' + forumPostId).parent().find('img');
                
//                 // Handle profile image update
//                 if (response.total_likes > 0) {
//                     if (response.liker_image) {
//                         // If user has image
//                         if (imageContainer.length) {
//                             // Update existing image
//                             imageContainer.attr('src', AWS_PATH_SHOW  + response.liker_image);
//                         } else {
//                             // Create new image
//                             var newImage = $('<img>').attr({
//                                 'src': AWS_PATH_SHOW + response.liker_image,
//                                 'alt': 'user-avatar',
//                                 'class': 'avatar me-2 rounded-circle',
//                                 'id': 'uploadedAvatar',
//                                 'style': 'width:20px; height:20px'
//                             });
//                             $('.liked-users-' + forumPostId).parent().prepend(newImage);
//                         }
//                     } else {
//                         // Handle default avatar
//                         // You would need to handle this according to your application's method
//                         // of creating default avatars
//                     }
//                 } else {
//                     // No likes, remove image
//                     imageContainer.remove();
//                 }
//             } else {
//                 alert(response.message);
//             }
//         },
//         error: function () {
//             alert("Something went wrong!");
//         }
//     });
//  });

$(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var $form = $(this);
    var termText = $form.data('title'),
        action = $form.attr('action'),
        data = $form.serialize();
  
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
                text: response.success_details,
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
      } else {
        // Re-enable the button when "No" is clicked
        $form.find('button[type="submit"]').prop('disabled', false);
      }
    });
});
  

$('#replyButton, .replyPersonal').click(function () {
  let button = $(this);
  const forumPostId = button.data('forum-id');
  const parentCommentId = button.data('comment-id') || 0;

  if (!forumPostId) {
      alert("Forum post ID is missing.");
      return;
  }
  let personalReplyBox;

  if (button.attr('id') === 'replyButton') {
      // personalReplyBox = $('.container-reply .personal-reply-box').last();
      personalReplyBox = button.closest('.card').find('.personal-reply-box');
  } else {
      personalReplyBox = button.closest('.accordion-body').find('.personal-reply-box').first();
  }

  if (personalReplyBox.children().length > 0) {
      personalReplyBox.toggle();
      if (!personalReplyBox.is(':visible')) {
          personalReplyBox.find('textarea').val('');
          personalReplyBox.find('.emojionearea-editor').empty();
          $('#audioBlobInput').val('');
          let audioPlayer = $('#audioPlayer');
          audioPlayer.attr('src', '').hide();
      }
  } else {
      $.ajax({
          url: replyRoute + '?forum_post_id=' + forumPostId + '&parent_forum_post_comment=' + parentCommentId,
          type: "GET",
          dataType: "json",
          success: function (response) {
              if (response.html) {
                  personalReplyBox.html(response.html).show();
                  $('#parentCommentId').val(parentCommentId);

                  // Load emoji CSS if not already loaded
                  if (!$("link[href='" + emojiCSS + "']").length) {
                      $("<link/>", {
                          rel: "stylesheet",
                          type: "text/css",
                          href: emojiCSS
                      }).appendTo("head");
                  }

                  // Load emoji JS and initialize
                  $.getScript(emojiJS, function () {
                      setTimeout(function () {
                          let commentInput = personalReplyBox.find("#commentInput");
                          if (commentInput.length && !commentInput.hasClass("emoji-initialized")) {
                              commentInput.addClass("emoji-initialized");
                              commentInput.emojioneArea({
                                  pickerPosition: "bottom",
                                  tonesStyle: "bullet",
                                  autocomplete: false,
                                  inline: false,
                                  shortnames: true
                              });
                          }
                      }, 500);
                  });

                  // Initialize audio recording functionality
                  let mediaRecorder;
                  let audioChunks = [];
                  let isPaused = false;

                  const recordBtn = personalReplyBox.find("#record")[0];
                  const pauseBtn = personalReplyBox.find("#pause")[0];
                  const resumeBtn = personalReplyBox.find("#resume")[0];
                  const stopBtn = personalReplyBox.find("#stop")[0];
                  const reRecordBtn = personalReplyBox.find("#reRecord")[0];
                  const audioPlayer = personalReplyBox.find("#audioPlayer")[0];
                  const recordingScreen = personalReplyBox.find("#recordingScreen")[0];
                  const loadingStatus = personalReplyBox.find("#loadingStatus")[0];

                  if (recordBtn) {
                      recordBtn.addEventListener("click", async () => {
                          try {
                              recordingScreen.style.display = 'inline-flex';
                              recordBtn.style.display = 'none';
                              let stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                              mediaRecorder = new MediaRecorder(stream);

                              mediaRecorder.start();
                              audioChunks = [];

                              mediaRecorder.ondataavailable = event => {
                                  audioChunks.push(event.data);
                              };

                              mediaRecorder.onstop = () => {
                                  let audioBlob = new Blob(audioChunks, { type: "audio/mp3" });
                                  let audioUrl = URL.createObjectURL(audioBlob);
                                  audioPlayer.src = audioUrl;
                                  audioPlayer.style.display = 'block';

                                  // Convert blob to base64
                                  let reader = new FileReader();
                                  reader.readAsDataURL(audioBlob);
                                  reader.onloadend = function() {
                                      personalReplyBox.find('#audioBlobInput').val(reader.result);
                                  };
                              };

                              recordBtn.disabled = true;
                              pauseBtn.disabled = false;
                              stopBtn.disabled = false;
                          } catch (err) {
                              console.error("Error accessing microphone:", err);
                              alert("Unable to access microphone. Please check your permissions.");
                          }
                      });
                  }

                  if (pauseBtn) {
                      pauseBtn.addEventListener("click", () => {
                          if (mediaRecorder && mediaRecorder.state === "recording") {
                              mediaRecorder.pause();
                              isPaused = true;
                              pauseBtn.disabled = true;
                              resumeBtn.disabled = false;
                              pauseBtn.style.display = 'none';
                              resumeBtn.style.display = 'block';
                              loadingStatus.innerHTML = 'Paused';
                          }
                      });
                  }

                  if (resumeBtn) {
                      resumeBtn.addEventListener("click", () => {
                          if (mediaRecorder && mediaRecorder.state === "paused") {
                              mediaRecorder.resume();
                              isPaused = false;
                              resumeBtn.disabled = true;
                              pauseBtn.disabled = false;
                              resumeBtn.style.display = 'none';
                              pauseBtn.style.display = 'block';
                              loadingStatus.innerHTML = '<span class="spinner-grow me-1" role="status" aria-hidden="true"></span> Recording...';
                          }
                      });
                  }

                  if (stopBtn) {
                      stopBtn.addEventListener("click", () => {
                          if (mediaRecorder) {
                              mediaRecorder.stop();
                              recordBtn.disabled = false;
                              pauseBtn.disabled = true;
                              resumeBtn.disabled = true;
                              stopBtn.disabled = true;
                              reRecordBtn.disabled = false;
                              recordingScreen.style.display = 'none';
                              reRecordBtn.style.display = 'block';

                              // Stop all tracks in the stream
                              mediaRecorder.stream.getTracks().forEach(track => track.stop());
                          }
                      });
                  }

                  if (reRecordBtn) {
                      reRecordBtn.addEventListener("click", () => {
                          audioPlayer.src = "";
                          personalReplyBox.find('#audioBlobInput').val('');
                          reRecordBtn.disabled = true;
                          recordBtn.disabled = false;
                          recordBtn.style.display = 'block';
                          reRecordBtn.style.display = 'none';
                          audioPlayer.style.display = 'none';
                      });
                  }

                  // Handle form submission
                  personalReplyBox.find('form').on('submit', function(e) {
                      e.preventDefault();
                      
                      let formData = new FormData(this);
                      
                      $.ajax({
                          url: $(this).attr('action'),
                          type: 'POST',
                          data: formData,
                          processData: false,
                          contentType: false,
                          headers: {
                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          },
                          success: function(response) {
                              // Clear form and reset UI
                              personalReplyBox.find('#commentInput').val('');
                              personalReplyBox.find('.emojionearea-editor').empty();
                              personalReplyBox.find('#audioBlobInput').val('');
                              personalReplyBox.find('#audioPlayer').attr('src', '').hide();
                              personalReplyBox.find('#record').show();
                              personalReplyBox.find('#reRecord').hide();
                              personalReplyBox.find('#recordingScreen').hide();

                              // Reload page to show new comment
                              location.reload();
                          },
                          error: function(xhr) {
                              let errorMessage = 'An error occurred while posting your comment.';
                              if (xhr.responseJSON && xhr.responseJSON.error) {
                                  errorMessage = xhr.responseJSON.error;
                              }
                              alert(errorMessage);
                          }
                      });
                  });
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
function showFullDescription(id) {
  document.getElementById('short-desc-' + id).style.display = 'none';
  document.getElementById('full-desc-' + id).style.display = 'block';
}

function showShortDescription(id) {
  document.getElementById('full-desc-' + id).style.display = 'none';
  document.getElementById('short-desc-' + id).style.display = 'block';
}
$('#search').on('click', function(e) {
    e.preventDefault(); // Stop the page from refreshing
    let url = $(this).data('url');
    let creator = $('#creator').val();
    let start_on = $('#start_on').val();
    let end_at = $('#end_at').val();
    let topics = $('#topics').val();
    document.getElementById("arivooLoader").style.display = "flex";

    $.ajax({
        url: url,
        type: 'GET',
        data: {
            creator: creator,
            start_on: start_on,
            end_at: end_at,
            topics: topics,
            ajax: true // Add this to ensure the ajax parameter is sent
        },
        success: function(response) {
            let newContent = $(response).find('#discussion-container').html();
            if ($.trim(newContent) === '') {
                $('#discussion-container').html(`
 
                    <div class="card text-center mt-3">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center pb-2">
                            <h5>No Discussion Found</h5>
                            <img src="${assetUrl}" alt="No discussions found" class="img-fluid mb-4" style="width: 100px;">
                        </div>
                    </div>
                `);
            } else {
                $('#discussion-container').html(newContent);
            }
            document.getElementById("arivooLoader").style.display = "none";
        },
        error: function() {
            alert('Something went wrong!');
            document.getElementById("arivooLoader").style.display = "none";
        }
    });
});


$('.follow-btn').click(function () {
    let forumPostId = $(this).data('forum-id');
    let button = $(this);

    $.ajax({
        url: followRoute,
        type: 'POST',
        data: {
            forum_post_id: forumPostId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.user_has_followed) {
                button.html('<small>Followed</small>');
                button.addClass('badge bg-label-warning  p-2 px-3 rounded-pill text-warning');
                button.removeClass('text-body');
            } else {
                button.html('<small>Follow</small>');
                button.removeClass('badge bg-label-warning p-2 px-3 rounded-pill text-warning');
                button.addClass('text-body');
            }
        },
        error: function() {
            alert('Something went wrong! Please try again.');
        }
    });
});

$('.reset').on('click', function(e) {
    e.preventDefault();
    $('#creator').val('').trigger('change');
    $('#start_on').val('');
    $('#end_at').val('');
  
    document.querySelector('#topics').value = '';
    const tagify = document.querySelector('#topics')._tagify;
    if (tagify) {
        tagify.removeAllTags();
    }
    
  
    window.location.href = $(this).attr('href') || window.location.pathname;
});


// $(document).on('click', '#following-button', function(e) {
//     e.preventDefault();

//     $.ajax({
//         url: followingRoute,
//         type: 'GET',
//         success: function(response) {
//             $('#discussion-container').html(response);
//         },
//         error: function(xhr) {
//             console.log('Error:', xhr);
//         }
//     });
// });



