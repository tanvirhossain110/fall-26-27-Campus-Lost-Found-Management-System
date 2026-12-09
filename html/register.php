<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Create a Campus Lost and Found account">
  <title>Register | Campus Lost &amp; Found</title>
  <link rel="stylesheet" href="../css/auth.css">
</head>
<body>

  <header class="header">
    <a href="../index.php" class="logo">Campus<span>Lost&amp;Found</span></a>
    <div class="user-info">
      <a href="login.php" class="btn btn-small btn-light">Login</a>
    </div>
  </header>

  <nav class="topnav">
    <a href="../index.php">Home</a>
    <a href="../index.php#search">Search Items</a>
    <a href="../index.php#who">Who It's For</a>
    <a href="../index.php#how">How It Works</a>
    <a href="../index.php#hours">Office Hours</a>
    <a href="../index.php#contact">Contact Us</a>
  </nav>

  <main class="container">
    <div class="auth-box wide">
      <div class="card">
        <h2 class="page-title">Create your account</h2>
        <p class="page-subtitle">One registration page for students, faculty and officers.
          Choose who you are and the form will ask only for what we need. Fields marked * are required.</p>

        <div id="registerMessage" class="message"></div>

        <form id="registerForm" action="login.php" method="get" onsubmit="return validateRegister()">

          <!-- TYPE OF USER -->
          <fieldset>
            <legend>Step 1 &middot; I want to register as *</legend>
            <div class="type-grid">
              <label class="type-option" id="typeCardStudent" for="typeStudent">
                <input type="radio" id="typeStudent" name="userType" value="Student" onchange="showTypeFields()">
                <strong>Student</strong>
                <span class="hint">Report lost items, post found items and claim your belongings.</span>
              </label>
              <label class="type-option" id="typeCardFaculty" for="typeFaculty">
                <input type="radio" id="typeFaculty" name="userType" value="Faculty" onchange="showTypeFields()">
                <strong>Faculty</strong>
                <span class="hint">Report lost equipment and claim items for your department.</span>
              </label>
              <label class="type-option" id="typeCardOfficer" for="typeOfficer">
                <input type="radio" id="typeOfficer" name="userType" value="Officer" onchange="showTypeFields()">
                <strong>Officer</strong>
                <span class="hint">Manage the inventory and handovers. Needs admin approval.</span>
              </label>
            </div>
            <span class="error" id="userTypeError"></span>
            <p class="hint">Library admins are added by an existing admin from the Admin panel.</p>
          </fieldset>

          <!-- Everything below stays hidden until a type is chosen -->
          <div id="formBody" class="form-body">

            <!-- COMMON DETAILS (every type) -->
            <fieldset>
              <legend>Step 2 &middot; Personal information</legend>
              <table class="form-table">
                <tr>
                  <td><label for="fullName">Full Name: *</label></td>
                  <td>
                    <input type="text" id="fullName" name="fullName" placeholder="Your full name">
                    <span class="error" id="fullNameError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="email">Email: *</label></td>
                  <td>
                    <input type="email" id="email" name="email" placeholder="you@example.com">
                    <span class="error" id="emailError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="phone">Phone: *</label></td>
                  <td>
                    <input type="tel" id="phone" name="phone" placeholder="11 digits, e.g. 01712345678">
                    <span class="error" id="phoneError"></span>
                  </td>
                </tr>
                <tr>
                  <td>Gender: *</td>
                  <td>
                    <input type="radio" id="genderMale" name="gender" value="Male">
                    <label for="genderMale" class="option-label">Male</label>
                    <input type="radio" id="genderFemale" name="gender" value="Female">
                    <label for="genderFemale" class="option-label">Female</label>
                    <input type="radio" id="genderOther" name="gender" value="Other">
                    <label for="genderOther" class="option-label">Prefer not to say</label>
                    <span class="error" id="genderError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="dob">Date of Birth: *</label></td>
                  <td>
                    <input type="date" id="dob" name="dob">
                    <span class="error" id="dobError"></span>
                  </td>
                </tr>
              </table>
            </fieldset>

            <!-- STUDENT ONLY -->
            <fieldset id="studentFields" class="type-fields">
              <legend>Step 3 &middot; Student details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="studentId">Student ID: *</label></td>
                  <td>
                    <input type="text" id="studentId" name="studentId" placeholder="e.g. 23-51234-1">
                    <span class="error" id="studentIdError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="department">Department: *</label></td>
                  <td>
                    <select id="department" name="department">
                      <option value="">-- Select Department --</option>
                      <option value="CSE">CSE</option>
                      <option value="EEE">EEE</option>
                      <option value="BBA">BBA</option>
                      <option value="English">English</option>
                      <option value="Architecture">Architecture</option>
                    </select>
                    <span class="error" id="departmentError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="semester">Semester: *</label></td>
                  <td>
                    <select id="semester" name="semester">
                      <option value="">-- Select Semester --</option>
                      <option value="1st">1st</option>
                      <option value="2nd">2nd</option>
                      <option value="3rd">3rd</option>
                      <option value="4th">4th</option>
                      <option value="5th">5th</option>
                      <option value="6th">6th</option>
                      <option value="7th">7th</option>
                      <option value="8th">8th</option>
                    </select>
                    <span class="error" id="semesterError"></span>
                  </td>
                </tr>
                <tr>
                  <td>Lost item types you usually carry:</td>
                  <td>
                    <input type="checkbox" id="lostCS" name="usualItems" value="Electronics">
                    <label for="lostCS" class="option-label">Electronics</label>
                    <input type="checkbox" id="lostBags" name="usualItems" value="Bags">
                    <label for="lostBags" class="option-label">Bags</label>
                    <input type="checkbox" id="lostBooks" name="usualItems" value="Books">
                    <label for="lostBooks" class="option-label">Books</label>
                    <input type="checkbox" id="lostKeys" name="usualItems" value="Keys">
                    <label for="lostKeys" class="option-label">Keys</label>
                  </td>
                </tr>
              </table>
            </fieldset>

            <!-- FACULTY ONLY -->
            <fieldset id="facultyFields" class="type-fields">
              <legend>Step 3 &middot; Faculty details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="employeeId">Employee ID: *</label></td>
                  <td>
                    <input type="text" id="employeeId" name="employeeId" placeholder="e.g. EMP-1234">
                    <span class="error" id="employeeIdError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="designation">Designation: *</label></td>
                  <td>
                    <select id="designation" name="designation">
                      <option value="">-- Select Designation --</option>
                      <option value="Lecturer">Lecturer</option>
                      <option value="Assistant Professor">Assistant Professor</option>
                      <option value="Associate Professor">Associate Professor</option>
                      <option value="Professor">Professor</option>
                    </select>
                    <span class="error" id="designationError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="experience">Experience (years): *</label></td>
                  <td>
                    <input type="number" id="experience" name="experience" min="0" max="40" placeholder="0 - 40">
                    <span class="error" id="experienceError"></span>
                  </td>
                </tr>
                <tr>
                  <td>Preferred Contact: *</td>
                  <td>
                    <input type="radio" id="contactEmail" name="preferredContact" value="Email">
                    <label for="contactEmail" class="option-label">Email</label>
                    <input type="radio" id="contactPhone" name="preferredContact" value="Phone">
                    <label for="contactPhone" class="option-label">Phone</label>
                    <span class="error" id="preferredContactError"></span>
                  </td>
                </tr>
              </table>
            </fieldset>

            <!-- OFFICER ONLY -->
            <fieldset id="officerFields" class="type-fields">
              <legend>Step 3 &middot; Officer details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="staffId">Staff ID: *</label></td>
                  <td>
                    <input type="text" id="staffId" name="staffId" placeholder="e.g. STF-1234">
                    <span class="error" id="staffIdError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="officeLocation">Office Location: *</label></td>
                  <td>
                    <select id="officeLocation" name="officeLocation">
                      <option value="">-- Select Office --</option>
                      <option value="Main Gate Office">Main Gate Office</option>
                      <option value="Library Front Desk">Library Front Desk</option>
                      <option value="Student Affairs">Student Affairs</option>
                      <option value="Security Office">Security Office</option>
                    </select>
                    <span class="error" id="officeLocationError"></span>
                  </td>
                </tr>
                <tr>
                  <td>Shift: *</td>
                  <td>
                    <input type="radio" id="shiftMorning" name="shift" value="Morning">
                    <label for="shiftMorning" class="option-label">Morning (9 AM - 2 PM)</label>
                    <input type="radio" id="shiftEvening" name="shift" value="Evening">
                    <label for="shiftEvening" class="option-label">Evening (2 PM - 6 PM)</label>
                    <span class="error" id="shiftError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="officerAddress">Address: *</label></td>
                  <td>
                    <textarea id="officerAddress" name="officerAddress" rows="3" cols="30" placeholder="House, road, area, city"></textarea>
                    <span class="error" id="officerAddressError"></span>
                  </td>
                </tr>
              </table>
              <p class="hint">Officer accounts are checked by an admin. You can log in after approval.</p>
            </fieldset>

            <!-- ACCOUNT (every type) -->
            <fieldset>
              <legend>Step 4 &middot; Login details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="newUsername">Username: *</label></td>
                  <td>
                    <input type="text" id="newUsername" name="newUsername" placeholder="At least 4 characters, no spaces">
                    <span class="error" id="newUsernameError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="newPassword">Password: *</label></td>
                  <td>
                    <input type="password" id="newPassword" placeholder="At least 8 characters with a digit" onkeyup="showPasswordStrength()">
                    <span class="hint" id="strengthText"></span>
                    <span class="error" id="newPasswordError"></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="confirmPassword">Confirm Password: *</label></td>
                  <td>
                    <input type="password" id="confirmPassword" placeholder="Type the password again">
                    <span class="error" id="confirmPasswordError"></span>
                  </td>
                </tr>
              </table>
            </fieldset>

            <p>
              <input type="checkbox" id="terms" name="terms" onchange="toggleRegisterButton()">
              <label for="terms" class="option-label">I agree to the campus lost and found rules *</label>
            </p>

            <div class="form-buttons">
              <input type="submit" id="registerButton" class="btn" value="Create Account">
	      <br>
	      <br>
              <input type="reset" class="btn btn-secondary" value="Start Again" onclick="resetRegisterForm()">
            </div>
          </div>
        </form>

        <p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
      </div>
    </div>
  </main>

  <footer class="footer">
    &copy; 2026 Campus Lost &amp; Found Management System &middot; CSC 3215 Web Technologies
  </footer>

     <script src="../js/data.js"></script>
     <script src="../js/common.js"></script>
     <script src="../js/register.js"></script>
</body>
</html>
