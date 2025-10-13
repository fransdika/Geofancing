@extends('layouts.mat_app')

@section('title', 'Master Equipment')

@push('styles')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <div class="breadcrumb-title pe-3">Master Equipment</div>
  <div class="ms-auto">
    <a href="{{ route('equipment-master.create') }}" class="btn btn-primary">Add</a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="row g-2 mb-3">
      <div class="col-md-3">
        <select id="statusFilter" class="form-select">
          <option value="">All Status</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
    </div>

    <div class="table-responsive">
      <table id="equipmentTable" class="table table-sm table-striped align-middle" style="width:100%">
        <thead>
          <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Hierarchy</th>
            <th>Site</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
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
      const table = $('#equipmentTable').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        lengthChange: true,
        ajax: {
          url: '{{ route('equipment-master.data') }}',
          data: function(d){ d.status = $('#statusFilter').val(); }
        },
        columns: [
          { data: 'EquipmentCode', name: 'EquipmentCode' },
          { data: 'EquipmentDescription', name: 'EquipmentDescription' },
          { data: 'Hierarchy', name: 'Hierarchy' },
          { data: 'SiteID', name: 'SiteID' },
          { data: 'IsActive', name: 'IsActive', render: d => d ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' },
          { data: null, orderable: false, searchable: false, className: 'text-end', render: function(row){
              const editUrl = `/equipment-master/${row.EquipmentID}/edit`;
              const destroyUrl = `/equipment-master/${row.EquipmentID}`;
              const btnToggleClass = row.IsActive ? 'btn-outline-warning' : 'btn-outline-success';
              const btnToggleText  = row.IsActive ? 'Deactivate' : 'Activate';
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

      $(document).on('click', '.btn-toggle', function(){
        const url = $(this).data('url');
        const isActive = $(this).data('active') == 1;
        const title = isActive ? 'Deactivate this Equipment?' : 'Activate this Equipment?';
        const confirmText = isActive ? 'Yes, deactivate' : 'Yes, activate';
        Swal.fire({ icon:'question', title, showCancelButton:true, confirmButtonText:confirmText, cancelButtonText:'Cancel' })
          .then(res=>{ if(res.isConfirmed){ $('#toggleForm').attr('action', url).trigger('submit'); } });
      });

      @if(session('success'))
        Swal.fire({ icon:'success', title:'Success', text:'{{ session('success') }}' });
      @endif
      @if(session('error'))
        Swal.fire({ icon:'error', title:'Error', text:'{{ session('error') }}' });
      @endif
    });
  </script>
@endpush
