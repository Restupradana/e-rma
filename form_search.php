<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>RMA Search</title>
    <style>
        body {
            background-image: url('picture/backgrounds.jpg');
            background-position: center center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed;
        }
        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #333;
        }
        li {
            float: left;
        }
        li a, .dropbtn {
            display: inline-block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }
        li a:hover, .dropdown:hover .dropbtn {
            background-color: red;
        }
        li.dropdown {
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }
        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }
        .dropdown-content a:hover {background-color: #f1f1f1}
        .dropdown:hover .dropdown-content {
            display: block;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            padding: 8px;
            font-size: 90%;
            border: 1px solid #ccc;
        }
        tr:nth-child(even){background-color: #f2f2f2}
        th {
            background-color: #4CAF50;
            color: white;
        }
        .search-box {
            margin: 20px auto;
            text-align: center;
        }
    </style>
</head>
<body>

<ul>
    <li><a href="index.php">HOME</a></li>
    <li><a href="rma_data.php">INPUT DATA</a></li>
</ul>

<div class="search-box">
    <form name="form1" method="get" action="">
        Search: <input type="text" name="q" id="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" />
        <input type="submit" value="Search"/>
    </form>
</div>

<?php
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $q = trim($_GET['q']);

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=rma;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM tb_rma WHERE rma_no LIKE :q OR serial_no LIKE :q";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['q' => "%$q%"]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($results) > 0) {
            echo "<table>
                    <tr>
                        <th>RMA NO</th>
                        <th>PRODUCT</th>
                        <th>MODEL</th>
                        <th>SERIAL NO</th>
                    </tr>";

            foreach ($results as $row) {
                echo "<tr>
                        <td>{$row['rma_no']}</td>
                        <td>{$row['product']}</td>
                        <td>{$row['model']}</td>
                        <td>{$row['serial_no']}</td>
                    </tr>";
            }

            echo "</table>";
        } else {
            echo "<div style='text-align:center;'>Data not found!</div>";
        }

    } catch (PDOException $e) {
        echo "<div style='color:red; text-align:center;'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

</body>
</html>
