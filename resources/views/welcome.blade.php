<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile ของฉัน</title>
    <style>
        
        body {
            background-color: #e3f2fd; 
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        
        .profile-card {
            background-color: #ffffff; 
            width: 350px;
            padding: 30px;
            border-radius: 15px; 
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15); 
            text-align: center; 
        }

        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover; 
            border-radius: 50%; 
            border: 4px solid #90caf9; 
            margin-bottom: 15px;
        }

        h1 {
            color: #1565c0; 
            font-size: 24px;
            margin-bottom: 5px;
        }

        hr {
            border: none;
            height: 1px;
            background-color: #bbdefb;
            margin: 15px 0;
        }

        .info {
            text-align: left; 
            color: #333333;
            font-size: 16px;
            line-height: 1.8;
            padding: 0 10px;
        }

        .info strong {
            color: #1976d2;
        }
    </style>
</head>
<body>

    <div class="profile-card">
        <img src="{{ asset('image/me.png') }}" alt="รูปโปรไฟล์ของฉัน" class="profile-img">

        <h1>แนะนำตัวเอง</h1>
        <hr>

        <div class="info">
            <p><strong>ชื่อ-นามสกุล:</strong> จิรายุ ถนอมมิตร</p>
            <p><strong>อายุ:</strong> 20 ปี</p>
            <p><strong>เพศ:</strong> ชาย</p>
            <p><strong>อาหารที่ชอบ:</strong> ข้าวกะเพราหมูกรอบ, ทาโกะยากิ</p>
            <p><strong>งานอดิเรก:</strong> เล่นเกม, ฟังเพลง, ดูหนัง</p>
        </div>
    </div>

</body>
</html>
