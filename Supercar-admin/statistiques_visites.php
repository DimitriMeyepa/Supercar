<?php
include 'config/config.php';
include 'includes/navbar.php';


$sql = "SELECT 
            visit_date, 
            COUNT(*) AS visit_count 
        FROM page_visits 
        WHERE page_name = 'contact'
        GROUP BY visit_date 
        ORDER BY visit_date DESC 
        LIMIT 30";
$result = $pdo->query($sql);
$visits = $result->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$data = [];
foreach (array_reverse($visits) as $visit) {
    $labels[] = $visit['visit_date'];
    $data[] = $visit['visit_count'];
}

$today = date('Y-m-d');
$sqlToday = "SELECT COUNT(*) AS today_visits FROM page_visits WHERE page_name = 'contact' AND visit_date = '$today'";
$resultToday = $pdo->query($sqlToday);
$rowToday = $resultToday->fetch(PDO::FETCH_ASSOC);
$todayVisits = $rowToday['today_visits'] ?? 0;

$sqlTotal = "SELECT COUNT(*) AS total_visits FROM page_visits WHERE page_name = 'contact'";
$resultTotal = $pdo->query($sqlTotal);
$rowTotal = $resultTotal->fetch(PDO::FETCH_ASSOC);
$totalVisits = $rowTotal['total_visits'] ?? 0;

$avgVisits = count($visits) > 0 ? round(array_sum($data) / count($visits), 2) : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visites de la pages contact</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
        background: linear-gradient(135deg, #f4f7fb, #e9eff5);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .stat-card {
        background-color: #ffffff;
        padding: 30px;
        text-align: center;
    }

    .stat-card h3 {
        color: #555;
        font-weight: 600;
        font-size: 18px;
        margin-bottom: 15px;
    }

    .stat-card .fs-2 {
        font-size: 3rem;
        font-weight: 700;
        color: #d9534f;
    }

    .chart-card {
        background: #ffffff;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
        border-radius: 12px;
    }

    h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 30px;
        text-align: center;
    }

    .table {
        background: white;
        border-radius: 8px;
        overflow: hidden;
    }

    .table thead {
        background: #dc3545;
        color: white;
    }

    .table tbody tr:hover {
        background: #f5f5f5;
    }

    .page-title {
        margin-top: 30px;
        margin-bottom: 30px;
    }

    @media (max-width: 768px) {
        .card {
            margin-bottom: 20px;
        }

        h1 {
            font-size: 1.8rem;
        }

        .stat-card .fs-2 {
            font-size: 2rem;
        }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1 class="page-title">Visites de la page contact</h1>

    <!-- Cartes de statistiques -->
    <div class="row text-center mb-4">
      <div class="col-md-4">
        <div class="card stat-card">
          <h3>Visites Aujourd'hui</h3>
          <div class="fs-2" id="todayVisits"><?= $todayVisits; ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card stat-card">
          <h3>Moyenne par Jour</h3>
          <div class="fs-2" id="avgVisits"><?= $avgVisits; ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card stat-card">
          <h3>Total des Visites</h3>
          <div class="fs-2" id="totalVisits"><?= $totalVisits; ?></div>
        </div>
      </div>
    </div>

    <!-- Graphique -->
    <div class="chart-card">
      <h5 class="mb-3">Visites sur les 30 derniers jours</h5>
      <canvas id="visitsChart"></canvas>
    </div>

    <!-- Tableau détaillé -->
    <div class="chart-card mt-4">
      <h5 class="mb-3">Détail des visites par jour</h5>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Date</th>
              <th>Nombre de Visites</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($visits as $visit): ?>
              <tr>
                <td><?= date('d/m/Y', strtotime($visit['visit_date'])); ?></td>
                <td><strong><?= $visit['visit_count']; ?></strong></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
    let chart = null;

    function initChart(labels, data) {
      const ctx = document.getElementById('visitsChart').getContext('2d');
      if (chart) {
        chart.destroy();
      }
      chart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'Visites quotidiennes',
            data: data,
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            borderWidth: 3,
            fill: true,
            pointBackgroundColor: '#dc3545',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            tension: 0.3,
            pointHoverRadius: 7,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                stepSize: 1,
                callback: function(value) {
                  if (Number.isInteger(value)) {
                    return value;
                  }
                }
              }
            }
          },
          plugins: {
            legend: {
              display: true,
              labels: {
                font: {
                  size: 14,
                  weight: 'bold'
                }
              }
            }
          }
        }
      });
    }

    function updateStats() {
      fetch('get_visit_stats.php')
        .then(response => response.json())
        .then(statsData => {
          document.getElementById('todayVisits').textContent = statsData.todayVisits;
          document.getElementById('avgVisits').textContent = statsData.avgVisits;
          document.getElementById('totalVisits').textContent = statsData.totalVisits;
          
          if (chart) {
            chart.data.labels = statsData.labels;
            chart.data.datasets[0].data = statsData.chartData;
            chart.update();
          }
          
        
          updateTable(statsData.visits);
        })
        .catch(error => console.error('Erreur:', error));
    }

    function updateTable(visits) {
      const tbody = document.querySelector('table tbody');
      tbody.innerHTML = '';
      visits.forEach(visit => {
        const date = new Date(visit.visit_date + 'T00:00:00');
        const formattedDate = date.toLocaleDateString('fr-FR');
        tbody.innerHTML += `<tr><td>${formattedDate}</td><td><strong>${visit.visit_count}</strong></td></tr>`;
      });
    }

    document.addEventListener("DOMContentLoaded", function() {
      const initialLabels = <?= json_encode($labels); ?>;
      const initialData = <?= json_encode($data); ?>;
      
      initChart(initialLabels, initialData);
      
      setInterval(updateStats, 2000);
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
