@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
@php
use Carbon\Carbon;
@endphp

<div class="row invoice-preview mt-3 mb-0">
    <div class="d-flex justify-content-between">
      <h4><a href="{{ route('teacher.myclass.completed.index') }}"><i class="fas fa-arrow-left"></i></a>  Assignment II </h4>
      <a href="" class="btn btn-primary">Send reminders</a>
    </div>
    <div class="d-flex justify-content-between mt-0">
      <h6>12th, Feb 2025 &bull; 30 marks &bull; <span class="text-primary">2 Sections</span></h6>
    </div>
    
    <div id="dataTableCard" class="card mt-3">
      <div class="card-datatable table-responsive">
        <table id="studentTable" class="datatables-basic table">
          <thead>
                <tr>
                    <th>Student</th>
                    <th>Assignment</th>
                    <th>Score</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                  <td class="d-flex align-items-center">
                    <img 
                    src="{{ asset('images/default/user.png') }}" 
                    alt="Theresa Webb" 
                    class="rounded-circle me-3" 
                    style="width: 20px; height: 20px; object-fit: cover;">
                    <div>
                    <div class="m-2">Theresa Webb</div>
                    </div>
                  </td>
                  <td> <span class="badge bg-label-danger">Not submitted</span></td>
                  <td>-</td>
                  <td>
                    <a href="" class="btn btn-sm btn-primary">Send a reminder</a>
                  </td>
                </tr>
                <tr>
                  <td class="d-flex align-items-center">
                    <img 
                    src="{{ asset('images/default/user.png') }}" 
                    alt="Theresa Webb" 
                    class="rounded-circle me-3" 
                    style="width: 20px; height: 20px; object-fit: cover;">
                    <div>
                    <div class="m-2">Theresa Webb</div>
                    </div>
                  </td>
                  <td> <span class="badge bg-label-info">Submitted</span></td>
                  <td>-</td>
                  <td>
                    <a href="" class="btn btn-sm btn-primary">Check</a>
                  </td>
                </tr>
                <tr>
                  <td class="d-flex align-items-center">
                    <img 
                    src="{{ asset('images/default/user.png') }}" 
                    alt="Theresa Webb" 
                    class="rounded-circle me-3" 
                    style="width: 20px; height: 20px; object-fit: cover;">
                    <div>
                    <div class="m-2">Theresa Webb</div>
                    </div>
                  </td>
                  <td> <span class="badge bg-label-info">Submitted</span></td>
                  <td>-</td>
                  <td>
                    <a href="" class="btn btn-sm btn-primary">Resume</a>
                  </td>
                </tr>
                <tr>
                  <td class="d-flex align-items-center">
                    <img 
                    src="{{ asset('images/default/user.png') }}" 
                    alt="Theresa Webb" 
                    class="rounded-circle me-3" 
                    style="width: 20px; height: 20px; object-fit: cover;">
                    <div>
                    <div class="m-2">Theresa Webb</div>
                    </div>
                  </td>
                  <td><span class="badge bg-label-info">Submitted</span></td>
                  <td><span class="fs-4">16</span>/30</td>
                  <td>
                    <a href="" class="btn btn-sm btn-label-primary">Re-check</a>
                  </td>
                </tr>
            </tbody>
        </table>
      </div>
    </div>
</div>
@endsection
@section('scripts')   
@endsection