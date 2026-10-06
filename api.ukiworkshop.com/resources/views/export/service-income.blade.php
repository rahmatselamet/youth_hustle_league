<!DOCTYPE html>
<html>
	<table border=1>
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
				<td colspan="17">&nbsp;</td>
			</tr>

			<tr>
				<td> <b>No</b> </td>
				<td> <b>Branch</b> </td>
				<td> <b>Facture Number</b> </td>
				<td> <b>Work Order Number</b> </td>
				<td> <b>Facture Date</b> </td>
				<td> <b>Work Order Date</b> </td>
				<td> <b>Customer</b> </td>
				<td> <b>Vehicle Number</b> </td>
				<td> <b>Odometer</b> </td>
				<td> <b>Type</b> </td>
				<td> <b>Code</b> </td>
				<td> <b>Division</b> </td>
				<td> <b>Description</b> </td>
				<td> <b>Qty</b> </td>
				<td> <b>Price</b> </td>
				<td> <b>Total</b> </td>
				<td> <b>Base Price</b> </td>
			</tr>
		</thead>
		<tbody>
			<?php $no = 1 ;?>
			@foreach($rows as $row)
				@foreach($row->services as $service)
				<tr>
					<td>{{$no}}</td>
					<td>{{$row->branch->name}}</td>
					<td>{{$row->facture->no}}</td>
					<td>{{$row->no}}</td>
					<td>{{dateformat($row->facture->date, "d/m/Y")}}</td>
					<td>{{dateformat($row->date, "d/m/Y")}}</td>
					<td>{{$row->customer_detail->name}}</td>
					<td>{{$row->vehicle_detail->vehicle_number}}</td>
					<td>{{$row->odometer_in}}</td>
					<td>Service</td>
					<td>{{$service->service_detail->code}}</td>
					<td>{{$service->service_detail->division ? $service->service_detail->division->name : "-"}}</td>
					<td>{{$service->service_detail->service_name}}</td>
					<td></td>
					<td>{{$service->service_price}}</td>
					<td>{{$service->service_price}}</td>
					<td></td>
				</tr>
				<?php $no++;?>
			@endforeach
				@foreach($row->parts as $part)
					<tr>
						<td>{{$no}}</td>
						<td>{{$row->branch->name}}</td>
						<td>{{$row->facture->no}}</td>
						<td>{{$row->no}}</td>
						<td>{{dateformat($row->facture->date, "d/m/Y")}}</td>
						<td>{{dateformat($row->date, "d/m/Y")}}</td>
						<td>{{$row->customer_detail->name}}</td>
						<td>{{$row->vehicle_detail->vehicle_number}}</td>
						<td>{{$row->odometer_in}}</td>
						<td>Part</td>
						<td>{{$part->part_detail->code}}</td>
						<td>{{$part->part_detail->division ? $part->part_detail->division->name : "-"}}</td>
						<td>{{$part->part_detail->part_name}}</td>
						<td>{{$part->qty}}</td>
						<td>{{$part->price}}</td>
						<td>{{$part->subtotal}}</td>
						<td>{{$part->part_detail->hpp}}</td>
					</tr>
					<?php $no++;?>
				@endforeach
			@endforeach
		</tbody>
	</table>
</html>
