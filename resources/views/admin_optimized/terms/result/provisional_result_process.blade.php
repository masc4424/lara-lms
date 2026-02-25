@if(count($provisional_list) > 0)
  <div class="accordion mt-2" id="accordionExample">
    @foreach($provisional_list as $program_name => $semesters)
      <div class="card accordion-item">
        <h2 class="accordion-header" id="heading{{ $loop->index }}">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->index }}" aria-expanded="true" aria-controls="collapse{{ $loop->index }}">
            {{ $program_name }}
          </button>
        </h2>
        <div id="collapse{{ $loop->index }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $loop->index }}" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>{{ __('adminstaticword.semester') }} {{ __('adminstaticword.Name') }}</th>
                    <th>{{ __('adminstaticword.Total') }}  {{ __('adminstaticword.Provisional') }} {{ __('adminstaticword.Student') }}</th>
                    <th>{{ __('adminstaticword.Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($semesters as $semester)
                    <tr>
                      <td>{{ $semester['semester_name'] }}</td>
                      <td>{{ $semester['total_students'] }}</td>
                      <td>
                        <a href="javascript:void(0);" 
                          class="text-primary side_modal_open"
                          data-action="{{ route('terms.result.provisional_student_list', [$semester['university_program_id'], $semester['program_id']]) }}">
                          <i class="ti ti-eye"></i>
                        </a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@else
  <p>No data found.</p>
@endif
