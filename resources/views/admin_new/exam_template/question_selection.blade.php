@extends(view_admin.'/layouts.master')
@section('parent_url', route('exam_setup'))
@section('parent_title', __('adminstaticword.Examination').' '. __('adminstaticword.create'))
@section('title', __('adminstaticword.create'))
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.create')}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
    <!-- <h5 class="card-header">FormValidation</h5> -->
      <div class="card-body">

				<div class="vertical-tabs">
					<ul class="nav nav-tabs mb-2 text-center" role="tablist">
						<li class="nav-item active">
							<a class="nav-link"  href="{{ route('exam_setup.edit',$per_info->examination_id) }}" role="tab" aria-controls="Exam Configuration">{{ __('adminstaticword.exam_configuration') }}</a>
						</li>
						<li class="nav-item">
							<a class="nav-link"  href="{{route('exam_setup.assignQuestionSelection',$per_info->examination_id)}}" aria-controls="quiz_list">{{ __('adminstaticword.question_selection') }}</a>
						</li>
					</ul>
					<div class="tab-content">
						<div class="tab-pane active" id="exam_configuration_tab" role="tabpanel">
							<div class="sv-tab-panel">
								
									
									<div class="row">
										
										<div class="col-sm-12">
										

              				<!-- over view group wise question -->
              				@php
              				$ch = 1;
              				@endphp
                      @foreach($examination_configuration_details_get as $key_psd=>$value_psd)

                    
                      <div class="box box-primary collapsed-box">

                        <div class="box-header with-border">
                          <h3 class="box-title">{{$value_psd->group_name ? $value_psd->group_name : 'Assign Question'}} : [ <small style="color: red"><b> {{count($group_question[$value_psd->examination_configuration_details_id])}} / {{ $value_psd->total_number_question }}</b></small> ] </h3>

                          <div class="box-tools pull-right">

                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i>
                            </button>
                           
                          </div>
                        </div>
      	                @php
      	                $ch = 0;
      	                @endphp
                        <!-- /.box-header -->
                        <div class="box-body">
                          
                          <div class="table-responsive">
                          	<a href="{{route('exam_setup.addQuestionSelection',$value_psd->examination_configuration_details_id)}}"><button class="btn btn-info btn-sm pull-right" >Add Question</button></a>

                              <table id="" class="table table-bordered table-striped table-responsive display nowrap">

                                <thead>
                                  <tr>
                                    <th>#</th>
                                    <th>{{ __('adminstaticword.question') }}</th>
                                    <th>{{ __('adminstaticword.Weightage') }}</th>
                                   
                                    <th>{{ __('adminstaticword.Action') }}</th>
                                  </tr>
                                </thead>

                                <tbody>
                                  <?php $i=0;?>
                                  @foreach($group_question[$value_psd->examination_configuration_details_id] as $top_map)

                                  <tr>
                                  <?php $i++;?>
                                  <td><?php echo $i;?></td>
                                  <td>{!! strip_tags($top_map->question_txt) !!}</td>

                                  <td>{{$top_map->weightage}}</td>
                                 

                                  
                                  <td>

                                 
                                  <form  method="post" action="{{route('exam_setup.removeExamQuestion',$top_map->examination_question_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                                  {{ csrf_field() }}

                                  <button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm('Delete This Question..?')" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                                  </form>
                                  </td> 

                                  </tr>
                                         
                                  @endforeach
                                        
                                </tbody>
                              </table>
                          </div>
                        </div>
                      </div>

                      @endforeach

                  
                      <!-- end over view !-->





										</div>
									</div>
								
							</div>
						</div>
					</div>
				</div>

        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <form id="exam_configuration_form" method="post" action="{{ route('exam_setup.assignQuestionSelection',$per_info->examination_id) }}">
              {{csrf_field()}}
              <input type="hidden" name="examination_id" value="{{$per_info->examination_id}}">

                <button type="submit" name="submit" value="submit" class="btn btn-success"><i class="fa fa-info-circle"></i> Generate Exam</button>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')


@endsection  
