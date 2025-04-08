@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Development</a>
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
<div class="container">
    <h2>Create Client App</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
<div class="card">
    <div class="card-body">
            <form id="clientAppForm">
            @csrf
            <div class="form-group">
                <label for="app_name">App Name</label>
                <input type="text" name="app_name" id="app_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="callback_url">Callback URL</label>
                <input type="url" name="callback_url" id="callback_url" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary mt-2">Register App</button>
        </form>

        <div id="result" class="mt-3"></div>
    </div>
</div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('#clientAppForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('registerClientApp') }}",
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                app_name: $('#app_name').val(),
                callback_url: $('#callback_url').val()
            },
            success: function(response) {
                Swal.fire({
                    title: 'App Registered!',
                    html: `
                        <div style="text-align:left;">
                            <strong>Client ID:</strong> <code>${response.client_id}</code><br>
                            <strong>Client Secret:</strong> <code>${response.client_secret}</code>
                        </div>
                    `,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = "{{ route('app_list') }}"; // redirect to list page
                });
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorHtml = '<div class="alert alert-danger"><ul>';
                for (let key in errors) {
                    errorHtml += `<li>${errors[key][0]}</li>`;
                }
                errorHtml += '</ul></div>';
                $('#result').html(errorHtml);
            }
        });
    });
</script>
@endsection
