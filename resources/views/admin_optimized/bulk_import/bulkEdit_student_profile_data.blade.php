@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.index') }}">Bulk Action</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.showimportdata',[$breadcrumbs->module_name,$breadcrumbs->bulk_import_header_id]) }}">{{$parent_title}}</a>
</li>
@endsection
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
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>  
        </div>
        @endif
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
          @endif


          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Class Roll No</label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Class Roll No" name="c1"  maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Name</label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Name" name="c2"  maxlength="32" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Enrollment No</label>
                <input type="text" id="c3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Enrollment No" name="c3"  maxlength="32" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Rank</label>
                <input type="text" id="c4" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Rank" name="c4"  maxlength="32" @if(!empty($row->c4)) value="{{$row->c4}}" @else value="{{old('c4')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Entrance Exam</label>
                <input type="text" id="c5" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Entrance Exam" name="c5"  maxlength="32" @if(!empty($row->c5)) value="{{$row->c5}}" @else value="{{old('c5')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Registration No</label>
                <input type="text" id="c6" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Registration No" name="c6"  maxlength="32" @if(!empty($row->c6)) value="{{$row->c6}}" @else value="{{old('c6')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">University Roll</label>
                <input type="text" id="c7" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} University Roll" name="c7"  maxlength="32" @if(!empty($row->c7)) value="{{$row->c7}}" @else value="{{old('c7')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Lateral Entry</label>
                <input type="text" id="c8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Lateral Entry" name="c8"  maxlength="32" @if(!empty($row->c8)) value="{{$row->c8}}" @else value="{{old('c8')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Caste Name</label>
                <input type="text" id="c9" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Caste Name" name="c9"  maxlength="32" @if(!empty($row->c9)) value="{{$row->c9}}" @else value="{{old('c9')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">PWD</label>
                <input type="text" id="c10" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} PWD" name="c10"  maxlength="32" @if(!empty($row->c10)) value="{{$row->c10}}" @else value="{{old('c10')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Course Name</label>
                <input type="text" id="c11" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Course Name" name="c11"  maxlength="32" @if(!empty($row->c11)) value="{{$row->c11}}" @else value="{{old('c11')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Core Subject Name</label>
                <input type="text" id="c12" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Core Subject Name" name="c12"  maxlength="32" @if(!empty($row->c12)) value="{{$row->c12}}" @else value="{{old('c12')}}" @endif />
              </div>
            </div>         
          </div>



          
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scripts')
<script>
</script>
@endsection