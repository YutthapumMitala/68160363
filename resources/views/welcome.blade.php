<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            margin: 0;
            padding: 30px;
        }

        .profile {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #00000015;
        }

        h1 {
            text-align: center;
            color: #345b91;
        }

        h3 {
            color: #345b91;
            margin-top: 25px;
        }

        .info {
            line-height: 2;
        }

        label {
            display: block;
            margin: 10px 0;
            cursor: pointer;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #345b91;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover {
            background: #24436e;
        }

        #result {
            margin-top: 20px;
            padding: 15px;
            background: #eef3fa;
            border-radius: 8px;
            display: none;
        }
    </style>
</head>

<body>

<div class="profile">

    <h1>My Profile</h1>

    <hr>

    <div class="info">
        <p><b>ชื่อ:</b> นายยุทธภูมิ มิทะลา</p>
        <p><b>รหัสนิสิต:</b> 68160363</p>
        <p><b>สาขา:</b> Software Engineering (SE)</p>
    </div>

    <hr>

    <h3>เพศ (Radio Button)</h3>

    <label>
        <input type="radio" name="gender" value="ชาย">
        ชาย
    </label>

    <label>
        <input type="radio" name="gender" value="หญิง">
        หญิง
    </label>

    <label>
        <input type="radio" name="gender" value="ไม่ระบุ">
        ไม่ระบุ
    </label>

    <h3>งานอดิเรก (Check Box)</h3>

    <label>
        <input type="checkbox" name="hobby" value="เล่นเกม">
        เล่นเกม
    </label>

    <label>
        <input type="checkbox" name="hobby" value="ฟังเพลง">
        ฟังเพลง
    </label>

    <label>
        <input type="checkbox" name="hobby" value="ออกแบบกราฟิก">
        ออกแบบกราฟิก
    </label>

    <label>
        <input type="checkbox" name="hobby" value="เขียนโปรแกรม">
        เขียนโปรแกรม
    </label>

    <button onclick="showProfile()">
        แสดงข้อมูล
    </button>

    <div id="result"></div>

</div>

<script>
    function showProfile() {

        // รับค่า Radio Button
        let gender = document.querySelector(
            'input[name="gender"]:checked'
        );

        // รับค่า Check Box
        let hobbies = document.querySelectorAll(
            'input[name="hobby"]:checked'
        );

        let hobbyList = [];

        hobbies.forEach(function(item) {
            hobbyList.push(item.value);
        });

        let result = document.getElementById("result");

        result.style.display = "block";

        result.innerHTML = `
            <h3>ข้อมูลที่เลือก</h3>
            <p>เพศ: ${gender ? gender.value : "ไม่ได้เลือก"}</p>
            <p>งานอดิเรก: ${
                hobbyList.length > 0
                ? hobbyList.join(", ")
                : "ไม่ได้เลือก"
            }</p>
        `;
    }
</script>

</body>
</html>
