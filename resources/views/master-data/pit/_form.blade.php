@php($isEdit = isset($pit) && $pit->exists)

<div class="row g-3">
  <div class="col-md-9">
    <label class="form-label">Name <span class="text-danger">*</span></label>
    <input type="text" name="PitDescription" value="{{ old('PitDescription', $pit->PitDescription ?? '') }}" class="form-control @error('PitDescription') is-invalid @enderror" placeholder="Pit name">
    @error('PitDescription')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Site ID</label>
    <input type="number" name="SiteID" value="{{ old('SiteID', $pit->SiteID ?? '') }}" class="form-control @error('SiteID') is-invalid @enderror">
    @error('SiteID')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="isActiveCheck" {{ old('IsActive', $pit->IsActive ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="isActiveCheck">Active</label>
    </div>
  </div>
</div>

<div class="mt-3 text-end">
  <a href="{{ route('pit-master.index') }}" class="btn btn-outline-secondary">Cancel</a>
  <button class="btn btn-primary">Save</button>
  @if($isEdit)
    <a class="btn btn-outline-dark" href="{{ route('pit-master.index') }}">Back</a>
  @endif
</div>
