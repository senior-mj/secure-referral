<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center text-primary">🏥 Receiving Hospital</h2>

<div class="card p-4 shadow text-center mt-3">

<form method="POST">
@csrf

<input type="text" name="token" class="form-control mb-3" placeholder="Enter token">

<button class="btn btn-primary">Validate</button>

</form>

@if($result)
<div class="alert mt-3 {{ str_contains($result,'Granted') ? 'alert-success':'alert-danger' }}">
{{ $result }}
</div>
@endif

</div>

</div>

</body>
</html>