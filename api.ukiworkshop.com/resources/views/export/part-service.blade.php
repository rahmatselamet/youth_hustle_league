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
                @if ($request->brand_id)
                    @if (isset($parts[0]))
                        <b>Brand : {{ $parts[0]->brand_name }}</b>
                    @endif
                @endif
            </td>
        </tr>


        <tr>
            <td colspan="17" align="left">
            </td>
        </tr>

        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <th>Date</th>
            <th>Document Code</th>
            <th>Division</th>
            <th>Part Code</th>
            <th>Part Name</th>
            <th>Sub Division</th>
            <th>Brand</th>
            <th align="right">Qty</th>
            <th align="right">Discount</th>
            <th align="right">Price</th>
            <th>On Hand</th>
            <th>Match</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($parts as $part)
            <tr>
                <td>{{ \Carbon\Carbon::parse($part->date)->format('Y-m-d') }}</td>
                <td>{{ $part->document_code }}</td>
                <td>{{ $part->division_name }}</td>
                <td>{{ $part->part_code }}</td>
                <td>{{ $part->part_name }}</td>
                <td>{{ $part->sub_division_name }}</td>
                <td>{{ $part->brand_name }}</td>
                <td align="right">{{ $part->qty }}</td>
                <td align="right">{{ $part->discount }}</td>
                <td align="right">{{ $part->price }}</td>
                <td>{{ $part->on_hand }}</td>
                <td>{{ $part->is_checked }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
