<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Status - Passage Airlines</title>
    <style>
       
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
            background-size: cover;
            color: #f0f0f0;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            color: #fbbf24;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .flight-table-container {
            overflow-x: auto;
            margin-bottom: 3rem;
            background: rgba(0, 0, 0, 0.8);
            border-radius: 12px;
            padding: 1rem;
            backdrop-filter: blur(10px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            white-space: nowrap;
        }

        th {
            background: rgba(30, 30, 30, 0.9);
            font-weight: 600;
            color: #fbbf24;
        }

        tr:hover {
            background: rgba(255,255,255,0.05);
        }

        .status-on-time {
            color: #10b981;
            font-weight: bold;
        }

        .status-delayed {
            color: #f59e0b;
            font-weight: bold;
        }

        .status-boarding {
            color: #3b82f6;
            font-weight: bold;
        }

        .search-form {
            background: rgba(0, 0, 0, 0.8);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .search-form label {
            display: block;
            margin-bottom: 1rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: #fbbf24;
        }

        .search-input-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        input[type="text"] {
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            min-width: 200px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            outline: none;
            background: white;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
        }

        .btn {
            background-color: #2563eb;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: #1e40af;
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: #059669;
        }

        .btn-success:hover {
            background-color: #047857;
        }

        .flight-info {
            background: rgba(0, 0, 0, 0.8);
            padding: 2rem;
            border-radius: 12px;
            margin-top: 2rem;
            backdrop-filter: blur(10px);
            display: none;
        }

        .flight-info h3 {
            color: #fbbf24;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #fbbf24;
            padding-bottom: 0.5rem;
        }

        .flight-info p {
            margin: 1rem 0;
            font-size: 1.1rem;
        }

        .flight-info strong {
            color: #fbbf24;
            min-width: 180px;
            display: inline-block;
        }

        .back-btn {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
            margin-bottom: 2rem;
        }

        .back-btn:hover {
            background-color: #1e40af;
        }

        
        @media (max-width: 768px) {
            .flight-table-container {
                padding: 0.5rem;
            }

            th, td {
                padding: 0.5rem;
                font-size: 0.875rem;
            }

            .search-input-group {
                flex-direction: column;
                gap: 1rem;
            }

            input[type="text"] {
                width: 100%;
                min-width: auto;
            }

            .btn {
                width: 100%;
            }

            .flight-info {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem 0.5rem;
            }

            th, td {
                padding: 0.4rem;
                font-size: 0.8rem;
            }

            .search-form {
                padding: 1.5rem;
            }
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>
    <div class="container">
        <a href="userprofile.php" class="back-btn">← Back to Profile</a>
        <h1>Passage Flight Status</h1>

        <div class="search-form">
            <label for="flightnumber">Check Flight Status by Flight Number:</label>
            <div class="search-input-group">
                <input type="text" id="flightnumber" placeholder="Enter flight number (e.g., PA101)" />
                <button type="button" class="btn" onclick="pullFlightInfo()">Check Status</button>
            </div>
        </div>

        <div class="flight-table-container">
            <table>
                <thead>
                    <tr>
                        <th>Flight Number</th>
                        <th>Airline</th>
                        <th>Destination</th>
                        <th>Scheduled Departure</th>
                        <th>Estimated Departure</th>
                        <th>Status</th>
                        <th>Gate</th>
                        <th>Terminal</th>
                        <th>Plane Model</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
            <?php
            $db=new PDO('sqlite:flightStatus.sqlite');
            $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $createQuery="
            CREATE TABLE IF NOT EXISTS flightStatus(
            FlightNumber TEXT NOT NULL UNIQUE,
            Airline TEXT NOT NULL,
            Destination TEXT NOT NULL,
            SchDeparture TEXT NOT NULL,
            EstDeparture TEXT NOT NULL,
            Status TEXT NOT NULL,
            Gate TEXT NOT NULL,
            Terminal TEXT NOT NULL,
            PlaneModel TEXT NOT NULL,
            Remarks TEXT NOT NULL
            )";

            $db->exec($createQuery);

            $querry=$db->prepare("SELECT * FROM flightStatus");

            $querry->execute();

            $flights=[];

            while($result=$querry->fetch(PDO::FETCH_ASSOC)){
                echo "<tr>";
                echo "<td>".$result['FlightNumber']."</td>";
                echo "<td>".$result['Airline']."</td>";
                echo "<td>".$result['Destination']."</td>";
                echo "<td>".$result['SchDeparture']."</td>";
                echo "<td>".$result['EstDeparture']."</td>";
                echo "<td>".$result['Status']."</td>";
                echo "<td>".$result['Gate']."</td>";
                echo "<td>".$result['Terminal']."</td>";
                echo "<td>".$result['PlaneModel']."</td>";
                echo "<td>".$result['Remarks']."</td>";
                echo "</tr>";

                $flightNumber=$result['FlightNumber'];

                $flights[$flightNumber]=[
                    "Airline"=>$result['Airline'],
                    "Route"=>"New York -> ".$result['Destination'],
                    "ScheduleDeparture"=>$result['SchDeparture'],
                    "EstimatedDeparture"=>$result['EstDeparture'],
                    "FlightStatus"=>$result['Status'],
                    "Gate"=>$result['Gate'],
                    "Terminal"=>$result['Terminal'],
                    "PlaneModel"=>$result['PlaneModel'],
                    "Remarks"=>$result['Remarks']
                ];
            }

            $jsonFlights=json_encode($flights,JSON_PRETTY_PRINT);

            ?>
                </tbody>
            </table>
        </div>

        <div id="flightInfo" class="flight-info"></div>
    </div>

    <script>
        const flights = <?php echo $jsonFlights ?>;

        function pullFlightInfo() {
            const flightnum = document.getElementById('flightnumber').value.trim().toUpperCase();
            const flight = flights[flightnum];
            const infoDiv = document.getElementById('flightInfo');

            if (!flight) {
                infoDiv.innerHTML = `<p style="color:#ef4444; text-align: center; font-weight: bold;">Flight number "${flightnum}" not found. Please check the number and try again.</p>`;
                infoDiv.style.display = 'block';
                return;
            }

            const statusClass = flight.FlightStatus === 'On Time' ? 'status-on-time' : 
                              flight.FlightStatus === 'Delayed' ? 'status-delayed' : 'status-boarding';

            infoDiv.innerHTML = `
                <h3>Flight Details for <span style="color: #fbbf24;">${flightnum}</span></h3>
                <p><strong>Airline:</strong> ${flight.Airline}</p>
                <p><strong>Route:</strong> ${flight.Route}</p>
                <p><strong>Scheduled Departure:</strong> ${flight.ScheduleDeparture}</p>
                <p><strong>Estimated Departure:</strong> ${flight.EstimatedDeparture}</p>
                <p><strong>Status:</strong> <span class="${statusClass}">${flight.FlightStatus}</span></p>
                <p><strong>Gate:</strong> ${flight.Gate}</p>
                <p><strong>Terminal:</strong> ${flight.Terminal}</p>
                <p><strong>Plane Model:</strong> ${flight.PlaneModel}</p>
                <p><strong>Remarks:</strong> ${flight.Remarks}</p>
                <button class="btn btn-success" onclick="generatePDF('${flightnum}')">Download Flight Info as PDF</button>
            `;
            infoDiv.style.display = 'block';
        }

        function generatePDF(flightnum) {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            const flight = flights[flightnum];
            if (!flight) return;

            doc.setFontSize(20);
            doc.setTextColor(30, 58, 138);
            doc.text(`Flight Information: ${flightnum}`, 20, 30);

            doc.setFontSize(12);
            doc.setTextColor(0, 0, 0);
            
            let y = 50;
            const lineHeight = 10;

            // Add flight details
            doc.text(`Airline: ${flight.Airline}`, 20, y); y += lineHeight;
            doc.text(`Route: ${flight.Route}`, 20, y); y += lineHeight;
            doc.text(`Scheduled Departure: ${flight.ScheduleDeparture}`, 20, y); y += lineHeight;
            doc.text(`Estimated Departure: ${flight.EstimatedDeparture}`, 20, y); y += lineHeight;
            doc.text(`Status: ${flight.FlightStatus}`, 20, y); y += lineHeight;
            doc.text(`Gate: ${flight.Gate}`, 20, y); y += lineHeight;
            doc.text(`Terminal: ${flight.Terminal}`, 20, y); y += lineHeight;
            doc.text(`Plane Model: ${flight.PlaneModel}`, 20, y); y += lineHeight;
            doc.text(`Remarks: ${flight.Remarks}`, 20, y); y += lineHeight;

            doc.save(`Flight_${flightnum}_Information.pdf`);
        }

        document.getElementById('flightnumber').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                pullFlightInfo();
            }
        });
    </script>
</body>
</html>