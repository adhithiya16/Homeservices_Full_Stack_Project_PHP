<?php
include_once "./include/header.php";
include_once "./msg/login.php";
?>

<!-- Custom CSS for background, shadows, and input field animations -->
<style>
    /* Set entire page background to white */
    body {
        background-color: white;
    }

    /* Add shadow outside the login box */
    .card {
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); /* Subtle shadow for the card */
        transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth hover animation */
        border-radius: 10px; /* Rounded corners for the card */
    }

    .card:hover {
        transform: translateY(-10px); /* Lift the card slightly on hover */
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2); /* Stronger shadow on hover */
    }

    /* Input field animations */
    .form-control {
        transition: border-color 0.3s ease, box-shadow 0.3s ease; /* Smooth animation */
    }

    .form-control:focus {
        border-color: #007bff; /* Change border color on focus */
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.25); /* Soft blue glow on focus */
    }

    /* Button animation */
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.2s;
    }

    .btn-primary:hover {
        background-color: #0056b3; /* Darker blue on hover */
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); /* Stronger shadow on hover */
        transform: scale(1.05); /* Slightly enlarge button on hover */
    }

    /* Fade-in effect for form fields */
    .form-group {
        opacity: 0;
        animation: fadeIn 0.5s forwards;
    }

    .form-group:nth-child(1) {
        animation-delay: 0.2s;
    }

    .form-group:nth-child(2) {
        animation-delay: 0.4s;
    }

    @keyframes fadeIn {
        to {
            opacity: 1;
        }
    }
</style>

<div class="container" style="margin-top: 50px; width: 450px;">
    <div class="card">
        <img src="./images/Website.gif" class="card-img-top" alt="Website GIF" style="width: 200px; height: 200px; margin-left: 110px;">
        <div class="card-body">
            <div class="card-title">
                <h3 class="text-center">Service Providers Login</h3>
            </div>
            <hr>

            <form action="scripts/login.php" method="post">
                <div class="form-group">
                    <label for="contact">Registered Number</label>
                    <input id="contact"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                        name="contact" type="text" class="form-control" placeholder="Enter Your Contact No."
                        minlength="10" maxlength="10" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" class="form-control"
                        placeholder="Enter Password" minlength="4" required>
                </div>

                <button style="margin-top: 30px;" class="btn btn-block btn-primary" type="submit" name="login" id="login">Login</button>
            </form>
        </div>
    </div>
</div>

<?php include_once "./include/footer.php"; ?>
