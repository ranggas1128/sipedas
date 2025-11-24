<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use TCPDF;

use Illuminate\Support\Facades\Auth;

class BarcodeController extends Controller
{
    public function showForm()
    {
        return view('generate_barcode');
    }

    public function generate(Request $request)
    {
        // Get the logged-in user
        $user = Auth::user();
        
        // Get the NPM of the logged-in user
        $npm = $user->npm;

        // Create a new TCPDF instance
        $pdf = new TCPDF();

        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Your Name');
        $pdf->SetTitle('Barcode Generation');
        $pdf->SetSubject('Generating Barcode from NPM');
        $pdf->SetKeywords('TCPDF, barcode, PHP');

        // Set font
        $pdf->SetFont('helvetica', '', 10);

        // Add a page
        $pdf->AddPage();

        // Set barcode content and parameters
        $barcode_content = $npm;
        $style = array(
            'border' => 0,
            'padding' => 0,
            'fgcolor' => array(0,0,0),
            'bgcolor' => false, // transparent background
            'module_width' => 1, // width of a single module in points
            'module_height' => 15 // height of a single module in points
        );

        // Calculate dimensions of the barcode
        $barcode_width = 150; // Adjust this value as needed
        $barcode_height = 30; // Adjust this value as needed

        // Calculate position to center barcode on the page
        $x = ($pdf->getPageWidth() - $barcode_width) / 2;
        $y = ($pdf->getPageHeight() - $barcode_height) / 2;

        // Add barcode
        $pdf->write1DBarcode($barcode_content, 'C39', $x, $y, $barcode_width, $barcode_height, 0.4, $style, 'N');

        // Set the filename for the downloaded PDF
        $filename = $npm . '.pdf';

        // Output the PDF with the specified filename for download
        $pdf->Output($filename, 'D');
    }
}
