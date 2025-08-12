<?php
session_start();
require 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php'; 
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['shop_name'], $_POST['shop_lat'], $_POST['shop_lon'], $_POST['customer_name'], $_POST['customer_phone'], $_POST['customer_email'])) {

    $shop_name = htmlspecialchars(trim($_POST['shop_name']));
    $shop_lat = (float) $_POST['shop_lat'];
    $shop_lon = (float) $_POST['shop_lon'];
    $customer_name = htmlspecialchars(trim($_POST['customer_name']));
    $customer_phone = htmlspecialchars(trim($_POST['customer_phone']));
    $customer_email = htmlspecialchars(trim($_POST['customer_email']));
    $pickup_address = htmlspecialchars(trim($_POST['pickup_address'] ?? ''));
    $drop_address = htmlspecialchars(trim($_POST['drop_address'] ?? ''));
    $selected_option = htmlspecialchars(trim($_POST['selected_option']));
    $bike_model = htmlspecialchars(trim($_POST['bike_model'] ?? ''));
    $bike_number = htmlspecialchars(trim($_POST['bike_number'] ?? ''));
    $bike_color = htmlspecialchars(trim($_POST['bike_color'] ?? ''));

    if ($shop_lat === false || $shop_lon === false) {
        die("<p style='color: red;'>Invalid shop location.</p>");
    }

    $order_id = rand(10000, 99999);

    // Database connection
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("<p style='color: red;'>Database connection failed: " . $conn->connect_error . "</p>");
    }

    // Insert booking details into database
     $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("<p style='color:red;'>DB connection failed.</p>");
    }
    $amount = 100; // You can modify this later with pickup logic

$stmt = $conn->prepare("INSERT INTO bookings 
(user, phone, email, shop_name, shop_lat, shop_lon, pickup_address, drop_address, selected_option, bike_model, bike_number, bike_color, amount, order_id) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssddssssssdi", 
    $customer_name, 
    $customer_phone, 
    $customer_email,
    $shop_name, 
    $shop_lat, 
    $shop_lon, 
    $pickup_address, 
    $drop_address, 
    $selected_option, 
    $bike_model, 
    $bike_number, 
    $bike_color, 
    $amount,
    $order_id
);

   $stmt->execute();
    $booking_id = $stmt->insert_id;
    $stmt->close();
    $conn->close();

    // Send Confirmation Email
    //$customer_email = "customer@example.com"; // Replace this with real email input from form

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 't2970642@gmail.com'; // Change this
        $mail->Password = 'adxb sbln odjg abpu'; // Change this (use App Password if 2FA is enabled)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('t2970642@gmail.com', 'Bike Wash Service');
        $mail->addAddress($customer_email);

        $mail->isHTML(true);
        $mail->Subject = 'Bike Wash Booking Confirmation';
        $mail->Body = "
            <h2>Booking Confirmation</h2>
            <p>Dear $customer_name,</p>
            <p>Your booking at <strong>$shop_name</strong> has been confirmed.</p>
            <p>Booking ID: <strong>$order_id</strong></p>
            <p>Thank you for choosing our service!</p>
        ";

        $mail->send();
    } catch (Exception $e) {
        error_log("Mail error: " . $mail->ErrorInfo);
    }

    // UPI Payment Setup
    $upi_id = "haransrihari533@oksbi";
    $amount = 100;
    $upi_link = "upi://pay?pa=" . urlencode($upi_id) . "&pn=" . urlencode("SRIHARIHARAN S") . "&tid=" . urlencode($order_id) . "&tr=" . urlencode($order_id) . "&tn=" . urlencode("Bike Wash Payment") . "&am=" . urlencode($amount) . "&cu=INR";
    $qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($upi_link);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
       body {
    font-family: 'Arial', sans-serif;
    background: url('img(6).jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    color: #f4f4f4; /* Lightened text color for better readability */
}

.container {
    width: 95%;
    max-width: 850px;
    background: rgba(0, 0, 0, 0.8); /* Darker background for better contrast */
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.3);
    text-align: center;
}
        h2 {
            color: #1e3a8a;
            text-align: center;
            margin-bottom: 20px;
        }
        h3 {
            color: #d4af37;
            margin-top: 20px;
            border-bottom: 2px solid #d4af37;
            padding-bottom: 5px;
        }
        p {
            font-size: 16px;
            line-height: 1.6;
            margin: 8px 0;
        }
        .details {
            padding: 10px 15px;
            background:rgb(245, 217, 127);
            border-radius: 8px;
            margin-top: 10px;
            color: black;
        }
        .qr-container {
            text-align: center;
            margin: 20px 0;
        }
        img.qr-code {
            width: 200px;
            height: 200px;
            border: 5px solid #1e3a8a;
            border-radius: 10px;
        }
        .pay-btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            font-size: 16px;
            font-weight: bold;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            transition: transform 0.2s;
        }
        .pay-btn.paid {
            background: #1e3a8a;
        }
        .pay-btn.not-paid {
            background: #d4af37;
        }
        .pay-btn:hover {
            transform: scale(1.05);
        }
        .bring-btn {
    background-color: #4CAF50;
    color: white;
    border: none;
}

.pickup-btn {
    background-color: #FF9800;
    color: white;
    border: none;
}

.bring-btn:hover {
    background-color: #45a049;
}

.pickup-btn:hover {
    background-color: #e68900;
}
.shop-details {
    padding: 10px 15px;
    background: #d0ebff; /* Light Blue */
    border-radius: 8px;
    margin-top: 10px;
    color: black;
}

.customer-details {
    padding: 10px 15px;
    background: #fff3cd; /* Light Yellow */
    border-radius: 8px;
    margin-top: 10px;
    color: black;
}
.info-wrapper {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 20px;
    margin-top: 30px;
    text-align: left;
}

.info-box {
    flex: 1 1 45%;
    padding: 20px;
    border-radius: 10px;
    background-color: #f9f9f9;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
}

.info-box h3 {
    margin-bottom: 15px;
    color: #1e3a8a;
    border-bottom: 2px solid #1e3a8a;
    padding-bottom: 5px;
}

.info-box ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
}

.info-box ul li {
    font-size: 16px;
    padding: 6px 0;
    color: #333;
}

.shop-box {
    background-color: #e3f2fd; /* light blue */
}

.customer-box {
    background-color: #fff3cd; /* light yellow */
}

/* Responsive for Mobile */
@media screen and (max-width: 768px) {
    .info-box {
        flex: 1 1 100%;
    }
}

    </style>
    <script>
        const shopLat = <?php echo $shop_lat; ?>;
    const shopLon = <?php echo $shop_lon; ?>;
    const userLat = <?php echo $_SESSION['user_lat'] ?? 0; ?>; // Store user's lat/lon in session during booking
    const userLon = <?php echo $_SESSION['user_lon'] ?? 0; ?>;
    const baseAmount = 100;
    const upiId = "haransrihari533@oksbi";
    const userName = "SRIHARIHARAN S";
    const orderId = "<?php echo $order_id; ?>";
    window.amr = 0;
    function choosePickup(option) {
    let amount = baseAmount;

        if (option === 'us') {
        const dist = calculateDistance(shopLat, shopLon, userLat, userLon);
        const pickupCost = Math.ceil(dist) * 10;
        amount += pickupCost;
        alert(`Distance: ${dist.toFixed(2)} km\nPickup charge: ₹${pickupCost}\nTotal: ₹${amount}`);

    }

    // Save pickup option ('us' or 'you') and amount to DB
    fetch("update_pickup.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `id=<?php echo $booking_id; ?>&pickup_option=${encodeURIComponent(option)}&amount=${amount}`
    }).then(res => res.text()).then(resp => {
        if (resp.trim() !== "success") {
            console.error("Pickup info update failed:", resp);
        }
    });

    const upiLink = `upi://pay?pa=${encodeURIComponent(upiId)}&pn=${encodeURIComponent(userName)}&tid=${orderId}&tr=${orderId}&tn=${encodeURIComponent("Bike Wash Payment")}&am=${amount}&cu=INR`;
    const qrCodeUrl = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(upiLink)}`;

    document.getElementById("qr-code").src = qrCodeUrl;
    document.getElementById("payment-section").style.display = "block";
}

        function updatePaymentStatus(status) {
            fetch("update_status.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "id=<?php echo $booking_id; ?>&status=" + status
            }).then(() => {
                alert("Booking confirmed! Redirecting...");
                window.location.href = "home.php";
            }).catch(error => {
                alert("Error updating payment status: " + error);
            });
        }
        
  window.onload = function () {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function (position) {
      const lat = position.coords.latitude;
      const lon = position.coords.longitude;

      const shopLat = <?php echo $shop_lat; ?>;
      const shopLon = <?php echo $shop_lon; ?>;
      const baseAmount = 100;

      // Haversine Formula
      function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
        const R = 6371; // Radius of the earth in km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = 
          Math.sin(dLat/2) * Math.sin(dLat/2) +
          Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
          Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
      }

      const distance = getDistanceFromLatLonInKm(lat, lon, shopLat, shopLon);
      const pickupCharge = Math.ceil(distance) * 10;
      const totalAmount = baseAmount + pickupCharge;
      amr = totalAmount;
      // Reverse Geocode
      const geoUrl = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`;
      fetch(geoUrl)
        .then(response => response.json())
        .then(data => {
          const address = data.display_name || "Location found";
          document.getElementById('gps-location').innerHTML = `
            📍 <strong>Your Current Location:</strong><br>${address}
            <br><br>📏 <strong>Distance:</strong> ${distance.toFixed(2)} km
            <br>💰 <strong>Total Amount:</strong> ₹${totalAmount}
          `;
          document.getElementById('gps-location').style.display = 'block';
          document.getElementById('confirmation-container').style.display = 'block';
          document.getElementById('location-loader').style.display = 'none';
          
            

          // Update QR Code with new amount
          const upiId = "haransrihari533@oksbi";
          const userName = "SRIHARIHARAN S";
          const orderId = "<?php echo $order_id; ?>";
          const upiLink = `upi://pay?pa=${encodeURIComponent(upiId)}&pn=${encodeURIComponent(userName)}&tid=${orderId}&tr=${orderId}&tn=${encodeURIComponent("Bike Wash Payment")}&am=${amr}&cu=INR`;
          const qrCodeUrl = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(upiLink)}`;
          document.querySelector(".qr-code").src = qrCodeUrl;

          // Save amount update to database
          fetch("update_pickup.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `id=<?php echo $booking_id; ?>&pickup_option=us&amount=${totalAmount}`
          }).then(res => res.text()).then(resp => {
            if (resp.trim() !== "success") console.error("DB update failed");
          });

        }).catch(() => {
          document.getElementById('gps-location').innerHTML = "❌ Failed to load address.";
        });

    }, function (error) {
      document.getElementById('gps-location').innerHTML = "❌ Location permission denied.";
      document.getElementById('confirmation-container').style.display = 'block';
      document.getElementById('location-loader').style.display = 'none';
    });
  } else {
    document.getElementById('gps-location').innerHTML = "❌ Geolocation not supported.";
    document.getElementById('confirmation-container').style.display = 'block';
    document.getElementById('location-loader').style.display = 'none';
  }
};
function showUPIQRCode() {
    document.getElementById('upi-section').style.display = 'block';
}
</script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

 
</head>
<body>

    <div class="container">
        <body>
  <div id="location-loader" style="text-align:center; font-size:18px; padding: 30px;">
    📍 Fetching your current location...
  </div>

  <div id="gps-location" style="text-align:center; display:none; padding: 10px; font-size: 18px; color: #fff;"></div>

  <div class="container" id="confirmation-container" style="display: none;">
    <!-- Your existing content starts here -->

        <h2>Booking Confirmed</h2>
        <p style="text-align: center;">Your booking at <strong><?php echo $shop_name; ?></strong> has been successfully confirmed.</p>

       <!-- Aligned Booking Details -->
<div class="info-wrapper">
    <!-- Shop Information -->
    <div class="info-box shop-box">
        <h3>🏪 Shop Details</h3>
        <ul>
            <li><strong>Shop Name:</strong> <?php echo $shop_name; ?></li>
            <li><strong>Location:</strong> 
                <a href="https://www.google.com/maps?q=<?php echo $shop_lat; ?>,<?php echo $shop_lon; ?>" 
                   target="_blank">
                    View on Google Maps
                </a>
            </li>
        </ul>
    </div>

    <!-- Customer Information -->
    <div class="info-box customer-box">
        <h3>🙍‍♂️ Customer Details</h3>
        <ul>
            <li><strong>Name:</strong> <?php echo $customer_name; ?></li>
            <li><strong>Phone:</strong> <?php echo $customer_phone; ?></li>
            <li><strong>Email:</strong> <?php echo $customer_email; ?></li>
            <?php if (!empty($drop_address)) echo "<li><strong>Drop Address:</strong> $drop_address</li>"; ?>
            <li><strong>Pickup Address:</strong> <?php echo $pickup_address; ?></li>
            <li><strong>Option Selected:</strong> <?php echo ucfirst($selected_option); ?></li>
            <li><strong>Bike Model:</strong> <?php echo $bike_model; ?></li>
            <li><strong>Bike Number:</strong> <?php echo $bike_number; ?></li>
            <li><strong>Bike Color:</strong> <?php echo $bike_color; ?></li>
        </ul>
    </div>
</div>
<strong>
        </div>
 <h3>Payment</h3>
        

        <!-- Replace your Razorpay button + script section with this -->

<!-- NET BANKING BUTTON -->
<button onclick="payViaNetBanking()" class="pay-btn paid" style="background-color: #1e90ff; color: white; padding: 12px 20px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
    🏦 Pay via Net Banking
</button>

<!-- UPI PAYMENT BUTTON (KEEP THIS UNCHANGED) -->
<button onclick="showUPIQRCode()" class="pay-btn paid">📲 UPI Payment</button>

<!-- UPI QR SECTION -->
<div id="upi-section" style="display: none; margin-top: 20px;">
    <div class="qr-container">
        <img class="qr-code" src="<?php echo $qr_code_url; ?>" alt="Scan to Pay">
        <button onclick="updatePaymentStatus('Paid')" class="pay-btn paid">✅ Pay Online</button>
    </div>
</div>

<!-- CASH ON DELIVERY -->
<button onclick="updatePaymentStatus('Not paid')" class="pay-btn not-paid">💵 Cash on Delivery</button>

<!-- Include Razorpay Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<!-- Razorpay Payment Script -->
<script>
function payViaNetBanking() {
    var options = {
        "key": "YOUR_KEY_ID",
        "amount": Math.round(amr * 100), 
        "currency": "INR",
        "name": "Bike Wash Booking",
        "description": "Net Banking Payment",
        "handler": function (response) {
            fetch("update_status.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "id=<?php echo $booking_id; ?>&status=Paid"
            }).then(() => {
                alert("Payment successful!");
                window.location.href = "home.php";
            });
        },
        "prefill": {
            "name": "<?php echo $customer_name; ?>",
            "email": "<?php echo $customer_email; ?>",
            "contact": "<?php echo $customer_phone; ?>"
        },
        "theme": {
            "color": "#1e90ff"
        },
        "method": {
            "netbanking": true,
            "upi": false,
            "card": false,
            "wallet": false
        }
    };
    var rzp = new Razorpay(options);
    rzp.open();
}
</script>



</html>

<?php
} else {
    echo "<h2>Invalid request</h2>";
}
?>
