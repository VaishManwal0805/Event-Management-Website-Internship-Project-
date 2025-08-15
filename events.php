<?php
include 'session.php';

// Initialize message variable
$message = "";

// Handle booking form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["book_event"])) {
    // Validate input
    if (empty($_POST["event_name"]) || empty($_POST["price"]) || empty($_POST["dfrom"]) || empty($_POST["fto"])) {
        $message = "All fields are required.";
    } else {
        $event_name = $_POST["event_name"];
        $price = $_POST['price'];
        $comment = $_POST['comment'];
        $date_from = $_POST['dfrom'];
        $date_to = $_POST['fto'];

        if (isset($_SESSION["user_id"])) {
            $user_id = $_SESSION["user_id"];

            // Verify the user exists
            $user_check = $conn->prepare("SELECT user_id FROM user_info WHERE user_id = ?");
            $user_check->bind_param("i", $user_id);
            $user_check->execute();
            $user_result = $user_check->get_result();

            if ($user_result->num_rows == 0) {
                $message = "Error: User account not found. Please login again.";
            } else {
                // Get event_id from events table
                $event_query = $conn->prepare("SELECT event_id, Price FROM events WHERE event_name = ? LIMIT 1");
                $event_query->bind_param("s", $event_name);
                $event_query->execute();
                $event_result = $event_query->get_result();

                if ($event_result && $event_result->num_rows > 0) {
                    $event_data = $event_result->fetch_assoc();
                    $event_id = (int) $event_data['event_id'];
                    $actual_price = $event_data['Price'];

                    // Verify price matches
                    if ($price != $actual_price) {
                        $message = "Price mismatch! The actual price is Rs$actual_price";
                    } else {
                        // Insert booking into the database
                        $sql = "INSERT INTO booking (user_id, event_id, event_name, price, date_to, date_from, comment) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("iisssss", $user_id, $event_id, $event_name, $price, $date_to, $date_from, $comment);

                        if ($stmt->execute()) {
                            header("Location: events.php?<script>alert('Booking Successful')</script>");
                            exit();
                        } else {
                            $message = "Error: " . $stmt->error;
                        }
                    }
                } else {
                    $message = "Event not found!";
                }
            }
        } else {
            // User is not logged in
            $message = "Please log in to book an event.";
            header("Location: signup.php?message=" . urlencode($message));
            exit();
        }
    }
}




// Replace your current pages query with this:
$sql = "SELECT title, slug FROM pages WHERE show_in_nav = 1 ORDER BY title";
$result = $conn->query($sql);



// Fetch all events
$sql = "SELECT * FROM events";
$result = $conn->query($sql);
$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events</title>
    <style>
        * {
            padding: 0;
            margin: 0;
        }

        body {
            overflow-x: hidden;
            position: relative;
        }

        header {
            width: 100%;
            top: 0;
            background-color: dodgerblue;
        }

        #main_logo {
            height: 72px;
            margin-top: 1px;
            margin-left: 47px;
        }

        .nav {
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 52px;
            float: right;
            font-size: 18px;
            margin-top: -76px;
            margin-right: 241px;
        }

        .nav-list {
            list-style-type: none;

        }

        a {
            color: black;
            text-decoration: none;
        }

        .hyperlink:hover {
            color: rgb(0, 30, 255);
            font-size: 19px;
        }

        .events {
            margin-top: 150px;
            display: flex;
            flex-direction: column;
            gap: 50px;
            padding: 20px;
        }

        .event {
            width: 80%;
            margin: 20px auto;
            display: flex;
            align-items: center;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            padding: 15px;
            border-radius: 8px;
            min-height: 300px;
            position: relative;
        }

        .event img {
            border-radius: 8px;
            width: 300px;
            height: 300px;
            object-fit: cover;
        }

        .description {
            padding: 20px;
            flex: 1;
        }

        .heading {
            margin-bottom: 10px;
            color: #333;
        }

        .para {
            font-size: 17px;
            line-height: 1.5;
        }

        .more-content {
            display: none;
            margin-top: 10px;
            font-size: 16px;
            color: #555;
        }

        .about-more {
            color: blue;
            cursor: pointer;
            text-decoration: underline;
            display: inline-block;
            margin-top: 10px;
        }

        .event button {
            position: absolute;
            bottom: 20px;
            right: 20px;
            width: 150px;
            font-size: 16px;
            height: 38px;
            border-radius: 12px;
            border: none;
            background-color: red;
            color: white;
            cursor: pointer;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: rgb(231, 222, 222);
            margin: 77px auto;
            padding: 30px;
            border: 1px solid #888;
            width: 400px;
            max-width: 90%;
            border-radius: 8px;
            text-align: center;
            position: relative;
        }

        .close {
            color: #aaa;
            position: absolute;
            right: 15px;
            top: 10px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        input,
        textarea {
            width: 94%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: Arial, sans-serif;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .submitbtn {
            width: 100%;
            padding: 12px;
            background: #2a6d9b;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .submitbtn:hover {
            background: #1d35d1;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
        }

        footer {
            height: 300px;
            position: relative;
            top: 171px;
            background-color: black;
            color: white;
        }

        footer .footer-content {
            display: flex;
            align-items: center;
            justify-content: space-evenly;
            gap: 185px;
            height: 157px;
        }

        @media (max-width:768px) {
            body {
                overflow-x: hidden;
                width: 947px;
                position: relative;
            }

            .nav {
                gap: 52px;
                float: right;
                margin-right: 74px;
            }

        }

        @media (max-width:1024px) {
            .nav {
                gap: 52px;
                float: right;
                margin-right: 74px;
            }
        }

        @media (max-width:1440px) {
            .nav {
                gap: 52px;
                float: right;
                margin-right: 74px;
            }
        }

        @media (max-width:1440px) {
            .nav {
                gap: 52px;
                float: right;
                margin-right: 74px;
            }

            footer {
                position: relative;
                top: 140px;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="logo"><img id="main_logo" src="images/logo-removebg-preview (1).png" alt></div>
        <ul class="nav">
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/home.php">Home</a></li>
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/about.php">About</a>
            </li>
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/events.php">Events</a>
            </li>

            <?php if (isset($_SESSION['user'])): ?>
                <!-- Show User link when session is active -->
                <li class="nav-list"><a class="hyperlink" href="profile.php">User</a></li>
                <li class="nav-list"><a class="hyperlink" href="logout.php">Logout</a></li>
            <?php else: ?>
                <!-- Show Signin link when no session -->
                <li class="nav-list"><a class="hyperlink" href="signup.php">Signup/Signin</a></li>
            <?php endif; ?>
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/admin.php">Admin</a>
            </li>
            <?php
    // Display only pages marked for navigation
    $nav_pages = $conn->query("SELECT title, slug FROM pages WHERE show_in_nav = 1 ORDER BY title");
while ($page = $nav_pages->fetch_assoc()) {
    echo '<li class="nav-list"><a href="'.$page['slug'].'">'.$page['title'].'</a></li>';
}
    ?>
        </ul>
    </header>

    <div class="events">
        <?php foreach ($events as $row): ?>
            <div class="event" id="event_id=<?php echo $row['event_id']; ?>">
                <img src="<?php echo htmlspecialchars($row['image']); ?>"
                    alt="<?php echo htmlspecialchars($row['event_name']); ?>">
                <div class="description">
                    <h1 class="heading"><?php echo htmlspecialchars($row['event_name']); ?></h1>
                    <p class="para">
                        <?php echo htmlspecialchars($row['sdescription']); ?><br>
                        <span class="more-content">
                            <?php echo htmlspecialchars($row['description']); ?><br>
                            Venue: <?php echo htmlspecialchars($row['location']); ?><br>
                            From: <?php echo htmlspecialchars($row['event_date_from']); ?><br>
                            To: <?php echo htmlspecialchars($row['event_date_to']); ?><br>
                            Price: Rs<?php echo htmlspecialchars($row['Price']); ?>
                        </span>
                        <a class="about-more" onclick="showMore(this)">More</a>
                    </p>
                </div>
                <button type="button" onclick="openModal('<?php echo htmlspecialchars($row['event_name']); ?>', '<?php echo htmlspecialchars($row['Price']); ?>', '<?php echo htmlspecialchars($row['event_date_from']); ?>', '<?php echo htmlspecialchars($row['event_date_to']); ?>')">Book Now</button>
            </div>
        <?php endforeach; ?>

        <div id="formModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <?php if (!empty($message)): ?>
                    <div class="error-message"><?php echo $message; ?></div>
                <?php endif; ?>
                <form id="bookingForm" method="POST">
                    <h1>Booking Form</h1>
                    <input type="hidden" name="event_name" id="modal-event-name">
                    <div class="form-group">
                        <label for="price">Price (Rs)</label>
                        <input type="text" name="price" id="modal-price" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="dfrom">From Date</label>
                        <input type="date" name="dfrom" id="modal-from" required>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" name="quantity" id="modal-quantity">
                    </div>
                    <div class="form-group">
                        <label for="fto">To Date</label>
                        <input type="date" name="fto" id="modal-to" required>
                    </div>
                    <div class="form-group">
                        <label for="comment">Special Requests</label>
                        <textarea name="comment" id="modal-comment"></textarea>
                    </div>
                    <button class="submitbtn" type="submit" name="book_event">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="left-side">
                <h4>About Us</h4>
                <p>Lorem ipsum dolor, sit amet <br> consectetur adipisicing elit. <br> Molestias, cum voluptatem! <br>
                    Eveniet odit perspiciatis et?</p>
            </div>
            <div class="middle" style="margin-top: 71px;">
                <p><b>Social Media</b></p>
                <br>
                <div class="list">
                    <ul style="list-style-type: none;">
                        <li><a style="color: white;" href="">Instagram</a></li>
                        <li><a style="color: white;" href="">Twitter</a></li>
                        <li><a style="color: white;" href="">LinkedIn</a></li>
                        <li><a style="color: white;" href="">Facebook</a></li>
                    </ul>
                </div>
            </div>
            <div class="right-side" style="margin-bottom: 12px;">
                <p><b>Our Location <br>
                        123 Event Street, Suite 456 <br>
                        City, State, ZIP Code <br>
                        Country</b></p>
            </div>
        </div>
    </footer>

    <script>
        function showMore(button) {
            const moreContent = button.previousElementSibling;
            if (moreContent.style.display === "none" || moreContent.style.display === "") {
                moreContent.style.display = "inline";
                button.textContent = "Less";
            } else {
                moreContent.style.display = "none";
                button.textContent = "More";
            }
        }

        function openModal(eventName, eventPrice, eventDateFrom, eventDateTo) {
            const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (!isLoggedIn) {
                window.location.href = "signup.php?message=" + encodeURIComponent("Please log in to book an event.");
                return;
            }

            const modal = document.getElementById("formModal");
            const eventNameField = document.getElementById("modal-event-name");
            const priceField = document.getElementById("modal-price");

            eventNameField.value = eventName;
            priceField.value = eventPrice;

            // Use the event's actual dates instead of default dates
            document.getElementById("modal-from").value = eventDateFrom;
            document.getElementById("modal-to").value = eventDateTo;

            modal.style.display = "block";
        }

        function closeModal() {
            document.getElementById("formModal").style.display = "none";
        }

        // Close modal when clicking outside
        window.onclick = function (event) {
            const modal = document.getElementById("formModal");
            if (event.target === modal) {
                closeModal();
            }
        }

        // Form validation
        document.getElementById("bookingForm").addEventListener("submit", function (e) {
            const fromDate = new Date(document.getElementById("modal-from").value);
            const toDate = new Date(document.getElementById("modal-to").value);

            if (fromDate >= toDate) {
                alert("End date must be after start date");
                e.preventDefault();
            }
        });
    </script>
</body>

</html>