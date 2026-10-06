<table>
    <thead>

        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="17" align="left"><b>{{$title}}</b></td>
        </tr>
        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>

        <tr>
            <td colspan="17" align="left">
                    @if($request->brand_id)
                    @if (isset($parts[0]))
                        <b>Brand : {{$parts[0]->brand->name}}</b>
                    @endif
                    @endif
            </td>
        </tr>


        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <th>Divisi</th>
            <th>Part code</th>
            <th>Part name</th>
            <th>Brand</th>
            <th align="right">Qty</th>
            <th align="right">Base Price</th>
            <th align="right">Sell Price</th>
            <th>Location 1</th>
            <th>Location 2</th>
            <th>Total Base Price</th>
            <th>Total Sell Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach($parts as $part)
            <tr>
                <td>{{ $part->division ? $part->division->name : "-" }}</td>
                <td>{{ "'$part->code" ?? "-" }}</td>
                <td>{{ $part->part_name ?? "-" }}</td>
                <td>{{ $part->merk ?? "-" }}</td>
                <td align="right">{{ $part->stock ?? "-" }}</td>
                <td align="right">{{ $part->hpp ?? "-" }}</td>
                <td align="right">{{ $part->price ?? "-" }}</td>
                <td>{{ $part->location_1 ?? "-" }}</td>
                <td>{{ $part->location_2 ?? "-" }}</td>
                <td align="right">{{ $part->stock * $part->hpp }}</td>
                <td align="right">{{ $part->stock * $part->price }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
