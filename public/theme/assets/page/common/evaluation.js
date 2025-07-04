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
    if(this.qtnCurrent) {
      inputVal = $('.student-marks[data-question-id="'+this.qtnCurrent+'"]').val();
      $('.btn-question[data-question-id="'+this.qtnCurrent+'"]').removeClass('btn-primary');
      if(inputVal) {
        $('.btn-question[data-question-id="'+this.qtnCurrent+'"]').addClass('btn-label-success');
      } else {
        $('.btn-question[data-question-id="'+this.qtnCurrent+'"]').addClass('btn-outline-primary');
      }
    }
    $('.btn-question[data-question-id="'+questionId+'"]').removeClass('btn-label-success').removeClass('btn-outline-primary').addClass('btn-primary');
    $('.student-marks').each(function() {
      if($(this).val()) {
        evaluation.totalMarks += parseFloat($(this).val());
        evaluation.totalChecked++; 
      }
    })
    $('.studentMarks').html(evaluation.totalMarks.toFixed(2));
    $('.questionChecked').html(evaluation.totalChecked);
    this.qtnCurrent = questionId;
  }

  this.saveEvaluation = async function () {
    return new Promise(function(resolve, reject) {
      var error = 0;
      var errorGroup = 0;
      const failure = {
        success: 0
      };
      $('#validation-form').find('.student-marks').each(function() {
        var scoredMarks = $(this).val();
        var questionMarks = $(this).attr('max');
        if(Number(scoredMarks)>Number(questionMarks)) {
          error++;
        }
      })

      $('.question-group').each(function() {
        var grpObj = $(this);
        var totalMarkedQustion = 0;
        $(this).find('.student-marks').each(function() {
          if($(this).val()) {
            totalMarkedQustion++;
          }
          if(totalMarkedQustion > grpObj.data('max-attempt-questions')) {
            errorGroup++;
          }
        });
      });

      if(error>0) {
        resolve(failure);
        Swal.fire({title: 'Warning!',text: "Scored Marks should not be greater than Question Marks",icon: 'warning',confirmButtonText: 'Ok'})
      } else if(errorGroup>0) {
        resolve(failure);
        Swal.fire({title: 'Warning!',text: "Scored Questions should not be greater than Max Attempt Questions",icon: 'warning',confirmButtonText: 'Ok'})
      } else {
        $.ajax({
          url: $('#validation-form').attr('action'),
          headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
          type: 'POST',
          data: $("#validation-form").serialize(),
          dataType: 'JSON',
          success: function (data) {
            console.log(data)
            resolve(data);
            if(pdfurl) saveme();
          },
          error: function(xhr) { //if error occured
            Swal.fire({title: 'Warning!',text: "Error occured.please try again",icon: 'warning',confirmButtonText: 'Ok'})
            resolve(failure);
          },
        })
      }
    })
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