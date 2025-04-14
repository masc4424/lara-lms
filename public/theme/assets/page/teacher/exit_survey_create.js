let optionCount = 5;

$(document).on('click', '.remove-option', function () {
    $(this).closest('.option-block').remove();
});

// Add new option group
$('#addOptionBtn').click(function () {
    optionCount++;
    const optionHtml = `
        <div class="row mb-3 align-items-center option-block">
            <div class="col-md-9 mb-3">
                <label for="option${optionCount}" class="form-label">Option ${optionCount}</label>
                <input type="text" class="form-control" id="option${optionCount}" placeholder="Option ${optionCount}">
            </div>
            <div class="col-md-2 mb-3">
                <label for="marks${optionCount}" class="form-label">Marks</label>
                <input type="number" class="form-control" id="marks${optionCount}" placeholder="Marks">
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-link border-0 bg-label-secondary rounded-circle p-2 text-black remove-option">
                    <i class="ti ti-x"></i>
                </button>
            </div>
        </div>`;
    $('#addOptionBtn').before(optionHtml);

});