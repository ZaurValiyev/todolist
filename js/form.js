const range = document.getElementById('completion_pct');
const output = document.getElementById('pctOut');

function showPct() {
  output.textContent = range.value + '%';
}

range.addEventListener('input', showPct);

// same rule as in PHP: completed = 100%, pending = 0%
document.querySelectorAll('input[name="status_id"]').forEach(function (radio) {
  radio.addEventListener('change', function () {
    const name = radio.parentElement.textContent.trim();
    if (name === 'Completed') range.value = 100;
    if (name === 'Pending') range.value = 0;
    showPct();
  });
});

showPct();
