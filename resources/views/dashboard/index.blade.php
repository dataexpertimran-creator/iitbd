<!-- Dashboard View -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Dashboard</h2>
                <a href="{{ route('resellers.create') }}" class="btn btn-primary">+ Add Reseller</a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Invoices</h6>
                    <h3 class="text-primary">{{ $totalInvoices }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Ledger</h6>
                    <h3 class="text-info">৳ {{ number_format($totalCommission, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted">Commission</h6>
                    <h3 class="text-warning">-৳ {{ number_format($totalCommission, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-muted">Collected</h6>
                    <h3 class="text-success">৳ {{ number_format($totalCollected, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Reseller Summary Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Reseller Summary</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Reseller</th>
                                    <th>Status</th>
                                    <th>Clients</th>
                                    <th>Ledger</th>
                                    <th>Invoices</th>
                                    <th>Invested</th>
                                    <th>Payable</th>
                                    <th>Commission</th>
                                    <th>Collected</th>
                                    <th>Due</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($resellers as $reseller)
                                <tr>
                                    <td>
                                        <strong>{{ $reseller->name }}</strong><br>
                                        <small class="text-muted">{{ $reseller->code }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $reseller->status == 'Active' ? 'success' : 'danger' }}">
                                            {{ $reseller->status }}
                                        </span>
                                    </td>
                                    <td>0</td>
                                    <td>৳ 0.00</td>
                                    <td>{{ $reseller->topUps()->count() }}</td>
                                    <td>৳ 0.00</td>
                                    <td>৳ 0.00</td>
                                    <td class="text-success">৳ 0.00</td>
                                    <td class="text-info">৳ 0.00</td>
                                    <td class="text-danger">৳ 0.00</td>
                                    <td>
                                        <a href="{{ route('resellers.edit', $reseller) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">No resellers found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection