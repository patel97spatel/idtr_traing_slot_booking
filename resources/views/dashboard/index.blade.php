@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <h4 class="fw-semibold mb-2">Dashboard Overview</h4>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <!-- Row 1 -->
        <div class="row g-3">

            <!-- Meetings Summary -->
            <div class="col-lg-6 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-2">
                        <h6 class="mb-0">Meetings Summary</h6>
                    </div>
                    <div class="card-body py-2">
                        <canvas id="meetingsBarChart" height="170"></canvas>
                    </div>
                </div>
            </div>

            <!-- MOM Status -->
            <div class="col-lg-6 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white py-2">
                        <h6 class="mb-0">MOM Status</h6>
                    </div>
                    <div class="card-body py-2">
                        <canvas id="momPieChart" height="170"></canvas>
                    </div>
                </div>
            </div>

        </div>

        <!-- Row 2 -->
        <div class="row g-3 mt-1">

            <!-- Monthly Trend -->
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white py-2">
                        <h6 class="mb-0">Monthly Meeting Trend</h6>
                    </div>
                    <div class="card-body py-2">
                        <canvas id="monthlyLineChart" height="110"></canvas>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection


@push('scripts')

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Meetings Summary (Bar Chart)
    new Chart(document.getElementById('meetingsBarChart'), {
        type: 'bar',
        data: {
            labels: ['Total Meetings', 'MOM Prepared', 'Pending MOM', 'Memorandum'],
            datasets: [{
                data: [12, 10, 2, 5],
                backgroundColor: [
                    '#0d6efd',
                    '#198754',
                    '#ffc107',
                    '#dc3545'
                ],
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 2
                    }
                }
            }
        }
    });

    // MOM Status (Doughnut Chart)
    new Chart(document.getElementById('momPieChart'), {
        type: 'doughnut',
        data: {
            labels: ['Prepared', 'Pending'],
            datasets: [{
                data: [10, 2],
                backgroundColor: ['#198754', '#ffc107']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%'
        }
    });

    // Monthly Meeting Trend (Line Chart)
  

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const months = @json($months);
    const totals = @json($totals);

    new Chart(document.getElementById('monthlyLineChart'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Meetings',
                data: totals,
                borderColor: '#a044ff',
                backgroundColor: 'rgba(160,68,255,0.15)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#a044ff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

});
</script>

@endpush