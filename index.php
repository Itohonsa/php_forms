
    <?php

    $time = date('H:i, F j, Y');
        echo '
        <form method ="POST">
        <fieldset>
        <input type="text" name="userName" placeholder="Full name">
        <input type="text" name="userEmail" placeholder="Email">
        <input type="text" name="userAddress" placeholder="House address">
        <input type="number" name="userPhoneNumber" placeholder="Mobile Telephone Number">
        <input type= "hidden" name="userTime" value = "'.$time.'">
        <br><input type="submit" name="form1">
        </fieldset>
        </form>
        ';

    ?>

    <?php
        $cont1 = false;
        // Name validation.
        if (!empty($_POST['userName'])) {
            $userName = $_POST['userName'];
        }else{
            $userName = NULL;
            echo '<p>You must enter a valid name</p>';
        }

        // Email validation.
        if (!empty($_POST['userEmail'])) {
            $userEmail = $_POST['userEmail'];
            $emailRegex = '/^[a-zA-Z0-9+_.-]+@[a-zA-Z0-9.-]+$/';

            if (!preg_match($emailRegex, $userEmail)) {
                $userEmail = NULL;
                echo'<p>You must enter a valid email</p>';
            }
        }else{
            $userEmail = NULL;
            echo'<p>You must enter an email</p>';
        }
        
        // Address validation.
        if (!empty($_POST['userAddress'])) {
            $userAddress = $_POST['userAddress'];
        }else{
            $userAddress = NULL;
            echo'<p> You must enter a valid address';
        }

        // Mobile Telephone number validation.
        if (!empty($_POST['userPhoneNumber'])) {
            $userPhoneNumber = $_POST['userPhoneNumber'];
        }else{
            $userPhoneNumber = NULL;
            echo'<p>You must enter a valid phone number</p>';
        }

        if (!empty($_POST['userTime'])) {
            $userTime = $_POST['userTime'];
        }else{
            $userTime = NULL;
        }

        if ((isset($userName) && (isset($userEmail)) && (isset($userAddress)) && (isset($userPhoneNumber)) && (isset($userTime)))) {
            $cont1 = true;
                echo "Username: $userName.<br>
                User's email: $userEmail.<br>
                User's address: $userAddress.<br>
                User's mobile: $userPhoneNumber.<br>
                Time: $userTime.
            ";
        }

        // if cont1 {

        // }

    ?>