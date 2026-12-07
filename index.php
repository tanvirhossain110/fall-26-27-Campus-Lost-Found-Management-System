<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Campus Lost and Found Management System: report lost items, post found items and claim your belongings">
  <title>Home | Campus Lost &amp; Found</title>
  <link rel="stylesheet" href="css/auth.css">
  <link rel="stylesheet" href="css/index.css">
</head>
<body>

  <header class="header">
    <a href="index.php" class="logo">Campus<span>Lost&amp;Found</span></a>
    <div class="user-info">
      <a href="html/login.php" class="btn btn-small btn-light">Login</a>
      <a href="html/register.php" class="btn btn-small">Register</a>
    </div>
  </header>

  <nav class="topnav">
    <a href="index.php" class="active">Home</a>
    <a href="#search">Search Items</a>
    <a href="#who">Who It's For</a>
    <a href="#how">How It Works</a>
    <a href="#hours">Office Hours</a>
    <a href="#contact">Contact Us</a>
  </nav>

  <div class="hero">
    <h1>Find what you have lost</h1>
    <p>Search every found item on campus, post what you picked up, and claim what belongs to you.</p>

    <div class="hero-search">
      <input type="text" id="catalogSearch" placeholder="Search by item name, category or location..." onkeyup="renderCatalog()">
      <select id="catalogCategory" onchange="renderCatalog()">
        <option value="All">All categories</option>
        <option value="Electronics">Electronics</option>
        <option value="Bags">Bags</option>
        <option value="ID Cards">ID Cards</option>
        <option value="Books">Books</option>
        <option value="Keys">Keys</option>
        <option value="Clothing">Clothing</option>
        <option value="Other">Other</option>
      </select>
    </div>
    <p class="hero-note">No account needed to search. <a href="#search" class="hero-link">See the results &darr;</a></p>
  </div>

  <main class="container">

    <!-- WHY CAMPUS LOST & FOUND -->
    <div class="feature-strip">
      <div class="feature">
        <span class="feature-icon">1</span>
        <h3>One account</h3>
        <p>Register once and log in from a single page, whether you are a student, faculty or officer.</p>
      </div>
      <div class="feature">
        <span class="feature-icon">3</span>
        <h3>Three simple steps</h3>
        <p>Report what you lost, post what you found, or claim what is yours.</p>
      </div>
      <div class="feature">
        <span class="feature-icon">&#10003;</span>
        <h3>Verified claims</h3>
        <p>Every claim is checked by a Claim Verification Officer before handover.</p>
      </div>
      <div class="feature">
        <span class="feature-icon">7</span>
        <h3>Open every day</h3>
        <p>The Lost &amp; Found Office is open Saturday to Thursday, with limited Friday hours.</p>
      </div>
    </div>

    <!-- SEARCH RESULTS -->
    <section id="search" class="home-section">
      <div class="section-heading">
        <h2>Found items on campus</h2>
        <p>Type in the search box above, or pick a category.</p>
      </div>
      <div class="card">
        <p class="result-count" id="catalogCount"></p>
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr><th>Item</th><th>Category</th><th>Found at</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody id="catalogBody"></tbody>
          </table>
        </div>
        <p class="hint">Think this is yours? <a href="html/register.php">Create a free account</a> or
          <a href="html/login.php">log in</a> to send a claim.</p>
      </div>
    </section>

    <!-- WHO IT'S FOR -->
    <section id="who" class="home-section">
      <div class="section-heading">
        <h2>Who is Campus Lost &amp; Found for?</h2>
        <p>Choose your type when you register. Everyone logs in from the same page.</p>
      </div>

      <div class="role-grid">
        <div class="role-card student">
          <span class="badge student">Student</span>
          <h3>Students</h3>
          <ul>
            <li>Report items you have lost</li>
            <li>Post items you have found</li>
            <li>Send a claim with proof of ownership</li>
            <li>Track the status of every claim</li>
          </ul>
          <a href="html/register.php" class="btn btn-success">Register as Student</a>
        </div>

        <div class="role-card visitor">
          <span class="badge visitor">Faculty</span>
          <h3>Faculty</h3>
          <ul>
            <li>Report lost equipment or documents</li>
            <li>Post items found in classrooms</li>
            <li>Claim items belonging to your department</li>
            <li>See the status of your claims</li>
          </ul>
          <a href="html/register.php" class="btn btn-success">Register as Faculty</a>
        </div>

        <div class="role-card librarian">
          <span class="badge librarian">Officer</span>
          <h3>Lost &amp; Found Officer</h3>
          <ul>
            <li>Keep the physical item inventory</li>
            <li>Schedule collection appointments</li>
            <li>Record every handover</li>
            <li>Match lost reports with found items</li>
          </ul>
          <a href="html/register.php" class="btn btn-success">Apply as Officer</a>
        </div>

        <div class="role-card admin">
          <span class="badge admin">Admin</span>
          <h3>Administrators</h3>
          <ul>
            <li>Manage users and roles</li>
            <li>Manage item categories and campus locations</li>
            <li>Verify ownership decisions</li>
            <li>Watch analytics and reports</li>
          </ul>
          <a href="html/login.php" class="btn">Admin Login</a>
        </div>
      </div>
    </section>

    <!-- HOW IT WORKS -->
    <section id="how" class="home-section">
      <div class="section-heading">
        <h2>How it works</h2>
        <p>Three simple steps.</p>
      </div>
      <div class="steps">
        <div class="step">
          <span class="step-number">1</span>
          <h3>Register</h3>
          <p>Open <a href="html/register.php">Register</a>, choose Student, Faculty or Officer,
             and fill in the details that type needs.</p>
        </div>
        <div class="step">
          <span class="step-number">2</span>
          <h3>Log in</h3>
          <p>Use the <a href="html/login.php">single login page</a>. Campus Lost &amp; Found opens your
             own dashboard automatically. Officers log in after an admin approves them.</p>
        </div>
        <div class="step">
          <span class="step-number">3</span>
          <h3>Use the service</h3>
          <p>Report, post, search and claim items, or manage the inventory,
             depending on your account.</p>
        </div>
      </div>
    </section>

    <!-- OFFICE HOURS AND CONTACT US -->
    <div class="row">
      <section id="hours" class="col home-section">
        <div class="card">
          <h3>Office hours</h3>
          <table class="data-table">
            <thead>
              <tr><th>Days</th><th>Hours</th></tr>
            </thead>
            <tbody>
              <tr><td>Sunday - Wednesday</td><td>9:00 AM - 5:00 PM</td></tr>
              <tr><td>Thursday</td><td>9:00 AM - 3:00 PM</td></tr>
              <tr><td>Friday</td><td>Closed</td></tr>
              <tr><td>Saturday</td><td>10:00 AM - 2:00 PM</td></tr>
            </tbody>
          </table>
          <p class="hint">The office may close early on public holidays and during university exams.</p>
        </div>
      </section>

      <section id="contact" class="col home-section">
        <div class="card">
          <h3>Contact Us</h3>
          <p><strong>Campus Lost &amp; Found Office</strong><br>
             American International University-Bangladesh (AIUB)</p>
          <table class="contact-table">
            <tr>
              <td>Address:</td>
              <td>408/1 (Old KA 66/1), Kuratoli, Kuril, Khilkhet, Dhaka 1229, Bangladesh</td>
            </tr>
            <tr>
              <td>Phone:</td>
              <td>+88 02 841 4046-9</td>
            </tr>
            <tr>
              <td>Email:</td>
              <td><a href="mailto:lostfound@aiub.edu">lostfound@aiub.edu</a></td>
            </tr>
            <tr>
              <td>Website:</td>
              <td><a href="https://www.aiub.edu" target="_blank">www.aiub.edu</a></td>
            </tr>
          </table>
          <p class="hint">Need help with an item? Visit the Lost &amp; Found Office near the main gate.</p>
        </div>
      </section>
    </div>

    <section class="home-section">
      <div class="cta-band">
        <h2>Lost something on campus?</h2>
        <p>It takes less than two minutes to create an account and report it.</p>
        <a href="html/register.php" class="btn btn-light">Create an account</a>
        <a href="html/login.php" class="btn btn-secondary">I already have one</a>
      </div>
    </section>

  </main>

  <footer class="footer">
    &copy; 2026 Campus Lost &amp; Found Management System &middot; CSC 3215 Web Technologies
  </footer>

  <script src="js/index.js"></script>
</body>
</html>
