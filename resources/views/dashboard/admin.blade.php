@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 gap-6">

    <!-- Total Mahasiswa -->
    <div class="bg-white shadow rounded-lg p-5">
        <h3 class="text-gray-500 font-semibold">Jumlah Mahasiswa</h3>
        <p id="totalMahasiswa" class="text-3xl font-bold mt-2">0</p>
    </div>

    <!-- Mahasiswa per Prodi -->
    <div class="bg-white shadow rounded-lg p-5">
        <h3 class="text-gray-500 font-semibold">Mahasiswa per Prodi</h3>
        <canvas id="prodiChart" style="height:300px;"></canvas>
    </div>

    <!-- Mahasiswa per Angkatan -->
    <div class="bg-white shadow rounded-lg p-5">
        <h3 class="text-gray-500 font-semibold">Mahasiswa per Angkatan</h3>
        <canvas id="angkatanChart" style="height:300px;"></canvas>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://js.pusher.com/8.0/pusher.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let prodiChart, angkatanChart;

function fetchDashboardData(){
    $.get('/dashboard-data', function(res){
        $('#totalMahasiswa').text(res.totalMahasiswa);

        // Update Prodi Chart
        if(prodiChart){
            prodiChart.data.labels = res.prodi.labels;
            prodiChart.data.datasets[0].data = res.prodi.values;
            prodiChart.update();
        }

        // Update Angkatan Chart
        if(angkatanChart){
            angkatanChart.data.labels = res.angkatan.labels;
            angkatanChart.data.datasets[0].data = res.angkatan.values;
            angkatanChart.update();
        }
    });
}

// Chart.js Init
prodiChart = new Chart(document.getElementById('prodiChart'), {
    type: 'bar',
    data: { labels: [], datasets: [{ label:'Mahasiswa', data:[], backgroundColor:'rgba(54,162,235,0.5)' }] },
    options: { responsive:true, scales:{ y:{ beginAtZero:true } } }
});

angkatanChart = new Chart(document.getElementById('angkatanChart'), {
    type: 'bar',
    data: { labels: [], datasets: [{ label:'Mahasiswa', data:[], backgroundColor:'rgba(255,159,64,0.5)' }] },
    options: { responsive:true, scales:{ y:{ beginAtZero:true } } }
});

// Initial fetch
fetchDashboardData();
setInterval(fetchDashboardData, 5000);

// Pusher Realtime
const pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
    cluster: 'mt1',
    forceTLS: true
});
const channel = pusher.subscribe('dashboard');
channel.bind('mahasiswa.created', function(data){
    fetchDashboardData();
    alert('Mahasiswa baru: '+data.mahasiswa.nama+' ('+data.mahasiswa.prodi.nama_prodi+')');
});
</script>
@endpush
