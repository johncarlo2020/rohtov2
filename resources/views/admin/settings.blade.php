@extends('layouts.admin')

@section('content')
    <div class="row pt-2">
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header pb-0">
                    <h6 class="mb-0 text-uppercase font-weight-bold">Settings</h6>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <h6 class="mb-0 text-sm text-uppercase font-weight-bold">Daily Gift Limit Override</h6>
                            <span class="text-xs text-muted">Today Redeemed: <strong>{{ $todayRedeemedCount }} / {{ $dailyLimit }}</strong></span>
                        </div>
                        <form method="POST" action="{{ route('admin.daily_gift_limit.update') }}" class="d-flex align-items-center gap-2">
                            @csrf
                            <input type="number" name="daily_gift_limit" min="0" value="{{ old('daily_gift_limit', $dailyLimit) }}" class="form-control form-control-sm" style="width: 110px;" required>
                            <button type="submit" class="btn btn-primary btn-sm mb-0">Save</button>
                            <button type="submit" name="reset" value="1" class="btn btn-outline-secondary btn-sm mb-0">Reset</button>
                        </form>
                    </div>
                    @if (session('success'))
                        <div class="text-success text-xs font-weight-bold">{{ session('success') }}</div>
                    @endif
                    @error('daily_gift_limit')
                        <div class="text-danger text-xs font-weight-bold">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
@endsection
