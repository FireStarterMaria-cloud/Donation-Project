@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Campaigns</h1>
        </div>
    </div>
</div>

<div class="container py-5">

    @if(session('success'))
    <div class="alert alert-success mb-4">✅ {{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">All Campaigns</h4>
        <a href="{{ route('campaigns.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Campaign
        </a>
    </div>

    <div class="bg-light rounded p-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#0d6e56; color:#fff;">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Image</th>
                    <th class="p-3">Title</th>
                    <th class="p-3">Description</th>
                    <th class="p-3">Goal Amount</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $campaign)
                <tr>
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">
                       @if($campaign->image)
    <img src="{{ Str::startsWith($campaign->image, 'http') 
                    ? $campaign->image 
                    : asset('img/campaigns/' . $campaign->image) }}"
        style="width:60px; height:40px; object-fit:cover; border-radius:6px;"
        onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=600&q=80';">
@else
    <span class="text-muted">No image</span>
@endif
                    </td>
                    <td class="p-3">{{ $campaign->title }}</td>
                    <td class="p-3">{{ Str::limit($campaign->description, 50) }}</td>
                    <td class="p-3">${{ number_format($campaign->target_amount ?? $campaign->goal_amount) }}</td>
                    <td class="p-3">
                        <span class="badge" style="background:#0d6e56;">
                            {{ $campaign->status ?? 'active' }}
                        </span>
                    </td>
                    <td class="p-3">
                        <a href="{{ route('campaigns.show', $campaign->id) }}"
                            class="btn btn-sm btn-info me-1">
                            <i class="fa fa-eye"></i> Show
                        </a>
                        <a href="{{ route('campaigns.edit', $campaign->id) }}"
                            class="btn btn-sm btn-warning me-1">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('campaigns.destroy', $campaign->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Delete?')"
                                class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center p-4 text-muted">No campaigns yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection