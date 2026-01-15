<?php

namespace App\Http\Controllers;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PdfController extends Controller{
    // Certificate Download
    public function downloadPDF()
    {
        $data = [
            'name' => 'Sunil Kumar',
            'father_name' => 'Rakesh Kumar',
            'training_location' => 'Balughat, Mirzapur',
            'start_date' => '01/06/2025',
            'end_date' => '04/06/2025',
            'current_date' => now()->format('d/m/Y')
        ];
        $pdf = Pdf::loadView('certificate', $data)
                  ->setPaper('a4', 'portrait')
                  ->setOption('isHtml5ParserEnabled', true)
                  ->setOption('isRemoteEnabled', true)
                  ->setOption('defaultFont', 'dejavu sans');

        return $pdf->stream('certificate.pdf');
        // For direct download:
        // return $pdf->download('certificate.pdf');
    }

    // Report Download
  public function downloadReport($id){
    $data = DB::table('skill_applications')->where('id', $id)->first();
    if($data == null){
    return back()->with('error', 'user not found');
    }

    $regstration_no = $data->reg_no;
    $info = (object) [
        'start_course'  => Carbon::parse($data->start_course)->format('d-m-Y'),
        'end_course'    => Carbon::parse($data->end_course)->format('d-m-Y'),
        'current_date'  => Carbon::now()->format('d-m-Y'),
        'name'          => $data->name,
        'father_name'   => $data->father_name,
        'address'       => $data->address,
        'skill_type'    => $data->skill_type,
    ];
   // dd($info);
    $svgQr = QrCode::size(150)->generate('https://gsbsevasamiti.com/details/'.$regstration_no);
    $base64Qr = 'data:image/svg+xml;base64,' . base64_encode($svgQr);

    // ... your existing image base64 code
    $president = public_path('adminQR/president.png');
    $mohar = public_path('adminQR/mohar.png');
    $bgImage = public_path('adminQR/icon.png');
    $indialogo = public_path('adminQR/iconright.png');
    $background = public_path('adminQR/abc.jpg');

    $president = 'data:image/jpg;base64,' . base64_encode(file_get_contents($president));
    $moharBase64 = 'data:image/jpg;base64,' . base64_encode(file_get_contents($mohar));
    $bgImageBase64 = 'data:image/jpg;base64,' . base64_encode(file_get_contents($bgImage));
    $indialogoBase64 = 'data:image/jpg;base64,' . base64_encode(file_get_contents($indialogo));
    $backgroundBase64 = 'data:image/jpg;base64,' . base64_encode(file_get_contents($background));

    $instagram = public_path('adminQR/instagram.png');
    $gmail = public_path('adminQR/gmail.png');
    $internet = public_path('adminQR/internet.png');
    $facebook = public_path('adminQR/facebook.png');

    $instagramBase64 = 'data:image/jpg;base64,' . base64_encode(file_get_contents($instagram));
    $gmailBase64 = 'data:image/jpg;base64,' . base64_encode(file_get_contents($gmail));
    $internetBase64 = 'data:image/jpg;base64,' . base64_encode(file_get_contents($internet));
    $facebookBase64 = 'data:image/jpg;base64,' . base64_encode(file_get_contents($facebook));

    $pdf = Pdf::loadView('pdf_template', compact(
       'bgImageBase64', 'indialogoBase64',
        'instagramBase64', 'gmailBase64', 'internetBase64', 'facebookBase64',
        'backgroundBase64', 'moharBase64', 'president', 'base64Qr','info'
    ))
    ->setPaper('a4', 'landscape')
    ->setOption('isHtml5ParserEnabled', true)
    ->setOption('isRemoteEnabled', true);
    $filename = Str::slug($data->name) . '-Certificate.pdf';
    return $pdf->download($filename);
}
}