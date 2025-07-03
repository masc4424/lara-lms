/**
 * Evaluation
 * Author : Avik Basak (Senior Software Engineer)
 */

evaluation = new function() {
  this.examId = $('#exam_panel').data('exam-id'),
  this.qtnCurrent = '';
  this.totalChecked = '';
  this.totalMarks = '';
  this.slider = $('.slider')
  this.htmlElement = {
		examInstruction: $('.exam-instruction'),
	};

  this.initEvaluation = function () {
    evaluation.checkVisitedQuestion();
  }

  this.checkVisitedQuestion = function () {
    this.totalChecked = 0;
    this.totalMarks = 0;
    this.qtnCurrent = $('.question-container.active').data('question-id');
    $('.btn-question').removeClass('btn-primary');
    $('.btn-question[data-question-id="'+this.qtnCurrent+'"]').removeClass('btn-outline-primary').addClass('btn-primary');
    $('.accordion-collapse').each(function() {
      var tc = 0;
      var tq = $(this).find('.student-marks').length;
      $(this).find('.student-marks').each(function() {
        if($(this).val()) {
          tc++; 
        }
      })
      var progress_perc = (tc*100)/tq;
      $(this).find('.progress-bar').css('width',progress_perc+'%');
    })
    $('.list-view').find('.student-marks').each(function() {
      if($(this).val()) {
        evaluation.totalMarks += parseFloat($(this).val());
        evaluation.totalChecked++; 
      }
    })
    $('.studentMarks').html(evaluation.totalMarks.toFixed(2));
    $('.questionChecked').html(evaluation.totalChecked);
  }

  this.saveEvaluation = async function () {
    return new Promise(function(resolve, reject) {
      var error = 0;
      $('#validation-form').find('.student-marks').each(function() {
        var scoredMarks = $(this).val();
        var questionMarks = $(this).attr('max');
        if(Number(scoredMarks)>Number(questionMarks)) {
          error++;
        }
      })
      if(error>0) {
        Swal.fire({title: 'Warning!',text: "Scored Marks should not be greater than Question Marks",icon: 'warning',confirmButtonText: 'Ok'})
      } else {
        $.ajax({
          url: $('#validation-form').attr('action'),
          headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
          type: 'POST',
          data: $("#validation-form").serialize(),
          dataType: 'JSON',
          success: function (data) {
            resolve(data);
            saveme();
          },
          error: function(xhr) { //if error occured
            Swal.fire({title: 'Warning!',text: "Error occured.please try again",icon: 'warning',confirmButtonText: 'Ok'})
          },
        })
      }
    })
  }
}

$(document).ready(function() {
  evaluation.initEvaluation();
  evaluation.slider.slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    variableWidth:true,
    speed: 400,
    prevArrow: '<button class="slider-prev slick-arrow"><i class="fa-solid fa-chevron-left"></i></button>',
    nextArrow: '<button class="slider-next slick-arrow" type="button"><i class="fa-solid fa-chevron-right"></i></button>',
    infinite:false
  });

    // When input field gets focus or value changes
    $('.student-marks').on('focus input change', function() {
        var questionId = $(this).data('question-id');
        var button = $('.btn-question[data-question-id="' + questionId + '"]');
        
        // First, deactivate all other buttons on focus
        if (event.type === 'focus') {
            $('.btn-question').removeClass('btn-primary').addClass('btn-outline-secondary');
        }
        
        // Then activate the current button
        button.removeClass('btn-outline-secondary btn-label-success')
               .addClass('btn-primary');
    });
    
    // Optional: Remove active state when input loses focus and is empty
    $('.student-marks').on('blur', function() {
        var questionId = $(this).data('question-id');
        var inputValue = $(this).val();
        var button = $('.btn-question[data-question-id="' + questionId + '"]');
        
        // If input is empty, revert to original state
        if (!inputValue || inputValue.trim() === '') {
            button.removeClass('btn-primary')
                   .addClass('btn-outline-secondary');
        }
    });
    
    // Handle direct button clicks
    $('.btn-question').on('click', function() {
        var questionId = $(this).data('question-id');
        var button = $(this);
        
        // Toggle button state
        if (button.hasClass('btn-primary')) {
            button.removeClass('btn-primary')
                   .addClass('btn-outline-secondary');
        } else {
            button.removeClass('btn-outline-secondary')
                   .addClass('btn-primary');
        }
        
        // Optional: Focus on corresponding input field
        $('.student-marks[data-question-id="' + questionId + '"]').focus();
    });
});

$('input[name="view_type"]').on('change', function() {
  if($(this).is(':checked')) {
    $('.list-view').addClass('d-none');
    $('.grid-view').removeClass('d-none');
  } else {
    $('.grid-view').addClass('d-none');
    $('.list-view').removeClass('d-none');
  }
})

$(document).on('click', '.btn-question', function () {
  if(!$('.btn-question[data-question-id="'+evaluation.qtnCurrent+'"]').hasClass('btn-label-success'))
  {
    $('.btn-question[data-question-id="'+evaluation.qtnCurrent+'"]').addClass('btn-outline-primary');
  }
  var qid = $(this).data('question-id');
  $('.question-container').removeClass('active');
  $('.question-container[data-question-id="'+qid+'"]').addClass('active');
  evaluation.checkVisitedQuestion();
})

$(document).on('keyup', '.student-marks', function () {
  var qid = $(this).data('question-id');
  var qm = $(this).val();
  if(qm) {
    $('.btn-question[data-question-id="'+qid+'"]').removeClass('btn-outline-secondary btn-outline-primary').addClass('btn-label-success')
  } else {
    $('.btn-question[data-question-id="'+qid+'"]').removeClass('btn-label-success')
    if(!$('.btn-question[data-question-id="'+qid+'"]').hasClass('btn-primary'))
    {
      $('.btn-question[data-question-id="'+qid+'"]').addClass('btn-outline-primary');
    }
  }
  if($(this).parents('.grid-view').length>0) {
    $('.list-view').find('.student-marks[data-question-id="'+qid+'"]').val(qm);
    evaluation.checkVisitedQuestion();
  }
  else if($(this).parents('.list-view').length>0) {
    $('.grid-view').find('.student-marks[data-question-id="'+qid+'"]').val(qm);
    evaluation.checkVisitedQuestion();
  } else {
    $('.list-view').find('.student-marks[data-question-id="'+qid+'"]').val(qm);
    $('.grid-view').find('.student-marks[data-question-id="'+qid+'"]').val(qm);
    evaluation.checkVisitedQuestion();
  }
})

$('.accordion-collapse').on('shown.bs.collapse', function(e) {
  var qid = $(this).find('.btn-question:first').data('question-id');
  $('.question-container').removeClass('active');
  $('.question-container[data-question-id="'+qid+'"]').addClass('active');
  evaluation.checkVisitedQuestion();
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
})

// $('.submit-evaluation').on('click', function() {
//   var title = $(this).data('title'),
//       ajaxFormUrl = $(this).data('action');
//   evaluation.saveEvaluation().then(
//     function(value) {
//       if(value)
//       {
//         $.ajax({
//           headers: {
//           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//           },
//           type:"get",
//           url: ajaxFormUrl,
//           dataType : "json",
//           beforeSend:function(){ 
//             $('.modal[data-id="commonModal"] .modal-title').html(title);
//             $('.modal[data-id="commonModal"] .modal-footer button').removeClass('d-none');
//             $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
//             $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
//             $('.modal[data-id="commonModal"]').modal('show');
//           },
//           success:function(data){
//             if(data.error) {
//               toastr.error(data.error);
//               $('.modal[data-id="commonModal"]').modal('hide');
//             } else {
//               $('.modal[data-id="commonModal"] form').attr('action',data.action)
//               $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
//               $('.modal[data-id="commonModal"] .modal-body').html(data.html);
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
// })

$(document).on('input', '.student-marks', function() {
  if (this.value < 0) {
    this.value = 0;
  }
  
  var qid = $(this).data('question-id');
  var qm = $(this).val();
  
  if($(this).parents('.grid-view').length > 0) {
    $('.list-view').find('.student-marks[data-question-id="' + qid + '"]').val(qm);
  } else if($(this).parents('.list-view').length > 0) {
    $('.grid-view').find('.student-marks[data-question-id="' + qid + '"]').val(qm);
  }
  
  if(qm) {
    $('.btn-question[data-question-id="' + qid + '"]').removeClass('btn-outline-secondary btn-outline-primary').addClass('btn-label-success');
  } else {
    $('.btn-question[data-question-id="' + qid + '"]').removeClass('btn-label-success');
    if(!$('.btn-question[data-question-id="' + qid + '"]').hasClass('btn-primary')) {
      $('.btn-question[data-question-id="' + qid + '"]').addClass('btn-outline-primary');
    }
  }
  
  evaluation.checkVisitedQuestion();
});


$('.submit-evaluation').on('click', function() {
  var title = $(this).data('title'),
      ajaxFormUrl = $(this).data('action');
  
  var error = 0;
  var formData = new FormData($('#validation-form')[0]);
  
  $('#validation-form').find('.student-marks').each(function() {
    var scoredMarks = $(this).val();
    var questionMarks = $(this).attr('max');
    if(Number(scoredMarks) > Number(questionMarks)) {
      error++;
    }
  });

  if(error > 0) {
    Swal.fire({
      title: 'Warning!',
      text: "Scored Marks should not be greater than Question Marks",
      icon: 'warning',
      confirmButtonText: 'Ok'
    });
    return;
  }

  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "POST",
    url: ajaxFormUrl,
    data: formData,
    processData: false,
    contentType: false,
    dataType: "json",
    beforeSend: function(){ 
      $('.modal[data-id="commonModal"] .modal-title').html(title);
      $('.modal[data-id="commonModal"] .modal-footer button').removeClass('d-none');
      $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
      $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
      $('.modal[data-id="commonModal"]').modal('show');
    },
    success: function(data){
      if(data.error) {
        toastr.error(data.error);
        $('.modal[data-id="commonModal"]').modal('hide');
      } else {
        $('.modal[data-id="commonModal"] form').attr('action', data.action);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
        $('.modal[data-id="commonModal"] .modal-body').html(data.html);
        
        $('#validation-form').find('.student-marks').each(function() {
          var qid = $(this).data('question-id');
          var value = $(this).val();
          $('.modal[data-id="commonModal"]').find('.student-marks[data-question-id="' + qid + '"]').val(value);
        });
        
        evaluation.checkVisitedQuestion();
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });
});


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