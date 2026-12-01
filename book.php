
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

    $sql = "INSERT INTO book_details (book_no, title, edition, publisher)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "isss", $bookno, $title, $edition, $publisher
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Book details inserted successfully!";
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

$result = mysqli_query($conn, "SELECT * FROM book_details");

echo "<h2>Book Details</h2>";
echo "<table border='1' cellpadding='10'>";

echo "<tr>
        <th>Book Number</th>
        <th>Title</th>
        <th>Edition</th>
        <th>Publisher</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['book_no']) . "</td>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
    echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);
?>
