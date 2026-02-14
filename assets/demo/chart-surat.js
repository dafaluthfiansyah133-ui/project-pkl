document.addEventListener("DOMContentLoaded", function () {
  console.log("chart-surat.js jalan");

  var canvas = document.getElementById("myAreaChart");
  console.log(canvas);

  if (!canvas) {
    alert("Canvas tidak ditemukan");
    return;
  }

  var ctx = canvas.getContext("2d");

  new Chart(ctx, {
    type: "line",
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr"],
      datasets: [{
        label: "Jumlah Surat",
        data: [5, 12, 8, 15],
        backgroundColor: "rgba(54, 162, 235, 0.2)",
        borderColor: "rgba(54, 162, 235, 1)",
        borderWidth: 2,
        fill: true
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false
    }
  });
});
