<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sales Order Recap Receipt</title>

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
    </style>
    <link rel="stylesheet" href="{{url('css/pdf.css')}}">

</head>

<body>
    
    
    <table width="100%" class='mb-1'>
        <tr>
            <td width="20%" valign="middle">
                <img src="{{ $data->branch->sidebar_logo ? url('img/sidebar_logo/' . $data->branch->sidebar_logo) : url('img/logo.png') }}" alt="" width="129px" height="45px" />
            </td>
            <td width="50%" align="left" valign="middle" class='address yellow-border pl-8'>
                <p class="fs-8px fw-600">Location</p>
                <p class="fs-8px m-0">{{$data->branch->address}} <br> {{$data->branch->city->name}},  {{$data->branch->province->name}}</p>
            </td>
            <td width="30%" valign="middle" class="box-customer">
                <h1 class='title lh-20'>RECEIPT </h1>
                <p class='m-0 roboto fw-400 fw-8px'>Receipt No</p>
                <p class='m-0 roboto fw-600 fw-8px'>{{$data->no}}</p>
            </td>
        </tr>
    </table>
    <table width="100%">
        <tr>
            <td width="70%">
                <table width="100%" class="mb-1">
                    <tr>
                        <td width="30%" valign="top" align='left' class="p-1">
                            <p class="color-dark m-0 fs-10px montserrat">Already Receive From</p>
                        </td>
                        <td width="70%" valign="top" align='left'>
                            <p class="color-dark m-0 fw-500 fs-11px montserrat">: &nbsp;{{strtoupper($data->customer->name)}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%" valign="top" align='left' class="p-1">
                            <p class="color-dark m-0 fs-10px montserrat">Money at The Amount Of</p>
                        </td>
                        <td width="70%" valign="top" align='left'>
                            <p class="color-dark m-0 fw-500 fs-11px montserrat">: &nbsp;{{terbilang($data->total)}} Rupiah</p>
                        </td>
                    </tr>
                    <tr>
                        <td width="30%" valign="top" align='left' class="p-1">
                            <p class="color-dark m-0 fs-10px montserrat">For Payment</p>
                        </td>
                        <td width="70%" valign="top" align='left'>
                            <p class="color-dark m-0 fw-500 fs-11px montserrat">: &nbsp;Sales Order Facture Recap {{$data->no}} period {{dateformat($data->start_date,"d/m/Y")}} - {{dateformat($data->end_date,"d/m/Y")}}</p>
                        </td>
                    </tr>
                </table>
            </td>
            <td align="right" valign="top">
                <p class="color-dark fs-8px mb-0">Receipt Date</p>
                <p class="color-dark fs-8px m-0 fw-600">{{$data->branch->city->name}}, {{ dateformat($data->created_at, 'd M Y') }}</p>
            </td>
        </tr>
    </table>

    <table width="100%" style="margin-top:5rem;">
        <tr>
            <td width="40%">
                <table width="70%" cellspacing="0">
                    <tr>
                        <td class='fs-12px fw-500 td-orange pl-half' width="20%" align='left'>Rp.</td>
                        <td class="fs-12px fw-500 td-orange pr-half" align="right">{{format_rupiah($data->total)}}</td>
                    </tr>
                </table>
            </td>
            <td width="60%" valign="top">
                <table width="100%">
                    <tr>
                        <td align="right" valign="bottom">
                            <p class="color-dark fs-10px m-0 fw-600" style="border-bottom:1px solid #5e5e5e;width:30%;float:right;"></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
