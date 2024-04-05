@if(session()->has('error'))
<div class="alert alert-warning alert-dismissable fade show text-red-400" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- <div
    class="relative block w-full p-4 mb-4 text-base leading-5 text-white bg-orange-500 rounded-lg opacity-100 font-regular">
    A warning alert for showing message.
 </div> --}}