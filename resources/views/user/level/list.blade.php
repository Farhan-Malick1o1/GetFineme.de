@foreach ($transactions as $transaction)
    <tr>
        <td>
            <span class="text-hover-primary text-gray-600">#{{ $transaction->transaction_id }}</span>
        </td>
        <td>{{ $transaction->created_at->diffForHumans() }}</td>
        <td>{{ $transaction->details }}</td>
        @if ($transaction->type == 'credit')
            <td><span
                    class="badge badge-light-success fs-7 fw-bolder text-capitalize">{{ currencyFormat($transaction->amount) }}</span>
            </td>
        @else
            <td><span
                    class="badge badge-light-danger fs-7 fw-bolder text-capitalize">-{{ currencyFormat($transaction->amount) }}</span>
            </td>
        @endif
    </tr>
@endforeach
