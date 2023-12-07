var ag;
var lvq  = [];
var nvt;
var at = mrt = nat = 0;
var upHtml = $('#btn_file_upload').html();




$( document ).ready(function() {
  $(".editor").each(function() {
    var editorID = $(this).attr('id');
    initCkeditor(editorID);
  })
  //initExam();
  var overviewSectionHeight = $(".exam-question-overview-section").height();
  $(".overview-toggle-btn").css({"top":((overviewSectionHeight/2)-20)+"px"})
  $(".overview-toggle-btn").on('click',function() {
    var widthQuestionSection = $(".question-wrapper").width();
    if($(this).parent().hasClass('open')) {
      $(this).parent().removeClass("open")
      $(this).parent().animate({"right":"-350px"})
      $(this).parent().parent().find(".exam-question-section").animate({"width":"99%"})
      $(this).find(".fa").removeClass("fa-chevron-right").addClass("fa-chevron-left")
    } else {
      $(this).parent().addClass("open")
      $(this).parent().animate({"right":"0"})
      $(this).parent().parent().find(".exam-question-section").animate({"width": (widthQuestionSection-360)+"px"})
      $(this).find(".fa").removeClass("fa-chevron-left").addClass("fa-chevron-right")
    }
  })
});

function countOverviewQuestionStatus()
{
  var nat = $(".exam_question_container.qtn-not-answered").length;
  var at = $(".exam_question_container.qtn-answered").length;
  var namt = $(".exam_question_container.qtn-not-answered.qtn-marked").length;
  var amt = $(".exam_question_container.qtn-answered.qtn-marked").length;
  $(".btn-question-number-block-static.btn-not-answered:not(.btn-marked)").html(nat);
  $(".btn-question-number-block-static.btn-answered:not(.btn-marked)").html(at);
  $(".btn-question-number-block-static.btn-not-answered.btn-marked").html(namt);
  $(".btn-question-number-block-static.btn-answered.btn-marked").html(amt);
}

function switchQuestion(qb) 
{
  var cq = $(".exam_question_container.active").attr('data-question-id');
  if(cq!=qb) {
    $(".exam_question_container").removeClass('active');
    $("[data-question-id='"+qb+"']").addClass('active');
    checkVisitedQuestion();
  }
}

function openReviewModalForCurrentQuestion() 
{
  var qn = $(".exam_question_container.active").find('.question_number').html();
  var q = $(".exam_question_container.active").find('.question').text();
  $("#review_question").html(qn);
  var question_review = $(".exam_question_container.active").find(".question_review").text();
      question_review = question_review.replace("Review : ", "");
  $("#exam_question_review").val(question_review);
  $("#MarkReviewModal").modal();
}

function markReviewForCurrentQuestion() 
{
  var question_review = $("textarea[name='exam_question_review']").val();
  if(question_review == '') {
    Swal.fire({title: 'Warning!',text: "Please write a review",icon: 'warning',confirmButtonText: 'Ok'})
  } else {
    var cq = $(".exam_question_container.active").attr('data-question-id');
    $.ajax({
      url: APP_URL+'/mark-review',
      type: 'POST',
      data: $("#examination_"+cq).serialize() + "&question_review="+question_review,
      dataType: 'JSON',
      success: function (data) {
        $(".exam_question_container.active").find('.question_review').html('<b>Review : </b>'+question_review);
        $("#MarkReviewModal").modal('hide');
        
        if(!$("[data-question-btn-id='"+cq+"']").hasClass('btn-marked')) {
          $("[data-question-btn-id='"+cq+"']").addClass('btn-marked');
        }
        if(!$(".exam_question_container.active").hasClass('qtn-marked')) {
          $(".exam_question_container.active").addClass('qtn-marked');
        }
        countOverviewQuestionStatus();
      }
    })
  }
}

function clearAnswer() 
{
  var cq = $(".exam_question_container.active").attr('data-question-id');
  var cqt = $(".exam_question_container.active").attr('data-question-type');
  switch (cqt) { 
    case '2': 
      $('input[name="answer_option['+cq+'][]"]').each(function(){
        if($(this).is(':checked')) {
          $(this).prop('checked', false);
        }
      })
      break;		
    case '5': 
      $('input[name="answer_option['+cq+']"]').val('');
      break;
    case '6':
      CKEDITOR.instances["answer_option"+cq].setData('');
      break;
    default:
      $('input[name="answer_option['+cq+']"]').each(function(){
        if($(this).is(':checked')) {
          $(this).prop('checked', false);
        }
      })
    break;
  }
  $("#clear_answer").prop("disabled",true);
}

function clearAnswerEnableOrDisable()
{
  var cq = $(".exam_question_container.active").attr('data-question-id');
  var cqt = $(".exam_question_container.active").attr('data-question-type');
  var isAnswered = getAnswer(cq,cqt);
  if(isAnswered=='undefined' || isAnswered == null || isAnswered == '') {
    $("#clear_answer").prop("disabled",true);
  } else {
    $("#clear_answer").prop("disabled",false);
  }
}

function getAnswer(cq,cqt) 
{
  switch (cqt) { 
    case '2': 
    var isAnswered = $("input[name='answer_option["+cq+"][]']:checked").length;
        isAnswered = (isAnswered>0) ? isAnswered : '';
      break;		
    case '5': 
    var isAnswered = $("input[name='answer_option["+cq+"]']").val();
      break;
    case '6':
      var isAnswered = CKEDITOR.instances["answer_option"+cq].getData();
      break;
    default:
      var isAnswered = $("input[name='answer_option["+cq+"]']:checked").val();
      break
  }
  return isAnswered;
}

async function countUnansweredQuestions() 
{
  var unAnsweredQuestions = 0;
  $(".exam_question_container").each(function() {
    var q = $(this).attr('data-question-id');
    var qt = $(this).attr('data-question-type');
    var isAnswered = getAnswer(q,qt);
    if(isAnswered=='undefined' || isAnswered == null || isAnswered == '') {
      unAnsweredQuestions++;
    }
  })
  return unAnsweredQuestions;
}

async function saveCurrentAnswer() 
{
  var cq = $(".exam_question_container.active").attr('data-question-id');
  for(var instanceName in CKEDITOR.instances) {
    CKEDITOR.instances[ instanceName ].updateElement();
  }
  return new Promise(function(resolve, reject) {
    $.ajax({
      url: APP_URL+'/save-answer',


      type: 'POST',
      data: $("#examination_"+cq).serialize(),
      dataType: 'JSON',
      success: function (data) {
        if(data.success == 1) {
          $("[data-question-btn-id='"+cq+"']").removeClass('btn-not-answered').addClass('btn-answered');
          $(".exam_question_container.active").removeClass('qtn-not-answered').addClass('qtn-answered');
          countOverviewQuestionStatus();
          resolve(data.success);
        } else if(data.success == 2) {
          $("[data-question-btn-id='"+cq+"']").removeClass('btn-answered').addClass('btn-not-answered');
          $(".exam_question_container.active").removeClass('qtn-answered').addClass('qtn-not-answered');
          countOverviewQuestionStatus();
          resolve(data.success);
        } else {
          Swal.fire({title: 'Warning!',text: data.message,icon: 'warning',confirmButtonText: 'Ok'})
          clearAnswer();
          resolve(data.success);
        }
      }
    })
  })
}

function finishExam() 
{
  countUnansweredQuestions().then(
    function(unansweredQuestions) {
      if(Number(unansweredQuestions)>0) {
        var warningText = "You didn't answered "+unansweredQuestions+" questions. Do you want to finish this exam?";
      } else {
        var warningText = "Do you want to finish this exam?";
      }
      Swal.fire({
        title: 'Warning!',text: warningText,icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
      }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
          window.location.href = APP_URL+'/end-exam';
        }
      })
    }
  );  
}

/* Init Ckeditor Editor */
function initCkeditor(editor)
{
  CKEDITOR.replace(editor, {
    extraPlugins: 'mathjax',
    mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
    height: 100,
    removeButtons: 'PasteFromWord',
    on :
    {
      instanceReady : function( ev )
      {
          this.focus();
      },
      key : function( ev )
      {
        clearAnswerEnableOrDisable();
      },
      paste : function( ev )
      {
        clearAnswerEnableOrDisable();
      }
    }
  });
  if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
    document.getElementById('ie8-warning').className = 'tip alert';
  }
}

//Jump any question through question overview button
$(".question-navigation").find('button').on('click',function() {
  var qb = $(this).attr('data-question-btn-id');
  switchQuestion(qb);
});

//Skip any question to Previous
$("#prev").on('click',function() {
 /* saveCurrentAnswer().then(
    function(value) {shiftPreviousQuestion()}
  ); */
  shiftPreviousQuestion();
});

//Mark current question for review
$("#mark_for_review").on('click', function() {
  openReviewModalForCurrentQuestion();
});

$(".btn-submit-review").on('click', function() {
  markReviewForCurrentQuestion();
})

//Skip any question to next
$("#next").on('click',function() {
 /* saveCurrentAnswer().then(
    function(value) {shiftNextQuestion()}
  );*/
  shiftNextQuestion();
});

//Action when answered
$('.answer-option').on("keyup change", function() {
  clearAnswerEnableOrDisable();
});

//Clear current Question answer
$("#clear_answer").on('click',function() { 
  clearAnswer();
  saveCurrentAnswer();
});

//Save answer of the current question and finish the exam
$("#save_finish").on('click',function() {
  saveCurrentAnswer().then(
    function(value) {finishExam()}
  );
});

$("#instruction").on('click',function() {
  $("#InstructionModal").modal();
})

$('input[name="all_question_one_file_upload"]').on("change", function() {
  var fileuploadBtn = $('#btn_file_upload');
  var fileUploadLoaderHtml = "<i class='fa fa-spinner fa-spin'></i> Uploading";
  var CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
  var file_data = $(this).prop('files')[0];
  var form_data = new FormData();
    form_data.append('_token', CSRF_TOKEN)                  
    form_data.append('file', file_data);
  $.ajax({
    url: $("#examination_file_upload").attr('action'),
    type: 'POST',
    data: form_data,
    cache: false,
    contentType: false,
    processData: false,
    dataType: 'JSON',
    beforeSend: function() {
      fileuploadBtn.html(fileUploadLoaderHtml);
    },
    success: function (data) {
      if(data.success == 1) {
        upHtml = '<i class="fa fa-exchange"></i> Change file';
        $("#uploaded_file").html(data.filename);
        Swal.fire({title: 'Success!', text: data.message, icon: 'success', confirmButtonText: 'Ok'})
      } else {
        Swal.fire({title: 'Warning!', text: data.message, icon: 'warning', confirmButtonText: 'Ok'})
      }
      fileuploadBtn.html(upHtml);
    },
    error: function(xhr) { // if error occured
      fileuploadBtn.html(upHtml);
      Swal.fire({title: 'Warning!',text: "Error occured.please try again",icon: 'warning',confirmButtonText: 'Ok'})
      $(placeholder).button('reset');
    },
    complete: function() {
      fileuploadBtn.html(upHtml);
    },
  })
})

// function closeIt()
// {
//   return "Any string value here forces a dialog box to \n" + 
//          "appear before closing the window.";
// }
// window.onbeforeunload = closeIt;