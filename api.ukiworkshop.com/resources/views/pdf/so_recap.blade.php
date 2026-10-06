<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sales Order Facture Recap</title>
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
    @php
        $branchId = $data->branch_id ?? ($data->branch->id ?? null);
        $isBranchFour = (int) $branchId === 4;

        $boxCustomerClass = $isBranchFour ? 'box-customer4' : 'box-customer';
        $thClass = $isBranchFour ? 'th4' : 'th';
        $tdOrangeClass = $isBranchFour ? 'td-orange4' : 'td-orange';
        $sosmedClass = $isBranchFour ? 'sosmed4' : 'sosmed';
    @endphp

    <table width="100%">
        <tr>
            <td width="100%" valign="middle">
                <img src="{{ $data->branch->sidebar_logo ? url('img/sidebar_logo/' . $data->branch->sidebar_logo) : url('img/logo.png') }}" alt="" width="129px" height="45px" />
            </td>
        </tr>
    </table>

    <table width="100%" class="mb-1">
        <tr>
            <!-- <td width="42%" valign="middle" class="box-customer"> -->
            <td width="42%" valign="middle" class="{{ $boxCustomerClass }}">
                <p class="m-0">
                    Dear <br>
                    <span class="fw-600">{{strtoupper($data->customer->name)}}</span> <br>
                </p>
                <p>
                    <span class="fw-600 fs-9px">A</span> : {{ trimString($data->customer->address, 74) }}
                </p>
                <p>
                    <span class="fw-600 fs-9px">P</span> : {{ $data->customer->phone }}
                </p>
            </td>
            <td width="16%" valign="middle">
                
            </td>
            <td width="42%" valign="top">
                <table width="100%">
                    <tr>
                        <td colspan="3" class="p-1">
                            <h3 class="title">INVOICE RECAP</h3>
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
                            <label class="color-grey">PIC / Phone</label>
                            <p class='fw-600 fs-12px'>{{$data->pic_name}} <br> {{$data->pic_phone}}</p>
                        </td>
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
                <!-- <th class="th" width="58%" align='left'>Inv Date</th>
                <th class="th" width="21%" align='left'>Invoice No</th>
                <th class="th" width="21%" align='right'>Amount</th> -->
                <th class="{{ $thClass }}" width="58%" align='left'>Inv Date</th>
                <th class="{{ $thClass }}" width="21%" align='left'>Invoice No</th>
                <th class="{{ $thClass }}" width="21%" align='right'>Amount</th>
            </tr>
        </thead>
        <tbody>
        <?php $total = 0; ?>
            @foreach ($data->items as $item)
                <tr>
                    <td>{{ dateformat($item->sales_order_facture->date,"d/m/Y") }}</td>
                    <td>{{ $item->sales_order_facture->no }}</td>
                    <td align="right">{{ format_rupiah($item->sales_order_facture->grand_total) }}</td>
                </tr>
                <?php $total += $item->sales_order_facture->grand_total; ?>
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



    <table width="100%" border="0" class="mb-0" cellspacing="0">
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
                            <!-- <span class="td-orange d-inline-block" style="padding-left: 2em;">GRAND TOTAL</span> -->
                            <span class="{{ $tdOrangeClass }} d-inline-block" style="padding-left: 2em;">GRAND TOTAL</span>
                        </td>
                        <td width="29%" class="fs-12px fw-600 p-0" align="right">
                            <!-- <p class="td-orange">{{format_rupiah($total)}}</p> -->
                            <p class="{{ $tdOrangeClass }}">{{format_rupiah($total)}}</p>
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

    <table width="100%" border="0" class="mb-1" cellspacing="0">
        <tr>
            <td width="50%" valign="top" class="p-0">
                <div class="mb-normal">
                    <p class="color-dark fs-10px m-0 fw-600">Payment Method</p>
                    <p class="fs-8px m-0">
                        @if($data->payment_method_detail->code == '02')
                            Transfer to : {{$data->payment_detail->bank_name}}<br>
                            Account Name : {{$data->payment_detail->account_name}}<br>
                            Account Number : {{$data->payment_detail->account_number}}<br>

                        @endif
                        @if($data->payment_method_detail->code == '03' || $data->payment_method_detail->code == '04')
                            Debit / Credit Card <br>
                            Card Number : {{$data->payment_detail->card_number}}

                        @endif

                        @if($data->payment_method_detail->code == '01')
                            Cash
                        @endif
                    </p>
                </div>
            </td>
            <td width="50%" valign="top"></td>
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
            <!-- <td width="15%" align="right" class="sosmed" valign="bottom"> -->
            <td width="15%" align="right" class="{{ $sosmedClass }}" valign="bottom">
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
