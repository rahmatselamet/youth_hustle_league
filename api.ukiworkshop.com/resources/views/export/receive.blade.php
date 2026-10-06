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
                @if ($request->type)
                    @if (isset($receives[0]))
                        <b>Type : {{ $receives[0]->type }}</b>
                    @endif
                @endif
            </td>
        </tr>


        <tr>
            <td colspan="17" align="left">
                @if ($request->status_recap)
                    @if (isset($receives[0]))
                        <b>Status Recap : {{ $receives[0]->recap_status }}</b>
                    @endif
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
            <th>Customer</th>
            <th>Vehicle Number</th>
            <th>Facture Amount</th>
            <th>SPK</th>
            <th>Status Facture Recap</th>
            <th>Payment Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($receives as $part)
            <tr>
                <td>{{ \Carbon\Carbon::parse($part->date)->format('Y-m-d') }}</td>
                <td>{{ $part->document_code }}</td>
                <td>{{ $part->type }}</td>
                <td>{{ $part->customer }}</td>
                <td>{{ $part->vehicle_number }}</td>
                <td>{{ $part->facture_amount }}</td>
                <td>{{ $part->spk }}</td>
                <td>{{ $part->recap_status }}</td>
                <td>{{ $part->payment_status }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9">No records found</td>
            </tr>
        @endforelse
    </tbody>
</table>
