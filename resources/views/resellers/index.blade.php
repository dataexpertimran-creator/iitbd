<!-- Resellers List View -->
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Resellers</h2>
    <a href="{{ route('resellers.create') }}" class="btn btn-primary">+ Add Reseller</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Commission %</th>
                        <th>Balance</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resellers as $reseller)
                    <tr>
                        <td><strong>{{ $reseller->code }}</strong></td>
                        <td>{{ $reseller->name }}</td>
                        <td>{{ $reseller->email }}</td>
                        <td>{{ $reseller->phone }}</td>
                        <td>
                            <span class="badge bg-{{ $reseller->status == 'Active' ? 'success' : ($reseller->status == 'Inactive' ? 'warning' : 'danger') }}">
                                {{ $reseller->status }}
                            </span>
                        </td>
                        <td>{{ $reseller->commission_percentage }}%</td>
                        <td>৳ {{ number_format($reseller->opening_balance, 2) }}</td>
                        <td>
                            <a href="{{ route('resellers.edit', $reseller) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">No resellers found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $resellers->links() }}
</div>
@endsection