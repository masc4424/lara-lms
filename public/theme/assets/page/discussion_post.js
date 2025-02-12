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
        personalReplyBox = $('.container-reply .personal-reply-box').last();
    } else {
        personalReplyBox = button.closest('.accordion-body').find('.personal-reply-box').first();
    }

    if (personalReplyBox.children().length > 0) {
        personalReplyBox.toggle();
    } else {
        $.ajax({
            url: replyRoute + '?forum_post_id=' + forumPostId + '&parent_forum_post_comment=' + parentCommentId, 
            type: "GET",
            dataType: "json",
            success: function (response) {
                if (response.html) {
                    personalReplyBox.html(response.html).show();
                    $('#parentCommentId').val(parentCommentId);

                    // Load EmojioneArea CSS dynamically
                    if (!$("link[href='https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css']").length) {
                        $("<link/>", {
                            rel: "stylesheet",
                            type: "text/css",
                            href: "https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.css"
                        }).appendTo("head");
                        console.log("EmojiOneArea CSS loaded.");
                    }

                    // Load EmojioneArea JS dynamically and initialize
                    $.getScript("https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.js", function () {
                        console.log("EmojiOneArea script loaded.");

                        // Wait for the input field to be available
                        setTimeout(function () {
                            let commentInput = personalReplyBox.find("#commentInput");
                            if (commentInput.length && !commentInput.hasClass("emoji-initialized")) {
                                commentInput.addClass("emoji-initialized");

                                // Proper initialization with inline mode disabled
                                commentInput.emojioneArea({
                                    pickerPosition: "bottom", // Makes sure the picker opens below
                                    tonesStyle: "bullet",
                                    autocomplete: false,
                                    inline: false, // Fixes the UI issue
                                    shortnames: true
                                });

                                console.log("EmojiOneArea initialized for reply box.");
                            }
                        }, 500);
                    });
                }
            },
            error: function () {
                alert("Something went wrong. Please try again.");
            }
        });
    }
});




// $('#replyButton, .replyPersonal').click(function () {
//     let button = $(this);
//     const forumPostId = button.data('forum-id');
//     const parentCommentId = button.data('comment-id') || 0;

//     if (!forumPostId) {
//         alert("Forum post ID is missing.");
//         return;
//     }

//     let personalReplyBox;

//     if (button.attr('id') === 'replyButton') {
//         personalReplyBox = $('.container-reply .personal-reply-box').last();
//     } 
//     else {
//         personalReplyBox = button.closest('.accordion-body').find('.personal-reply-box').first();
//     }

//     if (personalReplyBox.children().length > 0) {
//         personalReplyBox.toggle();
//     } else {
//         $.ajax({
//             url: replyRoute + '?forum_post_id=' + forumPostId + '&parent_forum_post_comment=' + parentCommentId, 
//             type: "GET",
//             dataType: "json",
//             success: function (response) {
//                 if (response.html) {
//                     personalReplyBox.html(response.html).show();
//                     $('#parentCommentId').val(parentCommentId);
//                 }
//             },
//             error: function () {
//                 alert("Something went wrong. Please try again.");
//             }
//         });
//     }
// });





$('#commentForm').submit(function () {
  if ($('#parentCommentId').val() === "0") {
      $('#parentCommentId').val(0);
  }
});
$(document).on('click', '.like-btn', function() {
  let button = $(this);
  let commentId = button.data('comment-id');

  $.ajax({
      url: likeComment,
      type: "POST",
      data: {
          forum_post_comment_id: commentId,
          _token: $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
          if (response.status === 'liked') {
              // Update the like count for the specific comment
              button.find('.like-count').text(response.likes);
              button.addClass('text-primary'); // Highlight when liked
          } else if (response.status === 'unliked') {
              // Update the like count for the specific comment
              button.find('.like-count').text(response.likes);
              button.removeClass('text-primary');
          }
      },
      error: function(xhr) {
          alert(xhr.responseJSON.error);
      }
  });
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
                form.closest('.accordion-item').remove(); // Remove deleted comment from UI
              });
            } else {
              toastr.error(response.message);
            }
          },
          error: function(xhr) {
            toastr.error("Something went wrong! Please try again.");
          }
        });
      }
    });
  });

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

$(document).ready(function () {
    var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (SpeechRecognition) {
        var recognition = new SpeechRecognition();
        recognition.continuous = false; // Stop automatically after one phrase
        recognition.interimResults = false; // Only return final results
        recognition.lang = 'en-US'; // Set language

        $(document).on('click', '#recordToText', function () {
            console.log("Clicked on record button");
            let commentInput = $('#commentInput');

            // Start speech recognition
            recognition.start();
            console.log("Speech recognition started...");

            recognition.onspeechstart = function () {
                console.log("Speech detected...");
                $('#recordToText').addClass("recording");
            };

            recognition.onresult = function (event) {
                let speechText = event.results[0][0].transcript;
                console.log("Speech recognized:", speechText);

                // **Force the value update in different ways**
                commentInput.val(speechText).trigger('change'); // Trigger change event
                commentInput[0].value = speechText; // Directly set the DOM value

                setTimeout(() => {
                    commentInput.focus(); // Focus to apply the value
                }, 100);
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

    // Start & Stop Recording on Click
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

                    // Stop microphone access
                    stream.getTracks().forEach(track => track.stop());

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

    // Submit Comment with Audio via AJAX
    $('#commentForm').on('submit', function (event) {
        event.preventDefault();

        let formData = new FormData(this);

        // Convert Blob to Base64 and attach to formData
        if (audioBlob) {
            let reader = new FileReader();
            reader.readAsDataURL(audioBlob);
            reader.onloadend = function () {
                formData.append('audio_blob', reader.result);

                // Send via AJAX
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
            };
        } else {
            // No audio, just send text comment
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
        }
    });
});


