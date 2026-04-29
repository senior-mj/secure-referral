<!DOCTYPE html>
<html>
<head>
    <title>Secure Referral Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .card-hover {
            transition: 0.3s;
        }
        .card-hover:hover {
            transform: scale(1.03);
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center text-primary mb-4">
        🏥 Secure Referral Simulator Dashboard
    </h2>
 <form class="text-left text-primary mb-4">

<input type="text" name="Search" placeholder="Search">

<a href="/dashboard" ><button class="btn btn-primary" >Search</button>
</a>

</form>
   


    <div class="row">

        @foreach($scenarios as $index => $scenario)

            @php
                $colors = ['danger', 'warning', 'info','danger', 'warning', 'info','danger', 'warning', 'info','danger', 'warning', 'info','danger', 'warning', 'info','danger', 'warning', 'info','danger', 'warning', 'info'];
                $color = $colors[$index] ?? 'secondary';
            @endphp

            <div class="col-md-4 mb-3">

                <div class="card border-{{$color}} shadow card-hover">

                    <div class="card-body">

                        <h4 class="text-{{$color}}">
                            {{ $scenario['title'] }}
                        </h4>

                        <p>{{ $scenario['condition'] }}</p>

                        <span class="badge bg-{{$color}}">
                            Emergency Level
                        </span>

                        <div class="mt-3">

                            <a href="/simulate/{{$index}}" class="btn btn-{{$color}} w-100">
                                ▶ Simulate Case
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>

</body>
</html>