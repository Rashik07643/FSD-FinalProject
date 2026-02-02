async function loadResults() {
  const location = document.getElementById("location").value;
  const min_price = document.getElementById("min_price").value;
  const max_price = document.getElementById("max_price").value;
  const house_type = document.getElementById("house_type").value;

  const params = new URLSearchParams({ location, min_price, max_price, house_type });
  const response = await fetch("ajax_filter.php?" + params.toString());
  document.getElementById("results").innerHTML = await response.text();
}

function resetFilters() {
  document.getElementById("location").value = "";
  document.getElementById("min_price").value = "";
  document.getElementById("max_price").value = "";
  document.getElementById("house_type").value = "";
  loadResults();
}

document.addEventListener("DOMContentLoaded", () => {
  document.getElementById("location").addEventListener("input", loadResults);
  document.getElementById("min_price").addEventListener("input", loadResults);
  document.getElementById("max_price").addEventListener("input", loadResults);
  document.getElementById("house_type").addEventListener("change", loadResults);
  loadResults();
});
