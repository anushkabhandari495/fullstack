<?php

require_once "functions.php";
require_once "connect.php";

// GET COURSES FROM DATABASE

$sql = "SELECT
            Courses.CourseID,
            Courses.CourseTitle,
            Courses.Description,
            Courses.DurationWeeks,
            Courses.CourseImage,
            CourseLevels.LevelName
        FROM Courses
        LEFT JOIN CourseLevels
        ON Courses.LevelID = CourseLevels.LevelID";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$databaseCourses = $stmt->fetchAll();

// FORMAT COURSES FOR THE PAGE

$featuredCourses = [];

foreach ($databaseCourses as $row) {
    $featuredCourses[] = [
        "id" => $row["CourseID"],
        "title" => $row["CourseTitle"],
        "description" => $row["Description"],
        "image" => $row["CourseImage"] ?? "",
        "alt" => $row["CourseTitle"],
        "category" => [
            "Level" => $row["LevelName"] ?? "Not specified",
            "Length" => $row["DurationWeeks"] . " weeks"
        ]
    ];
}

// FILTER COURSES

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$intermediateCourses = getCoursesByLevel($featuredCourses, "Intermediate");

// COURSE SUMMARIES

$courseSummaries = getCourseSummaries($featuredCourses);

// TOTAL WEEKS

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LearnSpace | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->

    <header class="header">

        <div class="logo">
            <h1>LearnSpace</h1>
            <p>Your Learning Journey Starts Here</p>
        </div>

        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
            <a href="add.php">Add Course</a>
        </nav>

    </header>


    <!-- MAIN CONTENT -->

    <main id="home">

        <div class="page-layout">

            <div class="main-content">


                <!-- WELCOME SECTION -->

                <section class="welcome">

                    <h2>Welcome to LearnSpace!</h2>

                    <p>
                        Explore learning materials, discover new courses,
                        and improve your knowledge with our student-friendly
                        learning platform.
                    </p>

                    <a href="#courses" class="welcome-btn">
                        Explore Courses
                    </a>

                </section>


                <!-- FEATURED COURSES -->

                <section id="courses" class="courses">

                    <h2>Featured Courses</h2>

                    <p>Discover subjects and improve your skills.</p>

                    <div class="course-grid">

                        <?php if (!empty($featuredCourses)): ?>

                            <?php foreach ($featuredCourses as $course): ?>

                                <article class="course-card">

                                    <?php if (!empty($course["image"])): ?>

                                        <img
                                            src="<?php echo htmlspecialchars($course["image"]); ?>"
                                            alt="<?php echo htmlspecialchars($course["alt"]); ?>"
                                        >

                                    <?php endif; ?>

                                    <h3>
                                        <?php echo htmlspecialchars($course["title"]); ?>
                                    </h3>

                                    <p>
                                        <?php echo htmlspecialchars($course["description"]); ?>
                                    </p>

                                    <p>
                                        Level:
                                        <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                                    </p>

                                    <p>
                                        Duration:
                                        <?php echo htmlspecialchars($course["category"]["Length"]); ?>
                                    </p>

                                    <a href="edit.php?id=<?php echo (int) $course["id"]; ?>">
                                        Edit
                                    </a>

                                    |

                                    <a href="delete.php?id=<?php echo (int) $course["id"]; ?>">
                                        Delete
                                    </a>

                                </article>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p>No courses are available yet.</p>

                        <?php endif; ?>

                    </div>

                </section>


                <!-- BEGINNER COURSES -->

                <section class="courses">

                    <h2>Beginner Courses</h2>

                    <p>Explore courses suitable for beginners.</p>

                    <div class="course-grid">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="course-card">

                                <h3>
                                    <?php echo htmlspecialchars($course["title"]); ?>
                                </h3>

                                <p>
                                    <?php echo htmlspecialchars($course["description"]); ?>
                                </p>

                                <p>
                                    Level:
                                    <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                                </p>

                                <p>
                                    Duration:
                                    <?php echo htmlspecialchars($course["category"]["Length"]); ?>
                                </p>

                                <a href="edit.php?id=<?php echo (int) $course["id"]; ?>">
                                    Edit
                                </a>

                                |

                                <a href="delete.php?id=<?php echo (int) $course["id"]; ?>">
                                    Delete
                                </a>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>


                <!-- INTERMEDIATE COURSES -->

                <section class="courses">

                    <h2>Intermediate Courses</h2>

                    <p>Explore courses for intermediate learners.</p>

                    <div class="course-grid">

                        <?php foreach ($intermediateCourses as $course): ?>

                            <article class="course-card">

                                <h3>
                                    <?php echo htmlspecialchars($course["title"]); ?>
                                </h3>

                                <p>
                                    <?php echo htmlspecialchars($course["description"]); ?>
                                </p>

                                <p>
                                    Level:
                                    <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                                </p>

                                <p>
                                    Duration:
                                    <?php echo htmlspecialchars($course["category"]["Length"]); ?>
                                </p>

                                <a href="edit.php?id=<?php echo (int) $course["id"]; ?>">
                                    Edit
                                </a>

                                |

                                <a href="delete.php?id=<?php echo (int) $course["id"]; ?>">
                                    Delete
                                </a>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>


                <!-- COURSE AT A GLANCE -->

                <section class="courses">

                    <h2>Course at a Glance</h2>

                    <p>Here is a quick overview of our courses.</p>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li>
                                <?php echo htmlspecialchars($summary); ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </section>


                <!-- TOTAL STUDY WEEKS -->

                <section class="courses">

                    <h2>Total Study Duration</h2>

                    <p>
                        All our featured courses together cover

                        <strong>
                            <?php echo htmlspecialchars(formatDuration($totalWeeks)); ?>
                        </strong>

                        of learning.
                    </p>

                </section>


                <!-- MULTIMEDIA -->

                <section id="media" class="media-section">

                    <h2>Multimedia Learning</h2>

                    <p>Learn through videos and audio resources.</p>

                    <div class="media-grid">


                        <article class="media-card">

                            <h3>Video Tutorial</h3>

                            <figure>

                                <video controls width="100%">

                                    <source
                                        src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                                        type="video/mp4"
                                    >

                                    Your browser does not support video.

                                </video>

                                <figcaption>
                                    Sample educational video for multimedia learning.
                                </figcaption>

                            </figure>

                        </article>


                        <article class="media-card">

                            <h3>Audio Learning</h3>

                            <p>Listen to an audio sample while studying.</p>

                            <audio controls>

                                <source
                                    src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                                    type="audio/mpeg"
                                >

                                Your browser does not support audio.

                            </audio>

                        </article>


                    </div>

                </section>


            </div>


            <!-- SIDEBAR -->

            <aside class="sidebar">


                <section class="sidebar-box">

                    <h2>Announcements</h2>

                    <ul>
                        <li>New study resources are available.</li>
                        <li>Explore our featured courses.</li>
                        <li>Keep practising your coding skills.</li>
                    </ul>

                </section>


                <section class="sidebar-box">

                    <h2>Study Tips</h2>

                    <ol>
                        <li>Create a daily study routine.</li>
                        <li>Take short breaks.</li>
                        <li>Revise your notes regularly.</li>
                        <li>Practise what you learn.</li>
                    </ol>

                </section>


                <section class="sidebar-box">

                    <h2>Useful Links</h2>

                    <ul>
                        <li>
                            <a href="https://www.khanacademy.org/" target="_blank">
                                Khan Academy
                            </a>
                        </li>

                        <li>
                            <a href="https://www.w3