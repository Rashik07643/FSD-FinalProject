<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";

require_role('viewer');

$location = trim($_GET['location'] ?? "");
$min_price = trim($_GET['min_price'] ?? "");
$max_price = trim($_GET['max_price'] ?? "");
$house_type = trim($_GET['house_type'] ?? "");

$sql = "SELECT * FROM properties WHERE 1=1";
$params = [];

if ($location !== "") { $sql .= " AND location LIKE ?"; $params[] = "%$location%"; }
if ($house_type !== "") { $sql .= " AND house_type = ?"; $params[] = $house_type; }
if ($min_price !== "" && is_numeric($min_price)) { $sql .= " AND price >= ?"; $params[] = $min_price; }
if ($max_price !== "" && is_numeric($max_price)) { $sql .= " AND price <= ?"; $params[] = $max_price; }

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

if (!$rows) { echo "<p>No results found.</p>"; exit; }

echo "<table>";
echo "<tr><th>Image</th><th>Title</th><th>Location</th><th>Price</th><th>Type</th><th>View</th></tr>";

foreach ($rows as $r) {
  echo "<tr>";
  echo "<td>";
  if (!empty($r['image'])) echo '<img class="thumb" src="../uploads/'.e($r['image']).'">';
  else echo "No Image";
  echo "</td>";
  echo "<td>".e($r['title'])."</td>";
  echo "<td>".e($r['location'])."</td>";
  echo "<td>".e($r['price'])."</td>";
  echo "<td>".e($r['house_type'])."</td>";
  echo '<td><a class="btn btn-outline" href="property_view.php?id='.(int)$r['id'].'">Open</a></td>';
  echo "</tr>";
}
echo "</table>";
