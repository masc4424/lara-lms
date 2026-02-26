@extends(view_admin.'/layouts.master')
@section('body')
@section("title","Edit Language")

@if ($errors->any())
<div class="alert alert-danger">
  <ul class="mb-0">
    @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

<section class="content">
  @include('admin.message')

	<div class="row">
    <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">     
        <h5 class="card-header">{{ __('adminstaticword.Edit') }}&nbsp;{{ __('adminstaticword.Language') }}</h5>
      </div>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-12">

      <div class="card shadow-sm">

        <div class="card-body">
          <form id="demo-form2" method="post" action="{{ route('languages.update', $language->id) }}" data-parsley-validate enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('PUT') }}

            <div class="row mb-3">
              <div class="col-md-5">
                <label for="local" class="form-label">{{ __('adminstaticword.Local') }}:<sup class="text-danger">*</sup></label>
                <input class="form-control" type="text" name="local" value="{{ $language->local }}" placeholder="Please enter language local name" required>
              </div>
              <div class="col-md-5">
                <label for="name" class="form-label">{{ __('adminstaticword.Name') }}:<sup class="text-danger">*</sup></label>
                <input type="text" class="form-control" name="name" value="{{ $language->name }}" placeholder="Please enter language name eg: English" required>
              </div>
              <div class="col-md-2 d-flex align-items-center">
                <div>
                  <label for="logo_chk" class="form-label">{{ __('adminstaticword.SetDefault') }}</label>
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="def" id="logo_chk" {{ $language->def == 1 ? "checked" : "" }}>
                  </div>
                </div>
              </div>
            </div>

            <div class="text-end">
              <button type="submit" class="btn btn-primary">{{ __('adminstaticword.Save') }}</button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection
