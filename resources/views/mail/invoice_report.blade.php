<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- تحويل الـ CSS إلى inline لتجنب مشاكل الإيميل -->
</head>
<body style="font-family: 'Arial', sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; direction: rtl; text-align: right;">
    <div class="invoice-container" style="background-color: #fff; max-width: 600px; margin: 20px auto; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
        <!-- تعديل الهيدر ليكون اللوجو على اليمين -->
        <div style="border-bottom: 2px solid #f8de88; display: flex; justify-content: space-between; align-items: center; padding-bottom: 20px;">
            <div style="text-align: right;">
                <img width="75" alt="logo" src="{{ asset('frontend/assets/images/w-logo.jpeg')}}" />
            </div>
            <div style="text-align: center;">
                <h1 style="margin: 0; color: #333;">فاتورة</h1>
                <p style="margin: 0; font-size: 14px; color: #777;">شكراً لاختياركم خدماتنا</p>
            </div>
            <div></div>
        </div>

        <!-- Body -->
        <div style="margin-bottom: 20px;">
            <h2 style="direction: rtl; text-align: right;">السلام عليكم {{ $order->student->full_name }}</h2>
            <p style="direction: rtl; text-align: right;">تفاصيل الفاتورة الخاصة بك:</p>
            
            <table style="width: 100%; border-collapse: collapse; direction: rtl;">
                <tr>
                    <th style="text-align: right; padding: 8px; border: 1px solid #ddd; background-color: #f8de88; color: #333;">اسم المقرر</th>
                    <th style="text-align: right; padding: 8px; border: 1px solid #ddd; background-color: #f8de88; color: #333;">الإجمالي</th>
                    <th style="text-align: right; padding: 8px; border: 1px solid #ddd; background-color: #f8de88; color: #333;">قيمة الدفعة المطلوبة</th>
                    <th style="text-align: right; padding: 8px; border: 1px solid #ddd; background-color: #f8de88; color: #333;">المتبقي بعد الدفع</th>
                    <th style="text-align: right; padding: 8px; border: 1px solid #ddd; background-color: #f8de88; color: #333;">التاريخ</th>
                </tr>
                <tr>
                    <td style="text-align: right; padding: 8px; border: 1px solid #ddd;">{{ $order->course->name }}</td>
                    <td style="text-align: right; padding: 8px; border: 1px solid #ddd;">{{ number_format($order->total, 2) }} ريال</td>
                    <td style="text-align: right; padding: 8px; border: 1px solid #ddd; font-weight:600">{{ number_format($amount_wanted, 2) }} ريال</td>
                    <td style="text-align: right; padding: 8px; border: 1px solid #ddd;">{{ number_format(($order->total - $amount_wanted), 2) }} ريال</td>
                    <td style="text-align: right; padding: 8px; border: 1px solid #ddd;">{{ \Carbon\Carbon::now()->format('Y-m-d') }}</td>
                </tr>
            </table>
            <div style="text-align: center; font-size: 14px; color: #555; border-top: 2px solid #f8de88; padding-top: 10px; font-weight: bold;">
                <p style="direction: rtl;">
                    الرجاء إرسال قيمة الدفعة المطلوبة والمفصلة أدناه على حساب الراجحي
                </p>
                <p style="direction: rtl;">
                    الآيبان: {{ $settings->valueOf('iban') }} 
                    رقم الحساب: {{ $settings->valueOf('bank_account') }}
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div style="text-align: center; font-size: 14px; color: #555; border-top: 2px solid #f8de88; padding-top: 10px;">
            <p style="direction: rtl;">للمزيد من المعلومات، يمكنكم التواصل معنا عبر البريد الإلكتروني: info@oloomplus.com</p>
            <p style="direction: rtl;">شكراً لاختياركم خدماتنا!</p>
        </div>
    </div>
</body>
</html>