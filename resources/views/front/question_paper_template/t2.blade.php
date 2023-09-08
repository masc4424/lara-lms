<style type="text/css">
.form-check-input, .form-check-label {
    cursor: pointer;
    display: flex;
}
</style>
<section class="exam-instruction pb-3" id="exam_panel">
	<div class="bg-white">
		<div class="card">
			<div class="card-header bg-white">
				<div class="row">
					<div class="col-md-3">
						<div class="logo">
							@php
							$setting = App\Setting::first();
							@endphp
							@if(Auth::user()->role=='admin')
							<a href="{{ route('exam_setup') }}">
							@else
							<a href="{{ route('myexams.show') }}">
							@endif
							<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
							</a>
						</div>
					</div>
					<div class="col-md-6 mt-2">
						<div class="exam-information text-center">
							<p><strong>CBSC Class 10</strong></p>
							<p><strong>General Awareness</strong></p>
							<p><strong>First Semester 2023-24 (New Edition)</strong></p>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-3">
						<strong>Marks : 30</strong>
					</div>
					<div class="col-md-9 mt-3 mt-md-0 text-md-right text-sm-center">
						<strong>Duration : 1 hour</strong>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="card-text">
					<table class="table_exam_instruction" cellpadding="10" cellspacing="20">
						<tr>
							<td colspan="2">General Instruction :-</td>
						</tr>
						<tr>
							<td colspan="2">
								<p>1. Candidate will be given 30 Questions.</p>
								<p>2. Total 1 hr will be given for answering all the question.</p>
								<p>3. Mobile or any other electronic devices are not permitted in the exam hall.</p>
							</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-header bg-white">
				<div class="row">
					<div class="col-md-3">
					</div>
					<div class="col-md-6">
						<div class="exam-information text-center">
							<p><strong>Questions 1 to 10</strong></p>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body exam-card-body">
				<div class="question-wrapper">
					<div class="exam-question-section1">
						@foreach($examination_questions as $question)
						<div class="exam_question_container active">
							@include('front.exam_paper_question_pdf', compact($question))
						</div>
						@endforeach
					</div>
				</div>
				</div>
		</div>
	</div>
</section>

<div class="clearfix"></div>