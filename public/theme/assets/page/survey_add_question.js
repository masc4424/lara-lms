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
    //previous
    // $('#add-question-btn').on('click', function() {
    //     var wrapper = $('#questions-wrapper');
    //     var count = parseInt(wrapper.data('count')) + 1;
    //     wrapper.data('count', count);
        
    //     var optionsHtml = '';
    //     coOptions.forEach(function(co) {
    //         optionsHtml += `<option value="${co.id}">${co.name}</option>`;
    //     });
        
    //     var html = `
    //         <div class="question-item">
    //             <div class="row align-items-start">
    //                 <!-- Question input -->
    //                 <div class="col-md-9 mb-3">
    //                     <label for="question_${count}" class="form-label">Q${count}</label>
    //                     <input type="text" id="question_${count}" name="questions[]" class="form-control" placeholder="Enter your question" value="">
    //                 </div>
    //                <div class="col-md-3 mb-3">
    //                     <label class="form-label d-block mt-4"></label>
    //                     <div class="form-check form-check-inline">
    //                         <input type="checkbox" class="form-check-input" id="options_${count}" name="options_${count}">
    //                         <label class="form-check-label" for="options_${count}">Options</label>
    //                     </div>
    //                     <div class="form-check form-check-inline">
    //                         <input type="checkbox" class="form-check-input" id="comment_${count}" name="comment_${count}">
    //                         <label class="form-check-label" for="comment_${count}">Comment</label>
    //                     </div>
    //                     <button type="button" class="btn bg-label-secondary rounded-circle p-2 text-black float-end remove-question">
    //                         <i class="ti ti-x"></i>
    //                     </button>
    //                 </div>
    //             </div>
    //         </div>
    //     `;
        
    //     wrapper.append(html);
    //     $('.select2').select2();
    //     updateQuestionDisplay();
    //     addSelectValidation();
    // });
    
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