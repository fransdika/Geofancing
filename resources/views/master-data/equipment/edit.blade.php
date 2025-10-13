@extends('layouts.mat_app')

@section('title', 'Edit Master Equipment')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <div class="breadcrumb-title pe-3">Edit Master Equipment</div>
  <div class="ms-auto"><a href="{{ route('equipment-master.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="{{ route('equipment-master.update', $equipment) }}">
      @csrf
      @method('PUT')
      @include('master-data.equipment._form', ['equipment' => $equipment])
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
