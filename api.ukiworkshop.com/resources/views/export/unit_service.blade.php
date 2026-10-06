<!DOCTYPE html>
<html>
<table border=1>
    <thead>
        <tr>
            <td>Vehicle Code</td>
            <td>:</td>
            <td>{{ $vehicle->code }}</td>
            <td></td>

            <td>Name</td>
            <td>:</td>
            <td>{{ $vehicle->customer->name }}</td>
        </tr>

        <tr>
            <td>Vehicle Number</td>
            <td>:</td>
            <td>{{ $vehicle->vehicle_number }}</td>
            <td></td>

            <td>Address</td>
            <td>:</td>
            <td>{{ $vehicle->customer->address }}</td>
        </tr>
        <tr>
            <td>Brand</td>
            <td>:</td>
            <td>{{ $vehicle->brand_detail !== null ? $vehicle->brand_detail->name : '-' }}</td>
            <td></td>

            <td>City</td>
            <td>:</td>
            <td>{{ $vehicle->customer->city->name }}</td>
        </tr>
        <tr>
            <td>Type</td>
            <td>:</td>
            <td>{{ $vehicle->type_detail !== null ? $vehicle->type_detail->name : '-' }}</td>
            <td></td>

            <td>HP</td>
            <td>:</td>
            <td>{{ $vehicle->customer->phone }}</td>
        </tr>

        <tr>
            <td>Model</td>
            <td>:</td>
            <td>{{ $vehicle->model_detail !== null ? $vehicle->model_detail->model : '-' }}</td>
            <td></td>

            <td>Email</td>
            <td>:</td>
            <td>{{ $vehicle->customer->email }}</td>
            <td></td>
        </tr>

        <tr>
            <td>Chassis Number</td>
            <td>:</td>
            <td>{{ $vehicle->chassis_number }}</td>
            <td></td>
        </tr>
        <tr>
            <td>Engine Number</td>
            <td>:</td>
            <td>{{ $vehicle->engine_number }}</td>
            <td></td>
        </tr>
        <tr>
            <td>CC</td>
            <td>:</td>
            <td>{{ $vehicle->model_detail !== null ? $vehicle->model_detail->cc : '-' }}</td>
            <td></td>
        </tr>
        <tr>
            <td>Cylinder</td>
            <td>:</td>
            <td>{{ $vehicle->model_detail !== null ? $vehicle->model_detail->cylinder : '-' }}</td>
            <td></td>
        </tr>
        <tr>
            <td>Year</td>
            <td>:</td>
            <td>{{ $vehicle->year_production !== null ? $vehicle->year_production : '-' }}</td>
            <td></td>
        </tr>
        <tr>
            <td>Transmission</td>
            <td>:</td>
            <td>{{ $vehicle->transmission }}</td>
            <td></td>
        </tr>
        <tr>
            <td>Colour</td>
            <td>:</td>
            <td>{{ $vehicle->color_detail !== null ? $vehicle->color_detail->name : '-' }}</td>
            <td></td>
        </tr>
        <tr>
            <td>Date Vehicle Registration</td>
            <td>:</td>
            <td>{{ $vehicle->stnk_date }}</td>
            <td></td>
        </tr>

        <tr>
            <td></td>
        </tr>

        <tr>
            <th rowspan="2">Branch</th>
            <th rowspan="2">No. WO</th>
            <th rowspan="2">Date WO</th>
            <th rowspan="2">Odometer</th>
            <th colspan="3" align="center">Work Order</th>
            <th rowspan="2">Amount</th>
            <th rowspan="2">Total</th>
        </tr>
        <tr>
            <th>Division</th>
            <th>Description</th>
            <th>QTY</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($branch as $b)
            @php
                $countdata = count($b->workOrderServices);
                $countdata += count($b->workOrderPart);
            @endphp

            @if ($countdata > 0)
                <tr>
                    <td rowspan="{{ $countdata + 1 }}">{{ $b->name }}</td>
                </tr>
                @php
                    $workOrderNoDisplayed = [];
                    $workOrderNoDisplayed2 = [];
                    $workOrderPartNoDisplayed = [];
                    $workOrderPartNoDisplayed2 = [];
                    $allOrderNo = [];
                    $allOrderPart = [];
                    $serviceSum = [];
                    $partSum = [];
                    $servicePrice = 0;
                @endphp

                @foreach ($b->workOrderServices as $key => $ws)
                    @php
                        $allOrderNo[] = $ws->workOrder->no;
                        if (!isset($serviceSum[$ws->workOrder->no])) {
                            $serviceSum[$ws->workOrder->no] = ['price' => 0];
                        }
                        $serviceSum[$ws->workOrder->no]['price'] += $ws->service_price;
                    @endphp
                @endforeach

                @foreach ($b->workOrderPart as $key => $ws)
                    @php
                        $allOrderPart[] = $ws->workOrder->no;
                        if (!isset($partSum[$ws->workOrder->no])) {
                            $partSum[$ws->workOrder->no] = ['price' => 0];
                        }
                        $partSum[$ws->workOrder->no]['price'] += $ws->price * $ws->qty;
                    @endphp
                @endforeach


                @foreach ($b->workOrderServices as $key => $ws)
                    <tr>
                        @if (!in_array($ws->workOrder->no, $workOrderNoDisplayed))
                            <td>{{ $ws->workOrder->no }}</td>
                            <td>{{ $ws->workOrder->date }}</td>
                            <td>{{ $ws->workOrder->odometer_in }}</td>

                            @php
                                $workOrderNoDisplayed[] = $ws->workOrder->no;
                                $workOrderDateDisplayed[] = $ws->workOrder->date;
                                $workOrderOdometerInDisplayed[] = $ws->workOrder->odometer_in;
                            @endphp
                        @else
                            <td></td>
                            <td></td>
                            <td></td>
                        @endif
                        <td>Jasa</td>
                        <td>{{ $ws->service_name }}</td>
                        <td></td>
                        <td>{{ $ws->service_price }}</td>
                        @php
                            $servicePrice += $ws->service_price;
                        @endphp

                        @if (!in_array($ws->workOrder->no, $workOrderNoDisplayed2))
                            @php
                                $countValues = array_count_values($allOrderNo);
                                $number = isset($countValues[$ws->workOrder->no])
                                    ? $countValues[$ws->workOrder->no]
                                    : 0;
                            @endphp
                            <td rowspan="{{ $number }}">{{ $serviceSum[$ws->workOrder->no]['price'] }}</td>
                            @php
                                $workOrderNoDisplayed2[] = $ws->workOrder->no;
                            @endphp
                        @endif
                    </tr>
                @endforeach

                @foreach ($b->workOrderPart as $key => $ws)
                    @if ($ws->workOrder)
                        <tr>
                            @if (!in_array($ws->workOrder->no, $workOrderPartNoDisplayed))
                                <td>{{ $ws->workOrder->no }}</td>
                                <td>{{ $ws->workOrder->date }}</td>
                                <td>{{ $ws->workOrder->odometer_in }}</td>

                                @php
                                    $workOrderPartNoDisplayed[] = $ws->workOrder->no;
                                    $workOrderPartDateDisplayed[] = $ws->workOrder->date;
                                    $workOrderPartOdometerInDisplayed[] = $ws->workOrder->odometer_in;
                                @endphp
                            @else
                                <td></td>
                                <td></td>
                                <td></td>
                            @endif
                            <td>Part</td>
                            <td>{{ $ws->part_detail->part_name }}</td>
                            <td>{{ $ws->qty }}</td>
                            <td>{{ $ws->price }}</td>

                            @if (!in_array($ws->workOrder->no, $workOrderPartNoDisplayed2))
                                @php
                                    $countValues = array_count_values($allOrderPart);
                                    $number = isset($countValues[$ws->workOrder->no])
                                        ? $countValues[$ws->workOrder->no]
                                        : 0;
                                @endphp
                                <td rowspan="{{ $number }}">{{ $partSum[$ws->workOrder->no]['price'] }}</td>
                                @php
                                    $workOrderPartNoDisplayed2[] = $ws->workOrder->no;
                                @endphp
                            @endif
                        </tr>
                    @endif
                @endforeach
            @endif
        @endforeach
    </tbody>
</table>

</html>
