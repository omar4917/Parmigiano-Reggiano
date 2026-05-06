@extends('layouts.admin')
@section('page-title', 'Settings')
@section('content')
    <div class="admin-table" style="max-width:700px;">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @php
                $fields = [
                    'restaurant_name' => 'Restaurant Name',
                    'restaurant_email' => 'Email',
                    'restaurant_phone' => 'Phone',
                    'restaurant_address' => 'Address',
                    'tax_rate' => 'Tax Rate (%)',
                    'delivery_fee' => 'Delivery Fee ($)',
                    'minimum_order' => 'Minimum Order ($)',
                    'currency' => 'Currency Symbol',
                ];
            @endphp
            @foreach($fields as $key => $label)
                <div class="mb-3">
                    <label class="form-label fw-bold">{{ $label }}</label>
                    <input type="text" name="{{ $key }}" class="form-control" value="{{ $settings[$key]->value ?? '' }}">
                </div>
            @endforeach
            <button type="submit" class="btn-olive">Save Settings</button>
        </form>
    </div>
@endsection