<!-- Top Up Payment Form -->
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Top Up Pay</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('topups.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="reseller_id" class="form-label">Reseller Username <span class="text-danger">*</span></label>
                            <select class="form-select @error('reseller_id') is-invalid @enderror" id="reseller_id" name="reseller_id" required>
                                <option value="">Select reseller</option>
                                @foreach($resellers as $reseller)
                                    <option value="{{ $reseller->id }}" {{ old('reseller_id') == $reseller->id ? 'selected' : '' }}>
                                        {{ $reseller->code }} - {{ $reseller->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('reseller_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">TopUp Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">৳</span>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                    id="amount" name="amount" placeholder="0" required value="{{ old('amount') }}">
                            </div>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="payment_received" class="form-label">Payment Received</label>
                            <div class="input-group">
                                <span class="input-group-text">৳</span>
                                <input type="number" step="0.01" class="form-control @error('payment_received') is-invalid @enderror" 
                                    id="payment_received" name="payment_received" placeholder="0" value="{{ old('payment_received', 0) }}">
                            </div>
                            @error('payment_received')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="discount" class="form-label">Discount</label>
                            <div class="input-group">
                                <span class="input-group-text">৳</span>
                                <input type="number" step="0.01" class="form-control @error('discount') is-invalid @enderror" 
                                    id="discount" name="discount" placeholder="0" value="{{ old('discount', 0) }}">
                            </div>
                            @error('discount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="remark" class="form-label">Remark</label>
                            <textarea class="form-control @error('remark') is-invalid @enderror" 
                                id="remark" name="remark" rows="4" placeholder="Note">{{ old('remark') }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-between">
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">< Back</a>
                            <button type="submit" class="btn btn-success">+ Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection