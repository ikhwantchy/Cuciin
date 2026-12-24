@php $cod = $order->payments->where('payment_method', 'cod')->firstWhere('status', 'pending'); @endphp
@if($cod && in_array($order->status, ['dalam_pengantaran', 'selesai']))
    <form action="{{ route('employee.payments.mark-paid', $cod) }}" method="POST"
          onsubmit="return confirm('Uang COD Rp {{ number_format($cod->amount, 0, ',', '.') }} sudah diterima?')">
        @csrf
        <button type="submit" class="btn btn-sm btn-success text-nowrap"><i class="bi bi-check-circle"></i> Mark as Paid</button>
    </form>
@elseif($cod)
    <span class="text-muted small">COD, tagih saat diantar</span>
@else
    <span class="text-muted">-</span>
@endif
