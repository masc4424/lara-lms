@extends(view_admin.'/layouts.master')
@section('parent_url', route('exam_setup'))
@section('parent_title', __('adminstaticword.Examination').' '. __('adminstaticword.Center'))
@section('title', __('adminstaticword.question_selection'))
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
      <h5 class="card-header">{{$per_info->name}}</h5>
    </div>
  </div>
</div>

<div id="wizard-validation" class="bs-stepper linear">
  <div class="bs-stepper-header">
    <div class="step" data-target="#account-details-validation">
      <a href="{{ route('exam_setup.edit',$per_info->examination_id) }}" class="step-trigger" aria-selected="true">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label mt-1">
          <span class="bs-stepper-title">{{ __('adminstaticword.exam_configuration') }}</span>
          <span class="bs-stepper-subtitle">Setup Exam Settings</span>
        </span>
      </a>
    </div>
    <div class="line">
      <i class="ti ti-chevron-right"></i>
    </div>
    <div class="step active" data-target="#personal-info-validation">
      <button type="button" class="step-trigger" aria-selected="false">
        <span class="bs-stepper-circle">2</span>
        <span class="bs-stepper-label">
          <span class="bs-stepper-title">{{ __('adminstaticword.question_selection') }}</span>
          <span class="bs-stepper-subtitle">Add Questions to exam paper</span>
        </span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content">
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
              <a href="{{route('exam_setup.addQuestionSelection',$value_psd->examination_configuration_details_id)}}"><button class="btn btn-info btn-sm float-end" >Add Question</button></a>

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
  <div class="col-12">
    <form id="exam_configuration_form" method="post" action="{{ route('exam_setup.assignQuestionSelection',$per_info->examination_id) }}">
    {{csrf_field()}}
    <input type="hidden" name="examination_id" value="{{$per_info->examination_id}}">
    <button class="btn btn-primary mt-3 waves-effect waves-light float-end" name="submit" value="submit" data-bs-toggle="modal" data-bs-target="#pricingModal">
      Generate Exam
    </button>
    </form>
  </div>
</div>
@endsection 
