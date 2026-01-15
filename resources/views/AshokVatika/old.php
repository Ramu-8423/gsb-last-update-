<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <title>Certificate</title>
  <style>
    @page {
      margin: 0;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Times New Roman', serif;
      background-color: white;
      color: black;
    }

    .certificate {
      width: 280mm;
      height:160mm;
      margin: 0 auto;
      padding:10px;
      margin-top:20px;
      border:2px solid red;
      box-sizing: border-box;
      position: relative;
    }

  

    .header {
      text-align: center;
      font-size: 18px;
      font-weight: bold;
      margin-top:-40px;
      color: #000;
    }
    .header h2{
      color: #8B0000;
    }

    .header h1 {
      font-size: 22px;
      margin-bottom: 5px;
      color: #8B0000;
    }

    .divider {
      border-top: 2px solid #8B0000;
      margin: 15px 0;
    }

    .certificate-title {
  text-align: center;
  font-size: 20px;
  font-weight: bold;
  margin: 20px 0;
  color: #000;
}

.certificate-title span {
  display: inline-block;
  background-color: #f7d9d9; /* aap apna desired color yahan set kar sakte ho */
  padding: 2px 10px;
  border-radius: 4px;
}

    .certificate-text {
      font-size: 16px;
      line-height: 1.6;
      margin-bottom: 20px;
      color: #000;
    }

    .bold {
      font-weight: bold;
    }

    .underline {
      text-decoration: underline;
      display: inline-block;
      min-width: 80px;
      border-bottom: 1px solid #000;
      margin-bottom: -3px;
    }

    .footer {
      margin-top: 40px;
    }

    .president {
      text-align: left;
      margin-top: 50px;
      font-weight: bold;
    }

    .signature {
      position: absolute;
      right: 20mm;
      bottom: 40mm;
      text-align: right;
      font-weight: bold;
    }

    .date {
      margin-bottom: 15px;
    }

    .logo-row {
      display: flex;
      justify-content: space-between;
      margin: 15px 0;
    }

    .logo {
      height: 80px;
      width: auto;
    }

    .contact-info {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
    }

    .registration-bottom {
      text-align: center;
      margin: 15px 0;
      font-weight: bold;
    }
  
  </style>
</head>
<body>
 
  <div class="certificate" style="background-image: url('{{ $backgroundBase64 }}');">
    <table style="width:100%; font-size:14px; margin-bottom:10px;">
  <tr>
      <td style="text-align:left;" class="text-black"><b>NITI Aayog:</b> UP/2023/0337713</td>
    <td style="text-align:right;" class="text-black"><b>Registration No:</b> MIR/04265/2019-2020</td>
  
  </tr>
</table>

    <!-- Logo Placeholders - Replace with your actual images -->
  <!-- Logo Row in One Line, Left & Right Aligned -->
<table style="width:100%; margin-top:15px;">
  <tr>
    <td style="text-align:left;">
      <div style="margin-left:60px;">
        <img src="{{ $indialogoBase64 }}" alt="Left Logo" style="height:100px;">
      </div>
    </td>
    <td style="text-align:right;">
      <div style="margin-right:60px;">
        <img src="{{ $bgImageBase64 }}" alt="Right Logo" style="height:100px;">
      </div>
    </td>
  </tr>
</table>

    <div class="header">
      <h1>GSB SEWA SAMITI</h1>
      <h1>Ghode Shaheed Baba Sewa Samiti</h1>
      <h2>Dhurhupatti, Forest Office Road, Mirzapur (U.P.)</h2>
    </div>

    <div class="divider"></div>

    <div class="certificate-title">
  <span>CERTIFICATE</span>
</div>


    <div class="date"><b>Date:</b> 01/06/2025</div>

    <div class="certificate-text">
      <p>This is to certify that <span class="bold">Sunil Kumar <span class="underline"></span></span>, s/o <span class="bold">Rakesh Kumar <span class="underline"></span></span>, has successfully completed the vocational training program conducted by GSB Sewa Samiti at <span class="bold">Balughat, Mirzapur <span class="underline"></span></span> from <span class="bold">01/06/2025 <span class="underline"></span></span> to <span class="bold">04/06/2025 <span class="underline"></span></span>.</p>

      <p>He has been found eligible. The Samiti wishes him a bright and successful future.</p>
    </div>

   
<table style="width:100%; text-align:center; margin-top:20px;">
  <tr>
    <td>
      <img src="{{ $signatureBase64 }}" alt="Signature" style="height:70px;">
      <div style="margin-top:5px; font-weight:bold;">President Sensitive</div>
    </td>

    <td>
      <img src="{{ $base64Qr }}" alt="QR Code" style="height:60px;">
      <div style="margin-top:5px; font-size:15px;">Scan to verify.</div>
    </td>

    <td>
      <img src="{{ $moharBase64 }}" alt="Stamp" style="height:70px;">
      <div style="margin-top:5px; font-weight:bold;">Secretary/Coordinator</div>
    </td>

    
  </tr>
</table>







   <style>
  .contact-table a {
    text-decoration: none;
    color: #000;
  }
  .contact-table img{
   margin-top:10px;
  }
</style>

<table style="width:100%; font-size:14px; margin-top:20px; text-align:center;" class="contact-table">
  <tr>
    <td><img src="{{ $gmailBase64 }}" style="height:14px; vertical-align:middle;"> 
        <a href="mailto:gsbssmirzapur@gmail.com" style="text-decoration:none; color:#000;">gsbssmirzapur@gmail.com</a></td>

    <td><img src="{{ $facebookBase64 }}" style="height:14px; vertical-align:middle;"> 
        <a href="https://www.facebook.com/profile.php?id=100007469025039&mibextid=ZbWKwL" style="text-decoration:none; color:#000;">GSB Seva Samiti</a></td>

    <td><img src="{{ $instagramBase64 }}" style="height:14px; vertical-align:middle;"> 
        <a href="https://www.instagram.com/gsb_seva_samiti/profilecard/?igsh=dHU2aWpiMDRlN3py" style="text-decoration:none; color:#000;">gsb_seva_samiti</a></td>

    <td><img src="{{ $internetBase64 }}" style="height:14px; vertical-align:middle;"> 
        <a href="https://gsbsewa.samiti.com" style="text-decoration:none; color:#000;">https://gsbsevasamiti.com/</a></td>
  </tr>
</table>
  </div>
</body>
</html>