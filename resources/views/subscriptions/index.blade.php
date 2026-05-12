@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Subscriptions</h1>
        </div>
    </div>
</div>

<div class="container py-5">

    @if(session('success'))
    <div class="alert alert-success mb-4">✅ {{ session('success') }}</div>
    @endif

    <h4 class="mb-4">All Subscriptions</h4>

    <div class="bg-light rounded p-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#0d6e56; color:#fff;">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">User</th>
                    <th class="p-3">Campaign</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Type</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subscriptions as $sub)
                <tr>
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">{{ $sub->user->name ?? 'N/A' }}</td>
                    <td class="p-3">{{ $sub->campaign->title ?? 'N/A' }}</td>
                    <td class="p-3">{{ $sub->email ?? '-' }}</td>
                    <td class="p-3">{{ $sub->type ?? '-' }}</td>
                    <td class="p-3">
                        @if($sub->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td class="p-3">
                        <form action="{{ route('subscriptions.destroy', $sub->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            <a href="{{ route('subscriptions.show', $sub->id) }}" class="btn btn-sm btn-info me-1">
                                <i class="fa fa-eye"></i> Show
                                    </a>
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Delete this subscription?')"
                                class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center p-4 text-muted">
                        No subscriptions yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection