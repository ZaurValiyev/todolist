// chartData comes from stats.php (PHP + SQL)

Chart.defaults.font.family = 'system-ui, "Segoe UI", Roboto, Arial, sans-serif';
Chart.defaults.color = '#141414';

new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: Object.keys(chartData.status),
    datasets: [{
      data: Object.values(chartData.status),
      backgroundColor: ['#d9d9d9', '#ffad6b', '#141414', '#9a9a9a'],
      borderColor: '#fff',
      borderWidth: 3
    }]
  },
  options: { maintainAspectRatio: false }
});

new Chart(document.getElementById('priorityChart'), {
  type: 'bar',
  data: {
    labels: Object.keys(chartData.priority),
    datasets: [{
      label: 'Tasks',
      data: Object.values(chartData.priority),
      backgroundColor: ['#d9d9d9', '#ffd2ad', '#ffad6b'],
      borderRadius: 6
    }]
  },
  options: {
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
  }
});

new Chart(document.getElementById('categoryChart'), {
  type: 'bar',
  data: {
    labels: Object.keys(chartData.category),
    datasets: [{
      label: 'Tasks',
      data: Object.values(chartData.category),
      backgroundColor: chartData.categoryColors,
      borderRadius: 6
    }]
  },
  options: {
    indexAxis: 'y',
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
  }
});

new Chart(document.getElementById('monthlyChart'), {
  type: 'line',
  data: {
    labels: chartData.months,
    datasets: [
      { label: 'Created', data: chartData.created, borderColor: '#141414', backgroundColor: '#141414', tension: 0.3 },
      { label: 'Completed', data: chartData.completed, borderColor: '#ffad6b', backgroundColor: '#ffad6b', tension: 0.3 }
    ]
  },
  options: {
    maintainAspectRatio: false,
    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
  }
});
