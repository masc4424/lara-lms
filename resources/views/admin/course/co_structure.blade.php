<div class="justify-content-center">
  <h6 class="modal-title text-center">Course Outcomes</h6>
</div>
<div class="row mb-3">
	<div class="tab-pane fade show table-container active" id="navs-top-2" role="tabpanel">
       <table class="table table-view">                          
         <tbody class="table-border-bottom-0">
         	@foreach($co_list as $co)
         	<tr>
             <td class="pl-1 border-bottom-0 table-td-faq">
                
                    <div class="card p-1 mb-1">                                       
                     <div class="accordion-header align-items-center d-flex justify-content-between m-2 row">
                       <div>

                       	<h6>CO{{$co->co_order}}</h6>
                      {{$co->description}}

                   		</div>
                     </div>                                        
                    </div>
                
             </td>
           	</tr>
           	@endforeach
       </tbody>
       </table>
     </div>
</div>