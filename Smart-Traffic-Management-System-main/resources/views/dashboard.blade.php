<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>भारतीय मार्ग सुरक्षा व्यवस्था</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Horizontal Movement of Indian Flag Colors */
        @keyframes horizontalWave {
            0% {
                background-position: 0 0;
            }
            50% {
                background-position: 100% 0;
            }
            100% {
                background-position: 0 0;
            }
        }

        /* Horizontal Stripe with Moving Colors */
        .flag-stripe {
            height: 90px;
            width: 100%;
            background: linear-gradient(90deg, #FF9933 33%, #138808 33%, #138808 66%, #FFFFFF 66%, #FFFFFF 100%);
            background-size: 300% 100%;
            animation: horizontalWave 15s linear infinite;
        }

        /* Body and General Styles */
        body {
            margin: 0;
            padding: 0;
            background-color: #f2f6fc;
            min-height: 100vh;
        }

        /* Navbar styles */
        .navbar {
            background-color: #003366 !important;
        }

        .navbar-brand, .nav-link, .navbar-text {
            color: white !important;
        }

        .content {
            padding-top: 80px;
        }

        .card {
            margin-top: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            background-color: rgba(255, 255, 255, 0.8);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        h1 {
            color: #003366;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .navbar-brand {
            font-family: 'Mukta', sans-serif;
            font-size: 36px;
            font-weight: bold;
        }

        .navbar-brand span {
            display: inline-block;
            padding: 0 5px;
        }

        .saffron { color: #FF9933; }
        .white { color: #FFFFFF; }
        .green { color: #138808; }

        /* Custom Button Styles */
        .btn-custom {
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: bold;
        }
        /* Card Content */
        .card-body {
            padding: 20px;
        }

        /* Form Styles */
        .fine-form input {
            border-radius: 8px;
        }
    .marq {
        font-size: 18px;
    }

    .geek2 p {
        display: inline-block;
        margin-right: 30px; /* Add space between the messages */
    }

    .inline {
        display: inline; /* Ensures all the <p> elements are in a single line */
    }

    </style>
</head>
<body>

<!-- Horizontal Flag Stripe (Moving) -->
<div class="flag-stripe"></div>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <span class="saffron">भारतीय</span> 
            <span class="white">मार्ग</span>
            <span class="white">सुरक्षा</span> 
            <span class="green">व्यवस्था</span> 
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                @auth
                    <li class="nav-item me-3">
                        <span class="navbar-text">
                            Welcome, {{ Auth::user()->name }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="btn btn-outline-light btn-custom">Logout</a>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-custom">Login</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<marquee class="marq" direction="left" loop="">
    <div class="geek2">
        <p class="inline">Track traffic across your local area using भारतीय मार्ग सुरक्षा व्यवस्था</p>
        <p class="inline">Report accidents and traffic using भारतीय मार्ग सुरक्षा व्यवस्था</p>
        <p class="inline">Pay your fines instantly using भारतीय मार्ग सुरक्षा व्यवस्था</p>
    </div>
</marquee>


@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- Main Content -->
<div class="container content">
    <h1>नमस्ते!</h1>

    <div class="row">
        <!-- Card 1 -->
        <div class="col-md-4">
            <div class="card text-center p-3">
                <div class="card-body">
                    <h5 class="card-title">View Traffic Map</h5>
                    <p class="card-text">Check the latest accident and traffic congestion.</p>
                    <a href="{{ route('traffic.map') }}" class="btn btn-danger btn-custom">View Map</a>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4">
            <div class="card text-center p-3">
                <div class="card-body">
                    <h5 class="card-title">Report an Accident</h5>
                    <p class="card-text">Report a new traffic incident or accident easily.</p>
                    <a href="{{ route('report.store') }}" class="btn btn-success btn-custom">Report Now</a>
                </div>
            </div>
        </div>

        <!-- Card 3: Fine System -->
        <div class="col-md-4">
            <div class="card text-center p-3">
                <div class="card-body">
                    <h5 class="card-title">Pay Traffic Fine</h5>
                    <p class="card-text">Check for fines and pay them for your vehicle.</p>
                    <a href="{{ route('fine.check') }}" class="btn btn-warning btn-custom">Check Fine</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
