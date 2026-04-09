<?php
include 'db_config.php';
$result = $conn->query("SELECT * FROM reservations ORDER BY res_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Reservations</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10 bg-gray-100">
    <h1 class="text-2xl font-bold mb-5">Incoming Reservations</h1>
    <table class="w-full bg-white shadow-md rounded">
        <tr class="bg-yellow-600 text-white">
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Date & Time</th>
            <th class="p-3 text-left">Guests</th>
            <th class="p-3 text-left">Phone</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr class="border-b">
            <td class="p-3"><?php echo $row['full_name']; ?></td>
            <td class="p-3"><?php echo $row['res_date'] . " at " . $row['res_time']; ?></td>
            <td class="p-3"><?php echo $row['guests']; ?></td>
            <td class="p-3"><?php echo $row['phone']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>