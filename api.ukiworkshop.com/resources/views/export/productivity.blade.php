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

            <th>Employee</th>
            <th>Position</th>
            <th>Amount Vehicle</th>
            <th>Amount Service</th>
            <th>Checklist Order</th>
            <th>Approval</th>
            <th>Customer Satisfaction</th>
            <th>Unit Return</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $part)
            <tr>
                <td>{{ $part->name ? $part->name : '-' }}</td>
                <td>{{ $part->role->name ? $part->role->name : '-' }}</td>
                <td>{{ round($part->amount_vehicle, 2) ? round($part->amount_vehicle, 2) : '0' }}</td>
                <td>{{ round($part->amount_service, 2) ? round($part->amount_service, 2) : '0' }}</td>
                <td>{{ $part->checklist_order ? $part->checklist_order : '0' }}</td>
                <td>{{ $part->approval ? $part->approval : '0' }}</td>
                <td>{{ $part->rating ? $part->rating : '0' }}</td>
                <td>{{ $part->unit_return ? $part->unit_return : '0' }}</td>
            </tr>
        @endforeach


        <!-- CASHIER -->
        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="17" align="left"><b>Cashier</b></td>
        </tr>
        <tr>
            <th>Employee</th>
            <th>Position</th>
            <th>Budget Outcome</th>
            <th>Ar Payment</th>
            <th>Debt Payment</th>
            <th>No Void Payment</th>
        </tr>

        @foreach ($cashier as $part)
            <tr>
                <td>{{ $part->name ? $part->name : '-' }}</td>
                <td>{{ $part->role->name ? $part->role->name : '-' }}</td>
                <td>{{ $part->budget_outcome ? $part->budget_outcome : '0' }}</td>
                <td>{{ round($part->ar_payment, 2) ? round($part->ar_payment, 2) : '0' }}</td>
                <td>{{ round($part->debt_payment, 2) ? round($part->debt_payment, 2) : '0' }}</td>
                <td>{{ round($part->no_void_payment, 2) ? round($part->no_void_payment, 2) : '0' }}</td>
            </tr>
        @endforeach


        <!-- ADMIN -->
        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="17" align="left"><b>Admin</b></td>
        </tr>
        <tr>
            <th>Employee</th>
            <th>Position</th>
            <th>Facture Recap</th>
            <th>Recap Send</th>
            <th>Daily Opname Balance</th>
            <th>Purchase Order Check</th>
        </tr>

        @foreach ($admin as $part)
            <tr>
                <td>{{ $part->name ? $part->name : '-' }}</td>
                <td>{{ $part->role->name ? $part->role->name : '-' }}</td>
                <td>{{ round($part->facture_recap, 2) ? round($part->facture_recap, 2) : '0' }}</td>
                <td>{{ round($part->recap_send, 2) ? round($part->recap_send, 2) : '0' }}</td>
                <td>{{ round($part->daily_opname_balance, 2) ? round($part->daily_opname_balance, 2) : '0' }}</td>
                <td>{{ round($part->po_checked, 2) ? round($part->po_checked, 2) : '0' }}</td>
            </tr>
        @endforeach

        {{-- PARTMAN --}}
        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="17" align="left"><b>Partman</b></td>
        </tr>
        <tr>
            <th>Employee</th>
            <th>Position</th>
            <th>Supply Of Goods</th>
            <th>Cancel Facture</th>
            <th>Daily Opname Balance</th>
            <th>Purchase Order Check</th>
        </tr>

        @foreach ($partman as $part)
            <tr>
                <td>{{ $part->name ? $part->name : '-' }}</td>
                <td>{{ $part->role->name ? $part->role->name : '-' }}</td>
                <td>{{ round($part->supply_of_goods, 2) ? round($part->supply_of_goods, 2) : '0' }}</td>
                <td>{{ round($part->cancel_facture, 2) ? round($part->cancel_facture, 2) : '0' }}</td>
                <td>{{ round($part->daily_opname_balance, 2) ? round($part->daily_opname_balance, 2) : '0' }}</td>
                <td>{{ round($part->po_checked, 2) ? round($part->po_checked, 2) : '0' }}</td>
            </tr>
        @endforeach

        {{-- KABENG --}}
        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="17" align="left"><b>Workshop Head</b></td>
        </tr>
        <tr>
            <th>Employee</th>
            <th>Position</th>
            <th>Unit Entry</th>
            <th>Customer Satisfaction</th>
            <th>Employee Performance</th>
            <th>Nett Profit (Month)</th>
        </tr>

        @foreach ($kabeng as $part)
            <tr>
                <td>{{ $part->name ? $part->name : '-' }}</td>
                <td>{{ $part->role_name ? $part->role_name : '-' }}</td>
                <td>{{ round($part->unit_entry, 2) ? round($part->unit_entry, 2) : '0' }}</td>
                <td>{{ $part->wo_rating ? round($part->wo_rating / 4.5,0) : '0' }}</td>
                <td>{{ round($part->employee_performance/100, 2) ? round($part->employee_performance/100, 2) : '0' }}</td>
                <td>{{ round($part->nett_profit, 2) ? round($part->nett_profit, 2) : '0' }}</td>
            </tr>
        @endforeach

    </tbody>
</table>
