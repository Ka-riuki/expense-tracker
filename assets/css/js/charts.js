// assets/js/charts.js
// This file assumes you include Chart.js via CDN on the page.
// Functions to build pie and line charts.

function renderPieChart(ctxId, labels, data, title) {
  const ctx = document.getElementById(ctxId);
  if (!ctx) return;
  new Chart(ctx, {
    type: 'pie',
    data: {
      labels: labels,
      datasets: [{
        data: data,
      }]
    },
    options: {
      responsive: true,
      plugins: {
        title: { display: !!title, text: title }
      }
    }
  });
}

function renderLineChart(ctxId, labels, data, title) {
  const ctx = document.getElementById(ctxId);
  if (!ctx) return;
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: title || '',
        data: data,
        fill: false,
        tension: 0.3,
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } }
    }
  });
}
