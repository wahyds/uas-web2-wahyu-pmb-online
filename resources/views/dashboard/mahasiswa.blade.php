<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard Mahasiswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Card: Charts -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <h3 class="font-semibold mb-2">Jumlah Mahasiswa per Prodi</h3>
                    <canvas id="chartProdi"></canvas>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <h3 class="font-semibold mb-2">Jumlah Mahasiswa per Gender</h3>
                    <canvas id="chartGender"></canvas>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <h3 class="font-semibold mb-2">Jumlah Mahasiswa per Angkatan</h3>
                    <canvas id="chartAngkatan"></canvas>
                </div>

            </div>

        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.12.0/echo.iife.js"></script>

    <script>
        // 1️⃣ Data awal dari backend
        let dataProdi = @json($chartProdi);
        let dataGender = @json($chartGender);
        let dataAngkatan = @json($chartAngkatan);

        const ctxProdi = document.getElementById('chartProdi').getContext('2d');
        const chartProdi = new Chart(ctxProdi, {
            type: 'bar',
            data: {
                labels: Object.keys(dataProdi),
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: Object.values(dataProdi),
                    backgroundColor: 'rgba(54, 162, 235, 0.6)'
                }]
            },
            options: { responsive:true, plugins:{legend:{display:false}} }
        });

        const ctxGender = document.getElementById('chartGender').getContext('2d');
        const chartGender = new Chart(ctxGender, {
            type: 'pie',
            data: {
                labels: Object.keys(dataGender),
                datasets: [{
                    data: Object.values(dataGender),
                    backgroundColor: ['#36A2EB','#FF6384','#FFCE56']
                }]
            }
        });

        const ctxAngkatan = document.getElementById('chartAngkatan').getContext('2d');
        const chartAngkatan = new Chart(ctxAngkatan, {
            type: 'line',
            data: {
                labels: Object.keys(dataAngkatan),
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: Object.values(dataAngkatan),
                    borderColor: 'rgba(75,192,192,1)',
                    backgroundColor: 'rgba(75,192,192,0.2)',
                    fill:true,
                    tension:0.3
                }]
            }
        });

        // 2️⃣ Setup Pusher & Laravel Echo
        Pusher.logToConsole = false;
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env("PUSHER_APP_KEY") }}',
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
            forceTLS: true
        });

        Echo.channel('mahasiswa-channel')
            .listen('MahasiswaCreated', (e) => {
                alert('Mahasiswa baru ditambahkan: ' + e.mahasiswa.nama);

                // Update chart realtime
                updateChart(chartProdi, e.mahasiswa.prodi_nama);
                updateChart(chartGender, e.mahasiswa.gender);
                updateChart(chartAngkatan, e.mahasiswa.angkatan);
            });

        function updateChart(chart, label){
            let index = chart.data.labels.indexOf(label);
            if(index === -1){
                chart.data.labels.push(label);
                chart.data.datasets[0].data.push(1);
            } else {
                chart.data.datasets[0].data[index]++;
            }
            chart.update();
        }
    </script>
</x-app-layout>
