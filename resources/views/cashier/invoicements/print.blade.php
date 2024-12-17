<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
        }
        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header img {
            width: 100px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="logo.png" alt="Company Logo"> <!-- Replace with actual logo path -->
        <h1>شركة جنة</h1>
        <p>فاتورة مبيعات</p>
        <p>رقم: ____________</p>
        <p>تاريخ: ____________</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>العدد</th>
                <th>السلعة</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>____________</td>
                <td>____________</td>
                <td>____________</td>
                <td>____________</td>
            </tr>
            <tr>
                <td>2</td>
                <td>____________</td>
                <td>____________</td>
                <td>____________</td>
                <td>____________</td>
            </tr>
            <!-- Add more rows as needed -->
        </tbody>
    </table>
    <div class="footer">
        <p>المراجعة: ____________</p>
    </div>
</body>
</html>
