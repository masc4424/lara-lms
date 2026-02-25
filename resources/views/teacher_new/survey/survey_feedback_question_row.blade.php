@php
    $index = $index ?? 1;
@endphp

<div class="question-item">
    <div class="row align-items-start">
        <div class="col-md-8 mb-3">
            <label for="question_{{ $index }}" class="form-label">Q{{ $index }}</label>
            <input type="text" id="question_{{ $index }}" name="questions[]" class="form-control" placeholder="Enter your question" value="">
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label d-block mt-4"></label>
            <div class="form-check form-check-inline">
                <input type="checkbox" class="form-check-input" id="is_option_{{ $index }}" name="is_option[{{ $index - 1 }}]" value="y">
                <label class="form-check-label" for="is_option_{{ $index }}">Options</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="checkbox" class="form-check-input" id="is_comment_{{ $index }}" name="is_comment[{{ $index - 1 }}]" value="y">
                <label class="form-check-label" for="is_comment_{{ $index }}">Comment</label>
            </div>
            <button type="button" class="btn bg-label-secondary rounded-circle p-2 text-black float-end remove-question">
                <i class="ti ti-x"></i>
            </button>
        </div>
    </div>
</div>
