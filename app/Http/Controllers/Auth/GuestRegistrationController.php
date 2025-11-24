<?php
namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use TCPDF;
use App\Models\User;
use App\Http\Controllers\Controller; 
use App\Models\Kendaraan;

class GuestRegistrationController extends Controller
{
    public function showForm()
    {
        return view('auth.register_guest');
    }

    public function register(Request $request)
    {
        // Retrieve data from the form
        $token = $request->input('token');
        $nopol = $request->input('nopol');
        $jenis = $request->input('jenis');

        // Check if the provided nopol already exists
        $existingUser = User::where('nopol', $nopol)->first();

        if ($existingUser) {
            $existingKend = Kendaraan::where('nopol', $nopol)->first();
            
            if ($existingKend && $existingKend->kepemilikan > 999999) {
                return redirect()->back()->withErrors(['nopol' => 'Nopol sudah terdaftar milik mahasiswa']);
            } else {
                // Update existing user
                $existingUser->npm = $token;
                $existingUser->save();

                if ($existingKend) {
                    $existingKend->kepemilikan = $token;
                    $existingKend->save();
                }
            }
        } else {
            // Create a new user and kendaraan if nopol doesn't exist
            $user = new User();
            $user->npm = $token;
            $user->nopol = $nopol;
            $user->nama = 'Tamu/Umum';
            $user->jurusan = '-';
            $user->password = '-';
            $user->status = 'guest';
            $user->foto = '';
            $user->save();
            $kendaraan = new Kendaraan();
            $kendaraan->nopol = $nopol;
            $kendaraan->jenis = $jenis;
            $kendaraan->status = 'tidak sedang dipinjam';
            $kendaraan->kepemilikan = $token;
            $kendaraan->stts = 'Checked-Out';
            $kendaraan->save();
        }

        // Generate barcode
        $this->generateBarcode($token);
        return redirect('/login');
    }

    private function generateBarcode($token)
    {
        // Create a new TCPDF instance
        $pdf = new TCPDF();

        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Your Name');
        $pdf->SetTitle('Barcode for Guest Registration');
        $pdf->SetSubject('Generating Barcode from Random Number');
        $pdf->SetKeywords('TCPDF, barcode, PHP');

        // Set font
        $pdf->SetFont('helvetica', '', 10);

        // Add a page
        $pdf->AddPage();

        // Set barcode content and parameters
        $barcode_content = $token;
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
        $filename = $token . '.pdf';

        // Output the PDF with the specified filename for download
        $pdf->Output($filename, 'D');
    }
}
