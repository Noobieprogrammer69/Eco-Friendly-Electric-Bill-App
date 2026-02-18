<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Friendly Electric Bill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #2e3b4e; }
        .btn-bg { background-color: #008000; color: #FFF; border: none; }
        .btn-bg:hover { background-color: #006400; color: #FFF; }
        .card-form {
            max-width: 32rem;
            border-radius: 2.2rem;
            background: #eef3f9;
            box-shadow: 0 20px 30px -5px #141c26;
            border: none;
            padding: 2rem 1.5rem;
        }
        .msg-box {
            margin-top: 1.2rem;
            padding: 0.8rem;
            border-radius: 10px; 
            font-weight: 500;
        }
        .error-msg { background-color: #f8d7da; color: #b02a37; border: 1px solid #f1aeb5; }
        .success-msg { background-color: #d1e7dd; color: #0a5e44; border: 1px solid #a3cfbb; }
    </style>
</head>
<body>

<?php
$name = $PRead = $CRead = $CType = "";
$message = "";
$messageClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = test_input($_POST["name"]);
    $PRead = test_input($_POST["PRead"]);
    $CRead = test_input($_POST["CRead"]);
    $CType = test_input($_POST["CType"]);

    if (empty($name) || $PRead === "" || $CRead === "") {
        $message = "Please fill in all fields.";
        $messageClass = "error-msg";
    } 
    elseif ($CRead < $PRead) {
        $message = "Invalid Reading: Current reading cannot be lower than previous.";
        $messageClass = "error-msg";
    } 
    else {
        $usage = $CRead - $PRead;

        $rate = ($usage <= 200) ? 10.00 : 15.00;
        $baseCost = $usage * $rate;

        $surcharge = ($CType == "Commercial") ? 500.00 : 0.00;
        $totalBill = $baseCost + $surcharge;

        $message = "Hello $name! <br> Usage: $usage kWh <br> Total Bill: ₱" . number_format($totalBill, 2);
        $messageClass = "success-msg";
    }
}

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <div class="card card-form">
            <h3 class="mb-3 text-success text-center">Eco Friendly Electric Bill App</h3>

            <div class="mb-3">
                <label class="form-label fw-semibold">Customer Name</label>
                <input value="<?php echo $name;?>" name="name" type="text" class="form-control form-control-lg">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Previous Reading (KWH)</label>
                <input type="number" name="PRead" value="<?php echo $PRead;?>" class="form-control form-control-lg">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Current Reading (KWH)</label>
                <input type="number" name="CRead" value="<?php echo $CRead;?>" class="form-control form-control-lg">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Customer Type</label>
                <select name="CType" class="form-select form-select-lg">
                    <option value="Residential" <?php if ($CType == "Residential") echo "selected"; ?>>Residential</option>
                    <option value="Commercial" <?php if ($CType == "Commercial") echo "selected"; ?>>Commercial</option>
                </select>
            </div>

            <button type="submit" class="btn btn-bg btn-lg w-100">Calculate Bill</button>

            <?php if ($message): ?>
                <div class="msg-box <?php echo $messageClass; ?> text-center mt-3">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
        </div>
    </form>
</div>

</body>
</html>