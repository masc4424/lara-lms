@extends('admin.layouts.master')
@section('title', __('adminstaticword.Students'))
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Students') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Students') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">List of all {{ __('adminstaticword.Students') }}</h3>
        </div>
       
        <!-- /.box-header -->
        <div class="box-body">
            <div class="table-responsive">
              <table id="user_table" class="table table-bordered table-striped table-responsive display nowrap">
                <thead>
                  <th>#</th>
                  <th>{{ __('adminstaticword.Name') }}</th>
                  <th>{{ __('adminstaticword.Email') }}</th>
                  
                  <th>{{ __('adminstaticword.Mobile') }}</th>
                  <th>{{ __('adminstaticword.Country') }}</th>
                  <th>{{ __('adminstaticword.Status') }}</th>
                  <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                </thead> 

                <tbody>
                  <?php $i=0;?>

                    @foreach ($users as $user)
                      @if($user->id != Auth::User()->id)
                        <?php $i++;?>

                      <tr>
                        <td><?php echo $i;?></td>
                        <td>
                          @if($user->user_img != null || $user->user_img !='')
                            <img src="{{ url('/images/user_img/'.$user->user_img) }}" class="mr-5">
                          @else
                            <img src="{{ asset('images/default/user.jpg')}}" class="mr-5" alt="User Image">
                          @endif
                          {{ $user['fname'] }} {{ $user['lname'] }}
                        </td>
                        
                        <td><a href="{{route('user.profile',$user->id)}}">{{ $user['email'] }}</a></td>

                       
                        <td>
                          @if(isset($user->mobile))
                          {{ $user->mobile }}
                          @endif
                        </td>
                        <td>
                          @if(isset($user->country))
                          {{  $user->country->nicename  }}
                          @endif
                        </td>
                        <td>
                          <form action="{{ route('user.quick',$user->id) }}" method="POST">
                            {{ csrf_field() }}
                            <button  type="Submit" class="btn btn-xs {{ $user->status ==1 ? 'btn-success' : 'btn-danger' }}">
                              @if($user->status ==1)
                              {{ __('adminstaticword.Active') }}
                              @else
                              {{ __('adminstaticword.Deactive') }}
                              @endif
                            </button>
                          </form>
                        </td>
                        
                        <td class="action-column">
                          <a class="btn btn-success" href="{{ route('student.edit',$user->id) }}" title="Edit Student">
                            <i class="glyphicon glyphicon-pencil"></i>
                          </a>
                          <a class="btn btn-warning mr-5" href="{{ route('student.assigned_program',$user->id) }}" title="Assign Courses">
                            <i class="glyphicon glyphicon-book"></i>
                          </a>
                          <form method="post" action="{{ route('student.delete',$user->id) }}
                            "data-parsley-validate class="form-horizontal form-label-left">
                            {{ csrf_field() }}
                            {{ method_field('DELETE') }}
                            <button onclick="return confirm('Are you sure you want to delete?')" type="submit" class="btn btn-danger" title="Delete Student"><i class="fa fa-trash-o"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endif
                    @endforeach

                </tbody>
              </table>
            </div>
          </div>
        <!-- /.box-body -->
      </div>
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>

@endsection
@section('script')
<script>
(function($) {
"use strict";
  $(document).ready(function(){
    $('#user_table').DataTable({
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : true,
      fnDrawCallback: function (oSettings) {
        $("#user_table_length").parent().next('.col-sm-6').html("<div class='create-btn pull-right'><a class='btn btn-primary' href='{{ route('student.create') }}'><i class='fa fa-user-plus'></i>  {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Student') }}</a></div>");
      },
    });
  });
})(jQuery);
</script>
@endsection


