<?php include_once "./include/header.php"; ?>

<style>
    body {
        background-color: white; /* Set the background to white */
    }

    .container {
        background-color: #f9f9f9; /* Light gray background for the form container */
        border-radius: 10px; /* Rounded corners */
        padding: 20px; /* Add some padding */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Enhanced shadow for depth */
        transition: box-shadow 0.3s ease; /* Transition for shadow on hover */
    }

    .container:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3); /* Shadow on hover */
    }

    .card-title {
        animation: fadeIn 1s ease; /* Animation for title */
    }

    .form-group {
        opacity: 0; /* Initially hide form groups */
        animation: slideIn 0.5s forwards; /* Animation for form groups */
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes slideIn {
        from {
            transform: translateY(-20px); /* Slide in from above */
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Adding delay for each form group animation */
    .form-group:nth-child(1) {
        animation-delay: 0.3s; /* First form group */
    }
    .form-group:nth-child(2) {
        animation-delay: 0.4s; /* Second form group */
    }
    .form-group:nth-child(3) {
        animation-delay: 0.5s; /* Third form group */
    }
    .form-group:nth-child(4) {
        animation-delay: 0.6s; /* Fourth form group */
    }
    .form-group:nth-child(5) {
        animation-delay: 0.7s; /* Fifth form group */
    }
    .form-group:nth-child(6) {
        animation-delay: 0.8s; /* Sixth form group */
    }
    .form-group:nth-child(7) {
        animation-delay: 0.9s; /* Seventh form group */
    }
    .form-group:nth-child(8) {
        animation-delay: 1.0s; /* Eighth form group */
    }

    /* Button animations */
    .btn {
        opacity: 0; /* Initially hide button */
        animation: fadeIn 1s forwards; /* Animation for button */
        animation-delay: 1.1s; /* Delay for button animation */
        transition: background-color 0.3s ease, transform 0.3s ease; /* Transition for hover effect */
    }

    .btn:hover {
        background-color: #0056b3; /* Darker blue on hover */
        transform: scale(1.05); /* Slightly enlarge button on hover */
    }
</style>

<?php
$cities = [
    "Springfield", "Riverdale", "Hilltop", "Mapleton", "Brookfield", 
    "Greenville", "Fairview", "Bayside", "Copperfield", "Cedarwood", 
    "Meadowland", "Shady Grove", "Silverlake", "Sunnyvale", "Woodland", 
    "Redwood City", "Crescent City", "Lakeside", "Hillsborough", "Oakridge", 
    "Pinehill", "Mountainview", "Glenwood", "Starview", "Lakewood", 
    "Evergreen", "Cloudcrest", "Rosewood", "Bridgetown", "Southgate", 
    "Springvale", "Crystal Bay", "Maple Valley", "Westfield", "Goldfield", 
    "Harmony", "Briarwood", "Pine Valley", "Blue Ridge", "Sandstone", 
    "Oceanview", "Sunnyridge", "Riverside", "Fernwood", "Hillcrest", 
    "Newport", "Clearwater", "Valley Forge", "Bayview", "Sunnybank", 
    "Eastwood", "Westwood", "Northgate", "Southview", "Elmwood", 
    "Lakeshore", "Cedar Creek", "Starlight", "Harveston", "Mountain Ridge", 
    "Sunset Valley", "Horizon City", "Golden Valley", "Windy Hill", "Orchard Grove", 
    "Sunny Hills", "Hillview", "Northwood", "Lakewood Estates", "Shoreline", 
    "Creekside", "Timberline", "Palm Grove", "Sunrise", "Ocean Grove", 
    "Summerfield", "Rocky Point", "Sierra Vista", "Canyon Creek", "Aspen Hill", 
    "Wildflower", "Bluebell", "Amberwood", "Clear Springs", "Riverbend"
];
?>
<?php include_once "msg/register.php"; ?>
<div class="container" style="margin-top: 30px; max-width: 800px; margin-bottom: 60px;">
    <div class="card">
        <div class="card-body">
            <div class="card-title">
                <h3 class="text-center">Register as Service Provider</h3>
            </div>
            <hr>

            <form action="scripts/register.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="">Name</label>
                    <input id="name" name="name" type="text" class="form-control" placeholder="Enter your Name in Uppercase" required>
                </div>

                <div class="form-group">
                    <label for="">Contact No.</label>
                    <input id="contact"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                        name="contact" type="text" class="form-control" placeholder="Enter your Contact number" minlength="10"
                        maxlength="10" required>
                </div>

                <div class="form-group">
                    <label for="">Address Line 1</label>
                    <input id="adder1" name="adder1" type="text" class="form-control" placeholder="Enter your Building number/Street name/Area name"
                        required>
                </div>

                <div class="form-group">
                    <label for="">Address Line 2</label>
                    <input id="adder2" name="adder2" type="text" class="form-control" placeholder="Enter your Town name/Village name/Country & Pincode"
                        required>
                </div>

                <div class="form-group">
                    <label for="city">City</label>
                    <select class="form-control" name="city" id="city">
                        <option value="" disabled selected>Select a city</option> <!-- Placeholder option -->
                        <?php foreach ($cities as $city) : ?>
                            <option value="<?= $city ?>"> <?= $city ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">Photo (Should be in White Background)</label>
                    <input id="photo" name="photo" type="file" class="form-control-file" placeholder="Select Photo 1"
                        required>
                </div>

                <div class="form-group">
                    <label for="">Add Description (Age, Skilled domain, Working Hours, Average charge, Languages Known)</label>
                    <textarea name="descr" id="descr" class="form-control" cols="30" rows="5"
                        placeholder="Tell us about yourself..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="">Password</label>
                    <input id="password" name="password" type="password" class="form-control"
                        placeholder="Enter 6 Character Password" minlength="4" required>
                </div>

                <div class="form-group">
                    <label for="profession">Profession</label>
                    <select class="form-control" name="profession" id="profession">
                        <option value="" disabled selected>Select a profession</option> <!-- Placeholder option -->
                        <option value="auto wash">Auto Wash</option>
                        <option value="autoservice">Auto Service</option>
                        <option value="beauty and saloon">Beauty and Saloon</option>
                        <option value="catering">Catering Service</option>
                        <option value="childcare service">Childcare Service</option>
                        <option value="computer repair">Computer Service</option>
                        <option value="electrician">Electrician</option>
                        <option value="event planning">Event Organizer</option>
                        <option value="fitness trainer">Fitness Trainer</option>
                        <option value="garderner">Gardener</option>
                        <option value="housemaid">House Maid</option>
                        <option value="home medic">Home Visit Doctor</option>
                        <option value="laundry">Laundry</option>
                        <option value="massage">Massage Therapy</option>
                        <option value="mobile">Mobile Repairer</option>
                        <option value="packers&movers">Packers and Movers</option>
                        <option value="photographer">Photographer</option>
                        <option value="plumber">Plumber</option>
                        <option value="tuition">Tuition Teacher</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>
        </div>
    </div>
</div>

<?php include_once "./include/footer.php"; ?>
