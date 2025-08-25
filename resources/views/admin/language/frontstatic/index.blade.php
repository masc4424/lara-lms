<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">FrontStatic Word Translation</h5>
    <a href="{{ action('LanguageController@create') }}" class="btn btn-primary btn-sm">
      + {{ __('adminstaticword.Add') }}
    </a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table id="frontstaticTable" class="datatables-ajax table">
        <thead>
          <tr>
            <th>#</th>                
            <th>{{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Local') }}</th>
            <th>{{ __('adminstaticword.Default') }}</th>
            <th>{{ __('adminstaticword.Edit') }}</th>
          </tr>
        </thead>
        <tbody>
          @if ($languages && count($languages) > 0)
            @foreach ($languages as $key => $language)
              <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $language->name }}</td>
                <td>{{ $language->local }}</td>
                <td>
                  @if($language->def == 1)
                    <i class="text-success fa fa-check"></i>
                  @else
                    <i class="text-danger fa fa-times"></i>
                  @endif
                </td>
                <td>
                  <a class="btn btn-sm" href="{{ route('frontstatic.lang', $language->local) }}">
                    <i class="ti ti-pencil text-primary"></i>
                  </a>
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="5" class="text-center">{{ __('adminstaticword.NoLanguagesFound') }}</td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>