@extends('layouts.mat_app')

@section('title', 'Edit Relasi PTD - Road Segment')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <div class="breadcrumb-title pe-3">Edit Relasi PTD - Road Segment</div>
  <div class="ms-auto"><a href="{{ route('ptd-road-segment-master.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="{{ route('ptd-road-segment-master.update', $ptdRoadSegment->PTD_RoadSegmentID) }}">
      @csrf
      @method('PUT')
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">PTD</label>
          <select name="PTDID" class="form-select @error('PTDID') is-invalid @enderror">
            <option value="">Pilih PTD</option>
            @foreach($ptds as $ptd)
              <option value="{{ $ptd->PTDID }}" {{ (int) old('PTDID', $ptdRoadSegment->PTDID) === (int) $ptd->PTDID ? 'selected' : '' }}>
                {{ $ptd->PTDShortName ?? $ptd->PTDCode }}
              </option>
            @endforeach
          </select>
          @error('PTDID')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
          <label class="form-label">Road Segment</label>
          <select name="SegmentID" class="form-select @error('SegmentID') is-invalid @enderror">
            <option value="">Pilih Road Segment</option>
            @foreach($segments as $segment)
              <option value="{{ $segment->SegmentID }}" {{ (int) old('SegmentID', $ptdRoadSegment->SegmentID) === (int) $segment->SegmentID ? 'selected' : '' }}>
                {{ $segment->SegmentName ?? $segment->SegmentCode }}
              </option>
            @endforeach
          </select>
          @error('SegmentID')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <div class="form-check">
            <input type="hidden" name="IsActive" value="0">
            <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="isActiveCheck" {{ old('IsActive', $ptdRoadSegment->IsActive) ? 'checked' : '' }}>
            <label class="form-check-label" for="isActiveCheck">Active</label>
          </div>
        </div>
      </div>
      <div class="mt-4 text-end">
        <a href="{{ route('ptd-road-segment-master.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    @if(session('error'))
      Swal.fire({ icon:'error', title:'Error', text:'{{ session('error') }}' });
    @endif
  </script>
@endpush
