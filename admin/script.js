function loadPage(page, clickedElement = null) {
    fetch(page)
        .then(response => response.text())
        .then(data => {
            document.getElementById('content').innerHTML = data;

            // Update the active class on the sidebar menu
            if (clickedElement) {
                document.querySelectorAll('.nav-menu li').forEach(item => {
                    item.classList.remove('active');
                });
                clickedElement.parentElement.classList.add('active');
            }

            // Now that the content is loaded, initialize charts
            initializeCharts();
        })
        .catch(error => console.error('Error loading page:', error));
}

function initializeCharts() {
    const barCanvas = document.getElementById('barChart');
    if (!barCanvas) {
        console.warn("Warning: barChart canvas not found!");
        return;
    }

    const donutCanvas = document.getElementById('donutChart');
    if (!donutCanvas) {
        console.warn("Warning: donutChart canvas not found!");
        return;
    }

    const barCtx = barCanvas.getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Sales',
                data: [65, 40, 80, 35, 60, 30, 70],
                backgroundColor: '#4361ee',
                borderRadius: 5,
                barThickness: 20,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#333',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return `$${context.raw}k`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { display: true, color: '#f0f0f0' },
                    ticks: {
                        callback: function(value) {
                            return '$' + value + 'k';
                        }
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });

    const donutCtx = donutCanvas.getContext('2d');
    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Total Product', 'Out Of Stock', 'Expire', 'Other'],
            datasets: [{
                data: [35, 25, 20, 20],
                backgroundColor: ['#4361ee', '#3bc9db', '#ffd43b', '#fa5252'],
                borderWidth: 0,
                hoverOffset: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'right',
                    labels: { boxWidth: 10, padding: 15 }
                },
                tooltip: {
                    backgroundColor: '#333',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return `${context.label}: ${context.raw}%`;
                        }
                    }
                }
            }
        }
    });
}

// Load t.html and highlight Dashboard on page load
window.onload = function() {
    loadPage('t.html', document.querySelector('.nav-menu li:first-child a'));
};
