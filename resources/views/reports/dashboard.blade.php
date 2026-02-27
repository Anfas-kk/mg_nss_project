<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    </style>
</head>
<body>

<h2>NSS Dashboard Report</h2>
<p>Date: {{ $date }}</p>

<h3>Statistics</h3>
<p>Total Students: {{ $totalStudents }}</p>
<p>Total Events: {{ $totalEvents }}</p>
<p>Total Announcements: {{ $totalAnnouncements }}</p>

<h3>Students by College</h3>
<table>
    <tr>
        <th>College</th>
        <th>Total</th>
    </tr>
    @foreach($studentsByCollege as $college)
    <tr>
        <td>{{ $college->college }}</td>
        <td>{{ $college->total }}</td>
    </tr>
    @endforeach
</table>

<h3>Students by Year</h3>
<table>
    <tr>
        <th>Year</th>
        <th>Total</th>
    </tr>
    @foreach($studentsByYear as $year)
    <tr>
        <td>{{ $year->year }}</td>
        <td>{{ $year->total }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>
