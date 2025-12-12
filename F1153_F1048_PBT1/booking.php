<?php
// Start session to track user login & bookings
session_start();

// Redirect to login page if not logged in
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

// Set timezone to Kuala Lumpur
date_default_timezone_set("Asia/Kuala_Lumpur");


// ========================== FUNCTIONS ==========================

// Function to calculate seat price based on type & quantity
function calcSeatPrice($seatType, $quantity)
{
    $prices = ["Standard" => 15, "Premium" => 25, "VIP" => 40];
    return $prices[$seatType] * $quantity;
}

// Function to calculate price of extra add-ons (Popcorn, Drink)
function calcExtraPrice($extras)
{
    $prices = ["Popcorn" => 8, "Drink" => 5];
    $total = 0;
    foreach ($extras as $item) {
        $total += $prices[$item];
    }
    return $total;
}

// Function to calculate total booking price (Seats + Extras)
function calcTotalPrice($seatType, $quantity, $extras)
{
    return calcSeatPrice($seatType, $quantity) + calcExtraPrice($extras);
}


// ========================== SESSION BOOKING ==========================

// Initialize bookings array in session if not already set
if (!isset($_SESSION["bookings"])) {
    $_SESSION["bookings"] = [];
}

$message = ""; // Feedback message for booking result

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $fullname = htmlspecialchars($_POST["fullname"]);
    $email = htmlspecialchars($_POST["email"]);
    $movie = htmlspecialchars($_POST["movie"]);
    $seatType = $_POST["seatType"];
    $quantity = (int) $_POST["quantity"];
    $extras = isset($_POST["extras"]) ? $_POST["extras"] : [];
    $date = $_POST["date"];
    $time = $_POST["time"];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif ($quantity > 0) {
        // Calculate total price
        $total = calcTotalPrice($seatType, $quantity, $extras);

        // Store booking details
        $booking = [
            "fullname" => $fullname,
            "email" => $email,
            "movie" => $movie,
            "seatType" => $seatType,
            "quantity" => $quantity,
            "extras" => $extras,
            "date" => $date,
            "timeSlot" => $time,
            "total" => $total,
            "bookedAt" => date("d-m-Y H:i:s", strtotime("+1 hour")) // Save time +1hr
        ];

        // Add booking to session array
        $_SESSION["bookings"][] = $booking;
        $_SESSION["message"] = "Booking successful!"; // simpan mesej sementara
        header("Location: booking.php"); // redirect ke page yang sama (GET)
        exit;

    } else {
        $message = "Please enter a valid seat quantity.";
    }
}

// Display Booking
$displayBookings = $_SESSION["bookings"];
?>

<!DOCTYPE html>
<html>

<head>
    <title>Booking - Cinema</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>CINEMA TICKET BOOKING</header>
    <div class="container" style="width:80%; max-width:900px;">

        <!-- Greeting for logged-in user -->
        <h2>Welcome, <?php echo $_SESSION["user"]; ?>!</h2>

        <!-- Show last visit using cookie -->
        <?php if (isset($_SESSION["lastVisitMessage"])): ?>
            <p class="success">
                Welcome back! Your last visit was on <?php echo $_SESSION["lastVisitMessage"]; ?>
            </p>
        <?php endif; ?>

        <!-- Show feedback message -->
        <?php
        if (isset($_SESSION["message"])) {
            echo "<p class='success'>" . $_SESSION["message"] . "</p>";
            unset($_SESSION["message"]); // clear mesej lepas paparkan
        }
        ?>


        <!-- ========================== BOOKING FORM ========================== -->

        <form method="POST">
            <!-- CUSTOMER INFO -->
            <div class="sub-container">
                <h3>Customer Info</h3>
                <label>Full Name</label>
                <input type="text" name="fullname" required>

                <label>Email</label>
                <input type="text" name="email" required>
            </div>

            <!-- MOVIE INFO -->
            <div class="sub-container">
                <h3>Movie Info</h3>
                <label>Choose Movie</label>
                <select name="movie" required>
                    <option value="Avengers">Avengers</option>
                    <option value="Ejen Ali">Ejen Ali</option>
                    <option value="Jurassic Park">Jurassic Park</option>
                </select>

                <label>Seats</label>
                <input type="number" name="quantity" min="1" required>

                <label>Date</label>
                <input type="date" name="date" required>

                <label>Time</label>
                <input type="time" name="time" required>
            </div>


            <!-- BOOKING DETAILS -->
            <div class="sub-container">
                <h3>Booking Details</h3>
                <label>Seat Type</label><br>
                <input type="radio" name="seatType" value="Standard" required> Standard (RM15)
                <input type="radio" name="seatType" value="Premium"> Premium (RM25)
                <input type="radio" name="seatType" value="VIP"> VIP (RM40)<br><br>

                <label>Extras</label><br>
                <input type="checkbox" name="extras[]" value="Popcorn"> Popcorn (RM8)
                <input type="checkbox" name="extras[]" value="Drink"> Drink (RM5)
            </div>

            <br>
            <button type="submit">Confirm Booking</button>
        </form>


        <!-- ========================== BOOKING LIST ========================== -->

        <h3>List Booking</h3>

        <?php if (!empty($_SESSION["bookings"])): ?>
            <?php
            $latestBooking = end($_SESSION["bookings"]);
            ?>
            <div class="booking-info">
                <p><strong>Name :</strong> <?php echo htmlspecialchars($latestBooking["fullname"]); ?></p>
                <p><strong>Email :</strong> <?php echo htmlspecialchars($latestBooking["email"]); ?></p>
            </div>
        <?php endif; ?>

        <table>
            <tr>
                <th>No.</th>
                <th>Date Time</th>
                <th>Movie</th>
                <th>Seats</th>
                <th>Extra</th>
                <th>Total (RM)</th>
            </tr>
            <?php $i = 1;
            foreach ($displayBookings as $b): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $b["bookedAt"]; ?></td>
                    <td><?php echo htmlspecialchars($b["movie"]); ?></td>
                    <td><?php echo htmlspecialchars($b['seatType']) . ' - ' . (int) $b['quantity']; ?></td>
                    <td>
                        <?php
                        // Show extras or 'None Extra' if empty
                        echo !empty($b["extras"])
                            ? implode(", ", $b["extras"])
                            : "None Extra";
                        ?>
                    </td>
                    <td><?php echo "RM" . $b["total"]; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <br>
        <!-- Logout button -->
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>


    <!-- ========================== CLIENT-SIDE EMAIL VALIDATION ========================== -->
     
    <script>
        // Get the date input and prevent past dates
        const dateInput = document.querySelector("input[name='date']");
        const today = new Date();
        const formattedDate = today.toISOString().split("T")[0]; // Format: YYYY-MM-DD
        dateInput.setAttribute("min", formattedDate);
        dateInput.value = formattedDate;

        // Get the time input and set default time to +1 hour
        const timeInput = document.querySelector("input[name='time']");
        const oneHourLater = new Date(today.getTime() + 60 * 60 * 1000);
        const hours = oneHourLater.getHours().toString().padStart(2, '0');
        const minutes = oneHourLater.getMinutes().toString().padStart(2, '0');
        timeInput.value = `${hours}:${minutes}`; // Default +1hr time

        // ========== EMAIL VALIDATION ==========
        document.querySelector("form").addEventListener("submit", function (e) {
            const emailInput = document.querySelector("input[name='email']");
            const emailValue = emailInput.value.trim();
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(emailValue)) {
                e.preventDefault();
                alert("Please enter a valid email address!");
                emailInput.focus();
            }
        });
    </script>

</body>

</html>