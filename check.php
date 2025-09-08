<?php include_once('header.php'); ?>
<?php include_once('validation.php'); ?>

<?php
// Role-based navigation
if ($user_role == 'admin') {
    include_once('nav-admin.php');
} elseif ($user_role == 'user') {
    include_once('nav-user.php');
} else {
    header('location: logout.php');
    exit;
}

?>
<div class="container mt-5">
    <h1 class="text-center">Reports</h1>
    <form method="POST" action="">
        <div class="row mb-3">
            <label for="start_date" class="col-sm-2 col-form-label">Start Date</label>
            <div class="col-sm-4">
                <input type="date" class="form-control" id="start_date" name="start_date" required>
            </div>
        </div>
        <div class="row mb-3">
            <label for="end_date" class="col-sm-2 col-form-label">End Date</label>
            <div class="col-sm-4">
                <input type="date" class="form-control" id="end_date" name="end_date" required>
            </div>
        </div>
        <div class="row mb-3">
            <label for="project_name" class="col-sm-2 col-form-label">Product Name</label>
            <div class="col-sm-4">
                <input type="text" class="form-control" id="project_name" name="project_name" required>
            </div>
        </div>
        <div class="row mb-3">
            <label for="city_name" class="col-sm-2 col-form-label">City Name</label>
            <div class="col-sm-4">
                <input type="text" class="form-control" id="city_name" name="city_name" required>
            </div>
        </div>
        <div class="row mb-3">
            <label for="brand_name" class="col-sm-2 col-form-label">Brand Name</label>
            <div class="col-sm-4">
                <input type="text" class="form-control" id="brand_name" name="brand_name" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Generate Reports</button>
    </form>
</div>

<?php
// Handle Report Generation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture form input
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];
    $productName = $_POST['project_name'];
    $cityName = $_POST['city_name'];
    $brandName = $_POST['brand_name'];

    // Fetch product ID
    $query = "SELECT id FROM products WHERE name = ? AND brand = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("ss", $productName, $brandName);
    $stmt->execute();
    $productResult = $stmt->get_result()->fetch_assoc();
    $productId = $productResult['id'] ?? null;

    if (!$productId) {
        echo "<div class='alert alert-danger'>Product not found.</div>";
        exit;
    }

    // Queries for different reports
    $reports = [
        'Inventory Report' => "
            SELECT 
                i.type AS 'Transaction Type',
                w.name AS 'Warehouse Name',
                i.quantity AS 'Quantity',
                i.date AS 'Date',
                i.remarks AS 'Remarks'
            FROM inventory i
            JOIN products p ON i.product_id = p.id
            JOIN warehouses w ON i.source_warehouse_id = w.id OR i.destination_warehouse_id = w.id
            WHERE i.date BETWEEN '$startDate' AND '$endDate'
              AND p.id = $productId
              AND w.city = '$cityName';
        ",
        'Stock Aging Report' => "
            SELECT 
                p.name AS 'Product Name',
                pw.quantity AS 'Quantity',
                w.location AS 'Warehouse Location',
                DATEDIFF(CURRENT_DATE, pw.updated_at) AS 'Days in Stock'
            FROM products_in_warehouses pw
            JOIN products p ON pw.product_id = p.id
            JOIN warehouses w ON pw.warehouse_id = w.id
            WHERE pw.product_id = $productId
              AND w.city = '$cityName';
        ",
'Stock Value Report' => "
    SELECT 
        p.name AS 'Product Name',
        pw.quantity AS 'Quantity',
        w.location AS 'Warehouse Location',
        (pw.quantity * t.unit_price) AS 'Total Value'
    FROM products_in_warehouses pw
    JOIN products p ON pw.product_id = p.id
    JOIN warehouses w ON pw.warehouse_id = w.id
    LEFT JOIN transactions t ON t.product_id = p.id AND t.location = w.city
    WHERE pw.product_id = $productId
      AND w.city = '$cityName';
"

,
 'Stock Movement Report' => "
    SELECT p.id, p.name, i.type, i.quantity, i.date,
            sw.location as source, dw.location as destination
            FROM inventory i
            JOIN products p ON i.product_id = p.id
            LEFT JOIN warehouses sw ON i.source_warehouse_id = sw.id
            LEFT JOIN warehouses dw ON i.destination_warehouse_id = dw.id
    WHERE i.date BETWEEN '$startDate' AND '$endDate'
      AND p.id = $productId
      AND dw.city = '$cityName';
",
'Item-wise Report' => "
            SELECT 
                p.name AS 'Product Name',
                w.location AS 'Warehouse Location',
                i.type AS 'Transaction Type',
                i.quantity AS 'Quantity',
                i.date AS 'Date'
            FROM inventory i
            JOIN products p ON i.product_id = p.id
            JOIN warehouses w ON i.source_warehouse_id = w.id OR i.destination_warehouse_id = w.id
            WHERE i.date BETWEEN '$startDate' AND '$endDate'
              AND p.id = $productId
              AND w.city = '$cityName';
        ",'Day-wise Report' => "
    SELECT 
        DATE(i.date) AS 'Transaction Date',
        COUNT(i.id) AS 'Number of Transactions',
        SUM(i.quantity) AS 'Total Quantity',
        SUM(CASE WHEN i.type = 'in' THEN i.quantity ELSE 0 END) AS 'In Quantity',
        SUM(CASE WHEN i.type = 'out' THEN i.quantity ELSE 0 END) AS 'Out Quantity'
    FROM inventory i
    JOIN products p ON i.product_id = p.id
    JOIN warehouses w ON i.source_warehouse_id = w.id OR i.destination_warehouse_id = w.id
    WHERE i.date BETWEEN '$startDate' AND '$endDate'
      AND p.id = $productId
      AND w.city = '$cityName'
    GROUP BY DATE(i.date)
    ORDER BY DATE(i.date);
",
'Month-wise Report' => "
    SELECT 
        DATE_FORMAT(i.date, '%Y-%m') AS 'Month',
        COUNT(i.id) AS 'Number of Transactions',
        SUM(i.quantity) AS 'Total Quantity',
        SUM(CASE WHEN i.type = 'in' THEN i.quantity ELSE 0 END) AS 'In Quantity',
        SUM(CASE WHEN i.type = 'out' THEN i.quantity ELSE 0 END) AS 'Out Quantity'
    FROM inventory i
    JOIN products p ON i.product_id = p.id
    JOIN warehouses w ON i.source_warehouse_id = w.id OR i.destination_warehouse_id = w.id
    WHERE i.date BETWEEN '$startDate' AND '$endDate'
      AND p.id = $productId
      AND w.city = '$cityName'
    GROUP BY DATE_FORMAT(i.date, '%Y-%m')
    ORDER BY DATE_FORMAT(i.date, '%Y-%m');
",
'Yearly-wise Report' => "
SELECT 
    YEAR(i.date) AS 'Year',
    COUNT(i.id) AS 'Number of Transactions',
    SUM(i.quantity) AS 'Total Quantity',
    SUM(CASE WHEN i.type = 'in' THEN i.quantity ELSE 0 END) AS 'In Quantity',
    SUM(CASE WHEN i.type = 'out' THEN i.quantity ELSE 0 END) AS 'Out Quantity'
FROM inventory i
JOIN products p ON i.product_id = p.id
JOIN warehouses w ON i.source_warehouse_id = w.id OR i.destination_warehouse_id = w.id
WHERE i.date BETWEEN '$startDate' AND '$endDate'
  AND p.id = $productId
  AND w.city = '$cityName'
GROUP BY YEAR(i.date)
ORDER BY YEAR(i.date);
",
'Brand-wise Report' => "
            SELECT 
                p.brand AS 'Brand',
                COUNT(i.id) AS 'Number of Transactions',
                SUM(i.quantity) AS 'Total Quantity',
                SUM(CASE WHEN i.type = 'in' THEN i.quantity ELSE 0 END) AS 'In Quantity',
                SUM(CASE WHEN i.type = 'out' THEN i.quantity ELSE 0 END) AS 'Out Quantity'
            FROM inventory i
            JOIN products p ON i.product_id = p.id
            JOIN warehouses w ON i.source_warehouse_id = w.id OR i.destination_warehouse_id = w.id
            WHERE i.date BETWEEN '$startDate' AND '$endDate'
              AND p.id = $productId
              AND w.city = '$cityName'
            GROUP BY p.brand
            ORDER BY p.brand;
        ",
        'City-wise Report' => "
    SELECT 
        w.city AS 'City',
        COUNT(i.id) AS 'Number of Transactions',
        SUM(i.quantity) AS 'Total Quantity',
        SUM(CASE WHEN i.type = 'in' THEN i.quantity ELSE 0 END) AS 'In Quantity',
        SUM(CASE WHEN i.type = 'out' THEN i.quantity ELSE 0 END) AS 'Out Quantity'
    FROM inventory i
    JOIN products p ON i.product_id = p.id
    JOIN warehouses w ON i.source_warehouse_id = w.id OR i.destination_warehouse_id = w.id
    WHERE i.date BETWEEN '$startDate' AND '$endDate'
      AND p.id = $productId
    GROUP BY w.city
    ORDER BY w.city;
"


    ];


    // Display Reports
    echo "<div class='container mt-5'>";
    foreach ($reports as $reportName => $query) {
        $result = $db->query($query);
        echo "<h3 class='mt-4'>$reportName</h3>";
        if ($result->num_rows > 0) {
            echo "<table class='table table-bordered'>";
            echo "<thead><tr>";
            // Table headers
            while ($fieldInfo = $result->fetch_field()) {
                echo "<th>{$fieldInfo->name}</th>";
            }
            echo "</tr></thead><tbody>";
            // Table rows
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                foreach ($row as $value) {
                    echo "<td>$value</td>";
                }
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p class='text-warning'>No data available for $reportName.</p>";
        }
    }
    echo "</div>";
}
?>


<?php include_once('footer.php'); ?>