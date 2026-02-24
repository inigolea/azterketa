<?php
// 1. Konexioa SQLite fitxategiarekin
try {
    $db = new PDO('sqlite:datuak.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Datuak lortu
    $query = $db->query("SELECT * FROM produktuak");
    $emaitzak = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Errorea: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <title>Datuen Zerrenda</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            margin: 40px; 
            background-color: #f9f9f9; 
            color: #333;
        }
        /* Logorako estiloa */
        .header-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            max-width: 150px; /* Aldatu tamaina nahi duzunera */
            height: auto;
            margin-bottom: 10px;
        }
        /* Taularen estiloa */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: white; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        th, td { 
            padding: 15px; 
            border: 1px solid #eee; 
            text-align: left; 
        }
        th { 
            background-color: #2c3e50; 
            color: white; 
            text-transform: uppercase;
            font-size: 0.9em;
        }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>

    <div class="header-container">
        <img src="logo.jpg" alt="Enpresaren Logoa" class="logo">
        <h1>Produktuen Inbentarioa</h1>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Izena</th>
                <th>Prezioa</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($emaitzak) > 0): ?>
                <?php foreach ($emaitzak as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['id']) ?></strong></td>
                        <td><?= htmlspecialchars($row['izena']) ?></td>
                        <td><?= number_format((float)($row['prezioa'] ?? 0), 2) ?> €</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align: center;">Ez dago daturik.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>