@extends('backend.layout.main')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Form Tambah</h1>
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{route('page.prosesTambah')}}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Judul Page</label>
                        <input type="text" name="judul_page" value="{{old('judul_page')}}" class="form-control" @error('judul_page') is-invalid @enderror>
                        @error('judul_page')
                        <span style="color: red" font-weight: 600; font-size: 9pt">{{$message}}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Tambah</button>
                    <a href="{{route('page.index')}}" class="btn btn-secondary">Kembali</a>

                </form>
            </div>
        </div>
    </div>
@endsection
