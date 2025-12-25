<?php
include '../connection/connection.php';
include '../auth/session.php';

// Fetch package status counts
$view = "SELECT * FROM register ORDER BY end_date";
$result = mysqli_query($conn, $view);

$expired_count = 0;
$warning_count = 0;
$active_count = 0;

$today = new DateTime();

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $end_date = $row['end_date'];
        
        if ($end_date === null || $end_date == '') {
            continue; // Skip if end_date is null
        }

        $end_date_obj = DateTime::createFromFormat('Y-m-d H:i:s', $end_date);
        if (!$end_date_obj) {
            $end_date_obj = DateTime::createFromFormat('Y-m-d', $end_date);
        }
        if (!$end_date_obj) {
            continue; // Skip if invalid date format
        }

        $interval = $today->diff($end_date_obj);
        $days_left = (int)$interval->format('%r%a');

        if ($days_left < 0) {
            $expired_count++;
        } elseif ($days_left >= 0 && $days_left <= 7) {
            $warning_count++;
        } else {
            $active_count++;
        }
    }
} else {
    // Handle query error
    die("Query failed: " . mysqli_error($conn));
}

$total_count = $active_count + $warning_count + $expired_count;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Responsive Sidebar Layout</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Chart.js Data Labels plugin -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <link rel="stylesheet" type="text/css" href="../css/base.css">

    
</head>
<body>
  <!-- Toggle Button -->
  <div id="toggleSidebar">☰</div>
<?php include('sidebar.php') ?>
  <!-- Sidebar -->
 

  <!-- Main Content -->
  <div class="main-content" id="mainContent">
    <button class="logout-btn" onclick="window.location.href='logout.php'">
            <i class="fa fa-sign-out-alt"></i> Logout
        </button>
        <h1 class="user">Welcome , <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        

            <!-- Summary Cards -->
            <div class="card-container">
                <div class="card">
                    <i class="fas fa-chart-bar card-icon"></i>
                    <h3>Active Package</h3>
                    <p><?php echo $active_count; ?></p>
                </div>
                <div class="card">
                    <i class="fas fa-exclamation-triangle card-icon"></i>
                    <h3>Warning Package</h3>
                    <p><?php echo $warning_count; ?></p>
                </div>
                <div class="card">
                    <i class="fas fa-times-circle card-icon"></i>
                    <h3>Expired Package</h3>
                    <p><?php echo $expired_count; ?></p>
                </div>
                <div class="card">
                    <i class="fas fa-users card-icon"></i>
                    <h3>Total Customer</h3>
                    <p><?php echo $total_count; ?></p>
                </div>
            </div>

            <!-- 📊 Donut Chart -->
            <div style="width: 50%; max-width: 500px; margin: 40px auto;">
                <canvas id="packageDonutChart"></canvas>
            </div>
 
   
  </div>
  <footer class="footer">
        <div class="footer-content">
            <p>© 2023 Cnet Package Service. All rights reserved.</p>
        </div>
    </footer>
    <script>
const activeCount = <?php echo $active_count; ?>;
const warningCount = <?php echo $warning_count; ?>;
const expiredCount = <?php echo $expired_count; ?>;
const totalCount = <?php echo $total_count; ?>;

const ctx = document.getElementById('packageDonutChart');
if (ctx) {
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Warning', 'Expired'],
            datasets: [{
                data: [activeCount, warningCount, expiredCount],
                backgroundColor: ['#006699', '#cca300', '#cc3300'],
                borderColor: '#fff',
                borderWidth: 2,
                hoverOffset: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { size: 14 },
                        color: '#333'
                    }
                },
                title: {
                    display: true,
                    text: 'Package Status Overview',
                    font: { size: 18 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.parsed;
                            let percentage = totalCount > 0 ? ((value / totalCount) * 100).toFixed(1) : 0;
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                },
                datalabels: {
                    color: '#fff',
                    font: { weight: 'bold', size: 13 },
                    formatter: (value, ctx) => {
                        let label = ctx.chart.data.labels[ctx.dataIndex];
                        let percentage = totalCount > 0 ? ((value / totalCount) * 100).toFixed(1) : 0;
                        return `${label}\n${value} (${percentage}%)`;
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });
}
   
</script>

 <script>
     const toggle = document.getElementById('toggleSidebar'); const sidebar = document.getElementById('sidebar'); const main = document.getElementById('mainContent'); if (toggle && sidebar && main) { toggle.addEventListener('click', () => { if (window.innerWidth > 767) { sidebar.classList.toggle('hidden'); main.classList.toggle('full'); } else { sidebar.classList.toggle('active'); } }); }
    </script>
<script src="../JS/base.js"></script>
</body>
</html>
