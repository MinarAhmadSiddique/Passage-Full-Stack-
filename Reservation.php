<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Reservation - Passage Airlines</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('https://images.unsplash.com/photo-1506015391300-4802dc74de2e?auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover;
            min-height: 100vh;
            padding: 2rem 1rem;
            color: #fff;
        }

        .reservation-container {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: clamp(1.5rem, 4vw, 2rem);
            color: #fff;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #e5e7eb;
            font-size: 1rem;
        }

        input, select {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 2px solid rgba(255,255,255,0.2);
            font-size: 1rem;
            background: rgba(255,255,255,0.9);
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3);
            background: white;
        }

        input[readonly] {
            background-color: #e5e7eb;
            color: #374151;
            cursor: not-allowed;
        }

        .btn {
            background-color: #2563eb;
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn:hover {
            background-color: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        #message {
            margin-top: 1rem;
            font-weight: 600;
            text-align: center;
            color: #90ee90;
            padding: 1rem;
            border-radius: 8px;
            background: rgba(144, 238, 144, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .reservation-container {
                padding: 1.5rem;
            }

            form {
                gap: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem 0.5rem;
            }

            .reservation-container {
                padding: 1rem;
            }

            input, select {
                padding: 0.6rem 0.8rem;
            }

            .btn {
                padding: 0.8rem;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="reservation-container">
        <h2>Book Your Flight</h2>
        <form id="reservation-form" action="reserving.php" method="POST" onsubmit="return validateReservation()">
            <div class="form-group">
                <label for="from">Departure City</label>
                <input type="text" id="from" name="from" value="New York" readonly />
            </div>
            
            <div class="form-group">
                <label for="to">Destination State</label>
                <select id="to" name="to" required>
                    <option value="">Select a state</option>
                     <?php

                    $db=new PDO('sqlite:states.sqlite');
                    $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                    
                    $tablequerry="
                    CREATE TABLE IF NOT EXISTS states(
                    name TEXT NOT NULL UNIQUE
                    )";

                    $db->exec($tablequerry);



                    $querry=$db->prepare('SELECT name FROM states ORDER BY name ASC');
                    $querry->execute();

                   

                    while( $result=$querry->fetch(PDO::FETCH_ASSOC)){
                        $name=htmlspecialchars($result['name']);
                        echo '<option value="'.$name.'">'.$name.'</option>';
                    }
                    
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="date">Departure Date</label>
                <input type="date" id="date" name="date" required />
            </div>
            
            <div class="form-group">
                <label for="passengers">Number of Passengers</label>
                <select id="passengers" name="passengers" required>
                    <option value="">Select</option>
                    <option value="1">1 Passenger</option>
                    <option value="2">2 Passengers</option>
                    <option value="3">3 Passengers</option>
                    <option value="4">4+ Passengers</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="class">Travel Class</label>
                <select id="class" name="class" required>
                    <option value="">Select</option>
                    <option value="Economy">Economy Class</option>
                    <option value="Business">Business Class</option>
                    <option value="First">First Class</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Reserve Flight</button>
        </form>
        <div id="message"></div>
    </div>

    <script>
      
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date').min = today;
        });

        function validateReservation() {
            const date = document.getElementById('date');
            const selectedDate = new Date(date.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                alert('Please select a future date.');
                date.focus();
                return false;
            }
            
            return true;
        }

     
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('reservation-form');
            const inputs = form.querySelectorAll('select, input[type="date"]');
            
            form.addEventListener('submit', function(e) {
                let valid = true;
                inputs.forEach(input => {
                    if (!input.value.trim()) {
                        valid = false;
                        input.style.borderColor = '#dc2626';
                    }
                });
                
                if (!valid) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                }
            });

            inputs.forEach(input => {
                input.addEventListener('change', function() {
                    this.style.borderColor = this.value ? '' : '#dc2626';
                });
            });
        });
    </script>
   
</body>
</html>