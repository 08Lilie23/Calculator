<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Calculator</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mozilla+Headline:wght@200..700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Mozilla Headline', sans-serif; /* This is the line that needs to be changed */
        background-color: #f0f4f8;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .calculator-container {
        background-color: #ffffff;
        padding: 3rem 2rem;
        border-radius: 1rem; /* This gives the container rounded corners, making it look softer. */
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); /* This adds a soft shadow below the container for a 3D effect. */
        width: 90%;
        max-width: 400px;
        text-align: center;
    }

    h1 {
        color: #334155;
        margin-bottom: 2rem;
        font-size: 2rem;
    }

    .result-display {
        background-color: #e2e8f0;
        color: #1e293b;
        font-size: 2.5rem;
        font-weight: 700;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 2rem;
        min-height: 3rem;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .input-group {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    input[type="number"] {
        width: 40%;
        padding: 0.75rem;
        font-size: 1rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        box-sizing: border-box; 
    }

    select {
        flex: 0 0 auto;
        padding: 0.75rem;
        font-size: 1rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
    }
    
    button {
        background-color: #3b82f6;
        color: #ffffff;
        border: none;
        padding: 1rem;
        font-size: 1.25rem;
        font-weight: 700;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
    }

    button:hover {
        background-color: #2563eb;
    }

    .error-message {
        color: #ef4444;
        margin-top: 1rem;
        font-size: 0.875rem;
    }
</style>
</head>
<body>

<?php
$number1 = '';
$number2 = '';
$operator = '';
$result = '';
$error = '';

// Code logic. Don't forget

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $number1 = $_POST['number1'];
    $number2 = $_POST['number2'];
    $operator = $_POST['operator'];
    
    
    if (is_numeric($number1) && is_numeric($number2)) {
        
        switch ($operator) {
            case '+':
                $result = $number1 + $number2;
                break;
            case '-':
                $result = $number1 - $number2;
                break;
            case '*':
                $result = $number1 * $number2;
                break;
            case '/':
                
                if ($number2 != 0) {
                    $result = $number1 / $number2;
                } else {
                    $error = "Error: Division by zero is not allowed.";
                }
                break;
            default:
                $error = "Error: Invalid operator.";
                break;
        }
    } else {
        $error = "Error: Please enter valid numbers.";
    }
}
?>

<div class="calculator-container">
    <h1>Calculator</h1>
    <div class="result-display">
        <?php 
        
        if ($result !== '') {
            echo htmlspecialchars($result);
        } else {
            echo "0";
        }
        ?>
    </div>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="input-group">
            <input type="number" name="number1" placeholder="First Number" step="any" required
                   value="<?php echo htmlspecialchars($number1); ?>">
            <select name="operator" required>
                <option value="+" <?php if ($operator == '+') echo 'selected'; ?>>+</option>
                <option value="-" <?php if ($operator == '-') echo 'selected'; ?>>-</option>
                <option value="*" <?php if ($operator == '*') echo 'selected'; ?>>*</option>
                <option value="/" <?php if ($operator == '/') echo 'selected'; ?>>/</option>
            </select>
            <input type="number" name="number2" placeholder="Second Number" step="any" required
                   value="<?php echo htmlspecialchars($number2); ?>">
        </div>
        <button type="submit" name="calculate">Calculate</button>
        <?php 
        // Display the error message if there is one
        if ($error !== '') {
            echo '<p class="error-message">' . htmlspecialchars($error) . '</p>';
        }
        ?>
    </form>
</div>

</body>
</html>
