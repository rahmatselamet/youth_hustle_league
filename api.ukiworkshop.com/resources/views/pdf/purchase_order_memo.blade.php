<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Purchase Order</title>
    <style type="text/css">
        @font-face {
            font-family: 'Montserrat';
            src: url({{ storage_path('fonts/montserrat/Montserrat-Light.ttf') }}) format("truetype");
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Montserrat';
            src: url({{ storage_path('fonts/montserrat/Montserrat-Regular.ttf') }}) format("truetype");
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Montserrat';
            src: url({{ storage_path('fonts/montserrat/Montserrat-SemiBold.ttf') }}) format("truetype");
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Montserrat';
            src: url({{ storage_path('fonts/montserrat/Montserrat-Bold.ttf') }}) format("truetype");
            font-weight: 700;
            font-style: normal;
        }

        @font-face {
            font-family: 'Roboto';
            src: url({{ storage_path('fonts/roboto/Roboto-Regular.ttf') }}) format("truetype");
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Roboto';
            src: url({{ storage_path('fonts/roboto/Roboto-Medium.ttf') }}) format("truetype");
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Roboto';
            src: url({{ storage_path('fonts/roboto/Roboto-Bold.ttf') }}) format("truetype");
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Roboto';
            src: url({{ storage_path('fonts/roboto/Roboto-Black.ttf') }}) format("truetype");
            font-weight: 700;
            font-style: normal;
        }
        @page { margin: 3px; }
        body{
            font-family: 'Roboto';
            font-size: 12px;
            font-weight: 400;
            color: #000000;
            margin: 3px;
        }

        p {
            margin: 4px 0;
        }

        .d-flex{
            display: flex;
        }
        .m-0{
            margin: 0;
        }
        .p-0{
            padding: 0;
        }
        .p-1{
            padding: .2rem .8rem;
        }

        .p-2{
            padding: .2rem 1.5rem;
        }
        .pl-1{
            padding-left: 1.5rem; 
        }


        .mb-normal{
            margin-bottom:1em;
        }

        .mb-1{
            margin-bottom:10px;
        }

        .mb-2{
            margin-bottom:6px;
        }

        .mb-3{
            margin-bottom: 3.5rem;
        }
        
        .box-title{
            text-align: center;
            font-family: 'Montserrat', sans-serif;
            letter-spacing: 2px;
            padding: 2px;
            color: #000;
            font-size: 20px;
            font-weight: 600;
            line-height: 20px;
        }
        .fs-4px{
            font-size: 4px;
        }
        .fs-5px{
            font-size: 5px;
        }
        .fs-6px{
            font-size: 6px;
        }
        .fs-8px{
            font-size: 8px;
        }
        .fs-10px{
            font-size: 10px;
        }
        .fs-12px{
            font-size: 12px;
        }
        .fs-14px{
            font-size: 14px;
        }
        .fs-16px{
            font-size: 16px;
        }
        .fs-17px{
            font-size:17px;
        }
        .fs-20px{
            font-size: 20px;
        }
        .th{
            font-family: 'Montserrat', sans-serif;
            color: #000;
            font-size: 12px;
            font-weight: 700;
            border-bottom: .5px solid #5e5e5e;
            padding: 2px 0px;
        }
        .table-border tbody td{
            border-bottom: .5px solid #5e5e5e;
            padding: 2px 0px;
            text-transform: uppercase;
            font-size: 9px;
        }
        .table-border tfoot td{
            padding: 8px 0px;
        }

        .color-dark{
            color: #000;
        }
        .color-grey{
            color: #5e5e5e;
        }

        .fw-300{
            font-weight: 300;
        }

        .fw-400{
            font-weight: 400;
        }

        .fw-500{
            font-weight: 500;
        }

        .fw-600{
            font-weight: 600;
        }

        .fw-700{
            font-weight: 700;
        }

        .td-orange{
            background: #ca6701;
            color: #fff;
            padding: 3px;
        }

        .sosmed{
            border-left: 2px solid #ca6701;
        }
        .ta-no-border{
            border:0;
            width: 182px;
        } 
    </style>

</head>

<body>

    <table width="100%">
        <tr>
            <td width="50%" valign="top">
                <img src="{{url('img/logo-dark.png')}}" alt="" width="90" height="32" />
            </td>
            <!-- <td width="50%" valign="top" align="center" style="text-align:center;">
                <span style="font-weight:700; text-decoration:underline;">
                    {{ $data->branch->name ?? '-' }}
                </span>
            </td> -->
        </tr>
    </table>

    <table width="100%" class="mb-2" cellspacing="0">
        <tr>
            <td width="40%" valign="middle" class="box-title">
                MEMO
            </td>
            <td width="5%" valign="middle">
                
            </td>
            <td width="55%" valign="middle">
                <table width="100%">
                    <tr>
                        <td valign="top" class="p-0">
                            <p class="fs-6px fw-600 m-0">PO No</p>
                            <p class='fw-600 fs-8px m-0'>{{ $data->no }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td valign="top" class="p-0">
                            <p class="fs-6px fw-600 m-0">PO Date</p>
                            <p class='fw-600 fs-8px m-0'>{{dateformat((isset($req['date']) ? $req['date'] : $data->created_at),"d/m/Y")}}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table width="100%" class="mb-1 table-border" cellspacing="0">
        <thead>
            <tr>
                <th class="th" width="75%" align='left'>Description</th>
                <th class="th" width="20%" align='right'>Qty</th>
                <th class="th" width="5%" align='right'></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data->items as $item)
                <tr>
                    <td>
                        {{ $item->part_detail->part_name }}
                        @if($item->note)
                            <p class="fs-8px">{{ $item->note }}</p>
                        @endif
                    </td>
                    <td align='right'>{{ $item->qty }}</td>
                    <td></td>
                </tr>
            @endforeach
            
        </tbody>
    </table>

    <table width="100%" cellspacing="0">
        <tr>
            <td width="50%" align="left" valign="bottom">
                <p class="color-dark fs-10px m-0 fw-600">Partman</p>
            </td>
            <td width="50%" align="right" valign="bottom">
                <p class="color-dark fs-6px m-0 fw-600">Terms and Condition</p>
                <p class="fs-6px m-0">
                    Please help with these needs,<br> if you have any questions,<br> please contact the office
                </p>
            </td>
        </tr>
    </table>
</body>

</html>
