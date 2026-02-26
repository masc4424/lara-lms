var sectionalInterval ;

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
    mainInterval = setInterval(function() {
      --seconds;
      minutes = (seconds < 0) ? --minutes : minutes;
      if (minutes < 0) clearInterval(mainInterval);
      seconds = (seconds < 0) ? 59 : seconds;
      seconds = (seconds < 10) ? '0' + seconds : seconds;
      //minutes = (minutes < 10) ?  minutes : minutes;
      $('#exam_timer').html(minutes + ':' + seconds);
    }, 1000);
  } 
}

function startSectionalTimer()
{
  ag = $(".exam_question_container.active").attr('data-question-group');
  var fulltime =  $('#exam_timer_'+ag).html(); //This value will come from ajax
  var timer = fulltime.split(':');
  //by parsing integer, I avoid all extra string processing
  var minutes = parseInt(timer[0],10);
  var seconds = parseInt(timer[1],10);
  var delay = minutes*60*1000;
  setTimeout(function(){ 
    changeGroup();
  }, delay);
  sectionalInterval = setInterval(function() {
    --seconds;
    minutes = (seconds < 0) ? --minutes : minutes;
    //if (minutes < 0) clearInterval(sectionalInterval);
    seconds = (seconds < 0) ? 59 : seconds;
    seconds = (seconds < 10) ? '0' + seconds : seconds;
    //minutes = (minutes < 10) ?  minutes : minutes;
    $('#exam_timer_'+ag).html(minutes + ':' + seconds);
  }, 1000);
}

function checkVisitedQuestion()
{
  var cq = $(".exam_question_container.active").attr('data-question-id');
      ag = $(".exam_question_container.active").attr('data-question-group');
  var gqf = $("#subject-group-"+ag).find(".exam_question_container:first").attr('data-question-id');
  var gql = $("#subject-group-"+ag).find(".exam_question_container:last").attr('data-question-id');
      lvq[ag] = cq;
  var cqt = $(".exam_question_container.active").attr('data-question-type');
  if(cq==gqf) {
    $("#prev").prop('disabled',true);
    $("#next").prop('disabled',false);
  } else {
    $("#prev").prop('disabled',false);
    $("#next").prop('disabled',false);
    if(cq==gql) {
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
  $('[data-subject-group="'+ag+'"]').addClass('disabled');
  if($('[data-subject-group="'+ag+'"]').parent('.nav-item').next().find('.nav-link').length>0) {
    ag = $('[data-subject-group="'+ag+'"]').parent('.nav-item').next().find('.nav-link').attr('data-subject-group');
    $('[data-subject-group="'+ag+'"]').removeClass('disabled');
    $('.nav-tabs a[href="#subject-group-'+ag+'"]').tab('show');
    var gqf = $("#subject-group-"+ag).find(".exam_question_container:first").attr('data-question-id');
    switchQuestion(gqf);
    clearInterval(sectionalInterval);
    startSectionalTimer();
  } else {
    saveCurrentAnswer().then(
      function(value) {window.location.href = APP_URL+'/end-exam'; }
    );
  }
}

function shiftPreviousQuestion()
{
  
  var cq = $(".exam_question_container.active").attr('data-question-id');
  var gqf = $("#subject-group-"+ag).find(".exam_question_container:first").attr('data-question-id');
  if(Number(cq)>Number(gqf)) {
    if($("[data-question-btn-id='"+cq+"']").hasClass('btn-not-visited')) {
      $("[data-question-btn-id='"+cq+"']").removeClass('btn-not-visited').addClass('btn-not-answered');
    }
    var pq = Number(cq)-1;
    switchQuestion(pq);
  }
}

function shiftNextQuestion() 
{
  ag = $(".exam_question_container.active").attr('data-question-group');
  var gql = $("#subject-group-"+ag).find(".exam_question_container:last").attr('data-question-id');
  var cq = $(".exam_question_container.active").attr('data-question-id');
  if(Number(cq)<Number(gql)) {
    var nq = Number(cq)+1;
    switchQuestion(nq);
  }
}

function initExam()
{
  //startTimer();
  startSectionalTimer();
  checkVisitedQuestion();

  //Submit Section
  $(".btn-save-section").on('click',function() { 
    Swal.fire({
      title: 'Warning!',text: "You can't switch to the previous section. Are you sure to want to complete this section?",icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        saveCurrentAnswer().then(
          function(value) {changeGroup()}
        );
      }
    })
  });
}