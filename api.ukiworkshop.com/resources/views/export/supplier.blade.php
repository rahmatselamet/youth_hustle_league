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
                @if ($request->supplier_id)
                    @if (isset($suppliers[0]))
                        <b>Supplier : {{ $suppliers[0]->supplier }}</b>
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
            <th>Due Date</th>
            <th>Type</th>
            <th>Document Code</th>
            <th>Supplier</th>
            <th align="right">Total</th>
            <th>Payment Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($suppliers as $part)
            <tr>
                <td>{{ \Carbon\Carbon::parse($part->date)->format('Y-m-d') }}</td>
                <td>{{ \Carbon\Carbon::parse($part->due_date)->format('Y-m-d') }}</td>
                <td>{{ $part->type }}</td>
                <td>'{{ $part->document_code }}</td>
                <td>{{ $part->supplier }}</td>
                <td>{{ $part->total }}</td>
                <td>{{ $part->status_display }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
