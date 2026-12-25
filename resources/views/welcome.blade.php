<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop #HTML-FORM</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    
    <link rel="stylesheet" href="asset\mystyle.css">
</head>
<body>
    <div class="form-card">
        <h1>Workshop #HTML-FORM</h1>
        <form>
            <table>
                <tr>
                    <td>ชื่อ</td>
                    <td><input type="text" placeholder="กรอกชื่อ"></td>
                </tr>
                <tr>
                    <td>สกุล</td>
                    <td><input type="text" placeholder="กรอกนามสกุล"></td>
                </tr>
                <tr>
                    <td>วัน/เดือน/ปีเกิด</td>
                    <td><input type="date"></td>
                </tr>
                <tr>
                    <td>อายุ</td>
                    <td><input type="text" placeholder="เช่น 20"></td>
                </tr>
                <tr>
                    <td>เพศ</td>
                    <td class="radio-group">
                        <label><input type="radio" id="male" name="gender" value="male"> ชาย</label>
                        <label><input type="radio" id="female" name="gender" value="female"> หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td>รูป</td>
                    <td><input type="file"></td>
                </tr>
                <tr>
                    <td style="vertical-align: top; padding-top: 12px;">ที่อยู่</td>
                    <td><textarea rows="4" placeholder="กรอกที่อยู่ปัจจุบัน"></textarea></td>
                </tr>
                <tr>
                    <td>สีที่ชอบ</td>
                    <td>
                        <select>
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
                        <label><input type="radio" name="music" value="puea-cheewit"> เพื่อชีวิต</label>
                        <label><input type="radio" name="music" value="lukthung"> ลูกทุ่ง</label>
                        <label><input type="radio" name="music" value="other"> อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <label class="checkbox-label">
                            <input type="checkbox"> ยินยอมให้เก็บข้อมูล
                        </label>
                    </td>
                </tr>
            </table>

            <div class="btn-group">
                <input type="reset" value="Reset">
                <input type="submit" value="Submit">
            </div>
        </form>
    </div>
</body>
</html>