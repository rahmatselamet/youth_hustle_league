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
            <th rowspan="2">Part Code</th>
            <th rowspan="2">Part Name</th>
            <th rowspan="2">On hand</th>
            <th rowspan="2">Waiting Delivery</th>
            <th rowspan="2">Last Supplier</th>
            <th rowspan="2">Min Stock</th>
            <th rowspan="2">Reorder Point</th>
            <th rowspan="2">Max Stock</th>
            <th rowspan="2">Stock Level</th>
            <th rowspan="2">Moving Analysis</th>
            <th colspan="2">ABC Analysis</th>
            <th rowspan="2">Type Order</th>
            {{-- <th rowspan="2">Remarks Progresive & Lot</th>
            <th rowspan="2">Cheaper</th> --}}
        </tr>
        <tr>
            <th>Revenue</th>
            <th>Quantity</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($parts as $part)
            <tr>
                <td>{{ $part->code ?? '-' }}</td>
                <td>{{ $part->part_name ?? '-' }}</td>
                <td>{{ $part->stock ?? '0' }}</td>
                <td>{{ ($part->pending_qty_sum - $part->pending_qty_receive) ?? '-' }}</td>
                <td>{{ $part->purchase_order_items[0]->purchase_order->supplier->name ?? '-' }}</td>
                <td>{{ $part->minimum_stock ?? '0' }}</td>
                <td>{{ $part->reorder_point ?? '0' }}</td>
                <td>{{ $part->maximum_stock ?? '0' }}</td>
                <td>{{ $part->stock_level ?? '0' }}</td>
                <td>{{ $part->moving_analysis ?? '-' }}</td>
                <td>{{ $part->abc_revenue ?? '-' }}</td>
                <td>{{ $part->abc_quantity ?? '-' }}</td>
                <td>{{ $part->type_order ?? '-' }}</td>
                {{-- <td>{{ $part->remark ?? '-' }}</td>
                <td>{{ $part->cheaper ?? '-' }}</td> --}}
            </tr>
        @endforeach
    </tbody>
</table>
