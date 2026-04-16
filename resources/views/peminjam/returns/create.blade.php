@extends('layouts.app')

@section('title', 'Ajukan Pengembalian')
@section('page-title', 'Ajukan Pengembalian')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <strong>Alat:</strong> {{ $loan->tool?->name }}<br>
            <strong>Qty:</strong> {{ $loan->quantity }}<br>
            <strong>Jatuh Tempo:</strong> {{ $loan->due_date?->format('d M Y') }}
        </div>
        <div class="alert alert-info py-2">
            Denda keterlambatan: <strong>Rp{{ number_format((float) env('LOAN_FINE_PER_DAY', 5000), 0, ',', '.') }}/hari/unit</strong>.
        </div>
        <form method="POST" action="{{ route('peminjam.returns.store') }}">
            @csrf
            <input type="hidden" name="loan_id" value="{{ $loan->id }}">
            <div class="mb-3">
                <label class="form-label">Tanggal Pengembalian</label>
                <input type="date" name="return_date" id="return_date" class="form-control" value="{{ old('return_date', now()->toDateString()) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Estimasi Denda Keterlambatan</label>
                <input type="text" id="estimated_fine" class="form-control" value="Rp0" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Pengembalian</button>
            <a href="{{ route('peminjam.loans.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        const returnDateInput = document.getElementById('return_date');
        const estimatedFineInput = document.getElementById('estimated_fine');
        const dueDate = new Date('{{ $loan->due_date?->format('Y-m-d') }}');
        const quantity = {{ (int) $loan->quantity }};
        const finePerDay = {{ (float) env('LOAN_FINE_PER_DAY', 5000) }};

        const currency = new Intl.NumberFormat('id-ID');

        function updateEstimatedFine() {
            if (!returnDateInput.value) {
                estimatedFineInput.value = 'Rp0';
                return;
            }

            const returnDate = new Date(returnDateInput.value);
            const oneDay = 1000 * 60 * 60 * 24;
            const diff = Math.floor((returnDate - dueDate) / oneDay);
            const lateDays = Math.max(0, diff);
            const fine = lateDays * finePerDay * quantity;

            estimatedFineInput.value = `Rp${currency.format(fine)}`;
        }

        returnDateInput.addEventListener('change', updateEstimatedFine);
        updateEstimatedFine();
    })();
</script>
@endsection
