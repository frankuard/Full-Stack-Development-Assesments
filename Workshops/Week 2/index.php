<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eagle Study - Student Learning Portal</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>


<?php 
    $featuredCourses = [
        [
            "title" => "Practise Maths",
            "description" => "Short lessons and exercise that build confidence.",
            "image" => "https://cdn.pixabay.com/photo/2022/01/19/19/12/mathematics-6950767_1280.jpg",
            "alt" => "Notebook with maths equations and a calculator.",
            "category" => [
            "Name" => "Mathematics",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
        ],
         [
        "title" => "Explore Science",
        "description" => "Clear explanations of how the world works.",
        "image" => "https://www.boracity.com/img/1920/50/r2/images/family-thumbnails/1793973255140-laboratory-bench-with-reagent-shelf.png.webp",
        "alt" => "Laboratory glassware on a bench",
        "category" => [
            "Name" => "Science",
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Write Better",
        "description" => "Guides for clear, confident writing.",
        "image" => "https://images.unsplash.com/photo-1761322572550-967ea8c0bfd9?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D",
        "alt" => "Open book and pen on a table",
        "category" => [
            "Name" => "English",
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ]

    ];
?>

    
    <header class="header">
        <div class="logo">
            <img src="logo.png" alt="Eagle Study logo">
            <h1>Eagle Study</h1>
        </div>

        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#resources">Subjects</a></li>
                <li><a href="#tutorials">Media</a></li>
                <li><a href="#tips">Study Tips</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <section class="hero" id="home">

            <div class="hero-text">
                <h2>Study with focus.<br>
                    <span>Learn at your pace.</span>
                </h2>

                <p>
                    Notes, guides and revision tools for every subject,
                    collected in one calm place so you can spend less
                    time searching and more time learning.
                </p>

                <a href="#resources" class="button">Browse Subjects</a>
            </div>

            <figure>
                <img src="https://thumbs.dreamstime.com/b/illustration-student-studying-desk-books-laptop-reading-document-image-represents-education-research-learning-414086817.jpg" alt="Student studying at a desk with books">
            </figure>

        </section>


        <section class="resources" id="resources">

            <div class="section-title">
                <h2>Pick a subject</h2>
                <p>Four areas to get you started this semester.</p>
            </div>

            <div class="category-grid">

            <?php 
            foreach ($subject as $sub) { 
                echo '<article class="category-card">
                    <h3>'. $sub .'</h3>
                    <p>Algebra, statistics and problem solving explained step by step.</p>
                    <a href="#featured">Open →</a>
                </article>';
            }
            ?>
                <article class="category-card">
                    <h3>Mathematics</h3>
                    <p>Algebra, statistics and problem solving explained step by step.</p>
                    <a href="#featured">Open →</a>
                </article>

                <article class="category-card">
                    <h3>Science</h3>
                    <p>Core ideas in physics, chemistry and biology with clear examples.</p>
                    <a href="#featured">Open →</a>
                </article>

                <article class="category-card">
                    <h3>English</h3>
                    <p>Improve your writing, grammar and reading comprehension.</p>
                    <a href="#featured">Open →</a>
                </article>

                <article class="category-card">
                    <h3>Study Skills</h3>
                    <p>Build routines for focus, planning and exam preparation.</p>
                    <a href="#tips">Open →</a>
                </article>

            </div>

        </section>


        <section class="featured" id="featured">

            <div class="section-title">
                <h2>Recommended reading</h2>
                <p>Trusted websites worth bookmarking.</p>
            </div>

            <div class="resource-grid">

                <article class="resource-card">

                    <figure>
                        <img src="https://cdn.pixabay.com/photo/2022/01/19/19/12/mathematics-6950767_1280.jpg" alt="Notebook with maths equations and a calculator">
                    </figure>

                    <div class="card-content">
                        <p class="category-label">MATHEMATICS</p>
                        <h3>Practise Maths</h3>

                        <p>Short lessons and exercises that build confidence.</p>

                        <a href="https://www.khanacademy.org/math"
                           target="_blank"
                           rel="noopener noreferrer">
                            Visit resource →
                        </a>
                    </div>

                </article>


                <article class="resource-card">

                    <figure>
                        <img src="https://www.boracity.com/img/1920/50/r2/images/family-thumbnails/1793973255140-laboratory-bench-with-reagent-shelf.png.webp" alt="Laboratory glassware on a bench">
                    </figure>

                    <div class="card-content">
                        <p class="category-label">SCIENCE</p>
                        <h3>Explore Science</h3>

                        <p>Clear explanations of how the world works.</p>

                        <a href="https://www.khanacademy.org/science"
                           target="_blank"
                           rel="noopener noreferrer">
                            Visit resource →
                        </a>
                    </div>

                </article>


                <article class="resource-card">

                    <figure>
                        <img src="https://images.unsplash.com/photo-1761322572550-967ea8c0bfd9?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="Open book and pen on a table">
                    </figure>

                    <div class="card-content">
                        <p class="category-label">ENGLISH</p>
                        <h3>Write Better</h3>

                        <p>Guides for clear, confident writing.</p>

                        <a href="https://owl.purdue.edu/"
                           target="_blank"
                           rel="noopener noreferrer">
                            Visit resource →
                        </a>
                    </div>

                </article>

            </div>

        </section>


        <section class="tutorials" id="tutorials">

            <div class="section-title">
                <h2>Watch and listen</h2>
                <p>Prefer videos or audio? Try these.</p>
            </div>

            <div class="media-grid">

                <article class="media-card">
                    <h3>Lesson Video</h3>

                    <p>A short walkthrough to introduce a new topic.</p>

                    <video controls>
                        <source src="media/learning-video.mp4" type="video/mp4">
                        Your browser does not support video.
                    </video>
                </article>


                <article class="media-card">
                    <h3>Revision Audio</h3>

                    <p>Listen while you revise or take a break.</p>

                    <audio controls>
                        <source src="media/study-audio.mp3" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                </article>

            </div>

        </section>


        <!-- PART 6: STUDY TIPS + SIDEBAR -->
        <section class="study-section" id="tips">

            <div class="study-tips">

                <p class="small-heading">STUDY BETTER</p>
                <h2>Habits worth building</h2>

                <article>
                    <h3>1. Plan your week</h3>
                    <p>Write down what to study each day so nothing gets left until the last minute.</p>
                </article>

                <article>
                    <h3>2. Study in short sessions</h3>
                    <p>Work for 25 minutes, then rest for five. Short bursts keep your mind fresh.</p>
                </article>

                <article>
                    <h3>3. Test yourself</h3>
                    <p>Answering questions from memory helps you remember more than rereading.</p>
                </article>

                <article>
                    <h3>4. Get enough sleep</h3>
                    <p>Rest helps your brain store what you learned during the day.</p>
                </article>

            </div>

            <aside>

                <div class="announcement">
                    <p class="small-heading">NOTICE</p>
                    <h3>Revision week is coming</h3>
                    <p>New practice sheets will be added every Monday.</p>
                </div>

                <div class="quick-links">
                    <h3>Handy links</h3>

                    <ul>
                        <li>
                            <a href="https://www.khanacademy.org/"
                               target="_blank"
                               rel="noopener noreferrer">
                                Khan Academy
                            </a>
                        </li>

                        <li>
                            <a href="https://www.wikipedia.org/"
                               target="_blank"
                               rel="noopener noreferrer">
                                Wikipedia
                            </a>
                        </li>

                        <li>
                            <a href="https://www.desmos.com/calculator"
                               target="_blank"
                               rel="noopener noreferrer">
                                Desmos Calculator
                            </a>
                        </li>

                        <li>
                            <a href="https://www.ted.com/"
                               target="_blank"
                               rel="noopener noreferrer">
                                TED Talks
                            </a>
                        </li>
                    </ul>
                </div>

            </aside>

        </section>


        <section class="about" id="about">

            <p class="small-heading">ABOUT EAGLE STUDY</p>

            <h2>Made by students, for students.</h2>

            <p>
                Eagle Study is a simple learning portal that gathers useful
                study material in one place. Whether you are starting a new
                topic or preparing for an exam, you will find clear guides
                and helpful links here.
            </p>

            <a href="#home" class="button">Back to Top</a>

        </section>

    </main>


    <footer>

        <div class="footer-content">

            <div>
                <h2>Eagle Study<span>.</span></h2>
                <p>Learn calmly. Learn well.</p>
            </div>

            <div>
                <h3>Explore</h3>

                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#resources">Subjects</a></li>
                    <li><a href="#tutorials">Media</a></li>
                    <li><a href="#tips">Study Tips</a></li>
                </ul>
            </div>

            <div>
                <h3>Useful Sites</h3>

                <ul>
                    <li>
                        <a href="https://www.khanacademy.org/"
                           target="_blank"
                           rel="noopener noreferrer">
                            Khan Academy
                        </a>
                    </li>

                    <li>
                        <a href="https://owl.purdue.edu/"
                           target="_blank"
                           rel="noopener noreferrer">
                            Purdue OWL
                        </a>
                    </li>

                    <li>
                        <a href="https://www.ted.com/"
                           target="_blank"
                           rel="noopener noreferrer">
                            TED
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 Eagle Study. Made for curious minds.</p>
        </div>

    </footer>

</body>

</html>