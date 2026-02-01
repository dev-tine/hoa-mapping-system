<?php
// add_property.php

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aviihai";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = "";
$error   = "";

// Handle form submission for multiple polygons
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['polygons']) && is_array($_POST['polygons'])) {
        $polygons = $_POST['polygons'];
        $inserted = 0;
        $failed   = 0;

        foreach ($polygons as $poly) {
            $hsn      = $poly['hsn'];
            $geometry = $poly['geometry'];

            // Validate inputs
            if (empty($hsn) || empty($geometry)) {
                $failed++;
                continue;
            }

            // Insert into polygons with status='vacant'
            $stmt = $conn->prepare("
                INSERT INTO polygons (hsn, geometry, status, created_at, updated_at)
                VALUES (?, ST_GeomFromGeoJSON(?), 'vacant', NOW(), NOW())
            ");
            $stmt->bind_param("ss", $hsn, $geometry);

            if ($stmt->execute()) {
                $inserted++;
            } else {
                $failed++;
            }

            $stmt->close();
        }

        if ($inserted > 0) {
            $success = "$inserted polygon(s) added successfully.";
        }
        if ($failed > 0) {
            $error = "$failed polygon(s) failed to add.";
        }
    } else {
        $error = "No polygon data received.";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVIIHAI - Add Property</title>
    <link href="img/icon.png" rel="icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" 
          href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
    <!-- Leaflet Draw CSS -->
    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/house.css">
    <style>
        /* Map Container */
        #map {
            height: 600px;
            width: 100%;
            border: 2px solid #001e52;
            border-radius: 8px;
            margin-top: 20px;
        }
        .back-button {
            position: absolute;
            right: 20px;
        }
        .delete-button {
            display: none;
            margin-top: 10px;
        }
        .notification {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar text-light d-flex align-items-center px-3">
        <div class="search-bar flex-grow-1 d-flex align-items-center">
            <input type="text" class="form-control rounded-pill" placeholder="Search...">
            <button class="btn search-icon">
                <i class="fas fa-search"></i>
            </button>
        </div>
        <div>
            <button class="btn" id="notification-button">
                <svg fill="#001e52" width="36px" height="36px" viewBox="0 0 32 32"
                     xmlns="http://www.w3.org/2000/svg" class="bell-svg">
                    <path d="M4 20q0 1.632 1.6 3.008t4.384 2.208 6.016 0.8 6.016-0.8 4.384-2.208 1.6-3.008q0-1.792-1.984-3.296v-2.688q0-3.04-1.696-5.536t-4.384-3.68q0.064-0.416 0.064-0.8 0-1.632-1.184-2.816t-2.816-1.184-2.816 1.184-1.184 2.816q0 0.384 0.064 0.8-2.688 1.184-4.384 3.68t-1.664 5.536v2.688q-2.016 1.504-2.016 3.296zM12 28q0 1.664 1.184 2.848t2.816 1.152 2.816-1.152 1.184-2.848q0-0.096-0.032-0.32-2.208 0.32-3.968 0.32t-3.968-0.32q0 0.064 0 0.16t-0.032 0.16z"></path>
                </svg>
            </button>
        </div>
        <div>
            <button class="btn logout-icon-btn">
                <svg class="logout-icon-svg closed-door" width="20px" height="20px" 
                     viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg" style="stroke: pink">
                    <path d="M3 21H21M18 21V6.2C18 5.0799 18 4.51984 17.782 4.09202C17.5903 3.71569 17.2843 3.40973 16.908 3.21799C16.4802 3 15.9201 3 14.8 3H9.2C8.0799 3 7.51984 3 7.09202 3.21799C6.71569 3.40973 6.40973 3.71569 6.21799 4.09202C6 4.51984 6 5.0799 6 6.2V21M15 12H15.01" 
                          stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <svg class="logout-icon-svg open-door" width="20px" height="20px" 
                     viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 21.0001L14 21V5.98924C14 4.6252 14 3.94318 13.7187 3.47045C13.472 3.05596 13.0838 2.74457 12.6257 2.59368C12.1032 2.42159 11.4374 2.56954 10.1058 2.86544L7.50582 3.44322C6.6117 3.64191 6.16464 3.74126 5.83093 3.98167C5.53658 4.19373 5.30545 4.48186 5.1623 4.8152C5 5.19312 5 5.65108 5 6.56702V21.0001M13.994 5.00007H15.8C16.9201 5.00007 17.4802 5.00007 17.908 5.21805C18.2843 5.4098 18.5903 5.71576 18.782 6.09209C19 6.51991 19 7.07996 19 8.20007V21.0001H21M11 12.0001H11.01"
                          stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>
    <div class="topbar bg-primary text-light d-flex align-items-center justify-content-between px-3 d-md-none">
        <button class="btn btn-link text-light" id="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    <div class="container-fluid">
        <div class="row flex-nowrap content">
            <nav id="sidebar" class="col-md-2 d-md-block sidebar p-0">
                <div class="logo">
                    <img src="img/aviihai2.png" alt="Logo" style="width:50%; height: 80%; margin-bottom: 20px; margin-top: 10px">
                    <h6 style="font-weight: 600">ANDREA VILLAGE II HOMEOWNERS ASSOCIATION INC.</h6>
                </div>
                <ul class="nav flex-column p-3">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="resident_management.php">
                            <i class="fas fa-users"></i> Resident Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="house_management.php">
                            <i class="fas fa-house-user"></i> House Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="payment_management.php">
                            <i class="fas fa-coins"></i> Payment Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">
                            <i class="fas fa-file-alt"></i> Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="settings.php">
                            <i class="fas fa-cogs"></i> Settings
                        </a>
                    </li>
                </ul>
            </nav>

            <main class="col-md-10 ms-sm-auto px-md-4 main-content">
                <!-- HEADER SECTION -->
                <div class="header-section d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center">
                        <h2 class="page-title">Add Property</h2>
                        <!-- Back Button -->
                        <button class="btn btn-secondary back-button" onclick="window.location.href='house_management.php'">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                    </div>
                </div>

                <!-- Notification Messages -->
                <?php if ($success): ?>
                    <div class="alert alert-success notification" role="alert">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger notification" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- Leaflet Map -->
                <div id="map"></div>

                <!-- Delete Button -->
                <button id="deleteButton" class="btn btn-danger delete-button">Delete Selected Property</button>

                <!-- Form to Submit Polygons -->
                <form id="polygonForm" class="mt-4" method="POST" action="add_property.php">
                    <div id="polygonContainer">
                        <!-- Dynamically added polygons go here -->
                    </div>
                    <button type="submit" class="btn btn-primary">Save All Polygons</button>
                </form>
            </main>
        </div>
    </div>

    <!-- Sticky Bottom Bar -->
    <div class="bottom-bar bg-dark text-light text-center p-2">
        <p class="m-0">
            Powered by AVIIHAI | 
            <span id="date-time"></span>
        </p>
    </div>

    <!-- JS for Date & Time -->
    <script>
        function updateTime() {
            const now = new Date();
            const options = {
                timeZone: "Asia/Manila",
                year: "numeric",
                month: "long",
                day: "numeric",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit" 
            };
            document.getElementById("date-time").textContent = now.toLocaleString("en-US", options);
        }
        setInterval(updateTime, 1000); // Update every second
    </script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleButton = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');

        toggleButton?.addEventListener('click', () => {
            sidebar.classList.toggle('d-none');
            sidebar.classList.toggle('d-block');
        });
    </script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
    <!-- Leaflet Draw JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
      // Initialize the map
      var map = L.map('map').setView([14.444688, 120.954563], 17);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
      }).addTo(map);

      var drawnItems = new L.FeatureGroup();
      map.addLayer(drawnItems);

      var drawControl = new L.Control.Draw({
        edit: { featureGroup: drawnItems },
        draw: {
          polygon: {
            allowIntersection: false,
            showArea: true,
            shapeOptions: { color: 'gray' }
          },
          polyline: false,
          rectangle: false,
          circle: false,
          marker: false,
          circlemarker: false
        }
      });
      map.addControl(drawControl);

      // On creation of new polygon
      map.on(L.Draw.Event.CREATED, function (event) {
          const layer = event.layer;
          // Generate HSN
          $.ajax({
              url: 'generate_hsn.php',
              method: 'GET',
              success: function(data) {
                  let hsn = data.trim();
                  layer.setStyle({ color: 'gray' });
                  layer.bindPopup(`<strong>HSN:</strong> ${hsn}<br><strong>Created At:</strong> Not Saved Yet`);
                  drawnItems.addLayer(layer);

                  // Store HSN and geometry in hidden form fields
                  const geojson = layer.toGeoJSON();
                  addPolygonToForm(hsn, JSON.stringify(geojson.geometry));
              },
              error: function() {
                  alert('Error generating HSN.');
              }
          });
      });

      // Add polygon data to form
      function addPolygonToForm(hsn, geometry) {
          const container = $('#polygonContainer');
          const polygonId = 'polygon_' + hsn;

          const polygonHTML = `
            <div class="card mb-3" id="${polygonId}">
                <div class="card-body">
                    <h5 class="card-title">${hsn}</h5>
                    <input type="hidden" name="polygons[${hsn}][hsn]" value="${hsn}">
                    <input type="hidden" name="polygons[${hsn}][geometry]" value='${geometry}'>
                    <button type="button" class="btn btn-danger btn-sm remove-polygon-btn" data-hsn="${hsn}">
                      Remove
                    </button>
                </div>
            </div>
          `;
          container.append(polygonHTML);
      }

      // Remove polygon from map & form
      $(document).on('click', '.remove-polygon-btn', function() {
          const hsn = $(this).data('hsn');
          $('#polygon_' + hsn).remove();
          drawnItems.eachLayer(function(layer) {
              const content = layer.getPopup()?.getContent() || '';
              if (content.includes(hsn)) {
                  drawnItems.removeLayer(layer);
              }
          });
      });

      // Validate form
      $('#polygonForm').on('submit', function(e) {
          if ($('#polygonContainer').children().length === 0) {
              alert('Please draw and add at least one property (polygon) before saving.');
              e.preventDefault();
              return;
          }
      });

      // Load existing polygons from polygons table
      function loadExistingPolygons() {
          $.ajax({
              url: 'fetch_polygons.php',
              type: 'GET',
              dataType: 'json',
              success: function(response) {
                  if (response.status === 'success') {
                      const polygons = response.polygons;
                      polygons.forEach(function(poly) {
                          let geo = JSON.parse(poly.geojson);
                          let latlngs = [];
                          if (geo.type === 'Polygon') {
                              geo.coordinates[0].forEach(function(coord) {
                                  latlngs.push([coord[1], coord[0]]);
                              });
                          } else if (geo.type === 'MultiPolygon') {
                              geo.coordinates[0][0].forEach(function(coord) {
                                  latlngs.push([coord[1], coord[0]]);
                              });
                          }
                          let color = (poly.status === 'occupied') ? 'green' : 'gray';
                          let polygonLayer = L.polygon(latlngs, { color: color });

                          // Add "Delete" button if it's vacant
                          let popupContent = `
                            <strong>HSN:</strong> ${poly.hsn}<br>
                            <strong>Status:</strong> ${poly.status}
                          `;
                          if (poly.status === 'vacant') {
                              popupContent += `
                                <br><button class="btn btn-danger btn-sm delete-db-btn" data-hsn="${poly.hsn}">
                                  Delete (Vacant)
                                </button>
                              `;
                          }
                          polygonLayer.bindPopup(popupContent);
                          drawnItems.addLayer(polygonLayer);
                      });
                  }
              }
          });
      }
      loadExistingPolygons();

      // Listen for clicks on the "Delete (Vacant)" button
      map.on('popupopen', function(e) {
          // Because the button is in the popup
          $('.delete-db-btn').off('click').on('click', function() {
              const hsn = $(this).data('hsn');
              if (!confirm('Are you sure you want to delete this vacant polygon?')) return;

              // AJAX call to delete from DB
              $.ajax({
                  url: 'delete_polygon.php',
                  type: 'POST',
                  data: { hsn: hsn },
                  dataType: 'json',
                  success: function(rsp) {
                      if (rsp.status === 'success') {
                          // Remove from map
                          drawnItems.eachLayer(function(layer) {
                              const content = layer.getPopup()?.getContent() || '';
                              if (content.includes(hsn)) {
                                  drawnItems.removeLayer(layer);
                              }
                          });
                          alert('Polygon deleted successfully!');
                      } else {
                          alert('Error deleting polygon: ' + rsp.message);
                      }
                  },
                  error: function() {
                      alert('Error deleting polygon from DB.');
                  }
              });
          });
      });
    </script>
</body>
</html>
