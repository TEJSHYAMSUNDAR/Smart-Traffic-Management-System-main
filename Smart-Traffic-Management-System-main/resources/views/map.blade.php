<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traffic and Accident Map</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        #map { 
            height: 500px; 
            width: 100%; 
            border-radius: 8px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        body {
            background-color: #f2f6fc;
        }
        .navbar {
            background-color: #003366 !important; /* Dark blue navbar */
        }
        .container {
            margin-top: 30px;
        }
        .saffron { color: #FF9933; }  /* Saffron */
        .white { color: #FFFFFF; }    /* White */
        .green { color: #138808; }
        .map-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .map {
            flex: 3;
        }
        .report-list {
            flex: 1;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 15px;
            max-height: 500px;
            overflow-y: auto;
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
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

    <!-- Main Content -->
    <div class="container">
        <h1 class="text-center mt-5 mb-4">Traffic and Accident Map</h1>

        <!-- Map and Accident Reports in a flexbox container -->
        <div class="map-container">
            <!-- Map -->
            <div class="map">
                <div id="map"></div>
            </div>

            <!-- Accident Reports List -->
            <div class="report-list">
                <h4>Accident Reports</h4>
                <div class="list-group">
                    <!-- Displaying all accident reports -->
                    @foreach($reports as $report)
                        <div class="list-group-item">
                            <h5>{{ $report->description }}</h5>
                            <p><strong>Location:</strong> Latitude: {{ $report->latitude }}, Longitude: {{ $report->longitude }}</p>
                            <p><strong>Severity:</strong> {{ $report->severity }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Success Message (if any) -->
        @if(session('success'))
            <div class="alert alert-success mt-3">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
    // Initialize the map, centered on Jalandhar (or any desired location)
    var map = L.map('map').setView([31.3260, 75.5762], 10);  // Centered at Jalandhar

    // Set the tile layer for the map (OpenStreetMap)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: 'Map data &copy; OpenStreetMap contributors'
    }).addTo(map);

    // Accident Reports from the backend
    var accidentReports = @json($reports);

    // Function to determine marker color based on severity
    function getMarkerColor(severity) {
        switch(severity.toLowerCase()) {
            case 'high':
                return 'red';  // Red for high severity
            case 'medium':
                return 'orange';  // Orange for medium severity
            case 'low':
                return 'green';  // Green for low severity
            default:
                return 'blue';  // Default color for unknown severity
        }
    }

    // Add markers for each accident report with severity-based color
    accidentReports.forEach(function(report) {
        var color = getMarkerColor(report.severity);  // Get the color based on severity

        // Create the marker with the color
        var marker = L.circleMarker([report.latitude, report.longitude], {
            radius: 8,  // Size of the marker
            fillColor: color,  // Color based on severity
            color: color,  // Border color matching the fill
            weight: 1,  // Border weight
            opacity: 1,  // Border opacity
            fillOpacity: 0.7  // Fill opacity
        }).addTo(map);

        // Bind a popup to each marker
        marker.bindPopup('<b>Accident</b><br><strong>Severity:</strong> ' + report.severity +
                         '<br><strong>Description:</strong> ' + report.description);
    });
</script>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
