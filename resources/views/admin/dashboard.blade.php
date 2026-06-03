@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Resumen:</h3>
    
    <form method="GET" action="{{ route('dashboard.dashboardCharts') }}" class="mb-4">
        <label for="month">Seleccione mes y año:</label>
        <input type="month" id="month" name="month" value="{{ request('month', $chartsData['selectedMonth']) }}">
        <button type="submit">Aplicar</button>
    </form>

    <div id="chartsContainer" style="overflow-x: auto; white-space: nowrap;">

        <div class="chart-container" style="display: inline-block; width: 600px; height: 400px; margin-right: 20px;" id="ordersChart"></div>
        <div class="chart-container" style="display: inline-block; width: 600px; height: 400px; margin-right: 20px;" id="salesChart"></div>
        <div class="chart-container" style="display: inline-block; width: 600px; height: 400px; margin-right: 20px;" id="orderStatusChart"></div>
        <div class="chart-container" style="display: inline-block; width: 600px; height: 400px; margin-right: 20px;" id="paymentMethodChart"></div>
    </div>
</div>

<script>
    var ordersData = @json($chartsData['orders']);
    Plotly.newPlot('ordersChart', [{
        x: ordersData.days,
        y: ordersData.orders,
        type: 'bar',
        marker: { color: 'blue' }
    }], {
        title: 'Pedidos Realizados (por Día)',
        xaxis: { title: 'Día' },
        yaxis: { title: 'Cantidad de Pedidos' }
    });


    var salesData = @json($chartsData['sales']);
    Plotly.newPlot('salesChart', [{
        x: salesData.days,
        y: salesData.sales,
        type: 'bar',
        marker: { color: 'green' }
    }], {
        title: 'Ventas Diarias',
        xaxis: { title: 'Día' },
        yaxis: { title: 'Total de Ventas' }
    });


    var orderStatusData = @json($chartsData['orderStatus']);
    Plotly.newPlot('orderStatusChart', [{
        labels: orderStatusData.statuses,
        values: orderStatusData.counts,
        type: 'pie'
    }], {
        title: 'Estatus de las Órdenes'
    });


    var paymentMethodData = @json($chartsData['paymentMethod']);
    Plotly.newPlot('paymentMethodChart', [{
        x: paymentMethodData.methods,
        y: paymentMethodData.counts,
        type: 'bar',
        marker: { color: 'purple' }
    }], {
        title: 'Métodos de Pago',
        xaxis: { title: 'Método de Pago' },
        yaxis: { title: 'Cantidad' }
    });

    const container = document.getElementById('chartsContainer');
    const chartWidth = 600 + 20; 
    const chartCount = 4;
    let currentIndex = 0;
    setInterval(() => {
        currentIndex = (currentIndex + 1) % chartCount;
        container.scrollTo({
            left: currentIndex * chartWidth,
            behavior: 'smooth'
        });
    }, 10000);
</script>
@endsection
