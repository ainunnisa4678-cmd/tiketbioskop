<div class="row g-3">
    <div class="col-md-6">
        <label for="movie_id" class="form-label">Pilih Film</label>
        <select name="movie_id" id="movie_id" class="form-select @error('movie_id') is-invalid @enderror" required>
            <option value="">-- Pilih Film --</option>
            @foreach ($movies as $movie)
                <option value="{{ $movie->id }}" {{ (string) old('movie_id', $schedule->movie_id ?? '') === (string) $movie->id ? 'selected' : '' }}>
                    {{ $movie->title }} ({{ $movie->status === 'tayang' ? 'Tayang' : 'Tidak Tayang' }})
                </option>
            @endforeach
        </select>
        @error('movie_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="studio" class="form-label">Studio</label>
        <input type="text" name="studio" id="studio" class="form-control @error('studio') is-invalid @enderror" value="{{ old('studio', $schedule->studio ?? '') }}" placeholder="Contoh: Studio 1" required>
        @error('studio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="show_date" class="form-label">Tanggal Tayang</label>
        <input type="date" name="show_date" id="show_date" class="form-control @error('show_date') is-invalid @enderror" value="{{ old('show_date', isset($schedule) ? $schedule->show_date->format('Y-m-d') : '') }}" required>
        @error('show_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="show_time" class="form-label">Jam Tayang</label>
        <input type="time" name="show_time" id="show_time" class="form-control @error('show_time') is-invalid @enderror" value="{{ old('show_time', isset($schedule) ? substr($schedule->show_time, 0, 5) : '') }}" required>
        @error('show_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="seat_quota" class="form-label">Kuota Kursi</label>
        <input type="number" name="seat_quota" id="seat_quota" min="1" class="form-control @error('seat_quota') is-invalid @enderror" value="{{ old('seat_quota', $schedule->seat_quota ?? '') }}" required>
        @error('seat_quota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="ticket_price" class="form-label">Harga Tiket (Rp)</label>
        <input type="number" name="ticket_price" id="ticket_price" min="1" step="0.01" class="form-control @error('ticket_price') is-invalid @enderror" value="{{ old('ticket_price', isset($schedule) ? (float) $schedule->ticket_price : '') }}" required>
        @error('ticket_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
