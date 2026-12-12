@csrf
<label for="nama_menu">Nama Menu</label>
<input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}"
       class="{{ $errors->has('nama_menu') ? 'invalid' : '' }}">
@error('nama_menu') <div class="field-error">{{ $message }}</div> @enderror

<label for="kategori_menu_id">Kategori</label>
<select id="kategori_menu_id" name="kategori_menu_id" class="{{ $errors->has('kategori_menu_id') ? 'invalid' : '' }}">
    <option value="">-- Pilih kategori --</option>
    @foreach ($kategoris as $kategori)
        <option value="{{ $kategori->id }}"
            @selected((string) old('kategori_menu_id', $menu->kategori_menu_id ?? '') === (string) $kategori->id)>
            {{ $kategori->nama_kategori }}
        </option>
    @endforeach
</select>
@error('kategori_menu_id') <div class="field-error">{{ $message }}</div> @enderror

<label for="harga">Harga (Rp)</label>
<input type="number" id="harga" name="harga" value="{{ old('harga', $menu->harga ?? '') }}"
       class="{{ $errors->has('harga') ? 'invalid' : '' }}">
@error('harga') <div class="field-error">{{ $message }}</div> @enderror

<label for="deskripsi">Deskripsi (opsional)</label>
<textarea id="deskripsi" name="deskripsi" rows="3"
          class="{{ $errors->has('deskripsi') ? 'invalid' : '' }}">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
@error('deskripsi') <div class="field-error">{{ $message }}</div> @enderror

<label for="is_available">Status</label>
<select id="is_available" name="is_available">
    <option value="1" @selected((string) old('is_available', ($menu->is_available ?? true) ? '1' : '0') === '1')>Tersedia</option>
    <option value="0" @selected((string) old('is_available', ($menu->is_available ?? true) ? '1' : '0') === '0')>Nonaktif</option>
</select>
@error('is_available') <div class="field-error">{{ $message }}</div> @enderror

<div class="actions" style="margin-top:22px">
    <button type="submit">Simpan Menu</button>
    <a class="btn dark" href="{{ route('kasir.menu.index') }}">Batal</a>
</div>
