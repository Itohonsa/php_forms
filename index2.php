<?php
    echo '
        <form method="POST">
        <fieldset>
            Beginner-><input type="radio" name="choice" value="Beginner">
            Intermediate-><input type="radio" name="choice" value="Intermediate">
            Advanced-><input type="radio" name="choice" value="Advanced">
            <br><input type="submit" name="form2">
        </fieldset>
        </form>
    ';
    $cont = true;
    if (isset($_POST['choice'])) {
        $choice = $_POST['choice'];
        $cont = true;
    }else{
        $choice = NULL;
        $cont = false;
        echo 'You must choose one';
    }

    if ($cont) {echo "User has chosen $choice computing course";}
?>