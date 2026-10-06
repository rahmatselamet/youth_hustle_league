<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delivery Note</title>
    <style type="text/css">
        @font-face {
            font-family: 'Montserrat';
            src: url('{{ storage_path('fonts/montserrat/Montserrat-Light.ttf') }}') format("truetype");
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Montserrat';
            src: url('{{ storage_path('fonts/montserrat/Montserrat-Regular.ttf') }}') format("truetype");
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Montserrat';
            src: url('{{ storage_path('fonts/montserrat/Montserrat-SemiBold.ttf') }}') format("truetype");
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Montserrat';
            src: url('{{ storage_path('fonts/montserrat/Montserrat-Bold.ttf') }}') format("truetype");
            font-weight: 700;
            font-style: normal;
        }

        @font-face {
            font-family: 'Roboto';
            src: url('{{ storage_path('fonts/roboto/Roboto-Regular.ttf') }}') format("truetype");
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Roboto';
            src: url('{{ storage_path('fonts/roboto/Roboto-Medium.ttf') }}') format("truetype");
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Roboto';
            src: url('{{ storage_path('fonts/roboto/Roboto-Bold.ttf') }}') format("truetype");
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Roboto';
            src: url('{{ storage_path('fonts/roboto/Roboto-Black.ttf') }}') format("truetype");
            font-weight: 700;
            font-style: normal;
        }
        .sosmed img {
            width: 7px !important;
            height: 7px !important;
            vertical-align: middle;
            margin-top: 1px; /* geser icon ke bawah */
            object-fit: contain;
        }
    </style>
    <link rel="stylesheet" href="{{url('css/pdf.css')}}">
</head>

<body>

    <table width="100%">
        <tr>
            <td width="100%" valign="middle">
                <img src="{{ $data->branch->sidebar_logo ? url('img/sidebar_logo/' . $data->branch->sidebar_logo) : url('img/logo.png') }}" alt="" width="129px" height="45px" />
            </td>
        </tr>
    </table>

    <table width="100%" class="mb-1">
        <tr>
            <td width="42%" valign="top" class="box-customer">
                <p class="m-0">
                    EXIT FOR, <br>
                    <span class="fw-600">{{ strtoupper(isset($req['name']) ? $req['name'] : $data->work_order->customer_detail->name) }}</span> <br>
                    <span class="fw-600">{{strtoupper($data->work_order->vehicle_detail->vehicle_number)}} </span>
                    <span class="fs-9px">
                        {{strtoupper($data->work_order->vehicle_detail->brand->name)}} 
                        {{strtoupper($data->work_order->vehicle_detail->type_detail->name)}}
                        {{strtoupper($data->work_order->vehicle_detail->model_detail->model)}}
                    </span>
                </p>
                <p>
                    <span class="fw-600 fs-9px">A</span> : {{ isset($req['address']) ? $req['address'] : $data->work_order->customer_detail->address }}
                </p>
                <p>
                    <span class="fw-600 fs-9px">P</span> : {{ isset($req['phone']) ? $req['phone'] : $data->work_order->customer_detail->phone }}
                </p>
            </td>
            <td width="16%" valign="top">
                
            </td>
            <td width="42%" valign="top">
                <table width="100%">
                    <tr>
                        <td colspan="3" class="p-1">
                            <h3 class="title">DELIVERY NOTE</h3>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Invoice No</label>
                            <p class="fw-600 fs-12px">{{$data->no}}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Invoice Date</label>
                            <p class="fw-600 fs-12px">{{dateformat((isset($req['date']) ? $req['date'] : $data->date),"d-m-Y")}}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Due Date</label>
                            <p class="fw-600 fs-12px">{{dateformat((isset($req['expired_at']) ? $req['expired_at'] : $data->expired_at),"d-m-Y")}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Work Order No</label>
                            <p class="fw-600 fs-12px">{{$data->work_order->no}}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Odometer</label>
                            <p class="fw-600 fs-12px">{{format_rupiah(isset($req['odometer_in']) ? $req['odometer_in'] : $data->work_order->odometer_in)}}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">SPK No</label>
                            <p class="fw-600 fs-12px">{{$data->recap ? ($data->recap->note ? $data->recap->note : "-") : "-"}}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <h1 class="xxl-title">
        THIS VEHICLE CAN PASS
    </h1>
    <table width="100%">
        <tr>
            <td width="50%" align="center" valign="bottom">
                <p class="color-dark fs-10px m-0 fw-600" style="margin-top:2rem;">Cashier</p>
            </td>
            <td width="35%" align="right" valign="bottom" style="padding-right:30px;">
                <p class="fs-8px fw-400 text-right">Location</p>
                <p class="fs-8px m-0 text-right">{{$data->branch->address}} <br> {{$data->branch->city->name}},  {{$data->branch->province->name}}</p>
            </td>
            <!-- <td width="15%" align="right" class="sosmed" valign="bottom">
                <img src="{{asset('img/sosmed.svg')}}" alt="" width="62px" height="43px" />
            </td> -->
            <td width="15%" align="right" class="sosmed" valign="bottom">
                <table style="font-size:7px; line-height:1; width:100%;">
                    <tr>
                        <td style="width:12px; padding-left:16px; padding-right:8px;">
                            <img src="{{asset('img/phone3-resize.svg')}}" alt="Phone" />
                        </td>
                        <td style="text-align:right; width:100%;">{{$data->branch->phone ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td style="width:12px; padding-left:16px; padding-right:8px;">
                            <img src="{{asset('img/wa2-resize.svg')}}" alt="WhatsApp" />
                        </td>
                        <td style="text-align:right; width:100%;">{{$data->branch->whatsapp ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td style="width:12px; padding-left:16px; padding-right:8px;">
                            <img src="{{asset('img/fb2-resize.svg')}}" alt="Facebook" />
                        </td>
                        <td style="text-align:right; width:100%;">{{$data->branch->facebook ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td style="width:12px; padding-left:16px; padding-right:8px;">
                            <img src="{{asset('img/ig2-resize.svg')}}" alt="Instagram" />
                        </td>
                        <td style="text-align:right; width:100%;">{{$data->branch->instagram ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td style="width:12px; padding-left:16px; padding-right:8px;">
                            <img src="{{asset('img/tiktok2-resize.svg')}}" alt="Tiktok" />
                        </td>
                        <td style="text-align:right; width:100%;">{{$data->branch->tiktok ?? '-'}}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
