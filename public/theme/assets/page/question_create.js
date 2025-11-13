'use strict';
var myDropzone; // Declare globally
let FormValidation2;
$(function () {
  loadSelect2(); 

  $('.categories').on('click',function(){
    var cat = $(this).val();
    if(cat == 'gq') {
      $('#categories').removeClass('d-none');
      $('#editor99').attr('disabled',false);
    } else {
      $('#categories').addClass('d-none');
      $('#editor99').attr('disabled',true);
    }
  });

  //Question and Option will populate by Question Type change.
  $('#question_type_id').on('change',function() {
    var question_type_id = $('#question_type_id').val();
    $('#question_body').html('');
    $('#submit').attr('disabled',true);
    $('#download_template').attr('disabled',true);
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routeQuestionTemplate,
      data: {question_type_id: question_type_id},
      success:function(data){   
        $('#question_body').append(data.html);
        $('#submit').attr('disabled',false);
        $('#download_template').attr('disabled',false);
        var table_lenth = $('#i').val();
        table_lenth = parseInt(table_lenth)+2;
        if($("#editor0").length>0) initCkeditor('editor0');
        if($("#editor1").length>0) initCkeditor('editor1');

        setTimeout(function() {
          for (var instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].on('change', function() {
              var editorName = this.name;
              var editorElement = $('#cke_' + editorName);
              if (editorElement.hasClass('is-invalid')) {
                editorElement.removeClass('form-control is-invalid');
                $('#' + editorName + '-error').remove();
              }
            });
            
            CKEDITOR.instances[instance].on('key', function() {
              var editorName = this.name;
              var editorElement = $('#cke_' + editorName);
              if (editorElement.hasClass('is-invalid')) {
                editorElement.removeClass('form-control is-invalid');
                $('#' + editorName + '-error').remove();
              }
            });
          }
        }, 1000);

        $('.qtype').html(data.q_type);

        // ====== //
        setTimeout(function(){
          QuestionDropzone();
        },500);

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

  //Initialize editor on click textarea input by class .text-editor
  $(document).on("click", ".text-editor", function() {
    var editorID = $(this).attr('id');
    initCkeditor(editorID);
  });

  // Add Dynamic Question Option */
  $('#question_body').on('click','#add_qua',function(){
    var question_type_label_id = $('#question_type_id').val();
    var i = parseInt($('#i').val()) + 1;
    $('#i').val(i);
    $("#rem_qua").prop("disabled",false);
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routeQuestionRowTemplate,
      data: {i:i,question_type_label_id:question_type_label_id},
      success:function(data){   
        $('#dynamic_table tbody').append(data);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

  /* Remove Dynamic Question Option */
  $('#question_body').on('click','#rem_qua',function(){
    if($('#i').val()>1) {
      var i = parseInt($('#i').val()) - 1;
      $('#i').val(i);
      $('#dynamic_table tbody tr:last-child').remove();
      if($('#i').val()<=1) $("#rem_qua").prop("disabled",true);
    }
  });

  /* Add dynamic answer option for matching*/
  $('#question_body').on('click','#match_add_qua',function(){
    var question_type_id = $('#question_type_id').val();
    var i = parseInt($('#ans_i').val()) + 1;
    $('#ans_i').val(i);
    $("#match_rem_qua").prop("disabled",false);
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routeMatchingQuestionRowTemplateAnswerOption,
      data: {i:i,question_type:question_type_id},
      success:function(data){   
        $('#dynamic_table_match tbody').append(data);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

  /* Remove dynamic answer option for matching */
  $('#question_body').on('click','#match_rem_qua',function(){
    if($('#ans_i').val()>1) {
      var i = parseInt($('#ans_i').val()) - 1;
      $('#ans_i').val(i);
      $('#dynamic_table_match tbody tr:last-child').remove();
      if($('#ans_i').val()<=1) $("#match_rem_qua").prop("disabled",true);
    }
  });

  /*Today question*/
  $('#question_body').on('click','#today_add_qustion',function(){
    $('.modal-content').html('');
    var question_type_id = $('#question_type_id').val();
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routeRecentAddedQuestions,
      data: {question_type_id: question_type_id},
      success:function(data){   
        $('.modal-content').append(data);
        
        MathJax.Hub.Typeset();
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });


  $('#question_body').on('click','#select_previous_contain',function(){
    $('.modal-content').html('');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routeParagraphContent,
      success:function(data){   
        $('.modal-content').append(data);
        MathJax.Hub.Typeset();
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

  /*deficalty qution course*/
  $('#question_body1').on('click','#rem_qua_difficulty',function(){
    if($('#i_difficulty').val()>1)
    {
      console.log(11)
      var currentIndex = parseInt($('#i_difficulty').val());
      var i = parseInt($('#i_difficulty').val()) - 1;
      $('#i_difficulty').val(i);

      const fieldName = `courses_id[${currentIndex}]`;
      if (FormValidation2 && $(`[name="${fieldName}"]`).length) {
        FormValidation2.removeField(fieldName);
      }
      
      $('#dynamic_course_mapping .box-custom:last-child').remove();
      //$('#dynamic_course_mapping .box-custom').remove();
      if($('#i_difficulty').val()<=1) $("#rem_qua_difficulty").prop("disabled",true);
    }
    else {
      console.log(222);
    }
    
  });

  $('#question_body1').on('click','#add_qua_difficulty',function(){
    var i = parseInt($('#i_difficulty').val()) + 1;
    $('#i_difficulty').val(i);
    $('#rem_qua_difficulty').prop('disabled',false);
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routeDefficultyRow,
      data: {i:i},
      success:function(data){   
        $('#dynamic_course_mapping').append(data);
        loadSelect2();
        // Ensure DOM is updated before adding the field
        setTimeout(function () {
          const fieldName = `courses_id[${i}]`;

          if (FormValidation2 && $(`[name="${fieldName}"]`).length) {
            FormValidation2.addField(fieldName, {
              validators: {
                notEmpty: {
                  message: `Please choose one course`
                }
              }
            });
          }
        }, 100);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

  /*get hierarch_tagging*/
  $('#question_body1').on('change','.hierarch_tagging',function() {
    var hierarch_tagging = $(this);
    var row = $(this).attr('data-row');
    $('#dynamic_course_Structure_'+row).html('');
    var dataSet = '';
    var course_id = $(this).val();
    if(course_id)
    {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"GET",
        url: routeHierarchTagging,
        data: {course_id:course_id,row:row},
        success:function(data) {
        $('#dynamic_course_Structure_'+row).append(data);
        loadSelect2();
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
  });


  /*get hierarch_tagging*/
  $('#question_body1').on('change','.course-by-universityprogram',function() {
    var hierarch_tagging = $(this);
    var row = $(this).attr('data-row');

    var nexturl = $(this).attr('data-next-url');

    //$('#dynamic_course_Structure_'+row).html('');
    var dataSet = '';
    var university_program_id = $(this).val();
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: nexturl,
      data: {university_program_id:university_program_id,row:row},
      success:function(data) {
      $('#course_id_'+row).empty();
      $('#course_id_'+row).append('<option value="" selected>Select a Course</option>');
        $.each(data, function(i, v){
          $('#course_id_'+row).append('<option value="'+i+'">'+v+'</option>');
        });

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

  /*Select term program*/
  $('#question_body1').on('change','.program_term_id',function(){
    var program_term_id = $(this).val();
    var row = $(this).attr('data-row');
    $('#course_id_'+row).empty();
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routeCourseByProgramTerm,
      data: {program_term_id:program_term_id},
      success:function(data) {
        $('#course_id_'+row).append('<option value="" selected>Select a Option</option>');
        $.each(data, function(i, v){
          $('#course_id_'+row).append('<option value="'+i+'">'+v+'</option>');
        });
        //$('#dynamic_course_Structure_'+row).append(data);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });

    //ajax.course_by_programterm
    

  });

  /*Course structure label changing*/
  $('#question_body1').on('change','.course_struct_opt',function() {
    var course_struct_opt = $(this);
    var row = $(this).attr('data-row');
    console.log(row);
    var child = $(this).attr('data-child');
    var first_child = child;
    var parent = $(this).attr('data-parent');
    var course_template_id = $(this).attr('data-course_template_id');
    var course_id = $(this).attr('data-course');
    var parent_course_structure_id = $(this).val();
    var child_id_val_opt = 'label_'+row+'_'+child;
    var child_id_val = 'label_'+row+'_'+child;
    /*Empty child label option*/
    var fb = 0;
    while(child != 0)
    {
      $('#'+child_id_val).empty();
      child = $('#'+child_id_val).attr('data-child');
      child_id_val = 'label_'+row+'_'+child;
    }
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routeCourseStructChildOpt,
      data: {course_id:course_id,child:first_child,parent_course_structure_id:parent_course_structure_id},
      success:function(data) {
        $('#'+child_id_val_opt).append('<option value="" selected>Select a Option</option>');
        $.each(data, function(i, v){
            $('#'+child_id_val_opt).append('<option value="'+v.course_structure_id+'">'+v.title+'</option>');
          });
        
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

  $('.next').on('click',function(){
    var id = $(this).data('id') + 1;
    $('#nxt_'+id).click();
  });

  $('.previous').on('click',function(){
    var id = $(this).data('id') - 1;
    $('#nxt_'+id).click();
  });

  /*View Question*/
  $(document).on('click', '.form-open_question_show', function() {
    var title = $(this).data('title'),
    ajaxFormUrl = $(this).data('action');
    var question_type_id = $('#question_type_id').val();
    $('.modal-footer').hide();
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data:{question_type_id:question_type_id},
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $('#download_template').on('click',function(){
    var urlLike = routeDownloadTemplate;
    var subject_id = $('#subject_id').val();
    var module_id = $('#module_id').val();
    var chapter_id = $('#chapter_id').val();
    var topic_id = $('#topic_id').val();
    var question_type_id = $('#question_type_id').val();
    var question_difficulty_id = $('#question_difficulty_id').val();
    var i = $('#i').val();
    var i_match = 'none';
    if(question_type_id == 3){
      var i_match = $('#i_match').val();
    }
    if(subject_id != 'none')
    {
      urlLike += "&subject_id="+subject_id ;
    }
    if(module_id != 'none')
    {
      urlLike += "&module_id="+module_id ;
    }
    if(chapter_id != 'none')
    {
      urlLike += "&=chapter_id"+chapter_id ;
    }
    if(topic_id != 'none')
    {
      urlLike += "&topic_id="+topic_id ;
    }
    if(question_type_id != 'none')
    {
      urlLike += "&question_type_id="+question_type_id ;
    }
    if(question_difficulty_id != 'none')
    {
      urlLike += "&question_difficulty_id="+question_difficulty_id ;
    }
    if(i != 'none')
    {
      urlLike += "&i="+i ;
    }
    if(i_match != 'none')
    {
      urlLike += "&i_match="+i_match;
    }
    location.href = urlLike;
  });

});

(function () {
    
    var save_more = false;

    $('.btn-submit').on('click',function(){
      if($(this).data('id') == 1) {
        save_more = false;
      } else {
        save_more = true;
      }
      $('.btn-submit').prop('disabled', true);
      
    });
  // Wizard Validation
  // --------------------------------------------------------------------
  const wizardValidation = document.querySelector('#wizard-validation');
  if (typeof wizardValidation !== undefined && wizardValidation !== null) {
    // Wizard form
    const wizardValidationForm = wizardValidation.querySelector('#wizard-validation-form');
    // Wizard steps
    const wizardValidationFormStep1 = wizardValidationForm.querySelector('#account-details-validation');
    const wizardValidationFormStep2 = wizardValidationForm.querySelector('#personal-info-validation');
    const wizardValidationFormStep3 = wizardValidationForm.querySelector('#social-links-validation');
    // Wizard next prev button
    const wizardValidationNext = [].slice.call(wizardValidationForm.querySelectorAll('.btn-next'));
    const wizardValidationPrev = [].slice.call(wizardValidationForm.querySelectorAll('.btn-prev'));

    const validationStepper = new Stepper(wizardValidation, {
      linear: true
    });

    // Account details
    const FormValidation1 = FormValidation.formValidation(wizardValidationFormStep1, {
      fields: {
        question_type_id: {
          validators: {
            notEmpty: {
              message: 'Please choose one question type'
            }
          }
        },
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          // Use this for enabling/changing valid/invalid class
          // eleInvalidClass: '',
          eleValidClass: '',
          rowSelector: '.wizerd-input'
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        submitButton: new FormValidation.plugins.SubmitButton()
      },
      init: instance => {
        instance.on('plugins.message.placed', function (e) {
          //* Move the error message out of the `input-group` element
          if (e.element.parentElement.classList.contains('input-group')) {
            e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
          }
        });
      }
    }).on('core.form.valid', function () {
      // Jump to the next step when all fields in the current step are valid
      validationStepper.next();
    });

    // Personal info
    FormValidation2 = FormValidation.formValidation(wizardValidationFormStep2, {
      fields: {
        'courses_id[1]': {
          validators: {
            notEmpty: {
              message: 'Please choose one course'
            }
          }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          // Use this for enabling/changing valid/invalid class
          // eleInvalidClass: '',
          eleValidClass: '',
          rowSelector: '.wizerd-input'
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        submitButton: new FormValidation.plugins.SubmitButton()
      },
      init: instance => {
        instance.on('plugins.message.placed', function (e) {
          //* Move the error message out of the `input-group` element
          if (e.element.parentElement.classList.contains('input-group')) {
            e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
          }
        });
      }
    }).on('core.form.valid', function () {
      // Jump to the next step when all fields in the current step are valid
      validationStepper.next();
    });

    // Social links
    const FormValidation3 = FormValidation.formValidation(wizardValidationFormStep3, {
      fields: {},
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          // Use this for enabling/changing valid/invalid class
          // eleInvalidClass: '',
          eleValidClass: '',
          rowSelector: '.wizerd-input'
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        submitButton: new FormValidation.plugins.SubmitButton()
      }
    }).on('core.form.valid', function () {
      var valid = true;
      var idname = $('textarea[name="question_txt"]').attr('id');
      var errorObject = $('textarea[name="question_txt"]').closest('.wizerd-input');
      var editor = CKEDITOR.instances[idname];
      var ckValue = editor.getData();
      if (ckValue.length === 0) {
        $('#cke_'+idname).addClass('form-control is-invalid');
        editor.focus();
        $('#question_txt-error').remove();
        errorObject.append('<span id="question_txt-error" class="error invalid-feedback">Please enter a question</span>');
        valid = false;
      } else {
        $('#cke_'+idname).removeClass('form-control is-invalid');
        $('#question_txt-error').remove();
      }
      $('textarea[name="option[]"],input[name="option[]"]').each(function(index) {
        var optionIndex = Number(index) + 1;
        var idname = $(this).attr('id');
        var errorObject = $(this).closest('.wizerd-input');
        var editor = CKEDITOR.instances[idname];
        if(typeof editor == 'undefined')
        {
          var ckValue = $(this).val();
          if(ckValue == '') {
            $('#'+idname).addClass('form-control is-invalid');
            $('#'+idname+'-error').remove();
            errorObject.append('<span id="'+idname+'-error" class="error invalid-feedback">Please enter option '+optionIndex+'</span>');
            valid = false;
          } else {
            $('#'+idname).removeClass('form-control is-invalid');
            $('#'+idname+'-error').remove();
          }
        }
        else
        {
          var ckValue = editor.getData();
          if (ckValue.length === 0) {
            $('#cke_'+idname).addClass('form-control is-invalid');
            editor.focus();
            $('#'+idname+'-error').remove();
            errorObject.append('<span id="'+idname+'-error" class="error invalid-feedback">Please enter option '+optionIndex+'</span>');
            valid = false;
          } else {
            $('#cke_'+idname).removeClass('form-control is-invalid');
            $('#'+idname+'-error').remove();
          }
        }
      });
      if($('input[name="option[0]"]').length>0)
      {
        var errorObject = $("input[name='option[0]']").closest('.wizerd-input');
        if(!$("input[name='option[0]']").is(":checked")) {
          $("input[name='option[0]']").focus();
          $('#true-false-error').remove();
          errorObject.append('<span id="true-false-error" class="error invalid-feedback">Please choose one correct option</span>');
          valid = false;
        } else {
          $('#true-false-error').remove();
        }
      }
      if($('input[name="is_correct"]').length>0)
      {
        var errorObject = $("input[name='is_correct']:first").closest('.wizerd-input');
        if(!$("input[name='is_correct']").is(":checked")) {
          $("input[name='is_correct']").focus();
          $('#is_correct-error').remove();
          errorObject.append('<span id="is_correct-error" class="error invalid-feedback">Please choose one correct option</span>');
          valid = false;
        } else {
          $('#is_correct-error').remove();
        }
      }

      if($('input[name="is_correct[]"]').length>0)
      {
        var errorObject = $("input[name='is_correct[]']:first").closest('.wizerd-input');
        if(!$("input[name='is_correct[]']").is(":checked") || $("input[name='is_correct[]']:checked").length<2) {
          $("input[name='is_correct[]']").focus();
          $('#is_correct-error').remove();
          errorObject.append('<span id="is_correct-error" class="error invalid-feedback">Please choose atleast two correct option</span>');
          valid = false;
        } else {
          $('#is_correct-error').remove();
        }
      }
      if(valid == true)
      {
        for(var instanceName in CKEDITOR.instances) {
          CKEDITOR.instances[ instanceName ].updateElement();
        }

        //---------NEW changes-------------//
        // Create FormData object
        var formData = new FormData();
        // Append serialized form data
         $('#wizard-validation-form').serializeArray().forEach(function (field) {
            formData.append(field.name, field.value);
        });
        //Append files from Dropzone using a loop
        myDropzone.files.forEach((file, index) => {
          formData.append('attachment[' + index + ']', file);
        });
        //--------------------//


        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"POST",
          url: routeStoreQuestion,
          data: formData, //$('#wizard-validation-form').serialize(),
          processData: false,
          contentType: false,
          success:function(data){
            var selectedCat = $('input[name="categories"]:checked').val();
            if($.isEmptyObject(data.errors)) {
              $('#paragraph_contain_id').val(data.paragraph_contain_id);
              $('#question_type_id').change();
              //Swal.fire({title: 'Success!',text: "Question added successfully.",icon: 'success',confirmButtonText: 'Ok'});
              Swal.fire({
                title: "Success",
                text:  "Question Added Successfully",
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(function (result) {
                if (result.value) {
                  console.log(save_more);
                  if(save_more) {
                    console.log("redirecting .....!")
                    $('.btn-submit').prop('disabled', true).addClass('disabled');
                    window.location.href = question_list_url;
                  }
                  else {
                    // Only re-enable if not redirecting
                    $('.btn-submit').prop('disabled', false);
                  }
                }
                $('.btn-submit').prop('disabled', false);
              });
            }
            else
            {
              //Swal.fire({title: 'Error!',text: "Question no.",icon: 'warning',confirmButtonText: 'Ok'})
              Swal.fire({
                title: 'Warning',
                html:  ajaxError(data.errors),
                icon: 'warning',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(function (result) {
                if (result.value) {
                  $('.btn-submit').prop('disabled', false);
                }
              });
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
      }

      if(valid == false) {
        $('.btn-submit').prop('disabled', false);
      }

      // You can submit the form
      // wizardValidationForm.submit()
      // or send the form data to server via an Ajax request
      // To make the demo simple, I just placed an alert
      //alert('Submitted..!!');
    });

    wizardValidationNext.forEach(item => {
      item.addEventListener('click', event => {
        // When click the Next button, we will validate the current step
        switch (validationStepper._currentIndex) {
          case 0:
            FormValidation1.validate();
            break;

          case 1:
            FormValidation2.validate();
            break;

          case 2:
            FormValidation3.validate();
            break;

          default:
            break;
        }
      });
    });

    wizardValidationPrev.forEach(item => {
      item.addEventListener('click', event => {
        switch (validationStepper._currentIndex) {
          case 2:
            validationStepper.previous();
            break;

          case 1:
            validationStepper.previous();
            break;

          case 0:

          default:
            break;
        }
      });
    });
  }
})();

(function($) {
    // Get Form
  $(document).on('click', '.form-open-co', function() {
    var rowid = $(this).data('rowid'),
        ajaxFormUrl = $(this).data('action');
      var newrowid = 'course_id_' + rowid;
      var selectedOption = $('#' + newrowid + ' option:selected');
      var course_id = selectedOption.val();
      var title = selectedOption.text();
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      data: {course_id:course_id,row:rowid},
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true).hide();
        $('.modal[data-id="commonModal"] .modal-footer button[type="button"]').prop('disabled',true).hide();
        $('.modal[data-id="commonModal"] .modal-body').addClass('mt-lg-n3');
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
         // $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
         //$('.modal[data-id="commonModal"] .modal-body').html('123');
          $('.modal[data-id="commonModal"]').modal('show');
          //loadModalSelect2();
          //loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });
})(jQuery);

function QuestionDropzone(){
  //var myDropzone;
 
  const previewTemplate = `<div class="dz-preview dz-file-preview">
      <div class="dz-details">
        <div class="dz-thumbnail">
          <img data-dz-thumbnail>
          <span class="dz-nopreview">No preview</span>
          <div class="dz-success-mark"></div>
          <div class="dz-error-mark"></div>
          <div class="dz-error-message"><span data-dz-errormessage></span></div>
          <div class="progress">
            <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" data-dz-uploadprogress></div>
          </div>
        </div>
        <div class="dz-filename" data-dz-name></div>
        <div class="dz-size" data-dz-size></div>
      </div>
      </div>`;

       // Check if Dropzone instance already exists
  if ($("#dropzone-multi").length === 0) {
        console.error("Dropzone element #dropzone-multi not found!");
        return;
    }

    // If Dropzone is already initialized, destroy it before reinitializing
    if (Dropzone.instances.length > 0) {
        Dropzone.instances.forEach(dz => dz.destroy());
    }
    
      myDropzone = new Dropzone("#dropzone-multi", {
      url: "/upload",
      //autoProcessQueue: false, // Prevents automatic upload
      // Add other Dropzone configurations as needed
      previewTemplate: previewTemplate,
      parallelUploads: 1,
      maxFilesize: 10,
      maxFiles: 1,
      addRemoveLinks: true,
      acceptedFiles: "audio/*",
      init: function() {
      this.on("maxfilesexceeded", function(file) {
        this.removeFile(file);
        toastr.error("You can only upload one file.");          
      });

      this.on("addedfile", function(file) {
        if (file.size > 10 * 1024 * 1024) { // 5MB limit
          this.removeFile(file);
          toastr.error("File size must be 10MB or less.");
        } else if (!file.type.startsWith("audio/")) { // Check if it's an audio file
          this.removeFile(file);
          toastr.error("Only audio files are allowed.");
        }
      });

        
      }

    });
}