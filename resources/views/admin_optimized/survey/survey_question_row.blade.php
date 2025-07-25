@php
    $index = $index ?? 1;
@endphp

<div class="question-item">
    <div class="row align-items-start">
        <div class="col-md-10 mb-3">
            <label for="question_{{ $index }}" class="form-label">Q{{ $index }}</label>
            <input type="text" id="question_{{ $index }}" name="questions[]" class="form-control" placeholder="Enter your question" value="">
        </div>

        
    </div>
</div>
