<!DOCTYPE html>
<html>
<table border=1>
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
                @if ($request->start_date_submission && $request->end_date_submission)
                    <b>Date : {{ dateformat($request->start_date_submission) }} -
                        {{ dateformat($request->end_date_submission) }}</b>
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17" align="left">
                @if ($request->brand_id)
                    <b>Manufacturer :
                        {{ isset($rows[0]->vehicle_detail->brand_detail) ? $rows[0]->vehicle_detail->brand_detail->name : '-' }}</b>
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="17">&nbsp;</td>
        </tr>

        <tr>
            {{-- Date	WO number	Manufacturer	Type	Model	Vehicle Number	SA	Foreman	Mechanics	Current Odometer --}}
            <td> <b>Date</b> </td>
            <td> <b>WO number</b> </td>
            <td> <b>Manufacturer</b> </td>
            <td> <b>Type</b> </td>
            <td> <b>Model</b> </td>
            <td> <b>Vehicle Number</b> </td>
            <td><b> Customer Phone</b></td>
            <td><b> PIC Phone</b></td>
            <td> <b>SA</b> </td>
            <td> <b>Foreman</b> </td>
            <td> <b>Mechanics</b> </td>
            <td> <b>Current Odometer</b> </td>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; ?>
        @foreach ($rows as $row)
            <tr>
                <td>{{ dateformat($row->submission_date, 'd/m/Y') }}</td>
                <td>{{ $row->no }}</td>
                <td>{{ $row->vehicle_detail->brand_detail ? $row->vehicle_detail->brand_detail->name : '-' }}</td>
                <td>{{ $row->vehicle_detail->type_detail ? $row->vehicle_detail->type_detail->name : '-' }}</td>
                <td>{{ $row->vehicle_detail->model_detail ? $row->vehicle_detail->model_detail->model : '-' }}</td>
                <td>{{ $row->vehicle_detail ? $row->vehicle_detail->vehicle_number : '-' }}</td>
                <td>{{ $row->customer->phone ?? '-' }}</td>
                <td>{{ $row->pic_phone ?? '-' }}</td>
                <td>'{{ $row->created_by ? $row->created_by->name : '-' }}</td>
                <td>{{ $row->karu_detail ? $row->karu_detail->name : '-' }}</td>
                <td>
                    @foreach ($row->assignments as $assignment)
                        {{ $assignment->mechanic->name ?? '-' }},
                    @endforeach
                </td>
                <td>{{ $row->odometer_in }}</td>

            </tr>
            <?php $no++; ?>
        @endforeach
    </tbody>
</table>

</html>
