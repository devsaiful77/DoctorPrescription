<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>

    <style>
        @page {
            size: A4;
            margin: 12mm 8mm 18mm 8mm;

            @bottom-center {
                content: "পৃষ্ঠা " counter(page) " / " counter(pages);
                font-size: 11px;
                color: #555;
            }
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'kalpurush', 'SolaimanLipi', sans-serif;
            background: #fff;
            color: #000;
        }

        /* ===== Header ===== */
        .header-section {
            display: flex;
            justify-content: center;
            padding: 12px 0 15px;
            border-bottom: 3px solid #000;
            margin-bottom: 15px;
        }

        .header-wrapping {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-box img {
            height: 75px;
        }

        .title-box {
            text-align: center;
            flex: 1;
        }

        .title-box h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 500;
            letter-spacing: .5px;
        }

        .title-box p {
            margin: 3px 0;
            font-size: 13px;
        }

        .report-title {
            text-align: center;
            margin: 15px 0 10px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
        }

        /* ===== Table ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        thead {
            background: #f2f2f2;
            display: table-header-group;
        }

        th, td {
            border: 1px solid #888;
            padding: 7px 6px;
        }

        th {
            text-align: center;
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .amount {
            font-weight: bold;
        }

        /* ===== Footer Total ===== */
        tfoot th {
            border: none;
            font-size: 13px;
            padding-top: 12px;
        }

        /* ===== Signature ===== */
        .signature-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
            page-break-inside: avoid;
        }

        .signature-block {
            width: 30%;
            text-align: center;
            font-size: 12px;
        }

        .signature-block span {
            display: block;
            border-top: 1px solid #000;
            margin-top: 35px;
            padding-top: 5px;
        }

        .title-section{
            text-align: center;
            margin-bottom: 10px
        }

        .title-section h4{
            margin-bottom: 0px
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header-section">
        <div class="header-wrapping">
            <div class="logo-box">
                <img src="{{ asset('uploads/logo/' . settings()->logo) }}">
            </div>

            <div class="title-box">
                <h2>ডেসটিনি মাল্টিপারপাস কো-অপারেটিভ সোসাইটি লিঃ</h2>
                <p>নিবন্ধন নং ২৩০ | তারিখ: ২৩/০৪/২০০৫</p>
                <p>সাহারা সেন্টার (লেভেল-০৭), ৩৭/এ কাকরাইল, ঢাকা-১০০০</p>
            </div>
        </div>
    </div>

    <div class="title-section">
        <h4>{{ $title }}</h4>
    </div>

    <!-- Table -->
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 50px;">ক্রম</th>
                <th>তারিখ</th>
                <th>নাম</th>
                <th>সদস্য নম্বর</th>
                <th>মোবাইল নম্বর</th>
                <th>শেয়ার-(টি) </th>
                <th>টাকা</th>
            </tr>
        </thead>

        @php
            $totalAmount = 0;
            $totalQTY = 0;
        @endphp
        <tbody>

            @foreach($items as $i => $row)
                @php
                    $totalAmount += $row['amount'];
                    $totalQTY += $row['share_qty'];
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row['created_at_formatted'] ?? '-' }}</td>
                    <td>{{ $row['name'] ?? '-' }}</td>
                    <td>{{ $row['member_number'] ?? '-' }}</td>
                    <td>{{ $row['mobile'] ?? '-' }}</td>
                    <td>{{ $row['share_qty'] ?? '-' }}</td>
                    <td>{{ $row['amount'] ?? '-' }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="5" class="text-right">Total:</th>
                <th>{{ number_format($totalQTY) }}</th>
                <th>{{ number_format($totalAmount) }}</th>
            </tr>

        </tbody>
    </table>

    <!-- Signature -->
    <div class="signature-footer">
        <div class="signature-block">
            <span>হিসাব প্রস্তুতকারী</span>
        </div>
        <div class="signature-block">
            <span>যাচাইকারী</span>
        </div>
        <div class="signature-block">
            <span>অনুমোদনকারী</span>
        </div>
    </div>

    <script>
    window.onload = function() {
        // trigger print dialog
        window.print();

        // fallback: close after short timeout
        setTimeout(function() {
            window.close();
        }, 1000); // 1 second delay, enough for print dialog
    };
</script>

</body>
</html>

