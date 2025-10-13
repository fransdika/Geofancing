@php($isEdit = isset($waypoint) && $waypoint->exists)

<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Waypoint Name <span class="text-danger">*</span></label>
    <input type="text" name="WayPointName" value="{{ old('WayPointName', $waypoint->WayPointName ?? '') }}" class="form-control @error('WayPointName') is-invalid @enderror">
    @error('WayPointName')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Segment ID <span class="text-danger">*</span></label>
    <input type="number" name="SegmentID" value="{{ old('SegmentID', $waypoint->SegmentID ?? '') }}" class="form-control @error('SegmentID') is-invalid @enderror">
    @error('SegmentID')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Site ID</label>
    <input type="number" name="SiteID" value="{{ old('SiteID', $waypoint->SiteID ?? '') }}" class="form-control @error('SiteID') is-invalid @enderror">
    @error('SiteID')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Route Point X</label>
    <input type="number" step="0.000001" name="RoutePointX" value="{{ old('RoutePointX', $waypoint->RoutePointX ?? '') }}" class="form-control @error('RoutePointX') is-invalid @enderror">
    @error('RoutePointX')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Route Point Y</label>
    <input type="number" step="0.000001" name="RoutePointY" value="{{ old('RoutePointY', $waypoint->RoutePointY ?? '') }}" class="form-control @error('RoutePointY') is-invalid @enderror">
    @error('RoutePointY')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Latitude</label>
    <input type="number" step="0.000001" name="Latitude" value="{{ old('Latitude', $waypoint->Latitude ?? '') }}" class="form-control @error('Latitude') is-invalid @enderror" placeholder="-90 to 90">
    @error('Latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Longitude</label>
    <input type="number" step="0.000001" name="Longitude" value="{{ old('Longitude', $waypoint->Longitude ?? '') }}" class="form-control @error('Longitude') is-invalid @enderror" placeholder="-180 to 180">
    @error('Longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3">
    <label class="form-label">Elevasi</label>
    <input type="number" step="0.01" name="Elevasi" value="{{ old('Elevasi', $waypoint->Elevasi ?? '') }}" class="form-control @error('Elevasi') is-invalid @enderror">
    @error('Elevasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-3 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="isActiveCheck" {{ old('IsActive', $waypoint->IsActive ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="isActiveCheck">Active</label>
    </div>
  </div>
</div>

<div class="mt-3 text-end">
  <a href="{{ route('waypoint-master.index') }}" class="btn btn-outline-secondary">Cancel</a>
  <button class="btn btn-primary">Save</button>
  @if($isEdit)
    <a class="btn btn-outline-dark" href="{{ route('waypoint-master.index') }}">Back</a>
  @endif
</div>
