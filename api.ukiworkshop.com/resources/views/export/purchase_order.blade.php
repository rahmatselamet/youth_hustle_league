<table>
    <thead>
        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="17" align="left"><b>{{ $title }}</b></td>
        </tr>
        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="17" align="left">
                @if ($request->start_date && $request->end_date)
                    <b>Date : {{ dateformat($request->start_date) }} - {{ dateformat($request->end_date) }}</b>
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17" align="left">
                @if ($request->supplier_id)
                    @if (isset($purchase_order_items[0]))
                        <b>Supplier : {{ $purchase_order_items[0]->purchase_order->supplier->name }}</b>
                    @endif
                @endif
            </td>
        </tr>


        <tr>
            <td colspan="17" align="left">
                @if ($request->status_receive)
                    <b>Status Receive : {{ $request->status_receive }}</b>
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17" align="left">
                @if ($request->status_payment)
                    <b>Status Payment : {{ $request->status_payment }}</b>
                @endif
            </td>
        </tr>
        <tr>
            <th>Date</th>
            <th>Document Code</th>
            <th>Part Code</th>
            <th>Part Name</th>
            <th>Qty</th>
            <th>Price Buy</th>
            <th>Total</th>
            <th>Supplier</th>
            <th>Price Sell</th>
            <th>Status Received</th>
            <th>Status Payment</th>
            <th>Match</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($purchase_order_items as $item)
            <tr>
                <td>{{ dateformat($item->purchase_order->date) }}</td>
                <td>{{ $item->purchase_order->no }}</td>
                <td>{{ $item->part->code ?? '-' }}</td>
                <td>{{ $item->part->part_name ?? '-' }}</td>
                <td>{{ $item->facture_qty ?? '-' }}</td>
                <td>{{ $item->facture_price ?? '-' }}</td>
                <td>{{ $item->facture_qty * $item->facture_price ?? '-' }}</td>

                <td>{{ $item->purchase_order->supplier_detail->name ?? '-' }}</td>
                <td>{{ $item->facture_sell_price ?? '-' }}</td>
                <td>{{ $item->purchase_order->status_display ?? '-' }}</td>
                <td>{{ $item->receive_status ?? '-' }}</td>
                <td>{{ $item->is_checked ? 'Yes' : 'No' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
