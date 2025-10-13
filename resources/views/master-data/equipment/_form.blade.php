@php($isEdit = isset($equipment) && $equipment->exists)

<div class="row g-3">
  <div class="col-md-8">
    <label class="form-label">Name <span class="text-danger">*</span></label>
    <input type="text" name="EquipmentDescription" value="{{ old('EquipmentDescription', $equipment->EquipmentDescription ?? '') }}" class="form-control @error('EquipmentDescription') is-invalid @enderror" placeholder="Equipment name">
    @error('EquipmentDescription')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4">
    <label class="form-label">Hierarchy</label>
    <input type="text" name="Hierarchy" value="{{ old('Hierarchy', $equipment->Hierarchy ?? '') }}" class="form-control @error('Hierarchy') is-invalid @enderror">
    @error('Hierarchy')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Site ID</label>
    <input type="number" name="SiteID" value="{{ old('SiteID', $equipment->SiteID ?? '') }}" class="form-control @error('SiteID') is-invalid @enderror">
    @error('SiteID')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="isActiveCheck" {{ old('IsActive', $equipment->IsActive ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="isActiveCheck">Active</label>
    </div>
  </div>
</div>

<div class="mt-3 text-end">
  <a href="{{ route('equipment-master.index') }}" class="btn btn-outline-secondary">Cancel</a>
  <button class="btn btn-primary">Save</button>
  @if($isEdit)
    <a class="btn btn-outline-dark" href="{{ route('equipment-master.index') }}">Back</a>
  @endif
</div>
