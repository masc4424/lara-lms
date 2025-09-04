<div class="card-body">
  <h5 class="fw-medium">{{ __("adminstaticword.remove") }} {{ __("adminstaticword.student") }} From {{ __("adminstaticword.Group") }} </h5>
  <hr>
  <div class="demo-inline-spacing">
  @if($groups->isEmpty())

  <div class="alert alert-danger" role="alert">Students are not assigned any group</div>
  @else 
    @foreach($groups as $g)
    <button type="button" class="btn btn-danger waves-effect waves-light remove_group_from_std"       
      data-url="{{ route('course.remove_group_from_student', [$course_id, $section_id, $g->group_id, $up_id ])}}"
    > {{$g->group_name}}
  </button>
  
  @endforeach
  
  @endif


  </div>
</div>