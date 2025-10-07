<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$database = "Profiling";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query for gender distribution
$genderSql = "SELECT gender, COUNT(*) as total FROM resident_data GROUP BY gender";
$genderResult = $conn->query($genderSql);

// Initialize gender data
$maleCount = 0;
$femaleCount = 0;

if ($genderResult->num_rows > 0) {
    while ($row = $genderResult->fetch_assoc()) {
        if ($row['gender'] == 'Male') {
            $maleCount = $row['total'];
        } else if ($row['gender'] == 'Female') {
            $femaleCount = $row['total'];
        }
    }
}

// Query for age group distribution
$ageGroups = [
    'TEEN' => [15, 19],
    'ADULT' => [20, 30],
    'MIDDLE AGE ADULT' => [31, 49],
    'SENIOR ADULT' => [50, 150] // Assuming max age is 150
];

$ageGroupCounts = [
    'TEEN' => 0,
    'ADULT' => 0,
    'MIDDLE AGE ADULT' => 0,
    'SENIOR ADULT' => 0
];

foreach ($ageGroups as $group => $range) {
    $minAge = $range[0];
    $maxAge = $range[1];

    $ageSql = "SELECT COUNT(*) as total FROM resident_data WHERE age BETWEEN $minAge AND $maxAge";
    $ageResult = $conn->query($ageSql);

    if ($ageResult && $row = $ageResult->fetch_assoc()) {
        $ageGroupCounts[$group] = $row['total'];
    }
}

// Query for voter registration status
$voterSql = "SELECT voter, COUNT(*) as total FROM resident_data GROUP BY voter";
$voterResult = $conn->query($voterSql);

$voterCounts = [
    'Voters' => 0,
    'Non-Voters' => 0
];

if ($voterResult->num_rows > 0) {
    while ($row = $voterResult->fetch_assoc()) {
        if ($row['voter'] == 1) {
            $voterCounts['Voters'] = $row['total'];
        } elseif ($row['voter'] == 0) {
            $voterCounts['Non-Voters'] = $row['total'];
        }
    }
}

// Query for employment status distribution
$employmentSql = "SELECT employmentStatus, COUNT(*) as total FROM resident_data GROUP BY employmentStatus";
$employmentResult = $conn->query($employmentSql);

$employmentCounts = [
    'Employed' => 0,
    'Unemployed' => 0,
    'Student' => 0
];

if ($employmentResult->num_rows > 0) {
    while ($row = $employmentResult->fetch_assoc()) {
        if ($row['employmentStatus'] == 'Employed') {
            $employmentCounts['Employed'] = $row['total'];
        } elseif ($row['employmentStatus'] == 'Unemployed') {
            $employmentCounts['Unemployed'] = $row['total'];
        } elseif ($row['employmentStatus'] == 'Student') {
            $employmentCounts['Student'] = $row['total'];
        }
    }
}

// Query for toilet availability distribution
$toiletSql = "SELECT toilet, COUNT(*) as total FROM resident_data GROUP BY toilet";
$toiletResult = $conn->query($toiletSql);

$toiletCounts = [
    'Flush toilet w/septic tank' => 0,
    'Pour flush toilet w/septic tank' => 0,
    'Dug pit toilet' => 0,
    'No toilet' => 0,
    'Shared toilet' => 0
];

if ($toiletResult->num_rows > 0) {
    while ($row = $toiletResult->fetch_assoc()) {
        switch ($row['toilet']) {
            case 'Flush toilet w/septic tank':
                $toiletCounts['Flush toilet w/septic tank'] = $row['total'];
                break;
            case 'Pour flush toilet w/septic tank':
                $toiletCounts['Pour flush toilet w/septic tank'] = $row['total'];
                break;
            case 'Dug pit toilet':
                $toiletCounts['Dug pit toilet'] = $row['total'];
                break;
            case 'No toilet':
                $toiletCounts['No toilet'] = $row['total'];
                break;
            case 'Shared toilet':
                $toiletCounts['Shared toilet'] = $row['total'];
                break;
        }
    }
}

// Query for water line availability distribution
$waterLineSql = "SELECT waterLine, COUNT(*) as total FROM resident_data GROUP BY waterLine";
$waterLineResult = $conn->query($waterLineSql);

$waterLineCounts = [
    'Level 1 - Gripo' => 0,
    'Level 2 - Communal Faucet' => 0,
    'Level 3 - W/PDA' => 0
];

if ($waterLineResult->num_rows > 0) {
    while ($row = $waterLineResult->fetch_assoc()) {
        switch ($row['waterLine']) {
            case 'Level 1 - Gripo':
                $waterLineCounts['Level 1 - Gripo'] = $row['total'];
                break;
            case 'Level 2 - Communal Faucet':
                $waterLineCounts['Level 2 - Communal Faucet'] = $row['total'];
                break;
            case 'Level 3 - W/PDA':
                $waterLineCounts['Level 3 - W/PDA'] = $row['total'];
                break;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Include Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        ul li a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        ul li a i {
            margin-right: 10px;
        }

        .logout a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        .logout a i {
            margin-right: 10px;
        }

        .card h3 i {
            margin-right: 10px;
        }

        .card {
            margin: 15px 0;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .analytics-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 equal columns */
            gap: 20px;
        }

        .main-content h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        canvas {
            width: 100%;
            height: 250px; /* Reduced height to fit the 3-column layout */
        }

        .count-display {
            text-align: center;
            font-size: 14px;
            margin-top: 10px;
        }

        .count-display div {
            margin-bottom: 5px;
        }

        /* Media Queries for Responsiveness */
        @media screen and (max-width: 1200px) {
            .analytics-section {
                grid-template-columns: repeat(2, 1fr); /* 2 columns on medium screens */
            }
        }

        @media screen and (max-width: 768px) {
            .analytics-section {
                grid-template-columns: 1fr; /* Single column on smaller screens */
            }

            canvas {
                height: 200px; /* Further reduce height on small screens */
            }
        }
    </style>
</head>
<body>
<div class="dashboard">
    <div class="sidebar">
        <img src="logo.png" class="logo-sidebar">
        <h2>Barangay ProfilePlus</h2>
        <ul>
                <li><a href="admin_dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="manage_resident_accounts.php"><i class="fas fa-users"></i> Manage Resident Accounts</a></li>
                <li><a href="generate_reports.php"><i class="fas fa-file-alt"></i> Generate Reports</a></li>
                <li><a href="admin_analytics.php" class="active"><i class="fas fa-chart-pie"></i> Analytics</a></li>
                <li><a href="post_announcements.php"><i class="fas fa-bullhorn"></i> Post Announcements</a></li>
                <li><a href="review_feedbacks.php"><i class="fas fa-comments"></i> Review Feedbacks</a></li>
            </ul>
        <div class="logout">
            <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <h1>Analytics</h1>
        <div class="analytics-section">
            <!-- Gender Pie Chart -->
            <div class="card">
                <h3><i class="fas fa-male"></i> Gender Distribution</h3>
                <canvas id="genderChart"></canvas>
                <div class="count-display" id="genderCountDisplay"></div>
            </div>

            <!-- Age Group Pie Chart -->
            <div class="card">
                <h3><i class="fas fa-calendar-alt"></i> Age Group Distribution</h3>
                <canvas id="ageGroupChart"></canvas>
                <div class="count-display" id="ageGroupCountDisplay"></div>
            </div>

            <!-- Voter Registration Pie Chart -->
            <div class="card">
                <h3><i class="fas fa-check-circle"></i> Voter Registration Status</h3>
                <canvas id="voterChart"></canvas>
                <div class="count-display" id="voterCountDisplay"></div>
            </div>

            <!-- Employment Status Pie Chart -->
            <div class="card">
                <h3><i class="fas fa-briefcase"></i> Employment Status</h3>
                <canvas id="employmentChart"></canvas>
                <div class="count-display" id="employmentCountDisplay"></div>
            </div>

            <!-- Toilet Pie Chart -->
            <div class="card">
                <h3><i class="fas fa-toilet"></i> Toilet Availability</h3>
                <canvas id="toiletChart"></canvas>
                <div class="count-display" id="toiletCountDisplay"></div>
            </div>

            <!-- Water Line Pie Chart -->
            <div class="card">
                <h3><i class="fas fa-tint"></i> Water Line Availability</h3>
                <canvas id="waterLineChart"></canvas>
                <div class="count-display" id="waterLineCountDisplay"></div>
            </div>
        </div>
    </div>
</div>

<script>
// Gender data from PHP
const genderData = {
    labels: ['Male', 'Female'],
    datasets: [{
        label: 'Gender Distribution',
        data: [<?php echo $maleCount; ?>, <?php echo $femaleCount; ?>],
        backgroundColor: ['#3498db', '#e74c3c'],
        hoverOffset: 4
    }]
};

// Age Group data from PHP
const ageGroupData = {
    labels: ['TEEN (15-19)', 'ADULT (20-30)', 'MIDDLE AGE ADULT (31-49)', 'SENIOR ADULT (50+)'],
    datasets: [{
        label: 'Age Group Distribution',
        data: [<?php echo $ageGroupCounts['TEEN']; ?>, <?php echo $ageGroupCounts['ADULT']; ?>, <?php echo $ageGroupCounts['MIDDLE AGE ADULT']; ?>, <?php echo $ageGroupCounts['SENIOR ADULT']; ?>],
        backgroundColor: ['#2ecc71', '#f39c12', '#8e44ad', '#e67e22'],
        hoverOffset: 4
    }]
};

// Voter data from PHP
const voterData = {
    labels: ['Voters', 'Non-Voters'],
    datasets: [{
        label: 'Voter Registration Status',
        data: [<?php echo $voterCounts['Voters']; ?>, <?php echo $voterCounts['Non-Voters']; ?>],
        backgroundColor: ['#2ecc71', '#e74c3c'],
        hoverOffset: 4
    }]
};

// Employment data from PHP
const employmentData = {
    labels: ['Employed', 'Unemployed', 'Student'],
    datasets: [{
        label: 'Employment Status',
        data: [<?php echo $employmentCounts['Employed']; ?>, <?php echo $employmentCounts['Unemployed']; ?>, <?php echo $employmentCounts['Student']; ?>],
        backgroundColor: ['#3498db', '#e74c3c', '#f39c12'],
        hoverOffset: 4
    }]
};

// Toilet data from PHP
const toiletData = {
    labels: ['Flush toilet w/septic tank', 'Pour flush toilet w/septic tank', 'Dug pit toilet', 'No toilet', 'Shared toilet'],
    datasets: [{
        label: 'Toilet Availability',
        data: [<?php echo $toiletCounts['Flush toilet w/septic tank']; ?>, <?php echo $toiletCounts['Pour flush toilet w/septic tank']; ?>, <?php echo $toiletCounts['Dug pit toilet']; ?>, <?php echo $toiletCounts['No toilet']; ?>, <?php echo $toiletCounts['Shared toilet']; ?>],
        backgroundColor: ['#2ecc71', '#e74c3c', '#f39c12', '#e67e22', '#8e44ad'],
        hoverOffset: 4
    }]
};

// Water Line data from PHP
const waterLineData = {
    labels: ['Level 1 - Gripo', 'Level 2 - Communal Faucet', 'Level 3 - W/PDA'],
    datasets: [{
        label: 'Water Line Availability',
        data: [<?php echo $waterLineCounts['Level 1 - Gripo']; ?>, <?php echo $waterLineCounts['Level 2 - Communal Faucet']; ?>, <?php echo $waterLineCounts['Level 3 - W/PDA']; ?>],
        backgroundColor: ['#3498db', '#f39c12', '#e74c3c'],
        hoverOffset: 4
    }]
};

// Render charts
const genderChart = new Chart(document.getElementById('genderChart'), {
    type: 'pie',
    data: genderData
});

const ageGroupChart = new Chart(document.getElementById('ageGroupChart'), {
    type: 'pie',
    data: ageGroupData
});

const voterChart = new Chart(document.getElementById('voterChart'), {
    type: 'pie',
    data: voterData
});

const employmentChart = new Chart(document.getElementById('employmentChart'), {
    type: 'pie',
    data: employmentData
});

const toiletChart = new Chart(document.getElementById('toiletChart'), {
    type: 'pie',
    data: toiletData
});

const waterLineChart = new Chart(document.getElementById('waterLineChart'), {
    type: 'pie',
    data: waterLineData
});
</script>

</body>
</html>
