<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<style>
    table {
        border-collapse: collapse;
    }
    td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
</style>

<body>
    <h1>IIII</h1>
    <table>

        @foreach ($branch as $b)

            @php
            $countdata = count($b->workOrderServices);
            $countdata += count($b->workOrderPart);
            @endphp

            @if ($countdata > 0)
                <tr>
                    <td rowspan="{{$countdata+1}}">{{$b->name}}</td>
                </tr>
                @php
                    $workOrderNoDisplayed = [];
                    $workOrderPartNoDisplayed = [];
                    $servicePrice = 0;
                @endphp
                @foreach ($b->workOrderServices as $key => $ws)
                    <tr>
                        @if (!in_array($ws->workOrder->no, $workOrderNoDisplayed))
                            <td>{{$ws->workOrder->no}}</td>
                            <td>{{$ws->workOrder->date}}</td>
                            <td>{{$ws->workOrder->odometer_in}}</td>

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
                        <td>{{$ws->service_name}}</td>
                        <td></td>
                        <td>{{$ws->service_price}}</td>
                        @php
                            $servicePrice += $ws->service_price;
                        @endphp
                        @if ($key == 0)
                            <td rowspan="{{$countdata}}">{{$b->total_price_sum+$b->total_part_price_sum}}</td>
                        @endif
                    </tr>
                @endforeach

                @foreach ($b->workOrderPart as $key => $ws)
                    @if ($ws->workOrder)

                    <tr>
                        @if (!in_array($ws->workOrder->no, $workOrderPartNoDisplayed))
                            <td>{{$ws->workOrder->no}}</td>
                            <td>{{$ws->workOrder->date}}</td>
                            <td>{{$ws->workOrder->odometer_in}}</td>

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
                        <td>{{$ws->part_detail->part_name}}</td>
                        <td>{{$ws->qty}}</td>
                        <td>{{$ws->price}}</td>
                    </tr>
                    @endif

                @endforeach
            @endif
        @endforeach

      </table>
</body>
</html>
