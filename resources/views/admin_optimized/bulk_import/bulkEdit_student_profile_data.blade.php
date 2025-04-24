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

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Perm PS</label>
                <input type="text" id="c37" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Perm PS" name="c37"  maxlength="32" @if(!empty($row->c37)) value="{{$row->c37}}" @else value="{{old('c37')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Perm PO</label>
                <input type="text" id="c38" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Perm PO" name="c38"  maxlength="32" @if(!empty($row->c38)) value="{{$row->c38}}" @else value="{{old('c38')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Perm Pincode</label>
                <input type="text" id="c39" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Perm Pincode" name="c39"  maxlength="32" @if(!empty($row->c39)) value="{{$row->c39}}" @else value="{{old('c39')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mail As Permanent</label>
                <input type="text" id="c40" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mail As Permanent" name="c40"  maxlength="32" @if(!empty($row->c40)) value="{{$row->c40}}" @else value="{{old('c40')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mail Address</label>
                <input type="text" id="c41" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mail Address" name="c41"  maxlength="32" @if(!empty($row->c41)) value="{{$row->c41}}" @else value="{{old('c41')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mail Country Name</label>
                <input type="text" id="c42" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mail Country Name" name="c42"  maxlength="32" @if(!empty($row->c42)) value="{{$row->c42}}" @else value="{{old('c42')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mail State</label>
                <input type="text" id="c43" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mail State" name="c43"  maxlength="32" @if(!empty($row->c43)) value="{{$row->c43}}" @else value="{{old('c43')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mail District</label>
                <input type="text" id="c44" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mail District" name="c44"  maxlength="32" @if(!empty($row->c44)) value="{{$row->c44}}" @else value="{{old('c44')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mail PO</label>
                <input type="text" id="c45" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mail PO" name="c45"  maxlength="32" @if(!empty($row->c45)) value="{{$row->c45}}" @else value="{{old('c45')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mail PS</label>
                <input type="text" id="c46" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mail PS" name="c46"  maxlength="32" @if(!empty($row->c46)) value="{{$row->c46}}" @else value="{{old('c46')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Mail Pincode</label>
                <input type="text" id="c47" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Mail Pincode" name="c47"  maxlength="32" @if(!empty($row->c47)) value="{{$row->c47}}" @else value="{{old('c47')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Break In Studies</label>
                <input type="text" id="c48" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Break In Studies" name="c48"  maxlength="32" @if(!empty($row->c48)) value="{{$row->c48}}" @else value="{{old('c48')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Break In Studies Reason</label>
                <input type="text" id="c49" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Break In Studies Reason" name="c49"  maxlength="32" @if(!empty($row->c49)) value="{{$row->c49}}" @else value="{{old('c49')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Makaut Registered</label>
                <input type="text" id="c50" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Makaut Registered" name="c50"  maxlength="32" @if(!empty($row->c50)) value="{{$row->c50}}" @else value="{{old('c50')}}" @endif />
              </div>
            </div>         
          </div>


          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Registratio No</label>
                <input type="text" id="c51" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Registratio No" name="c51"  maxlength="32" @if(!empty($row->c51)) value="{{$row->c51}}" @else value="{{old('c51')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Other University Name</label>
                <input type="text" id="c52" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Other University Name" name="c52"  maxlength="32" @if(!empty($row->c52)) value="{{$row->c52}}" @else value="{{old('c52')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Course Type</label>
                <input type="text" id="c53" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Course Type" name="c53"  maxlength="32" @if(!empty($row->c53)) value="{{$row->c53}}" @else value="{{old('c53')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Allotted Branch</label>
                <input type="text" id="c54" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Allotted Branch" name="c54"  maxlength="32" @if(!empty($row->c54)) value="{{$row->c54}}" @else value="{{old('c54')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Allotted Category</label>
                <input type="text" id="c55" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Allotted Category" name="c55"  maxlength="32" @if(!empty($row->c55)) value="{{$row->c55}}" @else value="{{old('c55')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Is Approved</label>
                <input type="text" id="c56" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Is Approved" name="c56"  maxlength="32" @if(!empty($row->c56)) value="{{$row->c56}}" @else value="{{old('c56')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Is Form Submitted</label>
                <input type="text" id="c57" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Is Form Submitted" name="c57"  maxlength="32" @if(!empty($row->c57)) value="{{$row->c57}}" @else value="{{old('c57')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">HS Regn No</label>
                <input type="text" id="c58" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} HS Regn No" name="c58"  maxlength="32" @if(!empty($row->c58)) value="{{$row->c58}}" @else value="{{old('c58')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Application ID 1</label>
                <input type="text" id="c59" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Application ID 1" name="c59"  maxlength="32" @if(!empty($row->c59)) value="{{$row->c59}}" @else value="{{old('c59')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Total Marks UG</label>
                <input type="text" id="c60" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Total Marks UG" name="c60"  maxlength="32" @if(!empty($row->c60)) value="{{$row->c60}}" @else value="{{old('c60')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Total Marks Class 10</label>
                <input type="text" id="c61" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Total Marks Class 10" name="c61"  maxlength="32" @if(!empty($row->c61)) value="{{$row->c61}}" @else value="{{old('c61')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Total Marks Class 12</label>
                <input type="text" id="c62" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Total Marks UG" name="c62"  maxlength="32" @if(!empty($row->c62)) value="{{$row->c62}}" @else value="{{old('c62')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Total Marks Diploma</label>
                <input type="text" id="c63" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Total Marks Diploma" name="c63"  maxlength="32" @if(!empty($row->c63)) value="{{$row->c63}}" @else value="{{old('c63')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Marks Obtained UG</label>
                <input type="text" id="c64" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Marks Obtained UG" name="c64"  maxlength="32" @if(!empty($row->c64)) value="{{$row->c64}}" @else value="{{old('c64')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Marks Obtained Class 10</label>
                <input type="text" id="c65" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Marks Obtained Class 10" name="c65"  maxlength="32" @if(!empty($row->c65)) value="{{$row->c65}}" @else value="{{old('c65')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Marks Obtained Class 12</label>
                <input type="text" id="c66" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Marks Obtained Class 12" name="c66"  maxlength="32" @if(!empty($row->c66)) value="{{$row->c66}}" @else value="{{old('c66')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Marks Obtained Diploma</label>
                <input type="text" id="c67" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Marks Obtained Diploma" name="c67"  maxlength="32" @if(!empty($row->c67)) value="{{$row->c67}}" @else value="{{old('c67')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Percentage UG</label>
                <input type="text" id="c68" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Percentage UG" name="c68"  maxlength="32" @if(!empty($row->c68)) value="{{$row->c68}}" @else value="{{old('c68')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Percentage Class 10</label>
                <input type="text" id="c69" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Percentage Class 10" name="c69"  maxlength="32" @if(!empty($row->c69)) value="{{$row->c69}}" @else value="{{old('c69')}}" @endif />
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Percentage Class 12</label>
                <input type="text" id="c70" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Percentage Class 12" name="c70"  maxlength="32" @if(!empty($row->c70)) value="{{$row->c70}}" @else value="{{old('c70')}}" @endif />
              </div>
            </div>         
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Percentage Diploma</label>
                <input type="text" id="c71" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Percentage Diploma" name="c71"  maxlength="32" @if(!empty($row->c71)) value="{{$row->c71}}" @else value="{{old('c71')}}" @endif />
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