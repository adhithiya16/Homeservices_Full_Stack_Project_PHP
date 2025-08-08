<?php
include_once "./include/header.php";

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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Services</title>
    <style>
        body {
            background-image: url('./images/location.gif');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            color: #333;
        }
        h2 {
            color: #000;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }
        hr {
            border: 1px solid #000;
            width: 100%;
            margin: 10px 0;
        }
        .container {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 20px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.8);
        }
        .table {
            background-color: #f8f9fa;
            color: #000;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }
        .table:hover {
            transform: scale(1.02);
        }
        .table th {
            background-color: #007bff;
            color: white;
        }
        .btn {
            transition: background-color 0.3s ease, transform 0.2s;
        }
        .btn:hover {
            background-color: #28a745;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="header">
    <h2 class="text-center" style="margin-top: 20px">Home Services</h2>
    <hr>
</div>

<div class="container" style="margin-top:20px; margin-bottom: 60px;">
    <img src="./images/bgpic.gif" style="width: 500px; height: auto; display: block; margin-left: auto; margin-right: auto;" class="card-img-top" alt="Worker Image">

    <br><br>

    <div class="row">
        <div class="form-group col-5">
            <label for="city">City</label>
            <select class="form-control" name="city" id="city">
                <option value="none">-- Select City --</option>
                <?php foreach ($cities as $city) : ?>
                <option value="<?= $city ?>"><?= $city ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group col-5">
            <label for="profession">Who's Required</label>
            <select class="form-control" name="profession" id="profession">
                <option value="" disabled selected>Select your Choice</option>
                <option value="auto wash">Auto Wash</option>
                <option value="autoservice">Auto Service</option>
                <option value="beauty and saloon">Beauty and Saloon</option>
                <option value="catering">Catering Service</option>
                <option value="childcare service">Childcare Service</option>
                <option value="computer repair">Computer Service</option>
                <option value="electrician">Electrician</option>
                <option value="event planning">Event Organizer</option>
                <option value="fitness trainer">Fitness Trainer</option>
                <option value="gardener">Gardener</option>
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

        <div class="form-group col-2">
            <label for="search">Action</label>
            <button id="search" class="form-control btn btn-success" type="button">Search</button>
        </div>
    </div>

    <div class="table-responsive">
        <table id="providers" class="table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Profession</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan='5'>Select city and profession..</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script src="js/jquery.js"></script>
<script>
    $(function() {
        $("#search").click(function() {
            var city = $("#city").val();
            var profession = $("#profession").val();

            if (city == "none" || profession == "none") {
                alert("Don't leave fields empty!");
                tbody = "<tr><td colspan='5'>please </td></tr>";
            } else {
                $.post('scripts/searchproviders.php', {
                    city: city,
                    profession: profession
                }, function(res) {
                    var providers = JSON.parse(res);
                    var tbody = "";

                    if (providers.failed == true) {
                        tbody = "<tr><td colspan='5'>No Service Providers found...</td></tr>";
                    } else {
                        providers.forEach(function(provider, i) {
                            tbody += "<tr>" +
                                "<td><img style='height:150px' src='images/" + provider
                                .photo +
                                "'/></td>" +
                                "<td>" + provider.name + "</td>" +
                                "<td>" + provider.adder1 + ",<br>" + provider.adder2 +
                                ",<br>" +
                                provider.city + "</td>" +
                                "<td>" + provider.profession + "</td>" +
                                "<td><a href='booking.php?provider=" + provider.id +
                                "' class='btn btn-primary btn-block'>Book</a></td>";
                        });
                    }
                    $("#providers tbody").html(tbody);
                });
            }
        });
    });
</script>

</body>
</html>
