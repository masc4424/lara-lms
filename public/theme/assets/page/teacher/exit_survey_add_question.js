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
        
        // For all other questions, show the remove button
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
    
    $('#questionForm').on('submit', function(e) {
        var valid = true;
        $(this).find('input[name="questions[]"]').each(function() {
            if ($(this).val().trim() === '') {
                valid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        if (!valid) {
            e.preventDefault();
            alert('Please fill in all questions.');
        }
    });
});