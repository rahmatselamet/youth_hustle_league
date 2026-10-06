<!DOCTYPE html>
<html>
	<table border=1>
		<thead>
			<tr>
				<td>Date</td>
                <td>{{ $date }}</td>
			</tr>
            <tr>
                <td></td>
            </tr>

			<tr>
				<td><b>Revenue</b></td>
			</tr>



		</thead>
		<tbody>
            <tr>
                <th>Type</th>
                <th>No Document</th>
                <th>Description</th>
                <th>Payment Type</th>
                <th align="right">Amount</th>
            </tr>
            @php
                $revenueCash = 0;
                $revenueCashless = 0;
            @endphp
            @foreach ($revenue as $item)
                    @php
                    try {
                        if ($item->type == "WALLET" && $item->type_payment == "T") {
                            $walletType = json_decode($item->wallet_destination)->type;
                        } else {
                            $walletType = json_decode($item->wallet)->type;
                        }
                    } catch (Exception $e) {
                        $walletType = '-';
                    }
                @endphp

                <tr>
                    <td>{{ $item->type }}</td>
                    <td>{{ $item->document_code }}</td>
                    <td>{{ $item->description }} Customer: {{ $item->customer }} <br> Vehicle Number: {{ $item->vehicle_number }}
                    </td>
                    <td>{{ $walletType }}</td>
                    <td align="right">{{ $item->total }}</td>
                </tr>

                @php
                    if ($walletType == "cash") {
                        $revenueCash += $item->total;
                    } else if ($walletType == "cashless") {
                        $revenueCashless += $item->total;
                    }
                @endphp
            @endforeach

            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>

            <tr>
                <td><b>Outcome</b></td>
            </tr>
            <tr>
                <th>Type</th>
                <th>No Document</th>
                <th>Description</th>
                <th>Payment Type</th>
                <th align="right">Amount</th>
            </tr>

            @php
                $outcomeCash = 0;
                $outcomeCashless = 0;
            @endphp

            @foreach ($outcome as $item)
            <tr>
                <td>{{ $item->type }}</td>
                <td>{{ $item->document_code }}</td>
                <td>{{ $item->description }} Supplier: {{ $item->supplier }}</td>
                <td>{{ $item->wallet->type }}</td>
                <td align="right">{{ $item->total }}</td>
            </tr>

            @php
                if ($item->wallet->type == "cash") {
                    $outcomeCash += $item->total;
                } else if ($item->wallet->type == "cashless") {
                    $outcomeCashless += $item->total;
                }
            @endphp
            @endforeach

            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>

            <tr><td><b>Summary</b></td></tr>
            <tr>
                <th>Wallet Name</th>
                <th align="right">Total Revenue</th>
                <th align="right">Total Outcome</th>
                <th align="right">Result</th>
                <th align="right">Balance</th>
            </tr>

            @foreach ($summary as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td align="right">{{ $item['cashFlow_sum'] }}</td>
                <td align="right">{{ $item['cashFlow_outcome'] }}</td>
                <td align="right">{{ $item['cashFlow_sum'] - $item['cashFlow_outcome'] }}</td>
                <td align="right">{{ $item['last_saldo'] + ($item['cashFlow_sum'] - $item['cashFlow_outcome']) }}</td>
            </tr>
            @endforeach

            <tr>
                <td colspan="4" align="center"><b>+</b></td>
            </tr>
            <tr>
                <td colspan="2">Revenue Cash</td>
                <td align="right" colspan="2">{{ $revenueCash }}</td>
            </tr>
            <tr>
                <td colspan="2">Revenue Cashless</td>
                <td align="right" colspan="2">{{ $revenueCashless }}</td>
            </tr>

            <tr>
                <td colspan="4" align="center"><b>-</b></td>
            </tr>
            <tr>
                <td colspan="2">Outcome Cash</td>
                <td align="right" colspan="2">{{ $outcomeCash }}</td>
            </tr>
            <tr>
                <td colspan="2">Outcome Cashless</td>
                <td align="right" colspan="2">{{ $outcomeCashless }}</td>
            </tr>


		</tbody>
	</table>
</html>
