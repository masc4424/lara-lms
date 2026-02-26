/**
 * Evaluation
 * Author : Avik Basak (Senior Software Engineer)
 */

evaluation = new function() {
  this.examId = $('#exam_panel').data('exam-id'),
  this.examTemplateType = $('#exam_template_type').val()
  this.qtnCurrent = '';
  this.totalChecked = '';
  this.totalMarks = '';
  this.slider = $('.slider')
  this.htmlElement = {
		examInstruction: $('.exam-instruction'),
	};

  this.initEvaluation = function () {
    var questionId = $('.btn-question').first().attr('data-question-id');
    evaluation.checkVisitedQuestion(questionId);
  }

  this.checkVisitedQuestion = function (questionId) {
    this.totalChecked = 0;
    this.totalMarks = 0;

    // Handle the previously current question
    if (this.qtnCurrent) {
      var inputVal = $('.student-marks[data-question-id="' + this.qtnCurrent + '"]').val();
      var prevButton = $('.btn-question[data-question-id="' + this.qtnCurrent + '"]');

      prevButton.removeClass('btn-primary');

      if (inputVal !== '' && !isNaN(parseFloat(inputVal))) {
        // ✅ Valid score (including 0) → mark green
        prevButton.removeClass('btn-outline-secondary btn-red-ui')
                  .addClass('btn-green-ui');
      } else {
        // ❌ Invalid or empty → mark red
        prevButton.removeClass('btn-green-ui btn-outline-secondary')
                  .addClass('btn-red-ui');
      }
    }

    // Set the new current question as active
    $('.btn-question[data-question-id="' + questionId + '"]')
      .removeClass('btn-green-ui btn-red-ui btn-outline-secondary')
      .addClass('btn-primary');

    // Calculate totals (count only valid numbers, including 0)
    $('.student-marks').each(function () {
      var val = $(this).val();
      if (val !== '' && !isNaN(parseFloat(val))) {
        evaluation.totalMarks += parseFloat(val);
        evaluation.totalChecked++;
      }
    });

    $('.studentMarks').html(evaluation.totalMarks.toFixed(2));
    $('.questionChecked').html(evaluation.totalChecked);

    this.qtnCurrent = questionId;
  }

  this.saveEvaluation = async function () {
      return new Promise(function(resolve, reject) {
          var error = 0;
          var errorGroup = 0;
          var errorMessages = [];
          const failure = {
              success: 0
          };
          
          $('#validation-form').find('.student-marks').each(function() {
              var scoredMarks = parseFloat($(this).val()) || 0;
              var questionMarks = parseFloat($(this).data('max')) || 0;
              var questionLabel = $(this).data('question-label') || 'Unknown Question';
              
              if(scoredMarks > questionMarks) {
                  error++;
                  errorMessages.push(`Question: ${questionLabel}: Scored ${scoredMarks} exceeds maximum ${questionMarks}`);
              }
          });

          $('.question-group').each(function() {
              var grpObj = $(this);
              var totalMarkedQuestion = 0;
              var maxAttemptQuestions = parseInt(grpObj.data('max-attempt-questions')) || 0;
              var sectionName = grpObj.data('section-name') || 'Unnamed Section';

              $(this).find('.student-marks').each(function() {
                  if ($(this).val() && $(this).val().trim() !== '') {
                      totalMarkedQuestion++;
                  }
              });

              if (totalMarkedQuestion > maxAttemptQuestions) {
                  errorGroup++;
                  errorMessages.push(`Section: <strong>${sectionName}</strong> has more than allowed (${maxAttemptQuestions}) questions evaluated.`);
              }

              if (totalMarkedQuestion < maxAttemptQuestions) {
                  errorGroup++;
                  errorMessages.push(`Section: <strong>${sectionName}</strong> requires <strong>${maxAttemptQuestions}</strong> evaluations. Only <strong>${totalMarkedQuestion}</strong> provided.`);
              }
          });


          if(error > 0) {
              resolve(failure);
              var errorText = errorMessages.length > 0 ? 
                  `Scored Marks should not be greater than Question Marks:<br><br>${errorMessages.join('<br>')}` : 
                  "Scored Marks should not be greater than Question Marks";
              
              Swal.fire({
                  title: 'Warning!',
                  html: errorText, // Changed from 'text' to 'html'
                  icon: 'warning',
                  confirmButtonText: 'Ok'
              });
          } else if(errorGroup > 0) {
              resolve(failure);
              Swal.fire({
                  title: 'Warning!',
                  html: errorMessages.join('<br>'),
                  icon: 'warning',
                  confirmButtonText: 'Ok'
              });
          } else {
              $.ajax({
                  url: $('#validation-form').attr('action'),
                  headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
                  type: 'POST',
                  data: $("#validation-form").serialize(),
                  dataType: 'JSON',
                  success: function (data) {
                      console.log(data);
                      resolve(data);
                      if(pdfurl) saveme();
                  },
                  error: function(xhr) {
                      Swal.fire({
                          title: 'Warning!',
                          text: "Error occurred. Please try again",
                          icon: 'warning',
                          confirmButtonText: 'Ok'
                      });
                      resolve(failure);
                  },
              });
          }
      });
  }
}

$(document).ready(function() {
  evaluation.initEvaluation();
});

$(document).on('focus input change keyup', '.student-marks', function () {
  var questionId = $(this).data('question-id');
  var questionMarks = $(this).attr('max');
  var scoredMarks = $(this).val();
  if (this.value < 0) {
    this.value = 0;
  } else if(Number(scoredMarks) > Number(questionMarks)) {
    $(this).val(questionMarks);
  }
  evaluation.checkVisitedQuestion(questionId);
});

$('.accordion-collapse').on('shown.bs.collapse', function(e) {
  var qid = $(this).find('.btn-question:first').data('question-id');
  $('.question-container').removeClass('active');
  $('.question-container[data-question-id="'+qid+'"]').addClass('active');
  evaluation.checkVisitedQuestion(qid);
});

$('.view-question').on('click', function() {
  var title = $(this).data('title'),
      ajaxFormUrl = $(this).data('route');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button').addClass('d-none');
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        $('.modal[data-id="commonModal"] form').attr('action',data.action)
        $('.modal[data-id="commonModal"] .modal-body').html(data.question_txt);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
});

$('.save-evaluation').on('click', function() {
  $('input[name="action_type"]').val('p');
  evaluation.saveEvaluation().then(
    function(value) {
      if(value.success) {
        Swal.fire({
          title: 'Success!', 
          text: 'You have successfully evaluated marks',  
          icon: 'success', 
          confirmButtonText: 'Ok', 
          showConfirmButton: true, 
          showCancelButton: false
        }).then(function (result) {
          if (result.value) {
            if(value.redirect_url) {
              window.location.href = value.redirect_url;
            }
          }
        });
      }
    }
  );
})

$('.submit-evaluation').on('click', function() {
  $('input[name="action_type"]').val('c');
  evaluation.saveEvaluation().then(
    function(value) {
      if(value.success) {
        Swal.fire({
          title: 'Success!', 
          text: 'You have successfully evaluated marks', 
          className: "swal-back", 
          icon: 'success', 
          confirmButtonText: 'Ok', 
          showConfirmButton: true, 
          showCancelButton: false
        }).then(function (result) {
          if (result.value) {
            if(value.redirect_url) {
              window.location.href = value.redirect_url;
            }
          }
        });
      }
    }
  );
});

// $('.submit-evaluation').on('click', function() {
//   var title = $(this).data('title'),
//       ajaxFormUrl = $(this).data('action');
//   var formData = new FormData($('#validation-form')[0]);
//   evaluation.saveEvaluation().then(
//     function(value) {
//       if(value.success) {
//         $.ajax({
//           headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//           },
//           type: "POST",
//           url: ajaxFormUrl,
//           data: formData,
//           processData: false,
//           contentType: false,
//           dataType: "json",
//           beforeSend: function(){ 
//             $('.modal[data-id="commonModal"] .modal-title').html(title);
//             $('.modal[data-id="commonModal"] .modal-footer button').removeClass('d-none');
//             $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
//             $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
//             $('.modal[data-id="commonModal"]').modal('show');
//           },
//           success: function(data){
//             if(data.error) {
//               toastr.error(data.error);
//               $('.modal[data-id="commonModal"]').modal('hide');
//             } else {
//               $('.modal[data-id="commonModal"] form').attr('action', data.action);
//               $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
//               $('.modal[data-id="commonModal"] .modal-body').html(data.html);
              
//               $('#validation-form').find('.student-marks').each(function() {
//                 var qid = $(this).data('question-id');
//                 var value = $(this).val();
//                 $('.modal[data-id="commonModal"]').find('.student-marks[data-question-id="' + qid + '"]').val(value);
//               });
              
//               evaluation.checkVisitedQuestion();
//             }
//           },
//           error: function(XMLHttpRequest, textStatus, errorThrown) {
//             toastr.error("Something went wrong! Please try again");
//           }
//         });
//       }
//     }
//   );
// });


$(document).on('click','.btn_proofread', function(e){
  $('.proofread_data').removeClass('d-none');
  $('.initail_data').addClass('d-none');
});

$(document).on('click','.toggle_btn', function(e){
  var display_card = $(this).data('display');
  var hide_card = $(this).data('hide');
  $('#'+display_card).removeClass('d-none');
  $('#'+hide_card).addClass('d-none');

});

function download_ans() {
    const button = document.getElementById('download_ans');
    const downloadUrl = downloadUrl_ans;
    // console.log('download click url :', downloadUrl)
    
    const downloadLink = document.createElement('a');
    downloadLink.href = downloadUrl;
    downloadLink.download = '';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

// Handle question button click to focus on corresponding input
$(document).on('click', '.btn-question', function(e) {
    e.preventDefault();
    
    var questionId = $(this).data('question-id');
    
    // Find the corresponding input field
    var inputField = $('input[data-question-id="' + questionId + '"]');
    
    if (inputField.length > 0) {
        // Focus on the input field
        inputField.focus();
        
        // Optional: Select all text in the input for easy editing
        inputField.select();
        
        // Optional: Scroll to the input field if not visible
        inputField[0].scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        
        // Add visual feedback - highlight the input temporarily
        inputField.addClass('border-primary');
        setTimeout(function() {
            inputField.removeClass('border-primary');
        }, 2000);
    }
    
    // Update button state to show it's been visited
    $(this).removeClass('not-visited btn-outline-secondary')
            .addClass('btn-primary');
});

// Handle input field changes to update button states
$(document).on('input change', '.student-marks', function () {
    var questionId = $(this).data('question-id');
    var inputValue = $(this).val();
    var parsedValue = parseFloat(inputValue);
    var correspondingButton = $('.btn-question[data-question-id="' + questionId + '"]');

    // Always clean up previous state classes
    correspondingButton.removeClass('btn-outline-secondary btn-primary btn-label-primary btn-label-success btn-red-ui btn-green-ui');

    if (!isNaN(parsedValue) && inputValue !== '') {
        // ✅ Treat 0 and all numbers as valid → green
        correspondingButton.addClass('btn-green-ui');
    } else {
        // ❌ Empty or invalid → default grey
        correspondingButton.addClass('btn-outline-secondary');
    }
});

// Initialize button states on page load and select first question
var firstQuestionInitialized = false;

$('.student-marks').each(function(index) {
    var questionId = $(this).data('question-id');
    var inputValue = $(this).val();
    var correspondingButton = $('.btn-question[data-question-id="' + questionId + '"]');

    // ✅ Treat 0 as a valid score
    if (inputValue !== '' && !isNaN(parseFloat(inputValue))) {
        correspondingButton.removeClass('btn-outline-secondary')
                          .addClass('btn-green-ui');
    }

    // ✅ Auto-select first input
    if (!firstQuestionInitialized && $(this).is(':visible')) {
        firstQuestionInitialized = true;

        $(this).focus().select();
        correspondingButton.removeClass('not-visited btn-outline-secondary btn-green-ui')
                          .addClass('btn-primary');

        $(this).addClass('border-primary');
        setTimeout(() => {
            $(this).removeClass('border-primary');
        }, 2000);

        $(this)[0].scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
});


// Handle accordion expand/collapse to ensure proper button visibility and auto-select first question
$('.accordion-button').on('click', function() {
    var target = $(this).data('bs-target');
    var questionGroup = $(target).closest('.question-group');
    
    // Mark this group as active
    $('.question-group').removeClass('active');
    questionGroup.addClass('active');
    
    // After accordion opens, focus on first input in that section
    setTimeout(function() {
        var firstInput = $(target).find('.student-marks:visible').first();
        if (firstInput.length > 0) {
            firstInput.focus().select();
            
            // Mark corresponding button as active
            var questionId = firstInput.data('question-id');
            var correspondingButton = $('.btn-question[data-question-id="' + questionId + '"]');
            correspondingButton.removeClass('not-visited btn-outline-secondary')
                              .addClass('btn-primary');
            
            // Add visual feedback
            firstInput.addClass('border-primary');
            setTimeout(() => {
                firstInput.removeClass('border-primary');
            }, 2000);
        }
    }, 300); // Wait for accordion animation
});

// Keyboard navigation support
$(document).on('keydown', '.student-marks', function(e) {
    if (e.key === 'Enter' || e.key === 'Tab') {
        // Find next input field
        var allInputs = $('.student-marks:visible');
        var currentIndex = allInputs.index(this);
        
        if (e.key === 'Enter') {
            e.preventDefault();
            var nextIndex = currentIndex + 1;
            if (nextIndex < allInputs.length) {
                allInputs.eq(nextIndex).focus().select();
            }
        }
    }
});

// Additional function to programmatically trigger focus and auto-select first question
window.focusOnQuestion = function(questionId) {
    var inputField = $('input[data-question-id="' + questionId + '"]');
    if (inputField.length > 0) {
        inputField.focus().select();
    }
};

// Function to auto-select first question in active section
window.selectFirstQuestion = function() {
    var firstVisibleInput = $('.student-marks:visible').first();
    if (firstVisibleInput.length > 0) {
        firstVisibleInput.focus().select();
        
        var questionId = firstVisibleInput.data('question-id');
        var correspondingButton = $('.btn-question[data-question-id="' + questionId + '"]');
        correspondingButton.removeClass('not-visited btn-outline-secondary')
                          .addClass('btn-primary');
    }
};

// Auto-select first question after DOM is fully loaded
setTimeout(function() {
    if (!firstQuestionInitialized) {
        window.selectFirstQuestion();
    }
}, 500);

// Update marks counters
function updateMarksCounter() {
    var totalMarks = 0;
    var checkedQuestions = 0;
    
    $('.student-marks').each(function() {
        var value = parseFloat($(this).val()) || 0;
        if (value > 0) {
            checkedQuestions++;
        }
        totalMarks += value;
    });
    
    $('.studentMarks').text(totalMarks.toFixed(2));
    $('.questionChecked').text(checkedQuestions);
}

// Update counters on input change
$(document).on('input change', '.student-marks', function () {
    var questionId = $(this).data('question-id');
    var inputValue = $(this).val();
    var parsedValue = parseFloat(inputValue);
    var correspondingButton = $('.btn-question[data-question-id="' + questionId + '"]');

    // Clean up previous states
    correspondingButton.removeClass('btn-outline-secondary btn-primary btn-label-primary btn-label-success btn-red-ui btn-green-ui');

    if (!isNaN(parsedValue) && inputValue !== '') {
        correspondingButton.addClass('btn-green-ui');
    } else {
        correspondingButton.addClass('btn-outline-secondary');
    }
});

// Initial counter update
updateMarksCounter();

function validateMarksInput(input) {
    let value = input.value;

    // Remove invalid characters (allow only digits and a dot)
    value = value.replace(/[^0-9.]/g, '');

    // Allow only one decimal point
    const parts = value.split('.');
    if (parts.length > 2) {
        parts.splice(2); // remove extra decimal sections
    }

    // Clean up leading zeros (only allow "0" or "0.xxx")
    if (parts[0].length > 1 && parts[0].startsWith('0')) {
        parts[0] = parts[0].replace(/^0+/, '');
        if (parts[0] === '') parts[0] = '0';
    }

    // Limit digits before decimal to 3
    if (parts[0].length > 3) {
        parts[0] = parts[0].substring(0, 3);
    }

    // Limit decimal to 2 digits (optional)
    if (parts[1]) {
        parts[1] = parts[1].substring(0, 2);
    }

    input.value = parts.join('.');
}
