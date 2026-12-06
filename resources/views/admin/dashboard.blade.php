@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
{{-- Kartu statistik --}}
<div class="row g-3 mb-4">
    @foreach([['Pengguna', $stats['users']], ['Destinasi', $stats['destinations']], ['Artikel', $stats['articles']], ['Foto Galeri', $stats['galleries']], ['Pesan Belum Dibaca', $stats['unread']]] as [$label, $num])
        <div class="col-6 col-lg">
            <div class="card card-jm h-100"><div class="card-body">
                <div class="stat-num">{{ $num }}</div>
                <small class="text-muted">{{ $label }}</small>
            </div></div>
        </div>
    @endforeach
</div>

{{-- Grafik --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6"><div class="card card-jm"><div class="card-body">
        <h6 class="text-jm">Pengguna per Angkatan</h6><canvas id="chartAngkatan" height="160"></canvas>
    </div></div></div>
    <div class="col-lg-6"><div class="card card-jm"><div class="card-body">
        <h6 class="text-jm">Artikel per Kategori</h6><canvas id="chartArtikel" height="160"></canvas>
    </div></div></div>
    <div class="col-lg-6"><div class="card card-jm"><div class="card-body">
        <h6 class="text-jm">Destinasi per Kategori</h6><canvas id="chartDestinasi" height="160"></canvas>
    </div></div></div>
    <div class="col-lg-6"><div class="card card-jm"><div class="card-body">
        <h6 class="text-jm">Foto Galeri (6 Bulan Terakhir)</h6><canvas id="chartGaleri" height="160"></canvas>
    </div></div></div>
</div>

{{-- Tabel laporan --}}
<div class="row g-4">
    <div class="col-lg-4"><div class="card card-jm h-100"><div class="card-body">
        <h6 class="text-jm">Pengguna Terbaru</h6>
        <table class="table table-sm mb-0">
            @forelse($latestUsers as $u)
                <tr><td>{{ $u->name }}<br><small class="text-muted">{{ $u->npm }}</small></td>
                    <td class="text-end small text-muted">{{ $u->created_at->format('d M Y') }}</td></tr>
            @empty
                <tr><td class="text-muted">Belum ada pengguna.</td></tr>
            @endforelse
        </table>
    </div></div></div>

    <div class="col-lg-4"><div class="card card-jm h-100"><div class="card-body">
        <h6 class="text-jm">Artikel Terpopuler</h6>
        <table class="table table-sm mb-0">
            @forelse($topArticles as $a)
                <tr><td>{{ Str::limit($a->title, 32) }}<br><small class="text-muted">{{ $a->user->name }}</small></td>
                    <td class="text-end small">{{ $a->views }}x</td></tr>
            @empty
                <tr><td class="text-muted">Belum ada artikel.</td></tr>
            @endforelse
        </table>
    </div></div></div>

    <div class="col-lg-4"><div class="card card-jm h-100"><div class="card-body">
        <h6 class="text-jm">Pesan Terbaru</h6>
        <table class="table table-sm mb-0">
            @forelse($latestMessages as $m)
                <tr><td>{{ Str::limit($m->subject, 28) }}<br><small class="text-muted">{{ $m->name }}</small></td>
                    <td class="text-end">@if(!$m->is_read)<span class="badge bg-warning text-dark">Baru</span>@endif</td></tr>
            @empty
                <tr><td class="text-muted">Belum ada pesan.</td></tr>
            @endforelse
        </table>
    </div></div></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const charts = @json($charts);
const palette = ['#2D6A4F', '#74C69D', '#F77F00', '#1B4332', '#95D5B2', '#FFB703'];

function makeChart(id, type, cfg) {
    new Chart(document.getElementById(id), {
        type: type,
        data: { labels: cfg.labels, datasets: [{ label: 'Jumlah', data: cfg.data, backgroundColor: palette, borderColor: '#2D6A4F', borderWidth: type === 'line' ? 2 : 0, tension: .3, fill: false }] },
        options: {
            plugins: { legend: { display: type === 'doughnut' } },
            scales: type === 'doughnut' ? {} : { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
}

makeChart('chartAngkatan', 'bar', charts.angkatan);
makeChart('chartArtikel', 'bar', charts.articles);
makeChart('chartDestinasi', 'doughnut', charts.destinations);
makeChart('chartGaleri', 'line', charts.galleries);
</script>
@endpush