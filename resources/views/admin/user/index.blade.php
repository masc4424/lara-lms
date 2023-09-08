@extends('admin.layouts.master')
@section('title', __('adminstaticword.Users'))
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Users') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Users') }}</li>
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
          <h3 class="box-title">List of all {{ __('adminstaticword.Users') }}</h3>
        </div>
       
        <!-- /.box-header -->
        <div class="box-body">
            <div class="table-responsive">
              <table id="user_table" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
                <thead>
                  <th>#</th>
                  <th>{{ __('adminstaticword.Name') }}</th>
                  <th>{{ __('adminstaticword.Email') }}</th>
                  <th>{{ __('adminstaticword.Role') }}</th>
                  <th>{{ __('adminstaticword.Mobile') }}</th>
                  <th>{{ __('adminstaticword.Country') }}</th>
                  <th>{{ __('adminstaticword.Status') }}</th>
                  <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                </thead> 

                <tbody>
                  <?php $i=0;?>

                    @foreach ($users as $user)
                     
                        <?php $i++;?>

                      <tr>
                        <td><?php echo $i;?></td>
                        <td>
                          @if($user->user_img != null || $user->user_img !='')
                            <img src="{{ url('/images/user_img/'.$user->user_img) }}" class="mr-5">
                          @else
                            <img src="{{ asset('images/default/user.jpg')}}" alt="User Image" class="mr-5">
                          @endif
                          {{ $user['fname'] }} {{ $user['lname'] }}
                        </td>
                        <td>{{ $user['email'] }}</td>
                        <td>{{ $user['role_name'] }}</td>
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
                          <a class="btn btn-success" href="{{ route('user.edit',$user->id) }}">
                            <i class="glyphicon glyphicon-pencil"></i></a>
                            <form  method="post" action="{{ route('user.delete',$user->id) }}
                            "data-parsley-validate class="form-horizontal form-label-left">
                            {{ csrf_field() }}
                            {{ method_field('DELETE') }}
                             
                              <button onclick="return confirm('Are you sure you want to delete?')"  type="submit" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
                            </form>
                        </td>
                    </tr>
              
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
        $("#user_table_length").parent().next('.col-sm-6').html("<div class='create-btn pull-right'><a class='btn btn-primary' href='{{ route('user.create') }}'><i class='fa fa-user-plus'></i>  {{ __('adminstaticword.Add') }} {{ __('adminstaticword.User') }}</a></div>");
      },
    });
  });
})(jQuery);
</script>
@endsection


