<x-app-layout>
    <div class="container-fluid">

        <!-- Header -->
        <div class="card mt-3">
            <div class="card-header bg-dark py-3">
                <h6 class="mb-0 text-white">Coupon List</h6>
            </div>

            <div class="card-body d-flex justify-content-end align-items-center">
                <a href="{{ route('admin.coupons.create') }}" class="btn btn-success btn-sm">New Coupon</a>
            </div>
        </div>

        <!-- Coupons Table -->
        <div class="card mt-2">
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Promo Code</th>
                                <th>Discount</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($coupons as $coupon)
                                <tr>
                                    <!-- Display promo code based on current locale -->
                                    <td>{{ $coupon->promo_code }}</td>

                                    <td>{{ $coupon->discount }}%</td>

                                    <td>
                                        @if ($coupon->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @elseif ($coupon->status == 0)
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif ($coupon->status == 2)
                                            <span class="badge bg-danger">Deactivated</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <!-- Edit Button -->
                                        <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-primary btn-sm mb-1">Edit</a>

                                        <!-- Delete Form -->
                                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm mb-1">Delete</button>
                                        </form>

                                        <!-- Status Toggle -->
                                        @if ($coupon->status == 1)
                                            <a href="{{ route('admin.coupons.status_change', $coupon->id) }}" 
                                               class="btn btn-sm btn-warning mb-1">
                                                Deactivate
                                            </a>
                                        @else
                                            <a href="{{ route('admin.coupons.status_change', $coupon->id) }}" 
                                               class="btn btn-sm btn-success mb-1">
                                                Activate
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No coupons found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-end mt-3">
                        {{ $coupons->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
