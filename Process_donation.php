<?php 
// --- START DEBUGGING --- ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);  
// --- END DEBUGGING --- 
 
// 1. Database Connection Configuration (Adjust if your credentials are not root and blank) 
$servername = "localhost"; 
$username = "root";        
$password = "";           
$dbname = "donation_app_db";  
 
// Create connection 
$conn = new mysqli($servername, $username, $password, $dbname); 
 
// Check connection 
if ($conn->connect_error) 
{ 
    // Return a clear failure message to the JavaScript fetch call    
     http_response_code(500); // Internal Server Error    
     die("Database connection failed: " . 
     $conn->connect_error); 
} 
 
// ----------------------------------------------------- 
// 2. Process Form Submission 
// ----------------------------------------------------- 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
 
    // Sanitize and collect the form data 
    $name    = htmlspecialchars(trim($_POST['name'])); 
    $phone   = htmlspecialchars(trim($_POST['phone'])); 
    $item    = htmlspecialchars(trim($_POST['item'])); 
    $email   = htmlspecialchars(trim($_POST['email'])); 
    $address = htmlspecialchars(trim($_POST['address'])); 
     
    // Simple Validation 
    if (empty($name) || empty($phone) || empty($item) || empty($email) || empty($address)) 
        { 
        http_response_code(400); // Bad Request         
        die("Error: Please fill in all required fields."); 
    } 
     
    // ----------------------------------------------------- 
    // 3. Insert Data into Database using Correct Column Names 
    // ----------------------------------------------------- 
     
    // CORRECTION: Uses your confirmed table columns: (name, phone, item, email, address) 
    $sql = "INSERT INTO donations (name, phone, item, email, address)  
            VALUES (?, ?, ?, ?, ?)"; 
    $stmt = $conn->prepare($sql); 
 
    // Check preparation failure (e.g., wrong SQL syntax or column names)     
    if (false === $stmt) {        
        http_response_code(500); 
       die('SQL Prepare Failed. Check Column Names: ' . $conn->error); 
    } 
 
    // Bind the variables (all 5 are strings 's') 
    $stmt->bind_param("sssss", $name, $phone, $item, $email, $address); 
 
    // Execute the query     
    if ($stmt->execute()) { 
        // Data successfully inserted 
    } else { 
        // Execution failed (e.g., data too long, NOT NULL violated)         
        http_response_code(500); 
        die("Insertion Execution Failed. Data Issue: " . $stmt->error); 
    } 
 
    // Close statement and connection 
    $stmt->close(); 
    $conn->close(); 
 
    // ----------------------------------------------------- 
    // 4. Display a Success Page (Sent back to JavaScript) 
    // ----------------------------------------------------- 
    ?> 
   <!DOCTYPE html> 
    <html lang="en"> 
    <head> 
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>Donation Confirmed</title> 
        <style> 
            body { 
                font-family: Arial,sans-serif; 
                text-align: center; 
                padding: 50px; 
                backgroundcolor: #ebf8ff; 
            } 
            .container { 
                max-width: 600px; 
                margin: 0 auto; 
                background: white; 
                padding: 30px; 
                border-radius: 10px; 
                box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
            }             
            h1 { 
                color: #2b6cb0;
             } 
            .btn { 
                display: inline-block; 
                background: #2b6cb0; 
                color: white; 
                padding: 10px 20px; 
                border-radius: 6px; 
                text-decoration: none; 
                margin-top: 20px;
            } 
        </style> 
    </head> 
    <body> 
        <div class="container"> 
            <h1>  Donation Successful!</h1> 
            <p><strong>Thank you, <?php echo $name; ?>!</strong></p> 
            <p>Your donation of *<?php echo $item; ?>* has been successfully recorded.</p> 
            <a href="index.html" class="btn">Go Back to Home</a> 
        </div> 
    </body> 
    </html> 
    <?php 
     
} else { 
    // Access was not via POST (should be handled by JS now, but good practice)     
    http_response_code(405); // Method Not Allowed 
   die("Method not allowed."); 
} 
?> 
 
