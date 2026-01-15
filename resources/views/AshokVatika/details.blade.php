<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Training Certificate</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
    }

  body {
      font-family: 'Times New Roman', Times, serif;
      background-color: #f5f5f5;
      padding: 20px;
      margin: 0;
    }

    .certificate-card {
      background-color: #fff;
      border: 1px solid #ccc;
      border-left: 8px solid #ec1d26;
      border-radius: 10px;
      padding: 20px;
      width: 100%;
      max-width: 600px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      position: relative;
      overflow: hidden;
    }

    .certificate-title {
      text-align: center;
      font-size: 6vw;
      font-weight: bold;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    .certificate-content {
      font-size: 4vw;
      line-height: 1.6;
    }

    .certificate-content span {
      font-weight: bold;
      color:blue;
    }

    .footer {
      margin-top: 30px;
      display: flex;
      flex-direction: column;
      font-size: 3.8vw;
      color: #555;
      position: relative;
      min-height: 130px; /* ensures stamp doesn't overlap content */
    }

    .footer .stamp-container {
      position: absolute;
      bottom: 0;
      right: 0;
      text-align: center;
      margin: 10px;
    }

    .stamp-container img {
      width: 35vw;
      max-width: 120px;
      height: auto;
    }

    .stamp-container .label {
      position: absolute;
      top: 95%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-weight: bold;
      font-size: 3.5vw;
      color: white;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
      background-color: rgba(2, 2, 2, 0.4);
      padding: 2px 6px;
      border-radius: 4px;
    }

    @media (min-width: 600px) {
      .certificate-title {
        font-size: 24px;
      }

      .certificate-content {
        font-size: 16px;
      }

      .footer {
        flex-direction: row;
        justify-content: space-between;
        font-size: 14px;
        align-items: flex-end;
      }

      .stamp-container .label {
        font-size: 15px;
      }
    }
  </style>
</head>

<body>

  <div class="certificate-card">
    <div class="certificate-title">Vocational Training Certificate</div>
    <div class="certificate-content">
      This is to certify that <span>{{ $details['name'] }}</span>,<br>
     S/o, D/o, W/o, &nbsp; <span>{{ $details['father_name'] }}</span>,<br>
      residing at <span>{{ $details['address'] }}</span>,<br>
      has successfully completed the vocational training in <span>{{ $details['skill_type'] }}</span><br>
      from <span>{{ $details['start_course'] }}</span> to <span>{{ $details['end_course'] }}</span> conducted by
      GSB Sewa Samiti.
    </div>

    <div class="footer">
      <div>
        Registration No: <span>{{ $details['reg_no'] ?? 'N/A' }}</span><br>
        Date: <span>{{ $details['current_date'] }}</span>
      </div>

      <div class="stamp-container">
        <img src="{{ asset('adminQR/mohar.png') }}" alt="Stamp">
        <div class="label">Secretary</div>
      </div>
    </div>
  </div>

</body>

</html>
