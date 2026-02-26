@extends(view_admin.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Setup</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('master_setup.index')}}">Master Setup</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ $route_list }}">FAQs</a>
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
      <h5 class="card-header">{{ $faq_details->name }}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">

      <div class="card mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body responsive-img">
          <div class="col-12">
            <h4 class="mt-0 mb-4">
              {!! $faq_details->question !!}
            </h4>


            {!! $faq_details->answer !!}

          </div>


        </div>
      </div>


  </div>
</div>

@endsection

