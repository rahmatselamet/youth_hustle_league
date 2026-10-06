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
				<td> <b>No</b> </td>
				<td> <b>Code</b> </td>
				<td> <b>Name</b> </td>
				<td> <b>On Hand</b> </td>
				<td> <b>Base Price</b> </td>
				<td> <b>Price</b> </td>
			</tr>
		</thead>
		<tbody>
			<?php $no = 1 ;?>
			@foreach($rows as $row)
				<tr>
					<td>{{$no}}</td>
					<td>'{{$row->code}}</td>
					<td>{{$row->part_name}}</td>
					<td>{{$row->stock}}</td>
					<td>{{$row->hpp}}</td>
					<td>{{$row->price}}</td>
				</tr>
				<?php $no++;?>
			@endforeach
		</tbody>
	</table>
</html>