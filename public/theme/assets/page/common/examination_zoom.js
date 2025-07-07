/**
 * Online Examination
 * Author : Avik Basak (Senior Software Engineer)
 * Version : 1.0
 */

onlineExam = new function() {
  this.examId = $('#exam_panel').data('exam-id'),
  this.examAssignId = $('#exam_panel').data('assign-exam-id'),
  this.examConfig = $('#exam_panel').data('exam-type'),
  this.examPaused = $('#exam_panel').data('paused'),
  this.examProctoring = $('#exam_panel').data('proctoring'),
  this.examRoute = $('#exam_panel').data('exam-route'),
  this.dashboardRoute = $('#leave_exam').data('href'),
  this.isNavigation = $('#exam_panel').data('qnavigation'),
  this.hasManualSubmit = $('#exam_panel').data('manual-submit'),
  this.qtnCurrent = '';
  this.qtnCurrentGroup = '';
  this.qtnCurrentGroupName = '';
  this.qtnCurrentType = '';
  this.qtnTotal = $(".exam_question_container").length,
  this.lastVisitedQuestion = [],
  this.btnSaveSection = '.btn-save-section',
  this.interval = '';
  this.sectionalInterval = '';
  this.proctoringInterval = '';
  this.enableInternet = 1;
  this.internetCheckInterval = '';

  this.htmlElement = {
		examInstruction: $('.exam-instruction'),
    examTimerContainer:$("#exam_timer_container"),
    examTimer: $('#exam_timer'),
    pauseTime: $('#pause_time'),
    leaveTime: $('#leave_exam'),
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
    btnUploadModal:$('#btn_upload_modal'),
    btnFileUpload:$('#btn_file_upload'),
    btnRemove:$('#btn_remove'),
    btnClearAnswer:$("#clear_answer"),
    btnFinish:$("#save_finish"),
    blockCurrent:$(".btn-question-number-block-static.btn-current"),
    modalReview:$("#MarkReviewModal"),
    modalInstruction:$("#InstructionModal"),
    modalUploadFile:$("#modalUploadFile"),
    textEditor: $(".editor"),
    htmlBtnFileUpload: $('#btn_file_upload').html(),
    htmlBtnRemove: $('#btn_remove').html(),
    htmlFileUpload: $('.custom-upload-button'),
    htmlFileUploaded: $('.custom-uploaded-button')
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
        key : function(ev)
        {
          this.clearAnswerEnableOrDisable();
        },
        paste : function(ev)
        {
          ev.cancel(); // Prevent pasting
          Swal.fire({title: 'Warning!',text: "Copy Paste is disabled for this exam",icon: 'warning',confirmButtonText: 'Ok'})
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
    if(onlineExam.examConfig == 'st')
    {
      onlineExam.startTimer();
      onlineExam.startSectionalTimer();
      onlineExam.checkVisitedQuestion();
      onlineExam.proctoringExam();
      onlineExam.internetCheck();
      onlineExam.countSubjectiveQuestions().then(
        function(subjectiveQuestion) {
          if(Number(subjectiveQuestion)>0) {
            $(".upload-btn-wrapper").removeClass("d-none")
          } else {
            $(".upload-btn-wrapper").addClass("d-none");
          }
        }
      );
    }
    else {
      onlineExam.startTimer();
      onlineExam.checkVisitedQuestion();
      onlineExam.proctoringExam();
      onlineExam.internetCheck();
      onlineExam.countSubjectiveQuestions().then(
        function(subjectiveQuestion) {
          if(Number(subjectiveQuestion)>0) {
            $(".upload-btn-wrapper").removeClass("d-none")
          } else {
            $(".upload-btn-wrapper").addClass("d-none");
          }
        }
      );
    }
  }

  this.startTimer = function () {
    if(this.htmlElement.examTimer.length>0)
    {
      var fulltime = this.htmlElement.examTimer.html();
      var timer = fulltime.split(':');
      var minutes = parseInt(timer[0],10);
      var seconds = parseInt(timer[1],10);
      var remainingSeconds = (minutes * 60) + seconds;
      onlineExam.interval = setInterval(function() {
        if (remainingSeconds <= 0) {
          onlineExam.htmlElement.examTimer.html("0:00");
          clearInterval(onlineExam.interval);
          onlineExam.saveAnswer().then(
            function(value) { 
              onlineExam.examProcess();

              let redirectUrl = document.querySelector('[data-href]').getAttribute('data-href');
              window.location.href = redirectUrl;
            }
          );
        }
        if(remainingSeconds%30==0) {
          onlineExam.saveAnswer();
        }
        onlineExam.htmlElement.examTimer.html(onlineExam.formatTime(remainingSeconds));
        remainingSeconds--;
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
      onlineExam.changeGroup();
    }, delay);
    onlineExam.sectionalInterval = setInterval(function() {
      --seconds;
      minutes = (seconds < 0) ? --minutes : minutes;
      if (minutes < 0) clearInterval(onlineExam.sectionalInterval);
      seconds = (seconds < 0) ? 59 : seconds;
      seconds = (seconds < 10) ? '0' + seconds : seconds;
      //minutes = (minutes < 10) ?  minutes : minutes;
      console.log(minutes + ':' + seconds)
      $('#exam_timer_'+onlineExam.qtnCurrentGroup).html(minutes + ':' + seconds);
    }, 1000);
  }

  this.formatTime = function(totalSeconds) {
    var hours = Math.floor(totalSeconds / 3600);
    var minutes = Math.floor((totalSeconds % 3600) / 60);
    var seconds = totalSeconds % 60;
    
    // Pad with leading zeros
    seconds = (seconds < 10) ? '0' + seconds : seconds;
    minutes = (minutes < 10) ? '0' + minutes : minutes;
    hours = (hours < 10) ? '0' + hours : hours;
    
    // Return format based on duration
    if (hours > 0) {
      return hours + 'h ' + minutes + 'm ' + seconds + 's';
    } else if (minutes > 0) {
      return minutes + 'm ' + seconds + 's';
    } else {
      return seconds + 's';
    }
  }

  this.internetCheck = function() {
    onlineExam.internetCheckInterval = setInterval(function() {
      if (!navigator.onLine) {
          onlineExam.enableInternet = 0;
          clearInterval(onlineExam.interval);
          Swal.fire({
            title: 'Warning!',
            text: "No Internet. Please do not refresh the page or close the browser.",
            icon: 'warning',
            confirmButtonText: 'Back to Home',
            allowOutsideClick: false,
            allowEscapeKey: false
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = onlineExam.examRoute;
            }
          })
      } else if(onlineExam.enableInternet == 0) {
        onlineExam.saveAnswer();
        onlineExam.enableInternet = 1;
        Swal.close();
        onlineExam.startTimer();
      }
    }, 3000);
  }

  this.checkVisitedQuestion = function () {
    this.qtnCurrent = $('.exam_question_container.active').data('question-id');
    this.qtnCurrentType = $('.exam_question_container.active').data('question-type');
    this.qtnCurrentGroup = $('.exam_question_container.active').data('question-group');
    this.qtnCurrentGroupName = $('.exam_question_container.active').data('question-group-name');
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
          //this.htmlElement.btnNext.prop('disabled',true);
        }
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
          //this.htmlElement.btnNext.prop('disabled',true);
        }
      }
    }
    //6==this.qtnCurrentType?$(".upload-btn-wrapper").removeClass("d-none"):$(".upload-btn-wrapper").addClass("d-none");
    $(".btn-question-number-block").removeClass('btn-current');
    $("[data-question-btn-id='"+this.qtnCurrent+"']").addClass('btn-current');
    this.htmlElement.blockCurrent.html(this.qtnCurrent);
    if(this.qtnCurrentType == 12) {
      this.audioInput();
    }
    this.clearAnswerEnableOrDisable();
    this.countOverviewQuestionStatus();
  }

  this.changeGroup = function () {
    if(this.examConfig == 'st')
    {
      $('[data-subject-group="'+this.qtnCurrentGroup+'"]').addClass('disabled');
      $('[data-subject-group="'+this.qtnCurrentGroup+'"]').addClass('submitted-section').removeClass('not-submitted-section');
      if($('[data-subject-group="'+this.qtnCurrentGroup+'"]').parent('.nav-item').next().find('.nav-link').length>0) {
        this.qtnCurrentGroup = $('[data-subject-group="'+this.qtnCurrentGroup+'"]').parent('.nav-item').next().find('.nav-link').attr('data-subject-group');
        $('[data-subject-group="'+this.qtnCurrentGroup+'"]').removeClass('disabled');
        $('.nav-tabs a[href="#subject-group-'+this.qtnCurrentGroup+'"]').tab('show');
        var gqf = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:first").attr('data-question-id');
        onlineExam.switchQuestion(gqf);
        clearInterval(onlineExam.sectionalInterval);
        onlineExam.startSectionalTimer();
      } else {
        onlineExam.saveAnswer().then(
          function(value) {
            //window.location.href = APP_URL+'/end-exam'; 
            onlineExam.examProcess();
          
          }
        );
      }
    }
    else
    {
      $('.nav-tabs a[href="#subject-group-'+this.qtnCurrentGroup+'"]').tab('show');
      if(this.lastVisitedQuestion[this.qtnCurrentGroup]=='undefined' || this.lastVisitedQuestion[this.qtnCurrentGroup] == null || this.lastVisitedQuestion[this.qtnCurrentGroup] == '') {
        var gq = $("#subject-group-"+this.qtnCurrentGroup).find(".exam_question_container:first").data('question-id');
      } else {
        var gq = this.lastVisitedQuestion[this.qtnCurrentGroup];
      }
      this.switchQuestion(gq);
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
        var nqg = $("[data-question-id='"+pq+"']").data('question-group');
        this.qtnCurrentGroup!=nqg?(this.qtnCurrentGroup=nqg,this.lastVisitedQuestion[this.qtnCurrentGroup]=pq,this.changeGroup()):this.switchQuestion(pq);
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
      else if(Number(this.qtnCurrent)==Number(gql))
      {
        $(".btn-save-section[data-section='"+this.qtnCurrentGroup+"']").click();
      }
    }
    else if(this.examConfig == 'snt')
    {
      if(this.qtnCurrent<this.qtnTotal) {
        var nq = Number(this.qtnCurrent)+1;
        var nqg = $("[data-question-id='"+nq+"']").data('question-group');
        this.qtnCurrentGroup!=nqg?(this.qtnCurrentGroup=nqg,this.lastVisitedQuestion[this.qtnCurrentGroup]=nq,this.changeGroup()):this.switchQuestion(nq);
      }
      else if(this.qtnCurrent==this.qtnTotal)
      {
       this.finishExam();
      }
    }
    else
    {
      if(this.qtnCurrent<this.qtnTotal) {
        var nq = Number(this.qtnCurrent)+1;
        this.switchQuestion(nq);
      }
      else if(this.qtnCurrent==this.qtnTotal)
      {
       this.finishExam();
      }
    }
  }

  this.switchQuestion = function (qb) {
    if(this.qtnCurrent!=qb) {
      this.htmlElement.qtnContainer.removeClass('active');
      $("[data-question-id='"+qb+"']").addClass('active');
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
      case 12:
        const recordBtn = document.getElementById("record_"+this.qtnCurrent);
        const audioPlayer = document.getElementById("audioPlayer_"+this.qtnCurrent);
        $("#answer_option"+this.qtnCurrent).val('');
        audioPlayer.src = "";
        recordBtn.disabled = false;
        recordBtn.style.display = 'block';
        audioPlayer.style.display = 'none';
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

  this.audioInput = function() {
    let mediaRecorder;
    let audioChunks = [];
    let isPaused = false;

    const recordBtn = document.getElementById("record_"+this.qtnCurrent);
    const pauseBtn = document.getElementById("pause_"+this.qtnCurrent);
    const resumeBtn = document.getElementById("resume_"+this.qtnCurrent);
    const stopBtn = document.getElementById("stop_"+this.qtnCurrent);
    const audioPlayer = document.getElementById("audioPlayer_"+this.qtnCurrent);
    const recordingScreen = document.getElementById("recordingScreen_"+this.qtnCurrent);
    const loadingStatus = document.getElementById("loadingStatus_"+this.qtnCurrent);

    recordBtn.addEventListener("click", async () => {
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
          reader.onloadend = function () {
            let base64Audio = reader.result.split(',')[1];
            $("#answer_option"+onlineExam.qtnCurrent).val(base64Audio);
          };
          $("#answer_option"+onlineExam.qtnCurrent).val(audioUrl);
          onlineExam.clearAnswerEnableOrDisable();
        };
        recordBtn.disabled = true;
        pauseBtn.disabled = false;
        stopBtn.disabled = false;
    });

    pauseBtn.addEventListener("click", () => {
        if (mediaRecorder.state === "recording") {
            mediaRecorder.pause();
            isPaused = true;
            pauseBtn.disabled = true;
            resumeBtn.disabled = false;
            pauseBtn.style.display = 'none';
            resumeBtn.style.display = 'block';
            loadingStatus.innerHTML = 'Paused'
        }
    });

    resumeBtn.addEventListener("click", () => {
        if (mediaRecorder.state === "paused") {
            mediaRecorder.resume();
            isPaused = false;
            resumeBtn.disabled = true;
            pauseBtn.disabled = false;
            resumeBtn.style.display = 'none';
            pauseBtn.style.display = 'block';
            loadingStatus.innerHTML = '<i class="fas fa-sync-alt fa-pulse mr-2"></i> Recording...'
        }
    });

    stopBtn.addEventListener("click", () => {
        mediaRecorder.stop();
        recordBtn.disabled = false;
        pauseBtn.disabled = true;
        resumeBtn.disabled = true;
        stopBtn.disabled = true;
        recordingScreen.style.display = 'none';
    });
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
        var isAnswered = '';//CKEDITOR.instances["answer_option"+cq].getData();
        break;
      case 12:
        var isAnswered = $('#audioPlayer_'+cq).attr("src");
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

  this.countSubjectiveQuestions = async function() {
    var subjectiveCount = 0;
    this.htmlElement.qtnContainer.each(function() {
      var qt = $(this).data('question-type');
      if(qt == 6) subjectiveCount++;
    })
    return subjectiveCount;
  }

  this.saveAnswer = async function () {
    for(var instanceName in CKEDITOR.instances) {
      CKEDITOR.instances[ instanceName ].updateElement();
    }
    return new Promise(function(resolve, reject) {
      if(onlineExam.qtnCurrentType == 12) {
        // Create a new FormData object
        var form_data = new FormData();

        // Get the form element (replace 'yourFormId' with your actual form ID or class)
        var form = document.getElementById('examination_'+onlineExam.qtnCurrent); 

        // Loop through all form fields (including input, select, textarea)
        Array.from(form.elements).forEach(function(element) {
          if (element.name) {  // Make sure the element has a name attribute
            // Append each field to the FormData object
            form_data.append(element.name, element.value);
          }
        });

        form_data.append('assign_exam_student_id', onlineExam.examAssignId);

        $.ajax({
          url: APP_URL+'/save-answer',
          headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
          type: 'POST',
          contentType: false,
          processData: false,
          data: form_data,
          dataType: 'JSON',
          success: function (data) {
            if(data.force_leave === true) {
              window.location.href = data.redirect_url;
              return; // Exit the function
            }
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
          },
          error: function(xhr) {// if error occured
            if (xhr.status === 429) {
              Swal.fire({title: 'Warning!',text: "Server has not responding. Please contact to your Administrator or try again later.",icon: 'warning',confirmButtonText: 'Ok',allowOutsideClick: false,allowEscapeKey: false});
            }
          },
        })
      } else {
        var dataString = $("#examination_"+onlineExam.qtnCurrent).serialize();
        dataString += '&assign_exam_student_id=' + encodeURIComponent(onlineExam.examAssignId);

        $.ajax({
          url: APP_URL+'/save-answer',
          headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
          type: 'POST',
          data: dataString,
          dataType: 'JSON',
          success: function (data) {
            if(data.force_leave === true) {
              window.location.href = data.redirect_url;
              return; // Exit the function
            }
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
          },
          error: function(xhr) {// if error occured
            if (xhr.status === 429) {
              Swal.fire({title: 'Warning!',text: "Server has not responding. Please contact to your Administrator or try again later.",icon: 'warning',confirmButtonText: 'Ok',allowOutsideClick: false,allowEscapeKey: false});
            }
          },
        })  
      }
             
    })
  }

  this.pausedExam = function () {
    if(this.examPaused=='y')
    {
      var examId = this.examId;
      clearInterval(onlineExam.interval);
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
          window.location.href = APP_URL+'/resume-exam/exam/'+examId;
        } else {
          window.location.href = onlineExam.examRoute;
        }
      })
    }
  }

  this.finishExam = function () {
    if(onlineExam.hasManualSubmit=='y') {
      this.countUnansweredQuestions().then(
        function(unansweredQuestions) {
          if(Number(unansweredQuestions)>0) {
            var warningText = "Check once if answered "+unansweredQuestions+" questions. Do you want to finish this exam?";
          } else {
            var warningText = "Do you want to finish this exam?";
          }
          Swal.fire({
            title: 'Warning!',text: warningText,icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
          }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
              fullscreenController.allowExamCompletion();
              //window.location.href = APP_URL+'/end-exam';
              onlineExam.examProcess();
            }
          })
        }
      );
    }
  }


  this.examProcess = function (){
      $.ajax({
        url: APP_URL+'/end-exam',
        headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
        type: 'GET',
        dataType: 'JSON',
        success: function (data) {
          // url2= data.upload_exam_url;
          // console.log(url2)
          if(data.publish_type == "ba"){
            var buttonText = data.button_text
              Swal.fire({
                title: 'Success!',
                text: data.message, 
                icon: 'success',
                showCancelButton: false,
                confirmButtonText: buttonText,
                allowOutsideClick: false, // Prevent closing by clicking outside
                allowEscapeKey: false     // Prevent closing with ESC key
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = data.upload_exam_url;
                }
              })
              // Removed the automatic timer
          } else {
            window.location.href = data.redirect_url;
          }
        }
      })
  }

  this.proctoringExam = function () {
    if(this.examProctoring=='y')
    {
      onlineExam.proctoringInterval = setInterval(function() {
        $.ajax({
          url: APP_URL+'/get-proctoring-feedback',
          headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
          type: 'GET',
          dataType: 'JSON',
          success: function (data) {
            if(data.response_message)
            {
              toastr.error(data.response_message);
            }
          }
        })
      }, 5000);
    }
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
      $(this).parent().animate({"right":"-362px"})
      $(this).parent().parent().find(".exam-question-section").animate({"width":"99%"})
      $(this).find(".fa").removeClass("fa-chevron-right").addClass("fa-chevron-left")
    } else {
      if(onlineExam.examConfig == 'ns') {
        var questionWrapperWidth = $('.question-wrapper').width();
      } else {
        var questionWrapperWidth = $("#subject-group-"+onlineExam.qtnCurrentGroup).find('.question-wrapper').width();
      }
      $(this).parent().addClass("open")
      $(this).parent().animate({"right":"0"})
      $(this).parent().parent().find(".exam-question-section").animate({"width": "1139px"})
      $(this).parent().parent().find(".exam-question-section").animate({"width": (questionWrapperWidth-362)+"px"})
      $(this).find(".fa").removeClass("fa-chevron-left").addClass("fa-chevron-right")
    }
  })
});

$(document).on('submit', '.examination', function(event) {
  event.preventDefault();
  onlineExam.htmlElement.btnNext.click();
})

//Jump any question through question overview button
onlineExam.htmlElement.qtnNavigation.find('button').on('click',function() {
  if(onlineExam.isNavigation == 'y'){
    var questionBtnId = $(this).data('question-btn-id');
    onlineExam.saveAnswer().then(
      function(value) {onlineExam.switchQuestion(questionBtnId)}
    );
  }  
});

//Skip any question to Previous
onlineExam.htmlElement.btnPrev.on('click',function() {
  onlineExam.saveAnswer().then(
    function(value) {onlineExam.shiftPreviousQuestion()}
  );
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
  onlineExam.saveAnswer().then(
    function(value) {onlineExam.shiftNextQuestion()}
  );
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

//Open File Upload Modal
onlineExam.htmlElement.btnUploadModal.on('click',function() {
  onlineExam.htmlElement.modalUploadFile.modal();
})

//Upload File
onlineExam.htmlElement.qtnFileuploadInput.on("change", function() {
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
      onlineExam.htmlElement.btnFileUpload.html(onlineExam.htmlElement.btnFileUpload.data('loading-text'));
    },
    success: function (data) {
      if(data.success == '1') {
        onlineExam.htmlElement.btnUploadModal.html('<i class="fa fa-exchange mr-2"></i> Change file');
        onlineExam.htmlElement.htmlFileUpload.addClass('d-none');
        onlineExam.htmlElement.htmlFileUploaded.removeClass('d-none');
        $("#uploaded_file").html(data.filename);
        Swal.fire({title: 'Success!', text: data.message, icon: 'success', confirmButtonText: 'Ok'})
      } else {
        Swal.fire({title: 'Warning!', text: data.message, icon: 'warning', confirmButtonText: 'Ok'})
      }
    },
    error: function(xhr) { // if error occured
      Swal.fire({title: 'Warning!',text: "Error occured.please try again",icon: 'warning',confirmButtonText: 'Ok'})
    },
    complete: function() {
      onlineExam.htmlElement.btnFileUpload.html(onlineExam.htmlElement.htmlBtnFileUpload);
    }
  })
})

//Remove File
onlineExam.htmlElement.btnRemove.on("click", function() {
  var action = $(this).data('action');
  Swal.fire({
    title: 'Warning!',
    text: "Are you sure you want to delete your answer file?",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes',
    cancelButtonText: 'No'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
        url: action,
        type: 'POST',
        dataType: 'JSON',
        beforeSend: function() {
          onlineExam.htmlElement.btnRemove.html(onlineExam.htmlElement.btnRemove.data('loading-text'));
        },
        success: function (data) {
          if(data.success == '1') {
            onlineExam.htmlElement.btnUploadModal.html('<i class="fa fa-upload mr-2"></i> Answer file');
            onlineExam.htmlElement.htmlFileUploaded.addClass('d-none');
            onlineExam.htmlElement.htmlFileUpload.removeClass('d-none');
            Swal.fire({title: 'Success!', text: data.message, icon: 'success', confirmButtonText: 'Ok'})
          } else {
            Swal.fire({title: 'Warning!', text: data.message, icon: 'warning', confirmButtonText: 'Ok'})
          }
        },
        error: function(xhr) { // if error occured
          Swal.fire({title: 'Warning!',text: "Error occured.please try again",icon: 'warning',confirmButtonText: 'Ok'})
        },
        complete: function() {
          onlineExam.htmlElement.btnRemove.html(onlineExam.htmlElement.htmlBtnRemove);
        }
      })
    }
  }); 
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

//leaveExam
onlineExam.htmlElement.leaveTime.on('click', function() { 
  Swal.fire({
    title: 'Warning!',
    text: "Are you sure you want to leave the exam?",
    icon: 'warning',
    showCancelButton: false,
    confirmButtonText: 'Ok'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = onlineExam.dashboardRoute;
    }
  });
});

//Submit Section
$(document).on('click',onlineExam.btnSaveSection,function() { 
  if($('[data-subject-group="'+onlineExam.qtnCurrentGroup+'"]').parent('.nav-item').next().find('.nav-link').length>0) 
  {
    Swal.fire({
      title: 'Warning!',text: "Are you sure you want to submit this section and go to next section?",icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        onlineExam.saveAnswer().then(
          function(value) {onlineExam.changeGroup()}
        );
      }
    })
  }
  else
  {
    onlineExam.saveAnswer().then(
      function(value) {onlineExam.finishExam()}
    );
  }
});

//Alert when submitted section are clicked
$(document).on('click','.submitted-section',function() { 
  Swal.fire({
    title: 'Warning!',text: "This section has been submitted already.",icon: 'warning',showCancelButton: false,confirmButtonText: 'Ok'
  })
});

//Alert when submitted section are clicked
$(document).on('click','.not-submitted-section',function() {
  var qtnGroup = $(this).data('subject-group')
  if(qtnGroup != onlineExam.qtnCurrentGroup)
  {
    Swal.fire({
      title: 'Warning!',text: "You cannot go this section without submitting "+onlineExam.qtnCurrentGroupName,icon: 'warning',showCancelButton: false,confirmButtonText: 'Ok'
    })
  }
});


$(document).on('click','#questionReview',function() {
  var exam_id = $(this).data('exam-id'),
      student_id = $(this).data('student_id');
      onlineExam.saveAnswer().then(
      function(value) {
        $.ajax({
                url: APP_URL+'/student/exam_review/' + exam_id + '/' + student_id,
                headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
                type: 'POST',
                dataType: 'JSON',
                beforeSend:function(){ 
                    $('.modal[data-id="ReviewSection"] .modal-title').html('Examination Review');
                   // $('.modal[data-id="ReviewSection"] .modal-body').html(modal_ajax_loader);
                    $('.modal[data-id="ReviewSection"]').modal('show');
                  },
                success: function (data) {
                  if(data.error) {
                      toastr.error(data.error);
                      $('.modal[data-id="ReviewSection"]').modal('hide');
                    } else {
                      $('.modal[data-id="ReviewSection"] .modal-body').html(data.html);
                      $('.modal[data-id="ReviewSection"]').modal('show');
                    }
                }
              });
      }
    );
});

// Fullscreen control object with copy protection and activity logging
const fullscreenController = {
  isLocked: true,
  developerKeySequence: [],
  requiredSequence: ['Shift', 'Alt', 'd'], // Shift+Alt+D to unlock
  sequenceTimeout: null,

  allowExamCompletion: function() {
    this.isExamEnding = true;
  },

  // Log activity to the server
  logActivity: function(activityType, activityDetails = '') {
    if (typeof onlineExam.examAssignId === 'undefined' || !onlineExam.examAssignId) {
      console.warn('Student ID not available for activity logging');
      return;
    }

    $.ajax({
      url: '/save-assign-exam-activity',
      method: 'POST',
      data: {
        assign_exam_student_id: onlineExam.examAssignId,
        activity_details: `${activityType}: ${activityDetails}`,
        _token: $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        console.log('Activity logged:', response);
      },
      error: function(xhr, status, error) {
        console.error('Failed to log activity:', error);
      }
    });
  },

  // Enter fullscreen with error handling
  enterFullscreen: function() {
    const element = document.documentElement;
    
    // Check if fullscreen is supported
    if (!element.requestFullscreen && !element.webkitRequestFullscreen && !element.msRequestFullscreen) {
      console.warn('Fullscreen API not supported');
      return;
    }
    
    try {
      if (element.requestFullscreen) {
        element.requestFullscreen().catch(err => {
          console.warn('Fullscreen request failed:', err);
          this.showFullscreenPrompt();
        });
      } else if (element.webkitRequestFullscreen) {
        element.webkitRequestFullscreen();
      } else if (element.msRequestFullscreen) {
        element.msRequestFullscreen();
      }
    } catch (err) {
      console.warn('Fullscreen error:', err);
      this.showFullscreenPrompt();
    }
  },

  // Show prompt for manual fullscreen activation
  showFullscreenPrompt: function() {
    Swal.fire({
      title: 'Fullscreen Required',
      text: 'This examination requires fullscreen mode for security. Please click "Enter Fullscreen" to continue.',
      icon: 'warning',
      confirmButtonText: 'Enter Fullscreen',
      allowOutsideClick: false,
      allowEscapeKey: false
    }).then(() => {
      this.enterFullscreen();
    });
  },

  // Exit fullscreen (only for developer)
  exitFullscreen: function() {
    if (document.exitFullscreen) {
      document.exitFullscreen();
    } else if (document.webkitExitFullscreen) {
      document.webkitExitFullscreen();
    } else if (document.msExitFullscreen) {
      document.msExitFullscreen();
    }
  },

  // Check if currently in fullscreen
  isFullscreen: function() {
    return !!(document.fullscreenElement || document.webkitFullscreenElement || 
              document.msFullscreenElement || document.fullScreen || 
              document.webkitIsFullScreen);
  },

  // Force back to fullscreen and log the violation
  forceFullscreen: function() {
    if (!this.isFullscreen() && this.isLocked) {
      // Log the fullscreen exit activity
      this.logActivity('FULLSCREEN_EXIT', 'User exited fullscreen mode during exam');
      
      setTimeout(() => {
        this.enterFullscreen();
        Swal.fire({
          title: 'Exam Security Alert!',
          text: 'You must remain in fullscreen mode during the examination. This violation has been logged.',
          icon: 'warning',
          confirmButtonText: 'Continue Exam',
          allowOutsideClick: false,
          allowEscapeKey: false
        });
      }, 100);
    }
  },

  // Handle key sequence for developer unlock
  handleKeySequence: function(e) {
    // Check for Shift+Alt+D combination
    if (e.shiftKey && e.altKey && (e.key === 'd' || e.key === 'D')) {
      e.preventDefault();
      this.isLocked = false;
      this.developerKeySequence = [];
      this.logActivity('DEVELOPER_MODE', 'Developer mode activated');
      Swal.fire({
        title: 'Developer Mode Activated',
        text: 'Fullscreen lock and copy protection have been disabled.',
        icon: 'info',
        confirmButtonText: 'OK'
      });
      return;
    }
    
    // Original sequence-based approach as backup
    this.developerKeySequence.push(e.key);
    
    // Clear timeout and set new one
    if (this.sequenceTimeout) {
      clearTimeout(this.sequenceTimeout);
    }
    
    this.sequenceTimeout = setTimeout(() => {
      this.developerKeySequence = [];
    }, 2000); // Reset sequence after 2 seconds

    // Check if sequence matches
    if (this.developerKeySequence.length >= this.requiredSequence.length) {
      const lastKeys = this.developerKeySequence.slice(-this.requiredSequence.length);
      const matches = this.requiredSequence.every((key, index) => key === lastKeys[index]);
      
      if (matches) {
        this.isLocked = false;
        this.developerKeySequence = [];
        this.logActivity('DEVELOPER_MODE', 'Developer mode activated via key sequence');
        Swal.fire({
          title: 'Developer Mode Activated',
          text: 'Fullscreen lock and copy protection have been disabled.',
          icon: 'info',
          confirmButtonText: 'OK'
        });
      }
    }
  },

  // Copy protection functions
  preventCopy: function() {
    // Disable text selection
    document.onselectstart = function() {
      if (fullscreenController.isLocked) return false;
    };
    
    document.onmousedown = function() {
      if (fullscreenController.isLocked) return false;
    };

    // Disable drag
    document.ondragstart = function() {
      if (fullscreenController.isLocked) return false;
    };

    // Apply CSS to prevent text selection
    if (this.isLocked) {
      document.body.style.userSelect = 'none';
      document.body.style.webkitUserSelect = 'none';
      document.body.style.mozUserSelect = 'none';
      document.body.style.msUserSelect = 'none';
      document.body.style.webkitTouchCallout = 'none';
      document.body.style.webkitTapHighlightColor = 'transparent';
    }
  },

  // Show copy attempt warning and log it
  showCopyWarning: function() {
    this.logActivity('COPY_ATTEMPT', 'User attempted to copy content during exam');
    Swal.fire({
      title: 'Security Violation!',
      text: 'Copying content is not allowed during the examination. This attempt has been logged.',
      icon: 'error',
      confirmButtonText: 'Continue Exam',
      allowOutsideClick: false,
      allowEscapeKey: false
    });
  },

  // Initialize copy protection
  initCopyProtection: function() {
    this.preventCopy();

    // Override clipboard functions
    const originalExecCommand = document.execCommand;
    document.execCommand = function(command) {
      if (fullscreenController.isLocked && 
          (command === 'copy' || command === 'cut' || command === 'selectAll')) {
        fullscreenController.showCopyWarning();
        return false;
      }
      return originalExecCommand.apply(document, arguments);
    };

    // Override clipboard API
    if (navigator.clipboard) {
      const originalWriteText = navigator.clipboard.writeText;
      const originalWrite = navigator.clipboard.write;
      const originalReadText = navigator.clipboard.readText;
      const originalRead = navigator.clipboard.read;

      navigator.clipboard.writeText = function() {
        if (fullscreenController.isLocked) {
          fullscreenController.showCopyWarning();
          return Promise.reject(new Error('Copy operation blocked'));
        }
        return originalWriteText.apply(navigator.clipboard, arguments);
      };

      navigator.clipboard.write = function() {
        if (fullscreenController.isLocked) {
          fullscreenController.showCopyWarning();
          return Promise.reject(new Error('Copy operation blocked'));
        }
        return originalWrite.apply(navigator.clipboard, arguments);
      };

      navigator.clipboard.readText = function() {
        if (fullscreenController.isLocked) {
          return Promise.reject(new Error('Paste operation blocked'));
        }
        return originalReadText.apply(navigator.clipboard, arguments);
      };

      navigator.clipboard.read = function() {
        if (fullscreenController.isLocked) {
          return Promise.reject(new Error('Paste operation blocked'));
        }
        return originalRead.apply(navigator.clipboard, arguments);
      };
    }
  },

  // Disable copy protection (for developer mode)
  disableCopyProtection: function() {
    document.onselectstart = null;
    document.onmousedown = null;
    document.ondragstart = null;
    
    document.body.style.userSelect = '';
    document.body.style.webkitUserSelect = '';
    document.body.style.mozUserSelect = '';
    document.body.style.msUserSelect = '';
    document.body.style.webkitTouchCallout = '';
    document.body.style.webkitTapHighlightColor = '';
  }
};

// Initialize fullscreen on page load
$(document).ready(function() {
  // Initialize copy protection
  fullscreenController.initCopyProtection();

  // Show immediate fullscreen prompt since auto-fullscreen requires user interaction
  fullscreenController.showFullscreenPrompt();

  // Prevent common exit methods
  $(document).on('keydown', function(e) {
    // Block copy/paste/cut shortcuts when locked
    if (fullscreenController.isLocked) {
      if ((e.ctrlKey || e.metaKey) && (e.key === 'c' || e.key === 'C' || 
          e.key === 'v' || e.key === 'V' || e.key === 'x' || e.key === 'X' || 
          e.key === 'a' || e.key === 'A' || e.key === 's' || e.key === 'S' ||
          e.key === 'p' || e.key === 'P')) {
        e.preventDefault();
        e.stopPropagation();
        fullscreenController.showCopyWarning();
        return false;
      }
    }

    // Block ESC key if locked and log attempt
    if (e.key === 'Escape' && fullscreenController.isLocked) {
      e.preventDefault();
      e.stopPropagation();
      fullscreenController.logActivity('ESC_KEY_ATTEMPT', 'User pressed ESC key during exam');
      return false;
    }

    // Block F11 key if locked and log attempt
    if (e.key === 'F11' && fullscreenController.isLocked) {
      e.preventDefault();
      e.stopPropagation();
      fullscreenController.logActivity('F11_KEY_ATTEMPT', 'User pressed F11 key during exam');
      return false;
    }

    // Block Alt+Tab, Alt+F4, Windows key, etc.
    if (fullscreenController.isLocked) {
      if ((e.altKey && (e.key === 'Tab' || e.key === 'F4')) || 
          e.key === 'Meta' || e.key === 'Super') {
        e.preventDefault();
        e.stopPropagation();
        fullscreenController.logActivity('WINDOW_SWITCH_ATTEMPT', `User pressed ${e.key} during exam`);
        return false;
      }
    }

    // Handle developer key sequence
    fullscreenController.handleKeySequence(e);
  });

  // Monitor for copy events
  $(document).on('copy cut', function(e) {
    if (fullscreenController.isLocked) {
      e.preventDefault();
      e.stopPropagation();
      fullscreenController.showCopyWarning();
      return false;
    }
  });

  // Monitor for paste events
  $(document).on('paste', function(e) {
    if (fullscreenController.isLocked) {
      e.preventDefault();
      e.stopPropagation();
      fullscreenController.logActivity('PASTE_ATTEMPT', 'User attempted to paste content during exam');
      return false;
    }
  });

  // Monitor fullscreen changes - THIS IS THE KEY FUNCTION FOR LOGGING FULLSCREEN EXITS
  $(document).on('fullscreenchange webkitfullscreenchange msfullscreenchange', function() {
    setTimeout(() => {
      fullscreenController.forceFullscreen();
    }, 100);
  });

  // Handle window focus/blur events
  $(window).on('blur', function() {
    if (fullscreenController.isLocked) {
      fullscreenController.logActivity('WINDOW_BLUR', 'User switched away from exam window');
      setTimeout(() => {
        window.focus();
        fullscreenController.forceFullscreen();
      }, 100);
    }
  });

  // Prevent right-click context menu
  $(document).on('contextmenu', function(e) {
    if (fullscreenController.isLocked) {
      e.preventDefault();
      fullscreenController.logActivity('RIGHT_CLICK_ATTEMPT', 'User attempted right-click during exam');
      return false;
    }
  });

  // Handle visibility change (when user switches tabs)
  $(document).on('visibilitychange', function() {
    if (document.hidden && fullscreenController.isLocked) {
      fullscreenController.logActivity('TAB_SWITCH', 'User switched to another tab during exam');
      setTimeout(() => {
        window.focus();
        fullscreenController.forceFullscreen();
      }, 100);
    }
  });

  // Additional security: Monitor window resize
  $(window).on('resize', function() {
    if (fullscreenController.isLocked && !fullscreenController.isFullscreen()) {
      setTimeout(() => {
        fullscreenController.forceFullscreen();
      }, 100);
    }
  });

  // Additional check if somehow fullscreen wasn't activated
  setTimeout(() => {
    if (!fullscreenController.isFullscreen() && fullscreenController.isLocked) {
      fullscreenController.showFullscreenPrompt();
    }
  }, 3000);

  // Handle developer mode unlock
  $(document).on('keydown', function(e) {
    // When developer mode is activated, also disable copy protection
    const originalIsLocked = fullscreenController.isLocked;
    setTimeout(() => {
      if (originalIsLocked && !fullscreenController.isLocked) {
        fullscreenController.disableCopyProtection();
      }
    }, 100);
  });
});

// Override the browser's beforeunload to prevent accidental closing
window.addEventListener('beforeunload', function(e) {
  // Don't show warning if exam is ending legitimately OR if unlocked by developer
  if (fullscreenController.isLocked && !fullscreenController.isExamEnding) {
    fullscreenController.logActivity('PAGE_UNLOAD_ATTEMPT', 'User attempted to leave exam page');
    const confirmationMessage = 'Are you sure you want to leave the exam? Your progress may be lost.';
    e.returnValue = confirmationMessage;
    return confirmationMessage;
  }
});

// Disable common developer tools shortcuts when locked
$(document).on('keydown', function(e) {
  if (fullscreenController.isLocked) {
    // Block F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U
    if (e.key === 'F12' || 
        (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) ||
        (e.ctrlKey && e.key === 'U')) {
      e.preventDefault();
      e.stopPropagation();
      fullscreenController.logActivity('DEV_TOOLS_ATTEMPT', `User attempted to open developer tools with ${e.key}`);
      return false;
    }
  }
});

// Additional protection: Monitor for print attempts
window.addEventListener('beforeprint', function(e) {
  if (fullscreenController.isLocked) {
    e.preventDefault();
    fullscreenController.logActivity('PRINT_ATTEMPT', 'User attempted to print during exam');
    Swal.fire({
      title: 'Print Disabled',
      text: 'Printing is not allowed during the examination. This attempt has been logged.',
      icon: 'warning',
      confirmButtonText: 'Continue Exam'
    });
    return false;
  }
});

// Disable screenshot shortcuts
$(document).on('keydown', function(e) {
  if (fullscreenController.isLocked) {
    // Block Print Screen, Alt+Print Screen, Windows+Print Screen
    if (e.key === 'PrintScreen' || 
        (e.altKey && e.key === 'PrintScreen') ||
        ((e.metaKey || e.key === 'Meta') && e.key === 'PrintScreen')) {
      e.preventDefault();
      e.stopPropagation();
      fullscreenController.logActivity('SCREENSHOT_ATTEMPT', 'User attempted to take screenshot during exam');
      fullscreenController.showCopyWarning();
      return false;
    }
  }
});

console.log('Fullscreen security with copy protection initialized. Developer unlock: Ctrl+Alt+D');

// $(document).ready(function() {
//   // Auto-load Zoom meeting when page loads
//   loadZoomMeeting();

//   function loadZoomMeeting() {
//       $.ajax({
//           url: getExamMeetingDetails,
//           type: "GET",
//           data: { 
//             examination_id: examId,
//             assign_exam_student_id: assignExamStudentId
//           },
//           success: function(response) {
//               console.log("Meeting details stored in session");
              
//               // Load the Zoom page inside the container div
//               $('#zoom_exam_div').html('<iframe id="zoom_iframe" src="' + zoomPage + '" width="100%" height="50%" frameborder="0" style="min-height: 100px; opacity:0"></iframe>');
              
//               // Wait for the iframe to load fully
//               $('#zoom_iframe').on('load', function() {
//                 console.log("Iframe loaded");

//                 // First, try to click buttons1 after 10 seconds
//                 setTimeout(() => {
//                   try {
//                     const iframe = document.getElementById('zoom_iframe');
//                     const iframeContentWindow = iframe.contentWindow;
//                     const buttons1 = iframeContentWindow.document.getElementsByClassName('join-audio-by-voip__join-btn');
//                     console.log("Buttons1 found:", buttons1.length);

//                     if (buttons1.length > 0) {
//                       buttons1[0].click();
//                       console.log("Button1 clicked!");

//                       // Now, after Button1 is clicked, wait 2 seconds and click buttons
//                       setTimeout(() => {
//                         try {
//                           const buttons = iframeContentWindow.document.getElementsByClassName('send-video-container__btn');
//                           console.log("Buttons found:", buttons.length);

//                           if (buttons.length > 0) {
//                             buttons[0].click();
//                             console.log("Button clicked!");
//                           } else {
//                             console.log("Button not found inside iframe.");
//                           }
//                         } catch (e) {
//                           console.error("Error accessing iframe content (buttons):", e);
//                         }
//                       }, 2000); // Wait 2 seconds after Button1 click
//                     } else {
//                       console.log("Button1 not found inside iframe.");
//                     }
//                   } catch (e) {
//                     console.error("Error accessing iframe content (buttons1):", e);
//                   }
//                 }, 10000); // Wait 10 seconds before clicking Button1
//               });

//               // Set up automatic session clearing after 2 minutes
//               setTimeout(function() {
//                   $.ajax({
//                       url: clearZoomSession,
//                       type: "GET",
//                       success: function() {
//                           console.log("Zoom session cleared");
//                       },
//                       error: function(error) {
//                           console.log("Error clearing zoom session:", error);
//                       }
//                   });
//               }, 2 * 60 * 1000); // 2 minutes
//           },
//           error: function(error) {
//               console.log("Error loading meeting details:", error.responseJSON);
//           }
//       });
//   }

//   // Make loadZoomMeeting available globally for retry button
//   window.loadZoomMeeting = loadZoomMeeting;
// });

$(document).ready(function() {
    let isZoomVisible = false;
    let isDragging = false;
    let dragStartX, dragStartY, modalStartX, modalStartY;
    let isZoomLoaded = false;
    
    // Initialize Bootstrap modal
    const zoomModal = new bootstrap.Modal(document.getElementById('zoom_popup_modal'), {
        backdrop: false,
        keyboard: false
    });
    
    // Auto-load Zoom meeting when page loads
    loadZoomMeeting();
    
    // Dragging functionality
    $('#zoom_popup_header').on('mousedown', function(e) {
        isDragging = true;
        const modalDialog = $('#zoom_modal_dialog');
        
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        modalStartX = parseInt(modalDialog.css('left'), 10) || 50;
        modalStartY = parseInt(modalDialog.css('top'), 10) || 50;
        
        modalDialog.addClass('opacity-75');
        
        $(document).on('mousemove', function(e) {
            if (isDragging) {
                const deltaX = e.clientX - dragStartX;
                const deltaY = e.clientY - dragStartY;
                
                const newLeft = Math.max(0, modalStartX + deltaX);
                const newTop = Math.max(0, modalStartY + deltaY);
                
                modalDialog.css({
                    left: newLeft + 'px',
                    top: newTop + 'px'
                });
            }
        });
        
        $(document).on('mouseup', function() {
            if (isDragging) {
                isDragging = false;
                modalDialog.removeClass('opacity-75');
                $(document).off('mousemove mouseup');
            }
        });
        
        e.preventDefault();
    });
    
    // Zoom enable/disable button click
    $('#zoom_enable').click(function() {
        if (!isZoomVisible) {
            // Show zoom popup
            zoomModal.show();
            
            // If zoom isn't loaded yet, load it now
            if (!isZoomLoaded) {
                loadZoomMeeting();
            } else {
                // Just show the existing iframe with full height
                $('#zoom_iframe').css({
                    'opacity': '1',
                    'height': '100%'
                });
            }
            
            isZoomVisible = true;
            $('#zoom_button_text').text('Hide Zoom Meeting');
        } else {
            // Hide zoom popup
            hideZoomPopup();
        }
    });
    
    // Close button click
    $('#zoom_popup_close').click(function() {
        hideZoomPopup();
    });
    
    // Handle modal hidden event
    $('#zoom_popup_modal').on('hidden.bs.modal', function() {
        isZoomVisible = false;
        $('#zoom_button_text').text('Start Zoom Meeting');
    });
    
    function hideZoomPopup() {
        zoomModal.hide();
        
        // Hide iframe when modal is closed
        const iframe = $('#zoom_iframe');
        if (iframe.length > 0) {
            iframe.css({
                'width': '100%',
                'height': '50%',
                'min-height': '100px',
                'opacity': '0',
                'frameborder': '0'
            });
        }
        
        isZoomVisible = false;
        $('#zoom_button_text').text('Start Zoom Meeting');
    }
    
    function loadZoomMeeting() {
        // Prevent multiple loads
        if (isZoomLoaded) {
            console.log("Zoom already loaded, showing existing iframe");
            $('#zoom_iframe').css('opacity', '1');
            return;
        }
        
        $.ajax({
            url: getExamMeetingDetails,
            type: "GET",
            data: { 
                examination_id: examId,
                assign_exam_student_id: assignExamStudentId
            },
            success: function(response) {
                console.log("Meeting details stored in session");
                
                // Load the Zoom page inside the container div with hidden iframe initially
                $('#zoom_exam_div').html('<iframe id="zoom_iframe" src="' + zoomPage + '" width="100%" height="50%" frameborder="0" style="min-height: 100px; opacity: 0; transition: opacity 0.3s ease, height 0.3s ease;"></iframe>');
                
                // Wait for the iframe to load fully
                $('#zoom_iframe').on('load', function() {
                    console.log("Iframe loaded");
                    isZoomLoaded = true;
                    
                    // Only show iframe if modal is visible, otherwise keep it hidden for background loading
                    if (isZoomVisible) {
                        setTimeout(() => {
                            $('#zoom_iframe').css({
                                'opacity': '1',
                                'height': '100%'
                            });
                            console.log("Iframe made visible with full height");
                        }, 1000);
                    } else {
                        console.log("Iframe loaded in background, keeping hidden with 50% height until modal opens");
                    }
                    
                    // First, try to click buttons1 after 10 seconds
                    setTimeout(() => {
                        try {
                            const iframe = document.getElementById('zoom_iframe');
                            const iframeContentWindow = iframe.contentWindow;
                            const buttons1 = iframeContentWindow.document.getElementsByClassName('join-audio-by-voip__join-btn');
                            console.log("Buttons1 found:", buttons1.length);

                            if (buttons1.length > 0) {
                                buttons1[0].click();
                                console.log("Button1 clicked!");

                                // Now, after Button1 is clicked, wait 2 seconds and click buttons
                                setTimeout(() => {
                                    try {
                                        const buttons = iframeContentWindow.document.getElementsByClassName('send-video-container__btn');
                                        console.log("Buttons found:", buttons.length);

                                        if (buttons.length > 0) {
                                            buttons[0].click();
                                            console.log("Button clicked!");
                                        } else {
                                            console.log("Button not found inside iframe.");
                                        }
                                    } catch (e) {
                                        console.error("Error accessing iframe content (buttons):", e);
                                    }
                                }, 2000); // Wait 2 seconds after Button1 click
                            } else {
                                console.log("Button1 not found inside iframe.");
                            }
                        } catch (e) {
                            console.error("Error accessing iframe content (buttons1):", e);
                        }
                    }, 10000); // Wait 10 seconds before clicking Button1
                });

                // Handle iframe load error
                $('#zoom_iframe').on('error', function() {
                    console.error("Iframe failed to load");
                    $('#zoom_exam_div').html('<div class="alert alert-danger">Failed to load Zoom meeting. Please try again.</div>');
                    isZoomLoaded = false;
                });

                // Set up automatic session clearing after 2 minutes
                setTimeout(function() {
                    $.ajax({
                        url: clearZoomSession,
                        type: "GET",
                        success: function() {
                            console.log("Zoom session cleared");
                        },
                        error: function(error) {
                            console.log("Error clearing zoom session:", error);
                        }
                    });
                }, 2 * 60 * 1000); // 2 minutes
            },
            error: function(error) {
                console.log("Error loading meeting details:", error.responseJSON);
                $('#zoom_exam_div').html('<div class="alert alert-danger">Error loading meeting details. Please try again.</div>');
                isZoomLoaded = false;
            }
        });
    }
    
    // Make loadZoomMeeting available globally for retry button
    window.loadZoomMeeting = loadZoomMeeting;
});

// Handle form submission for starting exam
$(document).on('submit', '.process-examination', function(e) {
  // Let the form submit normally - Zoom is already loaded
  console.log("Starting exam...");
});