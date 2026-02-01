<?php
// Ensure this file has a .php extension and is placed in your project directory.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AVIIHAI - Resident Management</title>
    <link href="img/icon.png" rel="icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/resident.css">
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
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="resident_management.php">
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
                <div class="d-flex justify-content-between mb-4">
                    <!-- Header Section -->
                    <div class="header-section d-flex justify-content-between align-items-center mb-4">
                        <h2 class="page-title">Resident Management</h2>
                        <button class="btn btn-add-resident btn-info" data-bs-toggle="modal" data-bs-target="#addResidentModal">
                            <i class="fas fa-plus"></i> Add New Resident
                        </button>
                    </div>
                </div>

                <!-- Modal for Adding New Resident -->
                <div class="modal fade" id="addResidentModal" tabindex="-1" aria-labelledby="addResidentModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addResidentModalLabel">Add New Resident</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="addResidentForm">
                                    <!-- First Name -->
                                    <div class="form-group mb-3">
                                        <label for="firstName">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="firstName" name="first_name" required>
                                    </div>
                                    
                                    <!-- Middle Name -->
                                    <div class="form-group mb-3">
                                        <label for="middleName">Middle Name</label>
                                        <input type="text" class="form-control" id="middleName" name="middle_name">
                                    </div>
                                    
                                    <!-- Last Name -->
                                    <div class="form-group mb-3">
                                        <label for="lastName">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="lastName" name="last_name" required>
                                    </div>
                                    
                                    <!-- Gender -->
                                    <div class="form-group mb-3">
                                        <label for="gender">Gender <span class="text-danger">*</span></label>
                                        <select class="form-control" id="gender" name="gender" required>
                                            <option value="">-- Select Gender --</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Housing Status -->
                                    <div class="form-group mb-3">
                                        <label for="housingStatus">Housing Status <span class="text-danger">*</span></label>
                                        <select class="form-control" id="housingStatus" name="housing_status" required>
                                            <option value="">-- Select Housing Status --</option>
                                            <option value="owned">Owned</option>
                                            <option value="rented">Rented</option>
                                            <option value="business">Business Establishment</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Street -->
                                    <div class="form-group mb-3">
                                        <label for="street">Street <span class="text-danger">*</span></label>
                                        <select class="form-control" id="street" name="street" required>
                                            <option value="">-- Select Street --</option>
                                            <option value="cirmont">Cirmont Avenue</option>
                                            <option value="camagong">Camagong St.</option>
                                            <option value="ipil">Ipil St.</option>
                                            <option value="molave">Molave St.</option>
                                            <option value="yakal">Yakal St.</option>
                                            <option value="narra">Narra St.</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Address (House Number) -->
                                    <div class="form-group mb-3">
                                        <label for="address">Address (House Number) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="address" name="address" required>
                                    </div>
                                    
                                    <!-- Birthdate -->
                                    <div class="form-group mb-3">
                                        <label for="birthdate">Birthdate <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="birthdate" name="birthdate" required>
                                    </div>
                                    
                                    <!-- PWD Checkbox -->
                                    <div class="form-group mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="isPWD" name="is_pwd">
                                        <label class="form-check-label" for="isPWD">Is PWD</label>
                                    </div>
                                    
                                    <!-- Contact Info -->
                                    <div class="form-group mb-3">
                                        <label for="contactInfo">Contact Info <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="contactInfo" name="email" placeholder="Email" required>
                                        <input type="tel" class="form-control mt-2" id="phoneInfo" name="phone" placeholder="Phone" required>
                                    </div>
                                    
                                    <!-- Emergency Contact -->
                                    <div class="form-group mb-3">
                                        <label for="emergencyContact">Emergency Contact (Optional)</label>
                                        <input type="tel" class="form-control" id="emergencyContact" name="emergency_contact" placeholder="Emergency Phone">
                                    </div>
                                    
                                    <!-- Is Home Owner Checkbox -->
                                    <div class="form-group mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="isHeadOwner" name="is_head_owner">
                                        <label class="form-check-label" for="isHeadOwner">Is Home Owner</label>
                                    </div>

                                    <!-- NEW: Monthly Dues for Owned/Rented if is_head_owner=1 -->
                                    <div class="form-group mb-3" id="monthlyDuesGroup" style="display: none;">
                                        <label for="monthlyDues">Monthly Dues (₱50 or ₱100) <span class="text-danger">*</span></label>
                                        <select class="form-control" id="monthlyDues" name="monthly_dues">
                                            <option value="">-- Select Monthly Dues --</option>
                                            <option value="50">₱50</option>
                                            <option value="100">₱100</option>
                                        </select>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <button type="submit" class="btn btn-info">Add Resident</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section mb-4">
                    <form id="filterForm">
                        <div class="row">
                            <!-- Housing Status Dropdown -->
                            <div class="col-md-3 mb-3">
                                <select class="form-control" id="housingStatusFilter">
                                    <option value="">Select Housing Status</option>
                                    <option value="owned">Owned</option>
                                    <option value="rented">Rented</option>
                                    <option value="business">Business Establishment</option>
                                </select>
                            </div>

                            <!-- PWD/Senior Citizen Dropdown -->
                            <div class="col-md-3 mb-3">
                                <select class="form-control" id="pwdStatusFilter">
                                    <option value="">Select PWD/Senior Citizen Status</option>
                                    <option value="pwd">PWD</option>
                                    <option value="senior">Senior Citizen</option>
                                    <option value="na">N/A</option>
                                </select>
                            </div>

                            <!-- Street Dropdown -->
                            <div class="col-md-3 mb-3">
                                <select class="form-control" id="streetFilter">
                                    <option value="">Select Street</option>
                                    <option value="cirmont">Cirmont Avenue</option>
                                    <option value="camagong">Camagong St.</option>
                                    <option value="ipil">Ipil St.</option>
                                    <option value="molave">Molave St.</option>
                                    <option value="yakal">Yakal St.</option>
                                    <option value="narra">Narra St.</option>
                                </select>
                            </div>

                            <!-- Overdue/Paid Dropdown -->
                            <div class="col-md-3 mb-3">
                                <select class="form-control" id="duesStatusFilter">
                                    <option value="">Select Dues Status</option>
                                    <option value="overdue">Overdue</option>
                                    <option value="paid">Paid</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Resident Table -->
                <div class="resident-table">
                    <h4>Resident List</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Housing Status</th>
                                <th>PWD/Senior Citizen</th>
                                <th>Street</th>
                                <th>Contact Info</th>
                                <th>Overdue Dues</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="residentTableBody">
                            <!-- Data will be populated here via JavaScript -->
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <nav aria-label="Resident Table Pagination">
                        <ul class="pagination" id="pagination">
                            <!-- Pagination items will be populated here -->
                        </ul>
                    </nav>
                </div>

            </main>

            <!-- Modal for Viewing Resident Details -->
            <div class="modal fade" id="viewResidentModal" tabindex="-1" aria-labelledby="viewResidentModalLabel" aria-hidden="true" style="background-color: rgba(0, 0, 0, 0.5);">
                <div class="modal-dialog modal-lg" style="display: block; margin: 30px auto;">
                    <div class="modal-content" style="border-radius: 10px; border: none; display: block;">
                        <div class="modal-header" style="background-color: #001e52; color: #fff; border-bottom: none; display: flex; padding: 20px;">
                            <h5 class="modal-title" id="viewResidentModalLabel" style="font-weight: bold;">Resident Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #fff; border-radius: 50%;"></button>
                        </div>
                        <div class="modal-body" id="residentDetails" style="padding: 20px; display: block;">
                            <!-- Resident details will be populated here -->
                        </div>
                        <div class="modal-footer" style="border-top: none; padding: 15px 20px; display: block;">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 10px 20px; border-radius: 5px; font-weight: bold;">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal for Editing Resident -->
            <div class="modal fade" id="editResidentModal" tabindex="-1" aria-labelledby="editResidentModalLabel" aria-hidden="true" style="background-color: rgba(0, 0, 0, 0.5);">
                <div class="modal-dialog" style="max-width: 700px; display: block; margin: 30px auto;">
                    <div class="modal-content" style="border-radius: 10px; border: none; display: block;">
                        <form id="editResidentForm">
                            <div class="modal-header" style="background-color: #001e52; color: #fff; border-bottom: none; display: flex; padding: 20px;">
                                <h5 class="modal-title" id="editResidentModalLabel" style="font-weight: bold;">Edit Resident</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #fff; border-radius: 50%;"></button>
                            </div>
                            <div class="modal-body" style="padding: 20px; display: block;">
                                <!-- Hidden ID Field -->
                                <input type="hidden" id="editResidentId" name="id">

                                <!-- First Name -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editFirstName" style="font-weight: 600;">First Name <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" id="editFirstName" name="first_name" required style="border-radius: 5px; padding: 10px;">
                                </div>
                                
                                <!-- Middle Name -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editMiddleName" style="font-weight: 600;">Middle Name</label>
                                    <input type="text" class="form-control" id="editMiddleName" name="middle_name" style="border-radius: 5px; padding: 10px;">
                                </div>
                                
                                <!-- Last Name -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editLastName" style="font-weight: 600;">Last Name <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" id="editLastName" name="last_name" required style="border-radius: 5px; padding: 10px;">
                                </div>
                                
                                <!-- Gender -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editGender" style="font-weight: 600;">Gender <span style="color: red;">*</span></label>
                                    <select class="form-control" id="editGender" name="gender" required style="border-radius: 5px; padding: 10px;">
                                        <option value="">-- Select Gender --</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                
                                <!-- Housing Status -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editHousingStatus" style="font-weight: 600;">Housing Status <span style="color: red;">*</span></label>
                                    <select class="form-control" id="editHousingStatus" name="housing_status" required style="border-radius: 5px; padding: 10px;">
                                        <option value="">-- Select Housing Status --</option>
                                        <option value="owned">Owned</option>
                                        <option value="rented">Rented</option>
                                        <option value="business">Business Establishment</option>
                                    </select>
                                </div>
                                
                                <!-- Street -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editStreet" style="font-weight: 600;">Street <span style="color: red;">*</span></label>
                                    <select class="form-control" id="editStreet" name="street" required style="border-radius: 5px; padding: 10px;">
                                        <option value="">-- Select Street --</option>
                                        <option value="cirmont">Cirmont Avenue</option>
                                        <option value="camagong">Camagong St.</option>
                                        <option value="ipil">Ipil St.</option>
                                        <option value="molave">Molave St.</option>
                                        <option value="yakal">Yakal St.</option>
                                        <option value="narra">Narra St.</option>
                                    </select>
                                </div>
                                
                                <!-- Address (House Number) -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editAddress" style="font-weight: 600;">Address (House Number) <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" id="editAddress" name="address" required style="border-radius: 5px; padding: 10px;">
                                </div>
                                
                                <!-- Birthdate -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editBirthdate" style="font-weight: 600;">Birthdate <span style="color: red;">*</span></label>
                                    <input type="date" class="form-control" id="editBirthdate" name="birthdate" required style="border-radius: 5px; padding: 10px;">
                                </div>
                                
                                <!-- PWD Checkbox -->
                                <div class="form-group mb-3 form-check" style="margin-bottom: 15px;">
                                    <input type="checkbox" class="form-check-input" id="editIsPWD" name="is_pwd" style="width: 20px; height: 20px;">
                                    <label class="form-check-label" for="editIsPWD" style="font-weight: 600;">Is PWD</label>
                                </div>

                                <!-- Contact Info -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editEmail" style="font-weight: 600;">Contact Email <span style="color: red;">*</span></label>
                                    <input type="email" class="form-control" id="editEmail" name="email" placeholder="Email" required style="border-radius: 5px; padding: 10px;">
                                    <label for="editPhone" class="mt-2" style="font-weight: 600;">Contact Phone <span style="color: red;">*</span></label>
                                    <input type="tel" class="form-control" id="editPhone" name="phone" placeholder="Phone" required style="border-radius: 5px; padding: 10px;">
                                </div>
                                
                                <!-- Emergency Contact -->
                                <div class="form-group mb-3" style="margin-bottom: 15px;">
                                    <label for="editEmergencyContact" style="font-weight: 600;">Emergency Contact (Optional)</label>
                                    <input type="tel" class="form-control" id="editEmergencyContact" name="emergency_contact" placeholder="Emergency Phone" style="border-radius: 5px; padding: 10px;">
                                </div>
                                
                                <!-- Is Home Owner Checkbox -->
                                <div class="form-group mb-3 form-check" style="margin-bottom: 15px;">
                                    <input type="checkbox" class="form-check-input" id="editIsHeadOwner" name="is_head_owner" style="width: 20px; height: 20px;">
                                    <label class="form-check-label" for="editIsHeadOwner" style="font-weight: 600;">Is Home Owner</label>
                                </div>

                                <!-- Monthly Dues group -->
                                <div class="form-group mb-3" id="editMonthlyDuesGroup" style="display: none;">
                                    <label for="editMonthlyDues">Monthly Dues (₱50 or ₱100) <span class="text-danger">*</span></label>
                                    <select class="form-control" id="editMonthlyDues" name="monthly_dues" required>
                                        <option value="">-- Select Monthly Dues --</option>
                                        <option value="50">₱50</option>
                                        <option value="100">₱100</option>
                                    </select>
                                </div>

                            </div>
                            <div class="modal-footer" style="border-top: none; padding: 15px 20px; display: block;">
                                <button type="submit" class="btn btn-primary" style="background-color: #001e52; border: none; padding: 10px 20px; border-radius: 5px; font-weight: bold;">Update Resident</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 10px 20px; border-radius: 5px; font-weight: bold;">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Sticky Bottom Bar -->
    <div class="bottom-bar bg-dark text-light text-center p-2">
        <p class="m-0">
            Powered by AVIIHAI | 
            <span id="date-time"></span>
        </p>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Main Resident Management Script -->
    <script>
        // 1) Show/hide Monthly Dues dropdown for Add Resident
        document.getElementById('isHeadOwner').addEventListener('change', toggleMonthlyDues);
        document.getElementById('housingStatus').addEventListener('change', toggleMonthlyDues);

        function toggleMonthlyDues() {
            const isHeadOwner = document.getElementById('isHeadOwner').checked;
            const housing = document.getElementById('housingStatus').value;
            const monthlyDuesGroup = document.getElementById('monthlyDuesGroup');
            const monthlyDuesSelect = document.getElementById('monthlyDues');

            // If user selects Business => hide dropdown, but automatically set monthly dues to 100 (handled in backend or can be forced here)
            if (housing === 'business') {
                monthlyDuesGroup.style.display = 'none';
                monthlyDuesSelect.value = '100'; 
            }
            else if (isHeadOwner && (housing === 'owned' || housing === 'rented')) {
                monthlyDuesGroup.style.display = '';
            } 
            else {
                monthlyDuesGroup.style.display = 'none';
                monthlyDuesSelect.value = '';
            }
        }

        // 2) Show/hide Monthly Dues dropdown for Edit Resident
        document.getElementById('editResidentModal').addEventListener('show.bs.modal', function() {
            toggleEditMonthlyDues();
        });

        function toggleEditMonthlyDues() {
            const isHeadOwnerElem = document.getElementById('editIsHeadOwner');
            const housingElem     = document.getElementById('editHousingStatus');
            if (!isHeadOwnerElem || !housingElem) return;

            const isHeadOwner = isHeadOwnerElem.checked;
            const housing     = housingElem.value;
            const group       = document.getElementById('editMonthlyDuesGroup');
            const monthlyDuesSelect = document.getElementById('editMonthlyDues');

            if (housing === 'business') {
                // If business => hide the dropdown, set monthlyDues to 100 if you want
                group.style.display = 'none';
                monthlyDuesSelect.value = '100';
            }
            else if (isHeadOwner && (housing === 'owned' || housing === 'rented')) {
                group.style.display = '';
            } 
            else {
                group.style.display = 'none';
                monthlyDuesSelect.value = '';
            }
        }

        // Also attach listeners for changes in the Edit form
        document.getElementById('editIsHeadOwner')?.addEventListener('change', toggleEditMonthlyDues);
        document.getElementById('editHousingStatus')?.addEventListener('change', toggleEditMonthlyDues);

        const recordsPerPage = 10;
        let currentPage = 1;
        let allResidents = [];

        // Pagination
        function paginateTable(residents) {
            const totalRecords = residents.length;
            const totalPages = Math.ceil(totalRecords / recordsPerPage);

            const tableBody = document.getElementById('residentTableBody');
            tableBody.innerHTML = '';

            const start = (currentPage - 1) * recordsPerPage;
            const end = start + recordsPerPage;
            const paginatedResidents = residents.slice(start, end);

            paginatedResidents.forEach(resident => {
                const tr = document.createElement('tr');
                tr.classList.add('resident-row');
                tr.setAttribute('data-id', resident.id);

                tr.innerHTML = `
                    <td>${resident.id}</td>
                    <td>${resident.first_name} ${resident.middle_name} ${resident.last_name}</td>
                    <td>${capitalize(resident.housing_status)}</td>
                    <td>${formatPwdStatus(resident.pwd_status)}</td>
                    <td>${formatStreet(resident.street)}</td>
                    <td>${resident.email} / ${resident.phone}</td>
                    <td>
                        <span class="badge ${
                            resident.dues_status === 'overdue' 
                                ? 'bg-danger'
                                : resident.dues_status === 'N/A'
                                    ? 'bg-secondary'
                                    : 'bg-success'
                        }">
                            ${capitalize(resident.dues_status)}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-edit btn-sm btn-primary" data-id="${resident.id}">Edit</button>
                        <button class="btn btn-delete btn-sm btn-danger" data-id="${resident.id}">Delete</button>
                    </td>
                `;
                tableBody.appendChild(tr);
            });

            setupRowClick();
            setupEditButtons();
            setupDeleteButtons();
            setupRowDoubleClick();
            setupPagination(totalPages);
        }

        // Helper functions
        function capitalize(str) {
            if (!str) return '';
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        function formatPwdStatus(status) {
            switch(status) {
                case 'pwd':
                    return 'PWD';
                case 'senior':
                    return 'Senior Citizen';
                case 'na':
                    return 'N/A';
                default:
                    return capitalize(status);
            }
        }

        function formatStreet(street) {
            const streets = {
                'cirmont': 'Cirmont Avenue',
                'camagong': 'Camagong St.',
                'ipil': 'Ipil St.',
                'molave': 'Molave St.',
                'yakal': 'Yakal St.',
                'narra': 'Narra St.'
            };
            return streets[street] || capitalize(street);
        }

        // Fetch Residents
        function fetchResidents() {
            const housingStatus = document.getElementById('housingStatusFilter').value;
            const pwdStatus = document.getElementById('pwdStatusFilter').value;
            const street = document.getElementById('streetFilter').value;
            const duesStatus = document.getElementById('duesStatusFilter').value;

            const xhr = new XMLHttpRequest();
            let url = `get_residents.php?`;

            if (housingStatus) url += `housing_status=${housingStatus}&`;
            if (pwdStatus) url += `pwd_status=${pwdStatus}&`;
            if (street) url += `street=${street}&`;
            if (duesStatus) url += `dues_status=${duesStatus}&`;

            xhr.open('GET', url, true);
            xhr.onload = function() {
                if (this.status === 200) {
                    allResidents = JSON.parse(this.responseText);
                    currentPage = 1;
                    paginateTable(allResidents);
                }
            };
            xhr.send();
        }

        // Setup Pagination
        function setupPagination(totalPages) {
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';

            for (let i = 1; i <= totalPages; i++) {
                const pageItem = document.createElement('li');
                pageItem.classList.add('page-item');
                if (i === currentPage) {
                    pageItem.classList.add('active');
                }
                pageItem.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                pageItem.addEventListener('click', (e) => {
                    e.preventDefault();
                    currentPage = i;
                    paginateTable(allResidents);
                });
                pagination.appendChild(pageItem);
            }
        }

        // Add Resident Form
        document.getElementById('addResidentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'add_resident.php', true);
            xhr.onload = function() {
                if (this.status === 200) {
                    const response = JSON.parse(this.responseText);
                    if (response.status === 'success') {
                        // Close modal
                        const addModal = bootstrap.Modal.getInstance(document.getElementById('addResidentModal'));
                        addModal.hide();
                        // Reset form
                        document.getElementById('addResidentForm').reset();
                        alert(response.message);
                        // Reload
                        window.location.href = 'resident_management.php';
                    } else {
                        alert(response.message);
                    }
                }
            };
            xhr.send(formData);
        });

        // Row Click -> View Details
        function setupRowClick() {
            const rows = document.querySelectorAll('.resident-row');
            rows.forEach(row => {
                row.addEventListener('click', function(e) {
                    if (e.target.classList.contains('btn-edit') || e.target.classList.contains('btn-delete')) {
                        return;
                    }
                    const id = this.getAttribute('data-id');
                    viewResidentDetails(id);
                });
            });
        }

        // View Details
        function viewResidentDetails(id) {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', `get_residents.php?id=${id}`, true);
            xhr.onload = function() {
                if (this.status === 200) {
                    const residents = JSON.parse(this.responseText);
                    const resident = residents.find(r => r.id == id);
                    if (resident) {
                        const details = `
                            <p><strong>ID:</strong> ${resident.id}</p>
                            <p><strong>Name:</strong> ${resident.first_name} ${resident.middle_name} ${resident.last_name}</p>
                            <p><strong>Gender:</strong> ${capitalize(resident.gender)}</p>
                            <p><strong>Birthdate:</strong> ${resident.birthdate}</p>
                            <p><strong>Housing Status:</strong> ${capitalize(resident.housing_status)}</p>
                            <p><strong>PWD/Senior Citizen:</strong> ${formatPwdStatus(resident.pwd_status)}</p>
                            <p><strong>Street:</strong> ${formatStreet(resident.street)}</p>
                            <p><strong>Address:</strong> ${resident.address}</p>
                            <p><strong>Email:</strong> ${resident.email}</p>
                            <p><strong>Phone:</strong> ${resident.phone}</p>
                            <p><strong>Emergency Contact:</strong> ${resident.emergency_contact || 'N/A'}</p>
                            <p><strong>Is Home Owner:</strong> ${resident.is_head_owner ? 'Yes' : 'No'}</p>
                            <p><strong>Dues Status:</strong> ${capitalize(resident.dues_status)}</p>
                            <p><strong>Monthly Dues Fee:</strong> ${resident.monthly_dues ? '₱' + resident.monthly_dues : 'N/A'}</p>
                            <p><strong>Created At:</strong> ${resident.created_at}</p>
                            <p><strong>Updated At:</strong> ${resident.updated_at}</p>
                        `;
                        document.getElementById('residentDetails').innerHTML = details;
                        const viewModal = new bootstrap.Modal(document.getElementById('viewResidentModal'));
                        viewModal.show();
                    }
                }
            };
            xhr.send();
        }

        // Setup Edit Buttons
        function setupEditButtons() {
            const editButtons = document.querySelectorAll('.btn-edit');
            editButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const id = this.getAttribute('data-id');
                    fetchResidentData(id);
                });
            });
        }

        function fetchResidentData(id) {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', `get_residents.php?id=${id}`, true);
            xhr.onload = function() {
                if (this.status === 200) {
                    const residents = JSON.parse(this.responseText);
                    const resident = residents.find(r => r.id == id);
                    if (resident) {
                        document.getElementById('editResidentId').value = resident.id;
                        document.getElementById('editFirstName').value = resident.first_name;
                        document.getElementById('editMiddleName').value = resident.middle_name;
                        document.getElementById('editLastName').value = resident.last_name;
                        document.getElementById('editGender').value = resident.gender;
                        document.getElementById('editHousingStatus').value = resident.housing_status;
                        document.getElementById('editStreet').value = resident.street;
                        document.getElementById('editAddress').value = resident.address;
                        document.getElementById('editBirthdate').value = resident.birthdate;
                        document.getElementById('editEmail').value = resident.email;
                        document.getElementById('editPhone').value = resident.phone;
                        document.getElementById('editEmergencyContact').value = resident.emergency_contact;

                        // Calculate age
                        const today = new Date();
                        const birthDate = new Date(resident.birthdate);
                        let age = today.getFullYear() - birthDate.getFullYear();
                        const m = today.getMonth() - birthDate.getMonth();
                        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                            age--;
                        }

                        // If 60+ => senior
                        if (age >= 60) {
                            document.getElementById('editIsPWD').checked = false;
                            document.getElementById('editIsPWD').disabled = true;
                        } else {
                            document.getElementById('editIsPWD').disabled = false;
                            document.getElementById('editIsPWD').checked = (resident.pwd_status === 'pwd');
                        }

                        document.getElementById('editIsHeadOwner').checked = (resident.is_head_owner == 1);

                        // If monthly_dues is present
                        if (resident.monthly_dues) {
                            document.getElementById('editMonthlyDues').value = resident.monthly_dues;
                        } else {
                            document.getElementById('editMonthlyDues').value = '';
                        }

                        // Show/hide the monthly dues (edit)
                        toggleEditMonthlyDues();

                        const editModal = new bootstrap.Modal(document.getElementById('editResidentModal'));
                        editModal.show();
                    }
                }
            };
            xhr.send();
        }

        // Handle Edit Form
        document.getElementById('editResidentForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'edit_resident.php', true);
            xhr.onload = function() {
                if (this.status === 200) {
                    const response = JSON.parse(this.responseText);
                    if (response.status === 'success') {
                        const editModal = bootstrap.Modal.getInstance(document.getElementById('editResidentModal'));
                        editModal.hide();
                        fetchResidents();
                        alert(response.message);
                    } else {
                        alert(response.message);
                    }
                }
            };
            xhr.send(formData);
        });

        // Setup Delete Buttons
        function setupDeleteButtons() {
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const id = this.getAttribute('data-id');
                    if (confirm('Are you sure you want to delete this resident?')) {
                        deleteResident(id);
                    }
                });
            });
        }

        // Delete Resident
        function deleteResident(id) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'delete_resident.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (this.status === 200) {
                    const response = JSON.parse(this.responseText);
                    if (response.status === 'success') {
                        fetchResidents();
                        alert(response.message);
                    } else {
                        alert(response.message);
                    }
                }
            };
            xhr.send(`id=${id}`);
        }

        // Double-click row -> view details
        function setupRowDoubleClick() {
            const rows = document.querySelectorAll('.resident-row');
            rows.forEach(row => {
                row.addEventListener('dblclick', function(e) {
                    const id = this.getAttribute('data-id');
                    viewResidentDetails(id);
                });
            });
        }

        // Filter change -> fetch
        document.getElementById('filterForm').addEventListener('change', fetchResidents);

        // Initial fetch
        fetchResidents();

        // Toggle Sidebar
        const toggleButton = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        if (toggleButton) {
            toggleButton.addEventListener('click', () => {
                sidebar.classList.toggle('d-none');
                sidebar.classList.toggle('d-block');
            });
        }

        // Calculate Age
        function calculateAge(birthdate) {
            const today = new Date();
            const birthDate = new Date(birthdate);
            let age = today.getFullYear() - birthDate.getFullYear();
            const m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            return age;
        }

        // Birthdate change in Add Resident
        document.getElementById('birthdate').addEventListener('change', function() {
            const age = calculateAge(this.value);
            if (age >= 60) {
                document.getElementById('isPWD').checked = false;
                document.getElementById('isPWD').disabled = true;
            } else {
                document.getElementById('isPWD').disabled = false;
            }
        });

        // Birthdate change in Edit Resident
        document.getElementById('editBirthdate').addEventListener('change', function() {
            const age = calculateAge(this.value);
            if (age >= 60) {
                document.getElementById('editIsPWD').checked = false;
                document.getElementById('editIsPWD').disabled = true;
            } else {
                document.getElementById('editIsPWD').disabled = false;
            }
        });
    </script>

    <script>
        // Sticky Bottom Bar - Update Time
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
    </script>
    <!-- (Optional second bootstrap if needed) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
