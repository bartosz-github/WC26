<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupA">Group A:</label>
        <select id="groupA" name="Agrouplist" form="Agroupform">
            <optgroup label="groupA">               
                <option value="MEX">Mexico</option>
                <option value="RSA">South Africa</option> <!--<option value="RSA" selected>South Africa</option>-->
                <option value="KOR">Korea Republic</option>
                <option value="CZE">Czechia</option>
            </optgroup>
        </select>
    </form><br>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupB">Group B:</label>
        <select id="groupB" name="Bgrouplist" form="Bgroupform">
            <optgroup label="groupB">  
                <option value="CAN">Canada</option>
                <option value="BIH">Bosnia-Herzegovina</option>
                <option value="QAT">Qatar</option>
                <option value="SUI">Switzerland</option>
            </optgroup>
        </select>
    </form><br>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupC">Group C:</label>
        <select id="groupC" name="Cgrouplist" form="Cgroupform">
            <optgroup label="groupC">  
                <option value="BRA">Brazil</option>
                <option value="MAR">Morocco</option>
                <option value="HAI">Haiti</option>
                <option value="SCO">Scotland</option>
            </optgroup>
        </select>
    </form><br>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupD">Group D:</label>
        <select id="groupD" name="Agrouplist" form="Dgroupform">
            <optgroup label="groupD">  
                <option value="USA">USA</option>
                <option value="PAR">Paraguay</option>
                <option value="AUS">Australia</option>
                <option value="TUR">Turkey</option>
            </optgroup>
        </select>
    </form><br>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupE">Group E:</label>
        <select id="groupE" name="Egrouplist" form="Egroupform">
            <optgroup label="groupE">  
                <option value="GER">Germany</option>
                <option value="CUW">Curaçao</option>
                <option value="CIV">Ivory Coast</option>
                <option value="ECU">Ecuador</option>
            </optgroup>
        </select>
    </form><br>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupF">Group F:</label>
        <select id="groupF" name="Fgrouplist" form="Fgroupform">
            <optgroup label="groupF">  
                <option value="NED">Netherlands</option>
                <option value="JPN">Japan</option>
                <option value="SWE">Sweden</option>
                <option value="TUN">Tunisia</option>
            </optgroup>
        </select>
    </form><br>
        <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupG">Group G:</label>
        <select id="groupG" name="Ggrouplist" form="Ggroupform">
            <optgroup label="groupG">  
                <option value="BEL">Belgium</option>
                <option value="EGY">Egypt</option>
                <option value="IRN">Iran</option>
                <option value="NZL">New Zealand</option>
            </optgroup>
        </select>
    </form><br>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupH">Group H:</label>
        <select id="groupH" name="Hgrouplist" form="Hgroupform">
            <optgroup label="groupH">  
                <option value="ESP">Spain</option>
                <option value="CPV">Cape Verde</option>
                <option value="KSA">Saudi Arabia</option>
                <option value="URU">Uruguay</option>
            </optgroup>
        </select>
    </form><br>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupI">Group I:</label>
        <select id="groupI" name="Igrouplist" form="Igroupform">
            <optgroup label="groupI">  
                <option value="FRA">France</option>
                <option value="SEN">Senegal</option>
                <option value="IRQ">Iraq</option>
                <option value="NOR">Norway</option>
            </optgroup>
        </select>
    </form><br>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupJ">Group J:</label>
        <select id="groupJ" name="Jgrouplist" form="Jgroupform">
            <optgroup label="groupJ">  
                <option value="ARG">Argentina</option>
                <option value="ALG">Algeria</option>
                <option value="AUT">Austria</option>
                <option value="JOR">Jordan</option>
            </optgroup>
        </select>
    </form><br>
    <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupK">Group K:</label>
        <select id="groupK" name="Kgrouplist" form="Kgroupform">
            <optgroup label="groupK">  
                <option value="POR">Portugal</option>
                <option value="COD">Congo DR</option>
                <option value="UZB">Uzbekistan</option>
                <option value="COL">Colombia</option>
            </optgroup>
        </select>
    </form><br>
        <form> <!--<form action="/action_page.php" id="carform">-->
        <label for="groupL">Group L:</label>
        <select id="groupL" name="Lgrouplist" form="Lgroupform">
            <optgroup label="groupL">  
                <option value="ENG">England</option>
                <option value="CRO">Croatia</option>
                <option value="GHA">Ghana</option>
                <option value="PAN">Panama</option>
            </optgroup>
        </select>
    </form><br>

    <?php
        echo "Hi ... it is : " .date('d-m-y');
        echo "<br><br>";
        $groupA = array("Mexico", "South Africa", "South Korea", "Czech Republic");
        /* var_dump($groupA); */
        echo "<br>";
        echo "<strong>Group A</strong><br>";
        foreach($groupA as $team){
            echo $team . "<br>";
        }
    ?>
</body>
</html>