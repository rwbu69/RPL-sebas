@extends('backend.layout.main')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Form Ubah</h1>
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{route('page.prosesUbah')}}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Judul Page</label>
                        <input type="text" name="judul_page" value="{{$page->judul_page}}" class="form-control" @error('judul_page') is-invalid @enderror>
                        @error('judul_page')
                        <span style="color: red" font-weight: 600; font-size: 9pt">{{$message}}</span>
                        @enderror
                    </div>

                    <input type="hidden" name="id_page" value="{{$page->id_page}}">

                    <button type="submit" class="btn btn-primary">Ubah</button>
                    <a href="{{route('page.index')}}" class="btn btn-secondary">Kembali</a>

                </form>
            </div>
        </div>
    </div>
@endsection
