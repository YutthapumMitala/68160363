
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>My Profile Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        .container {
            width: 450px;
            margin: 30px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #77777730;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
        }

        td {
            padding: 5px;
            vertical-align: middle;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        textarea {
            width: 95%;
            padding: 5px;
            box-sizing: border-box;
        }

        textarea {
            height: 75px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        button {
            padding: 7px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .stars {
            position: fixed;
            top: 10px;
            right: 20px;
            font-size: 25px;
            color: white;
            animation: sparkle 2s infinite alternate;
            pointer-events: none;
        }

        @keyframes sparkle {
            from { opacity: 0.3; }
            to { opacity: 1; }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>My Profile</h2>

    <form id="profileForm">

        <table>
            <tr>
                <td>ชื่อ</td>
                <td>
                    <input type="text" name='firstnaem'
                    value="" required>
                </td>
            </tr>

            <tr>
                <td>สกุล</td>
                <td>
                    <input type="text" name='lastmane'
                    value="" required>
                </td>
            </tr>

            <tr>
                <td>รหัสนิสิต</td>
                <td>
                    <input type="text" name='rahat'
                    value="" require>
                </td>
            </tr>

            <tr>
                <td>วัน/เดือน/ปีเกิด</td>
                <td>
                    <input type="date" name="birthday">
                </td>
            </tr>

            <tr>
                <td>อายุ</td>
                <td>
                    <input type="number" name="age" min="1">
                </td>
            </tr>

            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" name="gender"
                    value="ชาย">ชาย

                    <input type="radio" name="gender"
                    value="หญิง">หญิง
                </td>
            </tr>

            <tr>
                <td>รูป</td>
                <td>
                    <input type="file" name="photo"
                    accept="image/*">
                </td>
            </tr>

            <tr>
                <td>ที่อยู่</td>
                <td>
                    <textarea name="address"></textarea>
                </td>
            </tr>

            <tr>
                <td>สีที่ชอบ</td>
                <td>
                    <select name="color">
                        <option value="สีแดง">สีแดง</option>
                        <option value="สีฟ้า">สีฟ้า</option>
                        <option value="สีชมพู">สีชมพู</option>
                        <option value="สีม่วง">สีม่วง</option>
                        <option value="สีดำ">สีดำ</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <input type="radio" name="music"
                    value="เพื่อใคร">เพื่อใคร

                    <input type="radio" name="music"
                    value="ทูโมลโลวแลน">ทูโมลโลวแลน

                    <input type="radio" name="music"
                    value="อื่นๆ">อื่นๆ
                </td>
            </tr>
        </table>

        <br>

        <label>
            <input type="checkbox" name="consent"
            value="ยินยอม" required>
            ยินยอมให้เก็บข้อมูล
        </label>

        <div class="buttons">
            <button type="reset">Reset</button>
            <button type="submit">Submit</button>
        </div>

    </form>

</div>
</body>
</html>
