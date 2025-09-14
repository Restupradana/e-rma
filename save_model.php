<?php
if (isset($_POST['model'])) {
    $conn = new mysqli("localhost", "root", "", "db_rma");
    if ($conn->connect_error) {
        http_response_code(500);
        echo "DB Connection failed";
        exit;
    }

    $model = $conn->real_escape_string($_POST['model']);

    $stmt = $conn->prepare("INSERT IGNORE INTO tb_model_list (model_name) VALUES (?)");
    $stmt->bind_param("s", $model);
    if ($stmt->execute()) {
        echo "Model saved";
    } else {
        http_response_code(500);
        echo "Failed to save model";
    }

    $stmt->close();
    $conn->close();
}
?>
