@extends('layouts.mat_app')

@section('title', 'Master PTD')

@push('styles')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <div class="breadcrumb-title pe-3">Master PTD</div>
  <div class="ms-auto">
    <a href="{{ route('ptd-master.create') }}" class="btn btn-primary">Tambah</a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="row g-2 mb-3">
      <div class="col-md-3">
        <select id="statusFilter" class="form-select">
          <option value="">Semua Status</option>
          <option value="active">Aktif</option>
          <option value="inactive">Nonaktif</option>
        </select>
      </div>
    </div>

    <div class="table-responsive">
      <table id="ptdTable" class="table table-sm table-striped align-middle" style="width:100%">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Nama Singkat</th>
            <th>Nama Panjang</th>
            <th>Site</th>
            <th>Status</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<form id="toggleForm" method="POST" style="display:none">
  @csrf
  @method('DELETE')
</form>
@endsection

@push('scripts')
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    $(function(){
      const table = $('#ptdTable').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        lengthChange: true,
        ajax: {
          url: '{{ route('ptd-master.data') }}',
          data: function(d){
            d.status = $('#statusFilter').val();
          }
        },
        columns: [
          { data: 'PTDCode', name: 'PTDCode' },
          { data: 'PTDShortName', name: 'PTDShortName' },
          { data: 'PTDLongName', name: 'PTDLongName' },
          { data: 'SiteID', name: 'SiteID', defaultContent: '' },
          { data: 'IsActive', name: 'IsActive', render: d => d ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' },
          { data: null, orderable: false, searchable: false, className: 'text-end', render: function(row){
              const editUrl = `/ptd-master/${row.id}/edit`;
              const destroyUrl = `/ptd-master/${row.id}`;
              const btnToggleClass = row.IsActive ? 'btn-outline-warning' : 'btn-outline-success';
              const btnToggleText  = row.IsActive ? 'Nonaktifkan' : 'Aktifkan';
              return `
                <a href="${editUrl}" class="btn btn-sm btn-outline-primary">Edit</a>
                <button type="button" data-url="${destroyUrl}" data-active="${row.IsActive?1:0}" class="btn btn-sm ${btnToggleClass} btn-toggle">${btnToggleText}</button>
              `;
            }
          }
        ],
        order: [[0,'asc']]
      });

      $('#statusFilter').on('change', function(){ table.ajax.reload(); });

      // Toggle with confirmation
      $(document).on('click', '.btn-toggle', function(){
        const url = $(this).data('url');
        const isActive = $(this).data('active') == 1;
        const title = isActive ? 'Nonaktifkan PTD ini?' : 'Aktifkan PTD ini?';
        const confirmText = isActive ? 'Ya, nonaktifkan' : 'Ya, aktifkan';
        Swal.fire({
          icon: 'question', title, showCancelButton: true,
          confirmButtonText: confirmText, cancelButtonText: 'Batal'
        }).then((res)=>{
          if(res.isConfirmed){
            const form = $('#toggleForm');
            form.attr('action', url);
            form.trigger('submit');
          }
        });
      });

      // Show success/error from session
      @if(session('success'))
        Swal.fire({ icon:'success', title:'Berhasil', text:'{{ session('success') }}' });
      @endif
      @if(session('error'))
        Swal.fire({ icon:'error', title:'Gagal', text:'{{ session('error') }}' });
      @endif
    });
  </script>
@endpush
