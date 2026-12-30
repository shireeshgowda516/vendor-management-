<?php
require_once __DIR__ . "/includes/helpers.php";
$pageTitle = "VendorPulse | Vendor Registration";
$activePage = "form";
require_once __DIR__ . "/includes/header.php";
?>

<header class="container py-5 text-center" style="max-width: 780px;">
  <p class="hero-eyebrow mb-3">Supplier Onboarding · 2026</p>
  <h1 class="hero-title mb-3">Partner with us and <em>scale supply.</em></h1>
  <p class="text-muted fs-5 mb-4">
    Register your company as an approved vendor. Share compliance details, select supply capabilities, and attach tax or registration documents.
  </p>
  <div class="d-flex justify-content-center gap-4 text-muted small">
    <span>✦ Verified Procurement Registry</span>
    <span>↗ Instant Vendor Code</span>
  </div>
</header>

<main class="container pb-4" style="max-width: 900px;">
  <div class="card-shell p-4 p-md-5">
    <div class="pb-4 border-bottom">
      <p class="hero-eyebrow mb-1">Vendor Application</p>
      <h2 class="h3 fw-semibold mb-1">Vendor registration</h2>
      <p class="text-muted small mb-0">Complete all required fields to submit your onboarding request. * Required fields</p>
    </div>

    <form id="vendorForm" action="./submit.php" method="POST" enctype="multipart/form-data" novalidate>
      <!-- 01 -->
      <div class="section-block">
        <div class="d-flex align-items-baseline gap-3 mb-3">
          <span class="step-num">01</span>
          <div>
            <h3 class="h5 fw-semibold mb-0">Company &amp; contact</h3>
            <p class="text-muted small mb-0">Primary business identity and procurement contact.</p>
          </div>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="business_name" class="form-label fw-medium">Business / firm name *</label>
            <input type="text" class="form-control" id="business_name" name="business_name" placeholder="e.g. Buildmore Ventures LLP" required />
            <div class="error-msg" id="err_business_name">Please enter your business name.</div>
          </div>
          <div class="col-md-6">
            <label for="contact_person" class="form-label fw-medium">Authorized contact person *</label>
            <input type="text" class="form-control" id="contact_person" name="contact_person" placeholder="Full name" required />
            <div class="error-msg" id="err_contact_person">Please enter a contact person.</div>
          </div>
          <div class="col-md-6">
            <label for="email" class="form-label fw-medium">Business email *</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="procurement@company.com" required />
            <div class="error-msg" id="err_email">Enter a valid email address.</div>
          </div>
          <div class="col-md-6">
            <label for="phone" class="form-label fw-medium">Phone number *</label>
            <input type="tel" class="form-control" id="phone" name="phone" placeholder="10-digit mobile number" required />
            <div class="error-msg" id="err_phone">Enter a valid 10-digit phone number.</div>
          </div>
        </div>
      </div>

      <!-- 02 -->
      <div class="section-block">
        <div class="d-flex align-items-baseline gap-3 mb-3">
          <span class="step-num">02</span>
          <div>
            <h3 class="h5 fw-semibold mb-0">Tax &amp; commercial profile</h3>
            <p class="text-muted small mb-0">Registration numbers, category, and credit terms.</p>
          </div>
        </div>
        <div class="row g-3">
          <div class="col-md-4">
            <label for="gst_or_reg" class="form-label fw-medium">GSTIN / Reg. number *</label>
            <input type="text" class="form-control" id="gst_or_reg" name="gst_or_reg" placeholder="e.g. 29AABCB1234F1Z5" required />
            <div class="error-msg" id="err_gst_or_reg">Please enter GSTIN or registration ID.</div>
          </div>
          <div class="col-md-4">
            <label for="category" class="form-label fw-medium">Primary category *</label>
            <select class="form-select" id="category" name="category" required>
              <option value="">Choose category</option>
              <option value="Building Materials & Hardware">Building Materials &amp; Hardware</option>
              <option value="IT & Electronics">IT &amp; Electronics</option>
              <option value="Packaging & Logistics">Packaging &amp; Logistics</option>
              <option value="Office & Facility Supplies">Office &amp; Facility Supplies</option>
              <option value="Industrial Services">Industrial Services</option>
              <option value="Other">Other</option>
            </select>
            <div class="error-msg" id="err_category">Please choose a category.</div>
          </div>
          <div class="col-md-4">
            <label for="payment_terms" class="form-label fw-medium">Payment terms *</label>
            <select class="form-select" id="payment_terms" name="payment_terms" required>
              <option value="">Choose terms</option>
              <option value="Net 15">Net 15 Days</option>
              <option value="Net 30">Net 30 Days</option>
              <option value="Net 45">Net 45 Days</option>
              <option value="Advance / COD">Advance / COD</option>
            </select>
            <div class="error-msg" id="err_payment_terms">Please select payment terms.</div>
          </div>
          <div class="col-12">
            <label for="supply_region" class="form-label fw-medium">Serviceable city / region *</label>
            <input type="text" class="form-control" id="supply_region" name="supply_region" placeholder="e.g. Bengaluru, Hosakote, Pan-Karnataka" required />
            <div class="error-msg" id="err_supply_region">Please enter your serviceable region.</div>
          </div>
        </div>
      </div>

      <!-- 03 -->
      <div class="section-block">
        <div class="d-flex align-items-baseline gap-3 mb-3">
          <span class="step-num">03</span>
          <div>
            <h3 class="h5 fw-semibold mb-0">Capabilities &amp; compliance</h3>
            <p class="text-muted small mb-0">Select at least one operational capability. *</p>
          </div>
        </div>
        <div class="pill-grid mb-2">
          <div class="pill-option">
            <input type="checkbox" id="cap_gst" name="capabilities[]" value="GST Verified" />
            <label for="cap_gst">GST Verified</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="cap_bulk" name="capabilities[]" value="Bulk Supply" />
            <label for="cap_bulk">Bulk Supply</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="cap_fleet" name="capabilities[]" value="Own Delivery Fleet" />
            <label for="cap_fleet">Own Delivery Fleet</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="cap_invoice" name="capabilities[]" value="E-Invoicing Ready" />
            <label for="cap_invoice">E-Invoicing Ready</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="cap_iso" name="capabilities[]" value="ISO / Quality Certified" />
            <label for="cap_iso">ISO / Quality Certified</label>
          </div>
          <div class="pill-option">
            <input type="checkbox" id="chk_other" name="capabilities[]" value="Other" />
            <label for="chk_other">Other</label>
          </div>
        </div>
        <div class="error-msg" id="err_capabilities">Please select at least one capability.</div>

        <div id="otherCapWrap" class="mt-3" style="display:none;">
          <label for="other_capability" class="form-label fw-medium">Specify other capability *</label>
          <input type="text" class="form-control" id="other_capability" name="other_capability" placeholder="e.g. Custom fabrication, AMC support" />
          <div class="error-msg" id="err_other_capability">Please specify the capability.</div>
        </div>

        <div class="mt-3">
          <div class="d-flex justify-content-between">
            <label for="notes" class="form-label fw-medium">Catalog or compliance notes (optional)</label>
            <span class="text-muted small"><span id="charCount">0</span> / 500</span>
          </div>
          <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="500" placeholder="Key brands supplied, MOQ details, or warehouse notes..."></textarea>
        </div>
      </div>

      <!-- 04 -->
      <div class="section-block">
        <div class="d-flex align-items-baseline gap-3 mb-3">
          <span class="step-num">04</span>
          <div>
            <h3 class="h5 fw-semibold mb-0">Attach registration document</h3>
            <p class="text-muted small mb-0">PDF, JPG, or PNG — maximum size 2 MB.</p>
          </div>
        </div>
        <div class="dropzone" id="dropzone">
          <div class="fw-semibold mb-1">↑ Choose certificate or drag it here</div>
          <div class="text-muted small mb-2" id="fileStatus">PDF, JPG, or PNG (max 2 MB)</div>
          <input type="file" id="vendor_doc" name="vendor_doc" accept=".pdf,.jpg,.jpeg,.png" class="d-none" />
          <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" id="browseBtn">Browse files</button>
        </div>
        <div class="error-msg" id="err_doc">Please upload a valid PDF, JPG, or PNG under 2 MB.</div>

        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" id="consent" name="consent" value="1" required />
          <label class="form-check-label small" for="consent">
            I confirm that the business details provided are accurate and authorize procurement review. *
          </label>
          <div class="error-msg" id="err_consent">Please confirm before submitting.</div>
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 gap-3">
        <span class="text-muted small">Your vendor code will be issued immediately.</span>
        <button type="submit" class="btn btn-accent">Submit registration ↗</button>
      </div>
    </form>
  </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
