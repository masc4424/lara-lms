$(document).ready(function () {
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
          let commentInput = $("#commentInput");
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

  const recordBtn = $("#record")[0];
  const pauseBtn = $("#pause")[0];
  const resumeBtn = $("#resume")[0];
  const stopBtn = $("#stop")[0];
  const reRecordBtn = $("#reRecord")[0];
  const audioPlayer = $("#audioPlayer")[0];
  const recordingScreen = $("#recordingScreen")[0];
  const loadingStatus = $("#loadingStatus")[0];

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

                  let reader = new FileReader();
                  reader.readAsDataURL(audioBlob);
                  reader.onloadend = function() {
                      $("#audioBlobInput").val(reader.result);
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

              mediaRecorder.stream.getTracks().forEach(track => track.stop());
          }
      });
  }

  if (reRecordBtn) {
      reRecordBtn.addEventListener("click", () => {
          audioPlayer.src = "";
          $("#audioBlobInput").val('');
          reRecordBtn.disabled = true;
          recordBtn.disabled = false;
          recordBtn.style.display = 'block';
          reRecordBtn.style.display = 'none';
          audioPlayer.style.display = 'none';
      });
  }
});

$(document).ready(function () {
  var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

  if (SpeechRecognition) {
      var recognition = new SpeechRecognition();
      recognition.continuous = false;
      recognition.interimResults = false;
      recognition.lang = 'en-US';

      $(document).on('click', '#recordToText', function (e) {
          
          e.preventDefault();
          e.stopPropagation();
          
          console.log("Clicked on record button");
          let commentInput = $('#commentInput');

          recognition.start();
          console.log("Speech recognition started...");

          recognition.onspeechstart = function () {
              console.log("Speech detected...");
              $('#recordToText').addClass("recording");
          };

          recognition.onresult = function (event) {
              let speechText = event.results[0][0].transcript;
              console.log("Speech recognized:", speechText);

          
              let emojioneArea = commentInput.data('emojioneArea');
              if (emojioneArea) {
                  emojioneArea.setText(speechText);
              } else {
                
                  commentInput.val(speechText);
              }

              return false;
          };

          recognition.onspeechend = function () {
              console.log("Speech ended.");
              $('#recordToText').removeClass("recording");
              recognition.stop();
          };

          recognition.onerror = function (event) {
              console.error("Speech Recognition Error:", event.error);
              alert("Speech recognition error: " + event.error);
          };
      });

    
      $(document).on('keydown', '#commentInput', function(e) {
          if (e.key === 'Enter' && !e.shiftKey) {
              e.preventDefault();
              return false;
          }
      });

    
      $('form').on('submit', function(e) {
          if (!$(e.originalEvent.submitter).is('button[type="submit"]')) {
              e.preventDefault();
              return false;
          }
      });
  } else {
      console.warn("Speech Recognition is not supported in this browser.");
      alert("Speech Recognition is not supported in your browser. Please use Chrome.");
  }
});

$(document).ready(function () {
  let mediaRecorder;
  let audioChunks = [];
  let isRecording = false;
  let audioBlob = null;

  $(document).on('click', '#recordAudio', async function () {
      let recordButton = $(this);
      let audioPlayer = $('#audioPlayer');

      if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
          alert("Your browser does not support audio recording.");
          return;
      }

      if (!isRecording) {
          try {
              const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
              mediaRecorder = new MediaRecorder(stream);
              audioChunks = [];

              mediaRecorder.ondataavailable = (event) => {
                  if (event.data.size > 0) {
                      audioChunks.push(event.data);
                  }
              };

              mediaRecorder.onstop = () => {
                  audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                  let audioUrl = URL.createObjectURL(audioBlob);
                  audioPlayer.attr('src', audioUrl).show();

                  stream.getTracks().forEach(track => track.stop());

                 
                  let reader = new FileReader();
                  reader.readAsDataURL(audioBlob);
                  reader.onloadend = function () {
                      let base64Audio = reader.result.split(',')[1];
                      $('#audioBlobInput').val(base64Audio);
                  };

                  recordButton.removeClass("recording");
              };

              mediaRecorder.start();
              isRecording = true;
              recordButton.addClass("recording");
              console.log("Recording started...");

              setTimeout(() => {
                  if (isRecording) {
                      mediaRecorder.stop();
                      isRecording = false;
                      console.log("Recording stopped after 10 sec.");
                  }
              }, 10000);
          } catch (error) {
              console.error("Microphone access error:", error);
              alert("Microphone access is required to record audio.");
          }
      } else {
          mediaRecorder.stop();
          isRecording = false;
          console.log("Recording stopped.");
      }
  });

  $('#commentForm').on('submit', function (event) {
      event.preventDefault();
  
      let formData = new FormData(this);
      let base64Audio = $('#audioBlobInput').val();
  
      if (!base64Audio) {
          console.error("Base64 audio is empty!");
          alert("Audio recording failed. Please try again.");
          return;
      }
  
      console.log("Base64 Audio Data:", base64Audio.substring(0, 50) + "..."); // Print first 50 chars
  
      $.ajax({
          url: $('#commentForm').attr('action'),
          type: 'POST',
          data: formData,
          contentType: false,
          processData: false,
          success: function (response) {
              console.log("Comment posted successfully!", response);
              alert("Comment posted!");
          },
          error: function (error) {
              console.error("Error posting comment:", error);
              alert("Failed to post comment.");
          }
      });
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
          $('#recordedAudioInput').val('');
          let audioPlayer = $('#audioPlayback');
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
                          let commentInput = personalReplyBox.find("#commentTextBox");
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

                  const recordBtn = personalReplyBox.find("#startRecording")[0];
                  const pauseBtn = personalReplyBox.find("#pauseRecording")[0];
                  const resumeBtn = personalReplyBox.find("#resumeRecording")[0];
                  const stopBtn = personalReplyBox.find("#stopRecording")[0];
                  const reRecordBtn = personalReplyBox.find("#deleteRecording")[0];
                  const audioPlayer = personalReplyBox.find("#audioPlayback")[0];
                  const recordingScreen = personalReplyBox.find("#recordingContainer")[0];
                  const loadingStatus = personalReplyBox.find("#recordingStatus")[0];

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
                                      personalReplyBox.find('#recordedAudioInput').val(reader.result);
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
                          personalReplyBox.find('#recordedAudioInput').val('');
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
                              personalReplyBox.find('#commentTextBox').val('');
                              personalReplyBox.find('.emojionearea-editor').empty();
                              personalReplyBox.find('#recordedAudioInput').val('');
                              personalReplyBox.find('#audioPlayback').attr('src', '').hide();
                              personalReplyBox.find('#startRecording').show();
                              personalReplyBox.find('#deleteRecording').hide();
                              personalReplyBox.find('#recordingContainer').hide();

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

$(document).ready(function () {
  var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

  if (SpeechRecognition) {
      var recognition = new SpeechRecognition();
      recognition.continuous = false;
      recognition.interimResults = false;
      recognition.lang = 'en-US';

      $(document).on('click', '#convertSpeechToText', function (e) {
          
          e.preventDefault();
          e.stopPropagation();
          
          console.log("Clicked on record button");
          let commentInput = $('#commentTextBox');

          recognition.start();
          console.log("Speech recognition started...");

          recognition.onspeechstart = function () {
              console.log("Speech detected...");
              $('#recordToText').addClass("recording");
          };

          recognition.onresult = function (event) {
              let speechText = event.results[0][0].transcript;
              console.log("Speech recognized:", speechText);

          
              let emojioneArea = commentInput.data('emojioneArea');
              if (emojioneArea) {
                  emojioneArea.setText(speechText);
              } else {
                
                  commentInput.val(speechText);
              }

              return false;
          };

          recognition.onspeechend = function () {
              console.log("Speech ended.");
              $('#recordToText').removeClass("recording");
              recognition.stop();
          };

          recognition.onerror = function (event) {
              console.error("Speech Recognition Error:", event.error);
              alert("Speech recognition error: " + event.error);
          };
      });

    
      $(document).on('keydown', '#commentTextBox', function(e) {
          if (e.key === 'Enter' && !e.shiftKey) {
              e.preventDefault();
              return false;
          }
      });

    
      $('form').on('submit', function(e) {
          if (!$(e.originalEvent.submitter).is('button[type="submit"]')) {
              e.preventDefault();
              return false;
          }
      });
  } else {
      console.warn("Speech Recognition is not supported in this browser.");
      alert("Speech Recognition is not supported in your browser. Please use Chrome.");
  }
});

$(document).on('click', '.speak-btn', function () {
    let text = $(this).data('comment');  // Get comment text
  
    if (!text) {
        alert("No text found to speak!");
        return;
    }
  
    let speech = new SpeechSynthesisUtterance(text);
    speech.lang = "en-US"; // Set language
    speech.rate = 1; // Set speed (1 is normal speed)
    speech.pitch = 1; // Set pitch
    window.speechSynthesis.speak(speech);
  });

  $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        action = $(this).attr('action'),
        data = $(this).serialize(),
        form = $(this);
  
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
          beforeSend: function() {
            form.find('button[type="submit"]').prop('disabled', true); // Disable only the delete button
          },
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
                location.reload(); // Reload page after deletion
              });
            } else {
              toastr.error(response.message);
              form.find('button[type="submit"]').prop('disabled', false); // Re-enable delete button on failure
            }
          },
          error: function(xhr) {
            toastr.error("Something went wrong! Please try again.");
            form.find('button[type="submit"]').prop('disabled', false); // Re-enable delete button on error
          }
        });
      } else {
        // **Fix: Ensure that NO buttons on the page are disabled**
        $('button').prop('disabled', false);
      }
    });
});

$(document).on('click', '.like-btn', function() {
    let button = $(this);
    let commentId = button.data('comment-id');
    let icon = button.find('i');

    $.ajax({
        url: likeComment,
        type: "POST",
        data: {
            forum_post_comment_id: commentId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
           
            button.find('.like-count').text(response.likes);
            
           
            if (response.likes > 0) {
                button.removeClass('text-black').addClass('badge bg-label-warning rounded-pill');
                icon.removeClass('ti ti-thumb-up').addClass('fa fa-thumbs-up');
            } else {
                button.removeClass('badge bg-label-warning rounded-pill').addClass('text-black');
                icon.removeClass('fa fa-thumbs-up').addClass('ti ti-thumb-up');
            }
        },
        error: function(xhr) {
            alert(xhr.responseJSON.error);
        }
    });
});
// $('.like-btn_post').click(function () {
//     var forumPostId = $(this).data('forum-id');
//     var likeButton = $(this);
    
//     console.log("Clicked like button for post ID:", forumPostId);
    
//     $.ajax({
//         url: likeRoute,
//         type: 'POST',
//         data: {
//             forum_post_id: forumPostId,
//             _token: $('meta[name="csrf-token"]').attr('content')
//         },
//         success: function (response) {
//             console.log("Response:", response);
            
//             if (response.success) {
//                 if (response.user_has_liked) {
//                     likeButton.removeClass('text-secondary').addClass('badge bg-label-warning p-2 px-3 rounded-pill');
//                     likeButton.html('<i class="fa fa-thumbs-up"></i> <small>Liked</small>');
//                 } else {
//                     likeButton.removeClass('badge bg-label-warning p-2 px-3 rounded-pill').addClass('text-secondary');
//                     likeButton.html('<i class="text-black fs-5 ti ti-thumb-up"></i>');
//                 }
                
//                 var likedUsersText = $('.liked-users-' + forumPostId);
//                 var likedUsersParent = likedUsersText.parent();
                
//                 console.log("Liked users element:", likedUsersText.length ? "Found" : "Not found");
//                 console.log("Liked users parent:", likedUsersParent.length ? "Found" : "Not found");
                
//                 likedUsersText.text(response.liked_users_text);
                
//                 var imageContainer = likedUsersParent.find('img.avatar');
//                 var avatarContainer = likedUsersParent.find('div.avatar');
                
//                 console.log("Image container:", imageContainer.length);
//                 console.log("Avatar container:", avatarContainer.length);
                
//                 imageContainer.remove();
//                 avatarContainer.remove();
                
//                 if (response.total_likes > 0) {
//                     if (response.liker_image && response.liker_image.trim() !== '') {
//                         console.log("Adding image avatar for:", response.liker_name);
//                         var tempImg = new Image();
//                         tempImg.onload = function() {
//                             var newImage = $('<img>').attr({
//                                 'src': response.liker_image,
//                                 'alt': 'user-avatar',
//                                 'class': 'avatar me-2 rounded-circle',
//                                 'id': 'uploadedAvatar',
//                                 'style': 'width:20px; height:20px'
//                             });
//                             likedUsersParent.prepend(newImage);
//                         };
                        
//                         tempImg.onerror = function() {
//                             console.log("Image load error, creating default avatar");
//                             createDefaultAvatar(likedUsersParent, response.liker_name);
//                         };
                        
//                         tempImg.src = response.liker_image;
//                     } else {
//                         console.log("No image provided, creating default avatar");
//                         createDefaultAvatar(likedUsersParent, response.liker_name);
//                     }
//                 }
                
//                 function createDefaultAvatar(parent, name) {
//                     console.log("Creating default avatar for:", name);
//                     var firstLetter = name ? name.charAt(0).toUpperCase() : 'U';
//                     var defaultAvatar = $('<div>').attr({
//                         'class': 'avatar me-2 rounded-circle avatar_size',
//                         'id': 'uploadedAvatar',
//                         'style': 'width:20px; height:20px; display:flex; align-items:center; justify-content:center; background-color:#' + generateColorCode(firstLetter) + '; color:white; font-size:10px;'
//                     }).text(firstLetter);
                    
//                     parent.prepend(defaultAvatar);
//                 }
//             } else {
//                 alert(response.message);
//             }
//         },
//         error: function (xhr, status, error) {
//             console.error("AJAX error:", error);
//             alert("Something went wrong!");
//         }
//     });
// });


$(document).on('click', '.like-btn_post', function () {
    var forumPostId = $(this).data('forum-id');
    var likeButton = $(this);
    
    console.log("Clicked like button for post ID:", forumPostId);
    
    $.ajax({
        url: likeRoute,
        type: 'POST',
        data: {
            forum_post_id: forumPostId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            console.log("Response:", response);

            if (response.success) {
                if (response.user_has_liked) {
                    likeButton.removeClass('text-secondary')
                              .addClass('badge bg-label-warning p-2 px-3 rounded-pill')
                              .html('<i class="fa fa-thumbs-up"></i> <small>Liked</small>');
                } else {
                    likeButton.removeClass('badge bg-label-warning p-2 px-3 rounded-pill')
                              .addClass('text-secondary')
                              .html('<i class="text-black fs-5 ti ti-thumb-up"></i>');
                }

                var likedUsersText = $('.liked-users-' + forumPostId);
                var likedUsersParent = likedUsersText.parent();

                likedUsersText.text(response.liked_users_text);

                var imageContainer = likedUsersParent.find('img.avatar');
                var avatarContainer = likedUsersParent.find('div.avatar');

                imageContainer.remove();
                avatarContainer.remove();

                if (response.total_likes > 0) {
                    if (response.liker_image && response.liker_image.trim() !== '') {
                        var tempImg = new Image();
                        tempImg.onload = function() {
                            likedUsersParent.prepend(
                                $('<img>', {
                                    src: response.liker_image,
                                    alt: 'user-avatar',
                                    class: 'avatar me-2 rounded-circle',
                                    id: 'uploadedAvatar',
                                    style: 'width:20px; height:20px'
                                })
                            );
                        };
                        tempImg.onerror = function() {
                            createDefaultAvatar(likedUsersParent, response.liker_name);
                        };
                        tempImg.src = response.liker_image;
                    } else {
                        createDefaultAvatar(likedUsersParent, response.liker_name);
                    }
                }

                function createDefaultAvatar(parent, name) {
                    var firstLetter = name ? name.charAt(0).toUpperCase() : 'U';
                    var defaultAvatar = $('<div>', {
                        class: 'avatar me-2 rounded-circle avatar_size',
                        id: 'uploadedAvatar',
                        style: 'width:20px; height:20px; display:flex; align-items:center; justify-content:center; background-color:#' + generateColorCode(firstLetter) + '; color:white; font-size:10px;'
                    }).text(firstLetter);
                    
                    parent.prepend(defaultAvatar);
                }
            } else {
                alert(response.message);
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX error:", error);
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

$('.editComment').click(function () {
    let button = $(this);
    const forumPostId = button.data('forum-id');
    const parentCommentId = button.data('comment-id') || 0;
  
    if (!forumPostId) {
        alert("Forum post ID is missing.");
        return;
    }
    let editCommentbox;
  
    if (button.attr('id') === 'replyButton') {
        // personalReplyBox = $('.container-reply .personal-reply-box').last();
        editCommentbox = button.closest('.card').find('.personal-reply-box');
    } else {
        editCommentbox = button.closest('.accordion-body').find('.edit-comment').first();
    }
  
    if (editCommentbox.children().length > 0) {
        editCommentbox.toggle();
        if (!editCommentbox.is(':visible')) {
            editCommentbox.find('textarea').val('');
            editCommentbox.find('.emojionearea-editor').empty();
            $('#recordedAudioInputEdit').val('');
            let audioPlayer = $('#audioPlaybackEdit');
            audioPlayer.attr('src', '').hide();
        }
    } else {
        $.ajax({
            url: editCommentRoute + '?forum_post_id=' + forumPostId + '&parent_forum_post_comment=' + parentCommentId,
            type: "GET",
            dataType: "json",
            success: function (response) {
                if (response.html) {
                    editCommentbox.html(response.html).show();
                    $('#parentCommentId').val(parentCommentId);
                    console.log("Loading Emoji CSS...");
                    $("<link/>", {
                        rel: "stylesheet",
                        type: "text/css",
                        href: emojiCSS + "?v=" + new Date().getTime() // Force reload
                    }).appendTo("head");
                    console.log("Emoji CSS loaded successfully!");

  
                    // Load emoji JS and initialize
                    $.getScript(emojiJS, function () {
                        console.log("Emoji JS loaded successfully!");
                        setTimeout(function () {
                            let commentInput = editCommentbox.find("#commentTextBoxEdit");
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
  
                    const recordBtn = editCommentbox.find("#startRecordingEdit")[0];
                    const pauseBtn = editCommentbox.find("#pauseRecordingEdit")[0];
                    const resumeBtn = editCommentbox.find("#resumeRecordingEdit")[0];
                    const stopBtn = editCommentbox.find("#stopRecordingEdit")[0];
                    const reRecordBtn = editCommentbox.find("#deleteRecordingEdit")[0];
                    const audioPlayer = editCommentbox.find("#audioPlaybackEdit")[0];
                    const recordingScreen = editCommentbox.find("#recordingContainerEdit")[0];
                    const loadingStatus = editCommentbox.find("#recordingStatusEdit")[0];
  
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
                                        editCommentbox.find('#recordedAudioInputEdit').val(reader.result);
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
  
                    if (reRecordBtn) {
                        reRecordBtn.addEventListener("click", () => {
                            audioPlayer.src = "";
                            editCommentbox.find('#recordedAudioInputEdit').val('');
                            editCommentbox.find('#deleteAudioFlag').val('1'); // Set delete flag
                            reRecordBtn.disabled = true;
                            recordBtn.disabled = false;
                            recordBtn.style.display = 'block';
                            reRecordBtn.style.display = 'none';
                            audioPlayer.style.display = 'none';
                    
                            // Reset the delete flag when starting a new recording
                            recordBtn.addEventListener("click", () => {
                                editCommentbox.find('#deleteAudioFlag').val('0'); // Reset delete flag for new recording
                            }, { once: true }); // Use once:true to ensure it only triggers once
                        });
                    }
                    
                    if (recordBtn) {
                        recordBtn.addEventListener("click", async () => {
                            try {
                                // Reset delete flag when starting new recording
                                editCommentbox.find('#deleteAudioFlag').val('0');
                                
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
                                        let base64Audio = reader.result;
                                        editCommentbox.find('#recordedAudioInputEdit').val(base64Audio);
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
                            editCommentbox.find('#recordedAudioInputEdit').val('');
                            reRecordBtn.disabled = true;
                            recordBtn.disabled = false;
                            recordBtn.style.display = 'block';
                            reRecordBtn.style.display = 'none';
                            audioPlayer.style.display = 'none';
                        });
                    }
  
                    // Handle form submission
                    editCommentbox.find('form').on('submit', function(e) {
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
                                editCommentbox.find('#commentTextBoxEdit').val('');
                                editCommentbox.find('.emojionearea-editor').empty();
                                editCommentbox.find('#recordedAudioInputEdit').val('');
                                editCommentbox.find('#audioPlaybackEdit').attr('src', '').hide();
                                editCommentbox.find('#startRecordingEdit').show();
                                editCommentbox.find('#deleteRecordingEdit').hide();
                                editCommentbox.find('#recordingContainerEdit').hide();
  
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

$(document).on('click', '.editComment', function() {
const forumId = $(this).data('forum-id');
const commentId = $(this).data('comment-id');
const commentText = $(this).data('comment');

$('#forum_post_id').val(forumId);
$('#forum_post_comment_id').val(commentId);
$('#commentTextBoxEdit').val(commentText);
});

function showFullDescription(id) {
    document.getElementById('short-desc-' + id).style.display = 'none';
    document.getElementById('full-desc-' + id).style.display = 'block';
}

function showShortDescription(id) {
    document.getElementById('full-desc-' + id).style.display = 'none';
    document.getElementById('short-desc-' + id).style.display = 'block';
}
$(document).ready(function() {
    $('.pin-btn').on('click', function() {
        var commentId = $(this).data('comment-id');
        var pinButton = $(this);

        $.ajax({
            url: pinComment,
            type: 'POST',
            data: {
                forum_post_comment_id: commentId,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status) {
                    location.reload(); // Refresh the page right after a successful response
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(xhr) {
                toastr.error('Error processing your request. Please try again.');
                console.error(xhr);
            }
        });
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
$('#record').click(function () {
    $('#recordingScreen').show();
    $('.comment').removeClass('col-md-8 col-lg-9').addClass('col-md-6 col-lg-4'); 
});

$('#reRecord, #stop').click(function () {
    $('#recordingScreen').hide();
    $('.comment').removeClass('col-md-6 col-lg-4').addClass('col-md-8 col-lg-9'); 
});
$('#audioPlayer').on('loadeddata', function () {
    $(this).show(); 
    $('.comment').removeClass('col-md-8 col-lg-9').addClass('col-md-6 col-lg-4');
});

$('#audioPlayer').on('emptied', function () {
    $(this).hide(); 
    $('.comment').removeClass('col-md-6 col-lg-4').addClass('col-md-8 col-lg-9');
});

$(document).ready(function() {
    $(document).on('click', '#startRecording', function() {
        console.log("Start recording clicked");
        var commentNew = $(this).closest('.comment-input-group').find('.comment_new');
        console.log("Found comment_new elements:", commentNew.length);
        $('#recordingContainer').show();
        commentNew.removeClass('col-md-8 col-lg-8').addClass('col-md-6 col-lg-3');
    });

    $(document).on('click', '#deleteRecording, #stopRecording', function() {
        $('#recordingContainer').hide();
        $(this).closest('.comment-input-group').find('.comment_new')
            .removeClass('col-md-6 col-lg-3').addClass('col-md-8 col-lg-8');
    });

    $(document).on('loadeddata', '#audioPlayback', function() {
        $(this).show();
        $(this).closest('.comment-input-group').find('.comment_new')
            .removeClass('col-md-8 col-lg-9').addClass('col-md-6 col-lg-3');
    });

    $(document).on('emptied', '#audioPlayback', function() {
        $(this).hide();
        $(this).closest('.comment-input-group').find('.comment_new')
            .removeClass('col-md-6 col-lg-3').addClass('col-md-8 col-lg-8');
    });
    //edit comment
    $(document).on('click', '#startRecordingEdit', function() {
        console.log("Start recording clicked");
        var commentNew = $(this).closest('.comment-input-group-edit').find('.comment_new_edit');
        console.log("Found comment_new elements:", commentNew.length);
        $('#recordingContainerEdit').show();
        // Remove all column classes and add consistent ones
        commentNew.removeClass('col-md-4 col-lg-4').addClass('col-lg-3');
    });

    // When stopping or deleting recording
    $(document).on('click', '#deleteRecordingEdit, #stopRecordingEdit', function() {
        $('#recordingContainerEdit').hide();
        $(this).closest('.comment-input-group-edit').find('.comment_new_edit')
            .removeClass('col-lg-3').addClass('col-md-4 col-lg-4');
    });

    // When audio loads
    $(document).on('loadeddata', '#audioPlaybackEdit', function() {
        $(this).show();
        $(this).closest('.comment-input-group-edit').find('.comment_new_edit')
            .removeClass('col-md-4 col-lg-4').addClass('col-lg-3');
    });

    // When audio is emptied
    $(document).on('emptied', '#audioPlaybackEdit', function() {
        $(this).hide();
        $(this).closest('.comment-input-group-edit').find('.comment_new_edit')
            .removeClass('col-lg-3').addClass('col-md-4 col-lg-4');
    });
});