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
    
    $('#add-question-btn').on('click', function() {
        var wrapper = $('#questions-wrapper');
        var count = parseInt(wrapper.data('count')) + 1;
        wrapper.data('count', count);
        
        var optionsHtml = '';
        coOptions.forEach(function(co) {
            optionsHtml += `<option value="${co.id}">${co.name}</option>`;
        });
        
        var html = `
            <div class="question-item">
                <div class="row align-items-start">
                    <!-- Question input -->
                    <div class="col-md-6 mb-3">
                        <label for="question_${count}" class="form-label">Q${count}</label>
                        <input type="text" id="question_${count}" name="questions[]" class="form-control" placeholder="Enter your question" value="">
                    </div>
                    <!-- COs and Remove button -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">COs</label>
                        <div class="d-flex gap-2">
                            <select name="cos_${count}[]" class="form-select select2 co-select flex-grow-1" multiple>
                                ${optionsHtml}
                            </select>
                            <button type="button" class="btn bg-label-secondary rounded-circle p-2 text-black remove-question">
                                <i class="ti ti-x"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        wrapper.append(html);
        $('.select2').select2();
        updateQuestionDisplay();
        addSelectValidation();
    });
    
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
        rules: {
            'questions[]': {
                required: true
            }
        },
        messages: {
            'questions[]': {
                required: "Please enter question"
            }
        },
        errorElement: 'span',
        errorPlacement: function(error, element) {
            error.addClass('invalid-feedback');
            if (element.hasClass('select2') || element.hasClass('co-select')) {
                // Place error below the Select2 container
                var parent = element.closest('.mb-3');
                error.appendTo(parent);
            } else {
                element.closest('.mb-3').append(error);
            }
        },
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid');
            if ($(element).hasClass('select2') || $(element).hasClass('co-select')) {
                $(element).next('.select2-container').addClass('is-invalid');
            }
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
            if ($(element).hasClass('select2') || $(element).hasClass('co-select')) {
                $(element).next('.select2-container').removeClass('is-invalid');
            }
        }
    });
    
    // addSelectValidation();
    
    $('select.co-select').on('change', function() {
        $(this).valid(); 
    });
});