<!DOCTYPE html>
<html>
<table class="table b-table">
    <thead>
        <tr>
            <th>Service</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Revenue</td>
            <td align="right">{{ $service_income }}</td>
        </tr>
        <tr>
            <td>Base Price</td>
            <td align="right">{{ $service_hpp }}</td>
        </tr>
        <tr>
            <td>Gross Profit</td>
            <td align="right">{{ $service_profit }}</td>
        </tr>
    </tbody>
    <tfoot>

    </tfoot>
</table>

<table class="table b-table">
    <thead>
        <tr>
            <th>Part</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Revenue</td>
            <td align="right">{{ $part_income }}</td>
        </tr>
        <tr>
            <td>Base Price</td>
            <td align="right">{{ $part_hpp }}</td>
        </tr>
        <tr>
            <td>Gross Profit</td>
            <td align="right">{{ $part_profit }}</td>
        </tr>
    </tbody>
    <tfoot>
    </tfoot>
</table>

<table class="table b-table">
    <tbody>

        <tr>
            <td colspan="2">
                <h3>Summary</h3>
            </td>
        </tr>


        <tr>
            <td class="text-left">Target Revenue Achieved</td>
            <td align="right">{{ number_format((($part_income + $service_income - $so_facture_part_income) / $target_revenue) * 100, 0) }} %</td>
        </tr>

        <tr>
            <td class="text-left">Total Revenue</td>
            <td align="right">{{ $part_income + $service_income }}</td>
        </tr>


        <tr>
            <td class="text-left">Gross Profit</td>
            <td class="text-left">{{ $total_profit }}</td>
        </tr>
        <tr>
            <td class="text-left">Net Profit</td>
            <td align="right">{{ $laba_bersih }}</td>
        </tr>
    </tbody>
</table>

<table class="table b-table">
    <tbody>

        <tr>
            <td colspan="2">
                <h3>Other Information</h3>
            </td>
        </tr>
        <tr>
            <td class="text-left">Total Discount</td>
            <td align="right">{{ $discount }}</td>
        </tr>
        <!-- Pembelian Part -->

        <tr>
            <td class="text-left">Purchase Part</td>
            <td align="right">{{ $total_po }}</td>
        </tr>

        <!-- Pembayaran supplier -->
        <tr>
            <td class="text-left">Supplier Payment</td>
            <td align="right">{{ $total_po_payment }}</td>
        </tr>


        <!-- Investasi Bengkel -->
        <tr>
            <td class="text-left">Branch Invesment</td>
            <td align="right">{{ $total_invest }}</td>
        </tr>

        <tr>
            <td class="text-left">Debt</td>
            <td align="right">{{ $total_hutang }}</td>
        </tr>

        <!-- Hutang Bengkel -->
        {{-- <tr>
            <td class="text-left">Hutang Bengkel</td>
            <td align="right">{{ $total_hutang }}</td>
        </tr> --}}

        <!-- Save Money Unsed -->
        <tr>
            <td class="text-left">Customer Deposit Unused</td>
            <td align="right">{{ $save_money_unused }}</td>
        </tr>

        <tr>
            <td class="text-left">Budget Limit For PO</td>
            <td align="right">{{ $anggaran }}</td>
        </tr>

        <!-- Anggaran -->
        <tr>
            <td class="text-left">New Customer</td>
            <td align="right">{{ $new_customer }}</td>
        </tr>
    </tbody>
</table>

</html>
