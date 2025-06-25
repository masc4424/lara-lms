<div class="row mb-3">
  <div class="tab-pane fade show table-container active" id="navs-top-2" role="tabpanel">
    <table class="table table-view">                          
      <tbody class="table-border-bottom-0">
        @if(isset($cos) && $cos->count() > 0)
          @foreach($cos as $co)
            <tr>
              <td class="pl-1 border-bottom-0 table-td-faq">
                <div class="card p-1 mb-1">                                       
                  <div class="accordion-header align-items-center d-flex justify-content-between m-2 row">
                    <div>
                      <h6>{{ $co->name }}</h6>
                      {{ $co->description }}
                    </div>
                  </div>                                        
                </div>
              </td>
            </tr>
          @endforeach
        @else
          <tr>
            <td class="pl-1 border-bottom-0 table-td-faq text-center">
              <div class="card p-3">
                <p class="mb-0">No Course Outcomes available for this course.</p>
              </div>
            </td>
          </tr>
        @endif

      </tbody>
    </table>
  </div>
</div>