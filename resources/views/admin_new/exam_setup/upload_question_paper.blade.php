<form method="POST" enctype="multipart/form-data" action="{{route('schedule_exam_setup.uploadQuestionPaper', $schedule_details_id)}}">
    @csrf
    <div class="row g-2">
        <div class="col">
            <div class="form-group mb-3">
                <label for="pdf_question_paper" class="form-label">
                    {{ __('adminstaticword.Upload') }} {{ __('adminstaticword.question') }} {{ __('adminstaticword.paper') }}: (File type allowed: PDF)
                </label>
                <input class="form-control" type="file" id="pdf_question_paper" name="pdf_question_paper" accept="application/pdf" required>
            </div>
        </div>
    </div>
</form>