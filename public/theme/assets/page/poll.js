poll = new function() {
  this.lqn = totalQuestion;
  this.btnAddOption = '.btn_add_option';
  this.btnRemoveQuestion = '.btn-remove-question';
  this.btnRemoveExistingQuestion = '.btn-remove-existing-question';
  this.btnRemoveQuestionOption = '.btn-remove-question-option';
  this.btnRemoveExistingQuestionOption = '.btn-remove-existing-question-option';
  this.htmlElement = {
    questionContainer: $("#dynamic_question"),
    btnAddQuestion: $("#addQuestion"),
  }

  this.generateQuestionContainer = function() {
    var lqn = this.lqn = Number(this.lqn) + 1;
    return '<div class="dynamic_question_wrapper" id="ques'+lqn+'">\
              <div class="card mb-4 p-2 h-100 shadow-none border">\
                <div class="card-body">\
                  <div class="col-md-12 d-flex justify-content-between">\
                    <div></div>\
                    <button type="button" class="btn btn-label-danger badge btn-remove-question" aria-label="Close"><i class="ti ti-x ti-xs"></i></button>\
                  </div>\
                  <div class="col-md-12">\
                    <div class="form-group mb-3">\
                      <label class="form-label" for="name">Question <span class="text-danger">*</span></label>\
                      <input type="text" name="questions['+lqn+'][title]" class="form-control" placeholder="Enter Question" required>\
                    </div>\
                    <div class="card-header align-items-center px-0">\
                      <h5 class="card-action-title mb-0">Options</h5>\
                      <div class="card-action-element">\
                        <button class="btn btn-label-success badge mt-0 btn_add_option" type="button" data-question-number="'+lqn+'"><i class="ti ti-plus me-1"></i> Add Option</button>\
                      </div>\
                    </div>\
                    <div id="dynamic_options" class="dynamic_options">\
                      <div class="dynamic_options_wrapper" data-question-number="'+lqn+'">\
                        <div class="form-group mt-2">\
                          <label class="form-label" for="name">Option <span class="option-sl">1</span> <span class="text-danger">*</span></label>\
                          <input type="text" name="questions['+lqn+'][question_options][]" value="" class="form-control" required>\
                        </div>\
                      </div>\
                      <div class="dynamic_options_wrapper" data-question-number="'+lqn+'">\
                        <div class="form-group mt-2">\
                          <label class="form-label" for="name">Option <span class="option-sl">2</span> <span class="text-danger">*</span></label>\
                          <input type="text" name="questions['+lqn+'][question_options][]" value="" class="form-control" required>\
                        </div>\
                      </div>\
                    </div>\
                  </div>\
                  <div class="mb-0 mt-4">\
                    <label class="switch switch-primary">\
                      <input type="checkbox" class="switch-input" name="questions['+lqn+'][allow_multiple_answers]">\
                      <span class="switch-toggle-slider">\
                        <span class="switch-on"></span>\
                        <span class="switch-off"></span>\
                      </span>\
                      <span class="switch-label">Allow multiple answers</span>\
                    </label>\
                  </div>\
                </div>\
              </div>\
            </div>';
  }

  this.generateQuestionOptionContainer = function(qn) {
    var totalOption = $('#ques'+qn).find('.dynamic_options_wrapper').length;
    var on = Number(totalOption) + 1;
    return '<div class="dynamic_options_wrapper" data-question-number="'+qn+'">\
              <div class="form-group mb-3 mt-2 row">\
                <label class="form-label" for="name">Option <span class="option-sl">'+on+'</span> <span class="text-danger">*</span></label>\
                <div class="col-sm-11 col-md-11">\
                  <input type="text" name="questions['+qn+'][question_options][]" value="" class="form-control" required>\
                </div>\
                <div class="col-sm-1 col-md-1 mt-1">\
                  <button type="button" class="btn btn-outline-danger badge bg-label-danger mt-0 float-end btn-remove-question-option" aria-label="Close"><i class="ti ti-x ti-xs"></i></button>\
                </div>\
              </div>\
            </div>';
  }

  this.addQuestion = function () {
    var questionHtml = this.generateQuestionContainer();
    $('#dynamic_question').append(questionHtml);
  }

  this.addOption = function (qn) {
    var questionOptionHtml = this.generateQuestionOptionContainer(qn);
    $('#ques'+qn).find('.dynamic_options').append(questionOptionHtml);
  }

  this.resetQuestionOption = function (qn) {
    var i=1;
    $('#ques'+qn).find('.dynamic_options_wrapper').each(function() {
      $(this).find('.option-sl').text(i);
      i++;
    })
  }
}

//Skip any question to Previous
poll.htmlElement.btnAddQuestion.on('click',function() {
  poll.addQuestion();
});

$(document).on('click', poll.btnAddOption ,function() {
  var qn = $(this).data('question-number');
  poll.addOption(qn);
});

$(document).on('click', poll.btnRemoveQuestion ,function() {
  $(this).closest('div.dynamic_question_wrapper').fadeOut('25',function(){
    $(this).remove();
  });
});

$(document).on('click', poll.btnRemoveExistingQuestion, function() {
  var thisObj = $(this);
  var pollContentID = $(this).data('id'),
      action = $(this).data('action');
  Swal.fire({
    title: 'Are you sure you want to delete existing question ?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes',
    cancelButtonText: 'No',
    customClass: {
      confirmButton: 'btn btn-primary me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then(function (result) {
    if (result.value) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: action,
        data: {id:pollContentID},
        type: 'POST',
        success: function(response) {
          if(response.error) {
            toastr.error(response.error);
          } else {
            thisObj.closest('div.dynamic_question_wrapper').fadeOut('25',function(){
              $(this).remove();
            });
            toastr.success(response.success); 
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });
  // $(this).closest('div.dynamic_question_wrapper').fadeOut('25',function(){
  //   $(this).remove();
  // });
});

$(document).on('click', poll.btnRemoveExistingQuestionOption, function() {
  var thisObj = $(this);
  var optionID = $(this).data('id'),
      action = $(this).data('action');
  Swal.fire({
    title: 'Are you sure you want to delete existing question option?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes',
    cancelButtonText: 'No',
    customClass: {
      confirmButton: 'btn btn-primary me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then(function (result) {
    if (result.value) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: action,
        data: {id:optionID},
        type: 'POST',
        success: function(response) {
          if(response.error) {
            toastr.error(response.error);
          } else {
            thisObj.closest('div.dynamic_options_wrapper').fadeOut('25',function(){
              $(this).remove();
            });
            toastr.success(response.success); 
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });
  // $(this).closest('div.dynamic_question_wrapper').fadeOut('25',function(){
  //   $(this).remove();
  // });
});

$(document).on('click', poll.btnRemoveQuestionOption ,function() {
  $(this).closest('div.dynamic_options_wrapper').fadeOut('25',function(){
    var qn = $(this).data('question-number');
    $(this).remove();
    poll.resetQuestionOption(qn)
  });
});