@extends('layouts.admin')
@section('page-title', 'Categories')
@section('content')
    <div class="admin-table">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h5 style="font-family:'Playfair Display',serif; margin:0;">All Categories</h5>
            <a href="{{ route('admin.categories.create') }}" class="btn-olive">+ Add Category</a>
        </div>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Items</th>
                    <th>Active</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                    <tr>
                        <td><strong>{{ $cat->name }}</strong></td>
                        <td><code>{{ $cat->slug }}</code></td>
                        <td>{{ $cat->menu_items_count }}</td>
                        <td>{!! $cat->is_active ? '<span style="color:green;">✓</span>' : '<span style="color:red;">✗</span>' !!}
                        </td>
                        <td>{{ $cat->sort_order }}</td>
                        <td>
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn-olive"
                                style="padding:4px 10px; font-size:12px;">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" style="display:inline"
                                onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button
                                    class="btn btn-sm btn-outline-danger" style="font-size:12px;">×</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection