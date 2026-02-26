'use strict';

//Datatable
$(function () {
    loadSelect2();
    initializeValidation();

  $(document).on('click','#add_new_section',function(){

        var selectedValue = $('#degree_type_id').val(); // Get the value of the selected option

        if (selectedValue === "") {
          toastr.error("Please select Degree Type.");
          return false;
        }

    var ajaxFormUrl = $(this).data('action');

    var i = parseInt($('#i').val()) + 1;
    
    $("#add_new_section").prop("disabled",true);
    var urlLike = ajaxFormUrl;
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,
      data: {i:i},
      dataType : "json",
      success:function(data){
       // $('.newpo_wrapper').append(response);

        if(data.error) {
            toastr.error(data.error);
          } else {
            $('.newpo_wrapper').append(data.html);
            $("#add_new_section").prop("disabled",false);
            $('#i').val(i);
            // Reinitialize validation after adding new field
            initializeValidation();
          }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });



  $(document).on('change', '#degree_type_id', function() {
    var ajaxFormUrl = $(this).data('action'),
        degree_type_id = $(this).val();
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: ajaxFormUrl,
        dataType : "json",
        data: {degree_type_id:degree_type_id},
        beforeSend:function(){
        },
        success:function(data){
          if(data.error) {
            toastr.error(data.error);
          } else {
            $('.newpo_wrapper').html(data.html);
            // Reinitialize validation after content change
            initializeValidation();
          }

        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });   
  });


      $(document).on('click', '.btn_rem_del', function(event){
      event.preventDefault();
      var card = $(this).closest('.card');
      var cardIndex = $('.newpo_wrapper .card').index(card);
      if (cardIndex === 0) {
          toastr.error("Cannot delete the first section.");
          return false;
      }
      Swal.fire({
        title: 'Are you sure you want to delete ?',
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
            card.remove();
           // Update the counter
            var counter = 1;  // Starting counter value
            $('.counter-de').each(function() {
                $(this).text(counter++);
            });

            $('#i').val(counter-1);
            // Reinitialize validation after removing field
            initializeValidation();
        }
      });    
     });

    $(document).on('click', '.btn_rem_from_table', function(event) {
    event.preventDefault();
    var po_id = $(this).data('po_id'),
        action = $(this).data('action'),
        card = $(this).closest('.card');
    Swal.fire({
      title: 'Are you sure you want to delete ?',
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
          dataType : "json",
          data: {id:po_id,header_code:''},
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              card.remove();
              // Update the counter
              var counter = 1;  // Starting counter value
              $('.counter-de').each(function() {
                  $(this).text(counter++);
              });

              $('#i').val(counter-1);
              // Reinitialize validation after removing field
              initializeValidation();

              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });

  // Real-time validation for description fields
  $(document).on('blur', 'textarea[name="description[]"]', function() {
      validateSingleDescription($(this));
  });
  
  $(document).on('input', 'textarea[name="description[]"]', function() {
      if ($(this).hasClass('is-invalid') && $(this).val().trim() !== '') {
          validateSingleDescription($(this));
      }
  });


  // $.validator.setDefaults({
  //   submitHandler: function(form){
  //     //var data = $(form).serialize();
  //     console.log('Form Submitted!');
      
  //   }
  // });

  $(document).on('click','#edit_po_section',function(){
    var selectedValue = $(this).data('degree_type_id');
    var ajaxFormUrl = $(this).data('action');

    var i = parseInt($('#i').val()) + 1;
    $('#i').val(i);
    $("#rem_qua").prop("disabled",false);
    var urlLike = ajaxFormUrl;
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,
      data: {i:i},
      success:function(response){
        $('.newpo_wrapper').append(response);
        // Reinitialize validation after adding new field
        initializeValidation();
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

});

// Initialize validation with dynamic field support
function initializeValidation() {
    // Clear any existing validation
    if ($('#validation-form').data('validator')) {
        $('#validation-form').data('validator').destroy();
    }
    
    // Build dynamic rules and messages
    var rules = {
        degree_type_id: {
            required: true,
        }
    };
    
    var messages = {
        degree_type_id: {
            required: "Please select degree type",
        }
    };
    
    // Add rules for each description field
    $("textarea[name='description[]']").each(function(index) {
        var fieldName = $(this).attr('name').replace('[]', '[' + index + ']');
        rules[fieldName] = {
            required: true
        };
        messages[fieldName] = {
            required: "Please enter description"
        };
    });
    
    // Initialize validation with dynamic rules
    $('#validation-form').validate({
        rules: rules,
        messages: messages,
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function(form) {
            if (validateDescriptions()) {
                submitForm(form);
            }
        }
    });
}

function validateSingleDescription($element) {
    var value = $element.val().trim();
    var index = $('textarea[name="description[]"]').index($element);
    var errorId = 'description-error-' + index;
    
    if (value === '') {
        $element.addClass('is-invalid');
        if (!$('#' + errorId).length) {
            $element.closest('.form-group').append(
                '<span id="' + errorId + '" class="invalid-feedback">Please enter description</span>'
            );
        }
        return false;
    } else {
        $element.removeClass('is-invalid');
        $('#' + errorId).remove();
        return true;
    }
}

function validateDescriptions() {
    var isValid = true;
    
    $("textarea[name='description[]']").each(function() {
        if (!validateSingleDescription($(this))) {
            isValid = false;
        }
    });
    
    if (!isValid) {
        // Scroll to first invalid field
        var firstInvalid = $('textarea[name="description[]"].is-invalid').first();
        if (firstInvalid.length) {
            $('html, body').animate({
                scrollTop: firstInvalid.offset().top - 100
            }, 500);
        }
    }
    
    return isValid;
}

function submitForm(form) {
    var data = $(form).serialize();
    
    $("input[name='status[]']").each(function() {
        var value = $(this).prop('checked') ? 'y' : 'n';
        data += '&' + 'newstatus[]=' + value;
    });
    
    $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
            if (response.error) {
                toastr.error(response.error);
            } else {
                Swal.fire({
                    title: response.success,
                    text: response.success_details,
                    icon: 'success',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    },
                    buttonsstyling: false
                }).then(function() {
                    if (response.success) {
                        window.location.href = response.sourse_from_url;
                    }
                });
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
        }
    });
}