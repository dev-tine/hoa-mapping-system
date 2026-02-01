<?php
// house_management.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AVIIHAI - House Management</title>
    <link href="img/icon.png" rel="icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/house.css">
    <style>
        /* Main Maps */
        #mapStatus, #mapPayment {
            height: 500px;
            width: 100%;
            border: 2px solid #001e52;
            border-radius: 8px;
        }

        #alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        /* Mini-map in the modal */
        #miniMap {
            height: 300px;
            width: 100%;
            border: 1px solid #999;
            border-radius: 6px;
            margin-top: 10px;
        }

        /* Table row hover to indicate clickability */
        .property-record-table table tbody tr:hover {
            background-color: #f5f5f5;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar text-light d-flex align-items-center px-3">
        <div class="search-bar flex-grow-1 d-flex align-items-center">
            <!-- ADDED oninput EVENT HERE -->
            <input type="text" class="form-control rounded-pill" placeholder="Search..."
                   id="searchInput" oninput="filterTable();">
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
                <!-- Alert Container -->
                <div id="alert-container"></div>

                <div class="header-section d-flex justify-content-between align-items-center mb-4 mt-3">
                    <div class="d-flex align-items-center">
                        <h2 class="page-title">House Management</h2>
                    </div>
                    <button class="btn btn-add-house" onclick="window.location.href='add_property.php'">
                        <i class="fas fa-plus"></i> Add Property
                    </button>
                </div>

                <!-- SUMMARY & MAP (the sections to hide during search) -->
                <div class="summary-overview mb-4" id="summarySection">
                    <h5 class="section-title">Status Breakdown</h5>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="card card-hover shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-2">Owned</h5>
                                        <p class="card-text fs-3 fw-bold text-primary" id="count-owned">0</p>
                                    </div>
                                    <div class="icon-circle bg-primary text-white">
                                        <i class="fas fa-home fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card card-hover shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-2">Rented</h5>
                                        <p class="card-text fs-3 fw-bold text-info" id="count-rented">0</p>
                                    </div>
                                    <div class="icon-circle bg-info text-white">
                                        <i class="fas fa-key fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card card-hover shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-2">Business</h5>
                                        <p class="card-text fs-3 fw-bold text-warning" id="count-business">0</p>
                                    </div>
                                    <div class="icon-circle bg-warning text-white">
                                        <i class="fas fa-briefcase fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card card-hover shadow-sm">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-2">Vacant</h5>
                                        <p class="card-text fs-3 fw-bold text-success" id="count-vacant">0</p>
                                    </div>
                                    <div class="icon-circle bg-success text-white">
                                        <i class="fas fa-building fa-lg"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="house-map-section mb-4" id="mapSection">
                    <h5 class="section-title">Interactive Subdivision Map</h5>
                    <ul class="nav nav-tabs" id="mapTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="status-tab" data-bs-toggle="tab"
                                    data-bs-target="#status" type="button" role="tab"
                                    aria-controls="status" aria-selected="true">
                                AV2 Map
                            </button>
                        </li>

                    </ul>
                    <div class="tab-content" id="mapTabsContent">
                        <div class="tab-pane fade show active" id="status" role="tabpanel" aria-labelledby="status-tab">
                            <div id="mapStatus"></div>
                        </div>
                        <div class="tab-pane fade" id="payment-status" role="tabpanel" aria-labelledby="payment-status-tab">
                            <div id="mapPayment"></div>
                        </div>
                    </div>
                </div>

                <div class="property-table-section mb-4">
                    <h5 class="section-title">Property Records</h5>
                    <div class="property-record-table">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>HSN</th>
                                    <th>HUSN</th>
                                    <th>Resident Name</th>
                                    <th>Street</th>
                                    <th>Address</th>
                                    <th>Housing Status</th>
                                    <th>Dues Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="occupantTableBody">
                                <!-- Populated by fetch_properties.php -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="bottom-bar bg-dark text-light text-center p-2">
        <p class="m-0">
            Powered by AVIIHAI |
            <span id="date-time"></span>
        </p>
    </div>

    <!-- Assign Resident Modal -->
    <div class="modal fade" id="assignResidentModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form id="assignResidentForm">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Assign Resident to Polygon</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="hsn" id="assignHsnInput">
              <div class="mb-3">
                <label for="residentSelect">Select Head Owner</label>
                <select name="resident_id" id="residentSelect" class="form-select" required>
                  <option value="">-- Select --</option>
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button class="btn btn-primary" type="submit">Assign</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- VIEW OCCUPANT MODAL with mini-map -->
    <div class="modal fade" id="viewOccupantModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">View Resident</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <p><strong>Name:</strong> <span id="view_name"></span></p>
            <p><strong>HSN/HUSN:</strong> <span id="view_hsn"></span> / <span id="view_husn"></span></p>
            <p><strong>Address:</strong> <span id="view_address"></span></p>
            <p><strong>Street:</strong> <span id="view_street"></span></p>
            <p><strong>Housing Status:</strong> <span id="view_housing_status"></span></p>
            <p><strong>Dues Status:</strong> <span id="view_dues_status"></span></p>

            <!-- The mini-map -->
            <div id="miniMap"></div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    // ========== DON'T REMOVE ANYTHING, JUST ADDED SEARCH FUNCTIONALITY =========

    // 1) The main maps
    var mapStatus  = L.map('mapStatus').setView([14.444688, 120.954563], 17);
    var mapPayment = L.map('mapPayment').setView([14.444688, 120.954563], 17);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mapStatus);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mapPayment);

    var drawnItemsStatus  = new L.FeatureGroup().addTo(mapStatus);
    var drawnItemsPayment = new L.FeatureGroup().addTo(mapPayment);

    // 2) Utility for alerts
    function showAlert(msg, type='info') {
      var id = 'alert_' + Date.now();
      var html = `
        <div id="${id}" class="alert alert-${type} alert-dismissible fade show" role="alert">
          ${msg}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      `;
      $('#alert-container').append(html);
      setTimeout(function() {
        $('#' + id).fadeOut(500, function() { $(this).remove(); });
      }, 5000);
    }

    // 3) Polygons
    function fetchPolygons() {
      $.ajax({
        url: 'fetch_polygons.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
          if (data.status === 'success') {
            populateMaps(data.polygons);
          } else {
            showAlert('Error fetching polygons: ' + data.message, 'danger');
          }
        },
        error: function() {
          showAlert('Error fetching polygons.', 'danger');
        }
      });
    }

    function populateMaps(polygons) {
      drawnItemsStatus.clearLayers();
      drawnItemsPayment.clearLayers();

      polygons.forEach(function(poly) {
        let geo = JSON.parse(poly.geojson);
        let latlngs = [];

        if (geo.type === 'Polygon') {
          geo.coordinates[0].forEach(coord => latlngs.push([coord[1], coord[0]]));
        } else if (geo.type === 'MultiPolygon') {
          geo.coordinates[0][0].forEach(coord => latlngs.push([coord[1], coord[0]]));
        }

        // color = green if 'occupied', else gray
        let color = (poly.status === 'occupied') ? 'green' : 'gray';

        let polygonStatus = L.polygon(latlngs, { color }).addTo(drawnItemsStatus);
        let polygonPayment = L.polygon(latlngs, { color }).addTo(drawnItemsPayment);

        let popupHtml = `
          <b>HSN:</b> ${poly.hsn}<br>
          <b>Status:</b> ${poly.status}<br>
          <button class="btn btn-sm btn-success assign-resident-btn mt-2" data-hsn="${poly.hsn}">
            <i class="fas fa-user-plus"></i> Assign Resident
          </button>
        `;
        polygonStatus.bindPopup(popupHtml);
        polygonPayment.bindPopup(popupHtml);
      });

      mapStatus.on('popupopen', function() { bindAssignButtons(); });
      mapPayment.on('popupopen', function() { bindAssignButtons(); });
    }

    function bindAssignButtons() {
      $('.assign-resident-btn').off('click').on('click', function() {
        let hsn = $(this).data('hsn');
        $('#assignHsnInput').val(hsn);
        $('#residentSelect').empty().append('<option value="">-- Select --</option>');

        // fetch head owners
        $.ajax({
          url: 'fetch_all_residents.php',
          type: 'GET',
          dataType: 'json',
          success: function(rsp) {
            if (rsp.status === 'success') {
              let sel = $('#residentSelect');
              rsp.residents.forEach(function(r) {
                sel.append(`<option value="${r.id}">${r.full_name}</option>`);
              });
              $('#assignResidentModal').modal('show');
            } else {
              showAlert('Error: ' + rsp.message, 'danger');
            }
          },
          error: function() {
            showAlert('Error fetching residents.', 'danger');
          }
        });
      });
    }

    // Submit "Assign Resident" => refresh
    $('#assignResidentForm').on('submit', function(e) {
      e.preventDefault();
      let formData = $(this).serialize();

      $.ajax({
        url: 'assign_resident.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(rsp) {
          if (rsp.status === 'success') {
            showAlert(rsp.message, 'success');
            $('#assignResidentModal').modal('hide');
            fetchOccupants();
            fetchPolygons();
          } else {
            showAlert('Error: ' + rsp.message, 'danger');
          }
        },
        error: function() {
          showAlert('Error assigning resident.', 'danger');
        }
      });
    });

    // 4) Occupant Table
    function fetchOccupants() {
      $.ajax({
        url: 'fetch_properties.php',
        type: 'GET',
        dataType: 'json',
        success: function(rsp) {
          if (rsp.status==='success') {
            populateOccupantTable(rsp.occupants);
            updateSummaryCounts(rsp.occupants);
          } else {
            showAlert('Error: ' + rsp.message, 'danger');
          }
        },
        error: function() {
          showAlert('Error fetching occupant data.', 'danger');
        }
      });
    }

    function populateOccupantTable(occupants) {
      var tbody = $('#occupantTableBody');
      tbody.empty();

      occupants.forEach(function(o) {
        let row = `
          <tr class="occupant-row"
              data-hsn="${o.hsn}"
              data-husn="${o.husn}"
              data-fullname="${o.full_name}"
              data-address="${o.address}"
              data-street="${o.street}"
              data-housing_status="${o.housing_status}"
              data-dues_status="${o.dues_status}">
            <td>${o.hsn}</td>
            <td>${o.husn}</td>
            <td>${o.full_name}</td>
            <td>${o.street}</td>
            <td>${o.address}</td>
            <td>${o.housing_status}</td>
            <td>${o.dues_status}</td>
            <td>
              <button class="btn btn-sm btn-danger remove-occupant-btn" data-husn="${o.husn}">
                <i class="fas fa-trash"></i> Remove
              </button>
            </td>
          </tr>
        `;
        tbody.append(row);
      });

      bindRemoveButtons();
      bindRowClicks(); // Let table rows open the "View Occupant" modal
    }

    function bindRemoveButtons() {
      $('.remove-occupant-btn').off('click').on('click', function() {
        if (!confirm('Remove this occupant?')) return;
        let husn = $(this).data('husn');

        $.ajax({
          url: 'remove_resident.php',
          type: 'POST',
          data: { husn },
          dataType: 'json',
          success: function(rsp) {
            if (rsp.status==='success') {
              showAlert(rsp.message, 'success');
              fetchOccupants();
              fetchPolygons();
            } else {
              showAlert('Error: ' + rsp.message, 'danger');
            }
          },
          error: function() {
            showAlert('An error occurred while removing occupant.', 'danger');
          }
        });
      });
    }

    // ------------- Mini-Map for Occupant Row Click -------------
    let miniMap = null;
    function bindRowClicks() {
      $('.occupant-row').off('click').on('click', function(e) {
        if ($(e.target).closest('.remove-occupant-btn').length) return;

        let hsn  = $(this).data('hsn');
        let husn = $(this).data('husn');
        let name = $(this).data('fullname');
        let addr = $(this).data('address');
        let strt = $(this).data('street');
        let hst  = $(this).data('housing_status');
        let dst  = $(this).data('dues_status');

        // Fill occupant data in the modal
        $('#view_name').text(name);
        $('#view_hsn').text(hsn);
        $('#view_husn').text(husn);
        $('#view_address').text(addr);
        $('#view_street').text(strt);
        $('#view_housing_status').text(hst);
        $('#view_dues_status').text(dst);

        initMiniMap();
        fetchSinglePolygon(hsn, hst);

        $('#viewOccupantModal').modal('show');
      });
    }

    function initMiniMap() {
      if (miniMap) {
        miniMap.remove();
      }
      miniMap = L.map('miniMap').setView([14.444688, 120.954563], 17);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
      }).addTo(miniMap);
    }

    function fetchSinglePolygon(hsn, occupantStatus) {
      $.ajax({
        url: 'fetch_single_polygon.php?hsn=' + hsn,
        type: 'GET',
        dataType: 'json',
        success: function(rsp) {
          if (rsp.status === 'success') {
            let p = rsp.polygon;
            let geo = JSON.parse(p.geojson);
            let latlngs = [];
            if (geo.type === 'Polygon') {
              geo.coordinates[0].forEach(c => latlngs.push([c[1], c[0]]));
            } else if (geo.type === 'MultiPolygon') {
              geo.coordinates[0][0].forEach(c => latlngs.push([c[1], c[0]]));
            }

            // Decide color by occupant's housing status
            let color;
            let st = occupantStatus.toLowerCase();
            if (st==='owned')   color = 'blue';
            else if (st==='rented') color = 'cyan';
            else if (st==='business') color = 'orange';
            else color = 'gray'; // fallback

            let layer = L.polygon(latlngs, { color }).addTo(miniMap);

            miniMap.fitBounds(layer.getBounds());
            miniMap.setZoom(18);
          } else {
            showAlert('Error loading occupant polygon: ' + rsp.message, 'danger');
          }
        },
        error: function() {
          showAlert('Error fetching occupant polygon.', 'danger');
        }
      });
    }

    // Summaries
    function updateSummaryCounts(occupants) {
      var owned=0, rented=0, business=0;
      occupants.forEach(function(o) {
        var st = (o.housing_status || '').toLowerCase();
        if (st==='owned')   owned++;
        else if (st==='rented') rented++;
        else if (st==='business') business++;
      });
      // vacant from polygons
      $.ajax({
        url: 'fetch_polygons.php',
        type: 'GET',
        dataType: 'json',
        success: function(pData) {
          if (pData.status==='success') {
            var vacCount = 0;
            pData.polygons.forEach(function(pg) {
              if (pg.status==='vacant') {
                vacCount++;
              }
            });
            $('#count-vacant').text(vacCount);
          }
        }
      });
      $('#count-owned').text(owned);
      $('#count-rented').text(rented);
      $('#count-business').text(business);
    }

    $(document).ready(function(){
      fetchPolygons();
      fetchOccupants();

      // Time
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
      setInterval(updateTime, 1000);

      $('#viewOccupantModal').on('shown.bs.modal', function() {
        if (miniMap) {
          miniMap.invalidateSize();
        }
      });
    });


    // ========== NEW CLIENT-SIDE SEARCH FUNCTION =========
    function filterTable() {
      const input = document.getElementById("searchInput");
      const filterText = input.value.toLowerCase();

      // Hide summary & map if we have any search text
      const summarySection = document.getElementById("summarySection");
      const mapSection = document.getElementById("mapSection");

      if (filterText) {
        summarySection.style.display = "none";
        mapSection.style.display = "none";
      } else {
        summarySection.style.display = "";
        mapSection.style.display = "";
      }

      // Get all occupant rows
      const tableBody = document.getElementById("occupantTableBody");
      const rows = tableBody.getElementsByTagName("tr");

      for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        const textContent = row.textContent.toLowerCase();
        if (textContent.indexOf(filterText) > -1) {
          row.style.display = "";
        } else {
          row.style.display = "none";
        }
      }
    }
    </script>
</body>
</html>
