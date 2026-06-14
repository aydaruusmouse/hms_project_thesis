<div class="form-grid">
    <div class="form-group">
        <label for="patient_id">Patient *</label>
        <select id="patient_id" name="patient_id" required>
            <option value="">— Select patient —</option>
            @foreach($patients as $p)
            <option value="{{ $p->id }}" @selected(old('patient_id', $appointment?->patient_id ?? $prePatient ?? '') == $p->id)>
                {{ $p->patient_code }} — {{ $p->full_name }}
            </option>
            @endforeach
        </select>
        @error('patient_id')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="doctor_id">Doctor *</label>
        @if($lockDoctor ?? false)
            <input type="hidden" name="doctor_id" value="{{ $doctors->first()->id }}">
            <input type="text" value="{{ $doctors->first()->full_name }} ({{ $doctors->first()->specialty }})" disabled>
        @else
        <select id="doctor_id" name="doctor_id" required>
            <option value="">— Select doctor —</option>
            @foreach($doctors as $d)
            <option value="{{ $d->id }}" @selected(old('doctor_id', $appointment?->doctor_id ?? $preDoctor ?? '') == $d->id)>
                {{ $d->full_name }} ({{ $d->specialty }})
            </option>
            @endforeach
        </select>
        @endif
        @error('doctor_id')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="appointment_date">Date *</label>
        <input type="date" id="appointment_date" name="appointment_date" required
               value="{{ old('appointment_date', $appointment?->appointment_date?->format('Y-m-d') ?? '') }}">
    </div>
    <div class="form-group">
        <label for="appointment_time">Time *</label>
        <input type="time" id="appointment_time" name="appointment_time" required
               value="{{ old('appointment_time', $appointment ? \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') : '') }}">
    </div>
    <div class="form-group">
        <label for="status">Status *</label>
        <select id="status" name="status" required>
            @foreach($statuses as $s)
            <option value="{{ $s }}" @selected(old('status', $appointment?->status ?? 'scheduled') === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="reason">Reason</label>
        <input type="text" id="reason" name="reason" value="{{ old('reason', $appointment?->reason ?? '') }}">
    </div>
    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes">{{ old('notes', $appointment?->notes ?? '') }}</textarea>
    </div>
</div>
