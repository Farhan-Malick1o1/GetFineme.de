<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Rankings</title>
</head>
<body>

    <h1>Partner Rankings</h1>

    <table>
        <thead>
            <tr>
                <th>Partner Name</th>
                <th>Score</th>
                <th>Premium Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($partnerScores as $partner)
            <tr>
                <td>{{ $partner->name }}</td>
                <td>{{ number_format($partner->calculated_score, 2) }}</td>
                <td>{{ $partner->is_premium ? 'Premium' : 'Standard' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
