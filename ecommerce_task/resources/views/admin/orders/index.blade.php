@extends('admin.dashboard')
@section('content')

<div class="card">
   <div class="card-header  text-white fw-semibold" style="background:#2c3e50;">
        <h5>All Orders</h5>
    </div>

    <div class="card-body">

        <table class="table table-striped table-hover">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Total</th>
                <th>Action</th>
            </tr>

            @foreach($orders as $order)
            <tr>
                <td>{{ $loop -> iteration }}</td>
                <td>{{ $order->user->name }}</td>
                <td>₹{{ $order->total_amount }}</td>
                <td>
                    <a href="/order-details/{{ $order->id }}" class="btn btn-secondary btn-sm">
                        View
                    </a>
                </td>
            </tr>
            @endforeach
        </table>
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
