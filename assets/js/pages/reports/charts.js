/**
 * Report Charts Helper
 * 
 * Reusable chart functions for report views
 */

// Chart color schemes
const CHART_COLORS = {
    primary: ['#2a8ceb', '#58a3eb', '#6fa6db', '#86b8e8', '#9dc7f0', '#b4d5f8'],
    success: ['#28a745', '#5cb85c', '#7ec87e', '#a0d8a0', '#c2e8c2', '#e4f8e4'],
    warning: ['#ffc107', '#ffd54f', '#ffec8b', '#fff9c4', '#fffde7'],
    danger: ['#dc3545', '#e85d75', '#f085a5', '#f8adc5', '#ffd5e5'],
    info: ['#17a2b8', '#4db8c8', '#73ced8', '#99e4e8', '#bffaf8'],
    gray: ['#6c757d', '#868e96', '#a0a8b0', '#bac2ca', '#d4dce4'],
};

/**
 * Create a pie or doughnut chart
 */
function createPieChart(canvasId, labels, data, options = {}) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const defaultOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    padding: 15,
                    usePointStyle: true
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        return `${label}: ${value} (${percentage}%)`;
                    }
                }
            }
        }
    };

    const config = {
        type: options.type || 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: options.colors || CHART_COLORS.primary,
                borderWidth: options.borderWidth || 2,
                borderColor: options.borderColor || '#fff'
            }]
        },
        options: Object.assign(defaultOptions, options)
    };

    return new Chart(ctx, config);
}

/**
 * Create a bar chart
 */
function createBarChart(canvasId, labels, datasets, options = {}) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const defaultOptions = {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        // Format currency if needed
                        if (options.currency) {
                            return '₦' + value.toLocaleString();
                        }
                        return value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: datasets.length > 1,
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (options.currency) {
                            label += '₦' + context.parsed.y.toLocaleString();
                        } else {
                            label += context.parsed.y.toLocaleString();
                        }
                        return label;
                    }
                }
            }
        }
    };

    const config = {
        type: 'bar',
        data: {
            labels: labels,
            datasets: datasets.map((dataset, index) => ({
                label: dataset.label,
                data: dataset.data,
                backgroundColor: dataset.backgroundColor || CHART_COLORS.primary[index % CHART_COLORS.primary.length],
                borderColor: dataset.borderColor || dataset.backgroundColor || CHART_COLORS.primary[index % CHART_COLORS.primary.length],
                borderWidth: dataset.borderWidth || 1
            }))
        },
        options: Object.assign(defaultOptions, options)
    };

    return new Chart(ctx, config);
}

/**
 * Create a line chart
 */
function createLineChart(canvasId, labels, datasets, options = {}) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const defaultOptions = {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        if (options.currency) {
                            return '₦' + value.toLocaleString();
                        }
                        return value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: datasets.length > 1,
                position: 'top'
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (options.currency) {
                            label += '₦' + context.parsed.y.toLocaleString();
                        } else {
                            label += context.parsed.y.toLocaleString();
                        }
                        return label;
                    }
                }
            }
        },
        interaction: {
            mode: 'nearest',
            axis: 'x',
            intersect: false
        }
    };

    const config = {
        type: 'line',
        data: {
            labels: labels,
            datasets: datasets.map((dataset, index) => ({
                label: dataset.label,
                data: dataset.data,
                borderColor: dataset.borderColor || CHART_COLORS.primary[index % CHART_COLORS.primary.length],
                backgroundColor: dataset.backgroundColor || (dataset.borderColor || CHART_COLORS.primary[index % CHART_COLORS.primary.length]).replace('1)', '0.1)'),
                pointBackgroundColor: dataset.borderColor || CHART_COLORS.primary[index % CHART_COLORS.primary.length],
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: dataset.fill !== undefined ? dataset.fill : false,
                tension: dataset.tension || 0.4
            }))
        },
        options: Object.assign(defaultOptions, options)
    };

    return new Chart(ctx, config);
}

/**
 * Create a horizontal bar chart
 */
function createHorizontalBarChart(canvasId, labels, data, options = {}) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const defaultOptions = {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        if (options.currency) {
                            return '₦' + value.toLocaleString();
                        }
                        return value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        if (options.currency) {
                            return '₦' + context.parsed.x.toLocaleString();
                        }
                        return context.parsed.x.toLocaleString();
                    }
                }
            }
        }
    };

    const config = {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: options.label || '',
                data: data,
                backgroundColor: options.colors || CHART_COLORS.primary,
                borderWidth: options.borderWidth || 1
            }]
        },
        options: Object.assign(defaultOptions, options)
    };

    return new Chart(ctx, config);
}

/**
 * Create a doughnut chart (alias for pie chart with type doughnut)
 */
function createDoughnutChart(canvasId, labels, data, options = {}) {
    options.type = 'doughnut';
    return createPieChart(canvasId, labels, data, options);
}

/**
 * Destroy chart if it exists
 */
function destroyChart(chart) {
    if (chart) {
        chart.destroy();
    }
}



