@extends('layouts.admin')
@section('content')
    <form action="{{ route('roles.store') }}" method="post">
        @csrf
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>
@endsection