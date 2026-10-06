<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Purchase Order Invoice</title>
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
                    ORDER TO <br>
                    <span class="fw-600">{{strtoupper(isset($req['name']) ? $req['name'] : $data->supplier_detail->name)}}</span> <br>
                </p>
                <p>
                    <span class="fw-600 fs-9px">A</span> : {{ isset($req['address']) ? trimString($req['address'], 74) : trimString($data->supplier_detail->address, 74) }}
                </p>
                <p>
                    <span class="fw-600 fs-9px">P</span> : {{ isset($req['phone']) ? $req['phone'] : $data->supplier_detail->phone }}
                </p>
            </td>
            <td width="16%" valign="middle">
                
            </td>
            <td width="42%" valign="top">
                <table width="100%">
                    <tr>
                        <td colspan="3" class="p-1">
                            <h3 class="title">PURCHASE ORDER</h3>
                            <h4 class="subtitle color-dark fw-500">INVOICE</h4>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Invoice No</label>
                            <p class='fw-600 fs-12px'>{{ $data->no }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Receive Date</label>
                            <p class='fw-600 fs-12px'>{{dateformat((isset($req['date']) ? $req['date'] : $data->date),"d/m/Y")}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">PO No</label>
                            <p class='fw-600 fs-12px'>{{ $data->purchase_order->no }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">PO Date</label>
                            <p class='fw-600 fs-12px'>{{ dateformat($data->date, "d-m-Y") }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Grand Total</label>
                            <p class='fw-600 fs-12px'>{{ format_rupiah($data->grand_total) }}</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>


    <table width="100%" class=" table-border" cellspacing="0">
        <thead>
            <tr>
                <th class="th" width="20%" align='left'>Part Code</th>
                <th class="th" width="35%" align='left'>Part Name</th>
                <th class="th" width="10%" align='center'>Qty</th>
                <th class="th" width="10%" align='right'>Price</th>
                <th class="th" width="13%" align='right'>Base Price</th>
                <th class="th" width="12%" align='right'>Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0; ?>
            @foreach ($data->items as $item)
                <tr>
                    <td>{{ $item->part_detail->code }}</td>
                    <td>{{ $item->part_detail->part_name }}</td>
                    <td align='center'>{{ $item->qty }}</td>
                    <td align='right'>{{ format_rupiah($item->part_detail->price) }}</td>
                    <td align='right'>{{ format_rupiah($item->part_detail->hpp) }}</td>
                    <td align='right'>{{ format_rupiah($item->subtotal) }}</td>
                </tr>
                <?php $total += $item->subtotal; ?>
            @endforeach
            
        </tbody>
        <tfoot>
            <tr>
                <td class="fs-12px" align="left" colspan="4">
                    <span class='fs-10px fw-500'>Notes</span> <br>{{ $data->note }}
                </td>
                <td class="fs-12px fw-500" align="right" colspan="1">Total</th>
                <td class="fs-12px fw-500" align="right">{{format_rupiah($total)}}</th>
            </tr>
            @if($data->price_reduction && $data->price_reduction > 0)
            <tr>
                <td colspan="5" align="right" class="fs-12px fw-500">Price Reduction</td>
                <td align="right" class="fs-12px fw-500">{{format_rupiah($data->price_reduction)}}</td>
            </tr>
            @endif
            @if($data->cut_bill_amount && $data->cut_bill_amount > 0)
            <tr>
                <td colspan="5" align="right" class="fs-12px fw-500">Cut Bill Amount</td>
                <td align="right" class="fs-12px fw-500">{{format_rupiah($data->cut_bill_amount)}}</td>
            </tr>
            @endif
        </tfoot>
    </table>



    <table width="100%" class="mb-2">
        <tr>
            <td width="63%" valign="top" class="p-0"></td>
            <td width="37%" valign="top">
                <table width="100%" cellspacing="0">
                    <tr>
                        <td width="70%" class="fs-12px fw-600 p-0" align="right">
                            <span class="td-orange d-inline-block" style="padding-left: 2em;">GRAND TOTAL</span>
                        </td>
                        <td width="30%" class="fs-12px fw-600 p-0" align="right">
                            <p class="td-orange">{{format_rupiah($data->grand_total)}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="right" class="fs-8px">
                            Please confirm once you have made the payment
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table width="100%">
        <tr>
            <td width="50%" align="center" valign="bottom">
                <p class="color-dark fs-10px m-0 fw-600" style="margin-top:2rem;">Partman</p>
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
