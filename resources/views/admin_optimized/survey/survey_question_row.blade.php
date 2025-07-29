@php
    $index = $index ?? 1;
@endphp

<div class="question-item">
    <div class="row align-items-start">
        <div class="col-md-10 mb-3">
            <label for="question_{{ $index }}" class="form-label">Q{{ $index }}</label>
            <input type="text" id="question_{{ $index }}" name="questions[]" class="form-control" placeholder="Enter your question" value="">
        </div>
        <div class="col-md-2 mb-3">
            <label class="form-label d-block mt-4"></label>
            
            <button type="button" class="btn bg-label-secondary rounded-circle p-2 text-black float-end remove-question">
                <i class="ti ti-x"></i>
            </button>
        </div>
        
    </div>
</div>
