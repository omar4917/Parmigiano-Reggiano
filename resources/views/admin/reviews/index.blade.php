@extends('layouts.admin')
@section('page-title', 'Reviews')
@section('content')
    <div class="admin-table">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Approved</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reviews as $review)
                    <tr>
                        <td>{{ $review->user->name ?? $review->name }}</td>
                        <td>{{ str_repeat('⭐', $review->rating) }}</td>
                        <td style="max-width:300px;">{{ Str::limit($review->comment, 100) }}</td>
                        <td>{!! $review->is_approved ? '<span style="color:green;">✓ Approved</span>' : '<span style="color:orange;">Pending</span>' !!}
                        </td>
                        <td>{{ $review->created_at->format('d M Y') }}</td>
                        <td>
                            <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" style="display:inline">
                                @csrf @method('PATCH')<button class="btn-olive"
                                    style="padding:4px 10px; font-size:12px;">{{ $review->is_approved ? 'Unapprove' : 'Approve' }}</button>
                            </form>
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" style="display:inline"
                                onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button
                                    class="btn btn-sm btn-outline-danger" style="font-size:12px;">×</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $reviews->links() }}
    </div>
@endsection