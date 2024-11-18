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
    btnSave:$("#save"),
    btnFinish:$("#save_finish"),
  }

  this.initCkeditor = function (editor) {
    CKEDITOR.replace(editor, {
      extraPlugins: 'mathjax',
      mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
      height: 100,
      removeButtons: 'PasteFromWord'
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
    var remainingSeconds = 60;//(minutes * 60) + seconds;
    onlineExam.interval = setInterval(function() {
      if (remainingSeconds < 0) {
        document.getElementById('full_timer').innerText = "Time's up!";
        clearInterval(interval);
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
    return `${days}d ${hours}h ${minutes}m ${seconds}s`;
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
}

$(document).ready(function() {
  onlineExam.htmlElement.textEditor.each(function() {
    onlineExam.initCkeditor($(this).attr('id'));
  });
  onlineExam.initExam();
})

//Save answer of the current question and finish the exam
onlineExam.htmlElement.btnSave.on('click',function() {
  onlineExam.saveAnswer().then(
    function(data) {
      Swal.fire({
        title: 'Success!', 
        text: data.message, 
        icon: 'success', 
        confirmButtonText: 'Ok'
      })
    }
  );
});

