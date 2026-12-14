
<?php
require_once 'functions.php';

// Course information
$courses = [
    [
        'title' => 'Web Development',
        'category' => 'TECHNOLOGY',
        'description' => 'Learn HTML, CSS, PHP and create your own websites.',
        'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600'
    ],
    [
        'title' => 'Data Visualization',
        'category' => 'DATA',
        'description' => 'Understand data and present information using charts and graphs.',
        'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600'
    ],
    [
        'title' => 'Artificial Intelligence',
        'category' => 'AI',
        'description' => 'Explore artificial intelligence and learn its basic concepts.',
        'image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=600'
    ]
];

$resources = [
    [
        'title' => 'Study Materials',
        'description' => 'Useful notes and learning materials for students.'
    ],
    [
        'title' => 'Online Learning',
        'description' => 'Explore online platforms and improve your knowledge.'
    ],
    [
        'title' => 'Practice Activities',
        'description' => 'Practice your skills through activities and projects.'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Independence - Learning Website</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php showHeader(); ?>

    <div class="container">

        <main class="main-content">

            <!-- Welcome Section -->
            <section class="welcome">

                <div class="welcome-text">

                    <p class="small-title">WELCOME TO INDEPENDENCE</p>

                    <h2>Learn Something New Every Day</h2>

                    <p>
                        Discover new skills, explore educational resources
                        and develop your knowledge at your own pace.
                    </p>

                    <a href="#courses" class="button">
                        Explore Courses
                    </a>

                </div>

                <figure class="welcome-image">

                    <img
                        src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=700"
                        alt="Students learning online">

                    <figcaption>
                        Your learning journey starts here.
                    </figcaption>

                </figure>

            </section>

            <!-- Courses Section -->
            <section class="section" id="courses">

                <div class="section-heading">

                    <p class="small-title">WHAT YOU CAN LEARN</p>

                    <h2>Popular Courses</h2>

                    <p>Explore our learning opportunities.</p>

                </div>

                <div class="course-grid">

                    <?php
                    foreach ($courses as $course) {
                        showCourse($course);
                    }
                    ?>

                </div>

            </section>

            <!-- Resources Section -->
            <section class="section" id="resources">

                <div class="section-heading">

                    <p class="small-title">LEARN MORE</p>

                    <h2>Learning Resources</h2>

                    <p>Helpful resources to support your learning.</p>

                </div>

                <div class="resource-list">

                    <?php
                    foreach ($resources as $resource) {
                        showResource($resource);
                    }
                    ?>

                </div>

            </section>

            <!-- About Section -->
            <section class="section" id="about">

                <div class="section-heading">
                    <p class="small-title">ABOUT US</p>
                    <h2>About Independence</h2>
                </div>

                <p>
                    Independence is an educational learning platform
                    designed to help students explore different subjects,
                    improve their skills and learn independently.
                </p>

            </section>

        </main>

        <!-- Sidebar -->
        <aside class="sidebar">

            <div class="sidebar-card">

                <h2>Why Learn With Us?</h2>

                <p>✔ Easy learning materials</p>
                <p>✔ Different courses</p>
                <p>✔ Helpful resources</p>
                <p>✔ Learn at your own pace</p>

            </div>

            <div class="sidebar-card motivation">

                <h2>Daily Motivation</h2>

                <p>
                    "The beautiful thing about learning is that
                    nobody can take it away from you."
                </p>

            </div>

        </aside>

    </div>

    <?php showFooter(); ?>

</body>
</html>
