<div class="form-grid">
    <div class="form-group">
        <label for="full_name">Full Name *</label>
        <input type="text" id="full_name" name="full_name" required
               value="{{ old('full_name', $patient->full_name ?? '') }}">
        @error('full_name')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="date_of_birth">Date of Birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth"
               value="{{ old('date_of_birth', isset($patient) && $patient->date_of_birth ? $patient->date_of_birth->format('Y-m-d') : '') }}">
    </div>
    <div class="form-group">
        <label for="gender">Gender</label>
        <select id="gender" name="gender">
            <option value="">— Select —</option>
            @foreach(['Male', 'Female', 'Other'] as $g)
            <option value="{{ $g }}" @selected(old('gender', $patient->gender ?? '') === $g)>{{ $g }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="blood_group">Blood Group</label>
        <input type="text" id="blood_group" name="blood_group" placeholder="e.g. O+"
               value="{{ old('blood_group', $patient->blood_group ?? '') }}">
    </div>
    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone', $patient->phone ?? '') }}">
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $patient->email ?? '') }}">
    </div>
    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" value="{{ old('address', $patient->address ?? '') }}">
    </div>
    <div class="form-group">
        <label for="emergency_contact">Emergency Contact</label>
        <input type="tel" id="emergency_contact" name="emergency_contact"
               value="{{ old('emergency_contact', $patient->emergency_contact ?? '') }}">
    </div>
</div>
