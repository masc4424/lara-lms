<div class="row mb-3">
	@foreach($templates as $value)
	<div class="col-md-4">
		<div class="form-group">
			<label class="form-label">{{$value->name}} :</label>
			<select class="form-select select2 course_struct_opt" id="label_{{$row}}_{{$value->course_template_id}}" name="label[{{$row}}][]"  data-row="{{$row}}" data-child="{{$value->child_id}}" data-parent="{{$value->parent_course_template_id}}" data-course_template_id="{{$value->course_template_id}}" data-course="{{$course->id}}" next-url="{{route('ajax.getCourseStructChildOpt')}}">
				<option value="" selected >No Data Selected</option>
				@if($value->parent_course_template_id == 0)
					@foreach($first_lavel_option as $first_opt_val)
					<option value="{{$first_opt_val->course_structure_id}}">{{$first_opt_val->title}}</option>
					@endforeach
				@endif
			</select>
		</div>	
	</div>
	@endforeach
	@if(permissionCheck(['add_blooms_taxonomy','All Permission']))
  <div class="col-md-4">
		<div class="form-group mb-3">
			<label class="form-label">Bloom's Taxonomy Level :</label>
			<select class="form-select select2" id="btl_{{$row}}" name="btl[{{$row}}][]" data-row="{{$row}}" multiple data-placeholder="No Data Selected">
        @foreach($blooms_taxonomy_levels as $blooms_taxonomy_level)
        <option value="{{$blooms_taxonomy_level->blooms_taxonomy_level_id}}" >{{$blooms_taxonomy_level->name}}</option>
        @endforeach
			</select>
		</div>	
	</div>
	@endif
  	@if(permissionCheck(['add_co','All Permission']))
  	<div class="col-md-4">
		<div class="form-group">
			<label class="form-label">CO : 	<a href="javascript:void(0);" data-action="{{route('ajax.getCoWithDesc')}}" class="form-open-co" data-rowid="{{$row}}"><i class="ti ti-help text-muted"></i></a>
			</label>
			<select class="form-select select2" id="co_{{$row}}" name="co[{{$row}}][]" data-row="{{$row}}" multiple data-placeholder="No Data Selected">
        @foreach($co_list as $co)
        <option value="{{$co->co_id}}" >{{'CO'.$co->co_order}}</option>
        @endforeach
			</select>
		</div>	
	</div>
	@endif
</div>


			
		
		
	