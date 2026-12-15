<?php include 'header.php' ?>
<!-- Start main-content -->
<section class="page-title" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="auto-container">
        <div class="title-outer">
            <h1 class="title">Register Now</h1>
            <ul class="page-breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="training.php">Training</a></li>
                <li>Register Now</li>
            </ul>
        </div>
    </div>
</section>
<!-- end main-content -->

<!-- Registration Form Start -->
<section class="contact-details register-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10 contact_form_sec">
                <div class="sec-title text-center">
                    <span class="sub-title">Training Registration</span>
                    <h2>Register for IT Training</h2>
                    <div class="text">Fill in your details and our team will call you to confirm your course, batch timing and training mode (classroom or live online).</div>
                </div>

                <!-- Submits to Google Forms through the hidden iframe below -->
                <form id="contact_form"
                    action="https://docs.google.com/forms/d/e/1FAIpQLSeiOWYBQMfNAQhRrr0szKitlZFcbYMykdgDvC1WdGv25e4JxQ/formResponse"
                    method="POST" target="hidden_iframe" novalidate
                    onsubmit="return handleFormSubmit();">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="firstname" class="form-label">First Name</label>
                                <input class="form-control" type="text" id="firstname" name="entry.718998621" placeholder="Enter First Name" autocomplete="given-name" maxlength="50" required>
                                <div id="firstnameError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="lastname" class="form-label">Last Name / Initial</label>
                                <input class="form-control" type="text" id="lastname" name="entry.204641" placeholder="Enter Last Name or Initial" autocomplete="family-name" maxlength="50" required>
                                <div id="lastnameError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="dob" class="form-label">Date of Birth</label>
                                <input class="form-control" type="date" id="dob" name="entry.631299374" autocomplete="bday" required>
                                <div id="dobError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="age" class="form-label">Age</label>
                                <input class="form-control" type="text" id="age" name="entry.1653446907" placeholder="Enter Age" inputmode="numeric" maxlength="3" required>
                                <div id="ageError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input class="form-control" type="email" id="email" name="entry.1682925851" placeholder="Enter Email Address" autocomplete="email" required>
                                <div id="emailError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input class="form-control" type="tel" id="phone" name="entry.1828581327" placeholder="10-digit Mobile Number" inputmode="numeric" autocomplete="tel-national" maxlength="10" required>
                                <div id="phoneError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select class="form-control" id="gender" name="entry.1125846211" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                                <div id="genderError" class="error-message text-danger"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="course" class="form-label">Course</label>
                                <select class="form-control" id="course" name="entry.496348053" required>
                                    <option value="">Select Course</option>
                                    <option value="Full Stack Developer">Full Stack Developer</option>
                                    <option value="Data Science">Data Science</option>
                                    <option value="Machine Learning">Machine Learning</option>
                                </select>
                                <div id="courseError" class="error-message text-danger"></div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="entry.950109672" rows="3" placeholder="Enter Address" autocomplete="street-address" maxlength="200" required></textarea>
                        <div id="addressError" class="error-message text-danger"></div>
                    </div>
                    <div class="mb-3 text-center">
                        <button type="submit" id="registerBtn" class="theme-btn btn-style-one"><span class="btn-title">Register Now</span></button>
                    </div>
                    <div id="statusMessage" role="status" aria-live="polite"></div>
                    <p class="register-help text-center">Questions before registering? Call <a href="tel:+919443583356">+91 94435 83356</a></p>
                </form>
                <!-- Hidden iframe to handle form submission -->
                <iframe name="hidden_iframe" title="Form submission" style="display:none;" onload="if (window.regSubmitted) showSuccessMessage();"></iframe>
            </div>
        </div>
    </div>
</section>
<script>
(function () {
    var NAME_RE = /^[A-Za-z][A-Za-z.\s]*$/;
    var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/;
    var PHONE_RE = /^[6-9][0-9]{9}$/;

    function el(id) { return document.getElementById(id); }
    function val(id) { return el(id).value.trim(); }

    // Each rule returns an error message, or '' when the value is fine.
    var rules = {
        firstname: function (v) {
            if (!v) return 'First name is required.';
            if (!NAME_RE.test(v)) return 'Use letters only.';
            if (v.replace(/[.\s]/g, '').length < 2) return 'Enter at least 2 letters.';
            return '';
        },
        lastname: function (v) {
            if (!v) return 'Last name or initial is required.';
            if (!NAME_RE.test(v)) return 'Use letters only.';
            return '';
        },
        dob: function (v) {
            if (!v) return 'Date of birth is required.';
            if (new Date(v) > new Date()) return 'Date of birth cannot be in the future.';
            return '';
        },
        age: function (v) {
            if (!v) return 'Age is required.';
            if (!/^[0-9]{1,3}$/.test(v) || +v < 10 || +v > 99) return 'Enter a valid age.';
            return '';
        },
        email: function (v) {
            if (!v) return 'Email is required.';
            if (!EMAIL_RE.test(v)) return 'Enter a valid email address.';
            return '';
        },
        phone: function (v) {
            if (!v) return 'Phone number is required.';
            if (!PHONE_RE.test(v)) return 'Enter a valid 10-digit mobile number.';
            return '';
        },
        gender: function (v) { return v ? '' : 'Please select your gender.'; },
        course: function (v) { return v ? '' : 'Please select a course.'; },
        address: function (v) {
            if (!v) return 'Address is required.';
            if (v.length < 5) return 'Address must be at least 5 characters.';
            return '';
        }
    };

    function check(id) {
        var msg = rules[id](val(id));
        el(id + 'Error').textContent = msg;
        el(id).classList.toggle('is-invalid', !!msg);
        return !msg;
    }

    // Keep only digits in number fields, letters/dots/spaces in name fields.
    function filter(id, re) {
        el(id).addEventListener('input', function () {
            var clean = this.value.replace(re, '');
            if (clean !== this.value) this.value = clean;
        });
    }
    filter('phone', /[^0-9]/g);
    filter('age', /[^0-9]/g);
    filter('firstname', /[^A-Za-z.\s]/g);
    filter('lastname', /[^A-Za-z.\s]/g);

    // Fill age automatically from the date of birth.
    el('dob').addEventListener('change', function () {
        if (!this.value) return;
        var dob = new Date(this.value), now = new Date();
        var age = now.getFullYear() - dob.getFullYear();
        var m = now.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && now.getDate() < dob.getDate())) age--;
        if (age > 0 && age < 100) { el('age').value = age; check('age'); }
    });
    el('dob').max = new Date().toISOString().split('T')[0];

    // Validate a field when the user leaves it; clear the error once it is fixed.
    Object.keys(rules).forEach(function (id) {
        el(id).addEventListener('blur', function () { check(id); });
        el(id).addEventListener('input', function () {
            if (el(id).classList.contains('is-invalid')) check(id);
        });
        el(id).addEventListener('change', function () {
            if (el(id).classList.contains('is-invalid')) check(id);
        });
    });

    window.handleFormSubmit = function () {
        var firstBad = null;
        Object.keys(rules).forEach(function (id) {
            if (!check(id) && !firstBad) firstBad = id;
        });
        if (firstBad) { el(firstBad).focus(); return false; }

        window.regSubmitted = true;

        // Also email the registration to the company mailbox (send-mail.php).
        // Google Forms still gets the data, so a mail failure does not lose the registration.
        var mailData = new FormData();
        mailData.append('form_type', 'register');
        Object.keys(rules).forEach(function (id) { mailData.append(id, val(id)); });
        fetch('send-mail.php', { method: 'POST', body: mailData, keepalive: true }).catch(function () {});

        var btn = el('registerBtn');
        btn.disabled = true;
        btn.querySelector('.btn-title').textContent = 'Please wait...';
        return true; // submit to the hidden iframe
    };

    window.showSuccessMessage = function () {
        window.regSubmitted = false;
        el('contact_form').reset();
        var btn = el('registerBtn');
        btn.disabled = false;
        btn.querySelector('.btn-title').textContent = 'Register Now';

        var status = el('statusMessage');
        status.textContent = 'Thank you! Your registration was received. Our team will call you soon.';
        status.classList.add('form-submitted');
        setTimeout(function () {
            status.textContent = '';
            status.classList.remove('form-submitted');
        }, 8000);
    };
})();
</script>
<!-- Registration Form End -->
<?php include 'footer.php' ?>
