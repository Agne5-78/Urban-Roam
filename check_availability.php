<?php 
// Include the configuration file (usually contains database connection settings)
require_once("includes/config.php");

// Check if the "emailid" field is not empty in the POST request
if(!empty($_POST["emailid"])) {

    // Store the email entered by the user in a variable
    $email = $_POST["emailid"];

    // Validate if the email format is correct using PHP's built-in filter
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        // If email is not valid, show an error message
        echo "error : You did not enter a valid email.";
    }
    else {
        // SQL query to check if the email already exists in the 'tblusers' table
        $sql = "SELECT EmailId FROM tblusers WHERE EmailId = :email";

        // Prepare the SQL statement to prevent SQL injection
        $query = $dbh->prepare($sql);

        // Bind the email parameter to the SQL query
        $query->bindParam(':email', $email, PDO::PARAM_STR);

        // Execute the SQL query
        $query->execute();

        // Fetch all matching records as objects
        $results = $query->fetchAll(PDO::FETCH_OBJ);

        // Counter variable (not really needed here, but defined)
        $cnt = 1;

        // Check if any record was found (meaning email already exists)
        if ($query->rowCount() > 0) {
            // Show message in red that email already exists
            echo "<span style='color:red'> Email already exists.</span>";

            // Disable the submit button using jQuery
            echo "<script>$('#submit').prop('disabled', true);</script>";
        } else {
            // Show message in green that email is available
            echo "<span style='color:green'> Email available for Registration.</span>";

            // Enable the submit button using jQuery
            echo "<script>$('#submit').prop('disabled', false);</script>";
        }
    }
}
?>

