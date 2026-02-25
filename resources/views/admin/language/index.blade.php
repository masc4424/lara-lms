<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Language Management</h5>
    <a href="{{ route('show.create') }}" class="btn btn-primary btn-sm">+ {{ __('adminstaticword.Add') }}</a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table id="langIndex" class="datatables-ajax table">
        <thead>
          <tr>
            <th>#</th>                
            <th>{{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Local') }}</th>
            <th>{{ __('adminstaticword.Default') }}</th>
            <th>{{ __('adminstaticword.Edit') }}</th>
            <th>{{ __('adminstaticword.Delete') }}</th>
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
                    <span class="sr-only">Default</span>
                  @else
                    <i class="text-danger fa fa-times"></i>
                    <span class="sr-only">Not Default</span>
                  @endif
                </td>
                <td>
                  <a class="btn btn-sm" href="{{ route('show.edit', $language->id) }}">
                    <i class="ti ti-pencil text-primary"></i>
                  </a>
                </td>
                <td>
                  <form method="post" action="{{ route('languages.destroy', $language->id) }}" data-parsley-validate class="form-horizontal form-label-left">
                    {{ csrf_field() }}
                    {{ method_field('DELETE') }}
                    <button type="submit" class="btn">
                      <i class="ti ti-trash text-danger"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="6" class="text-center">No languages found</td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>