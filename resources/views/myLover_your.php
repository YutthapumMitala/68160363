```html
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile Form</title>

    <!-- ฟอนต์ไทย -->
    <link href="https://fonts.googleapis.com/css2?family=Charmonman:wght@400;700&family=Kanit:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Charmonman', cursive;
            font-weight: bold;
            padding: 30px;
            background: linear-gradient(
                135deg,
                #ffff00,
                #00ffff,
                #ff00ff,
                #ff6600
            );
            background-size: 400% 400%;
            animation: rainbow 8s infinite alternate;
        }

        @keyframes rainbow {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        .container {
            width: 450px;
            max-width: 100%;
            margin: 30px auto;
            padding: 25px;
            border: 6px dashed #00ff00;
            border-radius: 25px;
            background: #ff69b4;
            box-shadow: 10px 10px 0px #000000;
        }

        h2 {
            text-align: center;
            font-family: 'Charmonman', cursive;
            font-size: 42px;
            font-weight: 700;
            color: #00ff00;
            text-shadow: 3px 3px #0000ff,
                         -2px -2px #ffff00;
            background: #ff0000;
            border: 4px dotted yellow;
            border-radius: 20px;
            padding: 10px;
        }

        table {
            width: 100%;
        }

        td {
            padding: 7px;
            vertical-align: middle;
            color: #0000ff;
            font-size: 19px;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 8px;
            border: 3px solid #00ff00;
            border-radius: 10px;
            background: #ffff00;
            color: #ff0000;
            font-family: 'Kanit', sans-serif;
            font-weight: bold;
        }

        textarea {
            height: 75px;
        }

        input[type="radio"],
        input[type="checkbox"] {
            accent-color: #0000ff;
            transform: scale(1.3);
            cursor: pointer;
        }

        input[type="file"] {
            width: 100%;
            color: #0000ff;
        }

        label {
            color: #0000ff;
            font-size: 19px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        button {
            padding: 10px 25px;
            border: 4px solid black;
            border-radius: 15px;
            color: white;
            font-family: 'Kanit', sans-serif;
            font-weight: 900;
            font-size: 17px;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 4px 4px 0 black;
        }

        button:hover {
            transform: scale(1.15) rotate(-5deg);
        }

        button[type="reset"] {
            background: #0000ff;
        }

        button[type="submit"] {
            background: #ff0000;
        }

        .stars {
            position: fixed;
            top: 10px;
            right: 20px;
            font-size: 35px;
            color: #ffff00;
            animation: sparkle 1s infinite alternate;
            pointer-events: none;
            text-shadow: 2px 2px #ff0000;
        }

        @keyframes sparkle {
            from {
                opacity: 0.3;
                transform: rotate(0deg) scale(0.8);
            }
            to {
                opacity: 1;
                transform: rotate(30deg) scale(1.3);
            }
        }

        @media (max-width: 500px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
            }

            td {
                font-size: 16px;
            }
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
                <td><input type="text" name="firstname" required></td>
            </tr>

            <tr>
                <td>สกุล</td>
                <td><input type="text" name="lastname" required></td>
            </tr>

            <tr>
                <td>รหัสนิสิต</td>
                <td><input type="text" name="rahat" required></td>
            </tr>

            <tr>
                <td>วันเกิด</td>
                <td><input type="date" name="birthday"></td>
            </tr>

            <tr>
                <td>อายุ</td>
                <td><input type="number" name="age" min="1"></td>
            </tr>

            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" name="gender" value="ชาย">ชาย
                    <input type="radio" name="gender" value="หญิง">หญิง
                </td>
            </tr>

            <tr>
                <td>รูป</td>
                <td><input type="file" name="photo" accept="image/*"></td>
            </tr>

            <tr>
                <td>ที่อยู่</td>
                <td><textarea name="address"></textarea></td>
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
                <td>แนวเพลง</td>
                <td>
                    <input type="radio" name="music" value="เพื่อชีวิต">เพื่อชีวิต
                    <input type="radio" name="music" value="Tomorrowland">Tomorrowland
                    <input type="radio" name="music" value="อื่นๆ">อื่นๆ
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
