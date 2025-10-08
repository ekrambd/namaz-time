<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Prayer Times by Date - Dhaka</title>

  <!-- ✅ jQuery & Bootstrap -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f8f9fa;
      padding: 40px;
    }
    .prayer-card {
      max-width: 450px;
      margin: auto;
      border-radius: 15px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      background: white;
    }
    .prayer-header {
      background: #0d6efd;
      color: white;
      border-radius: 15px 15px 0 0;
      text-align: center;
      padding: 15px;
    }
    .prayer-list li {
      border-bottom: 1px solid #eee;
      padding: 10px 15px;
      display: flex;
      justify-content: space-between;
    }
  </style>
</head>
<body>

  <div class="prayer-card">
    <div class="prayer-header">
      <h4 class="mb-0">🕌 Prayer Times (Dhaka)</h4>
    </div>

    <div class="p-3 text-center">
      <input type="date" id="prayerDate" class="form-control mb-3" value="">
      <button id="loadTimes" class="btn btn-primary w-100">Show Prayer Times</button>
    </div>

    <ul class="list-unstyled prayer-list" id="prayer-times">
      <li>Choose a date to view prayer times...</li>
    </ul>
  </div>

  <script>
    $(document).ready(function () {
      // Set today's date in the date picker
      let today = new Date().toISOString().split('T')[0];
      $("#prayerDate").val(today);

      // Function to load times for a given date
      function loadPrayerTimes(date) {
        $.ajax({
          url: "https://api.aladhan.com/v1/timingsByCity",
          method: "GET",
          data: {
            city: "Dhaka",
            country: "Bangladesh",
            method: 1,
            date: date  // 👈 pass date here
          },
          beforeSend: function () {
            $("#prayer-times").html("<li>Loading...</li>");
          },
          success: function (response) {
            if (response.code === 200) {
              const t = response.data.timings;
              const readableDate = response.data.date.readable;
              const html = `
                <li><strong>Date:</strong> <span>${readableDate}</span></li>
                <li><strong>Fajr</strong> <span>${t.Fajr}</span></li>
                <li><strong>Dhuhr</strong> <span>${t.Dhuhr}</span></li>
                <li><strong>Asr</strong> <span>${t.Asr}</span></li>
                <li><strong>Maghrib</strong> <span>${t.Maghrib}</span></li>
                <li><strong>Isha</strong> <span>${t.Isha}</span></li>
              `;
              $("#prayer-times").html(html);
            } else {
              $("#prayer-times").html("<li>Error loading prayer times.</li>");
            }
          },
          error: function () {
            $("#prayer-times").html("<li>Unable to load prayer times.</li>");
          }
        });
      }

      // Load for today on page load
      loadPrayerTimes(today);

      // When button clicked
      $("#loadTimes").click(function () {
        const selectedDate = $("#prayerDate").val();
        if (selectedDate) {
          loadPrayerTimes(selectedDate);
        }
      });
    });
  </script>

</body>
</html>
