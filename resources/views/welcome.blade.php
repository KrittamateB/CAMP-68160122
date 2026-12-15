<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>แนะนำตัวของ โลมา</title>
  <!-- ฟอนต์ภาษาไทยน่ารักๆ จาก Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    /* 1. ตั้งค่าพื้นหลังและฟอนต์ทั้งหน้า (โทนสีฟ้าเข้ากับชื่อโลมา) */
    body {
      font-family: 'Prompt', sans-serif;
      background-color: #e0f2fe;
      color: #334155;
      margin: 0;
      padding: 30px 15px;
      display: flex;
      justify-content: center;
    }

    /* 2. กล่องการ์ดแนะนำตัวตรงกลาง */
    .card {
      background-color: #ffffff;
      max-width: 500px;
      width: 100%;
      border-radius: 24px;
      padding: 30px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      text-align: center;
    }

    /* 3. กรอบรูปโปรไฟล์วงกลม */
    .avatar {
      width: 120px;
      height: 120px;
      background-color: #bae6fd;
      border: 4px solid #0284c7;
      border-radius: 50%;
      margin: 0 auto 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 60px;
      overflow: hidden;
    }

    .avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    h1 {
      color: #0284c7;
      margin: 5px 0;
      font-size: 26px;
    }

    .subtitle {
      color: #64748b;
      margin-bottom: 20px;
      font-size: 16px;
    }

    /* 4. กล่องข้อมูลย่อย */
    .info-box {
      background-color: #f8fafc;
      border-radius: 16px;
      padding: 15px 20px;
      margin-bottom: 15px;
      text-align: left;
    }

    .info-box h2 {
      color: #0369a1;
      font-size: 18px;
      margin: 0 0 8px 0;
    }

    .info-box p {
      margin: 0;
      font-size: 15px;
      line-height: 1.6;
    }

    /* 5. ป้ายแท็กความชอบ */
    .tags {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 8px;
    }

    .tag {
      background-color: #bae6fd;
      color: #0369a1;
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 14px;
    }

    /* 6. ส่วนท้ายการ์ด */
    .footer {
      margin-top: 20px;
      font-size: 14px;
      color: #64748b;
    }
  </style>
</head>
<body>

  <div class="card">
    <!-- ส่วนรูปภาพ: เปลี่ยนอิโมจิ หรือลบเครื่องหมายคอมเมนต์บรรทัด <img> เพื่อใส่รูปตัวเอง -->
    <div class="avatar">
      🐬
      <!-- <img src="loma.jpg" alt="รูปของโลมา"> -->
    </div>

    <!-- ชื่อเล่นและชื่อจริง -->
    <h1>สวัสดีครับ! ผมชื่อ "โลมา"</h1>
    <div class="subtitle">เด็กชายกฤษตเมธ บุณยกาญจนกุล</div>

    <!-- ข้อมูลทั่วไป (แก้ไขรายละเอียดด้านล่างให้ตรงกับตัวเอง) -->
    <div class="info-box">
      <h2>🏫 ข้อมูลส่วนตัว</h2>
      <p>
        <strong>ชื่อเล่น:</strong> โลมา<br>
        <strong>อายุ:</strong> 11 ปี<br>
        <strong>ระดับชั้น:</strong> ประถมศึกษาปีที่ 5<br>
        <strong>โรงเรียน:</strong> โรงเรียนของเรา
      </p>
    </div>

    <!-- งานอดิเรกและสิ่งที่ชอบ -->
    <div class="info-box">
      <h2>🎨 สิ่งที่ชอบ & งานอดิเรก</h2>
      <div class="tags">
        <span class="tag">🐬 ชอบโลมาและทะเล</span>
        <span class="tag">⚽ เล่นกีฬา</span>
        <span class="tag">🎮 เล่นเกม</span>
        <span class="tag">💻 เขียนโค้ด</span>
      </div>
    </div>

    <!-- ความฝันในอนาคต -->
    <div class="info-box">
      <h2>🚀 ความฝันของฉัน</h2>
      <p>โตขึ้นอยากทำในสิ่งที่รัก และสร้างผลงานเจ๋งๆ ให้ทุกคนได้เห็นครับ!</p>
    </div>

    <!-- ช่องทางติดต่อ -->
    <div class="footer">
      📧 ติดต่อ: loma@example.com
    </div>
  </div>

</body>
</html>