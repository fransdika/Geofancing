@php($isEdit = isset($ptd) && $ptd->exists)

<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Nama Singkat <span class="text-danger">*</span></label>
    <input type="text" name="PTDShortName" value="{{ old('PTDShortName', $ptd->PTDShortName ?? '') }}" class="form-control @error('PTDShortName') is-invalid @enderror">
    @error('PTDShortName')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-8">
    <label class="form-label">Nama Panjang</label>
    <input type="text" name="PTDLongName" value="{{ old('PTDLongName', $ptd->PTDLongName ?? '') }}" class="form-control @error('PTDLongName') is-invalid @enderror">
    @error('PTDLongName')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Site ID</label>
    <input type="number" name="SiteID" value="{{ old('SiteID', $ptd->SiteID ?? '') }}" class="form-control @error('SiteID') is-invalid @enderror">
    @error('SiteID')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="isActiveCheck" {{ old('IsActive', $ptd->IsActive ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="isActiveCheck">Aktif</label>
    </div>
  </div>
</div>

<div class="mt-3 text-end">
  <a href="{{ route('ptd-master.index') }}" class="btn btn-outline-secondary">Batal</a>
  <button class="btn btn-primary">Simpan</button>
  @if($isEdit)
    <a class="btn btn-outline-dark" href="{{ route('ptd-master.index') }}">Kembali</a>
  @endif
</div>
