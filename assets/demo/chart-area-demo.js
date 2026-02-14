console.log("AREA CHART JS KELOAD");

var ctx = document.getElementById("myAreaChart");

if (ctx) {
  new Chart(ctx, {
    type: "line",
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Okt", "Nov", "Des"],
      datasets: [
        {
          label: "Surat Masuk",
          backgroundColor: "rgba(27, 84, 190, 0.3)",
          borderColor: "rgb(24, 93, 219)",
          data: [1, 1.5, 2, 2.5, 3, 3, 2, 3.5, 5, 4.5, 4.5, 5],
          fill: true,
          borderWidth: 2,
          pointRadius: 3
        },
        {
          label: "Surat Keluar",
          backgroundColor: "rgba(250, 6, 6, 0.3)",  // ✅ kurang ')' kamu tadi
          borderColor: "rgb(255, 2, 2)",  
          data: [1, 1, 2.5, 2.5, 3, 3, 5, 3.5, 5, 4.5, 4.5, 5],
          fill: true,
          borderWidth: 2,
          pointRadius: 3
        }
      ]
    },
    options: {
      maintainAspectRatio: false,
      scales: {
        yAxes: [{
          ticks: {
            beginAtZero: true
          }
        }]
      }
    }
  });
}
