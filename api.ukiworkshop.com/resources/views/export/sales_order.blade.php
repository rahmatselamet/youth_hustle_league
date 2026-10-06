<table>
    <thead>
        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="17" align="left"><b>{{ $title }}</b></td>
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
                @if ($request->customer_id)
                    @if (isset($sales_orders[0]))
                        <b>Customer : {{ $sales_orders[0]->sales_order->customer->name }}</b>
                    @endif
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17" align="left">
                @if ($request->status)
                    <b>Status : {{ $request->status }}</b>
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>

            <th>Date</th>
            <th>Document Code</th>
            <th>Customer</th>
            <th>Customer Type</th>
            <th>Part Code</th>
            <th>Part Name</th>
            <th>Qty</th>
            <th align="right">Base Price</th>
            <th align="right">Sell Price</th>
            <th align="right">Grand Total</th>
            <th align="right">Gross Profit</th>
            <th>Employee</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($sales_orders as $part)
            <tr>
                <td>{{ \Carbon\Carbon::parse($part->created_at)->format('Y-m-d') }}</td>
                <td><b>{{ $part->so_facture->no ?? '-' }}</b></td>
                <td>{{ $part->so_facture->customer->name ?? '-' }}</td>
                <td>{{ $part->so_facture->customer->customer_type->name ?? '-' }}</td>
                <td>{{ $part->part_detail->code ?? '-' }}</td>
                <td>{{ $part->part_detail->part_name ?? '-' }}</td>
                <td>{{ $part->qty ?? '-' }}</td>
                <td>{{ $part->part_detail->hpp }}</td>
                <td>{{ $part->price }}</td>
                <td>{{ $part->subtotal }}</td>
                <td>{{ $part->subtotal - ($part->part_detail->hpp * $part->qty) }}</td>
                <td>{{ $part->so_facture->salesOrder->pickup_by ?? '-' }}</td>
                <td>{{ $part->so_facture->status_display ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
