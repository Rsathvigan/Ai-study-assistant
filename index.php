<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="css/style.css">
<!-- Hero Section -->
<section class="hero">
    <link rel="stylesheet" href="style.css">
    <div class="hero-content">
        <span class="badge">AI-Powered Learning</span>
        <h1>Master Your Studies <br><span class="text-primary">With Intelligent AI</span></h1>
        <p>Your all-in-one study companion. Upload notes, chat with AI, generate quizzes, and track your progress.</p>
        <div class="hero-buttons">
            <a href="pages/register.php" class="btn btn-primary">Get Started Free</a>
            <a href="#features" class="btn btn-outline">Learn More</a>
        </div>
        <div class="hero-stats">
            <div><h3>10k+</h3><p>Students</p></div>
            <div><h3>5k+</h3><p>Notes</p></div>
            <div><h3>1k+</h3><p>Quizzes</p></div>
        </div>
    </div>
    <div class="hero-image">
        <div class="floating-card card-1">📝 Smart Notes</div>
        <div class="floating-card card-2">🤖 AI Chat</div>
        <div class="floating-card card-3">📊 Progress</div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="container">
    <div class="section-header">
        <h2>Powerful Features</h2>
        <p>Everything you need to excel in your studies</p>
    </div>
    <div class="features-grid">
        <div class="feature-card">
            <div class="icon">🤖</div>
            <h3>AI Chat Assistant</h3>
            <p>Get instant answers to your study questions 24/7</p>
        </div>
        <div class="feature-card">
            <div class="icon">📝</div>
            <h3>Smart Notes</h3>
            <p>Upload, organize, and summarize your study materials</p>
        </div>
        <div class="feature-card">
            <div class="icon">⚡</div>
            <h3>Quiz Generator</h3>
            <p>Auto-generate quizzes from your notes</p>
        </div>
        <div class="feature-card">
            <div class="icon">📅</div>
            <h3>Study Planner</h3>
            <p>Create timetables and track daily goals</p>
        </div>
        <div class="feature-card">
            <div class="icon">🧠</div>
            <h3>Flashcards</h3>
            <p>Create digital flashcards for memorization</p>
        </div>
        <div class="feature-card">
            <div class="icon">📊</div>
            <h3>Progress Tracking</h3>
            <p>Visualize your performance with charts</p>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials">
    <div class="container">
        <h2>What Students Say</h2>
        <div class="testimonial-grid">
            <div class="card">
                <p>"This AI Study Assistant helped me pass my exams! The quiz generator is amazing."</p>
                <div class="user-info">
                    <div class="avatar">JS</div>
                    <div>
                        <h4>John Smith</h4>
                        <p>Computer Science</p>
                    </div>
                </div>
            </div>
            <div class="card">
                <p>"I love the note summarizer. It saves me so much time before exams."</p>
                <div class="user-info">
                    <div class="avatar">SW</div>
                    <div>
                        <h4>Sarah Wilson</h4>
                        <p>Medicine</p>
                    </div>
                </div>
            </div>
            <div class="card">
                <p>"The study planner keeps me organized. Highly recommended!"</p>
                <div class="user-info">
                    <div class="avatar">MJ</div>
                    <div>
                        <h4>Mike Johnson</h4>
                        <p>Engineering</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq container">
    <h2>Frequently Asked Questions</h2>
    <div class="faq-grid">
        <div class="card">
            <h4>Is this free?</h4>
            <p>Yes, the basic version is completely free for students.</p>
        </div>
        <div class="card">
            <h4>How does AI Chat work?</h4>
            <p>It uses advanced NLP to understand and answer your questions.</p>
        </div>
        <div class="card">
            <h4>Can I upload PDF notes?</h4>
            <p>Yes, we support PDF, DOC, and TXT file formats.</p>
        </div>
        <div class="card">
            <h4>Is my data secure?</h4>
            <p>Absolutely. We use encryption to protect your data.</p>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="contact container">
    <h2>Contact Us</h2>
    <div class="card contact-card">
        <form>
            <div class="form-group">
                <input type="text" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <input type="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <textarea placeholder="Your Message" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>