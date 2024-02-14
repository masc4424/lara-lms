@extends('admin/layouts.master')
@section('title', 'Edit Course Include - Admin')
@section('body')



<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="box-header with-border">
            <h3 class="box-title"> {{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Exam') }}</h3>
          </div>
          <!-- /.box-header -->
          <!-- form start -->
          <div class="box-body">
            <div class="form-group">

              <form id="subject_create" method="post" action="{{ route('exam_setup.assignStudentExam',$per_info->examination_id) }}" data-parsley-validate class="form-horizontal form-label-left">
                {{ csrf_field() }}

                <div class="table-responsive">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>select</th>
                        <th>{{ __('adminstaticword.Title') }}</th>
                        <th>{{ __('adminstaticword.Instructor') }}</th> 
                      </tr>
                    </thead>
                    <tbody>
                      <?php $i=0;?>
                      @foreach($batch as $cat)

                    
                        <?php $i++;?>
                        <tr>
                          <td><?php echo $i;?></td>
                          <td><input class="form-check-input batch_check" type="checkbox"  name="select_batch[]" value="{{$cat->id}}"></td>
                      
                          <td>{{$cat->title}}</td>
                          <td>{{ $cat->user['fname'] }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

                <br>

              <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn btn-lg col-md-3 btn-primary">{{ __('adminstaticword.Save') }}</button>
              </div>

              </form>
            
            </div>
        
          </div>
          <!-- /.box -->
        </div>
        <!-- /.box -->
      </div>
      <!--/.col (right) -->
    </div>
  </div>
  <!-- /.row -->
</section> 

@endsection

@section('scripts')


 <script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>



@endsection  
