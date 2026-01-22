<?php
date_default_timezone_set("Asia/Manila");
$yr = date("Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRK Flight Schedules</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>Clark Flights - INTL & DME</header>
<h1>Domestic Flights</h1>

<section class="carousel" mask>
    <article>
        <img src="https://media.istockphoto.com/id/1499946423/photo/aerial-view-of-cebu-city.jpg?s=612x612&w=0&k=20&c=icFW841BX4LkKRILA_p8jOLcMYcaeMOGGA-LCisN-oM=" alt="Is a flight really worth it for their Lechon?">
        <div>
            <h2>Clark → Cebu</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+1 hour 30 minutes")); ?></h3>
            <p>This flight will take approx 1 hour and 30 minutes</p>
        </div>
    </article>

    <article>
        <img src="https://media.istockphoto.com/id/628617768/photo/underwater-cave.jpg?s=612x612&w=0&k=20&c=jj1e-3IceQO7-sLBszDqCFzgo4PgT0-y425wOtlKa00=" alt="Dili ba kinahanglan ang usa ka submarino aron makaabut didto?">
        <div>
            <h2>Clark → Kuweba ni Bakunawa</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+2 hours")); ?></h3>
            <p>This flight will take some time... If the plane can even reach the Ocean Depths</p>
        </div>
    </article>

    <article>
        <img src="https://media.istockphoto.com/id/1168081121/photo/molo-church-of-iloilo-province-in-the-the-philippines.jpg?s=612x612&w=0&k=20&c=wfFl3KR6M3ViWQXEFobCN3pQCID7gnYj4FieViMbDcM=" alt="I just found out... City of Love?">
        <div>
            <h2>Clark → Iloilo</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+1 hour 15 minutes")); ?></h3>
            <p>This flight will take approx 1 hour and 15 minutes</p>
        </div>
    </article>

    <article>
        <img src="https://www.shutterstock.com/image-photo/turquoise-waters-pristine-sands-beauty-600nw-2505265429.jpg" alt="BAKASYONNNN HERE PLEASEE">
        <div>
            <h2>Clark → Coron</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+1 hour 20 minutes")); ?></h3>
            <p>This flight will take approx 1 hour and 20 minutes</p>
        </div>
    </article>

    <article>
        <img src="https://www.thepoortraveler.net/wp-content/uploads/2011/07/The-Ruins.jpg" alt="City of Smiles, according to Google">
        <div>
            <h2>Clark → Bacolod</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+2 hours 20 minutes")); ?></h3>
            <p>This flight will take approx 2 hours</p>
        </div>
    </article>

    <article>
        <img src="https://media.istockphoto.com/id/1124413660/photo/famous-chocolate-hills-aerial-drone-view-bohol-island-philippines.jpg?s=612x612&w=0&k=20&c=IiQfA8muWVE444GhUgzNIKNMqUugupC0d-ZmNHPccOo=" alt="Obviously Chocolate Hills.">
        <div>
            <h2>Clark → Bohol</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+2 hours 30 minutes")); ?></h3>
            <p>This flight will take approx 2 hours and 30 minutes</p>
        </div>
    </article>
</section>


<h1>International Flights</h1>

<section class="carousel" mask reverse>
    <article>
        <img src="https://images.unsplash.com/photo-1549693578-d683be217e58?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8dG9reW98ZW58MHx8MHx8fDA%3D" alt="Became one of the top tourist destinations post-pandemic for some reason.">
        <div>
            <h2>Clark → Tokyo</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+4 hours")); ?></h3>
            <p>This flight will take approx 4 hours</p>
        </div>
    </article>

    <article>
        <img src="https://plus.unsplash.com/premium_photo-1661936414165-3039a8d906f9?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8c2VvdWx8ZW58MHx8MHx8fDA%3D" alt="I assume this one's because of Kpop and Kdramas.">
        <div>
            <h2>Clark → Seoul</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+3 hours 45 minutes")); ?></h3>
            <p>This flight will take approx 3 hours and 45 minutes</p>
        </div>
    </article>

    <article>
        <img src="https://img.freepik.com/free-photo/merlion-statue-cityscape-singapore_335224-666.jpg" alt="Everyone that's been here has a picture with the Merlion">
        <div>
            <h2>Clark → Singapore</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+3 hours 30 minutes")); ?></h3>
            <p>This flight will take approx 3 hours and 30 minutes</p>
        </div>
    </article>

    <article>
        <img src="https://media.istockphoto.com/id/535455441/photo/view-of-sydney-harbour-australia.jpg?s=612x612&w=0&k=20&c=o7qSiUvYzMp94lYYb7R1ZUAMcEG54byX0bU3UY1z2sQ=" alt="AUSSIE">
        <div>
            <h2>Clark → Sydney</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+8 hours")); ?></h3>
            <p>This flight will take approx 8 hours. Sleeping during the flight is recommended.</p>
        </div>
    </article>

    <article>
        <img src="https://images.pexels.com/photos/1470502/pexels-photo-1470502.jpeg" alt="Rich people gather here for some reason">
        <div>
            <h2>Clark → Dubai</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+9 hours")); ?></h3>
            <p>This flight will take approx 9 hours. Sleeping during the flight is recommended.</p>
        </div>
    </article>

    <article>
        <img src="https://strangelandia.wordpress.com/wp-content/uploads/2013/11/neverland.jpg" alt="Maybe Captain Hook can help?">
        <div>
            <h2>Clark → Neverland</h2>
            <h3>Departure: <?php echo date("h:i A"); ?></h3>
            <h3>Arrival: <?php echo date("h:i A", strtotime("+24 hours")); ?></h3>
            <p>This flight will need Peter Pan. ESTIMATED FLIGHT DURATION: <b><i>UNAVAILABLE</i></b></p>
        </div>
    </article>
</section>


<footer class="footer">
    <p>
        Yabut, Clarence Matthew F. | WD-201 | &copy; <?php echo $yr; ?>
    </p>
</footer>

</body>
</html>