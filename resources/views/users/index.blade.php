@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Users</h1>
        </div>
    </div>
</div>

<div class="container py-5">

    @if(session('success'))
    <div class="alert alert-success mb-4">✅ {{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">All Registered Users</h4>
        <span class="badge bg-secondary fs-6">Total: {{ $users->count() }}</span>
    </div>
    

    <div class="bg-light rounded p-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <table class="table table-hover align-middle mb-0">
           <thead style="background:#0d6e56; color:#fff;">
    <tr>
        <th class="p-3">#</th>
        <th class="p-3">Name</th>
        <th class="p-3">Email</th>
        <th class="p-3">Role</th>
        <th class="p-3">Joined</th>
        <th class="p-3">Actions</th>
    </tr>
</thead>
            <tbody>
                
                @forelse($users as $user)
                <tr>
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">
                        
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:35px; height:35px; border-radius:50%; background:#0d6e56; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:14px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            

                            {{ $user->name }}
                        </div>
                    </td>
                   
                    <td class="p-3">{{ $user->email }}</td>
                    <td class="p-3">
                        <span class="badge" style="background:{{ $user->role == 'admin' ? '#0d6e56' : '#6c757d' }}">
                            {{ $user->role ?? 'user' }}
                        </span>
                    </td>
                    <td class="p-3">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="p-3">
    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-info">
        <i class="fa fa-eye"></i> Show
    </a>
</td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center p-4 text-muted">
                        No users yet.
                    </td>
                    <td class="p-3">
    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-info">
        <i class="fa fa-eye"></i> Show
    </a>
</td>
                </tr>
                @endforelse
                
            </tbody>
        </table>
    </div>
</div>

@endsection