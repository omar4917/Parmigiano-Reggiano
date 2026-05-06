@extends('layouts.admin')
@section('page-title', 'Menu Items')
@section('content')
    <div class="admin-table">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h5 style="font-family:'Playfair Display',serif; margin:0;">All Menu Items</h5>
            <a href="{{ route('admin.items.create') }}" class="btn-olive">+ Add Item</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Available</th>
                        <th>Special</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td><img src="{{ $item->photo_path }}"
                                    style="width:50px; height:50px; border-radius:8px; object-fit:cover;"
                                    onerror="this.style.display='none'"></td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->category->name ?? '—' }}</td>
                            <td>${{ number_format($item->price, 2) }}</td>
                            <td>{!! $item->is_available ? '<span style="color:green;">✓</span>' : '<span style="color:red;">✗</span>' !!}
                            </td>
                            <td>{!! $item->is_special ? '⭐' : '' !!}</td>
                            <td>
                                <a href="{{ route('admin.items.edit', $item) }}" class="btn-olive"
                                    style="padding:4px 10px; font-size:12px;">Edit</a>
                                <form action="{{ route('admin.items.destroy', $item) }}" method="POST" style="display:inline"
                                    onsubmit="return confirm('Delete this item?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" style="font-size:12px;">×</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $items->links() }}
    </div>
@endsection