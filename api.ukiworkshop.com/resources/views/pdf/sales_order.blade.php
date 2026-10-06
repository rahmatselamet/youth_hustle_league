<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sales Order</title>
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
                    SALES FOR <br>
                    <span class="fw-600">{{strtoupper(isset($req['name']) ? $req['name'] : $data->customer_detail->name)}}</span> <br>
                </p>
                <p>
                    <span class="fw-600 fs-9px">A</span> : {{ isset($req['address']) ? trimString($req['address'], 74) : trimString($data->customer_detail->address, 74) }}
                </p>
                <p>
                    <span class="fw-600 fs-9px">P</span> : {{ isset($req['phone']) ? $req['phone'] : $data->customer_detail->phone }}
                </p>
            </td>
            <td width="16%" valign="middle">
                
            </td>
            <td width="42%" valign="top">
                <table width="100%">
                    <tr>
                        <td colspan="3" class="p-1">
                            <h3 class="title">SALES ORDER</h3>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Sales Order No</label>
                            <p class='fw-600 fs-12px'>{{ $data->sales_number }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Sales Order Date</label>
                            <p class='fw-600 fs-12px'>{{dateformat((isset($req['date']) ? $req['date'] : $data->date),"d/m/Y")}}</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>


    <table width="100%" class=" table-border" cellspacing="0">
        <!-- <thead>
            <tr>
                <th class="th" width="15%" align='left'>Part Code</th>
                <th class="th" width="30%" align='left'>Part Name</th>
                <th class="th" width="10%" align='center'>Qty</th>
                @if(in_array($data->customer_type_id, [5,6]))
                    <th class="th" width="15%" align='right'>Pricelist</th>
                @endif
                <th class="th" width="15%" align='right'>Price</th>
                <th class="th" width="15%" align='right'>Amount</th>
            </tr>
        </thead> -->
        <thead>
            <tr>
                <th class="{{ $thClass }}" width="15%" align='left'>Part Code</th>
                <th class="{{ $thClass }}" width="30%" align='left'>Part Name</th>
                <th class="{{ $thClass }}" width="10%" align='center'>Qty</th>
                @if(in_array($data->customer_type_id, [5,6]))
                    <th class="{{ $thClass }}" width="15%" align='right'>Pricelist</th>
                @endif
                <th class="{{ $thClass }}" width="15%" align='right'>Price</th>
                <th class="{{ $thClass }}" width="15%" align='right'>Amount</th>
            </tr>
        </thead>
        <tbody>
        <?php $total = 0; ?>
            @foreach ($data->items as $item)
                <?php
                    $part = isset($item->part) ? $item->part : $item->part_detail;
                    $pricelist = isset($part->price) ? $part->price : $item->price;
                    $price = $item->price;
                    // if($data->customer_type_id == 5 && isset($part->price_partshop)) {
                    //     $price = $part->price_partshop;
                    // } elseif($data->customer_type_id == 6 && isset($part->price_workshop)) {
                    //     $price = $part->price_workshop;
                    // }
                    $amount = $price * $item->qty;
                    $total += $amount;
                ?>
                <tr>
                    <td>{{ $part->code ?? '-' }}</td>
                    <td>{{ $part->part_name ?? '-' }}</td>
                    <td align='center'>{{ $item->qty }}</td>
                    @if(in_array($data->customer_type_id, [5,6]))
                        <td align='right'>{{ format_rupiah($pricelist) }}</td>
                    @endif
                    <td align='right'>{{ format_rupiah($price) }}</td>
                    <td align='right'>{{ format_rupiah($amount) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td class="fs-8px" align="left" colspan="{{ in_array($data->customer_type_id, [5,6]) ? 4 : 3 }}">
                    <span class='fs-10px fw-500'>Notes</span> <br>{{ $data->note }}
                </td>
                <td class="fs-12px fw-500" align="right" colspan="1">Total</td>
                <td class="fs-12px fw-500" align="right">{{format_rupiah($total)}}</td>
            </tr>
        </tfoot>
    </table>



    <table width="100%" class="mb-2">
        <tr>
            <td width="60%" valign="top" class="p-0">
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
                        <td width="58%" class="fs-12px fw-600 p-0" align="right">
                            <!-- <span class="td-orange d-inline-block" style="padding-left: 2em;">GRAND TOTAL</span> -->
                            <span class="{{ $tdOrangeClass }} d-inline-block" style="padding-left: 2em;">GRAND TOTAL</span>
                        </td>
                        <td width="42%" class="fs-12px fw-600 p-0" align="right">
                            <!-- <p class="td-orange">{{format_rupiah($total)}}</p> -->
                            <p class="{{ $tdOrangeClass }}">{{format_rupiah($total)}}</p>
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
                <!-- <p class="color-dark fs-10px m-0 fw-600" style="margin-top:2rem;">Partman</p> -->
                <p class="color-dark fs-10px m-0 fw-600" style="margin-top:2rem;">
                    {{ $isBranchFour ? 'Salesman' : 'Partman' }}
                </p>
            </td>
            <td width="35%" align="right" valign="bottom" style="padding-right:30px;">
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
