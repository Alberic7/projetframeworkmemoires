import Chart from 'chart.js/auto';

const couleurs = ['#4f46e5', '#16a34a', '#f59e0b', '#dc2626', '#0891b2', '#7c3aed', '#db2777', '#65a30d'];

document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
    const type = canvas.dataset.chart;
    const labels = JSON.parse(canvas.dataset.labels);
    const values = JSON.parse(canvas.dataset.values);

    new Chart(canvas, {
        type,
        data: {
            labels,
            datasets: [{
                label: canvas.dataset.titre,
                data: values,
                backgroundColor: type === 'bar' ? '#4f46e5' : couleurs,
            }],
        },
        options: {
            responsive: true,
            plugins: { legend: { display: type !== 'bar' } },
            scales: type === 'bar'
                ? { y: { beginAtZero: true, ticks: { precision: 0 } } }
                : {},
        },
    });
});