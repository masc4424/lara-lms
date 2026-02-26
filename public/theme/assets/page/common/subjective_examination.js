/**
 * Online Subjective Examination
 * Author : Avik Basak (Senior Software Engineer)
 * Version : 1.0
 */

onlineExam = new function() {
  this.examId = $('#exam_panel').data('exam-id'),
  this.duration = $('#exam_panel').data('duration'),

  this.htmlElement = {
    textEditor: $(".editor"),
    qtnFileuploadInput:$('input[name="all_question_one_file_upload"]'),
    btnUploadModal:$('#btn_upload_modal'),
    btnFileUpload:$('#btn_file_upload'),
    htmlBtnFileUpload:$('#btn_file_upload').html(),
    modalUploadFile:$("#modalUploadFile"),
    btnRemove:$('#btn_remove'),
    htmlBtnRemove: $('#btn_remove').html(),
    btnSave:$("#save"),
    btnFinish:$("#save_finish"),
    htmlFileUpload: $('.custom-upload-button'),
    htmlFileUploaded: $('.custom-uploaded-button')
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
        paste : function(ev)
        {
          ev.cancel(); // Prevent pasting
          Swal.fire({title: 'Warning!',text: "Copy Paste is disabled for this exam",icon: 'warning',confirmButtonText: 'Ok'})
        }
      }
    });
    if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
      document.getElementById('ie8-warning').className = 'tip alert';
    }
  }

  this.startTimer = function () {
    var fulltime = this.duration;
    var timer = fulltime.split(':');
    var minutes = parseInt(timer[0],10);
    var seconds = parseInt(timer[1],10);
    var remainingSeconds = (minutes * 60) + seconds;
    onlineExam.interval = setInterval(function() {
      if (remainingSeconds < 0) {
        document.getElementById('full_timer').innerText = "Time's up!";
        clearInterval(onlineExam.interval);
        onlineExam.saveAnswer().then(
          function(value) { 
            onlineExam.examProcess();
          }
        );
        return;
      }
      document.getElementById('timer').innerText = onlineExam.formatTime(remainingSeconds);
      remainingSeconds--;
    }, 1000);
  }

  this.formatTime = function(totalSeconds) {
    const days = Math.floor(totalSeconds / (24 * 3600));
    const hours = Math.floor((totalSeconds % (24 * 3600)) / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = totalSeconds % 60;
    var timerHtml = '';
    if(days>0) {
      timerHtml = days+'d ';
    }
    if(days>0 || hours>0) {
      timerHtml += hours+ 'h ';
    }
    if(days>0 || hours>0 || minutes>0) {
      timerHtml += minutes+ 'm ';
    }
    if(days>0 || hours>0 || minutes>0 || seconds>0) {
      timerHtml += seconds+ 's';
    }
    return timerHtml;
  }

  this.initExam = function () {
    onlineExam.startTimer();
  }

  this.saveAnswer = async function () {
    for(var instanceName in CKEDITOR.instances) {
      CKEDITOR.instances[ instanceName ].updateElement();
    }
    return new Promise(function(resolve, reject) {
      $.ajax({
        url: APP_URL+'/save-assignment',
        headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
        type: 'POST',
        data: $("#examination").serialize(),
        dataType: 'JSON',
        success: function (data) {
          resolve(data);
        }
      })
    })
  }

  this.finishExam = function () {
    Swal.fire({
      title: 'Warning!',text: "Are you sure you want to submit this assessment? ",icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        sessionStorage.setItem("isExamStart", "n");
        onlineExam.examProcess();
      }
    })
  }

  this.examProcess = function (){
    $.ajax({
      url: APP_URL+'/end-exam',
      headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
      type: 'GET',
      dataType: 'JSON',
      success: function (data) {
        if(data.publish_type == "ba"){
            Swal.fire({
              title: 'Success!',text: data.message, icon: 'success',showCancelButton: false,confirmButtonText: 'Back',cancelButtonText: 'No'
            }).then((result) => {
              /* Read more about isConfirmed, isDenied below */
              if (result.isConfirmed) {
                window.location.href = data.redirect_url;
              }
            })
            var timeleft = 10;
            var redirectTimer = setInterval(function(){
              if(timeleft <= 0){
                clearInterval(redirectTimer);
                window.location.href = data.redirect_url;
              }
              timeleft -= 1;
            }, 1000);
        } else {
          window.location.href = data.redirect_url;
        }
      }
    })
  }
}

$(document).ready(function() {
  onlineExam.htmlElement.textEditor.each(function() {
    onlineExam.initCkeditor($(this).attr('id'));
  });
  onlineExam.initExam();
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

//Save all answers
onlineExam.htmlElement.btnSave.on('click',function() {
  onlineExam.saveAnswer().then(
    function(data) {
      Swal.fire({
        title: 'Success!', 
        text: data.message, 
        icon: 'success', 
        showCancelButton: true,
        confirmButtonText: 'Leave',
        cancelButtonText: 'Continue'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = APP_URL+'/dashboard';
        }
      })
    }
  );
});

//Save all answers and Finished the Assignment
onlineExam.htmlElement.btnFinish.on('click',function() {
  onlineExam.saveAnswer().then(
    function(value) {onlineExam.finishExam()}
  );
});

