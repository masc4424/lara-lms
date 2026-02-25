@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Admit') . ' ' . __('adminstaticword.Card'))
@section('body')

@php $viewFile = "front.admit_card.{$client_code}_admit_card"; @endphp

<div class="container-fluid bg-white p-3 p-md-4">
  @include($viewFile, [$student_info,$client_details])
</div>

<div class="layout-demo-info">
 <button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
    {{__('adminstaticword.Print')}} {{__('adminstaticword.Admit')}} {{__('adminstaticword.Card')}}
  </button>
</div>
@endsection