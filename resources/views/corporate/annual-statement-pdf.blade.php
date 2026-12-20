
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Annual Corporate Donation Statement</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #253041;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #176b50;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        h1 {
            color: #17365d;
            margin-bottom: 5px;
        }

        h2 {
            color: #176b50;
            font-size: 16px;
        }

        .company-details {
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary td {
            padding: 10px;
            background: #edf3f7;
            border: 1px solid #dce2e8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #dce2e8;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #176b50;
            color: white;
        }

        .total-row {
            font-weight: bold;
            background: #edf3f7;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #dce2e8;
            color: #687385;
            font-size: 10px;
        }
    </style>
</head>

<body>

    {{-- PDF Header --}}
    <div class="header">

        <h1>SHARE</h1>

        <p>
            Systematic Hazard Assessment &amp; Relief Engine
        </p>

        <h2>Annual Corporate Donation Statement</h2>

        <strong>Reporting Year: {{ $year }}</strong>

    </div>

    {{-- Company Information --}}
    <div class="company-details">

        <h2>Corporate Donor Information</h2>

        <strong>Company Name:</strong>
        {{ $profile->company_name }}<br>

        <strong>Company Address:</strong>
        {{ $profile->company_address }}<br>

        <strong>Contact Person:</strong>
        {{ $profile->contact_person }}<br>

        <strong>Contact Phone:</strong>
        {{ $profile->contact_phone }}<br>

        <strong>Company Email:</strong>
        {{ $profile->user->email }}

    </div>

    {{-- Annual Summary --}}
    <h2>Annual Contribution Summary</h2>

    <table class="summary">

        <tr>

            <td>
                <strong>Total Donations</strong><br>
                {{ $donations->count() }}
            </td>

            <td>
                <strong>Total Quantity Donated</strong><br>
                {{ $totalQuantity }}
            </td>

            <td>
                <strong>Total Contribution Value</strong><br>
                ৳{{ number_format((float) $totalContributionValue, 2) }}
            </td>

        </tr>

    </table>

    {{-- Donation Details --}}
    <h2>Donation History</h2>

    @if ($donations->isEmpty())

        <p>No donations were registered during {{ $year }}.</p>

    @else

        <table>

            <thead>

                <tr>
                    <th>Receipt Number</th>
                    <th>Donation Date</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Unit Price (BDT)</th>
                    <th>Total Price (BDT)</th>
                </tr>

            </thead>

            <tbody>

                @foreach ($donations as $donation)

                    @foreach ($donation->items as $item)

                        <tr>

                            <td>
                                {{ $donation->receipt_number ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $donation->donation_date
                                    ? $donation->donation_date->format('d M Y')
                                    : 'N/A' }}
                            </td>

                            <td>
                                {{ $item->item_name }}
                            </td>

                            <td>
                                {{ $item->quantity }} {{ $item->unit }}
                            </td>

                            <td>
                                {{ number_format((float) $item->unit_price, 2) }}
                            </td>

                            <td>
                                {{ number_format((float) $item->total_price, 2) }}
                            </td>

                        </tr>

                    @endforeach

                @endforeach

                <tr class="total-row">

                    <td colspan="5" style="text-align: right;">
                        Grand Total
                    </td>

                    <td>
                        ৳{{ number_format((float) $totalContributionValue, 2) }}
                    </td>

                </tr>

            </tbody>

        </table>

    @endif

    {{-- Footer --}}
    <div class="footer">

        This document summarizes material donations registered in the
        SHARE system for the reporting year {{ $year }}.

        <br><br>

        This is a system-generated contribution statement.
        It is not an official tax exemption certificate or proof of
        eligibility for a tax deduction.

        <br><br>

        Generated on: {{ now()->format('d M Y, h:i A') }}

    </div>

</body>
</html>
