<?php
include "db.php";
session_start();

// 🔐 ADMIN ONLY ACCESS
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("<h3>Access denied! Admins only.</h3>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Election Results</title>

    <!-- 📱 MOBILE RESPONSIVE -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        

        h2 {
            margin-bottom: 20px;
        }
<?php include "header.php"; ?>

<div class="main">
    <div class="card">
        <h2>📊 Live Results</h2>

        <table id="resultsTable">
            <tr>
                <th>Candidate</th>
                <th>Votes</th>
            </tr>
        </table>
    </div>
</div>
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        th {
            background: #333;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        /* 🏆 Winner highlight */
        .winner {
            background: #d4edda !important;
            font-weight: bold;
        }

        /* 📱 Mobile */
        @media (max-width: 600px) {
            table {
                width: 100%;
            }

            th, td {
                font-size: 14px;
                padding: 8px;
            }
        }
    </style>
</head>

<body>

<h2>📊 Live Election Results</h2>

<table id="resultsTable">
    <tr>
        <th>Candidate</th>
        <th>Votes</th>
    </tr>
</table>

<script>
// 🔄 LOAD RESULTS LIVE
function loadResults() {
    fetch("results_data.php")
    .then(res => res.json())
    .then(data => {

        let table = document.getElementById("resultsTable");

        // Reset table (keep header)
        table.innerHTML = `
            <tr>
                <th>Candidate</th>
                <th>Votes</th>
            </tr>
        `;

        // Find highest votes
        let maxVotes = 0;
        data.forEach(row => {
            if (parseInt(row.votes) > maxVotes) {
                maxVotes = parseInt(row.votes);
            }
        });

        // Fill table
        data.forEach(row => {
            let isWinner = (row.votes == maxVotes && maxVotes > 0);

            table.innerHTML += `
                <tr class="${isWinner ? 'winner' : ''}">
                    <td>${row.name}</td>
                    <td>${row.votes}</td>
                </tr>
            `;
        });

    })
    .catch(err => console.log("Error:", err));
}
<a href="logout.php">Logout</a>
// Load immediately
loadResults();

// Auto refresh every 3 seconds
setInterval(loadResults, 3000);
</script>

</body>
</html>