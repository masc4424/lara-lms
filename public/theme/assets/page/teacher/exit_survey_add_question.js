$(document).ready(function () {
    let questionCount = parseInt($('#questions-wrapper').data('count')) || 0;

    $('#add-question-btn').on('click', function () {
        questionCount++;
        let questionHTML = `
        <div class="question-item">
            <div class="row align-items-start">
                <!-- Question input -->
                <div class="col-md-6 mb-3">
                    <label for="question_${questionCount}" class="form-label">Q${questionCount}</label>
                    <input type="text" id="question_${questionCount}" name="questions[]" class="form-control" placeholder="Enter your question">
                </div>
        
                <!-- COs and Remove button -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">COs</label>
                    <div class="d-flex gap-2">
                        <select name="cos_${questionCount}[]" class="form-select select2 co-select flex-grow-1" multiple>
                            <option value="CO1">CO1</option>
                            <option value="CO2">CO2</option>
                            <option value="CO3">CO3</option>
                            <option value="CO4">CO4</option>
                            <option value="CO5">CO5</option>
                        </select>
                        <button type="button" class="btn bg-label-secondary rounded-circle p-2 text-black remove-question">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>`;
        

        $('#questions-wrapper').append(questionHTML);
        loadSelect2();
    });

    $('#questions-wrapper').on('click', '.remove-question', function () {
        $(this).closest('.question-item').remove();
    });
});
loadSelect2();
