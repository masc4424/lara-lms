

<div class="row">

	@foreach($templates as $value)

	<div class="col-md-4">
		<div class="form-group">
			<label  for="exampleInputDetails">{{$value->name}} :</label>
			<select class="form-control js-example-basic-single course_struct_opt" id="label_{{$row}}_{{$value->course_template_id}}" name="label[{{$row}}][]"  data-row="{{$row}}" data-child="{{$value->child_id}}" data-parent="{{$value->parent_course_template_id}}" data-course_template_id="{{$value->course_template_id}}" data-course="{{$course->id}}">

				<option value="" selected >No Data Selected</option>

				@if($value->parent_course_template_id == 0)
					@foreach($first_lavel_option as $first_opt_val)

					<option value="{{$first_opt_val->course_structure_id}}" >{{$first_opt_val->title}}</option>

					@endforeach
				@endif

			</select>
		</div>	
	</div>

	@endforeach



	
	
</div>
			
		
		
	