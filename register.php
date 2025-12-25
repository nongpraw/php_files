<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบลงทะเบียนอบรม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; padding-top: 50px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 900px; }
        .card { border: none; box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 10px; }
        .table-container { background: white; padding: 20px; border-radius: 10px; margin-top: 30px; }
    </style>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <h2 class="text-center mb-4 text-primary">ฟอร์มลงทะเบียนอบรม</h2>
        
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">ชื่อ-นามสกุล:</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="col-md-12">
                <label class="form-label">หัวข้ออบรม:</label>
                <select name="course" class="form-select">
                    <option value="AI สำหรับงานสำนักงาน">AI สำหรับงานสำนักงาน</option>
                    <option value="Excel สำหรับการทำงาน">Excel สำหรับการทำงาน</option>
                    <option value="การเขียนเว็บด้วย PHP">การเขียนเว็บด้วย PHP</option>
                </select>
            </div>

            <div class="col-md-12">
                <label class="form-label d-block">อาหารที่ต้องการ:</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="food[]" value="ปกติ" id="food1">
                    <label class="form-check-label" for="food1">ปกติ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="food[]" value="มังสวิรัติ" id="food2">
                    <label class="form-check-label" for="food2">มังสวิรัติ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="food[]" value="ฮาลาล" id="food3">
                    <label class="form-check-label" for="food3">ฮาลาล</label>
                </div>
            </div>

            <div class="col-md-12">
                <label class="form-label d-block">รูปแบบการเข้าร่วม:</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="type" value="Onsite" required id="type1">
                    <label class="form-check-label" for="type1">Onsite</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="type" value="Online" id="type2">
                    <label class="form-check-label" for="type2">Online</label>
                </div>
            </div>

            <div class="col-12 text-center">
                <button type="submit" name="submit" class="btn btn-primary px-5">ลงทะเบียน</button>
            </div>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $fullname = $_POST['fullname'];
            $email = $_POST['email'];
            $course = $_POST['course'];
            $type = $_POST['type'];
            $food = isset($_POST['food']) ? implode(", ", $_POST['food']) : "ไม่ระบุ";
            $price = ($type == "Onsite") ? 1500 : 800;

            $data = "$fullname|$email|$course|$food|$type|$price\n";
            file_put_contents("register.txt", $data, FILE_APPEND);

            echo "<div class='alert alert-success mt-4'>
                    <strong>ลงทะเบียนสำเร็จ!</strong><br>
                    คุณ $fullname ได้ลงทะเบียนหลักสูตร $course ($type) ค่าธรรมเนียม " . number_format($price) . " บาท
                  </div>";
        }
        ?>
    </div>

    <div class="table-container shadow-sm mb-5">
        <h3 class="mb-4">รายชื่อผู้ลงทะเบียนทั้งหมด</h3>
        <div class="table-responsive">
            <table class="table table-hover table-bordered border-light">
                <thead class="table-dark">
                    <tr>
                        <th>ชื่อ-นามสกุล</th>
                        <th>Email</th>
                        <th>หัวข้อ</th>
                        <th>อาหาร</th>
                        <th>รูปแบบ</th>
                        <th>ราคา (บาท)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (file_exists("register.txt")) {
                        $lines = file("register.txt");
                        foreach ($lines as $line) {
                            $cols = explode("|", trim($line));
                            if(count($cols) == 6) {
                                echo "<tr>
                                        <td>$cols[0]</td>
                                        <td>$cols[1]</td>
                                        <td>$cols[2]</td>
                                        <td>$cols[3]</td>
                                        <td><span class='badge " . ($cols[4] == 'Onsite' ? 'bg-info' : 'bg-warning') . " text-dark'>$cols[4]</span></td>
                                        <td class='text-end'>" . number_format($cols[5]) . "</td>
                                      </tr>";
                            }
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>