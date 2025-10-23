<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\Models\ConvertedDocument;
use PhpOffice\PhpWord\Writer\PDF;

class DocumentConverterController extends Controller
{
    public function index()
    {
        return view('document_converter');
    }

    public function convert(Request $request)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx',
        ]);

        $file = $request->file('document');
        $extension = strtolower($file->getClientOriginalExtension());
        $originalName = $file->getClientOriginalName();

        $directory = public_path('converted_docs');
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        $convertedName = pathinfo($originalName, PATHINFO_FILENAME) . '_' . time();
        $savePath = null;
        $format = null;

        try {
            if (in_array($extension, ['doc', 'docx'])) {

                // ✅ NEW DIRECT CONVERSION LOGIC
                // This avoids creating temporary files in the 'storage' folder.
                $phpWord = \PhpOffice\PhpWord\IOFactory::load($file->getPathname());

                // Set the PDF Renderer to DomPDF
                \PhpOffice\PhpWord\Settings::setPdfRendererPath(base_path('vendor/dompdf/dompdf'));
                \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');

                $pdfWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'PDF');

                $convertedName .= '.pdf';
                $savePath = $directory . '/' . $convertedName;
                $pdfWriter->save($savePath); // Saves the final PDF directly to the 'public' subfolder

                $format = 'pdf';
            } elseif ($extension === 'pdf') {
                // PDF → Word (Safe text-only)
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($file->getPathname());
                $text = $pdf->getText();

                if (empty(trim($text))) {
                    return back()->with('error', 'Could not extract text from this PDF. It might be a scanned image.');
                }

                $phpWord = new \PhpOffice\PhpWord\PhpWord();
                $section = $phpWord->addSection();
                $lines = preg_split('/\\r\\n|\\n|\\r/', $text);
                foreach ($lines as $line) {
                    $section->addText(htmlspecialchars(trim($line)));
                }

                $convertedName .= '.docx';
                $savePath = $directory . '/' . $convertedName;
                $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
                $writer->save($savePath);

                $format = 'docx';
            } else {
                return back()->with('error', 'Unsupported file type.');
            }

            \App\Models\ConvertedDocument::create([
                'original_name'  => $originalName,
                'original_path'  => $file->store('original_docs'),
                'converted_name'  => $convertedName,
                'converted_path'  => 'converted_docs/' . $convertedName,
                'format'          => $format,
                'size'            => filesize($savePath) / 1024,
            ]);

            return redirect()
                ->route('doc.index')
                ->with('success', "✅ File converted successfully to $format!")
                ->with('download', asset('converted_docs/' . $convertedName));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Conversion failed: ' . $e->getMessage());
            return back()->with('error', 'An unexpected error occurred during conversion. Please check the log.');
        }
    }
}
