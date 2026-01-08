<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNilaiRequest;
use App\Models\Anggota;
use App\Models\Ekstrakurikuler;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class NilaiController extends Controller
{
    /**
     * Menampilkan daftar nilai per ekskul
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Ambil ekstrakurikuler yang dibina
        $ekstrakurikuler_ids = Ekstrakurikuler::where('pembina_id', $user->id)
            ->pluck('id');

        $query = Nilai::with(['siswa', 'ekstrakurikuler'])
            ->whereIn('ekstrakurikuler_id', $ekstrakurikuler_ids);

        // Filter berdasarkan ekskul
        if ($request->filled('ekstrakurikuler_id')) {
            $query->where('ekstrakurikuler_id', $request->ekstrakurikuler_id);
        }

        // Filter berdasarkan semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $nilai = $query->latest()->paginate(15);

        $ekstrakurikuler_list = Ekstrakurikuler::where('pembina_id', $user->id)
            ->where('is_active', true)
            ->pluck('nama', 'id');

        return view('pembina.nilai.index', compact('nilai', 'ekstrakurikuler_list'));
    }

    /**
     * Menampilkan form input nilai
     */
    public function create(Request $request)
    {
        $user = auth()->user();

        // Ambil ekskul yang dibina
        $ekstrakurikuler_list = Ekstrakurikuler::where('pembina_id', $user->id)
            ->where('is_active', true)
            ->pluck('nama', 'id');

        $ekstrakurikuler_id = $request->get('ekstrakurikuler_id');

        // Jika ada ekskul yang dipilih, ambil anggota aktif
        $anggota_list = collect();
        if ($ekstrakurikuler_id) {
            $anggota_list = Anggota::with('siswa')
                ->where('ekstrakurikuler_id', $ekstrakurikuler_id)
                ->where('status', 'active')
                ->get();
        }

        return view('pembina.nilai.create', compact('ekstrakurikuler_list', 'anggota_list', 'ekstrakurikuler_id'));
    }

    /**
     * Menyimpan nilai baru
     */
    public function store(StoreNilaiRequest $request)
    {
        $user = auth()->user();
        $data = $request->validated();

        // Pastikan ekskul adalah yang dibina oleh pembina
        $ekstrakurikuler = Ekstrakurikuler::findOrFail($data['ekstrakurikuler_id']);
        if ($ekstrakurikuler->pembina_id !== $user->id) {
            return back()->with('error', 'Anda tidak memiliki akses ke ekstrakurikuler ini.');
        }

        // Pastikan anggota adalah dari ekskul yang dipilih
        $anggota = Anggota::with('siswa')->findOrFail($data['anggota_id']);
        
        // Validasi: anggota harus dari ekskul yang dipilih dan aktif
        if ($anggota->ekstrakurikuler_id != $data['ekstrakurikuler_id']) {
            return back()->withInput()->with('error', 'Data anggota tidak valid. Pastikan siswa adalah anggota dari ekskul yang dipilih.');
        }
        
        if ($anggota->status !== 'active') {
            return back()->withInput()->with('error', 'Siswa tidak aktif di ekskul ini.');
        }
        
        // Set siswa_id dari anggota (tidak perlu dari form)
        $data['siswa_id'] = $anggota->siswa_id;

        // Cek apakah sudah ada nilai untuk semester ini
        $nilai_existing = Nilai::where('siswa_id', $data['siswa_id'])
            ->where('ekstrakurikuler_id', $data['ekstrakurikuler_id'])
            ->where('semester', $data['semester'])
            ->first();

        if ($nilai_existing) {
            return back()->with('error', 'Nilai untuk semester ini sudah ada. Gunakan edit untuk mengubah.');
        }

        $data['created_by'] = $user->id;

        try {
            Nilai::create($data);
            return redirect()->route('pembina.nilai.index')
                ->with('success', 'Nilai berhasil disimpan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan nilai: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form edit nilai
     */
    public function edit(Nilai $nilai)
    {
        $user = auth()->user();

        // Pastikan nilai adalah dari ekskul yang dibina
        if ($nilai->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $ekstrakurikuler_list = Ekstrakurikuler::where('pembina_id', $user->id)
            ->where('is_active', true)
            ->pluck('nama', 'id');

        $anggota_list = Anggota::with('siswa')
            ->where('ekstrakurikuler_id', $nilai->ekstrakurikuler_id)
            ->where('status', 'active')
            ->get()
            ->mapWithKeys(function ($anggota) {
                return [$anggota->id => $anggota->siswa->name . ' (' . $anggota->siswa->nomor_induk . ')'];
            });

        return view('pembina.nilai.edit', compact('nilai', 'ekstrakurikuler_list', 'anggota_list'));
    }

    /**
     * Update nilai
     */
    public function update(StoreNilaiRequest $request, Nilai $nilai)
    {
        $user = auth()->user();

        // Pastikan nilai adalah dari ekskul yang dibina
        if ($nilai->ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $data = $request->validated();
        $data['created_by'] = $user->id;

        $nilai->update($data);

        return redirect()->route('pembina.nilai.index')
            ->with('success', 'Nilai berhasil diupdate.');
    }

    /**
     * Cetak nilai per ekskul
     */
    public function cetak(Request $request)
    {
        $user = auth()->user();

        $ekstrakurikuler_id = $request->get('ekstrakurikuler_id');
        $semester = $request->get('semester');

        if (!$ekstrakurikuler_id || !$semester) {
            return redirect()->route('pembina.nilai.index')
                ->with('error', 'Pilih ekskul dan semester terlebih dahulu.');
        }

        $ekstrakurikuler = Ekstrakurikuler::findOrFail($ekstrakurikuler_id);

        // Pastikan ekskul adalah yang dibina
        if ($ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $nilai = Nilai::with(['siswa', 'ekstrakurikuler'])
            ->where('ekstrakurikuler_id', $ekstrakurikuler_id)
            ->where('semester', $semester)
            ->get()
            ->sortBy(function($item) {
                return $item->siswa->name ?? '';
            })
            ->values();

        return view('pembina.nilai.cetak', compact('nilai', 'ekstrakurikuler', 'semester'));
    }

    /**
     * Export nilai ke Excel
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();

        $ekstrakurikuler_id = $request->get('ekstrakurikuler_id');
        $semester = $request->get('semester');

        if (!$ekstrakurikuler_id || !$semester) {
            return redirect()->route('pembina.nilai.index')
                ->with('error', 'Pilih ekskul dan semester terlebih dahulu.');
        }

        $ekstrakurikuler = Ekstrakurikuler::findOrFail($ekstrakurikuler_id);

        // Pastikan ekskul adalah yang dibina
        if ($ekstrakurikuler->pembina_id !== $user->id) {
            abort(403);
        }

        $nilai = Nilai::with(['siswa', 'ekstrakurikuler'])
            ->where('ekstrakurikuler_id', $ekstrakurikuler_id)
            ->where('semester', $semester)
            ->get()
            ->sortBy(function($item) {
                return $item->siswa->name ?? '';
            })
            ->values();

        // Buat data Excel dengan format XML (SpreadsheetML) untuk styling yang lebih baik
        $filename = 'Nilai_' . str_replace(' ', '_', $ekstrakurikuler->nama) . '_' . str_replace([' ', '/'], '_', $semester) . '_' . date('YmdHis') . '.xls';
        
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Pragma' => 'public',
        ];

        // Helper function untuk escape XML
        $escapeXml = function($value) {
            return htmlspecialchars($value ?? '', ENT_XML1, 'UTF-8');
        };

        // Mulai Excel XML
        $output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $output .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $output .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $output .= ' xmlns:o="urn:schemas-microsoft-com:office:office"' . "\n";
        $output .= ' xmlns:x="urn:schemas-microsoft-com:office:excel"' . "\n";
        $output .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $output .= ' xmlns:html="http://www.w3.org/TR/REC-html40">' . "\n";
        
        // Styles
        $output .= '<Styles>' . "\n";
        $output .= '<Style ss:ID="Header">' . "\n";
        $output .= '<Font ss:Bold="1" ss:Size="11" ss:Color="#FFFFFF"/>' . "\n";
        $output .= '<Interior ss:Color="#4F81BD" ss:Pattern="Solid"/>' . "\n";
        $output .= '<Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/>' . "\n";
        $output .= '<Borders>' . "\n";
        $output .= '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#000000"/>' . "\n";
        $output .= '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#000000"/>' . "\n";
        $output .= '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#000000"/>' . "\n";
        $output .= '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#000000"/>' . "\n";
        $output .= '</Borders>' . "\n";
        $output .= '</Style>' . "\n";
        $output .= '<Style ss:ID="Cell">' . "\n";
        $output .= '<Alignment ss:Vertical="Center" ss:WrapText="1"/>' . "\n";
        $output .= '<Borders>' . "\n";
        $output .= '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>' . "\n";
        $output .= '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>' . "\n";
        $output .= '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>' . "\n";
        $output .= '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>' . "\n";
        $output .= '</Borders>' . "\n";
        $output .= '</Style>' . "\n";
        $output .= '<Style ss:ID="Center">' . "\n";
        $output .= '<Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/>' . "\n";
        $output .= '<Borders>' . "\n";
        $output .= '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>' . "\n";
        $output .= '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>' . "\n";
        $output .= '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>' . "\n";
        $output .= '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>' . "\n";
        $output .= '</Borders>' . "\n";
        $output .= '</Style>' . "\n";
        $output .= '</Styles>' . "\n";
        
        // Worksheet
        $output .= '<Worksheet ss:Name="Nilai ' . $escapeXml($ekstrakurikuler->nama) . '">' . "\n";
        $output .= '<Table>' . "\n";
        
        // Set column widths
        $output .= '<Column ss:Width="50"/>' . "\n"; // NO
        $output .= '<Column ss:Width="80"/>' . "\n"; // NIS
        $output .= '<Column ss:Width="150"/>' . "\n"; // NAMA SISWA
        $output .= '<Column ss:Width="70"/>' . "\n"; // NILAI
        $output .= '<Column ss:Width="60"/>' . "\n"; // HURUF
        $output .= '<Column ss:Width="200"/>' . "\n"; // CATATAN
        
        // Header row
        $output .= '<Row ss:Height="25">' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">NO</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">NIS</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">NAMA SISWA</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">NILAI</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">HURUF</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">CATATAN</Data></Cell>' . "\n";
        $output .= '</Row>' . "\n";
        
        // Data rows
        $no = 1;
        foreach ($nilai as $n) {
            $output .= '<Row>' . "\n";
            $output .= '<Cell ss:StyleID="Center"><Data ss:Type="Number">' . $no++ . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . $escapeXml($n->siswa->nomor_induk ?? '-') . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . $escapeXml($n->siswa->name ?? '-') . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Center"><Data ss:Type="Number">' . number_format($n->nilai, 2) . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Center"><Data ss:Type="String">' . $escapeXml($n->nilai_huruf) . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . $escapeXml($n->catatan ?? '-') . '</Data></Cell>' . "\n";
            $output .= '</Row>' . "\n";
        }
        
        $output .= '</Table>' . "\n";
        $output .= '</Worksheet>' . "\n";
        $output .= '</Workbook>';

        return Response::make($output, 200, $headers);
    }
}
