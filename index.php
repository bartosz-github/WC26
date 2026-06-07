<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        table, th, td {
        border:3px solid white;
        border-collapse: collapse;
        border-radius: 10px;
        th, td {
        background-color: #cfcfcf7c;
        }
    </style>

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

<!--     <?php
        echo "Hi ... it is : " .date('d-m-y');
        echo "<br><br>";
        $groupA = array("Mexico", "South Africa", "South Korea", "Czech Republic");
        /* var_dump($groupA); */
        echo "<br>";
        echo "<strong>Group A</strong><br>";
        foreach($groupA as $team){
            echo $team . "<br>";
        }
    ?> -->
<h4>Venues</h4>
<table>
    <tr>
        <th>	Region</th>
        <th>	City</th>
        <th>	Country</th>
        <th>	Stadium</th>
        <th>	Oficial capacity</th>
        <th>	Fifa capacity</th>
        <th>	World Cup matches</th>
        <th>	Type</th>
        <th>	Opened</th>
        <th>	Time difference vs BST (hrs)</th>
        <th>	Average external daily high in June (C)</th>
    </tr>
    <tr>		
        <td>	Central	</td>
        <td>	Dallas (Texas)	</td>
        <td>	USA	</td>
        <td>	AT&T Stadium*	</td>
        <td>	94000	</td>
        <td>	70122	</td>
        <td>	9	</td>
        <td>	Retractable roof, temporary grass pitch	</td>
        <td>	2009	</td>
        <td>	-6	</td>
        <td>	33	</td>
    </tr>		
    <tr>		
        <td>	Central	</td>
        <td>	Guadalajara (Jalisco)	</td>
        <td>	Mexico	</td>
        <td>	Estadio Akron	</td>
        <td>	48000	</td>
        <td>	44330	</td>
        <td>	4	</td>
        <td>	Outdoor, permanent grass pitch	</td>
        <td>	2010	</td>
        <td>	-7	</td>
        <td>	28	</td>
    </tr>		
    <tr>		
        <td>	Central	</td>
        <td>	Houston (Texas)	</td>
        <td>	USA	</td>
        <td>	NRG Stadium*	</td>
        <td>	72000	</td>
        <td>	68311	</td>
        <td>	7	</td>
        <td>	Retractable roof, temporary grass pitch	</td>
        <td>	2002	</td>
        <td>	-6	</td>
        <td>	33	</td>
    </tr>		
    <tr>		
        <td>	Central	</td>
        <td>	Kansas City (Missouri)	</td>
        <td>	USA	</td>
        <td>	Arrowhead Stadium	</td>
        <td>	73000	</td>
        <td>	67513	</td>
        <td>	6	</td>
        <td>	Outdoor, permanent grass pitch	</td>
        <td>	1972	</td>
        <td>	-6	</td>
        <td>	30	</td>
    </tr>		
    <tr>		
        <td>	Central	</td>
        <td>	Mexico City (Ciudad de México)	</td>
        <td>	Mexico	</td>
        <td>	Estadio Azteca	</td>
        <td>	83000	</td>
        <td>	72766	</td>
        <td>	5	</td>
        <td>	Outdoor, permanent grass pitch	</td>
        <td>	1966	</td>
        <td>	-7	</td>
        <td>	24	</td>
    </tr>		
    <tr>		
        <td>	Central	</td>
        <td>	Monterrey (Nuevo León)	</td>
        <td>	Mexico	</td>
        <td>	Estadio BBVA	</td>
        <td>	53500	</td>
        <td>	50113	</td>
        <td>	4	</td>
        <td>	 Outdoor, permanent grass pitch	</td>
        <td>	2015	</td>
        <td>	-7	</td>
        <td>	34	</td>
    </tr>		
    <tr>		
        <td>	Eastern	</td>
        <td>	Atlanta (Georgia)	</td>
        <td>	USA	</td>
        <td>	Mercedes-Benz Stadium*	</td>
        <td>	75000	</td>
        <td>	67382	</td>
        <td>	8	</td>
        <td>	Retractable roof, temporary grass pitch	</td>
        <td>	2017	</td>
        <td>	-5	</td>
        <td>	30	</td>
    </tr>		
    <tr>		
        <td>	Eastern	</td>
        <td>	Boston (Massachusetts)	</td>
        <td>	USA	</td>
        <td>	Gillette Stadium	</td>
        <td>	65000	</td>
        <td>	63815	</td>
        <td>	7	</td>
        <td>	Outdoor, temporary grass pitch	</td>
        <td>	2002	</td>
        <td>	-5	</td>
        <td>	26	</td>
    </tr>		
    <tr>		
        <td>	Eastern	</td>
        <td>	Miami (Florida)	</td>
        <td>	USA	</td>
        <td>	Hard Rock Stadium	</td>
        <td>	65000	</td>
        <td>	64091	</td>
        <td>	7	</td>
        <td>	Outdoor, permanent grass pitch	</td>
        <td>	1987	</td>
        <td>	-5	</td>
        <td>	31	</td>
    </tr>		
    <tr>		
        <td>	Eastern	</td>
        <td>	New York (New Jersey)	</td>
        <td>	USA	</td>
        <td>	MetLife Stadium	</td>
        <td>	82500	</td>
        <td>	78576	</td>
        <td>	8	</td>
        <td>	Outdoor, temporary grass pitch	</td>
        <td>	2010	</td>
        <td>	-5	</td>
        <td>	27	</td>
    </tr>		
    <tr>		
        <td>	Eastern	</td>
        <td>	Philadelphia (Pennsylvania)	</td>
        <td>	USA	</td>
        <td>	Lincoln Financial Field	</td>
        <td>	69000	</td>
        <td>	65827	</td>
        <td>	6	</td>
        <td>	Outdoor, permanent grass pitch	</td>
        <td>	2003	</td>
        <td>	-5	</td>
        <td>	28	</td>
    </tr>		
    <tr>		
        <td>	Eastern	</td>
        <td>	Toronto (Ontario)	</td>
        <td>	Canada	</td>
        <td>	BMO Field	</td>
        <td>	45000	</td>
        <td>	44315	</td>
        <td>	6	</td>
        <td>	Outdoor, permanent grass pitch	</td>
        <td>	2007	</td>
        <td>	-5	</td>
        <td>	23	</td>
    </tr>		
    <tr>		
        <td>	Western	</td>
        <td>	Los Angeles (California)	</td>
        <td>	USA	</td>
        <td>	SoFi Stadium*	</td>
        <td>	70000	</td>
        <td>	69650	</td>
        <td>	8	</td>
        <td>	Indoor/outdoor hybrid, temporary grass pitch	</td>
        <td>	2020	</td>
        <td>	-8	</td>
        <td>	24	</td>
    </tr>		
    <tr>		
        <td>	Western	</td>
        <td>	San Francisco (California)	</td>
        <td>	USA	</td>
        <td>	Levi's Stadium	</td>
        <td>	71000	</td>
        <td>	69391	</td>
        <td>	6	</td>
        <td>	Outdoor, permanent grass pitch	</td>
        <td>	2014	</td>
        <td>	-8	</td>
        <td>	24	</td>
    </tr>		
    <tr>		
        <td>	Western	</td>
        <td>	Seattle (Washington)	</td>
        <td>	USA	</td>
        <td>	Lumen Field	</td>
        <td>	69000	</td>
        <td>	65123	</td>
        <td>	6	</td>
        <td>	Outdoor, temporary grass pitch	</td>
        <td>	2004	</td>
        <td>	-8	</td>
        <td>	22	</td>
    </tr>		
    <tr>		
        <td>	Western	</td>
        <td>	Vancouver (British Columbia)	</td>
        <td>	Canada	</td>
        <td>	BC Place*	</td>
        <td>	54000	</td>
        <td>	48821	</td>
        <td>	7	</td>
        <td>	Retractable roof, temporary grass pitch	</td>
        <td>	1983	</td>
        <td>	-8	</td>
        <td>	20	</td>
    </tr>		
</table>
<small>* - indoor stadium with a fixed or retractable roof with interior climate control</small>
</body>
</html>