<!DOCTYPE html>
<html>
<head>
    <title>Simulation Flow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center text-success">🔬 Referral Simulation Engine</h2>

    <div class="card p-4 mt-4 shadow">

        <h4>👤 Patient Scenario</h4>
        <p>{{ $scenario['title'] }}</p>
        <p>{{ $scenario['condition'] }}</p>

    </div>

    <div class="card p-4 mt-3 shadow">

        <h4>🧠 System Decision</h4>

        @php
            $decision = [
                "Stroke Emergency" => "System recommends referral to Neurology Unit due to critical neurological symptoms.",
                "Fracture Case" => "System recommends Orthopedic Unit for bone stabilization and imaging.",
                "Pediatric Emergency" => "System recommends Pediatric Unit for specialized child care.",
                "Covid 19" => "System recommends quaratine Unit for specialized person.",
                "Ebola Emergency" => " system recommends restrict from crowded area.",
                "Rape case" =>"Sytem recommend checkups as fast as possible."
            ];
        @endphp

        <div class="alert alert-info mt-2">
            {{ $decision[$scenario['title']] ?? 'Analyzing patient condition...' }}
        </div>

    </div>

    <div class="text-center mt-4">

        <a href="/dashboard" class="btn btn-primary">
            ⬅ Back to Dashboard
        </a>

    </div>
    <div class="card p-4 mt-3 text-center shadow">

    <h4>🔐 Referral Token</h4>

    <h2 class="text-primary">
        {{ $token }}
    </h2>

    <p class="text-danger">
        Share only this token with receiving hospital
    </p>

</div>

</div>

</body>
</html>