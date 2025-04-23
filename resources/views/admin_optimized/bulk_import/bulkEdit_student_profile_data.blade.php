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

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Semester</label>
                <input type="text" id="c13" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Semester" name="c13"  maxlength="32" @if(!empty($row->c13)) value="{{$row->c13}}" @else value="{{old('c13')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mobile</label>
                <input type="text" id="c14" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mobile" name="c14"  maxlength="32" @if(!empty($row->c14)) value="{{$row->c14}}" @else value="{{old('c14')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Email</label>
                <input type="text" id="c15" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Email" name="c15"  maxlength="32" @if(!empty($row->c15)) value="{{$row->c15}}" @else value="{{old('c15')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Class Roll Year</label>
                <input type="text" id="c16" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Class Roll Year" name="c16"  maxlength="32" @if(!empty($row->c16)) value="{{$row->c16}}" @else value="{{old('c16')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">DOB</label>
                <input type="text" id="c17" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} DOB" name="c17"  maxlength="32" @if(!empty($row->c17)) value="{{$row->c17}}" @else value="{{old('c17')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Fathers Name</label>
                <input type="text" id="c18" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Fathers Name" name="c18"  maxlength="32" @if(!empty($row->c18)) value="{{$row->c18}}" @else value="{{old('c18')}}" @endif />
              </div>
            </div>         
          </div>


          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Fathers Occupation</label>
                <input type="text" id="c19" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Fathers Occupation" name="c19"  maxlength="32" @if(!empty($row->c19)) value="{{$row->c19}}" @else value="{{old('c19')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mothers Name</label>
                <input type="text" id="c20" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mothers Name" name="c20"  maxlength="32" @if(!empty($row->c20)) value="{{$row->c20}}" @else value="{{old('c20')}}" @endif />
              </div>
            </div>         
          </div>

           <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mothers Occupation</label>
                <input type="text" id="c21" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mothers Occupation" name="c21"  maxlength="32" @if(!empty($row->c21)) value="{{$row->c21}}" @else value="{{old('c21')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Parents Name</label>
                <input type="text" id="c22" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Parents Name" name="c22"  maxlength="32" @if(!empty($row->c22)) value="{{$row->c22}}" @else value="{{old('c22')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Parents Mobile</label>
                <input type="text" id="c23" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Parents Mobile" name="c23"  maxlength="32" @if(!empty($row->c23)) value="{{$row->c23}}" @else value="{{old('c23')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Parents Email</label>
                <input type="text" id="c24" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Parents Email" name="c24"  maxlength="32" @if(!empty($row->c24)) value="{{$row->c24}}" @else value="{{old('c24')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Family Income</label>
                <input type="text" id="c25" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Family Income" name="c25"  maxlength="32" @if(!empty($row->c25)) value="{{$row->c25}}" @else value="{{old('c25')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Gender</label>
                <input type="text" id="c26" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Gender" name="c26"  maxlength="32" @if(!empty($row->c26)) value="{{$row->c26}}" @else value="{{old('c26')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Gender Name</label>
                <input type="text" id="c27" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Gender Name" name="c27"  maxlength="32" @if(!empty($row->c27)) value="{{$row->c27}}" @else value="{{old('c27')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Nationality Name</label>
                <input type="text" id="c28" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Nationality Name" name="c28"  maxlength="32" @if(!empty($row->c28)) value="{{$row->c28}}" @else value="{{old('c28')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Aadhar Card No</label>
                <input type="text" id="c29" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Aadhar Card No" name="c29"  maxlength="32" @if(!empty($row->c29)) value="{{$row->c29}}" @else value="{{old('c29')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Religion Name</label>
                <input type="text" id="c30" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Religion Name" name="c30"  maxlength="32" @if(!empty($row->c30)) value="{{$row->c30}}" @else value="{{old('c30')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Blood Group</label>
                <input type="text" id="c31" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Blood Group" name="c31"  maxlength="32" @if(!empty($row->c31)) value="{{$row->c31}}" @else value="{{old('c31')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Domicle State Name</label>
                <input type="text" id="c32" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Domicle State Name" name="c32"  maxlength="32" @if(!empty($row->c32)) value="{{$row->c32}}" @else value="{{old('c32')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Perm Address</label>
                <input type="text" id="c33" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Perm Address" name="c33"  maxlength="32" @if(!empty($row->c33)) value="{{$row->c33}}" @else value="{{old('c33')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Perm Country Name</label>
                <input type="text" id="c34" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Perm Country Name" name="c34"  maxlength="32" @if(!empty($row->c34)) value="{{$row->c34}}" @else value="{{old('c34')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Perm State</label>
                <input type="text" id="c35" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Perm State" name="c35"  maxlength="32" @if(!empty($row->c35)) value="{{$row->c35}}" @else value="{{old('c35')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Perm District</label>
                <input type="text" id="c36" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Perm District" name="c36"  maxlength="32" @if(!empty($row->c36)) value="{{$row->c36}}" @else value="{{old('c36')}}" @endif />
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