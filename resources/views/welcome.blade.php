<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="asset\mystyle.css">
    <meta charset="UFT-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doccument</title>
</head>
<body>
    <h1>Workshop #HTML-FORM</h1>
    <form>
        <table>
            <tr>
                <td>ชื่อ</td>
                <td><input type="text"></td>
            </tr>
            <tr>
                <td>สกุล</td>
                <td><input type="text"></td>
            </tr>
            <tr>
                <td>วัน/เดือน/ปีเกิด&nbsp;&nbsp;&nbsp;</td>
                <td><input type="date"></td>
            </tr>
            <tr>
                <td>อายุ</td>
                <td><input type="text"></td>
            </tr>
            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" id="html" name="fav_language" value="HTML">
                    <label for="html">ชาย</label><br>
                    <input type="radio" id="css" name="fav_language" value="CSS">
                    <label for="css">หญิง</label><br>
                </td>
            </tr>
            <tr>
                <td>รูป</td>
                <td><input type="file"></td>
            </tr>
            <tr>
                <td valign="middle">ที่อยู่</td>
                <td><textarea rows="5" cols="24"></textarea></td>
            </tr>
            <tr>
                <td>สีที่ชอบ</td>
                <td>
                    <select>
                        <option>สีแดง</option>
                        <option>สีน้ำเงิน</option>
                        <option>สีเขียว</option>
                        <option>สีเหลือง</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <label><input type="radio" name="music">เพื่อชีวิต</label>
                    <label><input type="radio" name="music">ลูกทุ่ง</label>
                    <label><input type="radio" name="music">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label><input type="checkbox"> ยินยอมให้เก็บข้อมูล</label>
                </td>
            </tr>
            <tr>
                <td>
                    <br><br>
                    <input type="reset" value="Reset">
                </td>
                <td align="right">
                    <br><br>
                    <input type="submit" value="Submit">
                </td>
            </tr>
        </table>
    </form>            

</body>
</html>