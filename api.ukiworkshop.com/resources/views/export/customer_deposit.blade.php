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
                @if($request->start_date && $request->end_date)
                    <b>Date : {{dateformat($request->start_date)}} - {{dateformat($request->end_date)}}</b>
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17" align="left">
                    @if($request->customer_id)
                    @if (isset($customer_deposits[0]))
                        <b>Customer : {{$customer_deposits[0]->customer->name}}</b>
                    @endif
                    @endif
            </td>
        </tr>


        <tr>
            <td colspan="17" align="left">
                @if($request->status)
                    <b>Status : {{$request->status}}</b>
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>

            <th>Date</th>
            <th>Document Code</th>
            <th>Customer</th>
            <th>Description</th>
            <th align='right'>Amount</th>
            <th align='right'>Total Deposit</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($customer_deposits as $part)
            <tr>
                <td>{{ \Carbon\Carbon::parse($part->date)->format('Y-m-d') }}</td>
                <td>{{ $part->no }}</td>
                <td>{{ $part->customer->name }}</td>
                <td>{{ $part->note }}</td>
                <td align='right'>{{ $part->amount }}</td>
                <td align='right'>{{ $part->amount }}</td>
                <td>{{ $part->status }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
