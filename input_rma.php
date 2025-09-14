<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RMA</title>

    <!-- Styles & Scripts -->
    <link href="calendar.css" rel="stylesheet" type="text/css">
    <script src="libs/jquery.min.js"></script>
    <script src="libs/calendar.js" type="text/javascript"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#myForm input').keydown(function (e) {
                if (e.keyCode == 13) {
                    const inputs = $(':input');
                    const idx = inputs.index(this) + 1;
                    if (inputs.eq(idx).attr('type') === 'submit') return true;
                    inputs.eq(idx).focus();
                    return false;
                }
            });
        });

        function showText(num) {
            const remarks = document.getElementById('remarks');
            if (remarks) {
                remarks.style.display = num === 0 ? 'none' : 'block';
            }
        }
    </script>

    <style>
        body {
            background-image: url('picture/backgrounds.jpg');
            background-position: center center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #333;
        }

        li {
            float: left;
        }

        li a, .dropbtn {
            display: inline-block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        li a:hover, .dropdown:hover .dropbtn {
            background-color: red;
        }

        li.dropdown {
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        table {
            border-collapse: collapse;
            width: 80%;
        }

        th, td {
            padding: 4px;
            font-size: 90%;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <ul>
        <li><a href="index.php">HOME</a></li>
    </ul>

    <br>

    <!-- Form -->
    <form name="myForm" id="myForm" method="post" action="simpan_rma.php" onsubmit="return validateForm()">
        <table border="0">
            <thead>
                <tr>
                    <th colspan="2" height="20" align="center"><b>DATA RMA</b></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Manufacturer Part Number</td>
                    <td>: <input name="Manufacturer_part_number" type="text" id="Manufacturer_part_number"></td>
                </tr>
                <tr>
                    <td>Factory Test To Results</td>
                    <td>: <input name="Factory_test_to_results" type="text" id="Factory_test_to_results"></td>
                </tr>
                <tr>
                    <td>Other Tests</td>
                    <td>: <input name="Other_tests" type="text" id="Other_tests"></td>
                </tr>
                <tr>
                    <td>PCBA Test Results</td>
                    <td>: <input name="PCBA_test_results" type="text" id="PCBA_test_results"></td>
                </tr>
                <tr>
                    <td>Action Repair/Change</td>
                    <td>
                        <textarea rows="7" cols="25" name="Repair_actions_done" id="Repair_actions_done"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>Hacking Inspected</td>
                    <td>: <input name="Hacking_inspected" type="text" id="Hacking_inspected"></td>
                </tr>
                <tr>
                    <td>Reception Date</td>
                    <td>: <input name="Reception_date" type="text" id="Reception_date"></td>
                </tr>
                <tr>
                    <td>Communication of RMA Report to WL</td>
                    <td>: <input name="Communication_of_the_RMA_report_to_WL" type="text" id="Communication_of_the_RMA_report_to_WL"></td>
                </tr>
                <tr>
                    <td>Comments Manufacturer</td>
                    <td>
                        <textarea rows="7" cols="25" name="Comments_manufacturer" id="Comments_manufacturer"></textarea>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td height="50" align="center">
                        <input type="submit" name="Submit" value="Simpan">
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Calendar -->
        <table id="calendarTable">
            <thead>
                <tr>
                    <td align="center">
                        <a href="#" onclick="closeCalender();"><font color="#003333" size="1">X</font></a>
                    </td>
                    <td colspan="4" align="center">
                        <select onchange="showCalenderBody(createCalender(document.getElementById('selectYear').value, this.selectedIndex, false));" id="selectMonth">
                            <option value="0">Jan</option>
                            <option value="1">Feb</option>
                            <option value="2">Mar</option>
                            <option value="3">Apr</option>
                            <option value="4">May</option>
                            <option value="5">Jun</option>
                            <option value="6">Jul</option>
                            <option value="7">Aug</option>
                            <option value="8">Sep</option>
                            <option value="9">Oct</option>
                            <option value="10">Nov</option>
                            <option value="11">Dec</option>
                        </select>
                    </td>
                    <td colspan="2" align="center">
                        <select onchange="showCalenderBody(createCalender(this.value, document.getElementById('selectMonth').selectedIndex, false));" id="selectYear">
                            <!-- Years injected dynamically -->
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Sun</th>
                    <th>Mon</th>
                    <th>Tue</th>
                    <th>Wed</th>
                    <th>Thu</th>
                    <th>Fri</th>
                    <th>Sat</th>
                </tr>
            </thead>
            <tbody id="calendar"></tbody>
        </table>
    </form>

</body>
</html>
