@extends('layouts.mat_app')

@section('title', 'Edit Road Segment')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <div class="breadcrumb-title pe-3">Edit Road Segment</div>
  <div class="ms-auto"><a href="{{ route('road-segment-master.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="{{ route('road-segment-master.update', $segment) }}">
      @csrf
      @method('PUT')
      @include('master-data.road-segment._form', ['segment' => $segment])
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
