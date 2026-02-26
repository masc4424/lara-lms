<div class="row">
  <div class="col-md-12">
    <div>
    {{strip_tags($getquestion->question_txt)}}
    </div>

   @if(count($co_array) > 0)
   <div class="mt-3">
    <label class="form-label">CO :</label>
    <div>
    @foreach($co_array as $co_val)
      <span class="btn rounded-pill btn-icon btn-label-success btn-outline-secondary waves-light w-px-75 h-px-30 btn-primary">
      CO{{$co_val->co_order}}
      </span>
    @endforeach
    </div>
  </div>
   @endif


   @if(count($btl_array) > 0)
    <div class="mt-3">
    <label class="form-label">Bloom's Taxonomy Level :</label>
    <div>
    @foreach($btl_array as $btl_val)
      <span class="btn rounded-pill btn-label-success btn-outline-secondary waves-light h-px-30  btn-primary mb-2">
      {{$btl_val->name}}
      </span>
    @endforeach
    </div>
    </div>
   @endif

  </div>
</div>