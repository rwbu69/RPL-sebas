@extends('backend.layout.main')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Form Ubah Menu</h1>
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('menu.prosesUbah') }}" method="post">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Menu</label>
                        <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" class="form-control" @error('nama_menu') is-invalid @enderror>
                        @error('nama_menu')
                            <span style="color: red" font-weight: 600; font-size: 9pt>{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Menu</label>
                        <select name="jenis_menu" class="form-control" @error('jenis_menu') is-invalid @enderror>
                            <option value="url" {{ old('jenis_menu', $menu->jenis_menu) == 'url' ? 'selected' : '' }}>URL</option>
                            <option value="page" {{ old('jenis_menu', $menu->jenis_menu) == 'page' ? 'selected' : '' }}>Page</option>
                        </select>
                        @error('jenis_menu')
                            <span style="color: red" font-weight: 600; font-size: 9pt>{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">URL Menu</label>
                        <input type="text" name="url_menu" value="{{ old('url_menu', $menu->url_menu) }}" class="form-control" @error('url_menu') is-invalid @enderror>
                        @error('url_menu')
                            <span style="color: red" font-weight: 600; font-size: 9pt>{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Target</label>
                        <select name="target_menu" class="form-control" @error('target_menu') is-invalid @enderror>
                            <option value="_self" {{ old('target_menu', $menu->target_menu) == '_self' ? 'selected' : '' }}>_self</option>
                            <option value="_blank" {{ old('target_menu', $menu->target_menu) == '_blank' ? 'selected' : '' }}>_blank</option>
                        </select>
                        @error('target_menu')
                            <span style="color: red" font-weight: 600; font-size: 9pt>{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" name="urutan_menu" value="{{ old('urutan_menu', $menu->urutan_menu) }}" class="form-control" @error('urutan_menu') is-invalid @enderror>
                        @error('urutan_menu')
                            <span style="color: red" font-weight: 600; font-size: 9pt>{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Parent Menu (Opsional)</label>
                        <select name="parent_menu" class="form-control" @error('parent_menu') is-invalid @enderror>
                            <option value="">- Tidak Ada -</option>
                            @foreach ($parentMenu as $pm)
                                <option value="{{ $pm->id_menu }}" {{ old('parent_menu', $menu->parent_menu) == $pm->id_menu ? 'selected' : '' }}>
                                    {{ $pm->nama_menu }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_menu')
                            <span style="color: red" font-weight: 600; font-size: 9pt>{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status_menu" class="form-control" @error('status_menu') is-invalid @enderror>
                            <option value="1" {{ old('status_menu', (string) $menu->status_menu) == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('status_menu', (string) $menu->status_menu) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status_menu')
                            <span style="color: red" font-weight: 600; font-size: 9pt>{{ $message }}</span>
                        @enderror
                    </div>

                    <input type="hidden" name="id_menu" value="{{ $menu->id_menu }}">

                    <button type="submit" class="btn btn-primary">Ubah</button>
                    <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali</a>

                </form>
            </div>
        </div>
    </div>
@endsection
