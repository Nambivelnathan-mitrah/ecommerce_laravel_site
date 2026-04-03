@extends('admin.dashboard')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 w-100">
        <h3 class="fw-bold"><i class="fa-solid fa-bag-shopping"></i> Product List</h3>
        <a href="/admin/products/create" class="btn btn-secondary">
            + Add Product
        </a>
    </div>

     <div class="card shadow-sm mb-4">
        <div class="card-body ">

            <table id="example"  class="table table-hover table-striped align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                       

                        <td>
                        <img src="{{ asset('storage/'.$product->image) }}" width="30">
                        </td>

                        <td class="fw-semibold">{{ $product->name }}</td>

                        <td>
                            <span class="badge bg-secondary">
                                {{ $product->sku }}
                            </span>
                        </td>

                        <td>₹ {{ number_format($product->price, 2) }}</td>

                        <td>
                            @if($product->stock > 10)
                                <span class="badge bg-success">In Stock</span>
                            @elseif($product->stock > 0)
                                <span class="badge bg-warning text-dark">Low</span>
                            @else
                                <span class="badge bg-danger">Out of Stock</span>
                            @endif
                        </td>
                        <td>{{ $product->category->name ?? 'N/A' }}</td>

                    <td>
                    <a href="/admin/products/edit/{{ $product->id }}"  class="btn btn-warning btn-sm">Edit</a>
                    <a href="/admin/products/delete/{{ $product->id }}"  class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')"> Delete</a>
                    </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No products found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#example').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            responsive: true,
            language: {
                search: " Search Users:",
                lengthMenu: "Show _MENU_ users",
                info: "Showing _START_ to _END_ of _TOTAL_ users",
                paginate: {
                    next: "Next",
                    previous: "Prev"
                }
            }
        });
    });
</script>
@endpush