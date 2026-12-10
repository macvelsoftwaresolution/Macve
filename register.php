<?php include 'header.php' ?>
<!-- Start main-content -->
<section class="page-title" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="auto-container">
        <div class="title-outer">
            <h1 class="title">Register Now</h1>
            <ul class="page-breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Register Now</li>
            </ul>
        </div>
    </div>
</section>
<!-- end main-content -->
<!--Contact Details Start-->
<section class="contact-details">
    <div class="container ">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-6 contact_form_sec">
                <div class="sec-title text-center">
                    <h2>Register - Macvel Software</h2>
                </div>
                <!-- Contact Form -->
                <form id="contact_form"
                    action="https://docs.google.com/forms/d/e/1FAIpQLSeiOWYBQMfNAQhRrr0szKitlZFcbYMykdgDvC1WdGv25e4JxQ/formResponse"
                    method="POST" autocomplete="off" 
                    target="hidden_iframe"
                    onsubmit="return handleFormSubmit();">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="firstname" class="form-label">First Name</label>
                                <input class="form-control" type="text" required placeholder="Enter First Name" id="firstname" name="entry.718998621"  oninput="validateFirstName(event)" required>
                                <div id="firstnameError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="lastname" class="form-label">Last Name</label>
                                <input name="entry.204641" class="form-control" type="text" id="lastname" required placeholder="Enter Last Name" oninput="validateLastName(event)">
                                <div id="lastnameError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="dob" class="form-label">DOB</label>
                                <input name="entry.631299374" class="form-control" type="date" id="dob" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="age" class="form-label">Age</label>
                                <input name="entry.1653446907" class="form-control" id="age" type="text" placeholder="Enter Age" oninput="validateAge(event)" required>
                                 <div id="ageError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input name="entry.1682925851" class="form-control" type="email" placeholder="Enter Email Address" id="email" oninput="validateEmail()" required>
                                <div id="emailError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input class="form-control" id="phone" type="text" name="entry.1828581327" maxlength="10"  minlength="10" placeholder="Enter Phone Number" oninput="validatePhoneNumber(event)" required >
                                <div id="phoneError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select name="entry.1125846211" class="form-control" id="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="course" class="form-label">Course</label>
                                <select name="entry.496348053" class="form-control" id="course" required>
                                    <option value="">Select Course</option>
                                    <option value="Full Stack Developer">Full Stack Developer</option>
                                    <option value="Data Science">Data Science</option>
                                    <option value="Machine Learning">Machine Learning</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea name="entry.950109672" class="form-control" id="address" rows="5" required placeholder="Enter Address" oninput="validateAddress()"></textarea>
                        <div id="addressError" class="error-message text-danger"></div>
                    </div>
                    <div class="mb-3 text-center"> 
                        <button type="submit" class="theme-btn btn-style-one" data-loading-text="Please wait..."><span
                            class="btn-title">Register Now</span></button> 
                    </div>
                    <div id="statusMessage"></div>
                </form>
                <!-- Hidden iframe to handle form submission -->
                <iframe name="hidden_iframe" style="display:none;" onload="if (submitted) showSuccessMessage();"></iframe>
                <!-- Contact Form Validation-->
            </div>
        </div>
    </div>
</section>
<script>
 function validateFirstName(event) {
    var nameInput = document.getElementById('firstname');
    var errorMessage = document.getElementById('firstnameError');
    var value = nameInput.value;
    var key = event.data;
    if (key && !/^[a-zA-Z\s]*$/.test(key)) {
        nameInput.value = value.slice(0, -1);
        errorMessage.textContent = "Please enter only letters and spaces.";
        return false;
    }
    if (value.trim().length < 3) {
        errorMessage.textContent = "First Name must be at least 3 characters long.";
    } else if (value.trim().length > 50) {
        errorMessage.textContent = "First Name must not exceed 50 characters.";
    } else {
        errorMessage.textContent = "";
    }

    return true;
}
 function validateLastName(event) {
    var nameInput = document.getElementById('lastname');
    var errorMessage = document.getElementById('lastnameError');
    var value = nameInput.value;
    var key = event.data;
    if (key && !/^[a-zA-Z\s]*$/.test(key)) {
        nameInput.value = value.slice(0, -1);
        errorMessage.textContent = "Please enter only letters and spaces.";
        return false;
    }
    if (value.trim().length < 1) {
        errorMessage.textContent = "Last Name must be at least 1 character long.";
    } else if (value.trim().length > 50) {
        errorMessage.textContent = "Last Name must not exceed 50 characters.";
    } else {
        errorMessage.textContent = "";
    }

    return true;
}
function validateAge(event) {
    var ageInput = document.getElementById('age');
    var errorMessage = document.getElementById('ageError');
    var value = ageInput.value;
    var key = event.data;
    
    if (key && !/^[0-9]*$/.test(key)) {
        ageInput.value = value.slice(0, -1);
        errorMessage.textContent = "Please enter only numbers.";
        return false;
    }
    if (value.trim().length < 1) {
        errorMessage.textContent = "Age is required.";
    } else if (!/^[0-9]{1,3}$/.test(value)) {
        errorMessage.textContent = "Please enter a valid age (1 to 3 digits).";
    } else {
        errorMessage.textContent = "";
    }

    return true;
}
function validateAddress() {
    var addressInput = document.getElementById('address');
    var errorMessage = document.getElementById('addressError');
    var value = addressInput.value;
    
    if (value.trim().length < 5) {
        errorMessage.textContent = "Address must be at least 5 characters long.";
    } else if (value.trim().length > 200) {
        errorMessage.textContent = "Address must not exceed 200 characters.";
    } else {
        errorMessage.textContent = "";
    }

    return true;
}
function validateEmail() {
    var emailInput = document.getElementById('email');
    var errorMessage = document.getElementById('emailError');
    var value = emailInput.value;
    
    var emailRegex = /^[^\s@]+@[^\s@]+\.(com|org|net|edu|co\.uk)$/i;
    
    if (value.trim().length < 1) {
        errorMessage.textContent = "Email is required.";
    } else if (!emailRegex.test(value)) {
        errorMessage.textContent = "Please enter a valid email address.";
    } else {
        errorMessage.textContent = "";
    }

    return true;
}
function validatePhoneNumber(event) {
    var phoneInput = document.getElementById('phone');
    var errorMessage = document.getElementById('phoneError');
    var value = phoneInput.value;
    var key = event.data;

    if (key && !/^[0-9]*$/.test(key)) {
        phoneInput.value = value.slice(0, -1);
        errorMessage.textContent = "Please enter only numbers.";
        return false;
    }
    if (value.trim().length < 10) {
        errorMessage.textContent = "Phone number must be at least 10 digits long.";
    } else if (value.trim().length > 10) {
        errorMessage.textContent = "Phone number must not exceed 10 digits.";
    } else {
        errorMessage.textContent = "";
    }

    return true;
}
 
 
    let submitted = false;
    
 function handleFormSubmit() {
    const fullName = document.getElementById('firstname');
    const lastName = document.getElementById('lastname');
    const email = document.getElementById('email');
    const age = document.getElementById('age');
    const phone = document.getElementById('phone');
    const dob = document.getElementById('dob');
    const address = document.getElementById('address');
    const course = document.getElementById('course');
    const gender = document.getElementById('gender');

    const firstnameError = document.getElementById('firstnameError');
    const lastnameError = document.getElementById('lastnameError');
    const ageError = document.getElementById('ageError');
    const emailError = document.getElementById('emailError');
    const phoneError = document.getElementById('phoneError');
    const addressError = document.getElementById('addressError'); 

    // Clear previous errors
    firstnameError.textContent = '';
    lastnameError.textContent = '';
    ageError.textContent = '';
    emailError.textContent = '';
    phoneError.textContent = '';
    addressError.textContent = ''; 

    let isValid = true;

    // Validate First Name
    if (!fullName.value.trim()) {
        firstnameError.textContent = 'Full Name is required';
        isValid = false;
    } else if (!/^[A-Za-z\s]{3,}$/.test(fullName.value.trim())) {
        firstnameError.textContent = 'Enter a valid name (only letters, min 3 characters)';
        isValid = false;
    }

    // Validate Last Name
    if (!lastName.value.trim()) {
        lastnameError.textContent = 'Last Name is required';
        isValid = false;
    } else if (!/^[A-Za-z\s]{1,}$/.test(lastName.value.trim())) {
        lastnameError.textContent = 'Enter a valid name (only letters, min 1 character)';
        isValid = false;
    }

    // Validate Age
    if (!age.value.trim()) {
        ageError.textContent = 'Age is required';
        isValid = false;
    } else if (!/^[0-9]{1,3}$/.test(age.value.trim())) {
        ageError.textContent = 'Enter a valid age';
        isValid = false;
    }

    // Validate Email
    if (!email.value.trim()) {
        emailError.textContent = 'Email is required';
        isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.(com|in|org|net|co\.uk|edu)$/i.test(email.value.trim())) {
        emailError.textContent = 'Enter a valid email';
        isValid = false;
    }

    // Validate Phone
    if (!phone.value.trim()) {
        phoneError.textContent = 'Phone is required';
        isValid = false;
    } else if (!/^[1-9][0-9]{9}$/.test(phone.value.trim())) {
        phoneError.textContent = 'Enter a valid 10-digit phone number';
        isValid = false;
    }

    // Validate Address
    if (!address.value.trim()) {
        addressError.textContent = 'Address is required';
        isValid = false;
    }

    // Validate Gender
    if (!gender.value.trim()) {
        genderError.textContent = 'Gender is required';
        isValid = false;
    }

    // Validate Course
    if (!course.value.trim()) {
        courseError.textContent = 'Course selection is required';
        isValid = false;
    }

    if (isValid) {
        submitted = true;
        return true; // allow form to submit to iframe
    } else {
        return false; // block submission
    }
}

    
    function showSuccessMessage() {
      const form = document.getElementById('contact_form');
      form.reset();
       document.getElementById('statusMessage').classList.add('form-submitted');
      const status = document.getElementById('statusMessage');
      status.textContent = 'Form submitted successfully!';
      status.classList.add('text-success');
    
      setTimeout(() => {
        status.textContent = '';
         status.classList.remove('form-submitted');
        status.classList.remove('text-success');
      }, 4000);
    }
</script>
<!--Contact Details End-->
<?php include 'footer.php' ?>