@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print'))
@section('body')

@section('stylesheets')
<style>
.layout-demo-placeholder-new {
    width: 100% !important;
}
.table > :not(caption) > * > * {
    padding: 0.10rem 0.25rem !important;
    }
.container-p-y:not([class^=pt-]):not([class*=" pt-"]) {
    padding-top: 0.1rem !important;
}
td.text-right.user-profile-info {
    text-align: right;
}
.header-logo-section .table > :not(caption) > * > * {
    border-bottom-width: 0px !important;
}
</style>
@endsection
@php
$client_info = App\ClientModel::getPerInfo();
@endphp

<div class="layout-demo-placeholder-new" id="print_div">
  <div class="pe-4">
    <div class="row">
      <div class="col-md-6">
        <strong>Sl. No. : 1234</strong> 
      </div>
      <div class="col-md-6 text-end">
      </div>
    </div>
    <div class=" row light-style">
      <div class="col-md-2 text-center">          
      </div>
      <div class="col-md-8">
        <div class="app-academy-md-1 d-flex  flex-column ">
          <div class="flex-grow-1">
            <div class="">
              <div class="user-profile-info text-center">
                @if($client_info->details) {!! $client_info->details !!} @endif
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-2"></div>
    </div>
    <div class="row">
      <div class="col-md-12 mt-1 header-logo-section">
        <table class="table" border="0" cellpadding="0" cellspacing="0">
          <tbody>
            <tr>
              <td style="width:30%;"></td>
              <td class="text-center">
                <div class=" text-center">
                  <div class="flex-shrink-0 mb-2 mx-sm-0 mx-auto ">
                    <img src="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" class="w-px-100" alt="Bulb in hand" data-app-light-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" data-app-dark-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" style="border-radius: 38%;">
                  </div>
                </div>
              </td>
              <td  style="width:30%;" class="text-right user-profile-info">
                <img src="{{ asset('images/default/user.jpg') }}" class="w-px-100 text-right" alt="Bulb in hand" data-app-light-img="{{ asset('images/default/user.jpg') }}" data-app-dark-img="{{ asset('images/default/user.jpg') }}" style="border: 1px solid #00000036;">
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class=" row light-style">
      <div class="col-md-2 text-center">          
      </div>
      <div class="col-md-8">
        <div class="app-academy-md-1 d-flex  flex-column ">
          <div class="flex-grow-1">
            <div class="">
              <div class="user-profile-info text-center">
                <div>
                  <span class="text-center"><strong>INTERMEDIATE</strong></span>
                </div>
                <div>
                  <span class="text-center"><strong>PASS CERTIFICATE CUM MEMORANDUM OF MARKS</strong></span>
                </div>
              </div>    
            </div>
          </div>  
        </div>
      </div>
    </div>
    <div class=" row light-style">
      <div class="col-md-12 pl-4">
        <p class="mb-1">
          <span>This is to certify that : </span> <span><strong>Nelakshi Biswas</strong></span>
        </p>
        <p class="mb-1">
          <span>Father Name : </span> <span><strong>Anil Biswas</strong></span>
        </p>
        <p class="mb-1">
          <span>Registered No. : </span> <span><strong>STU-4425</strong></span>
        </p>
        <p class="mb-1">
          <span class="ml-5 gap-1">has appeared at the Intermediate Public Examination held in <strong>MARCH-2024</strong> and passed <strong>in A GRADE</strong> with <strong>ENGLISH</strong> as the Medium of Instruction.</span>
        </p>
      </div>

    </div> 
    <div class="row mt-3">
      <div class="col-md-12">
        The subjects in which <strong>he</strong> was examined and the marks awarded are as follows :   
      </div>
    </div>
    <div class="row">
      <div class="col-md-12 mt-1">
        <table class="table table-bordered" border="0" cellpadding="0" cellspacing="0">
          <tbody>
            <tr>
              <td rowspan="2" colspan="2" align="center" valign="center" width="60%"><b>Subject</b></td>
              <td class="text-center" colspan="2"><b>I Year</b></td>
              <td class="text-center" colspan="2"><b>II Year</b></td>
            </tr>

            <tr>
              <td class="text-center">Maximum <br />Marks</td>
              <td class="text-center">Maximum <br />Secured</td>
              <td class="text-center">Maximum <br />Marks</td>
              <td class="text-center">Maximum <br />Secured</td>
            </tr>

            <tr>
              <td>Part - 1 :</td>
              <td><strong>ENGLISH</strong></td>
              <td class="text-center">100</td>
              <td class="text-center">075</td>
              <td class="text-center">100</td>
              <td class="text-center">080</td>
            </tr>

            <tr>
              <td>Part - 2 :</td>
              <td><strong>SANSKRIT</strong></td>
              <td class="text-center">100</td>
              <td class="text-center">086</td>
              <td class="text-center">100</td>
              <td class="text-center">091</td>
            </tr>

            <tr>
              <td colspan="6">Part - 3 :<br />Optional Subjects</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>MATHEMATICS - A</strong></td>
              <td class="text-center">075</td>
              <td class="text-center">071</td>
              <td class="text-center">075</td>
              <td class="text-center">068</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>MATHEMATICS - B</strong></td>
              <td class="text-center">075</td>
              <td class="text-center">056</td>
              <td class="text-center">075</td>
              <td class="text-center">063</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>PHYSICS</strong></td>
              <td class="text-center">060</td>
              <td class="text-center">048</td>
              <td class="text-center">060</td>
              <td class="text-center">034</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>CHEMISTRY</strong></td>
              <td class="text-center">060</td>
              <td class="text-center">049</td>
              <td class="text-center">060</td>
              <td class="text-center">039</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>PHYSICS PRACTICAL</strong></td>
              <td></td>
              <td></td>
              <td class="text-center">030</td>
              <td class="text-center">030</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>CHEMISTRY PRACTICAL</strong></td>
              <td></td>
              <td></td>
              <td class="text-center">030</td>
              <td class="text-center">030</td>
            </tr>

            <tr>
              <td>&nbsp;</td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
            </tr>

            <tr>
              <td></td>
              <td><strong>ENVIRONMENTAL EDUCATION</strong></td>
              <td class="text-center"><strong>Q</strong>&nbsp;<strong>U</strong></td>
              <td class="text-center"><strong>A</strong>&nbsp;<strong>L</strong>&nbsp;<strong>I</strong></td>
              <td class="text-center"><strong>F</strong>&nbsp;<strong>I</strong></td>
              <td class="text-center"><strong>E</strong>&nbsp;<strong>D</strong></td>
            </tr>

            <tr>
              <td><strong>Total Marks</strong><br />In Figures</td>
              <td colspan="5"><strong>820</strong></td>                
            </tr>

            <tr>
              <td>In words</td>
              <td colspan="5" class="text-left"><strong>*EIGHT**TWO***ZERO*</strong></td>
            </tr>

            <tr>
              <td>Date</td>
              <td class="text-center"><strong>28-04-2024</strong></td>
              <td colspan="4"></td>
            </tr>

                                          
          </tbody>
        </table>
      </div>
    </div>
    <div class="row mt-3">
      <div class="col-md-12 header-logo-section">
          <table class="table" border="0" cellpadding="0" cellspacing="0">
            <tbody>
              <tr>
                <td style="height:60px;">&nbsp;</td>
                <td></td>
              </tr>
              <tr>
                <td>Signature of the Principal and College Seal</td>
                <td style="text-align:right;">Controller of Examinations</td>
              </tr>
            </tbody>
          </table>
      </div>
    </div>
  </div>
  <div style="page-break-before:always">&nbsp;</div>          
</div>

<div class="layout-demo-placeholder-new" id="print_div">
  <div class="pe-4">
    <div class="row">
      <div class="col-md-6">
        <strong>Sl. No. : 1234</strong> 
      </div>
      <div class="col-md-6 text-end">
      </div>
    </div>
    <div class=" row light-style">
      <div class="col-md-2 text-center">          
      </div>
      <div class="col-md-8">
        <div class="app-academy-md-1 d-flex  flex-column ">
          <div class="flex-grow-1">
            <div class="">
              <div class="user-profile-info text-center">
                @if($client_info->details) {!! $client_info->details !!} @endif
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-2"></div>
    </div>
    <div class="row">
      <div class="col-md-12 mt-1 header-logo-section">
        <table class="table" border="0" cellpadding="0" cellspacing="0">
          <tbody>
            <tr>
              <td style="width:30%;"></td>
              <td class="text-center">
                <div class=" text-center">
                  <div class="flex-shrink-0 mb-2 mx-sm-0 mx-auto ">
                    <img src="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" class="w-px-100" alt="Bulb in hand" data-app-light-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" data-app-dark-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" style="border-radius: 38%;">
                  </div>
                </div>
              </td>
              <td  style="width:30%;" class="text-right user-profile-info">
                <img src="{{ asset('images/default/user.jpg') }}" class="w-px-100 text-right" alt="Bulb in hand" data-app-light-img="{{ asset('images/default/user.jpg') }}" data-app-dark-img="{{ asset('images/default/user.jpg') }}" style="border: 1px solid #00000036;">
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class=" row light-style">
      <div class="col-md-2 text-center">          
      </div>
      <div class="col-md-8">
        <div class="app-academy-md-1 d-flex  flex-column ">
          <div class="flex-grow-1">
            <div class="">
              <div class="user-profile-info text-center">
                <div>
                  <span class="text-center"><strong>INTERMEDIATE</strong></span>
                </div>
                <div>
                  <span class="text-center"><strong>PASS CERTIFICATE CUM MEMORANDUM OF MARKS</strong></span>
                </div>
              </div>    
            </div>
          </div>  
        </div>
      </div>
    </div>
    <div class=" row light-style">
      <div class="col-md-12 pl-4">
        <p class="mb-1">
          <span>This is to certify that : </span> <span><strong>Nelakshi Biswas</strong></span>
        </p>
        <p class="mb-1">
          <span>Father Name : </span> <span><strong>Anil Biswas</strong></span>
        </p>
        <p class="mb-1">
          <span>Registered No. : </span> <span><strong>STU-4425</strong></span>
        </p>
        <p class="mb-1">
          <span class="ml-5 gap-1">has appeared at the Intermediate Public Examination held in <strong>MARCH-2024</strong> and passed <strong>in A GRADE</strong> with <strong>ENGLISH</strong> as the Medium of Instruction.</span>
        </p>
      </div>

    </div> 
    <div class="row mt-3">
      <div class="col-md-12">
        The subjects in which <strong>he</strong> was examined and the marks awarded are as follows :   
      </div>
    </div>
    <div class="row">
      <div class="col-md-12 mt-1">
        <table class="table table-bordered" border="0" cellpadding="0" cellspacing="0">
          <tbody>
            <tr>
              <td rowspan="2" colspan="2" align="center" valign="center" width="60%"><b>Subject</b></td>
              <td class="text-center" colspan="2"><b>I Year</b></td>
              <td class="text-center" colspan="2"><b>II Year</b></td>
            </tr>

            <tr>
              <td class="text-center">Maximum <br />Marks</td>
              <td class="text-center">Maximum <br />Secured</td>
              <td class="text-center">Maximum <br />Marks</td>
              <td class="text-center">Maximum <br />Secured</td>
            </tr>

            <tr>
              <td>Part - 1 :</td>
              <td><strong>ENGLISH</strong></td>
              <td class="text-center">100</td>
              <td class="text-center">075</td>
              <td class="text-center">100</td>
              <td class="text-center">080</td>
            </tr>

            <tr>
              <td>Part - 2 :</td>
              <td><strong>SANSKRIT</strong></td>
              <td class="text-center">100</td>
              <td class="text-center">086</td>
              <td class="text-center">100</td>
              <td class="text-center">091</td>
            </tr>

            <tr>
              <td colspan="6">Part - 3 :<br />Optional Subjects</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>MATHEMATICS - A</strong></td>
              <td class="text-center">075</td>
              <td class="text-center">071</td>
              <td class="text-center">075</td>
              <td class="text-center">068</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>MATHEMATICS - B</strong></td>
              <td class="text-center">075</td>
              <td class="text-center">056</td>
              <td class="text-center">075</td>
              <td class="text-center">063</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>PHYSICS</strong></td>
              <td class="text-center">060</td>
              <td class="text-center">048</td>
              <td class="text-center">060</td>
              <td class="text-center">034</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>CHEMISTRY</strong></td>
              <td class="text-center">060</td>
              <td class="text-center">049</td>
              <td class="text-center">060</td>
              <td class="text-center">039</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>PHYSICS PRACTICAL</strong></td>
              <td></td>
              <td></td>
              <td class="text-center">030</td>
              <td class="text-center">030</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>CHEMISTRY PRACTICAL</strong></td>
              <td></td>
              <td></td>
              <td class="text-center">030</td>
              <td class="text-center">030</td>
            </tr>

            <tr>
              <td>&nbsp;</td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
            </tr>

            <tr>
              <td></td>
              <td><strong>ENVIRONMENTAL EDUCATION</strong></td>
              <td class="text-center"><strong>Q</strong>&nbsp;<strong>U</strong></td>
              <td class="text-center"><strong>A</strong>&nbsp;<strong>L</strong>&nbsp;<strong>I</strong></td>
              <td class="text-center"><strong>F</strong>&nbsp;<strong>I</strong></td>
              <td class="text-center"><strong>E</strong>&nbsp;<strong>D</strong></td>
            </tr>

            <tr>
              <td><strong>Total Marks</strong><br />In Figures</td>
              <td colspan="5"><strong>820</strong></td>                
            </tr>

            <tr>
              <td>In words</td>
              <td colspan="5" class="text-left"><strong>*EIGHT**TWO***ZERO*</strong></td>
            </tr>

            <tr>
              <td>Date</td>
              <td class="text-center"><strong>28-04-2024</strong></td>
              <td colspan="4"></td>
            </tr>

                                          
          </tbody>
        </table>
      </div>
    </div>
    <div class="row mt-3">
      <div class="col-md-12 header-logo-section">
          <table class="table" border="0" cellpadding="0" cellspacing="0">
            <tbody>
              <tr>
                <td style="height:60px;">&nbsp;</td>
                <td></td>
              </tr>
              <tr>
                <td>Signature of the Principal and College Seal</td>
                <td style="text-align:right;">Controller of Examinations</td>
              </tr>
            </tbody>
          </table>
      </div>
    </div>
  </div>
  <div style="page-break-before:always">&nbsp;</div>          
</div>

<div class="layout-demo-placeholder-new" id="print_div">
  <div class="pe-4">
    <div class="row">
      <div class="col-md-6">
        <strong>Sl. No. : 1234</strong> 
      </div>
      <div class="col-md-6 text-end">
      </div>
    </div>
    <div class=" row light-style">
      <div class="col-md-2 text-center">          
      </div>
      <div class="col-md-8">
        <div class="app-academy-md-1 d-flex  flex-column ">
          <div class="flex-grow-1">
            <div class="">
              <div class="user-profile-info text-center">
                @if($client_info->details) {!! $client_info->details !!} @endif
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-2"></div>
    </div>
    <div class="row">
      <div class="col-md-12 mt-1 header-logo-section">
        <table class="table" border="0" cellpadding="0" cellspacing="0">
          <tbody>
            <tr>
              <td style="width:30%;"></td>
              <td class="text-center">
                <div class=" text-center">
                  <div class="flex-shrink-0 mb-2 mx-sm-0 mx-auto ">
                    <img src="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" class="w-px-100" alt="Bulb in hand" data-app-light-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" data-app-dark-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" style="border-radius: 38%;">
                  </div>
                </div>
              </td>
              <td  style="width:30%;" class="text-right user-profile-info">
                <img src="{{ asset('images/default/user.jpg') }}" class="w-px-100 text-right" alt="Bulb in hand" data-app-light-img="{{ asset('images/default/user.jpg') }}" data-app-dark-img="{{ asset('images/default/user.jpg') }}" style="border: 1px solid #00000036;">
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class=" row light-style">
      <div class="col-md-2 text-center">          
      </div>
      <div class="col-md-8">
        <div class="app-academy-md-1 d-flex  flex-column ">
          <div class="flex-grow-1">
            <div class="">
              <div class="user-profile-info text-center">
                <div>
                  <span class="text-center"><strong>INTERMEDIATE</strong></span>
                </div>
                <div>
                  <span class="text-center"><strong>PASS CERTIFICATE CUM MEMORANDUM OF MARKS</strong></span>
                </div>
              </div>    
            </div>
          </div>  
        </div>
      </div>
    </div>
    <div class=" row light-style">
      <div class="col-md-12 pl-4">
        <p class="mb-1">
          <span>This is to certify that : </span> <span><strong>Nelakshi Biswas</strong></span>
        </p>
        <p class="mb-1">
          <span>Father Name : </span> <span><strong>Anil Biswas</strong></span>
        </p>
        <p class="mb-1">
          <span>Registered No. : </span> <span><strong>STU-4425</strong></span>
        </p>
        <p class="mb-1">
          <span class="ml-5 gap-1">has appeared at the Intermediate Public Examination held in <strong>MARCH-2024</strong> and passed <strong>in A GRADE</strong> with <strong>ENGLISH</strong> as the Medium of Instruction.</span>
        </p>
      </div>

    </div> 
    <div class="row mt-3">
      <div class="col-md-12">
        The subjects in which <strong>he</strong> was examined and the marks awarded are as follows :   
      </div>
    </div>
    <div class="row">
      <div class="col-md-12 mt-1">
        <table class="table table-bordered" border="0" cellpadding="0" cellspacing="0">
          <tbody>
            <tr>
              <td rowspan="2" colspan="2" align="center" valign="center" width="60%"><b>Subject</b></td>
              <td class="text-center" colspan="2"><b>I Year</b></td>
              <td class="text-center" colspan="2"><b>II Year</b></td>
            </tr>

            <tr>
              <td class="text-center">Maximum <br />Marks</td>
              <td class="text-center">Maximum <br />Secured</td>
              <td class="text-center">Maximum <br />Marks</td>
              <td class="text-center">Maximum <br />Secured</td>
            </tr>

            <tr>
              <td>Part - 1 :</td>
              <td><strong>ENGLISH</strong></td>
              <td class="text-center">100</td>
              <td class="text-center">075</td>
              <td class="text-center">100</td>
              <td class="text-center">080</td>
            </tr>

            <tr>
              <td>Part - 2 :</td>
              <td><strong>SANSKRIT</strong></td>
              <td class="text-center">100</td>
              <td class="text-center">086</td>
              <td class="text-center">100</td>
              <td class="text-center">091</td>
            </tr>

            <tr>
              <td colspan="6">Part - 3 :<br />Optional Subjects</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>MATHEMATICS - A</strong></td>
              <td class="text-center">075</td>
              <td class="text-center">071</td>
              <td class="text-center">075</td>
              <td class="text-center">068</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>MATHEMATICS - B</strong></td>
              <td class="text-center">075</td>
              <td class="text-center">056</td>
              <td class="text-center">075</td>
              <td class="text-center">063</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>PHYSICS</strong></td>
              <td class="text-center">060</td>
              <td class="text-center">048</td>
              <td class="text-center">060</td>
              <td class="text-center">034</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>CHEMISTRY</strong></td>
              <td class="text-center">060</td>
              <td class="text-center">049</td>
              <td class="text-center">060</td>
              <td class="text-center">039</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>PHYSICS PRACTICAL</strong></td>
              <td></td>
              <td></td>
              <td class="text-center">030</td>
              <td class="text-center">030</td>
            </tr>

            <tr>
              <td></td>
              <td><strong>CHEMISTRY PRACTICAL</strong></td>
              <td></td>
              <td></td>
              <td class="text-center">030</td>
              <td class="text-center">030</td>
            </tr>

            <tr>
              <td>&nbsp;</td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
            </tr>

            <tr>
              <td></td>
              <td><strong>ENVIRONMENTAL EDUCATION</strong></td>
              <td class="text-center"><strong>Q</strong>&nbsp;<strong>U</strong></td>
              <td class="text-center"><strong>A</strong>&nbsp;<strong>L</strong>&nbsp;<strong>I</strong></td>
              <td class="text-center"><strong>F</strong>&nbsp;<strong>I</strong></td>
              <td class="text-center"><strong>E</strong>&nbsp;<strong>D</strong></td>
            </tr>

            <tr>
              <td><strong>Total Marks</strong><br />In Figures</td>
              <td colspan="5"><strong>820</strong></td>                
            </tr>

            <tr>
              <td>In words</td>
              <td colspan="5" class="text-left"><strong>*EIGHT**TWO***ZERO*</strong></td>
            </tr>

            <tr>
              <td>Date</td>
              <td class="text-center"><strong>28-04-2024</strong></td>
              <td colspan="4"></td>
            </tr>

                                          
          </tbody>
        </table>
      </div>
    </div>
    <div class="row mt-3">
      <div class="col-md-12 header-logo-section">
          <table class="table" border="0" cellpadding="0" cellspacing="0">
            <tbody>
              <tr>
                <td style="height:60px;">&nbsp;</td>
                <td></td>
              </tr>
              <tr>
                <td>Signature of the Principal and College Seal</td>
                <td style="text-align:right;">Controller of Examinations</td>
              </tr>
            </tbody>
          </table>
      </div>
    </div>
  </div>
  <div style="page-break-before:always">&nbsp;</div>          
</div>
<!-- 
<div class="layout-demo-info">
  <button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
    Print
  </button>
</div> -->
@endsection