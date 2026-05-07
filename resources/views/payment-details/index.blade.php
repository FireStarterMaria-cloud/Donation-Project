@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Payment Details</h1>
        </div>
    </div>
</div>

<div class="container py-5">

    @if(session('success'))
    <div class="alert alert-success mb-4">✅ {{ session('success') }}</div>
    @endif

    <h4 class="mb-4">All Payment Records</h4>

    <div class="bg-light rounded p-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <table class="table table-hover align-middle mb-0">
            <thead style="background:#0d6e56; color:#fff;">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Donation ID</th>
                    <th class="p-3">Transaction ID</th>
                    <th class="p-3">Gateway</th>
                    <th class="p-3">Currency</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3">#{{ $payment->donation_id }}</td>
                    <td class="p-3">{{ $payment->transaction_id ?? '-' }}</td>
                    <td class="p-3">{{ $payment->gateway ?? '-' }}</td>
                    <td class="p-3">{{ $payment->currency ?? '-' }}</td>
                    <td class="p-3">
                        <span class="badge" style="background: {{ $payment->status == 'success' ? '#0d6e56' : ($payment->status == 'pending' ? '#e6a817' : '#dc3545') }}">
                            {{ $payment->status ?? 'pending' }}
                        </span>
                    </td>
                    <td class="p-3">{{ $payment->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center p-4 text-muted">
                        No payment records yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection