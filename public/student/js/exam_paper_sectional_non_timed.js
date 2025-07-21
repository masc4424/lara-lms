function startTimer() 
{
  if($('#exam_timer').length>0)
  {
    var fulltime = $('#exam_timer').html(); //This value will come from ajax
    var timer = fulltime.split(':');
    //by parsing integer, I avoid all extra string processing
    var minutes = parseInt(timer[0],10);
    var seconds = parseInt(timer[1],10);
    var delay = minutes*60*1000; 
    setTimeout(function(){ 
      saveCurrentAnswer().then(
        function(value) {window.location.href = APP_URL+'/end-exam'; }
      );
    }, delay);
    setInterval(function() {
      --seconds;
      minutes = (seconds < 0) ? --minutes : minutes;
      if (minutes < 0) clearInterval(interval);
      seconds = (seconds < 0) ? 59 : seconds;
      seconds = (seconds < 10) ? '0' + seconds : seconds;
      //minutes = (minutes < 10) ?  minutes : minutes;
      $('#exam_timer').html(minutes + ':' + seconds);
    }, 1000);
  } 
}

function checkVisitedQuestion()
{
  var tq = $(".exam_question_container").length;
  var cq = $(".exam_question_container.active").attr('data-question-id');
      ag = $(".exam_question_container.active").attr('data-question-group');
      lvq[ag] = cq;
  var cqt = $(".exam_question_container.active").attr('data-question-type');
  if(cq==1) {
    $("#prev").prop('disabled',true);
    $("#next").prop('disabled',false);
  } else {
    $("#prev").prop('disabled',false);
    $("#next").prop('disabled',false);
    if(cq==tq) {
      $("#next").prop('disabled',true);
    }
  }
  6==cqt?$(".upload-btn-wrapper").removeClass("d-none"):$(".upload-btn-wrapper").addClass("d-none");
  $(".btn-question-number-block").removeClass('btn-current');
  $("[data-question-btn-id='"+cq+"']").addClass('btn-current');
  $(".btn-question-number-block-static.btn-current").html(cq);
  clearAnswerEnableOrDisable();
  countOverviewQuestionStatus();
}

function changeGroup()
{
  $('.nav-tabs a[href="#subject-group-'+ag+'"]').tab('show');
  if(lvq[ag]=='undefined' || lvq[ag] == null || lvq[ag] == '') {
    gq = $("#subject-group-"+ag).find(".exam_question_container:first").attr('data-question-id');
  } else {
    gq = lvq[ag];
  }
  switchQuestion(gq);
}

function shiftPreviousQuestion()
{
  var cq = $(".exam_question_container.active").attr('data-question-id');
  if(cq>1) {
    if($("[data-question-btn-id='"+cq+"']").hasClass('btn-not-visited')) {
      $("[data-question-btn-id='"+cq+"']").removeClass('btn-not-visited').addClass('btn-not-answered');
    }
    var pq = Number(cq)-1;
    var nqg = $("[data-question-id='"+pq+"']").attr('data-question-group');
    ag!=nqg?(ag=nqg,lvq[ag]=pq,changeGroup()):switchQuestion(pq);
  }
}

function shiftNextQuestion() 
{
  var tq = $(".exam_question_container").length;
  var cq = $(".exam_question_container.active").attr('data-question-id');
  if(cq<tq) {
    var nq = Number(cq)+1;
    var nqg = $("[data-question-id='"+nq+"']").attr('data-question-group');
    ag!=nqg?(ag=nqg,lvq[ag]=nq,changeGroup()):switchQuestion(nq);
  }
}

function initExam()
{
  //startTimer();
  checkVisitedQuestion();
  //On change subject group
  $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    ag = $(e.target).attr("data-subject-group") // activated tab
    changeGroup();
  });
}