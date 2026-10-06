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
                    <b>Date :{{ dateformat($request->start_date) }} - {{ dateformat($request->end_date) }}</b>
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17" align="left">
                @if ($request->customer_id)
                    @if (isset($incomes[0]))
                        <b>Customer : {{ json_decode($incomes[0]->customer)->name }}</b>
                    @endif
                @endif
            </td>
        </tr>


        <tr>
            <td colspan="17" align="left">
                @if ($request->wallet_id)
                    @if (isset($incomes[0]))
                        <b>Purpose : {{ $incomes[0]->wallet }}</b>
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

            <th>Date</th>
            <th>Inv. Document</th>
            <th>Type</th>
            <th>Customer Type</th>
            <th>Customer</th>
            <th>Vehicle Number</th>
            <th>Purpose Funds</th>
            <th>Payment Status</th>
            <th>Service</th>
            <th>Sparepart</th>
            <th align='right'>Total</th>
            <th align='right'>Total Base Price</th>
            <th align='right'>Discount</th>
            <th align='right'>Gross Profit</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($incomes as $part)
            <tr>
                <td>{{ \Carbon\Carbon::parse($part->date)->format('Y-m-d') }}</td>
                <td>{{ $part->document_code }}</td>
                <td>{{ $part->type }}</td>
                <td>{{ is_string($part->customer) ? json_decode($part->customer)->customer_type->name : '-' }}</td>
                <td>{{ is_string($part->customer) ? json_decode($part->customer)->name : $part->customer->name }}</td>
                <td>{{ $part->vehicle !== '{}' ? json_decode($part->vehicle)->vehicle_number : '-' }}</td>
                <td>
                    @if ($part->type !== 'CD')
                        @php
                            $wallet = [];
                            foreach ($part->payments as $element) {
                                $wallet[] = ($element->wallet_detail) ? $element->wallet_detail->name : '';
                            }
                        @endphp
                        {{ implode(', ', $wallet) }}
                    @else
                        {{ $part->wallet_name }}
                    @endif
                </td>
                <td>{{ $part->status }}</td>
                <td>{{ $part->total_service_price }}</td>

                <td>{{ $part->total_part_price }}</td>
                <td>{{ $part->total }}</td>

                <td>{{ $part->total_hpp_price }}</td>
                <td>{{ (float)$part->discount + (float)$part->discount_service + (float)$part->discount_part }}</td>
                <td>{{ $part->total - $part->total_hpp_price }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
