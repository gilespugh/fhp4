@if(session()->has('login-message'))
<div class="alert alert-success alert-dismissable fade show text-red-400" role="alert">
    {{ session('login-message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif