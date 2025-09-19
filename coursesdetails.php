<?php
// Database connection
$servername = "localhost";
$username = "u530067535_Ritesh";
$password = "#Ritesh@123";
$dbname = "u530067535_Ritesh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get slug from URL
$slug = isset($_GET['coursename']) ? $_GET['coursename'] : '';

// Function to sanitize and normalize slug for comparison
function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]+/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

// Try to find the course by slug
$sql = "SELECT coursename, course_heading, about_course, course_rate, course_photo, course_duration FROM coursedetails";
$result = $conn->query($sql);
$course = null;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Compare slugified coursename with slug from URL
        if (slugify($row['coursename']) === slugify($slug)) {
            $course = $row;
            break;
        }
    }
}

if (!$course) {
    // Not found, show 404
    header("HTTP/1.0 404 Not Found");
    include('404.php');
    exit();
}
$conn->close();

// Image handling
$placeholderImage = "/img/no-image.jpg";
$raw_photo = trim($course['course_photo']);
$imagePath = "/admin/" . $raw_photo;
$imageFullPath = $_SERVER['DOCUMENT_ROOT'] . $imagePath;
if (empty($raw_photo) || !is_file($imageFullPath)) {
    $imagePath = $placeholderImage;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="https://ncaitnoida.com/"> <!-- Ensures all links are from root -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['course_heading']); ?> - Course Details</title>
    <link href="/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include("header.php"); ?>

    <div class="container my-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center">
                <h1 class="h3 mb-0"><?php echo htmlspecialchars($course['course_heading']); ?></h1>
            </div>
            <div class="card-body">
                <!-- Use sanitized and checked image -->
                <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Course Image" class="img-fluid mb-4 rounded shadow">
                
                <p><strong>Course Rate:</strong> INR <?php echo htmlspecialchars($course['course_rate']); ?></p>
                <p><strong>Duration:</strong> <?php echo htmlspecialchars($course['course_duration']); ?></p>
                <p><strong>About the Course:</strong></p>
                <p><?php echo nl2br(htmlspecialchars($course['about_course'])); ?></p>
                
                <a href="/enroll.php?coursename=<?php echo urlencode($course['coursename']); ?>" class="btn btn-primary">Enroll Now</a>
            </div>
            <div class="card-footer text-muted text-center">
                <p class="mb-0">Last updated on: <?php echo date("d M Y"); ?></p>
            </div>
        </div>
    </div>

    <?php include("footer.php"); ?>

    <script src="/js/bootstrap.bundle.min.js"></script>
</body>
</html>
