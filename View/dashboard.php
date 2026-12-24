<?php
require __DIR__ . "/../Controller/session.php";
check_login(false);   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Olders Home</title>
    <link rel="stylesheet" href="style.css">
    <script>
        
        window.PERMISSIONS = <?php echo json_encode(role_permissions($_SESSION["role"]));  ?>;
        window.CURRENT_USER = <?php echo json_encode(array("name" => $_SESSION["user"], "role" => $_SESSION["role"]), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    </script>
    <script src="../Controller/dashboard.js" defer></script>
</head>
<body class="dashboard-body">
    <header class="site-header dashboard-header">
        
        <div class="header-user">
            
            <span id="headerUser">Loading...</span>
            <button type="button" id="logoutButton" class="logout-button">Logout</button>
        </div>
    </header>

    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-label">WORKSPACE</div>
            <nav aria-label="Dashboard navigation">
                <ul>
                    <li><a href="#overview" class="sidebar-link active" data-section="overview"><span>▦</span> Overview</a></li>
                    <li><a href="#residents" class="sidebar-link" data-section="residents"><span>♙</span> Residents</a></li>
                    <li><a href="#staff" class="sidebar-link" data-section="staff"><span>♧</span> Staff & Doctors</a></li>
                    <li><a href="#rooms" class="sidebar-link" data-section="rooms"><span>⌂</span> Room Allocation</a></li>
                    <li><a href="#checkups" class="sidebar-link" data-section="checkups"><span>♡</span> Health Checkups</a></li>
                    <li><a href="#payments" class="sidebar-link" data-section="payments"><span>৳</span> Payments & Bills</a></li>
                    <li><a href="#reports" class="sidebar-link" data-section="reports"><span>▤</span> Reports</a></li>
                </ul>
            </nav>
            <div class="sidebar-note">
               
            </div>
        </aside>

        <main class="dashboard-content">
            <div class="dashboard-title-row">
                <div>
                    <h1 class="eyebrow">OLDERS HOME MANAGEMENT</h1>
                  
                   
                </div>
               
            </div>

            <section class="dashboard-section" id="section-overview" data-page="overview">
                <div class="stats-grid">
                    <article class="stat-card" data-requires="residents"><span class="stat-label">Total Residents</span><strong id="residentCount">0</strong><span class="stat-foot">Registered residents</span></article>
                    <article class="stat-card" data-requires="staff"><span class="stat-label">Active Staff</span><strong id="staffCount">0</strong><span class="stat-foot">Doctors and care team</span></article>
                    <article class="stat-card" data-requires="rooms"><span class="stat-label">Available Rooms</span><strong id="availableRoomCount">0</strong><span class="stat-foot">Ready for allocation</span></article>
                    <article class="stat-card" data-requires="checkups"><span class="stat-label">Pending Checkups</span><strong id="pendingCheckupCount">0</strong><span class="stat-foot">Need attention</span></article>
                </div>
                <div class="panel table-panel">
                    <div class="panel-heading"><div><h2>Recent Activity</h2></div></div>
                    <div class="table-scroll">
                        <table>
                            <thead><tr><th>Date</th><th>Category</th><th>Details</th><th>Status</th></tr></thead>
                            <tbody id="activityTable"><tr><td colspan="4" class="empty-state">No activity yet.</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="dashboard-section" id="section-residents" data-page="residents" hidden>
                <div class="section-heading"><div><h2>Grand Family Management</h2></div></div>
                <div class="management-grid">
                    <form class="panel data-form" id="residentForm">
                        <h3 id="residentFormTitle">Add Resident</h3>
                        <input type="hidden" id="residentId">
                        <div class="form-group"><label for="residentName">Full Name</label><input id="residentName" name="name" type="text" required></div>
                        <div class="form-row">
                            <div class="form-group"><label for="residentAge">Age</label><input id="residentAge" name="age" type="number" min="1" max="120" required></div>
                            <div class="form-group"><label for="residentGender">Gender</label><select id="residentGender" name="gender" required><option value="">Choose</option><option>Female</option><option>Male</option><option>Other</option></select></div>
                        </div>
                        <div class="form-group"><label for="residentRoom">Room</label><select id="residentRoom" name="room"><option value="">No room assigned</option></select></div>
                        <div class="form-group"><label for="residentPhone">Contact Number</label><input id="residentPhone" name="phone" type="tel" placeholder="e.g. 01XXXXXXXXX"></div>
                        <div class="form-group"><label for="residentStatus">Status</label><select id="residentStatus" name="status"><option>Active</option><option>Discharged</option></select></div>
                        <div class="form-actions"><button class="form-submit" type="submit" id="residentSubmit">Save Resident</button><button class="button-secondary" type="button" data-cancel="resident">Clear</button></div>
                    </form>
                    <div class="panel table-panel">
                        <div class="panel-heading"><div><h3>Resident List</h3><p id="residentListCount">0 records</p></div></div>
                        <div class="table-scroll"><table><thead><tr><th>Name</th><th>Age</th><th>Room</th><th>Status</th><th class="actions-col">Actions</th></tr></thead><tbody id="residentsTable"></tbody></table></div>
                    </div>
                </div>
            </section>

            <section class="dashboard-section" id="section-staff" data-page="staff" hidden>
                <div class="section-heading"><div><h2>Staff & Doctors</h2></div></div>
                <div class="management-grid">
                    <form class="panel data-form" id="staffForm">
                        <h3 id="staffFormTitle">Add Staff Member</h3>
                        <input type="hidden" id="staffId">
                        <div class="form-group"><label for="staffName">Full Name</label><input id="staffName" name="name" type="text" required></div>
                        <div class="form-group"><label for="staffRole">Role</label><select id="staffRole" name="role" required><option value="">Choose role</option><option>Doctor</option><option>Nurse</option><option>Caregiver</option><option>Administrator</option><option>Other Staff</option></select></div>
                        <div class="form-group"><label for="staffEmail">Email</label><input id="staffEmail" name="email" type="email" required></div>
                        <div class="form-group"><label for="staffPhone">Phone</label><input id="staffPhone" name="phone" type="tel"></div>
                        <div class="form-actions"><button class="form-submit" type="submit" id="staffSubmit">Save Staff</button><button class="button-secondary" type="button" data-cancel="staff">Clear</button></div>
                    </form>
                    <div class="panel table-panel"><div class="panel-heading"><div><h3>Staff Directory</h3><p id="staffListCount">0 records</p></div></div><div class="table-scroll"><table><thead><tr><th>Name</th><th>Role</th><th>Email</th><th>Phone</th><th class="actions-col">Actions</th></tr></thead><tbody id="staffTable"></tbody></table></div></div>
                </div>
            </section>

            <section class="dashboard-section" id="section-rooms" data-page="rooms" hidden>
                <div class="section-heading"><div><h2>Room Allocation</h2></div></div>
                <div class="management-grid">
                    <form class="panel data-form" id="roomForm">
                        <h3 id="roomFormTitle">Add Room</h3>
                        <input type="hidden" id="roomId">
                        <div class="form-group"><label for="roomNumber">Room Number</label><input id="roomNumber" name="number" type="text" placeholder="e.g. 301" required></div>
                        <div class="form-group"><label for="roomType">Room Type</label><select id="roomType" name="type" required><option value="">Choose type</option><option>Single</option><option>Double</option><option>Shared</option><option>Deluxe</option></select></div>
                        <div class="form-group"><label for="roomCapacity">Capacity</label><input id="roomCapacity" name="capacity" type="number" min="1" max="10" value="1" required></div>
                        <div class="form-group"><label for="roomStatus">Status</label><select id="roomStatus" name="status"><option>Available</option><option>Occupied</option><option>Maintenance</option></select></div>
                        <div class="form-actions"><button class="form-submit" type="submit" id="roomSubmit">Save Room</button><button class="button-secondary" type="button" data-cancel="room">Clear</button></div>
                    </form>
                    <div class="panel table-panel"><div class="panel-heading"><div><h3>Room Directory</h3><p id="roomListCount">0 records</p></div></div><div class="table-scroll"><table><thead><tr><th>Room</th><th>Type</th><th>Capacity</th><th>Status</th><th class="actions-col">Actions</th></tr></thead><tbody id="roomsTable"></tbody></table></div></div>
                </div>
            </section>

            <section class="dashboard-section" id="section-checkups" data-page="checkups" hidden>
                <div class="section-heading"><div><h2>Health Checkups</h2></div></div>
                <div class="management-grid">
                    <form class="panel data-form" id="checkupForm">
                        <h3 id="checkupFormTitle">Add Health Checkup</h3>
                        <input type="hidden" id="checkupId">
                        <div class="form-group"><label for="checkupResident">Resident</label><select id="checkupResident" name="resident" required><option value="">Select resident</option></select></div>
                        <div class="form-group"><label for="checkupDoctor">Doctor / Assigned Staff</label><input id="checkupDoctor" name="doctor" type="text" required placeholder="Enter doctor's name"></div>
                        <div class="form-group"><label for="checkupDate">Date</label><input id="checkupDate" name="date" type="date" required></div>
                        <div class="form-group"><label for="checkupNotes">Notes</label><textarea id="checkupNotes" name="notes" rows="3" placeholder="Reason or notes"></textarea></div>
                        <div class="form-group"><label for="checkupStatus">Status</label><select id="checkupStatus" name="status"><option>Pending</option><option>Completed</option><option>Cancelled</option></select></div>
                        <div class="form-actions"><button class="form-submit" type="submit" id="checkupSubmit">Save Checkup</button><button class="button-secondary" type="button" data-cancel="checkup">Clear</button></div>
                    </form>
                    <div class="panel table-panel"><div class="panel-heading"><div><h3>Checkup Records</h3><p id="checkupListCount">0 records</p></div></div><div class="table-scroll"><table><thead><tr><th>Resident</th><th>Doctor</th><th>Date</th><th>Status</th><th class="actions-col">Actions</th></tr></thead><tbody id="checkupsTable"></tbody></table></div></div>
                </div>
            </section>

            <section class="dashboard-section" id="section-payments" data-page="payments" hidden>
                <div class="section-heading"><div><h2>Payments & Bills</h2></div></div>
                <div class="management-grid">
                    <form class="panel data-form" id="paymentForm">
                        <h3 id="paymentFormTitle">Add Payment</h3>
                        <input type="hidden" id="paymentId">
                        <div class="form-group"><label for="paymentResident">Resident</label><select id="paymentResident" name="resident" required><option value="">Select resident</option></select></div>
                        <div class="form-group"><label for="paymentAmount">Amount (৳)</label><input id="paymentAmount" name="amount" type="number" min="0.01" step="0.01" required></div>
                        <div class="form-group"><label for="paymentDueDate">Due Date</label><input id="paymentDueDate" name="dueDate" type="date" required></div>
                        <div class="form-group"><label for="paymentStatus">Status</label><select id="paymentStatus" name="status"><option>Pending</option><option>Paid</option><option>Overdue</option></select></div>
                        <div class="form-actions"><button class="form-submit" type="submit" id="paymentSubmit">Save Payment</button><button class="button-secondary" type="button" data-cancel="payment">Clear</button></div>
                    </form>
                    <div class="panel table-panel"><div class="panel-heading"><div><h3>Payment Records</h3><p id="paymentListCount">0 records</p></div></div><div class="table-scroll"><table><thead><tr><th>Resident</th><th>Amount</th><th>Due Date</th><th>Status</th><th class="actions-col">Actions</th></tr></thead><tbody id="paymentsTable"></tbody></table></div></div>
                </div>
            </section>

            <section class="dashboard-section" id="section-reports" data-page="reports" hidden>
                <div class="section-heading"><div><h2>Reports</h2></div></div>
                <div class="report-grid">
                    <article class="panel report-card"><span class="stat-label">Residents</span><strong id="reportResidents">0</strong><p>Total resident records</p></article>
                    <article class="panel report-card"><span class="stat-label">Rooms</span><strong id="reportRooms">0</strong><p><span id="reportAvailableRooms">0</span> currently available</p></article>
                    <article class="panel report-card"><span class="stat-label">Pending Payments</span><strong id="reportPendingPayments">৳0</strong><p>Total outstanding amount</p></article>
                    <article class="panel report-card"><span class="stat-label">Completed Checkups</span><strong id="reportCompletedCheckups">0</strong><p>Checkups marked completed</p></article>
                </div>
                <div class="panel export-panel"><div><h3>Print Necessary Information </h3></div><div class="export-actions"><button class="button-secondary" type="button" data-export="residents">Print Residents information</button><button class="button-secondary" type="button" data-export="staff">Print Staff information</button><button class="button-secondary" type="button" data-export="rooms">Export Rooms</button><button class="button-secondary" type="button" data-export="checkups">Print Checkups information</button><button class="button-secondary" type="button" data-export="payments">Print Payments information</button><button class="form-submit print-button" type="button" id="printReport">Print Report</button></div></div>
            </section>

            
        </main>
    </div>

    
</body>
</html>
