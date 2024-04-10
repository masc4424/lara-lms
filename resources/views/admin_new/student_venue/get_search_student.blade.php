<div class="row">
    <div class="col">
      
      <div class="card mb-3">
        <div class="card-header pt-2">
          <ul class="nav nav-tabs nav-fill" role="tablist">
            <li class="nav-item">
              <button
                class="nav-link active"
                data-bs-toggle="tab"
                data-bs-target="#form-tabs-personal"
                role="tab"
                aria-selected="true">
                Unallocate Student
              </button>
            </li>
            <li class="nav-item">
              <button
                class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#form-tabs-account"
                role="tab"
                aria-selected="false">
                Allocated Student
              </button>
            </li>
          </ul>
        </div>

        <div class="tab-content">
          <div class="tab-pane fade active show" id="form-tabs-personal" role="tabpanel">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="mb-1 col-lg-12 col-xl-12 col-12 mb-0">
                      <div class="card-datatable table-responsive">
                        <table class="datatables-ajax table">
                          <thead>
                            <tr>
                              <th></th>
                              <th>{{ __('adminstaticword.Name') }}</th>

                              <th>{{ __('adminstaticword.District') }}</th>

                              <th>{{ __('adminstaticword.Pin') }} {{ __('adminstaticword.Code') }}</th>
                            </tr>
                          </thead>
                          <body>
                            <tr>
                              <td>
                                <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                              </td>
                              <td>test name</td>
                              <td>test districe</td>
                              <td>1234567</td>
                            </tr>
                            <tr>
                              <td>
                                <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                              </td>
                              <td>test name</td>
                              <td>test districe</td>
                              <td>1234567</td>
                            </tr>
                            <tr>
                              <td>
                                <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                              </td>
                              <td>test name</td>
                              <td>test districe</td>
                              <td>1234567</td>
                            </tr>
                            <tr>
                              <td>
                                <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                              </td>
                              <td>test name</td>
                              <td>test districe</td>
                              <td>1234567</td>
                            </tr>
                          </body>
                        </table>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-check mt-4">
                        <input type="checkbox" class="form-check-input" />
                        <span class="form-check-label">Auto unallocation student in same venue for other paper.</span>
                      </label>
                    </div>

                  </div>
                </div>
              </div>
            </div>
            <div class="col-12">
              <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
                Remove Student
              </button>
              <button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</button>
            </div>
          </div>
          <div class="tab-pane fade" id="form-tabs-account" role="tabpanel">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="mb-1 col-lg-12 col-xl-12 col-12 mb-0">
                      <div class="card-datatable table-responsive">
                        <table class="datatables-ajax table">
                          <thead>
                            <tr>
                              <th></th>
                              <th>{{ __('adminstaticword.Name') }}</th>

                              <th>{{ __('adminstaticword.District') }}</th>

                              <th>{{ __('adminstaticword.Pin') }} {{ __('adminstaticword.Code') }}</th>
                            </tr>
                          </thead>
                          <body>
                            <tr>
                              <td>
                                <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                              </td>
                              <td>test name</td>
                              <td>test districe</td>
                              <td>1234567</td>
                            </tr>
                            <tr>
                              <td>
                                <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                              </td>
                              <td>test name</td>
                              <td>test districe</td>
                              <td>1234567</td>
                            </tr>
                            <tr>
                              <td>
                                <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                              </td>
                              <td>test name</td>
                              <td>test districe</td>
                              <td>1234567</td>
                            </tr>
                            <tr>
                              <td>
                                <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
                              </td>
                              <td>test name</td>
                              <td>test districe</td>
                              <td>1234567</td>
                            </tr>
                          </body>
                        </table>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-check mt-4">
                        <input type="checkbox" class="form-check-input" />
                        <span class="form-check-label">Auto allocation student in same venue for other paper.</span>
                      </label>
                    </div>

                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
                Save
              </button>
              <button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</button>
            </div>
          </div>     
        </div>
      </div>
    </div>
  </div>

  @section('scripts')

@endsection