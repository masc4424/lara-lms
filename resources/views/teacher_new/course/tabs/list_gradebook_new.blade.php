 

<div class="card px-4">
  <div class="card-body mb-xl-n4">
    <div class="row">
      <div class="col-xl-12">
        <div class="nav-align-top  mb-4">
          <ul class="nav nav-tabs nav-fill" role="tablist">
            
          
            
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$active != 'new' ?  'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-home1"
                data-table="3"
                aria-controls="navs-justified-home1"
                aria-selected="ture">
                Provisional  
              </button>
            </li>
            
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$active == 'new' ?  'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#navs-justified-profile1"
                data-table="4"
                aria-controls="navs-justified-profile1"
                aria-selected="false">
                Final
              </button>
            </li>


            
          </ul>
          <div class="tab-content px-0">

            

            <!-- ======================== -->

            <div class="tab-pane fade  {{$active == 'provisional' ?  'show active' : ''}}"  id="navs-justified-home1" role="tabpanel">
              <div class="row g-2 mb-2 mt-2">
                <div class="col">
                  
                      <div class="mt-3">
                          <div class="card-datatable table-responsive border">
                              <table class="datatables-ajax-3 table">
                                  <thead>
                                      <tr>
                                          <th></th>
                                          <th>{{ __('adminstaticword.name') }}</th>
                                          <th>{{ __('adminstaticword.Email') }}</th>
                                          <th>{{ __('adminstaticword.Actual_Score') }}</th>
                                          <th>{{ __('adminstaticword.credit_score') }}</th>
                                          <th>{{ __('adminstaticword.Grade') }}</th>
                                      </tr>
                                  </thead>
                              </table>
                          </div>
                      </div>
                  </form>
                </div>
              
              </div>
            </div>

            <div class="tab-pane fade  {{$active != 'provisional' ?  'show active' : ''}} " id="navs-justified-profile1" role="tabpanel">
              <div class="row g-2 mb-2 mt-2">
                <div class="col">
                  
                  <div class="mt-3" id="results-container" >
                    
                      <div class="card-datatable table-responsive">
                        <table class="datatables-ajax-4 table border">
                          <thead>
                            <tr>
                              <th></th>
                              <th>{{ __('adminstaticword.name') }}</th>
                              <th>{{ __('adminstaticword.Email') }}</th>
                              <th>{{ __('adminstaticword.Actual_Score') }}</th>
                              <th>{{ __('adminstaticword.credit_score') }}</th>
                              <th>{{ __('adminstaticword.Grade') }}</th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      
                  </div>
                </div>
              </div>
            </div>

            <!-- ======================== -->
            
            
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  var page = "Courses",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",

    tab_name = "{!! $active !!}",
    type = "{!! $active !!}"

</script>
<script src='{{asset(theme."assets/page/gradebook_list_new.js?v=".RELEASE_VERSION)}}'></script>