<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Coupon Service Recap</title>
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
            <td width="42%" valign="middle" class="box-customer">
                <p class="m-0">
                    Dear <br>
                    <span class="fw-600">{{strtoupper($data->name)}}</span> <br>
                </p>
                <p>
                    <span class="fw-600">PIC</span> : {{ $data->pic_name ? $data->pic_name : "-"}}
                </p>
            </td>
            <td width="16%" valign="middle">
                
            </td>
            <td width="42%" valign="top">
                <table width="100%">
                    <tr>
                        <td colspan="3" class="p-1">
                            <h3 class="title fs-17px">COUPON SERVICE RECAP</h3>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Recap No</label>
                            <p class='fw-600 fs-12px'>{{ $data->no }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Recap Date</label>
                            <p class='fw-600 fs-12px'>{{dateformat($data->date,"d/m/Y")}}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Due Date</label>
                            <p class='fw-600 fs-12px'>{{dateformat($data->expired_at,"d/m/Y")}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Start Date</label>
                            <p class='fw-600 fs-12px'>{{dateformat($data->start_date,"d/m/Y")}}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">End Date</label>
                            <p class='fw-600 fs-12px'>{{dateformat($data->end_date,"d/m/Y")}}</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>


    <table width="100%" class=" table-border" cellspacing="0">
        <thead>
            <tr>
                <th class="th" width="10%" align='left'>Date</th>
                <th class="th" width="25%" align='left'>Customer</th>
                <th class="th" width="23%" align='left'>Vehicle Number</th>
                <th class="th" width="12%" align='left'>Odometer</th>
                <th class="th" width="15%" align='left'>Coupon</th>
                <th class="th" width="15%" align='right'>Total Claim</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0; ?>
            @foreach ($data->items as $item)
                <tr>
                    <td>{{ dateformat($item->work_order_facture->date) }}</td>
                    <td>{{ $item->work_order_facture->work_order_detail->customer_detail->name }}</td>
                    <td>{{ $item->work_order_facture->work_order_detail->vehicle_detail->vehicle_number }}</td>
                    <td>{{ format_rupiah($item->work_order_facture->work_order_detail->odometer_in) }}</td>
                    <td>{{ $item->work_order_facture->coupon_detail ? $item->work_order_facture->coupon_detail->name : "-" }}</td>
                    <td align="right">{{ format_rupiah($item->work_order_facture->coupon_discount) }}</td>
                </tr>
                <?php $total += $item->work_order_facture->coupon_discount; ?>
            @endforeach
            
        </tbody>
    </table>
    <table width="100%" class="table-border mb-0" cellspacing="0">
        <tfoot>
            <tr>
                <td width="85%" class="fs-12px fw-500" align="right">Total</th>
                <td class="fs-12px fw-500" align="right">{{format_rupiah($total)}}</th>
            </tr>
            <tr>
                <td width="85%" class="fs-12px p-0" align="right">
                    Materai
                </td>
                <td class="fs-12px fw-500 p-0" align="right">0</td>
            </tr>
        </tfoot>
    </table>



    <table width="100%" border="0" class="mb-1" cellspacing="0">
        <tr>
            <td width="50%" valign="top" class="p-0">
                <div class="mb-normal">
                    <p class="color-dark fs-8px m-0 fw-600">Terms and Condition</p>
                    <p class="fs-8px m-0">
                        Please check of bills, to reduce error in billing
                    </p>
                </div>
            </td>
            <td width="50%" valign="top">
                <table width="100%" cellspacing="0">
                    <tr>
                        <td width="71%" class="fs-12px fw-600 p-0" align="right">
                            <span class="td-orange d-inline-block" style="padding-left: 2em;">GRAND TOTAL</span>
                        </td>
                        <td width="29%" class="fs-12px fw-600 p-0" align="right">
                            <p class="td-orange">{{format_rupiah($total)}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="right" class="fs-8px">
                            Please confirm once you have made the payment.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table width="100%">
        <tr>
            <td width="25%" align="center" valign="bottom">
                <p class="color-dark fs-10px m-0 fw-600" style="margin-top:2rem;">Admin</p>
            </td>
            <td width="20%" align="center" valign="bottom">
                <p class="color-dark fs-10px m-0 fw-600" style="margin-top:2rem;border-bottom:1px solid #5e5e5e;"></p>
            </td>
            <td width="40%" align="right" valign="bottom" style="padding-right:30px;">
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
