@extends('admin.layouts.master')
@section('title', 'Assign Course - Admin')
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
  <ul>
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif
 
<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title"> {{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.For') }} {{ __('adminstaticword.Student') }}</h3>
        </div>
        <div class="panel-body">
          <p>
            <label for="exampleInputEmail1">{{ __('adminstaticword.Name') }} : {{$users->fname}} {{$users->lname}}</label>
          </p>
          <p>
            <label for="exampleInputEmail1">{{ __('adminstaticword.Email') }} : {{$users->email}}</label>
          </p>
          <form action="{{ route('student.assign_course',$users->id) }}" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('PUT') }}
            <div class="table-responsive">
              <table class="table table-bordered table-responsive display nowrap">
                <thead>
                  <th>#</th>
                  <th>Program</th>
                  <th>Course</th>
                </thead>
                <tbody>
                  @foreach($student_programs as $sp_key => $student_program)
                  <tr>
                    <td>{{$sp_key+1}}</td>
                    <td>{{$student_program->name}}</td>
                    <td>
                      @foreach($program_courses as $pc_key => $program_course)
                      @if($student_program->program_id == $program_course->program_id)
                      <div class="checkbox">
                        <label>
                          <input type="checkbox" name="course_id[]" class="program-course" data-course="{{$program_course->course_id}}" value="{{$program_course->course_id}}" @if(in_array($program_course->course_id, $course_array)) checked @endif> {{$program_course->title}}
                        </label>
                      </div>
                      @endif
                      @endforeach
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <br>
            <div class="box-footer">
              <button type="submit" class="btn btn-md btn-primary">
                <i class="fa fa-link"></i> {{ __('adminstaticword.Assign') }}
              </button>
            </form>
              <a href="{{ route('student.index') }}" title="Cancel and go back" class="btn btn-md btn-default btn-flat">
                <i class="fa fa-reply"></i> {{ __('adminstaticword.Back') }}
              </a>
            </div>
            <br>

          </form>
        </div>
        <!-- /.panel body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>

@endsection

@section('scripts')

<script>
  $(".program-course").on('change', function() {
      var courseId = $(this).val();
      if($(this).is(":checked"))
      {
        $('[data-course="'+courseId+'"]').prop('checked',true);
      }
      else
      {
        $('[data-course="'+courseId+'"]').prop('checked',false);
      }
    })
</script>

@endsection

