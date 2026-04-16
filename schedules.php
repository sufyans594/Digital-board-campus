<main class="main-content">
    <div class="content-header">
        <h2>Campus Timetables</h2>
        <form method="GET" style="display:flex; gap:10px; margin-top:15px;">
            <input type="text" name="dept" placeholder="Enter Dept (e.g. CS)" required>
            <input type="text" name="sem" placeholder="Semester (e.g. 3rd)" required>
            <button type="submit" class="btn-solid">Find Timetable</button>
        </form>
    </div>

    <div class="notice-list">
        <?php
        if (isset($_GET['dept'])) {
            $dept = mysqli_real_escape_string($conn, $_GET['dept']);
            $sem = mysqli_real_escape_string($conn, $_GET['sem']);
            $sql = "SELECT * FROM notices WHERE category='Schedule' AND department LIKE '%$dept%' AND semester LIKE '%$sem%'";
            $res = mysqli_query($conn, $sql);
            
            if (mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<div class='notice-card'>
                            <h3>{$row['title']}</h3>
                            <img src='{$row['image_path']}' style='width:100%; border-radius:12px;'>
                          </div>";
                }
            } else {
                echo "<p>No timetable found for this department/semester.</p>";
            }
        }
        ?>
    </div>
</main>