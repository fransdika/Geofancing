@extends('layouts.mat_app')

@section('title', 'Edit Master Site')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <div class="breadcrumb-title pe-3">Edit Master Site</div>
  <div class="ms-auto"><a href="{{ route('site-master.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a></div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="{{ route('site-master.update', $site) }}">
      @csrf
      @method('PUT')
      @include('master-data.site._form', ['site' => $site])
    </form>
  </div>
</div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    @if(session('success'))
      Swal.fire({ icon:'success', title:'Berhasil', text:'{{ session('success') }}' });
    @endif
    @if(session('error'))
      Swal.fire({ icon:'error', title:'Gagal', text:'{{ session('error') }}' });
    @endif
  </script>
@endpush

