<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Fine - Traffic Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #003366 !important; /* Dark blue navbar */
        }
        .saffron { color: #FF9933; }  /* Saffron */
        .white { color: #FFFFFF; }    /* White */
        .green { color: #138808; }
        .card {
            border-radius: 15px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #003366;
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .btn-custom {
            background-color: #28a745;
            color: white;
            font-weight: 600;
            border-radius: 25px;
            padding: 10px 25px;
        }
        .btn-custom:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">
            <span class="saffron">भारत</span> 
            <span class="white">मार्ग</span>
            <span class="white">सुरक्षा</span> 
            <span class="green">व्यवस्था</span> 
        </a>
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('भारतीयमार्गसुरक्षाव्यवस्था') }}">Dashboard</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-center">
                <h3>Pay Traffic Fine</h3>
            </div>
            <div class="card-body">

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Error Message -->
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Fine Details -->
                <h5 class="mb-3">Vehicle Number: <span class="text-primary">{{ $fine->vehicle_number }}</span></h5>
                <p><strong>Fine Amount:</strong> ₹{{ number_format($fine->fine_amount, 2) }}</p>
                <p><strong>Status:</strong> 
                    @if($fine->status == 'pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                    @else
                        <span class="badge bg-success">Paid</span>
                    @endif
                </p>

                <!-- Payment Form -->
                @if($fine->status == 'pending')
                    <form action="{{ route('fine.pay') }}" method="POST" class="mt-4">
                        @csrf
                        <input type="hidden" name="fine_id" value="{{ $fine->id }}">
                        <input type="hidden" name="vehicle_number" value="{{ $fine->vehicle_number }}">

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email address" required>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="" selected disabled>Select payment method</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="debit_card">Debit Card</option>
                                <option value="net_banking">Net Banking</option>
                                <option value="upi">UPI</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom">Proceed to Pay</button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-success mt-4" role="alert">
                        This fine has already been paid. Thank you!
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
