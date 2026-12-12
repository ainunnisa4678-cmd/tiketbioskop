<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label">Judul Film</label>
        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $movie->title ?? '') }}" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="genre" class="form-label">Genre</label>
        <input type="text" name="genre" id="genre" class="form-control @error('genre') is-invalid @enderror" value="{{ old('genre', $movie->genre ?? '') }}" placeholder="Contoh: Drama, Aksi" required>
        @error('genre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="duration" class="form-label">Durasi (Menit)</label>
        <input type="number" name="duration" id="duration" min="1" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $movie->duration ?? '') }}" required>
        @error('duration')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="age_rating" class="form-label">Klasifikasi Usia</label>
        <select name="age_rating" id="age_rating" class="form-select @error('age_rating') is-invalid @enderror" required>
            @foreach (['SU', '13+', '17+', '21+'] as $rating)
                <option value="{{ $rating }}" {{ old('age_rating', $movie->age_rating ?? '') === $rating ? 'selected' : '' }}>{{ $rating }}</option>
            @endforeach
        </select>
        @error('age_rating')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status Tayang</label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="tayang" {{ old('status', $movie->status ?? 'tayang') === 'tayang' ? 'selected' : '' }}>Tayang</option>
            <option value="tidak_tayang" {{ old('status', $movie->status ?? '') === 'tidak_tayang' ? 'selected' : '' }}>Tidak Tayang</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Deskripsi Film</label>
        <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $movie->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="poster" class="form-label">Poster Film (Opsional, JPG/PNG/WebP maks. 2MB)</label>
        <input type="file" name="poster" id="poster" accept="image/*" class="form-control @error('poster') is-invalid @enderror">
        @error('poster')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if (! empty($movie?->poster))
            <div class="mt-2">
                <img src="{{ asset('storage/'.$movie->poster) }}" alt="Poster {{ $movie->title }}" class="img-thumbnail" style="max-height: 140px;">
            </div>
        @endif
    </div>
</div>
