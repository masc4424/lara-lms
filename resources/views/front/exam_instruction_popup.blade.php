<table class="table_exam_instruction" cellpadding="10" cellspacing="20">
	<tr>
		<td class="instruction-heading" colspan="2">General Instruction :-</td>
	</tr>
	<tr>
		<td colspan="2">


			{!! $general_instruction !!}

		{{--	<p>1. Candidate will be given 10 Multiple Choice Question.</p>
			<p>2. Total 120 minutes will be given for answering all the question. Once 120 minutes are over, the system will redirected to final submission.</p>
			<p>3. Once exam is over, Candidate Registration number will be locked and he/she can not login into the system again.</p>
			<p>4. Each button displayed on the screen is attached to a question. Total 10 buttons will be displayed on the screen.</p>
			<p>5. Mobile or any other electronic devices are not permitted in the exam hall.</p> !--}}
			<p>Please Read the Below Instructions also for better experience:-</p>
		</td>
	</tr>
	<tr>
		<td class="instruction-heading">Question Overview :-</td>
		<td class="instruction-heading">Action Buttons :-</td>
	</tr>
	<tr>
		<td class="column-left">
			<table class="table_exam_instruction table_no_bordered" cellpadding="10">
				<tr>
					<td><button class="btn btn-question-number-block-static btn-not-answered">1</button> Indicate the question is Not Answered</td>
				</tr>
				<tr>
					<td><button class="btn btn-question-number-block-static btn-current">1</button> Indicate the question is Currently at</td>
				</tr>
				<tr>
					<td><button class="btn btn-question-number-block-static btn-answered">1</button> Indicate the question is Answered</td>
				</tr>
				<tr>
					<td><button class="btn btn-question-number-block-static btn-marked btn-not-answered">1</button> Indicate the question is Marked & Not Answered</td>
				</tr>
				<tr>
					<td><button class="btn btn-question-number-block-static btn-marked btn-answered">1</button> Indicate the question is Marked & Answered</td>
				</tr>
			</table>
		</td>
		<td class="column-right">
			<table class="table_exam_instruction table_no_bordered" cellpadding="5">
				<tr>
					<td><button type="button" class="btn btn-primary btn-question-action btn-prev-next mb-2 mr-1"><i class="fa fa-chevron-left mr-2"></i> {{ __('frontstaticword.Previous') }}</button> Switch to Previous question in sequence</td>
				</tr>
				<tr>
					<td><button type="button" class="btn btn-primary btn-question-action btn-prev-next mb-2 mr-1">{{ __('frontstaticword.Next') }} <i class="fa fa-chevron-right ml-2"></i></button> Switch to Next question in sequence</td>
				</tr>
				<tr>
					<td><button type="button" class="btn btn-custom-primary btn-question-action mb-2 mr-1"><i class="fa fa-pencil-square-o mr-1"></i> {{ __('frontstaticword.MarkForReview') }}</button> Write review for current question and marked</td>
				</tr>
				<tr>
					<td><button type="button" class="btn btn-custom-primary btn-question-action mb-2 mr-1"><i class="fa fa-eraser mr-1"></i> {{ __('frontstaticword.ClearResponse') }}</button> Clear Response for current question</td>
				</tr>
				<tr>
					<td><button type="button" class="btn btn-custom-primary btn-question-action mb-2 mr-1" id="pause_time"><i class="fa fa-pause mr-1"></i>{{ __('frontstaticword.PauseExam') }}</button> Pause Examination Timer</td>
				</tr>
				<tr>
					<td><button type="button" class="btn btn-primary btn-save-finish btn-question-action mb-2 mr-1" id="save_finish"><i class="fa fa-check-circle-o mr-1"></i> {{ __('frontstaticword.SubmitExam') }}</button> Final submission</td>
				</tr>
				<tr>
					<td><button type="button" class="btn btn-custom-primary btn-question-action btn-instruction mb-2 mr-1"><i class="fa fa-info-circle"></i></button> Open Popup for examination instruction</td>
				</tr>
				<tr>
					<td><button type="button" class="btn btn-custom-primary btn-question-action btn-calculator mb-2 mr-1" style="cursor: default; pointer-events: none;"><i class="fa fa-calculator mr-1"></i></button> Open Popup for Calculator</td>
				</tr>
			</table>
		</td>
	</tr>
</table>