@extends('layouts.mat_app')

@section('title', 'Create Master Disposal')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <div class="breadcrumb-title pe-3">Create Master Disposal</div>
  <div class="ms-auto"><a href="{{ route('disposal-master.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="{{ route('disposal-master.store') }}">
      @csrf
      @include('master-data.disposal._form', ['disposal' => $disposal])
    </form>
  </div>
</div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    @if(session('success'))
      Swal.fire({ icon:'success', title:'Success', text:'{{ session('success') }}' });
    @endif
    @if(session('error'))
      Swal.fire({ icon:'error', title:'Error', text:'{{ session('error') }}' });
    @endif
  </script>
@endpush
