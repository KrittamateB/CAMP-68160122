<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Workshop #HTML - FORM</title>
<link rel="stylesheet" href="css/mycss.css"/>
</head>
<body>

  <h1>Workshop #HTML - FORM</h1>
<style>
    h1 {
        color: blue;
        font-size: 30px;
    }
</style>
  <form action="" method="get">
    <table>
      <tr>
        <td>ชื่อ</td>
        <td><input type="text" name="firstname"></td>
      </tr>
      <tr>
        <td>สกุล</td>
        <td><input type="text" name="lastname"></td>
      </tr>
      <tr>
        <td>วัน/เดือน/ปีเกิด</td>
        <td><input type="date" name="birthdate"></td>
      </tr>
      <tr>
        <td>อายุ</td>
        <td><input type="text" name="age"></td>
      </tr>
      <tr>
        <td>เพศ</td>
        <td>
          <input type="radio" name="gender" value="male" id="male">
          <label for="male">ชาย</label>
          <input type="radio" name="gender" value="female" id="female">
          <label for="female">หญิง</label>
        </td>
      </tr>
      <tr>
        <td>รูป</td>
        <td><input type="file" name="photo"></td>
      </tr>
      <tr>
        <td>ที่อยู่</td>
        <td><textarea name="address" rows="4" cols="25"></textarea></td>
      </tr>
      <tr>
        <td>สีที่ชอบ</td>
        <td>
          <select name="color">
            <option value="red">สีแดง</option>
            <option value="blue">สีน้ำเงิน</option>
            <option value="green">สีเขียว</option>
            <option value="yellow">สีเหลือง</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>แนวเพลงที่ชอบ</td>
        <td>
          <input type="radio" name="music" value="life" id="life">
          <label for="life">เพื่อชีวิต</label>
          <input type="radio" name="music" value="country" id="country">
          <label for="country">ลูกทุ่ง</label>
          <input type="radio" name="music" value="other" id="other">
          <label for="other">อื่นๆ</label>
        </td>
      </tr>
      <tr>
        <td colspan="2">
          <br>
          <input type="checkbox" name="consent" id="consent">
          <label for="consent">ยินยอมให้เก็บข้อมูล</label>
        </td>
      </tr>
      <tr>
        <td>
          <br>
          <input type="reset" value="Reset">
        </td>
        <td align="center">
          <br>
          <input type="submit" value="Submit">
        </td>
      </tr>
    </table>
  </form>

</body>
</html>
