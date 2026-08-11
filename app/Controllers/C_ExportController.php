<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_EvenementModel;
use App\Models\M_PresenceModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class C_ExportController extends BaseController
{
    protected M_EvenementModel $evenementModel;
    protected M_PresenceModel $presenceModel;
    public function __construct()
    {
        $this->evenementModel = new M_EvenementModel();
        $this->presenceModel  = new M_PresenceModel();
    }

    public function pdf($id)
    {
        $evenement = $this->evenementModel->find($id);
        $presences = $this->presenceModel->getPresencesParEvenement($id);

        if (! $evenement) {
            return redirect()->to('/admin/evenements')->with('erreur', 'Événement introuvable.');
        }
        $html = view('exports/presences_pdf', [
            'evenement' => $evenement,
            'presences' => $presences,
        ]);
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $filename = 'presences_' . preg_replace('/[^a-zA-Z0-9]/', '_', $evenement['titre']) . '.pdf';
        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }
    public function excel($id)
    {
        $evenement = $this->evenementModel->find($id);
        $presences = $this->presenceModel->getPresencesParEvenement($id);
        if (! $evenement) {
            return redirect()->to('/admin/evenements')->with('erreur', 'Événement introuvable.');
        }
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Présences');

        $sheet->setCellValue('A1', 'Nom');
        $sheet->setCellValue('B1', 'Prénom');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', "Heure d'arrivée");
        $sheet->setCellValue('E1', 'Statut');
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);

        $row = 2;
        foreach ($presences as $p) {
            $sheet->setCellValue("A{$row}", $p['nom']);
            $sheet->setCellValue("B{$row}", $p['prenom']);
            $sheet->setCellValue("C{$row}", $p['email']);
            $sheet->setCellValue("D{$row}", $p['heure_arrivee']);
            $sheet->setCellValue("E{$row}", $p['statut']);
            $row++;
        }
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $filename = 'presences_' . preg_replace('/[^a-zA-Z0-9]/', '_', $evenement['titre']) . '.xlsx';
        $this->response->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return $this->response->setBody($content);
    }
}