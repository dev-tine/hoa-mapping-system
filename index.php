<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVIIHAI - Dashboard</title>
    <link href="img/icon.png" rel="icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
     <!-- Top Bar -->
    <div class="top-bar text-light d-flex align-items-center px-3">
        <div class="search-bar flex-grow-1 d-flex align-items-center">
        </div>
        <div>
            <button class="btn" id="notification-button">
                <svg fill="#001e52" width="36px" height="36px" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" class="bell-svg">
                    <path d="M4 20q0 1.632 1.6 3.008t4.384 2.208 6.016 0.8 6.016-0.8 4.384-2.208 1.6-3.008q0-1.792-1.984-3.296v-2.688q0-3.040-1.696-5.536t-4.384-3.68q0.064-0.416 0.064-0.8 0-1.632-1.184-2.816t-2.816-1.184-2.816 1.184-1.184 2.816q0 0.384 0.064 0.8-2.688 1.184-4.384 3.68t-1.664 5.536v2.688q-2.016 1.504-2.016 3.296zM12 28q0 1.664 1.184 2.848t2.816 1.152 2.816-1.152 1.184-2.848q0-0.096-0.032-0.32-2.208 0.32-3.968 0.32t-3.968-0.32q0 0.064 0 0.16t-0.032 0.16z"></path>
                </svg>
            </button>
        </div>
        <div>
    <!-- Logout Button -->
<button class="btn logout-icon-btn">
    <!-- Closed Door SVG -->
    <svg class="logout-icon-svg closed-door" width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="stroke: pink">
        <path d="M3 21H21M18 21V6.2C18 5.0799 18 4.51984 17.782 4.09202C17.5903 3.71569 17.2843 3.40973 16.908 3.21799C16.4802 3 15.9201 3 14.8 3H9.2C8.0799 3 7.51984 3 7.09202 3.21799C6.71569 3.40973 6.40973 3.71569 6.21799 4.09202C6 4.51984 6 5.0799 6 6.2V21M15 12H15.01" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <!-- Open Door SVG -->
    <svg class="logout-icon-svg open-door" width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M3 21.0001L14 21V5.98924C14 4.6252 14 3.94318 13.7187 3.47045C13.472 3.05596 13.0838 2.74457 12.6257 2.59368C12.1032 2.42159 11.4374 2.56954 10.1058 2.86544L7.50582 3.44322C6.6117 3.64191 6.16464 3.74126 5.83093 3.98167C5.53658 4.19373 5.30545 4.48186 5.1623 4.8152C5 5.19312 5 5.65108 5 6.56702V21.0001M13.994 5.00007H15.8C16.9201 5.00007 17.4802 5.00007 17.908 5.21805C18.2843 5.4098 18.5903 5.71576 18.782 6.09209C19 6.51991 19 7.07996 19 8.20007V21.0001H21M11 12.0001H11.01" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>

</div>
    </div>
    <!-- Topbar (Only visible when sidebar is hidden) -->
    <div class="topbar bg-primary text-light d-flex align-items-center justify-content-between px-3 d-md-none">
        <button class="btn btn-link text-light" id="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>  
    <div class="container-fluid">
        <div class="row flex-nowrap content">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-2 d-md-block sidebar p-0">
                <div class="logo">
                    <img src="img/aviihai2.png" alt="Logo" style="width:50%; height: 80%; margin-bottom: 20px; margin-top: 10px">
                    <h6 style="font-weight: 600">ANDREA VILLAGE II HOMEOWNERS ASSOCIATION INC.</h6>
                </div>
                <ul class="nav flex-column p-3">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="resident_management.php">
                            <i class="fas fa-users"></i> Resident Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="house_management.php">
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

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4 main-content">
                <style>
                    .header-section {
    padding: 20px 0;
    border-bottom: 2px solid #001e52; /* Navy Blue Line */
    width: 100%;
}

.page-title {
    font-size: 2rem; /* Title size */
    font-weight: bold;
    color: #001e52; /* Navy Blue */
    margin: 0;
}
                </style>
            <div class="d-flex justify-content-between mb-4">
            <!-- Header Section -->
            <div class="header-section d-flex justify-content-between align-items-center mb-4">
                <h2 class="page-title">Dashboard</h2>
            </div>
        </div>

                <div class="row">
                    <!-- Total Residents -->
                    <div class="col-md-3 mb-3">
                        <div class="card card-hover shadow-sm">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="card-title mb-2">Total Residents</h5>
                                    <p class="card-text fs-3 fw-bold text-primary">100</p>
                                </div>
                                <div class="icon-circle bg-primary text-white">
                                    <i class="fas fa-users fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- PWD -->
                    <div class="col-md-3 mb-3">
                        <div class="card card-hover shadow-sm">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="card-title mb-2">PWD</h5>
                                    <p class="card-text fs-3 fw-bold text-info">25</p>
                                </div>
                                <div class="icon-circle bg-info text-white">
                                    <i class="fas fa-wheelchair fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Senior Citizens -->
                    <div class="col-md-3 mb-3">
                        <div class="card card-hover shadow-sm">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="card-title mb-2">Senior Citizens</h5>
                                    <p class="card-text fs-3 fw-bold text-warning">30</p>
                                </div>
                                <div class="icon-circle bg-warning text-white">
                                    <i class="fas fa-user-alt fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Dues Collected -->
                    <div class="col-md-3 mb-3">
                        <div class="card card-hover shadow-sm">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="card-title mb-2">Dues Collected</h5>
                                    <p class="card-text fs-3 fw-bold text-success">₱50,000</p>
                                </div>
                                <div class="icon-circle bg-success text-white">
                                    <i class="fas fa-coins fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- House Statuses Section -->
                    <div class="col-md-6 mb-3">
                        <div class="house-statuses-box p-3">
                            <h5 class="section-title mb-3">House Statuses:</h5>
                            <div class="row">
                                <!-- Left Side: House Statuses (Cards) -->
                                <div class="col-md-6">
                                    <div class="row">
                                        <!-- Owned -->
                                        <div class="col-12 mb-3">
                                            <div class="card card-hover shadow-sm">
                                                <div class="card-body d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h6 class="card-title mb-2">Owned</h6>
                                                        <p class="card-text fs-5 fw-bold text-warning">20</p>
                                                    </div>
                                                    <div class="icon-circle bg-warning text-white">
                                                        <i class="fas fa-home"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Rented -->
                                        <div class="col-12 mb-3">
                                            <div class="card card-hover shadow-sm">
                                                <div class="card-body d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h6 class="card-title mb-2">Rented</h6>
                                                        <p class="card-text fs-5 fw-bold text-info">10</p>
                                                    </div>
                                                    <div class="icon-circle bg-info text-white">
                                                        <i class="fas fa-building"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Business Establishments -->
                                        <div class="col-12 mb-3">
                                            <div class="card card-hover shadow-sm">
                                                <div class="card-body d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h6 class="card-title mb-2">Business</h6>
                                                        <p class="card-text fs-5 fw-bold text-dark">5</p>
                                                    </div>
                                                    <div class="icon-circle bg-dark text-white">
                                                        <i class="fas fa-store"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Vacant -->
                                        <div class="col-12">
                                            <div class="card card-hover shadow-sm">
                                                <div class="card-body d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <h6 class="card-title mb-2">Vacant</h6>
                                                        <p class="card-text fs-5 fw-bold text-secondary">15</p>
                                                    </div>
                                                    <div class="icon-circle bg-secondary text-white">
                                                        <i class="fas fa-door-open"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Side: Pie Chart -->
                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="chart-container w-100">
                                        <canvas id="houseStatusChart" style="max-height: 400px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
    <div class="quick-actions-box p-3">
        <h5 class="section-title mb-3">Quick Actions:</h5>
        <div class="row g-3 h-100">
            <!-- Add Resident -->
            <div class="col-6 d-flex">
                <div class="card quick-action-card bg-add-resident shadow-sm text-center w-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <i class="fas fa-user-plus"></i>
                        <h6>Add Resident</h6>
                    </div>
                </div>
            </div>
            <!-- View Properties -->
             <style>
                .quick-action-card.bg-view-properties {
    color: #333;
}
.quick-action-card.bg-view-properties i{
    color: #17a2b8; /* Teal background */
}
.quick-action-card.bg-view-properties h6 {
    color: #333;
}
                /* View Properties */
.quick-action-card.bg-view-properties:hover {
    background-color: #17a2b8; /* Teal background */
    color: #fff;
}
.quick-action-card.bg-view-properties:hover i,
.quick-action-card.bg-view-properties:hover h6 {
    color: #fff;
}

             </style>
            <div class="col-6 d-flex">
                <div class="card quick-action-card bg-view-properties shadow-sm text-center w-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <i class="fas fa-building" ></i>
                        <h6>View Properties</h6>
                    </div>
                </div>
            </div>
            <!-- Collect Dues -->
            <div class="col-6 d-flex">
                <div class="card quick-action-card bg-collect-dues shadow-sm text-center w-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <i class="fas fa-coins"></i>
                        <h6>Collect Dues</h6>
                    </div>
                </div>
            </div>
            <!-- Generate Report -->
            <div class="col-6 d-flex">
                <div class="card quick-action-card bg-generate-report shadow-sm text-center w-100">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <i class="fas fa-file-alt"></i>
                        <h6>Generate Report</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                </div>
                <!-- User Activity Log Table -->
                <div class="row" style="padding:0 10px 0 10px">
                    <div class="col-md-12">
                        <h5 class="section-title">Activity Logs:</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Username</th>
                                        <th>Action</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Admin</td>
                                        <td>Logged In</td>
                                        <td>2025-01-10 10:00 AM</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>JohnDoe</td>
                                        <td>Updated Resident Info</td>
                                        <td>2025-01-10 10:10 AM</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Admin</td>
                                        <td>Generated Report</td>
                                        <td>2025-01-10 10:20 AM</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>JohnDoe</td>
                                        <td>Added New Resident</td>
                                        <td>2025-01-10 10:30 AM</td>
                                    </tr>
                                    <!-- Add more rows here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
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

    <!-- JS for Date and Time -->
    <script>
        function updateTime() {
            const now = new Date();
            const options = { timeZone: "Asia/Manila", year: "numeric", month: "long", day: "numeric", hour: "2-digit", minute: "2-digit", second: "2-digit" };
            document.getElementById("date-time").textContent = now.toLocaleString("en-US", options);
        }
        setInterval(updateTime, 1000); // Update every second
    </script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleButton = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
    
        toggleButton.addEventListener('click', () => {
            // Toggle 'd-none' class to show or hide the sidebar
            sidebar.classList.toggle('d-none');
            sidebar.classList.toggle('d-block'); // Ensures it displays as a block element
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('houseStatusChart').getContext('2d');
        const houseStatusChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Owned', 'Rented', 'Business', 'Vacant'],
                datasets: [{
                    data: [20, 10, 5, 15], // Replace with dynamic data if needed
                    backgroundColor: ['#ffc107', '#17a2b8', '#343a40', '#6c757d'],
                    borderColor: ['#fff', '#fff', '#fff', '#fff'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

</body>
</html>
