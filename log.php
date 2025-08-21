<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Activity Log</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <h1>Activity Log</h1>
    <div class="logs">
        <?php
        $log_content = file_get_contents(__DIR__ . '/logs/activity.log');
        echo htmlspecialchars($log_content);
        ?>
    </div>
</body>
</html>
