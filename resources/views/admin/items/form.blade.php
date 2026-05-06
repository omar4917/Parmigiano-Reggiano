@extends('layouts.admin')
@section('page-title', $item ? 'Edit ' . $item->name : 'Add Menu Item')
@section('content')
    <div class="admin-table" style="max-width:700px;">
        <form action="{{ $item ? route('admin.items.update', $item) : route('admin.items.store') }}" method="POST">
            @csrf
            @if($item) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-bold">Category</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Name</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name', $item->name ?? '') }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control"
                    rows="3">{{ old('description', $item->description ?? '') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Price ($)</label>
                    <input type="number" name="price" class="form-control" step="0.01" required
                        value="{{ old('price', $item->price ?? '') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Discount Price ($)</label>
                    <input type="number" name="discount_price" class="form-control" step="0.01"
                        value="{{ old('discount_price', $item->discount_price ?? '') }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Photo URL</label>
                <input type="url" name="photo_path" class="form-control"
                    value="{{ old('photo_path', $item->photo_path ?? '') }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Sort Order</label>
                <input type="number" name="sort_order" class="form-control"
                    value="{{ old('sort_order', $item->sort_order ?? 0) }}">
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <div class="form-check">
                        <input type="hidden" name="is_available" value="0">
                        <input class="form-check-input" type="checkbox" name="is_available" value="1" id="is_available" {{ old('is_available', $item->is_available ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_available">Available</label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-check">
                        <input type="hidden" name="is_special" value="0">
                        <input class="form-check-input" type="checkbox" name="is_special" value="1" id="is_special" {{ old('is_special', $item->is_special ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_special">Daily Special ⭐</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn-olive">{{ $item ? 'Update Item' : 'Create Item' }}</button>
            <a href="{{ route('admin.items.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>
@endsection