<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Page;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\Response;

class ExportController extends Controller
{
    /**
     * Export a single page's content sections as a branded PDF (via dompdf).
     */
    public function pagePdf(Page $page)
    {
        $page->load(['activeSections' => fn ($q) => $q->with('activeItems')]);

        $html = view('pdf.page', [
            'page' => $page,
            'sections' => $page->activeSections,
        ])->render();

        return $this->streamPdf($html, Str::slug($page->title).'-descodes-uganda.pdf');
    }

    /**
     * Export the entire published site (all menu pages, in order) as one
     * combined "Company Profile" PDF — a digital rebuild of the original
     * Word/PowerPoint company profile.
     */
    public function companyProfilePdf()
    {
        $pages = Page::published()->inMenu()->get();
        $pages->load(['activeSections' => fn ($q) => $q->with('activeItems')]);

        $html = view('pdf.company-profile', compact('pages'))->render();

        return $this->streamPdf($html, 'descodes-uganda-company-profile.pdf');
    }

    protected function streamPdf(string $html, string $filename): Response
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return new Response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /**
     * Export all contact messages to an .xlsx spreadsheet (via PhpSpreadsheet / "PHP Office").
     */
    public function messagesExcel()
    {
        $messages = ContactMessage::orderByDesc('created_at')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Contact Messages');

        $headers = ['#', 'Name', 'Email', 'Subject', 'Message', 'Read?', 'Submitted At'];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        $sheet->getStyle('A1:G1')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('0F2A44');
        $sheet->getStyle('A1:G1')->getFont()->getColor()->setRGB('FFFFFF');

        $row = 2;
        foreach ($messages as $i => $m) {
            $sheet->fromArray([
                $i + 1,
                $m->name,
                $m->email,
                $m->subject,
                $m->message,
                $m->is_read ? 'Yes' : 'No',
                $m->created_at->format('Y-m-d H:i'),
            ], null, "A{$row}");
            $row++;
        }

        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'contact-messages-'.now()->format('Y-m-d').'.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
