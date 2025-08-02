<?php
session_start();
include('includes/dbconnect.php');
include('includes/header.php');
?>

<div class="container mt-4">
    <h2 class="title has-text-centered has-text-dark">All Tour Packages</h2>
    <div class="columns is-multiline">
        <?php
        // This query fetches all packages starting from the 7th entry
        $sql = "SELECT * FROM packages LIMIT 18446744073709551615 OFFSET 6";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $imgSrc = !empty($row['image']) ? '/tms/assets/images/' . htmlspecialchars($row['image']) : '/tms/assets/images/default.jpg';

                echo '<div class="column is-full">';
                echo '<div class="card tms-card">';
                echo '<div class="card-content">';
                echo '<div class="media">';
                echo '<div class="media-left">';
                echo '<figure class="image is-128x128">';
                echo '<img class="tms-package-image" src="' . $imgSrc . '" alt="Package Image">';
                echo '</figure>';
                echo '</div>';
                echo '<div class="media-content">';
                echo '<p class="title is-4 has-text-dark">' . htmlspecialchars($row['package_name']) . '</p>';
                echo '<p class="subtitle is-6 has-text-success">Package Type: ' . htmlspecialchars($row['package_type']) . '</p>';
                echo '<p>Package Location: ' . htmlspecialchars($row['location']) . '</p>';
                echo '<p>Features: ' . htmlspecialchars($row['features']) . '</p>';
                echo '</div>';
                echo '<div class="media-right has-text-right">';
                echo '<p class="tms-price has-text-success">USD ' . htmlspecialchars($row['price']) . '</p>';
                echo '<a class="button is-success" href="/tms/package_details.php?id=' . $row['id'] . '">Details</a>';
                echo '</div>';
                echo '</div>'; // media
                echo '</div>'; // card-content
                echo '</div>'; // card
                echo '</div>'; // column
            }
        } else {
            echo '<p>No more packages available.</p>';
        }
        ?>
    </div>
</div>

<section class="tms-why-choose-us">
    <div class="container">
        <h2 class="title has-text-centered has-text-dark">Why Choose Us?</h2>
        <div class="columns is-multiline is-centered">
            <div class="column is-one-third tms-why-choose-us-item">
                <img src="/tms/assets/images/f5be99c2-297c-471a-9dea-559a9f2cd7e8.jpeg" alt="Travel Icon">
                <p class="subtitle is-5 has-text-dark">Easy and Reliable Travel</p>
                <p>We provide seamless travel options and ensure a smooth journey for all our customers.</p>
            </div>
            <div class="column is-one-third tms-why-choose-us-item">
                <img src="/tms/assets/images/Calendar vector illustration flat cartoo….jpeg" alt="Booking Icon">
                <p class="subtitle is-5 has-text-dark">Flexible Booking</p>
                <p>Our booking system allows you to easily manage and modify your travel dates.</p>
            </div>
            <div class="column is-one-third tms-why-choose-us-item">
                <img src="/tms/assets/images/Men wear a mask of masculinity ~ and women wear a….jpeg" alt="App Icon">
                <p class="subtitle is-5 has-text-dark">Mobile Friendly</p>
                <p>Our website is fully responsive and can be accessed on any device, anywhere.</p>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>