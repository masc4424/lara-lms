<div class="offcanvas-header">
  <h5 id="offcanvasEndLabel" class="offcanvas-title">
    <i class="tf-icons ti ti-clipboard-list"></i> {{ $grade_divisions->first()->header_name }}
  </h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<div class="offcanvas-body mx-0 flex-grow-0"> 
  <div class="card-datatable table-responsive">
    <table class="datatables-basic border table display nowrap">
      <thead>
        <tr>
          <th>{{ __('GRADE') }}</th>
          <th>{{ __('SCALE') }}</th>
          <th>{{ __('POINT') }}</th>
          <th>{{ __('DESCRIPTION') }}</th>
        </tr>
      </thead>
      <tbody>
        @forelse($grade_divisions as $grade)
          <tr>
            <td><strong>{{ $grade->name }}</strong></td>
            <td>{{ number_format($grade->marks_from, 0) }} - {{ number_format($grade->marks_to, 0) }}</td>
            <td>{{ number_format($grade->credit, 2) }}</td>
            <td>{{ $grade->description }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="text-center text-muted">
              {{ __('No grading data found for this client.') }}
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>              
</div>