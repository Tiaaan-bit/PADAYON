<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <title>Padayon Massage Center - Reports</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #849753;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #6F4E37;
            font-size: 20px;
            margin: 0 0 5px;
        }

        .header p {
            color: #666;
            margin: 4px 0;
        }

        h2 {
            color: #6F4E37;
            font-size: 13px;
            margin: 20px 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th {
            background: #849753;
            color: white;
            font-weight: bold;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 7px;
            text-align: left;
        }

        tr:nth-child(even) {
            background: #f8f6f2;
        }

        .summary td:first-child {
            font-weight: bold;
            width: 40%;
        }

        .footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #777;
            font-size: 8px;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}

    <div class="header">
        <h1>PADAYON MASSAGE CENTER</h1>

        <p>Administrative Reports</p>

        <p>
            <strong>Report Period:</strong>
            {{ $periodLabel }}
        </p>

        <p>
            Generated:
            {{ now('Asia/Manila')->format('F d, Y h:i A') }}
        </p>
    </div>


    {{-- SUMMARY --}}

    <h2>REPORT SUMMARY</h2>

    <table class="summary">
        <tr>
            <td>Total Revenue - First Period</td>
            <td>₱{{ number_format($totalRevenue, 2) }}</td>
        </tr>

        <tr>
            <td>Total Appointments - First Period</td>
            <td>{{ number_format($totalAppointments) }}</td>
        </tr>

        <tr>
            <td>Top Peak Hour - First Period</td>
            <td>{{ $primaryPeakHourLabel }}</td>
        </tr>

        @if ($mode === 'compare')
            <tr>
                <td>Total Revenue - Second Period</td>
                <td>₱{{ number_format($comparisonTotalRevenue, 2) }}</td>
            </tr>

            <tr>
                <td>Total Appointments - Second Period</td>
                <td>{{ number_format($comparisonTotalAppointments) }}</td>
            </tr>

            <tr>
                <td>Top Peak Hour - Second Period</td>
                <td>{{ $comparisonPeakHourLabel }}</td>
            </tr>
        @endif
    </table>


    {{-- REVENUE TREND --}}

    <h2>REVENUE TREND</h2>

    <table>
        <thead>
            <tr>
                <th>Period</th>
                <th>First Period Revenue</th>

                @if ($mode === 'compare')
                    <th>Second Period Revenue</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @foreach ($revenueTrend['labels'] as $index => $label)
                <tr>
                    <td>{{ $label }}</td>

                    <td>
                        ₱{{ number_format((float) ($revenueTrend['values'][$index] ?? 0), 2) }}
                    </td>

                    @if ($mode === 'compare')
                        <td>
                            ₱{{ number_format((float) ($revenueTrend['comparisonValues'][$index] ?? 0), 2) }}
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>


    {{-- SERVICE BREAKDOWN --}}

    <h2>SERVICE BREAKDOWN</h2>

    <table>
        <thead>
            @if ($mode === 'compare')
                <tr>
                    <th>Service</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>First Period</th>
                    <th>Second Period</th>
                </tr>
            @else
                <tr>
                    <th>Service</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Bookings</th>
                </tr>
            @endif
        </thead>

        <tbody>
            @if ($mode === 'compare')
                @forelse ($serviceComparison as $service)
                    <tr>
                        <td>{{ $service->service_name }}</td>
                        <td>{{ $service->description ?? 'No description available' }}</td>
                        <td>{{ $service->duration_minutes }} minutes</td>
                        <td>{{ $service->primary_total }}</td>
                        <td>{{ $service->comparison_total }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No service data available.</td>
                    </tr>
                @endforelse
            @else
                @forelse ($serviceDistribution as $service)
                    <tr>
                        <td>{{ $service->service_name }}</td>
                        <td>{{ $service->description ?? 'No description available' }}</td>
                        <td>{{ $service->duration_minutes }} minutes</td>
                        <td>{{ $service->total }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No service data available.</td>
                    </tr>
                @endforelse
            @endif
        </tbody>
    </table>


    {{-- PEAK HOURS --}}

    <h2>PEAK HOURS</h2>

    <table>
        <thead>
            @if ($mode === 'compare')
                <tr>
                    <th>Hour</th>
                    <th>First Period</th>
                    <th>Second Period</th>
                </tr>
            @else
                <tr>
                    <th>Hour</th>
                    <th>Appointments</th>
                </tr>
            @endif
        </thead>

        <tbody>
            @if ($mode === 'compare')
                @foreach ($peakHoursComparison['labels'] as $index => $hour)
                    <tr>
                        <td>{{ $hour }}</td>
                        <td>{{ $peakHoursComparison['values'][$index] }}</td>
                        <td>{{ $peakHoursComparison['comparisonValues'][$index] }}</td>
                    </tr>
                @endforeach
            @else
                @forelse ($peakHours as $hour)
                    <tr>
                        <td>{{ $hour->hour }}</td>
                        <td>{{ $hour->total }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center">No peak hour data available.</td>
                    </tr>
                @endforelse
            @endif
        </tbody>
    </table>


    <div class="footer">
        Padayon Massage Center | Powered by DiverseCare Wellness Hub
        <br>
        This report was generated automatically by the Padayon administrative system.
    </div>

</body>

</html>
