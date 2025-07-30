
$(document).ready(function() {
    $('.select2').select2();
    
    var coOptions = [];
    $('.co-select').first().find('option').each(function() {
        coOptions.push({
            id: $(this).val(),
            name: $(this).text().trim()
        });
    });
    
    function updateQuestionDisplay() {
        var questionItems = $('.question-item');
        questionItems.first().find('.remove-question').hide();
        if (questionItems.length > 1) {
            questionItems.not(':first').find('.remove-question').show();
        }
        questionItems.each(function(index) {
            var i = index + 1;
            $(this).find('label:first').text('Q' + i);
            $(this).find('input:first').attr('id', 'question_' + i);
            $(this).find('select').attr('name', 'cos_' + i + '[]');
        });
    }
    
    updateQuestionDisplay();
    
  
    
    $(document).on('click', '.remove-question', function() {
        var wrapper = $('#questions-wrapper');
        var questionCount = wrapper.find('.question-item').length;
        if (questionCount > 1) {
            $(this).closest('.question-item').remove();
            updateQuestionDisplay();
        } else {
            alert('You must have at least one question.');
        }
    });
    
    // $.validator.addMethod("selectRequired", function(value, element) {
    //     return $(element).val() && $(element).val().length > 0;
    // }, "Please select at least one option");
    
    // function addSelectValidation() {
    //     $('select.co-select').each(function(index) {
    //         $(this).rules('add', {
    //             selectRequired: true,
    //             messages: {
    //                 selectRequired: "Please select at least one CO"
    //             }
    //         });
    //     });
    // }
   
    $('#questionForm').validate({
        ignore: [],
        errorElement: 'span',
        errorPlacement: function(error, element) {
            error.addClass('invalid-feedback');
            element.closest('.mb-3').append(error);
        },
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function(form) {
            var valid = true;
            $('input[name="questions[]"]').each(function() {
                if ($(this).val().trim() === '') {
                    $(this).addClass('is-invalid');
                    if (!$(this).next('.invalid-feedback').length) {
                        $(this).after('<span class="invalid-feedback">Please enter question</span>');
                    }
                    valid = false;
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                }
            });
            
            if (valid) {
                form.submit();
            } else {
                $('button[type="submit"]').prop('disabled', false);
            }
        }



    });
    $(document).on('input blur', 'input[name="questions[]"]', function() {
        if ($(this).val().trim() === '') {
            $(this).addClass('is-invalid');
            if (!$(this).next('.invalid-feedback').length) {
                $(this).after('<span class="invalid-feedback">Please enter question</span>');
            }
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
        }
    });
    
    // addSelectValidation();
    
    $('select.co-select').on('change', function() {
        $(this).valid(); 
    });
      $('#add-question-btn').on('click', function () {
        var wrapper = $('#questions-wrapper');
        var count = parseInt(wrapper.data('count')) + 1;
        wrapper.data('count', count);

        $.ajax({
            url: questionRow,
            method: 'GET',
            data: { index: count },
            success: function (response) {
                wrapper.append(response);
                updateQuestionDisplay();
            },
            error: function () {
                alert('Unable to add question.');
            }
        });
    });
});

