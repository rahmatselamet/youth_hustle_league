<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Work Order Facture</title>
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
    <img src="{{url('img/watermark/' . ($factureFirst->status ?? 'waiting_payment') . '.png')}}" class="watermark {{($factureFirst->status ?? '') == 'partial_payment' ? 'wm-partial' : ''}}"/>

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
                    BILL TO, <br>
                    <span class="fw-600">{{ strtoupper($params['name'] ?? $factureFirst->work_order->customer_detail->name) }}</span> <br>
                    <span class="fw-600">{{ strtoupper($factureFirst->work_order->vehicle_detail->vehicle_number) }}</span>
                    <span class="fs-9px">
                        @if($factureFirst->work_order->vehicle_detail)
                            {{ strtoupper($factureFirst->work_order->vehicle_detail->brand->name) }}
                            {{ strtoupper($factureFirst->work_order->vehicle_detail->type_detail->name) }}
                            {{ strtoupper($factureFirst->work_order->vehicle_detail->model_detail->model) }}
                        @endif
                    </span>
                </p>
                <p>
                    <span class="fw-600 fs-9px">A</span> : {{ $params['address'] ?? $factureFirst->work_order->customer_detail->address }}
                </p>
                <p>
                    <span class="fw-600 fs-9px">P</span> : {{ $params['phone'] ?? $factureFirst->work_order->customer_detail->phone }}
                </p>
            </td>
            <td width="16%" valign="top"></td>
            <td width="42%" valign="top">
                <table width="100%">
                    <tr>
                        <td colspan="3" class="p-1">
                            <h3 class="title">INVOICE</h3>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Invoice No</label>
                            <p class="fw-600 fs-10px">{{ $merge_no }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Invoice Date</label>
                            <p class="fw-600 fs-12px">{{ dateformat($params['date'] ?? $factureFirst->date, "d-m-Y") }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Due Date</label>
                            <p class="fw-600 fs-12px">{{ dateformat($params['expired_at'] ?? $factureFirst->expired_at, "d-m-Y") }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Work Order No</label>
                            <p class="fw-600 fs-12px">{{ $factureFirst->work_order->no }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Odometer</label>
                            <p class="fw-600 fs-12px">{{ format_rupiah($params['odometer_in'] ?? $factureFirst->work_order->odometer_in) }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">SPK No</label>
                            <p class="fw-600 fs-12px">{{ $factureFirst->recap ? ($factureFirst->recap->note ? $factureFirst->recap->note : "-") : "-" }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- PARTS TABLE --}}
    @if(count($parts))
        <table width="100%" class="mb-0 table-border" cellspacing="0" border="0">
            <thead>
                <tr>
                    <th class="th" align="left">Part Name</th>
                    <th class="th" align="center">Qty</th>
                    <th class="th" align="right">Price</th>
                    @if(collect($parts)->sum('discount') != 0)
                        <th class="th" align="right">Disc</th>
                    @endif
                    <th class="th" align="right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php $total_parts = 0; ?>
                @foreach ($parts as $item)
                <tr>
                    <td>{{$item->part_name}}</td>
                    <td align="center">{{$item->qty}}</td>
                    <td align="right">{{format_rupiah($item->price)}}</td>
                    @if(collect($parts)->sum('discount') != 0)
                        <td align="right">{{ $item->discount ? format_rupiah($item->discount) : '-' }}</td>
                    @endif
                    <td align="right">{{format_rupiah($item->subtotal)}}</td>
                </tr>
                <?php $total_parts += $item->subtotal; ?>
                @endforeach
            </tbody>
        </table>
        <table width="100%" class="mb-normal table-no-spacing" cellspacing="0">
            <tbody>
                <tr>
                    <td width="85%" class="fs-12px  fw-600" align="right">Total</td>
                    <td class="fs-12px  fw-600" align="right" width="15%">{{format_rupiah($total_parts)}}</td>
                </tr>
            </tbody>
        </table>
    @endif

    {{-- SPACING BETWEEN PARTS AND SERVICES --}}
    <div class="mb-normal"></div>

    {{-- SERVICES TABLE --}}
    @if(count($services))
        <table width="100%" class="table-border mb-0" cellspacing="0">
            <thead>
                <tr>
                    <th class="th" align="left">Service Name</th>
                    <th class="th" align="right">Price</th>
                    @if(collect($services)->sum('discount') != 0)
                        <th class="th" align="right">Disc</th>
                    @endif
                    <th class="th" align="right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php $total_services = 0; ?>
                @foreach ($services as $item)
                <tr>
                    <td>{{$item->service_name}}</td>
                    <td align="right">{{format_rupiah($item->service_price)}}</td>
                    @if(collect($services)->sum('discount') != 0)
                        <td align="right">{{ $item->discount ? format_rupiah($item->discount) : '-' }}</td>
                    @endif
                    <td align="right">{{format_rupiah($item->subtotal)}}</td>
                </tr>
                <?php $total_services += $item->subtotal; ?>
                @endforeach
            </tbody>
        </table>
        <table width="100%" class="mb-0 table-no-spacing" cellspacing="0">
            <tbody>
                <tr>
                    <td class="fs-12px fw-500" width="75%" align="left">
                        Next Service <span class="fw-400">{{format_rupiah($params['odometer_out'] ?? $factureFirst->work_order->odometer_out)}}</span>
                    </td>
                    <td class="fs-12px fw-600" align="right" width="10%">Total</td>
                    <td class="fs-12px fw-600" align="right" width="15%">{{format_rupiah($total_services)}}</td>
                </tr>
            </tbody>
        </table>
    @endif

    <table width="100%" class="mb-0 table-no-spacing" cellspacing="0">
        <tr>
            <td width="64%" class="fw-500 fs-12px">
                Note to Customer <br>
                <span class="fw-400 fs-10px">{{$factureFirst->work_order->note}}</span>
            </td>
            <td width="21%" valign="bottom" class="fs-12px " align="right">
                Sub total
            </td>
            <td width="15%" valign="bottom" class="fs-12px " align="right">
                {{format_rupiah($subtotal)}}
            </td>
        </tr>
        @if($tax && $tax != 0)
        <tr>
            <td width="64%" class="fw-500"></td>
            <td width="21%" valign="bottom" class="fs-12px " align="right">
                Tax
            </td>
            <td width="15%" valign="bottom" class="fs-12px " align="right">
                {{format_rupiah($tax)}}
            </td>
        </tr>
        @endif
        @if($materai && $materai != 0)
        <tr>
            <td width="64%" class="fw-500"></td>
            <td width="21%" valign="bottom" class="fs-12px " align="right">
                Materai
            </td>
            <td width="15%" valign="bottom" class="fs-12px " align="right">
                {{format_rupiah($materai)}}
            </td>
        </tr>
        @endif
        @if($coupon_discount && $coupon_discount != 0)
        <tr>
            <td width="64%" class="fw-500"></td>
            <td width="21%" valign="bottom" class="fs-12px " align="right">
                Coupon Discount
            </td>
            <td width="15%" valign="bottom" class="fs-12px " align="right">
                {{format_rupiah($coupon_discount)}}
            </td>
        </tr>
        @endif
        @if($voucher_discount && $voucher_discount != 0)
        <tr>
            <td width="64%" class="fw-500"></td>
            <td width="21%" valign="bottom" class="fs-12px " align="right">
                Voucher Discount
            </td>
            <td width="15%" valign="bottom" class="fs-12px " align="right">
                {{format_rupiah($voucher_discount)}}
            </td>
        </tr>
        @endif
        @if($special_discount && $special_discount != 0)
        <tr>
            <td width="64%" class="fw-500"></td>
            <td width="21%" valign="bottom" class="fs-12px " align="right">
                Special Discount
            </td>
            <td width="15%" valign="bottom" class="fs-12px " align="right">
                {{format_rupiah($special_discount)}}
            </td>
        </tr>
        @endif
    </table>

    <table width="100%" class="mb-1">
        <tr>
            <td width="60%" valign="top">
                <div class="mb-normal">
                    <p class="color-dark fs-8px m-0 fw-600">Terms and Condition</p>
                    <p class="fs-8px m-0">
                        Check the condition of the car at the time of handover.<br>
                        Complaints after car leaves the workshop will not be entertained.<br>
                        Repair warranty is 2 weeks/1.000 km from the service date, whichever comes first.<br>
                        Parts or items that have been purchased cannot be exchanged or returned.
                    </p>
                </div>
            </td>
            <td width="40%" valign="top">
                <table width="100%" cellspacing="0" border="0">
                    <tr>
                        <td class="fs-12px fw-600 p-0" width="63%" align="right">
                            <span class="td-orange d-inline-block" style="padding-left: 2em;">GRAND TOTAL</span>
                        </td>
                        <td class="fs-12px fw-600 p-0" width="37%" align="right">
                            <p class="td-orange">{{format_rupiah($grand_total)}}</p>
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
                <p class="color-dark fs-10px  m-0 fw-600" style="margin-top:2rem;">Cashier</p>
            </td>
            <td width="25%" align="center" valign="bottom">
                <p class="color-dark fs-10px  m-0 fw-600" style="margin-top:2rem;">Customer</p>
            </td>
            <td width="35%" align="right" valign="bottom" style="padding-right:30px;">
                <p class="fs-8px fw-400 text-right">Location</p>
                <p class="fs-8px m-0 text-right">{{$factureFirst->branch->address}} <br> {{$factureFirst->branch->city->name}},  {{$factureFirst->branch->province->name}}</p>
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