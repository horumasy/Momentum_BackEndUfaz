document.addEventListener('DOMContentLoaded', () => {
    const data = window.reportData;

    if (!data || typeof Chart === 'undefined') {
        return;
    }

    const palette = [
        '#A6FC72',
        '#D2E000',
        '#62B6D9',
        '#65D3C2',
        '#8DA7E8',
        '#E2C86C'
    ];

    Chart.defaults.color = '#53634F';
    Chart.defaults.borderColor = 'rgba(38, 53, 44, 0.12)';
    Chart.defaults.font.family = "'DM Sans', sans-serif";

    const labels = items => items.map(item => item.label);
    const values = items => items.map(item => Number(item.total));

    const createBarChart = (id, items) => {
        const canvas = document.getElementById(id);

        if (!canvas) {
            return;
        }

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels(items),
                datasets: [{
                    data: values(items),
                    backgroundColor: palette,
                    borderRadius: 7,
                    maxBarThickness: 42
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#687568'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#687568'
                        },
                        grid: {
                            color: 'rgba(38, 53, 44, 0.10)'
                        }
                    }
                }
            }
        });
    };

    const createDoughnutChart = (id, items) => {
        const canvas = document.getElementById(id);

        if (!canvas) {
            return;
        }

        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: labels(items),
                datasets: [{
                    data: values(items),
                    backgroundColor: palette,
                    borderColor: 'rgba(246, 250, 243, 0.95)',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#53634F',
                            padding: 18,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    };

    createDoughnutChart('statusChart', data.status);
    createBarChart('priorityChart', data.priority);
    createBarChart('categoryChart', data.category);

    const monthlyCanvas = document.getElementById('monthlyChart');

    if (monthlyCanvas) {
        new Chart(monthlyCanvas, {
            type: 'line',
            data: {
                labels: data.monthly.map(item => item.period),
                datasets: [
                    {
                        label: 'Created',
                        data: data.monthly.map(item => Number(item.created)),
                        borderColor: '#62B6D9',
                        backgroundColor: 'rgba(98, 182, 217, 0.16)',
                        pointBackgroundColor: '#62B6D9',
                        fill: true,
                        tension: 0.32
                    },
                    {
                        label: 'Completed',
                        data: data.monthly.map(item => Number(item.completed)),
                        borderColor: '#A6D95E',
                        backgroundColor: 'rgba(166, 217, 94, 0.12)',
                        pointBackgroundColor: '#A6D95E',
                        fill: false,
                        tension: 0.32
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#53634F',
                            usePointStyle: true
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#687568'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#687568'
                        },
                        grid: {
                            color: 'rgba(38, 53, 44, 0.10)'
                        }
                    }
                }
            }
        });
    }
});
