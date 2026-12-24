<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>No. Order</th>
                <th>Pelanggan</th>
                <th>Status</th>
                <th>Pembayaran</th>
                <th>Total</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><a href="{{ route('employee.orders.show', $order) }}" class="fw-bold">{{ $order->order_number }}</a></td>
                    <td>{{ $order->customer->name ?? '-' }}</td>
                    <td><span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                    <td><span class="badge text-bg-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span></td>
                    <td class="text-nowrap fw-bold">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                    <td class="text-nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>@include('employee.partials.cod-button')</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada order.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
