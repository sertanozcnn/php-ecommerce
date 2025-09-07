(function ($) {
  "use strict";
  $(".inputtags").tagsinput("items");
  $(document).ready(function () {
    $("#example1").DataTable();
  });
  $(".icp_demo").iconpicker();

  $("#datepicker").datepicker({
    dateFormat: "yyyy-mm-dd",
    language: {
      today: "Today",
      days: [
        "Sunday",
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday",
      ],
      daysShort: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
      daysMin: ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"],
      months: [
        "January",
        "February",
        "March",
        "April",
        "May",
        "June",
        "July",
        "August",
        "September",
        "October",
        "November",
        "December",
      ],
      monthsShort: [
        "Jan",
        "Feb",
        "Mar",
        "Apr",
        "May",
        "Jun",
        "Jul",
        "Aug",
        "Sep",
        "Oct",
        "Nov",
        "Dec",
      ],
    },
  });
  $("#timepicker").datepicker({
    language: "en",
    timepicker: true,
    onlyTimepicker: true,
    timeFormat: "hh:ii",
    dateFormat: null,
  });

  tinymce.init({
    selector: ".editor",
    height: "300",
  });
})(jQuery);

document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("form");
  const submitBtn = document.getElementById("submitBtn");
  const btnText = document.getElementById("btnText");
  const btnLoader = document.getElementById("btnLoader");

  if (form && submitBtn && btnText && btnLoader) {
    form.addEventListener("submit", function () {
      submitBtn.disabled = true;
      btnText.style.display = "none";
      btnLoader.style.display = "inline-block"; // spinner görünür
    });
  }
});

const photoInput = document.getElementById("photoInput");
const fileName = document.getElementById("fileName");
const profilePreview = document.getElementById("profilePreview");

if (photoInput && fileName && profilePreview) {
  photoInput.addEventListener("change", function () {
    if (this.files && this.files.length > 0) {
      const file = this.files[0];
      fileName.textContent = file.name;

      // Görseli preview olarak göster
      const reader = new FileReader();
      reader.onload = function (e) {
        profilePreview.src = e.target.result;

        // navbar’daki resmi de güncelle
        const navbarImage = document.getElementById("navbarProfileImage");
        if (navbarImage) {
          navbarImage.src = e.target.result;
        }
      };
      reader.readAsDataURL(file);
    } else {
      fileName.textContent = "No file chosen";
      profilePreview.src = "<?= BASE_URL ?>dist-admin/images/default.png";
    }
  });
}
