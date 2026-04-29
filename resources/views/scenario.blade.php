<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-success text-center">🔬 Referral Simulation</h2>

<div class="card p-3 shadow mt-3">
<h4>👤 Scenario</h4>
<p>{{ $scenario['condition'] }}</p>

<div class="alert alert-warning">
Required: {{ implode(', ', $scenario['required_resources']) }}
</div>
</div>

<div class="card p-3 shadow mt-3">
<h4>🧠 Intelligent Routing</h4>

<ul>
@foreach($decision_log as $log)
<li>{{ $log }}</li>
@endforeach
</ul>

<p><b>Selected:</b> {{ $hospital['name'] }}</p>
</div>

<div class="card p-4 shadow text-center mt-3">

<h4>🔐 Token Generated</h4>

<h1 class="text-success">{{ $token }}</h1>

<div class="alert alert-danger">
❌ DO NOT share patient data<br>
✅ Share ONLY token
</div>

</div>

<div class="text-center mt-3">
<a href="/receive" class="btn btn-success">Next →</a>
</div>

</div>

</body>
</html>