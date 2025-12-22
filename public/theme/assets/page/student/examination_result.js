/**
 * Examination
 * Author : Avik Basak (Senior Software Engineer)
 */

onlineExam = new function() {
  this.examConfig = $('#exam_panel').data('exam-type'),
  this.examPaused = $('#exam_panel').data('paused'),
  this.qtnCurrent = '';
  this.qtnCurrentGroup = '';
  this.qtnCurrentType = '';
  this.qtnTotal = $(".exam_question_container").length,
  this.lastVisitedQuestion = [],
  this.btnSaveSection = '.btn-save-section',
  this.sectionalInterval = '';

  this.htmlElement = {
		examInstruction: $('.exam-instruction'),
    examTimer: $('#exam_timer'),
    pauseTime: $('#pause_time'),
    qtnWrapper: $('.question-wrapper'),
    qtnGroupTab:$('a[data-toggle="tab"]'),
    qtnOverviewSection: $('.exam-question-overview-section'),
    qtnNavigation: $('.question-navigation'),
    qtnContainer: $('.exam_question_container'),
    qtnActiveContainer: $('.exam_question_container.active'),
    qtnReview:$("#review_question"),
    qtnReviewInput:$("textarea[name='exam_question_review']"),
    qtnFileuploadInput:$('input[name="all_question_one_file_upload"]'),
    btnInstruction:$("#instruction"),
    btnOverflowToggle: $(".overview-toggle-btn"),
    btnPrev: $("#prev"),
    btnNext: $("#next"),
    btnMarkReview:$("#mark_for_review"),
    btnSubmitReview:$(".btn-submit-review"),
    btnClearReview:$(".btn-clear-review"),
    btnAnswer:$('.answer-option'),
    btnFileUpload:$('#btn_file_upload'),
    btnClearAnswer:$("#clear_answer"),
    btnFinish:$("#save_finish"),
    blockCurrent:$(".btn-question-number-block-static.btn-current"),
    modalReview:$("#MarkReviewModal"),
    modalInstruction:$("#InstructionModal"),
    textEditor: $(".editor"),
    htmlBtnFileUpload: $('#btn_file_upload').html()
	};

  this.countOverviewQuestionStatus = function () {
    $(".btn-question-number-block-static.btn-answered.btn-marked").html($(".exam_question_container.qtn-answered.qtn-marked").length),
    $(".btn-question-number-block-static.btn-not-answered.btn-marked").html($(".exam_question_container.qtn-not-answered.qtn-marked").length),
    $(".btn-question-number-block-static.btn-answered:not(.btn-marked)").html($(".exam_question_container.qtn-answered").length),
    $(".btn-question-number-block-static.btn-not-answered:not(.btn-marked)").html($(".exam_question_container.qtn-not-answered").length);
    this.pausedExam();
  }

  this.initCkeditor = function (editor) {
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
          this.clearAnswerEnableOrDisable();
        },
        paste : function( ev )
        {
          this.clearAnswerEnableOrDisable();
        }
      }
    });
    if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
      document.getElementById('ie8-warning').className = 'tip alert';
    }
  }

  this.closeBrowser = function() {
    return "Any string value here forces a dialog box to \n" + 
          "appear before closing the window.";
  }

  this.initExam = function () {
    onlineExam.checkVisitedQuestion();
  }

  this.startTimer = function () {
    if(this.htmlElement.examTimer.length>0)
    {
      var fulltime = this.htmlElement.examTimer.html(); //This value will come from ajax
      var timer = fulltime.split(':');
      //by parsing integer, I avoid all extra string processing
      var minutes = parseInt(timer[0],10);
      var seconds = parseInt(timer[1],10);
      var delay = minutes*60*1000;
      setTimeout(function(){ 
        onlineExam.saveAnswer().then(
          function(value) {window.location.href = APP_URL+'/end-exam';}
        );
      }, delay);
      setInterval(function() {
        --seconds;
        if(seconds < 0) {
          minutes = --minutes;
          onlineExam.saveAnswer();
        } else {
          minutes = minutes;
        }
        if (minutes < 0) clearInterval(interval);
        seconds = (seconds < 0) ? 59 : seconds;
        seconds = (seconds < 10) ? '0' + seconds : seconds;
        //minutes = (minutes < 10) ?  minutes : minutes;
        onlineExam.htmlElement.examTimer.html(minutes + ':' + seconds);
      }, 1000);
    }
  }

  this.startSectionalTimer = function () {
    this.qtnCurrentGroup = $('.exam_question_container.active').data('question-group');
    var fulltime =  $('#exam_timer_'+this.qtnCurrentGroup).html(); //This value will come from ajax
    var timer = fulltime.split(':');
    //by parsing integer, I avoid all extra string processing
    var minutes = parseInt(timer[0],10);
    var seconds = parseInt(timer[1],10);
    var delay = minutes*60*1000;
    setTimeout(function(){ 
      changeGroup();
    }, delay);
    this.sectionalInterval = setInterval(function() {
      --seconds;
      minutes = (seconds < 0) ? --minutes : minutes;
      //if (minutes < 0) clearInterval(sectionalInterval);
      seconds = (seconds < 0) ? 59 : seconds;
      seconds = (seconds < 10) ? '0' + seconds : seconds;
      //minutes = (minutes < 10) ?  minutes : minutes;
      $('#exam_timer_'+this.qtnCurrentGroup).html(minutes + ':' + seconds);
    }, 1000);
  }

  this.checkVisitedQuestion = function () {
    this.qtnCurrent = $('.exam_question_container.active').data('question-id');
    this.qtnCurrentType = $('.exam_question_container.active').data('question-type');
    this.qtnCurrentGroup = $('.exam_question_container.active').data('question-group');
    this.lastVisitedQuestion[this.qtnCurrentGroup] = this.qtnCurrent;
    
    if(this.examConfig == 'st')
    {
      var gqf = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:first").data('question-id');
      var gql = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:last").data('question-id');
      if(this.qtnCurrent==gqf) {
        this.htmlElement.btnPrev.prop('disabled',true);
        this.htmlElement.btnNext.prop('disabled',false);
      } else {
        this.htmlElement.btnPrev.prop('disabled',false);
        this.htmlElement.btnNext.prop('disabled',false);
        if(this.qtnCurrent==gql) {
          this.htmlElement.btnNext.prop('disabled',true);
        }
      }
    }
    else if(this.examConfig == 'snt')
    {
      // For snt mode, check if we're at the last question of current section
      var currentSectionLastQ = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:last").data('question-id');
      var currentSectionFirstQ = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:first").data('question-id');
      
      // Check if there's a next section
      var currentTab = $('[data-subject-group="'+this.qtnCurrentGroup+'"]');
      var hasNextSection = currentTab.parent('.nav-item').next().find('.nav-link[data-subject-group]').length > 0;
      
      // Disable prev button ONLY if we're at the absolute first question (question 1)
      if(this.qtnCurrent == 1) {
        this.htmlElement.btnPrev.prop('disabled', true);
      } else {
        // Enable prev button for all other questions (allows navigation back across sections)
        this.htmlElement.btnPrev.prop('disabled', false);
      }
      
      // Disable next if last question of last section
      if(this.qtnCurrent == currentSectionLastQ && !hasNextSection) {
        this.htmlElement.btnNext.prop('disabled', true);
      } else if(this.qtnCurrent == this.qtnTotal) {
        this.htmlElement.btnNext.prop('disabled', true);
      } else {
        this.htmlElement.btnNext.prop('disabled', false);
      }
    }
    else
    {
      if(this.qtnCurrent==1) {
        this.htmlElement.btnPrev.prop('disabled',true);
        this.htmlElement.btnNext.prop('disabled',false);
      } else {
        this.htmlElement.btnPrev.prop('disabled',false);
        this.htmlElement.btnNext.prop('disabled',false);
        if(this.qtnCurrent==this.qtnTotal) {
          this.htmlElement.btnNext.prop('disabled',true);
        }
      }
    }
    
    6==this.qtnCurrentType?$(".upload-btn-wrapper").removeClass("d-none"):$(".upload-btn-wrapper").addClass("d-none");
    $(".btn-question-number-block").removeClass('btn-current');
    $("[data-question-btn-id='"+this.qtnCurrent+"']").addClass('btn-current');
    this.htmlElement.blockCurrent.html(this.qtnCurrent);
    this.clearAnswerEnableOrDisable();
    this.countOverviewQuestionStatus();
  }

  this.changeGroup = function () {
    if(this.examConfig == 'st')
    {
      $('[data-subject-group="'+this.qtnCurrentGroup+'"]').addClass('disabled');
      if($('[data-subject-group="'+this.qtnCurrentGroup+'"]').parent('.nav-item').next().find('.nav-link').length>0) {
        this.qtnCurrentGroup = $('[data-subject-group="'+this.qtnCurrentGroup+'"]').parent('.nav-item').next().find('.nav-link').attr('data-subject-group');
        $('[data-subject-group="'+this.qtnCurrentGroup+'"]').removeClass('disabled');
        $('.nav-tabs a[href="#subject-group-'+this.qtnCurrentGroup+'"]').tab('show');
        var gqf = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:first").attr('data-question-id');
        onlineExam.switchQuestion(gqf);
        clearInterval(this.sectionalInterval);
        onlineExam.startSectionalTimer();
      }
    }
    else
    {
      // Activate the tab first
      var targetTab = $('.nav-tabs a[href="#subject-group-'+this.qtnCurrentGroup+'"]');
      if(targetTab.length > 0) {
        targetTab.tab('show');
      }
      
      // Wait for tab to be fully shown
      setTimeout(function() {
        var gq;
        var targetSection = $("#subject-group-"+onlineExam.qtnCurrentGroup);
        
        if(targetSection.length === 0) {
          console.error('Section not found:', onlineExam.qtnCurrentGroup);
          return;
        }
        
        if(typeof onlineExam.lastVisitedQuestion[onlineExam.qtnCurrentGroup] === 'undefined' || 
          onlineExam.lastVisitedQuestion[onlineExam.qtnCurrentGroup] == null || 
          onlineExam.lastVisitedQuestion[onlineExam.qtnCurrentGroup] == '') {
          // Get first question of this group
          gq = targetSection.find(".exam_question_container:first").data('question-id');
        } else {
          // Use last visited question
          gq = onlineExam.lastVisitedQuestion[onlineExam.qtnCurrentGroup];
        }
        
        if(gq) {
          onlineExam.switchQuestion(gq);
        }
      }, 150);
    }
  }

  this.shiftPreviousQuestion = function () {
    if(this.examConfig == 'st')
    {
      var gqf = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:first").data('question-id');
      if(Number(this.qtnCurrent)>Number(gqf)) {
        if($("[data-question-btn-id='"+this.qtnCurrent+"']").hasClass('btn-not-visited')) {
          $("[data-question-btn-id='"+this.qtnCurrent+"']").removeClass('btn-not-visited').addClass('btn-not-answered');
        }
        var pq = Number(this.qtnCurrent)-1;
        this.switchQuestion(pq);
      }
    }
    else if(this.examConfig == 'snt')
    {
      if(this.qtnCurrent>1) {
        if($("[data-question-btn-id='"+this.qtnCurrent+"']").hasClass('btn-not-visited')) {
          $("[data-question-btn-id='"+this.qtnCurrent+"']").removeClass('btn-not-visited').addClass('btn-not-answered');
        }
        var pq = Number(this.qtnCurrent)-1;
        
        // Get the group of previous question
        var prevQuestionGroup = $("[data-question-id='"+pq+"']").data('question-group');
        
        if(prevQuestionGroup != this.qtnCurrentGroup) {
          // Previous question is in different section
          this.qtnCurrentGroup = prevQuestionGroup;
          this.lastVisitedQuestion[this.qtnCurrentGroup] = pq;
          this.changeGroup();
        } else {
          // Stay in same section
          this.switchQuestion(pq);
        }
      }
    }
    else
    {
      if(this.qtnCurrent>1) {
        if($("[data-question-btn-id='"+this.qtnCurrent+"']").hasClass('btn-not-visited')) {
          $("[data-question-btn-id='"+this.qtnCurrent+"']").removeClass('btn-not-visited').addClass('btn-not-answered');
        }
        var pq = Number(this.qtnCurrent)-1;
        this.switchQuestion(pq);
      }
    }
  }

  this.shiftNextQuestion = function () {
    if(this.examConfig == 'st')
    {
      var gql = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:last").data('question-id');
      if(Number(this.qtnCurrent)<Number(gql)) {
        var nq = Number(this.qtnCurrent)+1;
        this.switchQuestion(nq);
      }
    }
    else if(this.examConfig == 'snt')
    {
      // Get current section's last question
      var currentSectionLastQ = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:last").data('question-id');
      
      // Check if we're at the last question of current section
      if(Number(this.qtnCurrent) >= Number(currentSectionLastQ)) {
        // Try to move to next section
        var currentTab = $('[data-subject-group="'+this.qtnCurrentGroup+'"]');
        var nextTab = currentTab.parent('.nav-item').next().find('.nav-link[data-subject-group]');
        
        if(nextTab.length > 0) {
          // There is a next section
          var nextGroup = nextTab.data('subject-group');
          this.qtnCurrentGroup = nextGroup;
          
          // Get first question of next section
          var nextSectionFirstQ = $("#subject-group-"+nextGroup).find(".exam_question_container:first").data('question-id');
          this.lastVisitedQuestion[this.qtnCurrentGroup] = nextSectionFirstQ;
          
          this.changeGroup();
        }
      } else {
        // Stay in same section, move to next question
        var nq = Number(this.qtnCurrent) + 1;
        this.switchQuestion(nq);
      }
    }
    else
    {
      if(this.qtnCurrent<this.qtnTotal) {
        var nq = Number(this.qtnCurrent)+1;
        this.switchQuestion(nq);
      }
    }
  }

  this.switchQuestion = function (qb) {
    if(this.qtnCurrent!=qb) {
      // Ensure the question exists
      var targetQuestion = $("[data-question-id='"+qb+"']");
      if(targetQuestion.length === 0) {
        console.error('Question not found:', qb);
        return;
      }
      
      // Get the group of target question
      var targetGroup = targetQuestion.data('question-group');
      
      // If switching to different group in snt mode, make sure tab is active
      if(this.examConfig == 'snt' && targetGroup != this.qtnCurrentGroup) {
        this.qtnCurrentGroup = targetGroup;
        $('.nav-tabs a[href="#subject-group-'+targetGroup+'"]').tab('show');
      }
      
      this.htmlElement.qtnContainer.removeClass('active');
      targetQuestion.addClass('active');
      this.checkVisitedQuestion();
    }
  }

  this.openReviewModal = function () {
    var qn = $('.exam_question_container.active').find('.question_number').html();
    var qr = $('.exam_question_container.active').find(".question_review").text();
        qr = qr.replace("Review : ", "");
        qr = $.trim(qr);
    this.htmlElement.qtnReview.html(qn);
    this.htmlElement.qtnReviewInput.val(qr);
    this.htmlElement.modalReview.modal();
  }

  this.markReview = function () {
    var qr = this.htmlElement.qtnReviewInput.val();
    if(qr == '') {
      Swal.fire({title: 'Warning!',text: "Please write a review",icon: 'warning',confirmButtonText: 'Ok'})
    } else {
      $.ajax({
        url: APP_URL+'/mark-review',
        type: 'POST',
        data: $("#examination_"+this.qtnCurrent).serialize() + "&question_review="+qr,
        dataType: 'JSON',
        success: function (data) {
          $('.exam_question_container.active').find('.question_review').html('<b>Review : </b>'+qr);
          onlineExam.htmlElement.modalReview.modal('hide');
          if(!$("[data-question-btn-id='"+onlineExam.qtnCurrent+"']").hasClass('btn-marked')) {
            $("[data-question-btn-id='"+onlineExam.qtnCurrent+"']").addClass('btn-marked');
          }
          if(!$('.exam_question_container.active').hasClass('qtn-marked')) {
            $('.exam_question_container.active').addClass('qtn-marked');
          }
          onlineExam.countOverviewQuestionStatus();
        }
      })
    }
  }

  this.clearReview = function () {
    var qr = '';
    $.ajax({
      url: APP_URL+'/mark-review',
      type: 'POST',
      data: $("#examination_"+this.qtnCurrent).serialize() + "&question_review="+qr,
      dataType: 'JSON',
      success: function (data) {
        $('.exam_question_container.active').find('.question_review').html('');
        onlineExam.htmlElement.modalReview.modal('hide');
        if($("[data-question-btn-id='"+onlineExam.qtnCurrent+"']").hasClass('btn-marked')) {
          $("[data-question-btn-id='"+onlineExam.qtnCurrent+"']").removeClass('btn-marked');
        }
        if($('.exam_question_container.active').hasClass('qtn-marked')) {
          $('.exam_question_container.active').removeClass('qtn-marked');
        }
        onlineExam.countOverviewQuestionStatus();
      }
    })
  }

  this.clearAnswer = function () {
    switch(this.qtnCurrentType)
    {
      case 1:
        $('input[name="answer_option['+this.qtnCurrent+']"]').each(function(){
          if($(this).is(':checked')) {
            $(this).prop('checked', false);
          }
        })
        break;
      case 2: 
        $('input[name="answer_option['+this.qtnCurrent+'][]"]').each(function(){
          if($(this).is(':checked')) {
            $(this).prop('checked', false);
          }
        })
        break;
      case 5: 
        $('input[name="answer_option['+this.qtnCurrent+']"]').val('');
        break;
      case 6:
        CKEDITOR.instances["answer_option"+this.qtnCurrent].setData('');
        break;
      default:
        $('input[name="answer_option['+this.qtnCurrent+']"]').each(function(){
          if($(this).is(':checked')) {
            $(this).prop('checked', false);
          }
        })
      break;
    }
    this.htmlElement.btnClearAnswer.prop("disabled",true);
  }

  this.clearAnswerEnableOrDisable = function () {
    var isAnswered = this.getAnswer(this.qtnCurrent,this.qtnCurrentType);
    if(isAnswered=='undefined' || isAnswered == null || isAnswered == '') {
      this.htmlElement.btnClearAnswer.prop("disabled",true);
    } else {
      this.htmlElement.btnClearAnswer.prop("disabled",false);
    }
  }

  this.getAnswer = function (cq,cqt) {
    switch (cqt) 
    {
      case 1:
        var isAnswered = $("input[name='answer_option["+cq+"]']:checked").val();
        break 
      case 2: 
      var isAnswered = $("input[name='answer_option["+cq+"][]']:checked").length;
          isAnswered = (isAnswered>0) ? isAnswered : '';
        break;		
      case 5: 
      var isAnswered = $("input[name='answer_option["+cq+"]']").val();
        break;
      case 6:
        var isAnswered = CKEDITOR.instances["answer_option"+cq].getData();
        break;
      default:
        var isAnswered = $("input[name='answer_option["+cq+"]']:checked").val();
        break
    }
    return isAnswered;
  }

  this.countUnansweredQuestions = async function () {
    var qtnNotanswered = 0;
    this.htmlElement.qtnContainer.each(function() {
      var q = $(this).data('question-id');
      var qt = $(this).data('question-type');
      var isAnswered = onlineExam.getAnswer(q,qt);
      if(isAnswered=='undefined' || isAnswered == null || isAnswered == '') {
        qtnNotanswered++;
      }
    })
    return qtnNotanswered;
  }

  this.saveAnswer = async function () {
    for(var instanceName in CKEDITOR.instances) {
      CKEDITOR.instances[ instanceName ].updateElement();
    }
    return new Promise(function(resolve, reject) {
      $.ajax({
        url: APP_URL+'/save-answer',
        headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
        type: 'POST',
        data: $("#examination_"+onlineExam.qtnCurrent).serialize(),
        dataType: 'JSON',
        success: function (data) {
          if(data.success == 1) {
            $("[data-question-btn-id='"+onlineExam.qtnCurrent+"']").removeClass('btn-not-answered').addClass('btn-answered');
            $('.exam_question_container.active').removeClass('qtn-not-answered').addClass('qtn-answered');
            onlineExam.countOverviewQuestionStatus();
            resolve(data.success);
          } else if(data.success == 2) {
            $("[data-question-btn-id='"+onlineExam.qtnCurrent+"']").removeClass('btn-answered').addClass('btn-not-answered');
            $('.exam_question_container.active').removeClass('qtn-answered').addClass('qtn-not-answered');
            onlineExam.countOverviewQuestionStatus();
            resolve(data.success);
          } else {
            Swal.fire({title: 'Warning!',text: data.message,icon: 'warning',confirmButtonText: 'Ok'})
            onlineExam.clearAnswer();
            resolve(data.success);
          }
        }
      })
    })
  }

  this.pausedExam = function () {
    if(this.examPaused=='y')
    {
      Swal.fire({
        title: 'Time Paused!',
        text: "You can resume or leave from examination",
        icon: 'success',
        showCancelButton: true,
        confirmButtonText: 'Resume',
        cancelButtonText: 'Leave',
        allowOutsideClick: false,
        allowEscapeKey: false
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = APP_URL+'/student/resume-exam/8';
        } else {
          alert('Leave');
        }
      })
    }
  }

  this.finishExam = function () {
    this.countUnansweredQuestions().then(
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
}

$(document).ready(function() {
  onlineExam.htmlElement.textEditor.each(function() {
    onlineExam.initCkeditor($(this).attr('id'));
  })
  onlineExam.initExam();
  $(".overview-toggle-btn").css({"top":((onlineExam.htmlElement.qtnOverviewSection.height()/2)-20)+"px"})
  $(".overview-toggle-btn").on('click',function() {
    if($(this).parent().hasClass('open')) {
      $(this).parent().removeClass("open")
      $(this).parent().animate({"right":"-350px"})
      $(this).parent().parent().find(".exam-question-section").animate({"width":"99%"})
      $(this).find(".fa").removeClass("fa-chevron-right").addClass("fa-chevron-left")
    } else {
      if(this.examConfig == 'nt') {
        var questionWrapperWidth = $('.question-wrapper').width();
      } else {
        var questionWrapperWidth = $("#subject-group-"+onlineExam.qtnCurrentGroup).find('.question-wrapper').width();
      }
      $(this).parent().addClass("open")
      $(this).parent().animate({"right":"0"})
      $(this).parent().parent().find(".exam-question-section").animate({"width": (questionWrapperWidth-360)+"px"})
      $(this).find(".fa").removeClass("fa-chevron-left").addClass("fa-chevron-right")
    }
  })
});

//Jump any question through question overview button
onlineExam.htmlElement.qtnNavigation.find('button').on('click',function() {
  onlineExam.switchQuestion($(this).data('question-btn-id'));
});

//Skip any question to Previous
onlineExam.htmlElement.btnPrev.on('click',function() {
  onlineExam.shiftPreviousQuestion();
  // onlineExam.saveAnswer().then(
  //   function(value) {onlineExam.shiftPreviousQuestion()}
  // );
});

//Mark current question for review
onlineExam.htmlElement.btnMarkReview.on('click', function() {
  onlineExam.openReviewModal();
});

//Submit for review
onlineExam.htmlElement.btnSubmitReview.on('click', function() {
  onlineExam.markReview();
})

//Clear for review
onlineExam.htmlElement.btnClearReview.on('click', function() {
  onlineExam.clearReview();
})

//Skip any question to next
onlineExam.htmlElement.btnNext.on('click',function() {
  onlineExam.shiftNextQuestion();
  // onlineExam.saveAnswer().then(
  //   function(value) {onlineExam.shiftNextQuestion()}
  // );
});

//Action when answered
onlineExam.htmlElement.btnAnswer.on("keyup change", function() {
  onlineExam.clearAnswerEnableOrDisable();
});

//Clear current Question answer
onlineExam.htmlElement.btnClearAnswer.on('click',function() { 
  onlineExam.clearAnswer();
  onlineExam.saveAnswer();
});

//Save answer of the current question and finish the exam
onlineExam.htmlElement.btnFinish.on('click',function() {
  onlineExam.saveAnswer().then(
    function(value) {onlineExam.finishExam()}
  );
});

//Open instruction Modal
onlineExam.htmlElement.btnInstruction.on('click',function() {
  onlineExam.htmlElement.modalInstruction.modal();
})

onlineExam.htmlElement.qtnFileuploadInput.on("change", function() {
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
      onlineExam.htmlElement.btnFileUpload.html(fileUploadLoaderHtml);
    },
    success: function (data) {
      if(data.success == 1) {
        this.htmlElement.htmlBtnFileUpload = '<i class="fa fa-exchange"></i> Change file';
        $("#uploaded_file").html(data.filename);
        Swal.fire({title: 'Success!', text: data.message, icon: 'success', confirmButtonText: 'Ok'})
      } else {
        Swal.fire({title: 'Warning!', text: data.message, icon: 'warning', confirmButtonText: 'Ok'})
      }
      onlineExam.htmlElement.btnFileUpload.html(this.htmlElement.htmlBtnFileUpload);
    },
    error: function(xhr) { // if error occured
      onlineExam.htmlElement.btnFileUpload.html(this.htmlElement.htmlBtnFileUpload);
      Swal.fire({title: 'Warning!',text: "Error occured.please try again",icon: 'warning',confirmButtonText: 'Ok'})
      $(placeholder).button('reset');
    },
    complete: function() {
      onlineExam.htmlElement.btnFileUpload.html(this.htmlElement.htmlBtnFileUpload);
    },
  })
})

//On change subject group
if(onlineExam.examConfig == 'snt')
{
  onlineExam.htmlElement.qtnGroupTab.on('shown.bs.tab', function (e) {
    onlineExam.qtnCurrentGroup = $(e.target).data("subject-group") // activated tab
    onlineExam.changeGroup();
  });
}

//PauseTime
onlineExam.htmlElement.pauseTime.on('click',function() { 
  $.ajax({
    url: APP_URL+'/pause-exam',
    headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
    type: 'POST',
    dataType: 'JSON',
    success: function (data) {
      if(data.success == 1) {
        onlineExam.examPaused = 'y';
        $('#exam_panel').attr('data-paused',onlineExam.examPaused)
        onlineExam.pausedExam();
      }
    }
  })
})

//Submit Section
$(document).on('click',onlineExam.btnSaveSection,function() { 
  Swal.fire({
    title: 'Warning!',text: "You can't switch to the previous section. Are you sure to want to complete this section?",icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
  }).then((result) => {
    /* Read more about isConfirmed, isDenied below */
    if (result.isConfirmed) {
      onlineExam.saveAnswer().then(
        function(value) {onlineExam.changeGroup()}
      );
    }
  })
});