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
    if($('.btn-question').hasClass('btn-label-success'))
    {
      $('.btn-question[data-question-id="'+evaluation.qtnCurrent+'"]').addClass('btn-outline-primary');
    }
    $('.btn-question').removeClass('btn-primary');
    $('.btn-question[data-question-id="'+this.qtnCurrent+'"]').removeClass('btn-outline-secondary btn-outline-primary').addClass('btn-primary');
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
    $('#studentMarks').html(evaluation.totalMarks.toFixed(2));
    $('#questionChecked').html(evaluation.totalChecked);
  }

  this.saveEvaluation = async function () {
    return new Promise(function(resolve, reject) {
      $.ajax({
        url: $('#validation-form').attr('action'),
        headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
        type: 'POST',
        data: $("#validation-form").serialize(),
        dataType: 'JSON',
        success: function (data) {
          resolve(data.success);
        },
        error: function(xhr) { //if error occured
          Swal.fire({title: 'Warning!',text: "Error occured.please try again",icon: 'warning',confirmButtonText: 'Ok'})
        },
        complete: function() {
          
        }
      })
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
});

$('input[name="view_type"]').on('change', function() {
  if($(this).is(':checked')) {
    $('.grid-view').addClass('d-none');
    $('.list-view').removeClass('d-none');
  } else {
    $('.list-view').addClass('d-none');
    $('.grid-view').removeClass('d-none');
  }
})

$('.btn-question').on('click', function() {
  if(!$('.btn-question[data-question-id="'+evaluation.qtnCurrent+'"]').hasClass('btn-label-success'))
  {
    $('.btn-question[data-question-id="'+evaluation.qtnCurrent+'"]').addClass('btn-outline-primary');
  }
  var qid = $(this).data('question-id');
  $('.question-container').removeClass('active');
  $('.question-container[data-question-id="'+qid+'"]').addClass('active');
  evaluation.checkVisitedQuestion();
})

$('.student-marks').on('keyup', function() {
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
  if($(this).parents('.grid-view').length>0)
  {
    $('.list-view').find('.student-marks[data-question-id="'+qid+'"]').val(qm);
    evaluation.checkVisitedQuestion();
  }
  else
  {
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

$('.save-evaluation').on('click', function() {
  evaluation.saveEvaluation().then(
    function(value) {}
  );
})