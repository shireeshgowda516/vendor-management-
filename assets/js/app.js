$(document).ready(function () {
  $(".card-shell").hide().fadeIn(420);

  $("#chk_other").on("change", function () {
    if ($(this).is(":checked")) {
      $("#otherCapWrap").slideDown(220);
    } else {
      $("#otherCapWrap").slideUp(220);
      $("#other_capability").val("").removeClass("is-invalid-field");
      $("#err_other_capability").hide();
    }
  });

  $("#notes").on("input", function () {
    $("#charCount").text($(this).val().length);
  });

  $("#browseBtn, #dropzone").on("click", function (e) {
    if (e.target.id !== "vendor_doc") {
      $("#vendor_doc").trigger("click");
    }
  });

  $("#vendor_doc").on("change", function () {
    validateFile(this.files[0]);
  });

  $("#dropzone")
    .on("dragover dragenter", function (e) {
      e.preventDefault();
      $(this).addClass("dragover");
    })
    .on("dragleave drop", function (e) {
      e.preventDefault();
      $(this).removeClass("dragover");
    })
    .on("drop", function (e) {
      const files = e.originalEvent.dataTransfer.files;
      if (files.length > 0) {
        $("#vendor_doc")[0].files = files;
        validateFile(files[0]);
      }
    });

  function validateFile(file) {
    $("#err_doc").hide();
    if (!file) {
      $("#fileStatus").text("PDF, JPG, or PNG (max 2 MB)");
      return true;
    }
    const allowed = ["application/pdf", "image/jpeg", "image/png"];
    const maxSize = 2 * 1024 * 1024;
    if (!allowed.includes(file.type) || file.size > maxSize) {
      $("#err_doc").slideDown(160);
      $("#fileStatus").text("Invalid file selected.");
      return false;
    }
    const sizeKB = (file.size / 1024).toFixed(1);
    $("#fileStatus").html("<strong>" + file.name + "</strong> (" + sizeKB + " KB) ready");
    return true;
  }

  $("#vendorForm").on("submit", function (e) {
    let valid = true;
    $(".error-msg").hide();
    $(".form-control, .form-select").removeClass("is-invalid-field");

    if ($("#business_name").val().trim() === "") {
      $("#business_name").addClass("is-invalid-field");
      $("#err_business_name").slideDown(160);
      valid = false;
    }

    if ($("#contact_person").val().trim() === "") {
      $("#contact_person").addClass("is-invalid-field");
      $("#err_contact_person").slideDown(160);
      valid = false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test($("#email").val().trim())) {
      $("#email").addClass("is-invalid-field");
      $("#err_email").slideDown(160);
      valid = false;
    }

    const phoneDigits = $("#phone").val().replace(/\D/g, "");
    if (!/^[0-9]{10}$/.test(phoneDigits)) {
      $("#phone").addClass("is-invalid-field");
      $("#err_phone").slideDown(160);
      valid = false;
    }

    if ($("#gst_or_reg").val().trim() === "") {
      $("#gst_or_reg").addClass("is-invalid-field");
      $("#err_gst_or_reg").slideDown(160);
      valid = false;
    }

    if ($("#category").val() === "") {
      $("#category").addClass("is-invalid-field");
      $("#err_category").slideDown(160);
      valid = false;
    }

    if ($("#supply_region").val().trim() === "") {
      $("#supply_region").addClass("is-invalid-field");
      $("#err_supply_region").slideDown(160);
      valid = false;
    }

    if ($("#payment_terms").val() === "") {
      $("#payment_terms").addClass("is-invalid-field");
      $("#err_payment_terms").slideDown(160);
      valid = false;
    }

    if ($("input[name='capabilities[]']:checked").length === 0) {
      $("#err_capabilities").slideDown(160);
      valid = false;
    }

    if ($("#chk_other").is(":checked") && $("#other_capability").val().trim() === "") {
      $("#other_capability").addClass("is-invalid-field");
      $("#err_other_capability").slideDown(160);
      valid = false;
    }

    const fileInput = $("#vendor_doc")[0].files[0];
    if (fileInput && !validateFile(fileInput)) {
      valid = false;
    }

    if (!$("#consent").is(":checked")) {
      $("#err_consent").slideDown(160);
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
      $("html, body").animate(
        { scrollTop: $(".error-msg:visible").first().offset().top - 120 },
        300
      );
    }
  });
});
