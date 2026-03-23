<?php
// =============================================
// 5CS045 – Web Development – Task 1
// Student ID: 2410906
// =============================================
 
// --- Database connection settings ---
// Replace these with your actual mi-linux DB credentials
$host     = "mi-linux.wlv.ac.uk";
$dbname   = "db2410906";   // e.g. "u2410906"
$username = "2410906";  // e.g. "u2410906"
$password = "Student#785487";
 
// --- Connect to MySQL ---
$conn = new mysqli($host, $username, $password, $dbname);
 
// Check connection
if ($conn->connect_error) {
    die("<p style='color:red;'>Connection failed: " . $conn->connect_error . "</p>");
}
 
// --- Query the books table ---
$sql    = "SELECT Book_name, Genre, Price, Date_of_release FROM books";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>5CS045 – Task 1 – Books Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #fff;
        }
        th {
            background-color: #4a90d9;
            color: white;
            padding: 12px 16px;
            text-align: left;
        }
        td {
            padding: 10px 16px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f1f8ff;
        }
        .student-info {
            margin-bottom: 20px;
            color: #555;
            font-size: 14px;
        }
    </style>
</head>
<body>
 
<h1>Books Table</h1>
<div class="student-info">
    <strong>Module:</strong> 5CS045 – Web Development &nbsp;|&nbsp;
    <strong>Student ID:</strong> 2410906
</div>
 
<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Book name</th>
                <th>Genre</th>
                <th>Price</th>
                <th>Date of release</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['Book_name']); ?></td>
                <td><?php echo htmlspecialchars($row['Genre']); ?></td>
                <td>£<?php echo number_format($row['Price'], 2); ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['Date_of_release'])); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No books found in the database.</p>
<?php endif; ?>
 
<?php $conn->close(); ?>
 
</body>
</html>