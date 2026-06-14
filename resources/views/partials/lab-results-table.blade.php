<table>
    <thead>
        <tr>
            <th>Order Code</th>
            @if($showPatient ?? false)
            <th>Patient</th>
            @endif
            <th>Test</th>
            <th>Category</th>
            <th>Status</th>
            <th>Result</th>
            <th>Ordered</th>
            <th>Completed</th>
        </tr>
    </thead>
    <tbody>
        @foreach($labResults as $lo)
        <tr class="{{ $lo->status === 'completed' && $lo->result ? 'row-has-result' : '' }}">
            <td>{{ $lo->order_code }}</td>
            @if($showPatient ?? false)
            <td><a href="{{ route('patients.show', $lo->patient) }}">{{ $lo->patient->full_name }}</a></td>
            @endif
            <td>{{ $lo->test_name }}</td>
            <td>{{ $lo->test_category ?? '—' }}</td>
            <td><span class="badge badge-{{ $lo->status }}">{{ $lo->status }}</span></td>
            <td class="lab-result-cell">
                @if($lo->status === 'completed' && $lo->result)
                    <strong>{{ $lo->result }}</strong>
                @elseif($lo->status === 'completed')
                    <span class="muted">No result entered</span>
                @else
                    <span class="muted">Pending</span>
                @endif
            </td>
            <td>{{ $lo->created_at->format('Y-m-d H:i') }}</td>
            <td>{{ $lo->completed_at?->format('Y-m-d H:i') ?? '—' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
