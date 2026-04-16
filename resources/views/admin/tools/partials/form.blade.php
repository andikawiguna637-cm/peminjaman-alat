<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $tool?->name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kode</label>
        <input type="text" name="code" class="form-control" value="{{ old('code', $tool?->code) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $tool?->category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $tool?->stock ?? 1) }}" min="1" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Tersedia</label>
        <input type="number" name="available" class="form-control" value="{{ old('available', $tool?->available ?? 1) }}" min="0" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kondisi</label>
        <select name="condition" class="form-select" required>
            @foreach(['good', 'fair', 'poor'] as $condition)
                <option value="{{ $condition }}" @selected(old('condition', $tool?->condition ?? 'good') === $condition)>{{ strtoupper($condition) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Gambar</label>
        <input type="file" name="image" class="form-control">
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $tool?->description) }}</textarea>
    </div>
    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.tools.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
