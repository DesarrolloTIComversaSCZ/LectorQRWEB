@extends('template.template')

@section('content')
    <div class="row mt-3">
        <div class="card col-12 col-md-4 p-3 card-counter card-counter-fail">
            <span class="title-counter">¡UPS!</span>
            <span class="counter" id="errorCounter">30</span>
            <span class="description">Estas facturas fallaron al sincronizarse con SAP</span>
        </div>
        <div class="card col-12 col-md-4 p-3 card-counter card-counter-waiting">
            <span class="title-counter">¡VAMOS!</span>
            <span class="counter" id="pendingCounter">450</span>
            <span class="description">Están esperando sincronizarse</span>
        </div>
        <div class="card col-12 col-md-4 p-3 card-counter card-counter-success">
            <span class="title-counter">¡GENIAL!</span>
            <span class="counter" id="successCounter">1534</span>
            <span class="description">Hemos sincronizado todas estas facturas</span>
        </div>
    </div>


    <div class="row mt-3">
        {{-- Bienes --}}
        <div class="card col-12 col-md-4 p-3 card-chart">
            <div class="title">Bienes</div>
            <canvas id="GoodReceiptChart" width="400" height="400"></canvas>
        </div>
        {{-- Servicios --}}
        <div class="card col-12 col-md-4 p-3 card-chart">
            <div class="title">Servicios</div>
            <canvas id="ServiceChart" width="400" height="400"></canvas>
        </div>
        {{-- Asientos Contables --}}
        <div class="card col-12 col-md-4 p-3 card-chart">
            <div class="title">Asientos Contables</div>
            <canvas id="DraftChart" width="400" height="400"></canvas>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        const dataChart = @json($dataChart);
        const dataChartTotals = @json($dataChartTotals);
        document.addEventListener("DOMContentLoaded", function() {

            /**
             * Crea un gráfico de barras apiladas con los datos de sincronización por mes.
             * @param {string} canvasId - ID del canvas donde se renderiza
             * @param {object} monthlyData - Objeto con estructura:
             * {
             *   'Abril': { sincronizadas: number, pendientes: number, erroneas: number },
             *   'Mayo': { sincronizadas: number, pendientes: number, erroneas: number },
             *   'Junio': { sincronizadas: number, pendientes: number, erroneas: number }
             * }
             */
            function createBarChart(canvasId, monthlyData) {
                const labels = Object.keys(monthlyData);
                const sincronizadas = labels.map(mes => monthlyData[mes].sincronizadas || 0);
                const pendientes = labels.map(mes => monthlyData[mes].pendientes || 0);
                const erroneas = labels.map(mes => monthlyData[mes].erroneas || 0);

                const config = {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                                label: 'Sincronizadas',
                                data: sincronizadas,
                                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                                stack: 'Estado'
                            },
                            {
                                label: 'Pendientes',
                                data: pendientes,
                                backgroundColor: 'rgba(255, 206, 86, 0.7)',
                                stack: 'Estado'
                            },
                            {
                                label: 'Erróneas',
                                data: erroneas,
                                backgroundColor: 'rgba(255, 99, 132, 0.7)',
                                stack: 'Estado'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.dataset.label}: ${context.parsed.y}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                stacked: true,
                                title: {
                                    display: true,
                                    text: 'Mes'
                                }
                            },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Cantidad'
                                }
                            }
                        }
                    }
                };

                const canvas = document.getElementById(canvasId);
                if (canvas) {
                    const ctx = canvas.getContext('2d');
                    new Chart(ctx, config);
                } else {
                    console.warn(`Canvas con ID "${canvasId}" no encontrado.`);
                }
            }

            function setTotals() {
                document.getElementById('errorCounter').innerHTML = dataChartTotals.errors;
                document.getElementById('pendingCounter').innerHTML = dataChartTotals.pending;
                document.getElementById('successCounter').innerHTML = dataChartTotals.success;
            }
            // Renderiza el gráfico para Bienes
            createBarChart('GoodReceiptChart', dataChart.bienes);

            // Renderiza el gráfico para Servicios
            createBarChart('ServiceChart', dataChart.servicios);

            // Renderiza el gráfico para Asientos Contables
            createBarChart('DraftChart', dataChart.asientos);

            setTotals();
        });
    </script>
@endsection
