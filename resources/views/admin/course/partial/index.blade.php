
@include('admin.message')
<div class="row">
  <div class="col-xs-12">
    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">List of all {{ __('adminstaticword.Courses') }}</h3>
      </div>
     
      <!-- /.box-header -->
        <div class="box-body">
          <div class="table-responsive">
            <div class="form-group input-group">
              <input class="form-control master-search" type="text" data-id="#course" placeholder="{{ __('adminstaticword.Search') }} {{ __('adminstaticword.Course') }}">
              <span class="input-group-btn">
                <button type="button" class="btn btn-primary course_search_btn"><i class="fa fa-search"></i></button>
              </span>
            </div>
            <table id="course" class="table table-bordered table-striped">

              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ __('adminstaticword.Image') }}</th>
                  <th>{{ __('adminstaticword.Title') }}</th>
                  <th>{{ __('adminstaticword.Featured') }}</th>
                  <th>{{ __('adminstaticword.Status') }}</th>
                  <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                </tr>
              </thead>

              <tbody>
                <?php $i=0;?>
                  @foreach($course as $cat)
                  <?php $i++;?>
                  <tr>
                    <td><?php echo $i;?></td>
                    <td>
                      @if($cat['preview_image'] !== NULL && $cat['preview_image'] !== '')
                          <img src="images/course/<?php echo $cat['preview_image'];  ?>" class="img-responsive" >
                      @else
                          <img src="{{ Avatar::create($cat->title)->toBase64() }}" class="img-responsive" >
                      @endif
                    </td>
                    <td>{{$cat->title}}</td>
                    <td>
                      <form action="{{ route('course.featured',$cat->id) }}" method="POST">
                        {{ csrf_field() }}
                        <button  type="Submit" class="btn btn-xs {{ $cat->featured ==1 ? 'btn-success' : 'btn-danger' }}">
                          @if($cat->featured ==1)
                          {{ __('adminstaticword.Yes') }}
                          @else
                          {{ __('adminstaticword.No') }}
                          @endif
                        </button>
                      </form>
                    </td>
                      
                    <td>
                      <form action="{{ route('course.quick',$cat->id) }}" method="POST">
                        {{ csrf_field() }}
                        <button  type="Submit" class="btn btn-xs {{ $cat->status ==1 ? 'btn-success' : 'btn-danger' }}">
                          @if($cat->status ==1)
                            {{ __('adminstaticword.Active') }}
                          @else
                            {{ __('adminstaticword.Deactive') }}
                          @endif
                        </button>
                      </form>
                    </td>
                    <td class="action-column">
                      <a class="btn btn-primary" href="{{ route('course.edit',$cat->id) }}">
                      <i class="glyphicon glyphicon-pencil"></i></a>
                      <a class="btn btn-warning" href="{{ route('coursestructure.index',['grid',$cat->id]) }}">
                      <i class="fa fa-sitemap"></i></a>
                      <a class="btn btn-info ml-5" href="{{ route('coursestructure.index',['list',$cat->id]) }}">
                      <i class="fa fa-file-text-o"></i></a>
                      <form class="ml-5" method="post" action="{{ route('course.destroy',$cat->id) }}
                        "data-parsley-validate class="form-horizontal form-label-left">
                        {{ csrf_field() }}
                        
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
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
