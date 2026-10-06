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
                    @if($request->employee_id)
                    @if (isset($outcomes[0]))
                        <b>Employee : {{$outcomes[0]->outcomes->employee_detail->name}}</b>
                    @endif
                    @endif
            </td>
        </tr>


        <tr>
            <td colspan="17" align="left">
                @if($request->purpose_id)
                    @if (isset($outcomes[0]))
                        <b>Purpose : {{$outcomes[0]->outcomes->outcomePurpose->name}}</b>
                    @endif
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <th style="background-color: #D3D3D3;"><b>Date</b></th>
            <th style="background-color: #D3D3D3;"><b>Inv.Document</b></th>
            <th style="background-color: #D3D3D3;"><b>Employee</b></th>
            <th style="background-color: #D3D3D3;"><b>Description</b></th>
            <th style="background-color: #D3D3D3;"><b>Purpose</b></th>
            <th style="background-color: #D3D3D3;"><b>Source Founds</b></th>
            <th style="background-color: #D3D3D3;" align="right"><b>Total</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach($outcomes as $part)
            <tr>
                <td>{{ \Carbon\Carbon::parse($part->date)->format('Y-m-d') }}</td>
                <td>{{ $part->no }}</td>
                <td>{{ $part->outcomes->employee_detail->name }}</td>
                <td>{{ $part->outcomes->note }}</td>
                <td>{{ ($part->outcomes->outcomePurpose) ? $part->outcomes->outcomePurpose->name : '-' }}</td>
                <td>{{ ($part->wallet_detail) ? $part->wallet_detail->name : '-' }}</td>
                <td align="right">{{ $part->payment_amount }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
