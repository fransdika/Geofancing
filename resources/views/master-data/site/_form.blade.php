@php($isEdit = isset($site) && $site->exists)

<div class="row g-3">
  <div class="col-md-3">
    <label class="form-label">Site ID <span class="text-danger">*</span></label>
    <input type="number" name="SiteID" value="{{ old('SiteID', $site->SiteID ?? '') }}" class="form-control @error('SiteID') is-invalid @enderror" {{ $isEdit ? 'readonly' : '' }}>
    @error('SiteID')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Nama Site <span class="text-danger">*</span></label>
    <input type="text" name="SiteName" value="{{ old('SiteName', $site->SiteName ?? '') }}" class="form-control @error('SiteName') is-invalid @enderror">
    @error('SiteName')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="isActiveCheck" {{ old('IsActive', $site->IsActive ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="isActiveCheck">Aktif</label>
    </div>
  </div>
</div>

<div class="mt-3 text-end">
  <a href="{{ route('site-master.index') }}" class="btn btn-outline-secondary">Batal</a>
  <button class="btn btn-primary">Simpan</button>
  @if($isEdit)
    <a class="btn btn-outline-dark" href="{{ route('site-master.index') }}">Kembali</a>
  @endif
</div>

