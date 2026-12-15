<?php include 'header.php' ?>
        <!-- Start main-content -->
        <section class="page-title" style="background-image: url(assets/images/background/page-title.jpg);">
            <div class="auto-container">
                <div class="title-outer">
                    <h1 class="title">Contact Us</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- end main-content -->
            <!--Contact Details Start-->
            <section class="contact-details">
                <div class="auto-container">
                    <div class="row gx-lg-5 gy-5">
                        <div class="col-xl-5 col-lg-6">
                            <div class="contact-details__right">
                                <div class="sec-title mb-2">
                                    <span class="sub-title">Need any help?</span>
                                    <h2>Get in Touch with Us</h2>
                                    <div class="text">Have a project in mind or a question about our training? Call or email us and we will get back to you.</div>
                                </div>
                                <ul class="list-unstyled contact-details__info mt-3">
                                    <li>
                                        <div class="icon"><span class="lnr-icon-phone-plus"></span></div>
                                        <div class="text">
                                            <h6>Call us</h6>
                                            <a href="tel:+919443583356">94435 83356</a>, <a href="tel:+919080685175">90806 85175</a>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon"><span class="lnr-icon-envelope1"></span></div>
                                        <div class="text">
                                            <h6>Email us</h6>
                                            <a href="mailto:admin@macvelsoftware.com">admin@macvelsoftware.com</a>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon"><span class="lnr-icon-location"></span></div>
                                        <div class="text">
                                            <h6>Visit us</h6>
                                            <address class="mb-0">State Bank Colony, near Ragland Nursery &amp; Primary School, Satchiyapuram, Sivakasi, Tamil Nadu 626124</address>
                                        </div>
                                    </li>
                                </ul>
                                <div class="btn-box contact-btns d-flex flex-wrap gap-3 mt-4">
                                    <a href="tel:+919443583356" class="theme-btn btn-style-one"><span class="btn-title"><i class="fa fa-phone me-2"></i>Call Now</span></a>
                                    <a href="https://www.google.com/maps/dir/?api=1&amp;destination=Macvel+Software+Solutions+Private+Limited%2C+Sivakasi" class="theme-btn btn-style-one bg-dark" target="_blank" rel="noopener"><span class="btn-title"><i class="fa fa-map-marker-alt me-2"></i>Get Directions</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-7 col-lg-6">
                            <div class="sec-title mb-3">
                                <span class="sub-title">Our Location</span>
                                <h2>Find Us in Sivakasi</h2>
                            </div>
                            <iframe class="contact-map"
                                title="Macvel Software Solutions Private Limited location on Google Maps"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d245.96772578544082!2d77.78311796483915!3d9.466595868511858!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b06cf54994422a7%3A0xc86fbd6f79934660!2sMacvel%20Software%20Solutions%20Private%20Limited!5e0!3m2!1sen!2sin!4v1797270390312!5m2!1sen!2sin"
                                width="100%" height="450" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </section>
            <!--Contact Details End-->

            <!-- Contact Form: sent to the company mailbox by send-mail.php -->
            <section class="contact-form-section">
                <div class="auto-container">
                    <div class="row justify-content-center">
                        <div class="col-xl-8 col-lg-10">
                            <div class="contact-form-card">
                                <div class="sec-title text-center">
                                    <span class="sub-title">Write to Us</span>
                                    <h2>Send Us a Message</h2>
                                    <div class="text">Tell us about your project or ask about our training. We reply by phone or email.</div>
                                </div>
                                <form id="enquiryForm" novalidate>
                                    <input type="hidden" name="form_type" value="contact">
                                    <div class="hp-field" aria-hidden="true">
                                        <label for="cf-website">Website</label>
                                        <input type="text" id="cf-website" name="website" tabindex="-1" autocomplete="off">
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <label for="cf-name" class="form-label">Your Name</label>
                                            <input type="text" class="form-control" id="cf-name" name="name" maxlength="80" autocomplete="name" placeholder="Enter Your Name" required>
                                            <div class="error-message text-danger" data-for="name"></div>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <label for="cf-phone" class="form-label">Phone Number</label>
                                            <input type="tel" class="form-control" id="cf-phone" name="phone" maxlength="10" inputmode="numeric" autocomplete="tel-national" placeholder="10-digit Mobile Number" required>
                                            <div class="error-message text-danger" data-for="phone"></div>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <label for="cf-email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" id="cf-email" name="email" maxlength="120" autocomplete="email" placeholder="Enter Email Address" required>
                                            <div class="error-message text-danger" data-for="email"></div>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <label for="cf-subject" class="form-label">I Am Interested In</label>
                                            <select class="form-control" id="cf-subject" name="subject" required>
                                                <option value="">Select a Topic</option>
                                                <option value="Software Project">Software Project</option>
                                                <option value="Mobile App">Mobile App</option>
                                                <option value="Training">Training</option>
                                                <option value="Website / SEO">Website / SEO</option>
                                                <option value="Other">Other</option>
                                            </select>
                                            <div class="error-message text-danger" data-for="subject"></div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="cf-message" class="form-label">Message</label>
                                            <textarea class="form-control" id="cf-message" name="message" rows="4" maxlength="3000" placeholder="How can we help you?" required></textarea>
                                            <div class="error-message text-danger" data-for="message"></div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" id="enquiryBtn" class="theme-btn btn-style-one"><span class="btn-title">Send Message</span></button>
                                    </div>
                                    <div id="enquiryStatus" class="form-status" role="status" aria-live="polite"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <script>
            (function () {
                var form = document.getElementById('enquiryForm');
                var rules = {
                    name: function (v) { return v.length >= 2 ? '' : 'Please enter your name.'; },
                    phone: function (v) { return /^[6-9][0-9]{9}$/.test(v) ? '' : 'Enter a valid 10-digit mobile number.'; },
                    email: function (v) { return /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(v) ? '' : 'Enter a valid email address.'; },
                    subject: function (v) { return v ? '' : 'Please select a topic.'; },
                    message: function (v) { return v.length >= 10 ? '' : 'Please write at least 10 characters.'; }
                };
                function check(name) {
                    var input = form.elements[name], msg = rules[name](input.value.trim());
                    form.querySelector('[data-for="' + name + '"]').textContent = msg;
                    input.classList.toggle('is-invalid', !!msg);
                    return !msg;
                }
                form.elements.phone.addEventListener('input', function () { this.value = this.value.replace(/[^0-9]/g, ''); });
                Object.keys(rules).forEach(function (name) {
                    form.elements[name].addEventListener('blur', function () { check(name); });
                    form.elements[name].addEventListener('input', function () { if (this.classList.contains('is-invalid')) check(name); });
                });
                function status(text, ok) {
                    var s = document.getElementById('enquiryStatus');
                    s.textContent = text;
                    s.className = 'form-status ' + (ok ? 'is-success' : 'is-error');
                }
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var firstBad = null;
                    Object.keys(rules).forEach(function (name) { if (!check(name) && !firstBad) firstBad = name; });
                    if (firstBad) { form.elements[firstBad].focus(); return; }
                    var btn = document.getElementById('enquiryBtn'), label = btn.querySelector('.btn-title');
                    btn.disabled = true; label.textContent = 'Sending...';
                    fetch('send-mail.php', { method: 'POST', body: new FormData(form) })
                        .then(function (r) { return r.json(); })
                        .then(function (d) { status(d.message, d.ok); if (d.ok) form.reset(); })
                        .catch(function () { status('Sorry, something went wrong. Please call us on +91 94435 83356.', false); })
                        .then(function () { btn.disabled = false; label.textContent = 'Send Message'; });
                });
            })();
            </script>

    <?php include 'footer.php' ?>