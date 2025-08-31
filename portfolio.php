<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" href="style.css">
        <title>Portfolio</title>
    </head>
    <body>
        <?php
            $programmingMarkupLangs = [ 
                ['img' => 'lang/html-5.png', 'alt' => 'html', 'name' => 'HTML', 'desc' => 'Markup Language'],
                ['img' => 'lang/css.png', 'alt' => 'css', 'name' => 'CSS', 'desc' => 'Style Sheet Language'],
                ['img' => 'lang/java.png', 'alt' => 'java', 'name' => 'Java', 'desc' => 'Programming Language'],
                ['img' => 'lang/python.png', 'alt' => 'python', 'name' => 'Python', 'desc' => 'Programming Language'],
                ['img' => 'lang/csharp.png', 'alt' => 'c#', 'name' => 'C#', 'desc' => 'Programming Language'],
                ['img' => 'lang/sql.png', 'alt' => 'sql', 'name' => 'sql', 'desc' => 'Database Query Language'], 
            ];

            $groupProjects = [
                ['img' => 'groupProj/image1.png', 'name' => 'CBBC Pharmacy'],
                ['img' => 'groupProj/image2.png', 'name' => 'CBBC Pharmacy'],
                ['img' => 'groupProj/image3.png', 'name' => 'CBBC Pharmacy'],
                ['img' => 'groupProj/image4.png', 'name' => 'CBBC Pharmacy'],
                ['img' => 'groupProj/image5.png', 'name' => 'CBBC Pharmacy'],
            ];

            $figma1 = [
                ['img' => 'figma/Uniqlo1.png', 'name' => 'Uniqlo', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=5-3&starting-point-node-id=5%3A3'],
                ['img' => 'figma/Uniqlo2.png', 'name' => 'Uniqlo', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=5-120&starting-point-node-id=5%3A3'],
                ['img' => 'figma/Uniqlo3.png', 'name' => 'Uniqlo', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=7-224&starting-point-node-id=5%3A3'],
            ];

            $figma2 = [
                ['img' => 'figma/BG1.png', 'name' => 'BentoGo', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=19-375&starting-point-node-id=19%3A375'],
                ['img' => 'figma/BG2.png', 'name' => 'BentoGo', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=72-36&starting-point-node-id=19%3A375'],
                ['img' => 'figma/BG3.png', 'name' => 'BentoGo', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=19-443&starting-point-node-id=19%3A375'],
                ['img' => 'figma/BG4.png', 'name' => 'BentoGo', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=19-920&starting-point-node-id=19%3A375'],
            ];

             $figma3 = [
                ['img' => 'figma/insta1.png', 'name' => 'Instagram', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=512-601'],
            ];

            $figma4 = [
                ['img' => 'figma/DK1.png', 'name' => 'Deoproce Korea', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=84-48&scaling=scale-down-width&content-scaling=fixed'],
                ['img' => 'figma/DK2.png', 'name' => 'Deoproce Korea', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=84-48&scaling=scale-down-width&content-scaling=fixed'],
                ['img' => 'figma/DK3.png', 'name' => 'Deoproce Korea', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=84-48&scaling=scale-down-width&content-scaling=fixed'],
            ];
            $figma5 = [
                ['img' => 'figma/Adidas1.png', 'name' => 'Adidas', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=114-3&scaling=scale-down-width&content-scaling=fixed'],
                ['img' => 'figma/Adidas2.png', 'name' => 'Adidas', 'link' => 'https://www.figma.com/proto/7vsz0QPbZCcFfoKYHJNGqm/Castro?node-id=114-3&scaling=scale-down-width&content-scaling=fixed'],
            ];

            $hobbies = [
                ['img' => 'hobbies/collecting-image.png', 'alt' => 'Books', 'name' => 'Reading and Collecting Books', 'desc' => 'The real money eater.'],
                ['img' => 'hobbies/keyboardguitarimage.png', 'alt' => 'Instrument', 'name' => 'Playing Guitar and Keyboard', 'desc' => 'Just the basics.'],
                ['img' => 'hobbies/sleeping-image.png', 'alt' => 'Sleeping', 'name' => 'Sleeping', 'desc' => 'Too much, too less.'],
            ];

            $books = [
                ['img' => 'books/hooked-image.png', 'alt' => 'Hooked', 'class' => 'hooked-text'],
                ['img' => 'books/scarred-image.png', 'alt' => 'Scarred', 'class' => 'scarred-text'],
                ['img' => 'books/wretched-image.png', 'alt' => 'Wretched', 'class' => 'wretched-text'],
                ['img' => 'books/twisted-image.png', 'alt' => 'Twisted', 'class' => 'twisted-text'],
                ['img' => 'books/crossed-image.png', 'alt' => 'Crossed', 'class' => 'crossed-text'],
                ['img' => 'books/hexed-image.png', 'alt' => 'Hexed', 'class' => 'hexed-text'],
                ['img' => 'books/twistedlove-image.png', 'alt' => 'Twisted Love', 'class' => 'twistedlove-text'],
                ['img' => 'books/twistedgames-image.png', 'alt' => 'Twisted Games', 'class' => 'twistedgames-text'],
                ['img' => 'books/twistedhate-image.png', 'alt' => 'Twisted Hate', 'class' => 'twistedhate-text'],
                ['img' => 'books/twistedlies-image.png', 'alt' => 'Twisted Lies', 'class' => 'twistedlies-text'],
                ['img' => 'books/48laws-image.png', 'alt' => '48 Laws of Power', 'class' => '48laws-text'],
                ['img' => 'books/lawshumannature-image.png', 'alt' => 'Laws of Human Nature', 'class' => 'lawshumannature-text'],
                ['img' => 'books/mastery-image.png', 'alt' => 'Mastery', 'class' => 'mastery-text'],
                ['img' => 'books/atomic-habit-image.png', 'alt' => 'Atomic Habits', 'class' => 'atomic-habit-text'],
                ['img' => 'books/fourthwing-image.png', 'alt' => 'Fourth Wing', 'class' => 'fourthwing-text'],
                ['img' => 'books/ironflame-image.png', 'alt' => 'Iron Flames', 'class' => 'ironflame-text'],
                ['img' => 'books/onyxstrom-image.png', 'alt' => 'Onyx Storm', 'class' => 'onyxstrom-text'],
                ['img' => 'books/caraval-image.png', 'alt' => 'Caraval', 'class' => 'caraval-text'],
                ['img' => 'books/legendary-image.png', 'alt' => 'Legendary', 'class' => 'legend-text'],
                ['img' => 'books/finale-image.png', 'alt' => 'Finale', 'class' => 'finale-text'],
                ['img' => 'books/powerless-image.png', 'alt' => 'Powerless', 'class' => 'powerless-text'],
                ['img' => 'books/powerful-image.png', 'alt' => 'Powerful', 'class' => 'powerful-text'],
                ['img' => 'books/reckless-image.png', 'alt' => 'Reckless', 'class' => 'reckless-text'],
                ['img' => 'books/fearless-image.png', 'alt' => 'Fearless', 'class' => 'fearless-text'],
                ['img' => 'books/shatterme-image.png', 'alt' => 'Shatter Me', 'class' => 'shatterme-text'],
                ['img' => 'books/sixofcrows-image.png', 'alt' => 'Six of Crows', 'class' => 'sixofcrows-text'],
            ];

            $authors = [
                ['img' => 'author/hd-image.png', 'alt' => 'H.D. Carlton', 'name' => 'H.D. Carlton'],
                ['img' => 'author/douglas-image.png', 'alt' => 'Penelope Douglas', 'name' => 'Penelope Douglas'],
                ['img' => 'author/emily-image.png', 'alt' => 'Emily Mcintire', 'name' => 'Emily Mcintire'],
                ['img' => 'author/rebecca-image.png', 'alt' => 'Rebecca Yarros', 'name' => 'Rebecca Yarros'],
                ['img' => 'author/lauren-image.png', 'alt' => 'Lauren Roberts', 'name' => 'Lauren Roberts'],
                ['img' => 'author/Ana.png', 'alt' => 'Ana Huang', 'name' => 'Ana Huang'],
                ['img' => 'author/shantel-image.png', 'alt' => 'Shantel Tessier', 'name' => 'Shantel Tessier'],
                ['img' => 'author/robert-image.png', 'alt' => 'Robert Greene', 'name' => 'Robert Greene'],
            ];
        ?>

        <header>
            <a href="#home" class="logo">Roseinashell</a>
            <nav>
                <a href="#home" class="active">Home</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
            </nav>
        </header>

        <section id="home" class="home">
            <div class="home-img">
                <img src="image.png" alt="Profile Photo">
            </div>
            <div class="home-content">
                <h1>Hi! It's <span>Rochelle</span></h1>
                <h3 class="typing-text">I do <span></span></h3>
                <p>
                    A 3rd-year Computer Science student pursuing a Bachelor of Science in Computer Science. Passionate about building functional and visually appealing digital solutions, 
                    I enjoy transforming ideas into real-world applications while continuously improving my skills in programming and design. I specialize in website development and UI/UX design, 
                    creating responsive websites that are both functional and visually appealing. As I continue to grow my skills and portfolio, I'm excited to take on new projects and bring fresh ideas to life.
                </p>
                <a href="#contact" class="btn">Contact Me</a>
            </div>
        </section>
    
        <section id="about">
            <h1>About Me</h1>
            <div class="about-content">

                <h2>Languages</h2>
                <div class="programmingMarkupLang-list">
                    <?php foreach ($programmingMarkupLangs as $lang): ?>
                        <div class="programmingMarkupLang-item">
                            <img src="<?php echo $lang['img']; ?>" alt="<?php echo $lang['alt']; ?>">
                            <div class="lang-text"><strong><?php echo $lang['name']; ?>:</strong> <?php echo $lang['desc']; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <br>

                <h2>Group Projects</h2>
                <div class="groupProj-list">
                    <?php foreach ($groupProjects as $proj): ?>
                        <div class="groupProj-item">
                            <img src="<?php echo $proj['img']; ?>" alt="app">
                            <div class="groupProj-text"><strong><?php echo $proj['name']; ?></strong></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <br>

                <h2>Figma Activities</h2>
                <p>Click the picture to view</p>
                <div class="figma-1list">
                    <?php foreach ($figma1 as $figma): ?>
                        <div class="figma-1item">
                            <a href="<?php echo $figma['link']; ?>" target="_blank">
                                <img src="<?php echo $figma['img']; ?>" alt="">
                            </a>
                            <div class="1-text"><strong><?php echo $figma['name']; ?></strong></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <br>
                <div class="figma-1list">
                    <?php foreach ($figma2 as $figma): ?>
                        <div class="figma-1item">
                            <a href="<?php echo $figma['link']; ?>" target="_blank">
                                <img src="<?php echo $figma['img']; ?>" alt="">
                            </a>
                            <div class="1-text"><strong><?php echo $figma['name']; ?></strong></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <br>
                <div class="figma-1list">
                    <?php foreach ($figma3 as $figma): ?>
                        <div class="figma-1item">
                            <a href="<?php echo $figma['link']; ?>" target="_blank">
                                <img src="<?php echo $figma['img']; ?>" alt="">
                            </a>
                            <div class="1-text"><strong><?php echo $figma['name']; ?></strong></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <br>
                <div class="figma-2list">
                    <?php foreach ($figma4 as $figma): ?>
                        <div class="figma-2item">
                            <a href="<?php echo $figma['link']; ?>" target="_blank">
                                <img src="<?php echo $figma['img']; ?>" alt="">
                            </a>
                            <div class="1-text"><strong><?php echo $figma['name']; ?></strong></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <br>
                <div class="figma-2list">
                    <?php foreach ($figma5 as $figma): ?>
                        <div class="figma-2item">
                            <a href="<?php echo $figma['link']; ?>" target="_blank">
                                <img src="<?php echo $figma['img']; ?>" alt="">
                            </a>
                            <div class="1-text"><strong><?php echo $figma['name']; ?></strong></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <br>

                <h2>Hobbies</h2>
                <div class="hobbies-list">
                    <?php foreach ($hobbies as $hobby): ?>
                        <div class="hobbies-item">
                            <img src="<?php echo $hobby['img']; ?>" alt="<?php echo $hobby['alt']; ?>">
                            <div class="hobbies-text"><strong><?php echo $hobby['name']; ?></strong></div>
                            <p><?php echo $hobby['desc']; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <br>

                <h2>Books</h2>
                <p>I Have Read and Want to Read</p>
                <div class="book-list">
                    <?php foreach ($books as $book): ?>
                        <div class="book-item">
                            <img src="<?php echo $book['img']; ?>" alt="<?php echo $book['alt']; ?>">
                            <div class="<?php echo $book['class']; ?>"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <br>

                <h2>Favorite Authors</h2>
                <p>Everyone is not listed yet.</p>
                <div class="author-list">
                    <?php foreach ($authors as $author): ?>
                        <div class="author-item">
                            <img src="<?php echo $author['img']; ?>" alt="<?php echo $author['alt']; ?>">
                            <div class="author-text"><strong><?php echo $author['name']; ?></strong></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    
        <section id="contact">
            <h1>Contact Me</h1>
            <div class="container">
                <div class="contact-wrapper">
                    <div class="contact-form">
                        <h3>Send me a message</h3>
                        <form>
                            <div class="form-group">
                                <input type="text" name="name" placeholder="Name">
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" placeholder="Email/Gmail Address">
                            </div>
                            <div class="form-group">
                                <textarea class="message" placeholder="Message"></textarea>
                            </div>
                            <button type="submit">Submit</button>
                        </form>
                    </div>
                    <div class="contact-info">
                        <h3>Contact Information</h3>
                        <p><i class="fas fa-phone"></i>+63 9298747967</p>
                        <p><i class="fas fa-envelope"></i>castrorochelle85@gmail.com</p>
                        <p><i class="fas fa-map-marker-alt"></i>B.A.T. Compound Old Airport Sasa, Davao City</p>
                    </div>
                </div>
            </div>
            <div class="social-icons">
                <a href="https://www.instagram.com/roseinashell/"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://www.facebook.com/rochelle.castro.3150/"><i class="fa-brands fa-facebook"></i></a>
                <a href="https://github.com/Roseinashell"><i class="fa-brands fa-github"></i></a>
                <a href="https://www.linkedin.com/in/rochelle-castro-70560035b/"><i class="fa-brands fa-linkedin"></i></a>
            </div>
        </section>
    </body>
</html>