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
      height:180mm;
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

    .header h2 {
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
      background-color: #f7d9d9;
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
    border-bottom: 2px dotted  #8B0000; 
    text-underline-offset: 3px; /* Adjust as needed */
    font-weight: bold;
    color:rgb(16, 37, 200);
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

    .contact-table a {
      text-decoration: none;
      color: #000;
    }
    .contact-table img {
      margin-top:10px;
    }
    .nowrap {
  white-space: nowrap;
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

    <table style="width:100%; margin-top:15px;">
      <tr>
        <td style="text-align:left;">
          <div style="margin-left:60px;">
            <img src="{{ $indialogoBase64 }}" alt="Left Logo" style="height:120px;">
          </div>
        </td>
        <td style="text-align:right;">
          <div style="margin-right:60px;">
            <img src="{{ $bgImageBase64 }}" alt="Right Logo" style="height:120px;">
          </div>
        </td>
      </tr>
    </table>

    <div class="header">
      <h1 style="font-size:32px;">GSB SEVA SAMITI</h1>
      <h2>Ghode Shaheed Baba Seva Samiti</h2>
      <h1>Ghurahupatti, Forest Office Road, Mirzapur (U.P.)</h1>
    </div>

    <div class="divider"></div>

    <div class="certificate-title">
      <span>CERTIFICATE</span>
    </div>

    <div class="date"><b>Date:</b> 01/06/2025</div>

    <div class="certificate-text">
      <p>
        This is to certify that 
        <span class="underline">&nbsp;{{ $info->name }}&nbsp;</span>, 
        <span class="relationship">S/o, D/o, W/o,</span> <span class="underline">&nbsp;{{ $info->father_name }}&nbsp;</span>, 
        participated in the <span class="underline">&nbsp;{{ $info->skill_type }}&nbsp;</span> 
        conducted by GSB Seva Samiti 
        from <span class="underline">&nbsp;{{ $info->start_course }}&nbsp;</span> <br> to  
        <span class="underline">&nbsp;{{ $info->end_course }}&nbsp;</span> and 
        successfully completed it. The committee wishes him a bright and successful future.
      </p>
    </div>

    <table style="width:100%; text-align:center; margin-top:14px;">
      <tr>
       
        <td>
          <img src="{{$president}}" alt="QR Code" style="height:35px; margin-top:25px;">
          <div style="margin-top:9px; font-weight:bold;">President Sensitive</div>
        </td>

         <td>
          <img src="{{ $base64Qr }}" alt="QR Code" style="height:70px;">
          <div style="margin-top:9px; font-weight:bold;">Scan to verify.</div>
        </td>

       <td style="height:170px; vertical-align: middle;">
  <img src="{{ $moharBase64 }}" alt="Stamp" style="height:170px; width:auto;">
  <div style="margin-top:-40px; font-weight:bold;">Secretary</div>
</td>
      </tr>
    </table>

    <table style="width:100%; font-size:14px; margin-top:14px; text-align:center;" class="contact-table">
      <tr>
        <td><img src="{{ $gmailBase64 }}" style="height:14px; vertical-align:middle;"> 
            <a href="mailto:gsbssmirzapur@gmail.com">gsbssmirzapur@gmail.com</a></td>

        <td><img src="{{ $facebookBase64 }}" style="height:14px; vertical-align:middle;"> 
            <a href="https://www.facebook.com/profile.php?id=100007469025039&mibextid=ZbWKwL">GSB Seva Samiti</a></td>

        <td><img src="{{ $instagramBase64 }}" style="height:14px; vertical-align:middle;"> 
            <a href="https://www.instagram.com/gsb_seva_samiti/profilecard/?igsh=dHU2aWpiMDRlN3py">gsb_seva_samiti</a></td>

        <td><img src="{{ $internetBase64 }}" style="height:14px; vertical-align:middle;"> 
            <a href="https://gsbsewa.samiti.com">https://gsbsevasamiti.com</a></td>
      </tr>
    </table>
  </div>
</body>
</html>
