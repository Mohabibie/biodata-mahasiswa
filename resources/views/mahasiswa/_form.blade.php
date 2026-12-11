@php
    $fields = ['nim' => 'NIM', 'nama' => 'Nama', 'tempat_lahir' => 'Tempat Lahir',
               'prodi' => 'Program Studi', 'email' => 'Email', 'no_hp' => 'No. HP'];
@endphp

@foreach ($fields as $name => $label)
<div class="mb-3">
    <label class="form-label">{{ $label }}</label>
    <input type="{{ $name == 'email' ? 'email' : 'text' }}" name="{{ $name }}"
           value="{{ old($name, $mahasiswa->$name ?? '') }}"
           class="form-control @error($name) is-invalid @enderror">
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@endforeach

<div class="mb-3">
    <label class="form-label">Jenis Kelamin</label>
    <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
        @foreach (['Laki-laki', 'Perempuan'] as $jk)
            <option value="{{ $jk }}" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') == $jk ? 'selected' : '' }}>{{ $jk }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir"
           value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir ?? '') }}"
           class="form-control @error('tanggal_lahir') is-invalid @enderror">
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" rows="3"
              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $mahasiswa->alamat ?? '') }}</textarea>
</div>

<button class="btn btn-success">Simpan</button>
<a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>