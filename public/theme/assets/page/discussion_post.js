// $('#replyButton, .replyPersonal').click(function () {
//   let button = $(this);
//   const forumPostId = button.data('forum-id');
//   const parentCommentId = button.data('comment-id') || 0;

//   if (!forumPostId) {
//       alert("Forum post ID is missing.");
//       return;
//   }
//   let personalReplyBox;

//   if (button.attr('id') === 'replyButton') {
//       personalReplyBox = $('.container-reply .personal-reply-box').last();
//   } else {
//       personalReplyBox = button.closest('.accordion-body').find('.personal-reply-box').first();
//   }

//   if (personalReplyBox.children().length > 0) {
//       personalReplyBox.toggle();
//       if (!personalReplyBox.is(':visible')) {
//           personalReplyBox.find('textarea').val('');
//           personalReplyBox.find('.emojionearea-editor').empty();
      
          
//           $('#audioBlobInput').val('');
//           let audioPlayer = $('#audioPlayer');
//           audioPlayer.attr('src', '').hide();
//       }
      
//   } else {
  
//       $.ajax({
//           url: replyRoute + '?forum_post_id=' + forumPostId + '&parent_forum_post_comment=' + parentCommentId, 
//           type: "GET",
//           dataType: "json",
//           success: function (response) {
//               if (response.html) {
//                   personalReplyBox.html(response.html).show();
//                   $('#parentCommentId').val(parentCommentId);

                 
//                   if (!$("link[href='" + emojiCSS + "']").length) {
//                       $("<link/>", {
//                           rel: "stylesheet",
//                           type: "text/css",
//                           href: emojiCSS
//                       }).appendTo("head");
//                       console.log("EmojiOneArea CSS loaded.");
//                   }

                  
//                   $.getScript(emojiJS, function () {
//                       console.log("EmojiOneArea script loaded.");

              
//                       setTimeout(function () {
//                           let commentInput = personalReplyBox.find("#commentInput");
//                           if (commentInput.length && !commentInput.hasClass("emoji-initialized")) {
//                               commentInput.addClass("emoji-initialized");

                              
//                               commentInput.emojioneArea({
//                                   pickerPosition: "bottom", 
//                                   tonesStyle: "bullet",
//                                   autocomplete: false,
//                                   inline: false,
//                                   shortnames: true
//                               });

//                               console.log("EmojiOneArea initialized for reply box.");
//                           }
//                       }, 500);
//                   });

//                   //
//                   let mediaRecorder;
//                   let audioChunks = [];
//                   let isPaused = false;

//                   const recordBtn = document.getElementById("record");
//                   const pauseBtn = document.getElementById("pause");
//                   const resumeBtn = document.getElementById("resume");
//                   const stopBtn = document.getElementById("stop");
//                   const reRecordBtn = document.getElementById("reRecord");
//                   const audioPlayer = document.getElementById("audioPlayer");
//                   const recordingScreen = document.getElementById("recordingScreen");
//                   const loadingStatus = document.getElementById("loadingStatus");

//                   recordBtn.addEventListener("click", async () => {
//                       recordingScreen.style.display = 'inline-flex';
//                       recordBtn.style.display = 'none';
//                       let stream = await navigator.mediaDevices.getUserMedia({ audio: true });
//                       mediaRecorder = new MediaRecorder(stream);

//                       mediaRecorder.start();
//                       audioChunks = [];

//                       mediaRecorder.ondataavailable = event => {
//                           audioChunks.push(event.data);
//                       };

//                       mediaRecorder.onstop = () => {
//                         let audioBlob = new Blob(audioChunks, { type: "audio/mp3" });
//                         let audioUrl = URL.createObjectURL(audioBlob);
//                         audioPlayer.src = audioUrl;
//                         audioPlayer.style.display = 'block';
//                       };
//                       recordBtn.disabled = true;
//                       pauseBtn.disabled = false;
//                       stopBtn.disabled = false;
//                   });

//                   pauseBtn.addEventListener("click", () => {
//                       if (mediaRecorder.state === "recording") {
//                           mediaRecorder.pause();
//                           isPaused = true;
//                           pauseBtn.disabled = true;
//                           resumeBtn.disabled = false;
//                           pauseBtn.style.display = 'none';
//                           resumeBtn.style.display = 'block';
//                           loadingStatus.innerHTML = 'Paused'
//                       }
//                   });

//                   resumeBtn.addEventListener("click", () => {
//                       if (mediaRecorder.state === "paused") {
//                           mediaRecorder.resume();
//                           isPaused = false;
//                           resumeBtn.disabled = true;
//                           pauseBtn.disabled = false;
//                           resumeBtn.style.display = 'none';
//                           pauseBtn.style.display = 'block';
//                           loadingStatus.innerHTML = '<span class="spinner-grow me-1" role="status" aria-hidden="true"></span> Recording...'
//                       }
//                   });

//                   stopBtn.addEventListener("click", () => {
//                       mediaRecorder.stop();
//                       recordBtn.disabled = false;
//                       pauseBtn.disabled = true;
//                       resumeBtn.disabled = true;
//                       stopBtn.disabled = true;
//                       reRecordBtn.disabled = false;
//                       recordingScreen.style.display = 'none';
//                       reRecordBtn.style.display = 'block'

//                   });

//                   reRecordBtn.addEventListener("click", () => {
//                       audioPlayer.src = "";
//                       reRecordBtn.disabled = true;
//                       recordBtn.disabled = false;
//                       recordBtn.style.display = 'block';
//                       reRecordBtn.style.display = 'none';
//                       audioPlayer.style.display = 'none';
//                   });



//               }
//           },
//           error: function () {
//               alert("Something went wrong. Please try again.");
//           }
//       });
//   }
// });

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
            
                button.find('.like-count').text(response.likes);
                button.addClass('text-primary'); 
            } else if (response.status === 'unliked') {
            
                button.find('.like-count').text(response.likes);
                button.removeClass('text-primary');
            }
        },
        error: function(xhr) {
            alert(xhr.responseJSON.error);
        }
    });
});

// $(document).on('submit', '.form-delete', function(event) {
//   event.preventDefault();
//   var termText = $(this).data('title'),
//       action = $(this).attr('action'),
//       data = $(this).serialize(),
//       form = $(this);

//   Swal.fire({
//     title: 'Are you sure you want to delete ' + termText + ' ?',
//     icon: 'warning',
//     showCancelButton: true,
//     confirmButtonText: 'Yes',
//     cancelButtonText: 'No',
//     customClass: {
//       confirmButton: 'btn btn-primary me-3',
//       cancelButton: 'btn btn-label-secondary'
//     },
//     buttonsStyling: false
//   }).then(function (result) {
//     if (result.value) {
//       $.ajax({
//         url: action,
//         type: 'POST',
//         data: data,
//         success: function(response) {
//           if (response.success) {
//             Swal.fire({
//               title: response.success,
//               text: response.success_details,
//               icon: 'success',
//               customClass: {
//                 confirmButton: 'btn btn-primary'
//               },
//               buttonsStyling: false
//             }).then(() => {
//               form.closest('.accordion-item').remove(); // Remove deleted comment from UI
//             });
//           } else {
//             toastr.error(response.message);
//           }
//         },
//         error: function(xhr) {
//           toastr.error("Something went wrong! Please try again.");
//         }
//       });
//     }
//   });
// });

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

// $(document).ready(function () {
//     let mediaRecorder;
//     let audioChunks = [];
//     let isRecording = false;
//     let audioBlob = null;

//     $(document).on('click', '#recordAudio', async function () {
//         let recordButton = $(this);
//         let audioPlayer = $('#audioPlayer');

//         if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
//             alert("Your browser does not support audio recording.");
//             return;
//         }

//         if (!isRecording) {
//             try {
//                 const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
//                 mediaRecorder = new MediaRecorder(stream);
//                 audioChunks = [];

//                 mediaRecorder.ondataavailable = (event) => {
//                     if (event.data.size > 0) {
//                         audioChunks.push(event.data);
//                     }
//                 };

//                 mediaRecorder.onstop = () => {
//                     audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
//                     let audioUrl = URL.createObjectURL(audioBlob);
//                     audioPlayer.attr('src', audioUrl).show();

//                     stream.getTracks().forEach(track => track.stop());

//                     recordButton.removeClass("recording");
//                 };

//                 mediaRecorder.start();
//                 isRecording = true;
//                 recordButton.addClass("recording");
//                 console.log("Recording started...");

//                 setTimeout(() => {
//                     if (isRecording) {
//                         mediaRecorder.stop();
//                         isRecording = false;
//                         console.log("Recording stopped after 10 sec.");
//                     }
//                 }, 10000);
//             } catch (error) {
//                 console.error("Microphone access error:", error);
//                 alert("Microphone access is required to record audio.");
//             }
//         } else {
//             mediaRecorder.stop();
//             isRecording = false;
//             console.log("Recording stopped.");
//         }
//     });

//     $('#commentForm').on('submit', function (event) {
//         event.preventDefault();

//         let formData = new FormData(this);

      
//         if (audioBlob) {
//             let reader = new FileReader();
//             reader.readAsDataURL(audioBlob);
//             reader.onloadend = function () {
//                 formData.append('audio_blob', reader.result);

              
//                 $.ajax({
//                     url: $('#commentForm').attr('action'),
//                     type: 'POST',
//                     data: formData,
//                     contentType: false,
//                     processData: false,
//                     success: function (response) {
//                         console.log("Comment posted successfully!", response);
//                         alert("Comment posted!");
//                     },
//                     error: function (error) {
//                         console.error("Error posting comment:", error);
//                         alert("Failed to post comment.");
//                     }
//                 });
//             };
//         } else {
//             $.ajax({
//                 url: $('#commentForm').attr('action'),
//                 type: 'POST',
//                 data: formData,
//                 contentType: false,
//                 processData: false,
//                 success: function (response) {
//                     console.log("Comment posted successfully!", response);
//                     alert("Comment posted!");
//                 },
//                 error: function (error) {
//                     console.error("Error posting comment:", error);
//                     alert("Failed to post comment.");
//                 }
//             });
//         }
//     });
// });


// Text-to-Speech Functionality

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

$(document).ready(function () {
  var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

  if (SpeechRecognition) {
      var recognition = new SpeechRecognition();
      recognition.continuous = false;
      recognition.interimResults = false;
      recognition.lang = 'en-US';

      $(document).on('click', '#editRecordToText', function (e) {
          e.preventDefault();
          e.stopPropagation();

          console.log("Clicked on edit record button");
          let editCommentInput = $('#editCommentInput');

          recognition.start();
          console.log("Speech recognition started...");

          recognition.onspeechstart = function () {
              console.log("Speech detected...");
              $('#editRecordToText').addClass("recording");
          };

          recognition.onresult = function (event) {
              let speechText = event.results[0][0].transcript;
              console.log("Speech recognized:", speechText);

              let emojioneArea = editCommentInput.data('emojioneArea');
              if (emojioneArea) {
                  emojioneArea.setText(speechText);
              } else {
                  editCommentInput.val(speechText);
              }

              return false;
          };

          recognition.onspeechend = function () {
              console.log("Speech ended.");
              $('#editRecordToText').removeClass("recording");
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

  let editMediaRecorder;
  let editAudioChunks = [];
  let isEditRecording = false;
  let editAudioBlob = null;

  $(document).on('click', '#editRecordAudio', async function () {
      let editRecordButton = $(this);
      let editAudioPlayer = $('#editAudioPlayer');

      if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
          alert("Your browser does not support audio recording.");
          return;
      }

      if (!isEditRecording) {
          try {
              const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
              editMediaRecorder = new MediaRecorder(stream);
              editAudioChunks = [];

              editMediaRecorder.ondataavailable = (event) => {
                  if (event.data.size > 0) {
                      editAudioChunks.push(event.data);
                  }
              };

              editMediaRecorder.onstop = () => {
                  editAudioBlob = new Blob(editAudioChunks, { type: 'audio/webm' });
                  let audioUrl = URL.createObjectURL(editAudioBlob);
                  editAudioPlayer.attr('src', audioUrl).show();

                  stream.getTracks().forEach(track => track.stop());

                  editRecordButton.removeClass("recording");
              };

              editMediaRecorder.start();
              isEditRecording = true;
              editRecordButton.addClass("recording");
              console.log("Edit recording started...");

              setTimeout(() => {
                  if (isEditRecording) {
                      editMediaRecorder.stop();
                      isEditRecording = false;
                      console.log("Edit recording stopped after 10 sec.");
                  }
              }, 10000);
          } catch (error) {
              console.error("Microphone access error:", error);
              alert("Microphone access is required to record audio.");
          }
      } else {
          editMediaRecorder.stop();
          isEditRecording = false;
          console.log("Edit recording stopped.");
      }
  });

  $('#editCommentForm').on('submit', function (event) {
      event.preventDefault();

      let formData = new FormData(this);

      if (editAudioBlob) {
          let reader = new FileReader();
          reader.readAsDataURL(editAudioBlob);
          reader.onloadend = function () {
              formData.append('audio_blob', reader.result);

              $.ajax({
                  url: $('#editCommentForm').attr('action'),
                  type: 'POST',
                  data: formData,
                  contentType: false,
                  processData: false,
                  success: function (response) {
                      console.log("Comment edited successfully!", response);
                      alert("Comment updated!");
                  },
                  error: function (error) {
                      console.error("Error updating comment:", error);
                      alert("Failed to update comment.");
                  }
              });
          };
      } else {
          $.ajax({
              url: $('#editCommentForm').attr('action'),
              type: 'POST',
              data: formData,
              contentType: false,
              processData: false,
              success: function (response) {
                  console.log("Comment edited successfully!", response);
                  alert("Comment updated!");
              },
              error: function (error) {
                  console.error("Error updating comment:", error);
                  alert("Failed to update comment.");
              }
          });
      }
  });
});

