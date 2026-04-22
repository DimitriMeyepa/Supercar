<?php
include 'config/config.php';

header('Content-Type: application/json');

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

echo json_encode([
    'todayVisits' => $todayVisits,
    'avgVisits' => $avgVisits,
    'totalVisits' => $totalVisits,
    'labels' => $labels,
    'chartData' => $data,
    'visits' => $visits
]);
?>
