<?php
require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/includes/helpers.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ./index.php");
    exit;
}

if (!isset($_POST["consent"])) {
    http_response_code(400);
    echo "<h3>Submission Error:</h3><p>Please confirm consent before submitting.</p><a href='./index.php'>Go back</a>";
    exit;
}

$business_name    = clean_input($_POST["business_name"] ?? "");
$contact_person   = clean_input($_POST["contact_person"] ?? "");
$email            = clean_input($_POST["email"] ?? "");
$phone            = preg_replace('/\D/', '', $_POST["phone"] ?? "");
$gst_or_reg       = clean_input($_POST["gst_or_reg"] ?? "");
$category         = clean_input($_POST["category"] ?? "");
$supply_region    = clean_input($_POST["supply_region"] ?? "");
$payment_terms    = clean_input($_POST["payment_terms"] ?? "");
$other_capability = clean_input($_POST["other_capability"] ?? "");
$notes            = clean_input($_POST["notes"] ?? "");
$capabilitiesArr  = $_POST["capabilities"] ?? [];

$errors = [];
if ($business_name === "") $errors[] = "Business name is required.";
if ($contact_person === "") $errors[] = "Contact person is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid business email is required.";
if (strlen($phone) !== 10) $errors[] = "Valid 10-digit phone number is required.";
if ($gst_or_reg === "") $errors[] = "GSTIN or registration number is required.";
if ($category === "") $errors[] = "Category is required.";
if ($supply_region === "") $errors[] = "Serviceable region is required.";
if ($payment_terms === "") $errors[] = "Payment terms are required.";
if (!is_array($capabilitiesArr) || count($capabilitiesArr) === 0) {
    $errors[] = "Select at least one capability.";
}

$upload = handle_vendor_doc_upload("vendor_doc", __DIR__ . "/uploads");
if (!$upload["ok"]) {
    $errors[] = $upload["error"];
}

if (!empty($errors)) {
    http_response_code(400);
    $pageTitle = "Errors | VendorPulse";
    $activePage = "form";
    require_once __DIR__ . "/includes/header.php";
    echo '<main class="container py-5" style="max-width:720px;"><div class="card-shell p-4 p-md-5">';
    echo '<h2 class="h4 text-danger mb-3">Submission Errors</h2><ul class="mb-4">';
    foreach ($errors as $err) echo '<li>' . e($err) . '</li>';
    echo '</ul><a href="./index.php" class="btn btn-accent">← Back to form</a></div></main>';
    require_once __DIR__ . "/includes/footer.php";
    exit;
}

$capabilities = implode(", ", array_map("clean_input", $capabilitiesArr));
$vendor_code = generate_vendor_code();
$doc_path = $upload["path"];
$doc_original_name = $upload["original_name"];

$stmt = $conn->prepare("
    INSERT INTO vendors
    (vendor_code, business_name, contact_person, email, phone, gst_or_reg, category, supply_region, payment_terms, capabilities, other_capability, notes, doc_path, doc_original_name)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssssssssssssss",
    $vendor_code, $business_name, $contact_person, $email, $phone,
    $gst_or_reg, $category, $supply_region, $payment_terms,
    $capabilities, $other_capability, $notes, $doc_path, $doc_original_name
);

if (!$stmt->execute()) {
    die("Database insert failed: " . $stmt->error);
}

$stmt->close();
$conn->close();

$pageTitle = "Vendor Registered | VendorPulse";
$activePage = "form";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container py-5" style="max-width: 800px;">
  <div class="card-shell p-4 p-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-4 border-bottom">
      <div>
        <span class="badge rounded-pill text-bg-primary mb-2">Registration Submitted</span>
        <h1 class="h2 fw-semibold mb-1"><?php echo e($business_name); ?></h1>
        <p class="text-muted mb-0">Quote this vendor code for onboarding follow-ups and PO verification.</p>
      </div>
      <div class="text-md-end">
        <div class="small text-muted">VENDOR CODE</div>
        <div class="fs-4 fw-bold" style="color: var(--accent);"><?php echo e($vendor_code); ?></div>
      </div>
    </div>

    <div class="row g-3 py-4 border-bottom">
      <div class="col-sm-6">
        <div class="small text-muted">Contact Person</div>
        <div class="fw-medium"><?php echo e($contact_person); ?></div>
      </div>
      <div class="col-sm-6">
        <div class="small text-muted">GSTIN / Reg. ID</div>
        <div class="fw-medium"><?php echo e($gst_or_reg); ?></div>
      </div>
      <div class="col-sm-6">
        <div class="small text-muted">Category &amp; Terms</div>
        <div class="fw-medium"><?php echo e($category); ?> · <?php echo e($payment_terms); ?></div>
      </div>
      <div class="col-sm-6">
        <div class="small text-muted">Phone &amp; Email</div>
        <div class="fw-medium"><?php echo e($phone); ?> · <?php echo e($email); ?></div>
      </div>
      <div class="col-12">
        <div class="small text-muted">Serviceable Region</div>
        <div class="fw-medium"><?php echo e($supply_region); ?></div>
      </div>
      <div class="col-12">
        <div class="small text-muted">Capabilities</div>
        <div class="mt-1 d-flex flex-wrap gap-2">
          <?php foreach ($capabilitiesArr as $cap): ?>
            <span class="badge rounded-pill border text-dark bg-light px-3 py-2 fw-medium"><?php echo e($cap); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <?php if ($other_capability !== ""): ?>
        <div class="col-12">
          <div class="small text-muted">Other Capability</div>
          <div class="fw-medium"><?php echo e($other_capability); ?></div>
        </div>
      <?php endif; ?>
      <?php if ($notes !== ""): ?>
        <div class="col-12">
          <div class="small text-muted">Notes</div>
          <div class="fw-medium"><?php echo nl2br(e($notes)); ?></div>
        </div>
      <?php endif; ?>
      <div class="col-12">
        <div class="small text-muted">Document</div>
        <?php if ($doc_path !== ""): ?>
          <a href="./<?php echo e($doc_path); ?>" target="_blank" class="fw-medium" style="color: var(--accent);">
            View <?php echo e($doc_original_name); ?> ↗
          </a>
        <?php else: ?>
          <div class="text-muted">None uploaded</div>
        <?php endif; ?>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center pt-4 gap-2 no-print">
      <a href="./index.php" class="btn btn-outline-secondary rounded-pill px-4">Register another vendor</a>
      <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-4">Print Receipt</button>
        <a href="./records.php" class="btn btn-accent">View Directory →</a>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
