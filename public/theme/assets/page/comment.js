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
                  const audioPlayer = personalReplyBox.find("#audioPlayer")[0];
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
                              personalReplyBox.find('#commentTextBox').val('');
                              personalReplyBox.find('.emojionearea-editor').empty();
                              personalReplyBox.find('#audioBlobInput').val('');
                              personalReplyBox.find('#audioPlayer').attr('src', '').hide();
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