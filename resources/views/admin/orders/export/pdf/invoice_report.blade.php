<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <title>Title</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    @include('admin.orders.export.pdf.css_rtl') 
</head>

<body>
    <div class="container">
        <div class="invoice-box">
            <div class="border-bttom">
                <table class="mb-20">
                    <tr>
                        <td>
                            <table>
                                <tr>
                                    <td style="width:500px;">
                                        {{-- <div><img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path( '/clients/img/logo arkamak.png')))}}" style="width:120px" alt=""></div> --}}
                                    </td>
                                    <td style="width:150px;">
                                    </td>
                                    <td style="width:250px;" class="text-right">
                                        <div class="doc-title font-weigh-bold">Invoice</div>
                                        <div class="font-size-14">Oloom Plus</div>
                                        <div class="font-size-14">{{ $order->student->full_name }}</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
            <div class=" ">
                <table class="repeater-products mt-30">
                    <thead>
                        <tr>
                            <th class="text-center">اسم الدورة</th>
                            <th class="text-center"></th>
                            <th class="text-center">السعر</th>
                            <th class="text-center">المجموع</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border">
                            <td class="text-center line-height-4">{{$order->course->name }}</td>
                            <td class="text-center line-height-4"> </td>
                            <td class="text-center line-height-4">{{ $order->total }} ريال</td>
                            <td class="text-center line-height-4">{{$order->total }} ريال</td>
                        </tr>
                        <tr class="total-row border">
                            <td colspan="3" rowspan="1" class="additional-info border p-15" style="padding-right: 110px">
                                <div class="font-bold " style="margin-right: 120px">المجموع النهائي</div>
                            </td>
                            <td colspan="1" class="text-center">
                                {{ $order->total }} ريال
                            </td>
                            
                            
                        </tr>
                        
                        <tr class="remove-border-bottom">
                            <td colspan="1"></td>
                            <td colspan="1"></td>

                            <td colspan="1" class="pl-25 pt-15 font-bold">
                                القيمة المراد تحصيلها
                            </td>
                            <td colspan="1" class="text-center pt-15">
                                {{ $order->orderInvoiceReport->amount_wanted_in_report }} ريال
                            </td>
                           
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
