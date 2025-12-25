@extends('user.instructor.index')
@section('content')

<div class="container">
    <h2 class="fw-bold">Overview <span class="text-primary">All courses</span></h2>
    <p>Get top insights about your performance</p>
    
    <div class="border border-lights p-4">
        <div class="row text-center border-bottom pb-3">
            <div class="col-md-4 total-revenue" onclick="updateChart('revenue', 'line')">
                <h5>Total revenue</h5>
                <h3 class="fw-bold">Rp. {{number_format($totalRevenue)}}</h3>
            </div>
            <div class="col-md-4 total-enrollments" onclick="updateChart('enrollments', 'bar')">
                <h5>Total enrollments</h5>
                <h3 class="fw-bold">{{$totalStudent}}</h3>
            </div>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <form action="/instructor/perfomance/" method="get">
                @csrf
                <label for="dateRange" class="fw-bold">Date range:</label>
                <select name="dateRange" id="dateRange" class="form-select d-inline w-auto">
                    <option value="">Last 12 months</option>
                    <option value="30">Last 30 days</option>
                    <option value="7">Last 7 days</option>
                </select>
                <button class="bg-transparent" type="submit"><i data-feather="search" ></i></button>
                </form>
            </div>
            <button class="btn btn-primary">Export</button>
        </div>
        
        <div class="mt-4">
            <canvas id="chartDisplay"></canvas>
        </div>
    </div>
</div>

<script>
    let ctx = document.getElementById('chartDisplay').getContext('2d');
    let chart;
    let currentChart = '';

    function updateChart(type, type_graph) {
        if (currentChart === type) return; 
        currentChart = type; 
 
        if (type === 'revenue') {
            label = "Total Revenue";
            type_graph = 'line'
            data = {{ Js::from($dateRevenue) }}; 
            x = {{ Js::from($dates) }}; 
        } else {
            label = "Total Enrollments";
            type_graph = 'bar'
            data = {{ Js::from($totalStudents) }};
            x = {{ Js::from($courses) }};
        }

        if (chart) {
            chart.destroy();
        }

        chart = new Chart(ctx, {
            type: type_graph,
            data: {
                labels: x,
                datasets: [{
                    label: label,
                    data: data,
                    borderColor: 'purple',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    window.onload = function() {
        updateChart('revenue');
    };
</script>

@endsection