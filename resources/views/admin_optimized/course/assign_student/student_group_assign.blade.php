
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">

          <input type="hidden" name="section_id" value="{{$section_id}}">
          <input type="hidden" name="course_id" value="{{$course_id}}">
          <input type="hidden" name="up_id" value="{{$up_id}}">

            <div class="col-md-12 mb-2">
              <label class="form-label" for="formValidationName"> {{ __("adminstaticword.Select") }} {{ __("adminstaticword.Group") }} <span class="text-danger">*</span> </label>
              <div class="form-group">
                <select id="group_id" name="group_id" class="form-select" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Type') }}" required>
                  <option value="">{{ __("adminstaticword.Select") }} {{ __("adminstaticword.Group") }}</option>
                  
                  @foreach($groups as $group)
                    <option value="{{$group->group_id}}" >{{ $group->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            
            <div class="col-md-12 mb-2">

              <div class="card">
                <div class="card-datatable table-responsive pt-0">
                  @if($students->isEmpty())
                  <div class="alert alert-danger" role="alert">This is no new student to assign into group</div>
                  @else                    
                  <table class="datatables-basic table">
                    <thead>
                      <tr>
                        <th><input type="checkbox" class="form-check-input checkall" ></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Student ID</th>
                      </tr>
                    </thead>

                   <tbody>
                     
                      @foreach($students as $student)
                      <tr class="odd">
                        <td class="dt-checkboxes-cell">
                          <input type="checkbox" class="dt-checkboxes form-check-input group_std" name="course_student_id[]" value="{{$student->course_student_id}}">
                        </td>
                        <td>{{$student->student_name}}</td>
                        <td>
                          <a href="mailto:{{$student->email}}">{{$student->email}}</a>
                        </td>
                        <td>{{$student->identification_number}}</td>                        
                      </tr>
                      @endforeach
                    
                    </tbody>
                  </table>
                  
                  @endif
                </div>
              </div>

            </div>

          
        </div>
        
      </li>
    </ul>
</div>