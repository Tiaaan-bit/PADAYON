<table>
    <tr>
        <th colspan="4" style="font-size: 18px; font-weight: bold;">
            PADAYON MASSAGE CENTER
        </th>
    </tr>
    <tr>
        <th colspan="4">ADMINISTRATIVE REPORT</th>
    </tr>
    <tr>
        <td colspan="4">
            Report Period: {{ $periodLabel }}
        </td>
    </tr>
    <tr>
        <td colspan="4">
            Generated: {{ now('Asia/Manila')->format('F d, Y h:i A') }}
        </td>
    </tr>
</table>

<br>

<table>
    <tr>
        <th colspan="2" style="font-weight: bold;">REPORT SUMMARY</th>
    </tr>

    <tr>
        <th>Metric</th>
        <th>Value</th>
    </tr>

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

<br>

<table>
    <tr>
        <th colspan="4" style="font-weight: bold;">REVENUE TREND</th>
    </tr>

    <tr>
        <th>Period</th>
        <th>First Period Revenue</th>

        @if ($mode === 'compare')
            <th>Second Period Revenue</th>
        @endif
    </tr>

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
</table>

<br>

<table>
    <tr>
        <th colspan="4" style="font-weight: bold;">SERVICE BREAKDOWN</th>
    </tr>

    @if ($mode === 'compare')
        <tr>
            <th>Service</th>
            <th>Description</th>
            <th>Duration (Minutes)</th>
            <th>First Period</th>
            <th>Second Period</th>
        </tr>

        @forelse ($serviceComparison as $service)
            <tr>
                <td>{{ $service->service_name }}</td>
                <td>{{ $service->description }}</td>
                <td>{{ $service->duration_minutes }}</td>
                <td>{{ $service->primary_total }}</td>
                <td>{{ $service->comparison_total }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No service data available.</td>
            </tr>
        @endforelse
    @else
        <tr>
            <th>Service</th>
            <th>Duration (Minutes)</th>
            <th>Bookings</th>
        </tr>

        @forelse ($serviceDistribution as $service)
            <tr>
                <td>{{ $service->service_name }}</td>
                <td>{{ $service->duration_minutes }}</td>
                <td>{{ $service->total }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3">No service data available.</td>
            </tr>
        @endforelse
    @endif
</table>

<br>

<table>
    <tr>
        <th colspan="3" style="font-weight: bold;">PEAK HOURS</th>
    </tr>

    @if ($mode === 'compare')
        <tr>
            <th>Hour</th>
            <th>First Period</th>
            <th>Second Period</th>
        </tr>

        @foreach ($peakHoursComparison['labels'] as $index => $hour)
            <tr>
                <td>{{ $hour }}</td>
                <td>{{ $peakHoursComparison['values'][$index] }}</td>
                <td>{{ $peakHoursComparison['comparisonValues'][$index] }}</td>
            </tr>
        @endforeach
    @else
        <tr>
            <th>Hour</th>
            <th>Appointments</th>
        </tr>

        @forelse ($peakHours as $hour)
            <tr>
                <td>{{ $hour->hour }}</td>
                <td>{{ $hour->total }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2">No peak hour data available.</td>
            </tr>
        @endforelse
    @endif
</table>
