<?php
include_once "scripts/checklogin.php";
include_once "include/header.php";

if (!check()) {
    header('Location: logout.php');
    exit();
}

$provider = $_SESSION['user'];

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

<style>
        body {
            background-color: white; /* Change the background color to white */
        }
    </style>
    
<div class="container" style="margin-top: 30px; margin-bottom: 60px;">
    <div class="card">
        <div class="card-body">
            <div class="card-title">
                <h3 class="text-center">Update Marriage Hall Information</h3>
            </div>
            <hr>

            <form action="scripts/updatehall.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="">Name</label>
                    <input value="<?= $provider->name; ?>" id="name"
                        name="name" type="text" class="form-control" placeholder="Name" required>
                </div>

                <div class="form-group">
                    <label for="">Contact No.</label>
                    <input value="<?= $provider->contact; ?>"
                        id="contact" name="contact" type="text" class="form-control" placeholder="Contact"
                        minlength="10" maxlength="10" required>
                </div>

                <div class="form-group">
                    <label for="">Address Line 1</label>
                    <input value="<?= $provider->adder1; ?>"
                        id="adder1" name="adder1" type="text" class="form-control" placeholder="Enter Address line-1"
                        required>
                </div>

                <div class="form-group">
                    <label for="">Address
                        Line 2</label>
                    <input value="<?= $provider->adder2; ?>"
                        id="adder2" name="adder2" type="text" class="form-control" placeholder="Enter Address line-2"
                        required>
                </div>

                <div class="form-group">
                    <label for="">City</label>
                    <select value="<?= $provider->city; ?>"
                        class="form-control" name="city" id="city">
                        <?php foreach ($cities as $city) : ?>
                        <option value="<?= $city ?>"> <?= $city ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-2 text-center">
                            <img style=" height: 100px;"
                                src="images/<?= $provider->photo; ?>">
                            <div class="text-center">Old Photo</div>
                        </div>
                        <div class="col">
                            <label for="">New Photo</label>
                            <input id="photo" name="photo" type="file" class="form-control-file"
                                placeholder="Select Photo 1" required>
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 15px;">
                    <label for="">Description</label>
                    <textarea name="descr" id="descr" class="form-control" cols="30" rows="5"
                        placeholder="Add Discription About Your Hall"
                        required><?= $provider->descr; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="">Password</label>
                    <input value="<?= $provider->password; ?>"
                        id="password" name="password" type="password" class="form-control"
                        placeholder="Enter 6 Charectar Password" minlength="4" required>
                </div>

                <div class="form-group col-5">
            <label for="">Who's Required</label>
            <select class="form-control" name="profession" id="profession">
                <option value="" disabled selected>Select your Choice</option> <!-- Placeholder option -->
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
        	<option value="painter">Painter and Wall Decor</option>
        	<option value="tutor">Personal Tutor</option>
        	<option value="plumber">Plumber</option>
        	<option value="septic tank">Septic Tank Service</option>
        	<option value="security">Security Service</option>
        	<option value="senior care">Senior Care and Assisted Living</option>
        	<option value="tailor service">Tailoring and Alteration</option>
        	<option value="veterinarian">Veterinarian</option>	
            </select>
        </div>

                <button style="margin-top: 20px;" class="btn btn-success btn-block" type="submit" name="register"
                    id="register">Update</button>
            </form>

        </div>
    </div>
</div>

<?php include_once "./include/footer.php";
