@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Organizations</h1>
        </div>
    </div>
</div>

<div class="container py-5">

    @if(session('success'))
    <div class="alert alert-success mb-4">✅ {{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">All Organizations</h4>
        <a href="{{ route('organizations.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Organization
        </a>
    </div>

    <div class="bg-light rounded p-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#0d6e56; color:#fff;">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3">Address</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($organizations as $org)
                <tr>
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">{{ $org->name }}</td>
                    <td class="p-3">{{ $org->email }}</td>
                    <td class="p-3">{{ $org->phone ?? '-' }}</td>
                    <td class="p-3">{{ $org->address ?? '-' }}</td>
                    <td class="p-3"> 
                         <a href="{{ route('organizations.show', $org->id) }}" class="btn btn-sm btn-info me-1">
                                <i class="fa fa-eye"></i> Show
                              </a>
                        <a href="{{ route('organizations.edit', $org->id) }}"
                            class="btn btn-sm btn-warning me-2">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('organizations.destroy', $org->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Delete this organization?')"
                                class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-4 text-muted">
                        No organizations yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection