
<?php

require_once "functions.php";
require_once "functions.php";

$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and the basics of website development.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Student working on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Science",
        "description" => "Explore biology, chemistry and other scientific subjects.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600",
        "alt" => "Scientific laboratory equipment",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Mathematics",
        "description" => "Develop problem-solving and mathematical skills.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600",
        "alt" => "Mathematics calculations in a notebook",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]

];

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
                    <a href="#courses" class="welcome-btn">Explore Courses</a>
                </section>

                <!-- FEATURED COURSES -->
                <section id="courses" class="courses">
                    <h2>Featured Courses</h2>
                    <p>Discover subjects and improve your skills.</p>

                    <div class="course-grid">

                        <?php foreach ($featuredCourses as $course): ?>
                            <article class="course-card">
                                <img src="<?php echo $course["image"]; ?>"
                                     alt="<?php echo $course["alt"]; ?>">
                                <h3><?php echo $course["title"]; ?></h3>
                                <p><?php echo $course["description"]; ?></p>
                                <p>Level: <?php echo $course["category"]["Level"]; ?></p>
                                <p>Duration: <?php echo $course["category"]["Length"]; ?></p>
                            </article>
                        <?php endforeach; ?>

                    </div>
                </section>

                <!-- BEGINNER COURSES -->
                <section class="courses">
                    <h2>Beginner Courses</h2>
                    <p>Explore courses suitable for beginners.</p>

                    <div class="course-grid">

                        <?php foreach ($beginnerCourses as $course): ?>
                            <article class="course-card">
                                <h3><?php echo $course["title"]; ?></h3>
                                <p><?php echo $course["description"]; ?></p>
                                <p>Level: <?php echo $course["category"]["Level"]; ?></p>
                                <p>Duration: <?php echo $course["category"]["Length"]; ?></p>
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
                                <h3><?php echo $course["title"]; ?></h3>
                                <p><?php echo $course["description"]; ?></p>
                                <p>Level: <?php echo $course["category"]["Level"]; ?></p>
                                <p>Duration: <?php echo $course["category"]["Length"]; ?></p>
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
                            <li><?php echo $summary; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <!-- TOTAL STUDY WEEKS -->
                <section class="courses">
                    <h2>Total Study Duration</h2>
                    <p>
                        All our featured courses together cover
                        <strong><?php echo formatDuration($totalWeeks); ?></strong>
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
                                        type="video/mp4">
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
                                    type="audio/mpeg">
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
                        <li><a href="https://www.khanacademy.org/" target="_blank">Khan Academy</a></li>
                        <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                        <li><a href="https://www.coursera.org/" target="_blank">Coursera</a></li>
                    </ul>
                </section>

            </aside>

        </div>

    </main>

    <!-- ABOUT -->
    <section id="about" class="about">
        <h2>About LearnSpace</h2>
        <p>
            LearnSpace is a student learning resource platform designed
            to make educational materials easier to explore and access.
            Our goal is to support students in their learning journey.
        </p>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>&copy; 2026 LearnSpace. All Rights Reserved.</p>
        <p>Designed for Students, Built for Learning.</p>
    </footer>

</body>
</html>
