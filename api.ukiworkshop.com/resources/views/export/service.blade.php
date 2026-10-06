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
                    @if($request->division_id)
                    @if (isset($services[0]))
                        <b>Division : {{$services[0]->service->division->name}}</b>
                    @endif
                    @endif
            </td>
        </tr>


        <tr>
            <td colspan="17" align="left">
            </td>
        </tr>

        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>
        <tr>
            <th>Date</th>
            <th>WO number</th>
            <th>Manufacturer</th>
            <th>Type</th>
            <th>Model</th>
            <th>Vehicle Number</th>
            <th>Divison</th>
            <th>Name</th>
            <th align="right">Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach($services as $part)
            <tr>
                <td>{{ \Carbon\Carbon::parse($part->created_at)->format('Y-m-d') }}</td>
                <td>{{ $part->workOrder->no }}</td>
                <td>{{ $part->workOrder->vehicle->brand_detail->name ?? "-" }}</td>
                <td>{{ $part->workOrder->vehicle->type_detail->name }}</td>
                <td>{{ $part->workOrder->vehicle->model_detail->model }}</td>
                <td>{{ $part->workOrder->vehicle->vehicle_number }}</td>
                <td>{{ ($part->service->division)?$part->service->division->name:'-' }}</td>
                <td>{{ $part->service_name }}</td>
                <td>{{ ($part->facture_service_price == null) ? $part->service_price : $part->facture_service_price }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
