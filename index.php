<?php
function readCSV($filePath) {
    $data = [];
    if (($file = fopen($filePath, "r")) !== false) {
        $headers = fgetcsv($file); // dòng tiêu đề
        while (($row = fgetcsv($file)) !== false) {
            $data[] = array_combine($headers, $row);
        }
        fclose($file);
    }
    return $data;
}

// Nếu người dùng đã upload
$data = [];
if (isset($_FILES["csv_file"])) {
    $fileTmp = $_FILES["csv_file"]["tmp_name"];
    $data = readCSV($fileTmp);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đọc CSV bằng PHP</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>

<h2>📄 Đọc file CSV từ máy tính</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="csv_file" accept=".csv" required>
    <button type="submit">Tải lên & Hiển thị</button>
</form>

<?php if (!empty($data)): ?>
    <h3>Kết quả:</h3>
    <table>
        <tr>
            <?php foreach (array_keys($data[0]) as $header): ?>
                <th><?= htmlspecialchars($header) ?></th>
            <?php endforeach; ?>
        </tr>

        <?php foreach ($data as $row): ?>
            <tr>
                <?php foreach ($row as $value): ?>
                    <td><?= htmlspecialchars($value) ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>
