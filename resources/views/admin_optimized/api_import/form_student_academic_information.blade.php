@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.api_import') }}">Api Import Module</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.viewLogdata',[$breadcrumbs->module_name,$breadcrumbs->api_import_header_id]) }}">{{$parent_title}}</a>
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
    <form id="validation-form" class="g-3" method="post">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="row">
            {{-- Term Dropdown --}}
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="term_id">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
                <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="false" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($term_list))
                    @foreach($term_list as $value)
                      @if($value->erp_id)
                      <option value="{{ $value->erp_id }}" {{ ($row->c2 == $value->erp_id) ? 'selected' : '' }}>
                        {{ $value->term_name ?? 'Unknown Term' }}
                      </option>
                      @endif
                    @endforeach
                  @endif
                </select>
              </div>
            </div>

            {{-- Program Dropdown --}}
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="university_program_id">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
                <select id="university_program1" data-id="university_program_id" name="university_program_id" class="form-select filter_data select2" data-next-url="{{ route('ajax.getErpTermCategoryByProgram') }}" data-next-id="program_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($programs))
                    @foreach($programs as $program)
                      @if($program->erp_id)
                      <option value="{{ $program->erp_id }}" {{ ($row->c3 == $program->erp_id) ? 'selected' : '' }}>
                        {{ $program->name ?? 'Unknown Program' }}
                      </option>
                      @endif
                    @endforeach
                  @endif
                </select>
              </div>
            </div>

            {{-- Semester Dropdown --}}
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="program_id">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select filter_data select2 required" data-next-url="{{ route('ajax.getErpSectionBySemTermCategory') }}" data-next-id="section_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($semesters))
                    @foreach($semesters as $value)
                      @if($value->erp_id)
                      <option value="{{ $value->erp_id }}" {{ ($row->c4 == $value->erp_id) ? 'selected' : '' }}>
                        {{ $value->name ?? 'Unknown Semester' }}
                      </option>
                      @endif
                    @endforeach
                  @endif
                </select>
              </div>
            </div>

            {{-- Section Dropdown --}}
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="section_id">{{ __('adminstaticword.Section') }} </label>
                <select id="section_id" name="section_id" class="form-select select2 required section-required" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($sections))
                    @foreach($sections as $section)
                      @if($section->erp_id)
                      <option value="{{ $section->erp_id }}" {{ ($row->c5 == $section->erp_id) ? 'selected' : '' }}>
                        {{ $section->name ?? 'Unknown Section' }}
                      </option>
                      @endif
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
            
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" name="create_routine" value="save">
          Save
        </button>    
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/routine_api.js?v=".time())}}'></script>
@endsection