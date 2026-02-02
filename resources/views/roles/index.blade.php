@extends('layouts.admin')
@section('content')
    @session('success')
        <div class="alert alert-success" role="alert">
            {{ $value }}
        </div>
    @endsession

    <div class="mb-3">
        <a href="{{ route('roles.create') }}" class="btn btn-primary">Role Baru</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pagination as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center gap-2">
                <span>{{ $pagination->perPage() }} items per page</span>
                <div class="d-flex gap-2 align-items-center">
                    @if (!$pagination->onFirstPage())
                        <a href="{{ $pagination->previousPageUrl() }}" class="btn btn-primary btn-sm">
                            {{ '<' }}
                        </a>
                    @else
                        <button disabled class="btn btn-primary btn-sm">
                            {{ '<' }}
                        </button>
                    @endif
                    <span>{{ $pagination->currentPage() }}/{{ $pagination->lastPage() }}</span>
                    @if (!$pagination->onLastPage())
                        <a href="{{ $pagination->nextPageUrl() }}" class="btn btn-primary btn-sm">
                            {{ '>' }}
                        </a>
                    @else
                        <button disabled class="btn btn-primary btn-sm">
                            {{ '>' }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection