
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">     

          <input type="hidden" name="course_id" value="">
          <input type="hidden" name="section_id" value="">   
          
          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">             
               <div class="mb-3">
                  <label for="formFile" class="form-label">Download Template</label>

                  <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect" 
                    data-ajax-url="{{route('blukexport.getexporturl')}}" 
                    href="{{route('blukexport.export',['ra_schedule_details_student','ra_schedule_details_student', 1, 1])}}">
                    <i class="fa-solid fa-download"></i>&nbsp;&nbsp; Download Template</a>
               

                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Upload file</label>
                    <input class="form-control btn btn-outline-info waves-effect"  type="file" id="formFile" name="formFile" required>
                </div>
              </div>
            </div>
          </div>
        </div>
      </li>
    </ul>
</div>

<script>




 
</script>