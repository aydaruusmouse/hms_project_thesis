<div class="form-grid">
    <div class="form-group">
        <label for="full_name">Full Name *</label>
        <input type="text" id="full_name" name="full_name" required value="{{ old('full_name', $doctor->full_name ?? '') }}">
        @error('full_name')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="specialty">Specialty *</label>
        <input type="text" id="specialty" name="specialty" required value="{{ old('specialty', $doctor->specialty ?? '') }}">
        @error('specialty')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="department">Department</label>
        <input type="text" id="department" name="department" value="{{ old('department', $doctor->department ?? '') }}">
    </div>
    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone', $doctor->phone ?? '') }}">
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $doctor->email ?? '') }}">
    </div>
    <div class="form-group">
        <label for="license_number">License Number</label>
        <input type="text" id="license_number" name="license_number" value="{{ old('license_number', $doctor->license_number ?? '') }}">
    </div>
</div>
