<?php
// Include the database connection file
require_once 'database_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Study Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #121212;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #E0E0E0;
            padding: 1rem;
            flex-direction: column;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background-color: #1E1E1E;
            padding: 2rem;
            border-radius: 1.5rem;
            box-shadow: 0 4px 60px rgba(0, 0, 0, 0.4);
            border: 1px solid #333;
        }

        .gradient-text {
            background: linear-gradient(90deg, #7E57FF, #4CAF50);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2.25rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 2rem;
        }

        .input-field {
            width: 100%;
            padding: 0.75rem;
            margin-top: 0.5rem;
            margin-bottom: 1.5rem;
            background-color: #2D2D2D;
            border: 1px solid #444;
            border-radius: 0.5rem;
            color: #E0E0E0;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .input-field::placeholder {
            color: #888;
        }

        .input-field:focus {
            outline: none;
            border-color: #7E57FF;
            box-shadow: 0 0 0 3px rgba(126, 87, 255, 0.5);
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            margin-top: 1rem;
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
            border-radius: 0.75rem;
            background-image: linear-gradient(90deg, #7E57FF, #4CAF50);
            border: none;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(126, 87, 255, 0.4);
        }
        
        .task-card {
            background-color: #2D2D2D;
            padding: 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid #444;
        }
        
        .task-card h3 {
            font-weight: bold;
            font-size: 1.125rem;
            color: #7E57FF;
        }
        
        .task-card p {
            margin-top: 0.5rem;
            color: #ccc;
        }
        
        .task-card .due-date {
            font-style: italic;
            color: #aaa;
        }

        /* Mobile adjustments */
        @media (max-width: 600px) {
            .container {
                padding: 1.5rem;
            }

            .gradient-text {
                font-size: 1.75rem;
            }

            .input-field {
                font-size: 0.875rem;
            }

            .btn-submit {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="gradient-text">Student Study Planner</h1>
        <form action="process_form.php" method="POST">
            <label for="subject" class="block mb-2 font-medium">Subject</label>
            <input type="text" id="subject" name="subject" class="input-field" placeholder="e.g. Mathematics" required>

            <label for="task" class="block mb-2 font-medium">Task</label>
            <textarea id="task" name="task" class="input-field h-28" placeholder="Describe the study task..." required></textarea>

            <label for="dueDate" class="block mb-2 font-medium">Due Date</label>
            <input type="date" id="dueDate" name="dueDate" class="input-field" required>

            <button type="submit" class="btn-submit">Add To Planner</button>
        </form>

        <div id="taskList" class="mt-8">
            <h2 class="text-xl font-bold mb-4">Current Tasks</h2>
            <?php
            // SQL query to fetch all tasks, ordered by due date
            $sql = "SELECT subject, task, due_date FROM tasks ORDER BY due_date ASC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Loop through each row of the result set
                while($row = $result->fetch_assoc()) {
                    echo "<div class='task-card'>";
                    echo "<h3>" . htmlspecialchars($row['subject']) . "</h3>";
                    echo "<p>" . htmlspecialchars($row['task']) . "</p>";
                    echo "<p class='due-date'>Due: " . htmlspecialchars($row['due_date']) . "</p>";
                    echo "</div>";
                }
            } else {
                echo "<p class='text-sm text-gray-400'>No tasks found. Add a new task using the form above.</p>";
            }

            // Close the database connection
            $conn->close();
            ?>
        </div>
    </div>
</body>
</html>
