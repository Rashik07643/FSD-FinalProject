<?php
$page_title = "Search Properties";
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../includes/auth.php";
require_role('viewer');
?>
<div class="card">
  <h2>Search Properties (Live)</h2>
  <p class="muted">Type filters below. Results update automatically.</p>

  <div class="grid">
    <div>
      <label>Location</label>
      <input id="location" placeholder="e.g. Kathmandu">
    </div>
    <div>
      <label>House Type</label>
      <select id="house_type">
        <option value="">Any</option>
        <option value="House">House</option>
        <option value="Apartment">Apartment</option>
      </select>
    </div>
    <div>
      <label>Min Price</label>
      <input id="min_price" placeholder="e.g. 10000">
    </div>
    <div>
      <label>Max Price</label>
      <input id="max_price" placeholder="e.g. 500000">
    </div>
  </div>

  <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
    <button class="btn btn-outline" type="button" onclick="resetFilters()">Clear Filters</button>
    <!-- <span class="muted">Live filter using Ajax</span> -->
  </div>

  <h3 style="margin-top:16px;">Results</h3>
  <div id="results" class="card" style="box-shadow:none; margin-top:10px;">Loading...</div>
</div>

<script src="../assets/js/app.js"></script>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
