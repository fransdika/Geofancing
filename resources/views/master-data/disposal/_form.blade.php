@php($isEdit = isset($disposal) && $disposal->exists)

<div class="row g-3">
  <div class="col-md-9">
    <label class="form-label">Description</label>
    <input type="text" name="DispDescription" value="{{ old('DispDescription', $disposal->DispDescription ?? '') }}" class="form-control @error('DispDescription') is-invalid @enderror">
    @error('DispDescription')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Site ID</label>
    <input type="number" name="SiteID" value="{{ old('SiteID', $disposal->SiteID ?? '') }}" class="form-control @error('SiteID') is-invalid @enderror">
    @error('SiteID')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="isActiveCheck" {{ old('IsActive', $disposal->IsActive ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="isActiveCheck">Aktif</label>
    </div>
  </div>
</div>

<div class="mt-3 text-end">
  <a href="{{ route('disposal-master.index') }}" class="btn btn-outline-secondary">Batal</a>
  <button class="btn btn-primary">Simpan</button>
  @if($isEdit)
    <a class="btn btn-outline-dark" href="{{ route('disposal-master.index') }}">Kembali</a>
  @endif
</div>
