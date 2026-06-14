<div class="form-grid">
    <div class="form-group">
        <label for="patient_id">Patient *</label>
        <select id="patient_id" name="patient_id" required>
            <option value="">— Select patient —</option>
            @foreach($patients as $p)
            <option value="{{ $p->id }}" @selected(old('patient_id', $order?->patient_id ?? $prePatient ?? '') == $p->id)>
                {{ $p->patient_code }} — {{ $p->full_name }}
            </option>
            @endforeach
        </select>
        @error('patient_id')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="doctor_id">Ordering Doctor</label>
        @if($lockDoctor ?? false)
            <input type="hidden" name="doctor_id" value="{{ $doctors->first()->id }}">
            <input type="text" value="{{ $doctors->first()->full_name }}" disabled>
        @else
        <select id="doctor_id" name="doctor_id">
            <option value="">— Optional —</option>
            @foreach($doctors as $d)
            <option value="{{ $d->id }}" @selected(old('doctor_id', $order?->doctor_id ?? $preDoctor ?? '') == $d->id)>
                {{ $d->full_name }} ({{ $d->specialty }})
            </option>
            @endforeach
        </select>
        @endif
    </div>
    <div class="form-group">
        <label for="appointment_id">Linked Appointment</label>
        <select id="appointment_id" name="appointment_id">
            <option value="">— Optional —</option>
            @foreach($appointments as $a)
            <option value="{{ $a->id }}" @selected(old('appointment_id', $order?->appointment_id ?? $preAppointment ?? '') == $a->id)>
                {{ $a->appointment_code }} — {{ $a->patient->full_name }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="test_name">Test Name *</label>
        <input type="text" id="test_name" name="test_name" required value="{{ old('test_name', $order?->test_name ?? '') }}">
        @error('test_name')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="test_category">Category</label>
        <input type="text" id="test_category" name="test_category" value="{{ old('test_category', $order?->test_category ?? '') }}">
    </div>
    @unless($doctorCreatesOrder ?? false)
    <div class="form-group">
        <label for="status">Status *</label>
        <select id="status" name="status" required>
            @foreach($statuses as $s)
            <option value="{{ $s }}" @selected(old('status', $order?->status ?? 'pending') === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="result">Result</label>
        <textarea id="result" name="result">{{ old('result', $order?->result ?? '') }}</textarea>
    </div>
    @else
    <input type="hidden" name="status" value="pending">
    @endunless
    <div class="form-group" style="grid-column: 1 / -1;">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes">{{ old('notes', $order?->notes ?? '') }}</textarea>
    </div>
</div>
