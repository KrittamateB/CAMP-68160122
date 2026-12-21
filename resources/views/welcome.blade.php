<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Workshop #HTML - FORM</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap');

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Prompt', 'Segoe UI', Tahoma, sans-serif;
      background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
      color: #334155;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }

    h1 {
      color: #1e3a8a;
      font-size: 28px;
      font-weight: 600;
      margin-bottom: 24px;
      text-align: center;
    }

    form {
      background-color: #ffffff;
      padding: 32px 40px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.1);
      width: 100%;
      max-width: 560px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    td {
      padding: 8px 6px;
      vertical-align: middle;
      font-size: 15px;
    }

    tr td:first-child {
      font-weight: 500;
      color: #475569;
      width: 35%;
    }

    label {
      cursor: pointer;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"],
    select,
    textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1.5px solid #cbd5e1;
      border-radius: 8px;
      font-family: 'Prompt', 'Segoe UI', Tahoma, sans-serif;
      font-size: 14px;
      color: #1e293b;
      background-color: #f8fafc;
      transition: all 0.2s ease;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="date"]:focus,
    select:focus,
    textarea:focus {
      outline: none;
      border-color: #3b82f6;
      background-color: #ffffff;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    textarea {
      resize: vertical;
      min-height: 90px;
    }

    input[type="file"] {
      font-family: 'Prompt', 'Segoe UI', Tahoma, sans-serif;
      font-size: 13px;
      color: #64748b;
      width: 100%;
    }

    input[type="file"]::file-selector-button {
      font-family: 'Prompt', 'Segoe UI', Tahoma, sans-serif;
      background-color: #eff6ff;
      color: #2563eb;
      border: 1px solid #bfdbfe;
      padding: 6px 12px;
      border-radius: 6px;
      margin-right: 10px;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    input[type="file"]::file-selector-button:hover {
      background-color: #dbeafe;
    }

    .radio-group label {
      margin-right: 14px;
      font-weight: 400;
      color: #334155;
    }

    input[type="radio"],
    input[type="checkbox"] {
      accent-color: #2563eb;
      transform: scale(1.1);
      margin-right: 4px;
      cursor: pointer;
      vertical-align: middle;
    }

    .consent-row td {
      padding-top: 16px;
      font-weight: 400;
      color: #334155;
    }

    .btn-group {
      display: flex;
      gap: 12px;
      padding-top: 14px;
    }

    input[type="reset"],
    input[type="submit"] {
      flex: 1;
      font-family: 'Prompt', 'Segoe UI', Tahoma, sans-serif;
      font-size: 15px;
      font-weight: 500;
      padding: 10px 24px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    input[type="submit"] {
      background-color: #2563eb;
      color: #ffffff;
    }

    input[type="submit"]:hover {
      background-color: #1d4ed8;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    input[type="reset"] {
      background-color: #f1f5f9;
      color: #475569;
      border: 1px solid #cbd5e1;
    }

    input[type="reset"]:hover {
      background-color: #e2e8f0;
      color: #1e293b;
    }

    @media (max-width: 480px) {
      form {
        padding: 24px 20px;
      }

      tr td:first-child {
        width: 38%;
      }
    }
  </style>
</head>
<body>

  <h1>Workshop #HTML - FORM</h1>

  <form action="" method="get">
    <table>
      <tr>
        <td><label for="firstname">ชื่อ</label></td>
        <td><input type="text" id="firstname" name="firstname" placeholder="กรอกชื่อจริง"></td>
      </tr>
      <tr>
        <td><label for="lastname">สกุล</label></td>
        <td><input type="text" id="lastname" name="lastname" placeholder="กรอกนามสกุล"></td>
      </tr>
      <tr>
        <td><label for="birthdate">วัน/เดือน/ปีเกิด</label></td>
        <td><input type="date" id="birthdate" name="birthdate"></td>
      </tr>
      <tr>
        <td><label for="age">อายุ</label></td>
        <td><input type="number" id="age" name="age" min="1" max="120" placeholder="เช่น 20"></td>
      </tr>
      <tr>
        <td>เพศ</td>
        <td class="radio-group">
          <input type="radio" name="gender" value="male" id="male">
          <label for="male">ชาย</label>
          <input type="radio" name="gender" value="female" id="female">
          <label for="female">หญิง</label>
        </td>
      </tr>
      <tr>
        <td><label for="photo">รูป</label></td>
        <td><input type="file" id="photo" name="photo" accept="image/*"></td>
      </tr>
      <tr>
        <td><label for="address">ที่อยู่</label></td>
        <td><textarea id="address" name="address" rows="4" placeholder="กรอกที่อยู่ปัจจุบัน"></textarea></td>
      </tr>
      <tr>
        <td><label for="color">สีที่ชอบ</label></td>
        <td>
          <select id="color" name="color">
            <option value="red">สีแดง</option>
            <option value="blue">สีน้ำเงิน</option>
            <option value="green">สีเขียว</option>
            <option value="yellow">สีเหลือง</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>แนวเพลงที่ชอบ</td>
        <td class="radio-group">
          <input type="radio" name="music" value="life" id="life">
          <label for="life">เพื่อชีวิต</label>
          <input type="radio" name="music" value="country" id="country">
          <label for="country">ลูกทุ่ง</label>
          <input type="radio" name="music" value="other" id="other">
          <label for="other">อื่นๆ</label>
        </td>
      </tr>
      <tr class="consent-row">
        <td colspan="2">
          <input type="checkbox" name="consent" id="consent">
          <label for="consent">ยินยอมให้เก็บข้อมูล</label>
        </td>
      </tr>
      <tr>
        <td colspan="2">
          <div class="btn-group">
            <input type="reset" value="Reset">
            <input type="submit" value="Submit">
          </div>
        </td>
      </tr>
    </table>
  </form>

</body>
</html>
