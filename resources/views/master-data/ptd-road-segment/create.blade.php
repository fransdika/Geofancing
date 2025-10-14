@extends('layouts.mat_app')

@section('title', 'Link PTD dengan Road Segment')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
  <div class="breadcrumb-title pe-3">Link PTD dengan Road Segment</div>
  <div class="ms-auto"><a href="{{ route('ptd-road-segment-master.index') }}" class="btn btn-sm btn-outline-secondary">Back</a></div>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="{{ route('ptd-road-segment-master.store') }}">
      @csrf
      <div class="row g-4">
        <div class="col-lg-4">
          <label class="form-label">PTD</label>
          <div class="card border @error('PTDID') border-danger @enderror">
            <div class="card-body p-3 pt-2">
              <div class="d-flex align-items-center gap-2 mb-3">
                <span class="material-icons-outlined text-secondary">search</span>
                <input type="text" class="form-control form-control-sm" id="ptdSearch" placeholder="Cari PTD...">
              </div>
              <div class="ptd-list" style="max-height: 320px; overflow-y: auto;">
                @foreach($ptds as $ptd)
                  @php($short = $ptd->PTDShortName ?? $ptd->PTDCode)
                  <label class="form-check mb-2 p-2 rounded border" data-ptd-name="{{ \Illuminate\Support\Str::lower($short) }}">
                    <input type="radio" name="PTDID" class="form-check-input me-2"
                      value="{{ $ptd->PTDID }}" {{ (int) old('PTDID') === (int) $ptd->PTDID ? 'checked' : '' }}>
                    <span class="fw-semibold">{{ $short }}</span>
                    @if($ptd->PTDShortName && $ptd->PTDCode && $ptd->PTDShortName !== $ptd->PTDCode)
                      <small class="text-muted d-block">{{ $ptd->PTDCode }}</small>
                    @endif
                  </label>
                @endforeach
              </div>
            </div>
          </div>
          @error('PTDID')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-lg-8">
          <div class="d-flex align-items-center justify-content-between">
            <label class="form-label mb-0">Road Segment</label>
            <div class="d-flex align-items-center gap-2">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0"><span class="material-icons-outlined fs-6">travel_explore</span></span>
                <input type="text" id="segmentSearch" class="form-control border-start-0" placeholder="Cari road segment...">
              </div>
              <button type="button" id="clearSelection" class="btn btn-sm btn-outline-danger">Clear</button>
            </div>
          </div>

          <div class="row g-3 mt-2">
            <div class="col-xl-6">
              <div class="card h-100 border @error('SegmentIDs') border-danger @enderror @error('SegmentIDs.*') border-danger @enderror">
                <div class="card-header bg-white py-2">
                  <div class="d-flex justify-content-between align-items-center">
                    <span>Daftar Road Segment</span>
                    <span class="badge bg-light text-dark" id="totalSegments">{{ count($segments) }}</span>
                  </div>
                </div>
                <div class="card-body p-0">
                  <div class="list-group list-group-flush" id="segmentList" style="max-height: 320px; overflow-y: auto;">
                    @php($selectedSegments = collect(old('SegmentIDs', []))->map(fn($val) => (int) $val)->all())
                    @foreach($segments as $segment)
                      @php($name = $segment->SegmentName ?? $segment->SegmentCode)
                      <label class="list-group-item list-group-item-action d-flex justify-content-between align-items-center segment-item"
                        data-segment-name="{{ \Illuminate\Support\Str::lower($name) }}">
                        <span class="me-3">
                          {{ $name }}
                          @if($segment->SegmentCode && $segment->SegmentName && $segment->SegmentCode !== $segment->SegmentName)
                            <small class="text-muted d-block">{{ $segment->SegmentCode }}</small>
                          @endif
                        </span>
                        <div class="form-check form-switch m-0">
                          <input class="form-check-input segment-switch" type="checkbox"
                            value="{{ $segment->SegmentID }}" name="SegmentIDs[]"
                            {{ in_array((int) $segment->SegmentID, $selectedSegments, true) ? 'checked' : '' }}>
                        </div>
                      </label>
                    @endforeach
                  </div>
                </div>
              </div>
              @error('SegmentIDs')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
              @foreach($errors->get('SegmentIDs.*') as $messages)
                @foreach($messages as $msg)
                  <div class="invalid-feedback d-block">{{ $msg }}</div>
                @endforeach
              @endforeach
            </div>

            <div class="col-xl-6">
              <div class="card h-100">
                <div class="card-header bg-white py-2">
                  <div class="d-flex justify-content-between align-items-center">
                    <span>Dipilih</span>
                    <span class="badge bg-primary" id="selectedCount">{{ count($selectedSegments) }}</span>
                  </div>
                </div>
                <div class="card-body p-0">
                  <div class="list-group list-group-flush" id="selectedList" style="max-height: 320px; overflow-y: auto;">
                    @foreach($segments as $segment)
                      @php($name = $segment->SegmentName ?? $segment->SegmentCode)
                      @if(in_array((int) $segment->SegmentID, $selectedSegments, true))
                        <div class="list-group-item d-flex justify-content-between align-items-center selected-item" data-segment-id="{{ $segment->SegmentID }}">
                          <span>{{ $name }}</span>
                          <button class="btn btn-sm btn-outline-danger btn-remove" type="button" data-segment-id="{{ $segment->SegmentID }}">Remove</button>
                        </div>
                      @endif
                    @endforeach
                  </div>
                  <div class="text-center py-3 text-muted" id="emptySelected" style="{{ count($selectedSegments) ? 'display:none;' : '' }}">
                    Belum ada Road Segment dipilih.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-4 text-end">
        <a href="{{ route('ptd-road-segment-master.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">Save</button>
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

    (function(){
      const segList = document.getElementById('segmentList');
      const selectedList = document.getElementById('selectedList');
      const selectedCount = document.getElementById('selectedCount');
      const emptySelected = document.getElementById('emptySelected');
      const segmentSearch = document.getElementById('segmentSearch');
      const clearSelection = document.getElementById('clearSelection');
      const totalSegments = document.getElementById('totalSegments');
      const ptdSearch = document.getElementById('ptdSearch');
      const ptdOptions = document.querySelectorAll('.ptd-list label');

      const updateSelectedState = () => {
        const selectedItems = selectedList.querySelectorAll('.selected-item');
        const count = selectedItems.length;
        selectedCount.textContent = count;
        emptySelected.style.display = count ? 'none' : 'block';
      };

      const buildSelectedRow = (id, name) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'list-group-item d-flex justify-content-between align-items-center selected-item';
        wrapper.dataset.segmentId = id;
        wrapper.innerHTML = `
          <span>${name}</span>
          <button class="btn btn-sm btn-outline-danger btn-remove" type="button" data-segment-id="${id}">Remove</button>
        `;
        return wrapper;
      };

      if (segList) {
        segList.addEventListener('change', function(e){
          if (!e.target.classList.contains('segment-switch')) return;
          const checkbox = e.target;
          const container = checkbox.closest('.segment-item');
          const segId = checkbox.value;
          const nameHolder = container ? container.querySelector('span') : null;
          const name = nameHolder ? nameHolder.innerText.trim() : ('Segment ' + segId);

          if (checkbox.checked) {
            // prevent duplicates
            if (!selectedList.querySelector(`[data-segment-id="${segId}"]`)) {
              selectedList.appendChild(buildSelectedRow(segId, name));
            }
          } else {
            const selectedRow = selectedList.querySelector(`[data-segment-id="${segId}"]`);
            if (selectedRow) { selectedRow.remove(); }
          }
          updateSelectedState();
        });
      }

      if (selectedList) {
        selectedList.addEventListener('click', function(e){
          if (!e.target.classList.contains('btn-remove')) return;
          const segId = e.target.dataset.segmentId;
          const checkbox = segList.querySelector(`.segment-switch[value="${segId}"]`);
          if (checkbox) {
            checkbox.checked = false;
            checkbox.dispatchEvent(new Event('change'));
          }
        });
      }

      if (clearSelection) {
        clearSelection.addEventListener('click', function(){
          const checked = segList.querySelectorAll('.segment-switch:checked');
          checked.forEach(cb => {
            cb.checked = false;
            cb.dispatchEvent(new Event('change'));
          });
        });
      }

      if (segmentSearch) {
        segmentSearch.addEventListener('input', function(){
          const term = this.value.trim().toLowerCase();
          const items = segList.querySelectorAll('.segment-item');
          let visibleCount = 0;
          items.forEach(item => {
            const match = item.dataset.segmentName.includes(term);
            item.style.display = match ? '' : 'none';
            if (match) visibleCount++;
          });
          if (totalSegments) {
            totalSegments.textContent = visibleCount;
          }
        });
      }

      if (ptdSearch && ptdOptions.length) {
        ptdSearch.addEventListener('input', function(){
          const term = this.value.trim().toLowerCase();
          let firstVisible = null;
          ptdOptions.forEach(option => {
            const match = option.dataset.ptdName.includes(term);
            option.style.display = match ? '' : 'none';
            if (match && !firstVisible) firstVisible = option;
          });
          if (term && firstVisible) {
            firstVisible.scrollIntoView({ block: 'nearest' });
          }
        });
      }

      updateSelectedState();
    })();
  </script>
@endpush
