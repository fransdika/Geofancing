@php($isEdit = isset($road) && $road->exists)

<div class="row g-3">
  <div class="col-md-9">
    <label class="form-label">Name</label>
    <input type="text" name="RoadDescription" value="{{ old('RoadDescription', $road->RoadDescription ?? '') }}" class="form-control @error('RoadDescription') is-invalid @enderror" placeholder="Road name">
    @error('RoadDescription')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Site ID</label>
    <input type="number" name="SiteID" value="{{ old('SiteID', $road->SiteID ?? '') }}" class="form-control @error('SiteID') is-invalid @enderror">
    @error('SiteID')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="isActiveCheck" {{ old('IsActive', $road->IsActive ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="isActiveCheck">Active</label>
    </div>
  </div>
</div>

<div class="mt-3 text-end">
  <a href="{{ route('road-master.index') }}" class="btn btn-outline-secondary">Cancel</a>
  <button class="btn btn-primary">Save</button>
  @if($isEdit)
    <a class="btn btn-outline-dark" href="{{ route('road-master.index') }}">Back</a>
  @endif
</div>
