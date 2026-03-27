<?php include "header.php"; ?>

<div class="main">
    <div class="card">
        <h2>Manage Candidates</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="Candidate name" required>
            <button name="add">Add</button>
        </form>

        <br>

        <table>
            <tr>
                <th>Name</th>
                <th>Votes</th>
                <th>Action</th>
            </tr>

            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['votes']; ?></td>
                <td>
                    <a href="?delete=<?php echo $row['id']; ?>">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>