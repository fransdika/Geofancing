@extends('layouts.mat_app')

@section('title', 'Master PTD Road Segment')

@push('styles')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <div class="breadcrumb-title pe-3">Master PTD Road Segment</div>
  <div class="ms-auto">
    <a href="{{ route('ptd-road-segment-master.create') }}" class="btn btn-primary">Add</a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="row g-2 mb-3">
      <div class="col-md-4">
        <label class="form-label fw-semibold mb-1">Filter PTD</label>
        <select id="ptdFilter" class="form-select">
          <option value="">Semua PTD</option>
          @foreach($ptds as $ptd)
            <option value="{{ $ptd->PTDID }}">{{ $ptd->PTDShortName ?? $ptd->PTDCode }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold mb-1">Status</label>
        <select id="statusFilter" class="form-select">
          <option value="">Semua Status</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
    </div>

    <div class="table-responsive">
      <table id="linkTable" class="table table-sm table-striped align-middle" style="width:100%">
        <thead>
          <tr>
            <th>PTD</th>
            <th>Road Segment</th>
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
      const table = $('#linkTable').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        lengthChange: true,
        ajax: {
          url: '{{ route('ptd-road-segment-master.data') }}',
          data: function(d){
            d.status = $('#statusFilter').val();
            d.ptd_id = $('#ptdFilter').val();
          }
        },
        columns: [
          { data: 'PTDShortName', name: 'PTDShortName', render: function(data, type, row){
              if (type === 'display') {
                  return data || (row.PTDLongName ?? row.PTDID);
              }
              return data;
            }
          },
          { data: 'SegmentName', name: 'SegmentName' },
          { data: 'IsActive', name: 'IsActive', render: d => d ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' },
          { data: null, orderable: false, searchable: false, className: 'text-end', render: function(row){
              const editUrl = `/ptd-road-segment-master/${row.id}/edit`;
              const destroyUrl = `/ptd-road-segment-master/${row.id}`;
              const btnToggleClass = row.IsActive ? 'btn-outline-warning' : 'btn-outline-success';
              const btnToggleText  = row.IsActive ? 'Deactivate' : 'Activate';
              return `
                <a href="${editUrl}" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                <button type="button" data-url="${destroyUrl}" data-active="${row.IsActive?1:0}" class="btn btn-sm ${btnToggleClass} btn-toggle">${btnToggleText}</button>
              `;
            }
          }
        ],
        order: [[0,'asc']]
      });

      $('#statusFilter, #ptdFilter').on('change', function(){ table.ajax.reload(); });

      $(document).on('click', '.btn-toggle', function(){
        const url = $(this).data('url');
        const isActive = $(this).data('active') == 1;
        const title = isActive ? 'Nonaktifkan relasi ini?' : 'Aktifkan relasi ini?';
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

      @if(session('success'))
        Swal.fire({ icon:'success', title:'Success', text:'{{ session('success') }}' });
      @endif
      @if(session('error'))
        Swal.fire({ icon:'error', title:'Error', text:'{{ session('error') }}' });
      @endif
    });
  </script>
@endpush
