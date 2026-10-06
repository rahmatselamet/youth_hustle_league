<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Barcode</th>
            <th>Code</th> <!-- tambahan code -->
            <th>Name</th>
            <th>HPP</th>
            <th>Sell Price</th>
            <th>Partshop Price</th>
            <th>Workshop Price</th>
            <th>Maximum Discount</th>
            <th>Type Order</th>
            <th>Remark</th>
            <th>Cheaper</th>
            <th>Correction Price</th> <!-- tambahan code -->
            <th>Branch ID</th>
        </tr>
    </thead>
    <tbody>
        @foreach($parts as $part)
            <tr>
                <td>{{ $part->id }}</td>
                <td>{{ $part->barcode }}</td>
                <td>{{ $part->code }}</td> <!-- tambahan code -->
                <td>{{ $part->part_name }}</td>
                <td>{{ $part->hpp }}</td>
                <td>{{ $part->price }}</td>
                <td>{{ $part->price_partshop }}</td>
                <td>{{ $part->price_workshop }}</td>
                <td>{{ $part->maximum_discount }}</td>
                <td>{{ $part->type_order }}</td>
                <td>{{ $part->remark }}</td>
                <td>{{ $part->cheaper }}</td>
                <td>{{ $part->correction_price }}</td> <!-- tambahan code -->
                <td>{{ $part->branch_id }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
