<div class="row g-3">
    @if($return)
        <div class="col-12">
            <label class="form-label">Data Peminjaman</label>
            <input type="text" class="form-control" value="{{ $return->loan?->user?->name }} - {{ $return->loan?->tool?->name }}" disabled>
        </div>
    @else
        <div class="col-12">
            <label class="form-label">Pilih Peminjaman</label>
            <select name="loan_id" id="loan_id" class="form-select" required>
                <option value="">Pilih peminjaman</option>
                @foreach($loans as $loan)
                    <option
                        value="{{ $loan->id }}"
                        data-due-date="{{ optional($loan->due_date)->format('Y-m-d') }}"
                        data-quantity="{{ (int) $loan->quantity }}"
                        @selected((string) old('loan_id') === (string) $loan->id)
                    >
                        {{ $loan->user->name }} - {{ $loan->tool->name }}
                    </option>
                @endforeach
            </select>
        </div>
    @endif
    <div class="col-md-6">
        <label class="form-label">Tanggal Kembali</label>
        <input type="date" name="return_date" id="return_date" class="form-control" value="{{ old('return_date', optional($return?->return_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kondisi</label>
        <select name="condition" class="form-select" required>
            @foreach(['good', 'damaged', 'lost'] as $condition)
                <option value="{{ $condition }}" @selected(old('condition', $return?->condition ?? 'good') === $condition)>{{ strtoupper($condition) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Denda (otomatis saat telat, bisa ditambah manual)</label>
        <input type="number" step="0.01" min="0" name="fine_amount" id="fine_amount" class="form-control" value="{{ old('fine_amount', $return?->fine_amount ?? 0) }}">
        <small class="text-muted">Tarif telat: Rp{{ number_format((float) env('LOAN_FINE_PER_DAY', 5000), 0, ',', '.') }}/hari/unit.</small>
    </div>
    @if($return)
        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="fine_paid" value="1" id="fine_paid" @checked(old('fine_paid', $return->fine_paid))>
                <label class="form-check-label" for="fine_paid">Denda sudah dibayar</label>
            </div>
        </div>
    @endif
    <div class="col-12">
        <label class="form-label">Catatan</label>
        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $return?->notes) }}</textarea>
    </div>
    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

@if(!$return)
    @push('scripts')
    <script>
        (function () {
            const loanSelect = document.getElementById('loan_id');
            const returnDateInput = document.getElementById('return_date');
            const fineInput = document.getElementById('fine_amount');
            const finePerDay = {{ (float) env('LOAN_FINE_PER_DAY', 5000) }};

            function calculateFine() {
                const selected = loanSelect.options[loanSelect.selectedIndex];
                const dueDateValue = selected?.dataset?.dueDate;
                const quantity = Number(selected?.dataset?.quantity || 1);

                if (!dueDateValue || !returnDateInput.value) {
                    return;
                }

                const dueDate = new Date(dueDateValue);
                const returnDate = new Date(returnDateInput.value);
                const oneDay = 1000 * 60 * 60 * 24;
                const lateDays = Math.max(0, Math.floor((returnDate - dueDate) / oneDay));
                const autoFine = lateDays * finePerDay * quantity;

                fineInput.value = autoFine.toFixed(2);
            }

            loanSelect.addEventListener('change', calculateFine);
            returnDateInput.addEventListener('change', calculateFine);
            calculateFine();
        })();
    </script>
    @endpush
@endif
