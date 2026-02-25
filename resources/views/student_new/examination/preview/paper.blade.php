<style>


body {
  font-family: Verdana, Geneva, Tahoma, sans-serif;
  margin: 0;
}

.logo img{
  width: 200px;
}

.exam-instruction p{
  line-height: 16px;
}

.question-wrapper { page-break-inside:auto }
.question-container { page-break-inside:avoid; page-break-after:auto }
#print_button{
	margin-bottom: 10px;
}
</style>



</head>
<body>

<div class="container">
	<div class="d-flex justify-content-end mb-2">
		<table cellspacing="0" cellpadding="0" border="0" style="font-size: 11px;">
			<tbody>
				<tr>
					<td><i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i></td>
					<td>&nbsp;Your answer</td>
				</tr>
			</tbody>
		</table>
	</div>
	<div class="row mt-0">
		<div class="col-md-12">
			<div class="question-wrapper">
				
				@foreach($examination_question_groups as $examination_question_groups_val)
				@php
					$question_new = $examination_question_groups_val->examination_questions;


								
				@endphp
				<h5 class="question-number text-center text-info">{!! $examination_question_groups_val->group_name !!}</h5><hr>
					@foreach($question_new as $question_new_val)
						@php
							$question = $question_new_val;


							//dd($examination_question_groups);
						@endphp						
						<div class="question-container">


							


								@include(view_student.'.examination.preview.paper_inner_section', [$question])	

						
							<hr/>
						</div>
					@endforeach
				@endforeach
				
			</div>
		</div>
	</div>
</div>