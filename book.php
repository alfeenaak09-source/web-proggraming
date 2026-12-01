<?php

$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $bookno = $_POST['bookno'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    // SQL INSERT query
    $sql = "INSERT INTO books (bookno, title, edition, publisher)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isss",
        $bookno,
        $title,
        $edition,
        $publisher
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Book details inserted successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

// Display book details
$result = mysqli_query($conn, "SELECT * FROM books");

echo "<table border='1'>";
echo "<tr>";
echo "<th>Book No</th>";
echo "<th>Title</th>";
echo "<th>Edition</th>";
echo "<th>Publisher</th>";
echo "</tr>";

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['bookno']) . "</td>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
    echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";
    echo "</tr>";

}

echo "</table>";

mysqli_close($conn);

?>








   
