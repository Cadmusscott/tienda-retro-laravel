<x-layouts.admin title="Resumen - Admin">

    <!-- Tarjetas de Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <!-- Tarjeta 1: Juegos en Stock -->
        <div class="bg-gray-900 text-white border-4 border-black p-6 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:border-gray-600">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xl">🎮</span>
                <h3 class="text-lg font-bold">Juegos en Catálogo</h3>
            </div>
            <p class="text-4xl font-bold mb-2">{{ $totalJuegos }}</p>
            <p class="text-green-400 text-sm">Stock total: {{ $totalStock }} unidades</p>
        </div>

        <!-- Tarjeta 2: Usuarios Registrados -->
        <div class="bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-6 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)]">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xl">👤</span>
                <h3 class="text-lg font-bold dark:text-white">Clientes Registrados</h3>
            </div>
            <p class="text-4xl font-bold mb-2 dark:text-white">{{ $totalUsuarios }}</p>
            <p class="text-green-500 text-sm">Cuentas activas en la tienda</p>
        </div>

        <!-- Tarjeta 3: Soportes Realizados (Tickets) -->
        <div class="bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-6 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)]">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xl">🛠️</span>
                <h3 class="text-lg font-bold dark:text-white">Soportes Realizados</h3>
            </div>
            <p class="text-4xl font-bold mb-2 dark:text-white">{{ $totalTickets }}</p>
            <p class="text-red-500 text-sm">{{ $ticketsPendientes }} pendientes por revisar</p>
        </div>
    </div>

    <!-- Gráficas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Gráfica Principal (Grande) -->
        <div class="bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-6 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)] md:col-span-2">
            <h3 class="text-xl font-bold mb-4 dark:text-white text-center">Actividad (Últimos 7 días)</h3>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="graficaPrincipal"></canvas>
            </div>
        </div>

        <!-- Gráfica Secundaria (Top Stock) -->
        <div class="bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-6 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)]">
            <h3 class="text-xl font-bold mb-4 dark:text-white text-center">Top Juegos (Por Stock)</h3>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="graficaTops"></canvas>
            </div>
        </div>
    </div>

    <!-- Scripts de Chart.js (Con datos reales de la BD) -->
    <script>
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? 'white' : 'black';

        // Datos desde Laravel
        const labels = {!! json_encode($labels) !!};
        const dataUsuarios = {!! json_encode($dataUsuarios) !!};
        const dataJuegos = {!! json_encode($dataJuegos) !!};
        const dataTickets = {!! json_encode($dataTickets) !!};

        const topJuegosLabels = {!! json_encode($topJuegosLabels) !!};
        const topJuegosData = {!! json_encode($topJuegosData) !!};

        // Gráfica 1: Líneas de actividad
        new Chart(document.getElementById('graficaPrincipal'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Nuevos Clientes', data: dataUsuarios, borderColor: '#60a5fa', backgroundColor: '#60a5fa', tension: 0.1 },
                    { label: 'Juegos Agregados', data: dataJuegos, borderColor: '#f87171', backgroundColor: '#f87171', tension: 0.1 },
                    { label: 'Tickets Creados', data: dataTickets, borderColor: '#34d399', backgroundColor: '#34d399', tension: 0.1 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: textColor } }
                },
                scales: {
                    y: { ticks: { color: textColor, stepSize: 1 }, beginAtZero: true },
                    x: { ticks: { color: textColor } }
                }
            }
        });

        // Gráfica 2: Barras horizontales (Top Juegos)
        new Chart(document.getElementById('graficaTops'), {
            type: 'bar',
            data: {
                labels: topJuegosLabels,
                datasets: [{
                    label: 'Cantidad en Stock',
                    data: topJuegosData,
                    backgroundColor: '#a78bfa',
                    borderColor: textColor,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { ticks: { color: textColor, stepSize: 1 }, beginAtZero: true },
                    y: { ticks: { color: textColor } }
                }
            }
        });
    </script>
</x-layouts.admin>
