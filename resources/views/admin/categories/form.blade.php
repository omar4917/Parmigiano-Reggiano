@extends('layouts.admin')
@section('page-title', $category ? 'Edit ' . $category->name : 'Add Category')
@section('content')
    <div class="admin-table" style="max-width:600px;">
        <form action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
            method="POST">
            @csrf
            @if($category) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-bold">Name</label>
                <input type="text" name="name" class="form-control" required
                    value="{{ old('name', $category->name ?? '') }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Slug</label>
                <input type="text" name="slug" class="form-control" required
                    value="{{ old('slug', $category->slug ?? '') }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control"
                    rows="3">{{ old('description', $category->description ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Sort Order</label>
                <input type="number" name="sort_order" class="form-control"
                    value="{{ old('sort_order', $category->sort_order ?? 0) }}">
            </div>
            <div class="form-check mb-3">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Active</label>
            </div>
            <button type="submit" class="btn-olive">{{ $category ? 'Update' : 'Create' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>
@endsection