

<?php
include("include/auth.php");
include("include/connection.php");

/* ================= VISITORS ================= */

// Total Visitors
$totalVisitors = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS c FROM site_visitors"
))['c'];

// Today Visitors
$todayVisitors = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS c FROM site_visitors 
     WHERE DATE(visited_at) = CURDATE()"
))['c'];


/* ================= ORDERS ================= */

// Total Orders
$totalOrders = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS c FROM orders"
))['c'];

// Today Orders
$todayOrders = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS c FROM orders 
     WHERE DATE(created_at) = CURDATE()"
))['c'];


/* ================= MESSAGES ================= */

// Total Messages
$totalMessages = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS c FROM contact_messages"
))['c'];

// Today Messages
$todayMessages = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS c FROM contact_messages 
     WHERE DATE(submitted_at) = CURDATE()"
))['c'];
?>


<?php
$dates = [];
$visitorCounts = [];
$orderCounts = [];
$messageCounts = [];

$q = mysqli_query($conn,"
    SELECT d,
           SUM(visitors) visitors,
           SUM(orders) orders,
           SUM(messages) messages
    FROM (
        SELECT DATE(visited_at) d, COUNT(*) visitors, 0 orders, 0 messages
        FROM site_visitors
        GROUP BY DATE(visited_at)

        UNION ALL

        SELECT DATE(created_at) d, 0 visitors, COUNT(*) orders, 0 messages
        FROM orders
        GROUP BY DATE(created_at)

        UNION ALL

        SELECT DATE(submitted_at) d, 0 visitors, 0 orders, COUNT(*) messages
        FROM contact_messages
        GROUP BY DATE(submitted_at)
    ) x
    GROUP BY d
    ORDER BY d ASC
");

while ($r = mysqli_fetch_assoc($q)) {
    $dates[]          = $r['d'];
    $visitorCounts[]  = $r['visitors'];
    $orderCounts[]    = $r['orders'];
    $messageCounts[]  = $r['messages'];
}


/* ===== PIE CHART ===== */
$pieLabels = ['Visitors','Orders','Messages'];
$pieData   = [$totalVisitors,$totalOrders,$totalMessages];

?>
<?php
include("include/connection.php");

$dates = [];
$visitors = [];
$orders = [];
$messages = [];

$q = mysqli_query($conn, "
    SELECT d,
           SUM(v) visitors,
           SUM(o) orders,
           SUM(m) messages
    FROM (
        SELECT DATE(visited_at) d, COUNT(*) v, 0 o, 0 m
        FROM site_visitors GROUP BY d

        UNION ALL
        SELECT DATE(created_at) d, 0, COUNT(*), 0
        FROM orders GROUP BY d

        UNION ALL
        SELECT DATE(submitted_at) d, 0, 0, COUNT(*)
        FROM contact_messages GROUP BY d
    ) x
    GROUP BY d
    ORDER BY d
");

while ($r = mysqli_fetch_assoc($q)) {
    $dates[] = $r['d'];
    $visitors[] = (int)$r['visitors'];
    $orders[] = (int)$r['orders'];
    $messages[] = (int)$r['messages'];
}
?>




<?php
// DATE & TIME
$todayDate = date("d M Y");      // 14 Sep 2025
$currentTime = date("h:i:s A"); // 03:45:10 PM
?>

<script>
function updateTime(){
    const now = new Date();
    document.getElementById("liveTime").innerHTML =
        now.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}
setInterval(updateTime, 1000);
</script>



<?php include './partials/layouts/layoutTop.php'; ?>

<div class="dashboard-main-body">

<!-- ===== TOP CARDS ===== -->
<div class="row mb-24">

 

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>Total Visitors</h6>
                <h3><?= $totalVisitors ?></h3>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>Today Visitors</h6>
                <h3 class="text-primary"><?= $todayVisitors ?></h3>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>Total Orders</h6>
                <h3 class="text-success"><?= $totalOrders ?></h3>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>Today Orders</h6>
                <h3 class="text-warning"><?= $todayOrders ?></h3>
            </div>
        </div>
    </div>

</div>

<div class="row mb-24">

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>Total Messages</h6>
                <h3 class="text-info"><?= $totalMessages ?></h3>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>Today Messages</h6>
                <h3 class="text-danger"><?= $todayMessages ?></h3>
            </div>
        </div>
    </div>

 <!-- TODAY DATE -->
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>Today Date</h6>
                <h3 class="fw-bold text-primary">
                    <?= $todayDate ?>
                </h3>
            </div>
        </div>
    </div>

    <!-- CURRENT TIME -->
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>Current Time</h6>
                <h3 class="fw-bold text-success" id="liveTime">
                    <?= $currentTime ?>
                </h3>
            </div>
        </div>
    </div>


</div>

<!-- ===== CHARTS ===== -->
<div class="row mb-24">
<div class="card">
    <div class="card-header">
        <h5>Visitors · Orders · Messages (Daily)</h5>
    </div>
    <div class="card-body">
        <canvas id="advancedChart" height="120"></canvas>
    </div>
</div>

    <div class="col-xl-8" style="padding-top: 20px;">


<div class="card ">
    <div class="card-header">
        <h5>Daily Activity</h5>
    </div>
    <div class="card-body">
        <canvas id="barChart" height="120"></canvas>
    </div>
</div>
</div>


    <div class="col-xl-4" style="padding-top: 20px;">
        <div class="card">
            <div class="card-header"><h5>Overall Ratio</h5></div>
            <div class="card-body">
                <canvas id="pieChart"></canvas>
            </div>
        </div>
        
    </div>

</div>

</div>


<?php
include("include/connection.php");

/* DEFAULT LIMIT */
$limit = 10;

/* READ MORE CLICK */
if (isset($_GET['all']) && $_GET['all'] == 1) {
    $limit = ""; // show all
}

$query = "SELECT * FROM site_visitors ORDER BY visited_at DESC";
if ($limit !== "") {
    $query .= " LIMIT $limit";
}

$visitors = mysqli_query($conn, $query);
?>
<div class="col-lg-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Website Visitors</h5>

            <?php if (!isset($_GET['all'])) { ?>
                <a href="?all=1" class="btn btn-sm btn-primary">
                    Read More
                </a>
            <?php } else { ?>
                <a href="?" class="btn btn-sm btn-secondary">
                    Show Less
                </a>
            <?php } ?>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table basic-border-table mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>IP Address</th>
                            <th>Page</th>
                            <th>Device</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php if (mysqli_num_rows($visitors) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($visitors)) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['ip_address']; ?></td>
                                <td><?php echo $row['page']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo ($row['device'] == 'Mobile') ? 'warning' : 'primary'; ?>">
                                        <?php echo $row['device']; ?>
                                    </span>
                                </td>
                                <td><?php echo date("d M Y h:i A", strtotime($row['visited_at'])); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="text-center">No visitors found</td>
                        </tr>
                    <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>


// ===== PIE CHART =====
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode($pieLabels) ?>,
        datasets: [{
            data: <?= json_encode($pieData) ?>
        }]
    }
});
</script>


<script>
const ctx = document.getElementById('advancedChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [
            {
                label: 'Visitors',
                data: <?php echo json_encode($visitorCounts); ?>,
                borderWidth: 3,
                tension: 0.4
            },
            {
                label: 'Orders',
                data: <?php echo json_encode($orderCounts); ?>,
                borderWidth: 3,
                tension: 0.4
            },
            {
                label: 'Messages',
                data: <?php echo json_encode($messageCounts); ?>,
                borderWidth: 3,
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,

        animations: {
            x: {
                type: 'number',
                easing: 'easeInOutQuart',
                duration: 1800,
                from: NaN,
                delay(ctx) {
                    return ctx.index * 120;
                }
            },
            y: {
                type: 'number',
                easing: 'easeOutBounce',
                duration: 1800,
                from: 0,
                delay(ctx) {
                    return ctx.index * 120;
                }
            },
            opacity: {
                duration: 1200,
                easing: 'linear',
                from: 0,
                to: 1
            }
        },

        transitions: {
            active: {
                animation: {
                    duration: 1000,
                    easing: 'easeOutElastic'
                }
            },
            resize: {
                animation: {
                    duration: 1500,
                    easing: 'easeInOutSine'
                }
            }
        },

        interaction: {
            mode: 'index',
            intersect: false
        },

        plugins: {
            legend: {
                position: 'top',
                labels: {
                    usePointStyle: true
                }
            }
        },

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

<script>
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [
            {
                label: 'Visitors',
                data: <?php echo json_encode($visitors); ?>
            },
            {
                label: 'Orders',
                data: <?php echo json_encode($orders); ?>
            },
            {
                label: 'Messages',
                data: <?php echo json_encode($messages); ?>
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

<?php include './partials/layouts/layoutBottom.php'; ?>
