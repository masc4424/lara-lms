<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">Title <span class="text-danger">*</span></label>
      <input type="text" id="name" class="form-control" maxlength="150" required placeholder="Enter Title" name="name" />
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-2">
    <label for="dobBackdrop" class="form-label">Department <span class="text-danger">*</span></label>
    <div class="form-group">
      <select id="department_id" name="department_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="Select Department">
        <option value="">Select Department</option>
      </select>
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">Program ID <span class="text-danger">*</span></label>
      <input type="text" id="code" class="form-control" maxlength="150" required placeholder="Enter Program ID" name="code" />
    </div>
  </div>
</div>

<div class="row">
  <div class="col mb-3">
    <label for="account" class="form-label">Specialization</label>
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">
          <div class="col-md-6 mb-2">
            <label for="emailBackdrop" class="form-label">Specialization 1</label>
            <div class="form-group">
              <select id="specialization_id_1" name="specialization_id_1" class="form-select select2" data-allow-clear="true" data-placeholder="Select Specialization 1">
                <option value="">Select Specialization 1</option>
              </select>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">Award <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="award_id" name="award_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Award" required>
          <option value="">Select Award</option>
        </select>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">Degree <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="degree_type_id" name="degree_type_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="Select Degree">
          <option value="">Select Degree</option>
        </select>
      </div>
    </div>
  </div>
</div>

<div class="row">
   <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">Duration <span class="text-danger">*</span></label>
      <select id="program_id" name="program_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="Select Duration">
        <option value="">Select Duration</option>
      </select>
    </div>
  </div>
</div>

<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="detail">Description</label>
    <textarea rows="3" class="form-control" placeholder="Enter Description" name="description"></textarea>
  </div>
</div>
