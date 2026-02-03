<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Domba;
use App\Models\RekamBobot;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama
     */
    public function index()
    {
        // Ambil semua data yang dibutuhkan
        $data = $this->getDashboardData();
        
        return view('dashboard', $data);
    }
    
    /**
     * Mengumpulkan semua data untuk dashboard
     */
    private function getDashboardData()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfYear = Carbon::now()->startOfYear();
        
        // ============ STATISTIK UTAMA ============
        $stats = [
            'total_domba' => Domba::count(),
            'total_rekam_bobot' => RekamBobot::count(),
            'domba_jantan' => Domba::where('jenis_kelamin', 'jantan')->count(),
            'domba_betina' => Domba::where('jenis_kelamin', 'betina')->count(),
            'domba_baru_bulan_ini' => Domba::where('created_at', '>=', $startOfMonth)->count(),
            'rekam_baru_bulan_ini' => RekamBobot::where('created_at', '>=', $startOfMonth)->count(),
            'rekam_hari_ini' => RekamBobot::whereDate('created_at', $today)->count(),
            'domba_tanpa_rekam' => Domba::whereDoesntHave('rekamBobots')->count(),
            'rata_rata_bobot' => $this->getAverageWeight(),
        ];
        
        // ============ DATA GRAFIK ============
        $chartData = $this->getChartData();
        
        // ============ DATA RANKING ============
        $rankingData = $this->getRankingData();
        
        // ============ DATA TERBARU ============
        $recentData = $this->getRecentData();
        
        // Gabungkan semua data
        return array_merge(
            ['stats' => $stats], 
            $chartData, 
            $rankingData, 
            $recentData
        );
    }
    
    /**
     * Menghitung rata-rata bobot semua domba
     */
    private function getAverageWeight()
    {
        // Ambil bobot terakhir setiap domba
        $dombas = Domba::with(['rekamBobots' => function($query) {
            $query->latest()->take(1);
        }])->get();
        
        $totalBobot = 0;
        $jumlahDombaDenganBobot = 0;
        
        foreach ($dombas as $domba) {
            if ($domba->bobot_terakhir > 0) {
                $totalBobot += $domba->bobot_terakhir;
                $jumlahDombaDenganBobot++;
            }
        }
        
        return $jumlahDombaDenganBobot > 0 ? 
               number_format($totalBobot / $jumlahDombaDenganBobot, 1) : 0;
    }
    
    /**
     * Data untuk chart
     */
    private function getChartData()
    {
        $bulanLabels = [];
        $dombaData = [];
        $rekamData = [];
        
        // Data 6 bulan terakhir
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $bulanLabels[] = $bulan->translatedFormat('M Y');
            
            // Hitung domba yang dibuat bulan ini
            $dombaCount = Domba::whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)
                ->count();
            $dombaData[] = $dombaCount;
            
            // Hitung rekam yang dibuat bulan ini
            $rekamCount = RekamBobot::whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)
                ->count();
            $rekamData[] = $rekamCount;
        }
        
        return [
            'bulan_labels' => $bulanLabels,
            'domba_data' => $dombaData,
            'rekam_data' => $rekamData,
        ];
    }
    
    /**
     * Data ranking
     */
    private function getRankingData()
    {
        // Domba dengan bobot tertinggi
        $domba_terberat = Domba::with(['rekamBobots' => function($query) {
            $query->latest()->take(1);
        }])
        ->get()
        ->filter(function($domba) {
            return $domba->bobot_terakhir > 0;
        })
        ->sortByDesc('bobot_terakhir')
        ->take(5);
        
        return [
            'domba_terberat' => $domba_terberat,
        ];
    }
    
    /**
     * Data terbaru
     */
    private function getRecentData()
    {
        // Pengukuran terbaru
        $pengukuran_terbaru = RekamBobot::with('domba')
            ->latest()
            ->take(5)
            ->get();
            
        // Domba tanpa pengukuran
        $domba_tanpa_rekam = Domba::whereDoesntHave('rekamBobots')
            ->latest()
            ->take(5)
            ->get();
            
        // Domba terbaru
        $domba_terbaru = Domba::with(['rekamBobots' => function($query) {
            $query->latest()->take(1);
        }])
        ->latest()
        ->take(5)
        ->get();
        
        return [
            'pengukuran_terbaru' => $pengukuran_terbaru,
            'domba_tanpa_rekam' => $domba_tanpa_rekam,
            'domba_terbaru' => $domba_terbaru,
        ];
    }
}