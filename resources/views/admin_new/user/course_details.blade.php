@extends(view_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<style type="text/css">
.text-truncate
{
  vertical-align: top;
}
.remov_buttom_line {
    border-bottom: 1px;
}
</style>

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <ul class="nav nav-pills" role="tablist">
      <li class="nav-item" role="presentation">
        <a class="nav-link" 
          href="{{$route_profile}}" 
          aria-selected="true">
          <i class="tf-icons ti ti-users ti-xs me-1"></i>
          {{ __('adminstaticword.Account') }}
        </a>
      </li>
      <li class="nav-item me-2" role="presentation">
        <a class="nav-link active" 
          href="{{$course_details}}" 
          aria-selected="true" 
          tabindex="-1">
          <i class="tf-icons ti ti-book ti-xs me-1"></i>
          {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Details') }}
        </a>
      </li>
      <li class="nav-item" role="presentation">
        <a class="nav-link" 
          href="{{$route_security}}" 
          aria-selected="true" 
          tabindex="-1">
          <i class="tf-icons ti ti-lock ti-xs me-1"></i>
          {{ __('adminstaticword.Security') }}
        </a>
      </li>
    </ul>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card mt-3">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Details') }}</h6>
            <hr class="mt-2" />
          </div>
          <div class="row">
            <div class="col-12 mb-4">


        {{--      <table class="table">
    <thead>
        <tr>
            <th class="text-truncate">Terms</th>
            <th class="text-truncate">Programs</th>
            <th class="text-truncate">Courses</th>
        </tr>
    </thead>
    <tbody>
        @php 
        $prevTerm = null;
        $prevProgram = null; 
        @endphp
        @foreach ($data as $row)
            <tr>
                @if ($row['term'] !== $prevTerm)
                    <td class="text-truncate" rowspan="{{ count(array_filter($data, function ($item) use ($row) {
                        return $item['term'] === $row['term'];
                    })) }}">
                        {{ $row['term'] }}
                    </td>
                @endif
                @if ($row['program'] !== $prevProgram)
                    <td class="text-truncate" rowspan="{{ count(array_filter($data, function ($item_pro) use ($row) {
                        return $item_pro['program'] === $row['program'];
                    })) }}">
                        {{ $row['program'] }}
                    </td>
                @endif
                
                <td class="text-truncate">{{ $row['course'] }}</td>
            </tr>
            @php 
            $prevTerm = $row['term'];
            $prevProgram = $row['program'];
            @endphp
        @endforeach
    </tbody>
</table>



<table class="table">
    <thead>
        <tr>
            <th class="text-truncate">Terms</th>
            <th class="text-truncate">Programs</th>
            <th class="text-truncate">Courses</th>
        </tr>
    </thead>
    <tbody>
        @php 
        $prevTerm = null;
        @endphp
        @foreach ($data as $row)
            <tr>
                @if ($row['term'] !== $prevTerm)
                    <td class="text-truncate" rowspan="{{ count(array_filter($data, function ($item) use ($row) {
                        return $item['term'] === $row['term'];
                    })) }}">
                        {{ $row['term'] }}
                    </td>
                @endif
                <td class="text-truncate">{{ $row['program'] }}</td>
                <td class="text-truncate">{{ $row['course'] }}</td>
            </tr>
            @php 
            $prevTerm = $row['term'];
            @endphp
        @endforeach
    </tbody>
</table>!--}}

<table class="table newtab">
    <thead>
        <tr>
            <th class="text-truncate">Terms</th>
            <th class="text-truncate">Programs</th>
            <th class="text-truncate">Courses</th>
        </tr>
    </thead>
    <tbody>
        @php 
        $prevTerm = null;
        @endphp
        @foreach ($data as $row)
            <tr class="examsem_2 prog_{{$row['term_id']}}_{{ $row['program_id'] }}">
                @if ($row['term'] !== $prevTerm)
                    <td class="text-truncate" rowspan="{{ count(array_filter($data, function ($item) use ($row) {
                        return $item['term'] === $row['term'];
                    })) }}">
                        {{ $row['term'] }}
                    </td>
                @endif
                @if ($row['term'] === $prevTerm)
                    <td class="text-truncate prog_class"></td> <!-- Empty cell for repeated term -->
                @else
                <td class="text-truncate prog_class">{{ $row['program'] }}</td>
                @endif
                <td class="text-truncate">{{ $row['course'] }}</td>
            </tr>
            @php 
            $prevTerm = $row['term'];
            @endphp
        @endforeach
    </tbody>
</table>


             {{-- <table class="table">
                        <thead>
                          <tr>
                            <th class="text-truncate">{{ __('adminstaticword.Terms') }}</th>
                            <th class="text-truncate">{{ __('adminstaticword.Programs') }}</th>
                            <th class="text-truncate">{{ __('adminstaticword.Courses') }}</th>
                          </tr>
                        </thead>
                        <tbody>

                          @if(isset($program_courses))
                            @foreach($program_courses as  $program_courses_val)
                          <tr>
                            <td class="text-truncate">{{$program_courses_val->term_name}}</td>
                            <td class="text-truncate">{{$program_courses_val->program_name}}</td>
                            <td class="text-truncate">{{$program_courses_val->title}}</td>
                          </tr>
                            @endforeach
                          @endif
                          
                        </tbody>
                      </table>!--}}
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>
<script type="text/javascript">
  $(document).ready(function(){
  var groups = [];

  $("tr.examsem_2").each(function(){
    var thisGroup = $(this).attr("class");

    let result = thisGroup.replace("examsem_2 ", '');
    var elements = "." + result;//alert(elements);
    
    $(elements + ':not(:last)').find('.prog_class').addClass('remov_buttom_line');
  
  });
});
</script>
<script src='{{asset(theme."assets/page/user.js?v=".time())}}'></script>

@endsection