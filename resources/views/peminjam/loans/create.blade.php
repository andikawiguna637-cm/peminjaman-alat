@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')
@section('page-title', 'Ajukan Peminjaman')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="mb-3">{{ $tool->name }} <small class="text-muted">({{ $tool->code }})</small></h5>
        
        <div class="alert alert-info">
            <h6><i class="fas fa-info-circle"></i> Informasi Peminjam</h6>
            <p class="mb-0">Sebelum dapat meminjam alat, Anda harus mengisi data lengkap peminjam. Informasi ini akan digunakan oleh petugas dan admin untuk verifikasi.</p>
        </div>

        <form method="POST" action="{{ route('peminjam.loans.store') }}">
            @csrf
            <input type="hidden" name="tool_id" value="{{ $tool->id }}">
            
            <!-- Alat Information -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="quantity" class="form-control" min="1" max="5" value="{{ old('quantity', 1) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="loan_date" class="form-control" value="{{ old('loan_date', now()->toDateString()) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}" required>
                </div>
            </div>

            <!-- Borrower Information -->
            <h6 class="mb-3"><i class="fas fa-user"></i> Data Peminjam</h6>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="borrower_name" class="form-control" value="{{ old('borrower_name') }}" placeholder="Masukkan nama lengkap Anda" required>
                    @error('borrower_name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="tel" name="borrower_phone" class="form-control" value="{{ old('borrower_phone') }}" placeholder="08123456789" required>
                    @error('borrower_phone')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea name="borrower_address" class="form-control" rows="2" placeholder="Masukkan alamat lengkap Anda" required>{{ old('borrower_address') }}</textarea>
                    @error('borrower_address')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="borrower_email" class="form-control" value="{{ old('borrower_email') }}" placeholder="email@example.com" required>
                    @error('borrower_email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Institusi <span class="text-danger">*</span></label>
                    <input type="text" name="borrower_institution" class="form-control" value="{{ old('borrower_institution') }}" placeholder="Universitas/Sekolah/Instansi" required>
                    @error('borrower_institution')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Additional Notes -->
            <div class="col-12 mb-3">
                <label class="form-label">Catatan Tambahan</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Informasi tambahan yang perlu diketahui petugas">{{ old('notes') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                </button>
                <a href="{{ route('peminjam.tools.show', $tool) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
