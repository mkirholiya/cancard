@extends('admin.adminmaster')

@section('title', 'Create Currency')

@section('admincontent')
<div class="container-fluid">

    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-0 font-size-18">Create Currency</h4>
        <a href="{{ route('admin.currencies.index') }}" class="btn btn-secondary">
            <i class="icon-mdi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.currencies.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="currency_name" class="form-label">Currency Name</label>
                            <input type="text" class="form-control @error('currency_name') is-invalid @enderror"
                                   id="currency_name" name="currency_name" value="{{ old('currency_name') }}" required>
                            @error('currency_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="code" class="form-label">Currency Code</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror"
                                   id="code" name="code" value="{{ old('code') }}" maxlength="3" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="currency_symbol" class="form-label">Currency Symbol</label>
                            <input type="text" class="form-control @error('currency_symbol') is-invalid @enderror"
                                   id="currency_symbol" name="currency_symbol" value="{{ old('currency_symbol') }}" required>
                            @error('currency_symbol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="exchange_rate" class="form-label">Exchange Rate</label>
                            <input type="number" step="0.0001" class="form-control @error('exchange_rate') is-invalid @enderror"
                                   id="exchange_rate" name="exchange_rate" value="{{ old('exchange_rate', 1.0000) }}" required>
                            @error('exchange_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="decimal_numbers" class="form-label">Decimal Numbers</label>
                            <select class="form-select @error('decimal_numbers') is-invalid @enderror"
                                    id="decimal_numbers" name="decimal_numbers" required>
                                <option value="0" {{ old('decimal_numbers') == '0' ? 'selected' : '' }}>0</option>
                                <option value="1" {{ old('decimal_numbers') == '1' ? 'selected' : '' }}>1</option>
                                <option value="2" {{ old('decimal_numbers') == '2' ? 'selected' : '' }} selected>2</option>
                                <option value="3" {{ old('decimal_numbers') == '3' ? 'selected' : '' }}>3</option>
                                <option value="4" {{ old('decimal_numbers') == '4' ? 'selected' : '' }}>4</option>
                            </select>
                            @error('decimal_numbers')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="is_active" class="form-label">Status</label>
                            <select class="form-select @error('is_active') is-invalid @enderror"
                                    id="is_active" name="is_active">
                                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-check">
                            <input class="form-check-input @error('is_default') is-invalid @enderror"
                                   type="checkbox" id="is_default" name="is_default" value="1" disabled>
                            <label class="form-check-label" for="is_default">
                                Set as Default Currency
                            </label>
                            @error('is_default')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="form-text text-muted">
                            <strong>Note:</strong> USD must remain the default currency and cannot be changed.
                        </small>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="icon-mdi-content-save"></i> Save Currency
                        </button>
                        <a href="{{ route('admin.currencies.index') }}" class="btn btn-secondary">
                            <i class="icon-mdi-cancel"></i> Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
