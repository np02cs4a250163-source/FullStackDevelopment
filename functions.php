
<?php

// Safely display text
function clean($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Website header and navigation
function showHeader() {
    ?>
    <header class="header">
        <div class="logo">
            <span>📚</span>
            <h1>Independence</h1>
        </div>
        <p>Learn independently. Grow confidently.</p>
    </header>

    <nav class="navbar">
        <a href="independence.php">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#about">About</a>
    </nav>
    <?php
}

// Display a course card
function showCourse($course) {
    ?>
    <article class="course-card">
        <img src="<?php echo clean($course['image']); ?>"
             alt="<?php echo clean($course['title']); ?>">

        <div class="card-content">
            <span class="category">
                <?php echo clean($course['category']); ?>
            </span>

            <h3><?php echo clean($course['title']); ?></h3>
            <p><?php echo clean($course['description']); ?></p>
        </div>
    </article>
    <?php
}

// Display a resource
function showResource($resource) {
    ?>
    <div class="resource-item">
        <span class="resource-icon">📖</span>
        <div>
            <h3><?php echo clean($resource['title']); ?></h3>
            <p><?php echo clean($resource['description']); ?></p>
        </div>
    </div>
    <?php
}

// Website footer
function showFooter() {
    ?>
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Independence. All rights reserved.</p>
    </footer>
    <?php
}
?>
