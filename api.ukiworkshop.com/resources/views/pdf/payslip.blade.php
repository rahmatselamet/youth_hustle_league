<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payslip</title>
    <style type="text/css">
        @font-face {
            font-family: 'Montserrat';
            src: url("{{ storage_path('fonts/montserrat/Montserrat-Light.ttf') }}") format("truetype");
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Montserrat';
            src: url("{{ storage_path('fonts/montserrat/Montserrat-Regular.ttf') }}") format("truetype");
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Montserrat';
            src: url("{{ storage_path('fonts/montserrat/Montserrat-SemiBold.ttf') }}") format("truetype");
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Montserrat';
            src: url("{{ storage_path('fonts/montserrat/Montserrat-Bold.ttf') }}") format("truetype");
            font-weight: 700;
            font-style: normal;
        }

        @font-face {
            font-family: 'Roboto';
            src: url("{{ storage_path('fonts/roboto/Roboto-Regular.ttf') }}") format("truetype");
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Roboto';
            src: url("{{ storage_path('fonts/roboto/Roboto-Medium.ttf') }}") format("truetype");
            font-weight: 500;
            font-style: normal;
        }
        @font-face {
            font-family: 'Roboto';
            src: url("{{ storage_path('fonts/roboto/Roboto-Bold.ttf') }}") format("truetype");
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Roboto';
            src: url("{{ storage_path('fonts/roboto/Roboto-Black.ttf') }}") format("truetype");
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
                    To <br>
                    <span class="fw-600">{{strtoupper($data->employee_detail->name)}}</span> <br>
                </p>
                <p>
                    <span class="fw-600 fs-9px">N</span> : {{ trimString($data->employee_detail->nik, 74) }}  / {{ $data->employee_detail->employee_grade ? $data->employee_detail->employee_grade->name : "-" }} / {{ $data->employee_detail->employee_level ? $data->employee_detail->employee_level->name : "-" }}
                </p>
                <p>
                    <span class="fw-600 fs-9px">A</span> : {{ $data->employee_detail ? $data->employee_detail->address : "-" }}
                </p>
                <p>
                    <span class="fw-600 fs-9px">P</span> : {{ $data->employee_detail ? $data->employee_detail->phone : "-" }}
                </p>
            </td>
            <td width="16%" valign="middle"></td>
            <td width="42%" valign="top">
                <table width="100%">
                    <tr>
                        <td colspan="2" class="p-1">
                            <h3 class="title">PAYSLIP</h3>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">No</label>
                            <p class='fw-600 fs-12px'>{{ $data->no }}</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Payslip Date</label>
                            <p class='fw-600 fs-12px'>{{dateformat($data->date,"d/m/Y")}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" colspan="2" valign="top">
                            <label class="color-grey">Priod Date</label>
                            <p class='fw-600 fs-12px'>{{dateformat($data->start_date,"d/m/Y")}} - {{dateformat($data->end_date,"d/m/Y")}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Target Work Hours</label>
                            <p class='fw-600 fs-12px'>{{ $data->total_work_hours }} Hours</p>
                        </td>
                        <td class="p-1" valign="top">
                            <label class="color-grey">Actual Work Hours</label>
                            <p class='fw-600 fs-12px'>{{$data->actual_work_hours}} Hours</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
    <h4 class="subtitle">Debit</h4>
    <table width="100%" class="table-border mb-1" cellspacing="0">
        <tbody>
            @foreach ($data->items as $item)
                @if($item->type == 'D')
                    <tr>
                        <td>{{$item->note}}</td>
                        <td align="right">{{format_rupiah($item->amount)}}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <h4 class="subtitle">Credit</h4>
    <table width="100%" class="table-border mb-1" cellspacing="0">
        <tbody>
            @foreach ($data->items as $item)
                @if($item->type == 'K')
                    <tr>
                        <td>{{$item->note}}</td>
                        <td align="right">{{format_rupiah($item->amount)}}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
    
    @if($data->final_score > 0)
        <h4 class="subtitle">Report</h4>
        <table width="100%" class="table-border mb-1" cellspacing="0">
            <tbody>
                <tr>
                    <td>Attendance</td>
                    <td align="right">{{format_rupiah($data->actual_absent_percentage)}}%</td>
                </tr>
                <tr>
                    <td>Cleanliness</td>
                    <td align="right">{{format_rupiah($data->actual_cleanliness_percentage)}}%</td>
                </tr>
                <tr>
                    <td>Productivity</td>
                    <td align="right">{{format_rupiah($data->actual_sop_percentage)}}%</td>
                </tr>
                <tr>
                    <td>Final Score</td>
                    <td align="right">{{format_rupiah($data->final_score)}}% ({{$data->score_criteria}})</td>
                </tr>
            </tbody>
        </table>
    @endif

    <table width="100%" class="table-border mb-2" cellspacing="0">
        <tfoot>
            <tr>
                <td width="85%" class="fs-12px fw-500" align="right">Total Debit</th>
                <td class="fs-12px fw-500" align="right">{{format_rupiah($data->total_debit)}}</th>
            </tr>
            <tr>
                <td width="85%" class="fs-12px fw-500" align="right">Total Credit</th>
                <td class="fs-12px fw-500" align="right">{{format_rupiah($data->total_credit)}}</th>
            </tr>
            <tr>
                <td width="71%" class="fs-12px fw-600 p-0" align="right">
                    <span class="td-orange d-inline-block" style="padding-left: 2em;">Take Home Pay</span>
                </td>
                <td width="29%" class="fs-12px fw-600 p-0" align="right">
                    <p class="td-orange">{{format_rupiah($data->take_home_pay)}}</p>
                </td>
            </tr>
        </tfoot>
    </table>

    <table width="100%">
        <tr>
            <td width="25%" align="center" valign="bottom">
                <p class="color-dark fs-10px m-0 fw-600" style="margin-top:2rem;">Employee</p>
            </td>
            <td width="20%" align="center" valign="bottom">
                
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
