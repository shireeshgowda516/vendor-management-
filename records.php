<?php
require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/includes/helpers.php";

$stats = ["total" => 0, "pending" => 0, "approved" => 0, "suspended" => 0];
$statRes = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Pending') AS pending_cnt,
        SUM(status = 'Approved') AS approved_cnt,
        SUM(status = 'Suspended') AS suspended_cnt
    FROM vendors
");
if ($statRes && $r = $statRes->fetch_assoc()) {
    $stats["total"]     = (int)$r["total"];
    $stats["pending"]   = (int)$r["pending_cnt"];
    $stats["approved"]  = (int)$r["approved_cnt"];
    $stats["suspended"] = (int)$r["suspended_cnt"];
}

$search = clean_input($_GET["q"] ?? "");
$statusFilter = clean_input($_GET["status"] ?? "");

$where = [];
$params = [];
$types = "";

if ($search !== "") {
    $where[] = "(business_name LIKE ? OR vendor_code LIKE ? OR gst_or_reg LIKE ? OR category LIKE ? OR supply_region LIKE ?)";
    $like = "%" . $search . "%";
    array_push($params, $like, $like, $like, $like, $like);
    $types .= "sssss";
}

if (in_array($statusFilter, ["Pending", "Approved", "Suspended"], true)) {
    $where[] = "status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

$sql = "SELECT * FROM vendors";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$pageTitle = "Vendor Directory | VendorPulse";
$activePage = "records";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container py-5" style="max-width: 1140px;">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
      <p class="hero-eyebrow mb-1">Database Directory</p>
      <h1 class="h3 fw-semibold mb-0">Registered Vendors</h1>
    </div>
    <a href="./index.php" class="btn btn-accent">+ Register Vendor</a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="stat-card"><div class="small text-muted">Total Vendors</div><div class="fs-3 fw-bold"><?php echo $stats["total"]; ?></div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><div class="small text-muted">Pending Review</div><div class="fs-3 fw-bold text-warning"><?php echo $stats["pending"]; ?></div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><div class="small text-muted">Approved</div><div class="fs-3 fw-bold text-success"><?php echo $stats["approved"]; ?></div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><div class="small text-muted">Suspended</div><div class="fs-3 fw-bold text-danger"><?php echo $stats["suspended"]; ?></div></div></div>
  </div>

  <form method="GET" action="./records.php" class="card-shell p-3 mb-4">
    <div class="row g-2 align-items-center">
      <div class="col-md-6">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Search business, code, GSTIN, category, region..." value="<?php echo e($search); ?>" />
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
          <option value="">All Statuses</option>
          <option value="Pending" <?php echo $statusFilter === "Pending" ? "selected" : ""; ?>>Pending</option>
          <option value="Approved" <?php echo $statusFilter === "Approved" ? "selected" : ""; ?>>Approved</option>
          <option value="Suspended" <?php echo $statusFilter === "Suspended" ? "selected" : ""; ?>>Suspended</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-accent btn-sm w-100 py-2">Filter</button>
        <a href="./records.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2">Clear</a>
      </div>
    </div>
  </form>

  <div class="card-shell p-3 p-md-4">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr class="text-muted small text-uppercase">
            <th>Code</th>
            <th>Vendor</th>
            <th>GSTIN / Reg</th>
            <th>Category &amp; Terms</th>
            <th>Capabilities</th>
            <th>Doc</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td>
                  <div class="fw-semibold" style="color: var(--accent);"><?php echo e($row["vendor_code"]); ?></div>
                  <div class="small text-muted"><?php echo e(date("d M Y", strtotime($row["created_at"]))); ?></div>
                </td>
                <td>
                  <div class="fw-medium"><?php echo e($row["business_name"]); ?></div>
                  <div class="small text-muted"><?php echo e($row["contact_person"]); ?> · <?php echo e($row["phone"]); ?></div>
                </td>
                <td class="small"><?php echo e($row["gst_or_reg"]); ?></td>
                <td class="small">
                  <div class="fw-medium"><?php echo e($row["category"]); ?></div>
                  <div class="text-muted"><?php echo e($row["payment_terms"]); ?> · <?php echo e($row["supply_region"]); ?></div>
                </td>
                <td class="small" style="max-width: 220px;"><?php echo e($row["capabilities"]); ?></td>
                <td class="small">
                  <?php if (!empty($row["doc_path"])): ?>
                    <a href="./<?php echo e($row["doc_path"]); ?>" target="_blank" style="color: var(--accent);">View ↗</a>
                  <?php else: ?>
                    <span class="text-muted">—</span>
                  <?php endif; ?>
                </td>
                <td>
                  <form method="POST" action="./update_status.php">
                    <input type="hidden" name="id" value="<?php echo (int)$row["id"]; ?>" />
                    <select name="status" class="form-select form-select-sm py-1 px-2" style="min-width: 115px;" onchange="this.form.submit()">
                      <option value="Pending" <?php echo $row["status"] === "Pending" ? "selected" : ""; ?>>Pending</option>
                      <option value="Approved" <?php echo $row["status"] === "Approved" ? "selected" : ""; ?>>Approved</option>
                      <option value="Suspended" <?php echo $row["status"] === "Suspended" ? "selected" : ""; ?>>Suspended</option>
                    </select>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No vendors match your current filter.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php
$stmt->close();
$conn->close();
require_once __DIR__ . "/includes/footer.php";
?>
