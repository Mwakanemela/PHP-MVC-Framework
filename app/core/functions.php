<?php

function displayArray($array) {
        echo "<pre>";
        print_r($array);
        echo "</pre>";
}

function displayMessageFor2Seconds($message) {

        echo "<div id='temporary-message' class='temporary-message'>";
        echo    $message;
        echo "</div>";

        //JavaScript to remove message after 5 seconds
                //setTimeout function counts in milliseconds (5000ms = 5s)
        echo '<script>
                setTimeout(function() {
                        document.getElementById("temporary-message").style.display = "none";
                }, 2000);
              </script>';
}

function escapeBeingHacked($string) {
        return htmlspecialchars($string);
}