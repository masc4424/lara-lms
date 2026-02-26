@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Setup</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('master_setup.index')}}">Master Setup</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ $route_list }}">FAQs</a>
</li>
@endsection
@section('title', $title)
@section('body')


@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<style type="text/css">
  .twitter-typeahead {
    width: 100%;
}
.navbar-search-suggestion {
    width: 100% !important;
}

.card-for-question a
{
  color: #6f6b7d !important;
}
.input-group:focus-within .form-control, .input-group:focus-within .input-group-text {
    border-color: #6f6b7d29 !important;
}
.input-group-merge input {
    border-right: 1px !important;
}

.navbar-search-suggestion {
    width: 100% !important;
    height: 100% !important;
    top: 0 !important;
    position: relative !important;
}
.input-group:focus-within {
    box-shadow: 0 0.125rem 0.25rem rgb(165 163 174 / 0%) !important;
}

</style>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>




<div class="row">
  <div class="col-12">
    <div class="card card-for-question mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">

          <div class="input-group input-group-merge mb-3">
            {{--<span id="basic-icon-default-fullname2" class="input-group-text"><i class="ti ti-search ti-md me-2"></i></span>!--}}
            <input type="text" class="form-control border-end" id="faq_search_list" data-url="{{route('faq.faq_search')}}" placeholder="Search" aria-label="Search" aria-describedby="basic-icon-default-fullname2">
          </div>

          {!! $category_html !!}


        </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/faq_change_sequence.js?v=".time())}}'></script>
<script type="text/javascript">
  $('.table-sort').each(function(index) {
    const dynamicId = 'handle-list-' + index + '-' + Math.floor(Math.random() * 1000);
    $(this).attr('id', dynamicId);

    const handleList = $(this).get(0);
    if (handleList) {
      Sortable.create(handleList, {
        animation: 150,
        group: {
          name: dynamicId,
          pull: false,
          put: false
        },
        handle: '.drag-handle',
        onEnd: function (evt) {
          // Get necessary attributes
          var faq_id = evt.item.getAttribute('data-faq-id');
          var catId = evt.item.getAttribute('data-cat-id');
          //var sortingType = evt.item.getAttribute('data-sorting-type');
          
          // Capture the updated order
          var newOrder = [];
      //    if (sortingType === 'structure') {
            // If sorting type is 'structure', use data-item-id
            $(evt.from).children().each(function() {
                newOrder.push($(this).data('faq-id'));
            });
      //  } else {
            // Else, use data-session-id
     //       $(evt.from).children().each(function() {
      //          newOrder.push($(this).data('session-id'));
       //     });
     //   }
console.log('New Order:', newOrder);
          // Log the IDs
      //    console.log('Course ID:', faqId);
          //console.log('Parent ID:', parentId);
          //console.log('Sorting Type:', sortingType);
         // console.log('New Order:', newOrder);

          // Prepare data for AJAX request
          let data = {
            faq_id: faq_id,
          //  sorting_type: sortingType, // Include sorting type
            new_order: newOrder,
          };

          // Send AJAX request to update the order
          $.ajax({
            url: "{{route('faq.update_faq_order')}}",
            type: 'POST',
            data: JSON.stringify(data),
            contentType: 'application/json',
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
              if (response.success) {
                if (response.message === 'Order updated successfully.') {
                  toastr.success('Sorting successful!');
                } else {
                  toastr.error('No change in order.');
                }
              } else {
                toastr.error(response.message);
              }
            },
            error: function(xhr, status, error) {
              toastr.error('An error occurred while updating the sorting order.');
            }
          });
        }
      });
    }
  }); 

</script>
@endsection