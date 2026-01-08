<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class NilaiController extends Controller
{
    /**
     * Menampilkan daftar semua nilai
     */
    public function index(Request $request)
    {
        $query = Nilai::with(['siswa', 'ekstrakurikuler.pembina']);

        // Filter berdasarkan ekskul
        if ($request->filled('ekstrakurikuler_id')) {
            $query->where('ekstrakurikuler_id', $request->ekstrakurikuler_id);
        }

        // Filter berdasarkan semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        // Filter berdasarkan siswa
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        $nilai = $query->latest()->paginate(15);

        $ekstrakurikuler_list = Ekstrakurikuler::where('is_active', true)
            ->pluck('nama', 'id');

        return view('admin.nilai.index', compact('nilai', 'ekstrakurikuler_list'));
    }

    /**
     * Cetak nilai berdasarkan filter
     */
    public function cetak(Request $request)
    {
        $ekstrakurikuler_id = $request->get('ekstrakurikuler_id');
        $semester = $request->get('semester');
        $siswa_id = $request->get('siswa_id');

        $query = Nilai::with(['siswa', 'ekstrakurikuler.pembina']);

        if ($ekstrakurikuler_id) {
            $query->where('ekstrakurikuler_id', $ekstrakurikuler_id);
        }

        if ($semester) {
            $query->where('semester', $semester);
        }

        if ($siswa_id) {
            $query->where('siswa_id', $siswa_id);
        }

        $nilai = $query->get()
            ->sortBy(function($item) {
                return $item->ekstrakurikuler->nama ?? '';
            })
            ->sortBy(function($item) {
                return $item->siswa->name ?? '';
            })
            ->values();

        $ekstrakurikuler = $ekstrakurikuler_id ? Ekstrakurikuler::find($ekstrakurikuler_id) : null;
        $siswa = $siswa_id ? \App\Models\User::find($siswa_id) : null;

        return view('admin.nilai.cetak', compact('nilai', 'ekstrakurikuler', 'semester', 'siswa'));
    }

    /**
     * Export nilai ke Excel
     */
    public function exportExcel(Request $request)
    {
        $ekstrakurikuler_id = $request->get('ekstrakurikuler_id');
        $semester = $request->get('semester');
        $siswa_id = $request->get('siswa_id');

        $query = Nilai::with(['siswa', 'ekstrakurikuler.pembina']);

        if ($ekstrakurikuler_id) {
            $query->where('ekstrakurikuler_id', $ekstrakurikuler_id);
        }

        if ($semester) {
            $query->where('semester', $semester);
        }

        if ($siswa_id) {
            $query->where('siswa_id', $siswa_id);
        }

        $nilai = $query->get()
            ->sortBy(function($item) {
                return $item->ekstrakurikuler->nama ?? '';
            })
            ->sortBy(function($item) {
                return $item->siswa->name ?? '';
            })
            ->values();

        $ekstrakurikuler = $ekstrakurikuler_id ? Ekstrakurikuler::find($ekstrakurikuler_id) : null;
        $siswa = $siswa_id ? \App\Models\User::find($siswa_id) : null;

        // Buat nama file
        $filename_parts = ['Nilai'];
        if ($ekstrakurikuler) {
            $filename_parts[] = str_replace(' ', '_', $ekstrakurikuler->nama);
        }
        if ($siswa) {
            $filename_parts[] = str_replace(' ', '_', $siswa->name);
        }
        if ($semester) {
            $filename_parts[] = str_replace([' ', '/'], '_', $semester);
        }
        $filename_parts[] = date('YmdHis');
        $filename = implode('_', $filename_parts) . '.xls';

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
        $worksheet_name = 'Nilai';
        if ($ekstrakurikuler) {
            $worksheet_name = $escapeXml($ekstrakurikuler->nama);
        }
        $output .= '<Worksheet ss:Name="' . $escapeXml($worksheet_name) . '">' . "\n";
        $output .= '<Table>' . "\n";

        // Set column widths
        $output .= '<Column ss:Width="50"/>' . "\n"; // NO
        $output .= '<Column ss:Width="80"/>' . "\n"; // NIS
        $output .= '<Column ss:Width="150"/>' . "\n"; // NAMA SISWA
        $output .= '<Column ss:Width="150"/>' . "\n"; // EKSTRAKURIKULER
        $output .= '<Column ss:Width="180"/>' . "\n"; // PEMBINA
        $output .= '<Column ss:Width="70"/>' . "\n"; // NILAI
        $output .= '<Column ss:Width="60"/>' . "\n"; // HURUF
        $output .= '<Column ss:Width="120"/>' . "\n"; // SEMESTER
        $output .= '<Column ss:Width="200"/>' . "\n"; // CATATAN

        // Header row
        $output .= '<Row ss:Height="25">' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">NO</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">NIS</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">NAMA SISWA</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">EKSTRAKURIKULER</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">PEMBINA</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">NILAI</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">HURUF</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">SEMESTER</Data></Cell>' . "\n";
        $output .= '<Cell ss:StyleID="Header"><Data ss:Type="String">CATATAN</Data></Cell>' . "\n";
        $output .= '</Row>' . "\n";

        // Data rows
        $no = 1;
        foreach ($nilai as $n) {
            $output .= '<Row>' . "\n";
            $output .= '<Cell ss:StyleID="Center"><Data ss:Type="Number">' . $no++ . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . $escapeXml($n->siswa->nomor_induk ?? '-') . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . $escapeXml($n->siswa->name ?? '-') . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . $escapeXml($n->ekstrakurikuler->nama ?? '-') . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . $escapeXml($n->ekstrakurikuler->pembina->name ?? '-') . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Center"><Data ss:Type="Number">' . number_format($n->nilai, 2) . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Center"><Data ss:Type="String">' . $escapeXml($n->nilai_huruf) . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . $escapeXml($n->semester) . '</Data></Cell>' . "\n";
            $output .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . $escapeXml($n->catatan ?? '-') . '</Data></Cell>' . "\n";
            $output .= '</Row>' . "\n";
        }

        $output .= '</Table>' . "\n";
        $output .= '</Worksheet>' . "\n";
        $output .= '</Workbook>';

        return Response::make($output, 200, $headers);
    }
}

