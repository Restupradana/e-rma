<?php
if (isset($_POST['customer'])) {
    $conn = new mysqli("localhost", "root", "", "db_rma");
    if ($conn->connect_error) {
        http_response_code(500);
        echo "DB Connection failed";
        exit;
    }

    $customer = $conn->real_escape_string($_POST['customer']);

    $stmt = $conn->prepare("INSERT IGNORE INTO tb_customer_list (customer_name) VALUES (?)");
    $stmt->bind_param("s", $customer);
    if ($stmt->execute()) {
        echo "Customer saved";
    } else {
        http_response_code(500);
        echo "Failed to save customer";
    }

    $stmt->close();
    $conn->close();
}
?>
