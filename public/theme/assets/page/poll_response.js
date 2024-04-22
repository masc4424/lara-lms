poll = new function() {
  this.lqn = $('.poll-container').data('total-questions');
  this.currentQuestionIndex = '';
  this.currentPollContentId = '';
  this.htmlElement = {
    activeContainer: $(".poll-question.active"),
    answerOption: $(".answer-option"),
    btnPrev: $(".prev-poll"),
    btnNext: $(".next-poll"),
    btnShowHideVotes: $(".show-hide-votes")
  }

  this.checkVisitedQuestion = function () {
    this.currentQuestionIndex = $(".poll-question.active").data('question-number');
    this.currentPollContentId = $(".poll-question.active").data('poll-content-id');
    this.htmlElement.btnPrev.removeClass('text-lighter');
    this.htmlElement.btnNext.removeClass('text-lighter');
    if(this.currentQuestionIndex == 1) {
      this.htmlElement.btnPrev.addClass('text-lighter');
    }
    if(this.currentQuestionIndex == this.lqn) {
      this.htmlElement.btnNext.addClass('text-lighter');
    }
  }

  this.shiftPreviousQuestion = function() {
    var pq = $(".poll-question.active").prev('.poll-question');
    $(".poll-question").removeClass('active');
    $(pq).addClass('active');
    this.checkVisitedQuestion();
  }

  this.shiftNextQuestion = function() {
    var nq = $(".poll-question.active").next('.poll-question');
    $(".poll-question").removeClass('active');
    $(nq).addClass('active');
    this.checkVisitedQuestion();  
  }

  this.savePollVote = async function (questionOptionId,isChecked) {
    return new Promise(function(resolve, reject) {
      $.ajax({
        url: $("#poll_"+poll.currentQuestionIndex).attr('action'),
        headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
        type: 'POST',
        data: {pollContentId:poll.currentPollContentId,questionOptionId:questionOptionId,isChecked:isChecked},
        dataType: 'JSON',
        success: function (data) {
          resolve(data);
        },
        error: function(xhr) {
          toastr.error("Error occured.please try again");
        },
      })
    })
  }
}

$(document).ready(function() {
  poll.checkVisitedQuestion();
});

//Switch to prev question
poll.htmlElement.btnPrev.on('click',function() {
  if(!poll.htmlElement.btnPrev.hasClass('text-lighter'))
  {
    poll.shiftPreviousQuestion();
  }
});

//Switch to next question
poll.htmlElement.btnNext.on('click',function() {
  if(!poll.htmlElement.btnNext.hasClass('text-lighter'))
  {
    poll.shiftNextQuestion();
  }
});

poll.htmlElement.answerOption.on('change',function() {
  var questionOptionId = $(this).val(),
      isChecked = $(this).is(':checked');
  poll.savePollVote(questionOptionId,isChecked).then(
    function(res) {
      if(res.status) {
        toastr.success(res.success);
      }
    }
  );
});

//Switch to next question
poll.htmlElement.btnShowHideVotes.on('click',function() {
  var pollContenId =$(this).data('poll-content-id');
  $(this).toggleClass('btn-label-success btn-label-warning');
  if($(this).text()=='View Votes') {
    $(this).text('Hide Votes');
    $('.vote-details-'+pollContenId).show();
  } else {
    $(this).text('View Votes');
    $('.vote-details-'+pollContenId).hide();
  }
});

