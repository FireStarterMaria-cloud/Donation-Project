@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">All Donations</h1>
        </div>
    </div>
</div>

<div class="container py-5">

    @if(session('success'))
    <div class="alert alert-success mb-4">✅ {{ session('success') }}</div>
    @endif

    <h4 class="mb-4">All Donations</h4>

    <div class="bg-light rounded p-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#0d6e56; color:#fff;">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Amount</th>
                    <th class="p-3">Campaign</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Date</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donations as $donation)
                <tr>
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">{{ $donation->first_name }} {{ $donation->last_name }}</td>
                    <td class="p-3">{{ $donation->email }}</td>
                    <td class="p-3">${{ $donation->amount }}</td>
                    <td class="p-3">{{ $donation->campaign->title ?? '-' }}</td>
                    <td class="p-3">
                        <span class="badge" style="background:{{ $donation->status == 'pending' ? '#e6a817' : '#0d6e56' }}">
                            {{ $donation->status ?? 'pending' }}
                        </span>
                    </td>
                    <td class="p-3">{{ $donation->created_at->format('M d, Y') }}</td>
                    <td class="p-3">
                        <a href="{{ route('donations.show', $donation->id) }}"
                            class="btn btn-sm btn-info me-1">
                            <i class="fa fa-eye"></i> Show
                        </a>
                        <form action="{{ route('donations.destroy', $donation->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Delete this donation?')"
                                class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center p-4 text-muted">
                        No donations yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection