<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Work Order</title>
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

    <table width="100%" class="mb-0">
        <tr>
            <td width="42%" valign="middle" class="box-customer">
                <div>
                    <p class="m-0">
                        Dear, <br>
                        <span class="fw-600">{{strtoupper(isset($req['name']) ? $req['name'] : $data->customer->name)}}</span> <br>
                        <span class="fw-600">{{strtoupper($data->vehicle_detail->vehicle_number)}} </span>
                        <span class="fs-9px">
                            {{strtoupper($data->vehicle_detail->brand->name)}} 
                            {{strtoupper($data->vehicle_detail->type_detail->name)}}
                            {{strtoupper($data->vehicle_detail->model_detail->model)}}
                        </span>
                    </p>
                    <p>
                        <span class="fw-600 fs-9px">A</span> : {{ isset($req['address']) ? trimString($req['address'], 74) : trimString($data->customer->address, 74) }} 
                    </p>
                    <p>
                        <span class="fw-600 fs-9px">P</span> : {{ isset($req['phone']) ? $req['phone'] : $data->customer->phone }}
                    </p>
                </div>
            </td>
            <td width="16%" valign="top">
                
            </td>
            <td width="42%" valign="top">
                <table width="100%">
                    <tr>
                        <td colspan="3" class="p-0">
                            <h3 class="title">WORK ORDER</h3>
                        </td>
                    </tr>
                    <tr>
                        <td width="50%" class="p-0" valign="top">
                            <label class="color-grey">Work Order No</label>
                            <p class="fw-600 fs-12px">{{$data->no}}</p>
                        </td>
                        <td width="35%" class="p-0" valign="top">
                            <label class="color-grey">Date</label>
                            <p class="fw-600 fs-12px">{{dateformat((isset($req['date']) ? $req['date'] : $data->date),"d/m/Y")}}</p>
                        </td>
                        <td width="30%" class="p-0" valign="top">
                            <label class="color-grey">Finish Date</label>
                            <?php
                                $finish_at = $data->finish_at ? $data->finish_at : "-";
                                if(isset($req['date'])){
                                    $finish_at = $req['date'];
                                }

                            ?>
                            <p class="fw-600 fs-12px">{{dateformat($finish_at, "d/m/Y")}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-0" valign="top">
                            <label class="color-grey">Odometer</label>
                            <p class="fw-600 fs-12px">{{format_rupiah(isset($req['odometer_in']) ? $req['odometer_in'] : $data->odometer_in)}}</p>
                        </td>
                        <td class="p-0" valign="top">
                            <label class="color-grey">Member ID</label>
                            <p class="fw-600 fs-12px">-</p>
                        </td>
                        <td class="p-0" valign="top">
                            <label class="color-grey">PIC</label>
                            <p class="fw-600 fs-12px">{{isset($req['pic_name']) ? $req['pic_name'] : $data->pic_name}} <br> {{isset($req['pic_phone']) ? $req['pic_phone'] : $data->pic_phone}}  </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table width="100%" class="mb-0">
        <tr>
            <td width="42%" valign="top">
                <div class="complaint mb-normal">
                    <h4 class="subtitle">Issue</h4>
                    @if(count($data->complaints))
                        <ul class="pl-1 m-0">
                            @foreach ($data->complaints as $item)
                                <li class="fs-10px m-0">{{strtoupper($item->complaint)}}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="fs-10px m-0">-</p>
                    @endif
                </div>
            </td>
            <td width="16%" valign="top"></td>
            <td width="42%" class="p-1" valign="top">
                <div class="instructions">
                    <h4 class="subtitle">Instruction</h4>
                    <p class="fs-10px m-0">
                        <?php
                            $instructions = preg_split('/\r\n|\r|\n/', $data->instruction);
                        ?>
                        <ul class="pl-1 m-0">
                            @foreach ($instructions as $item)
                                <li class="fs-10px m-0">{{strtoupper($item)}}</li>
                            @endforeach
                        </ul>
                    </p>
                </div>
            </td>
        </tr>
    </table>
    @if(count($data->parts))
        <table width="100%" class="table-border" cellspacing="0">
            <thead>
                <tr>
                    <th width="55%" class="th" align="left">Part Name</th>
                    <th width="10%" class="th" align="center">Qty</th>
                    <th width="17%" class="th" align="right">Price</th>
                    <th width="17%" class="th" align="right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                @foreach ($data->parts as $item)
                    <tr>
                        <td>{{$item->part_detail->part_name}}</td>
                        <td align="center">{{$item->qty}}</td>
                        <td align="right">{{format_rupiah($item->price)}}</td>
                        <td align="right">{{format_rupiah($item->subtotal)}}</td>
                    </tr>
                    <?php $total += $item->subtotal; ?>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td class="fs-12px fw-600" align="right" colspan="3">Total</th>
                    <td class="fs-12px fw-600" align="right">{{format_rupiah($total)}}</th>
                </tr>
            </tfoot>
        </table>
    @endif

    <table width="100%" class="mb-0 table-border" cellspacing="0">
        <thead>
            <tr>
                <th width="82%" class="th" align="left">Service Name</th>
                <th width="18%" class="th" align="right">Price</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0; ?>
            @if($data->type == 'Stooring')
                <tr>
                    <td>Stooring</td>
                    <td align="right">{{format_rupiah($data->stooring_detail->estimation_cost)}}</td>
                </tr>
                <?php $total += $data->stooring_detail->estimation_cost; ?>
            @endif
            @foreach ($data->services as $item)
                <tr>
                    <td>{{$item->service_name}}</td>
                    <td align="right">{{format_rupiah($item->service_price)}}</td>
                </tr>
                <?php $total += $item->service_price; ?>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td class="fs-12px fw-600" align="right">Total</th>
                <td class="fs-12px fw-600" align="right">{{format_rupiah($total)}}</th>
            </tr>
        </tfoot>
    </table>

    <table width="100%" class="mb-2">
        <tr>
            <td width="60%" valign="top">
                <div class="mb-normal">
                    <p class="color-dark fs-8px m-0 fw-600">Terms and Condition</p>
                    <p class="fs-8px m-0">
                        We hereby authorize you to carry out all work stated<br>
                        in the Work Order and grant permission to inspect <br>
                        the vehicle outside the area
                    </p>
                </div>
            </td>
            <td width="40%" valign="top">
                <table width="100%" cellspacing="0">
                    <tr>
                        <td width="57%" class="fs-12px fw-600 p-0" align="right">
                            <span class="td-orange d-inline-block" style="padding-left: 2em;">GRAND TOTAL</span>
                        </td>
                        <td width="43%" class="fs-12px fw-600 p-0" align="right">
                            <p class="td-orange p-0">{{format_rupiah($data->grand_total)}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="right" class="fs-8px">
                            if there are any additional services or components,<br> we will inform you in advance.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table width="100%">
        <tr>
            <td width="25%" align="center" valign="bottom">
                <p class="color-dark fs-10px m-0 fw-600" style="margin-top:2rem;">Service Advisor</p>
            </td>
            <td width="25%" align="center" valign="bottom">
                <p class="color-dark fs-10px m-0 fw-600" style="margin-top:2rem;">Customer</p>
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
