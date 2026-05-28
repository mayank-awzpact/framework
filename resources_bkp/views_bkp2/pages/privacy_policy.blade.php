@extends('layouts.app')

@section('content')

<style>
    /* Optional: Custom styles for better aesthetics */
    .hero-section {
        background-color: #f8f9fa;
    }
    .nav-link {
        color: #0d6efd;
        padding: 0.5rem 0;
    }
    .nav-link:hover {
        color: #0a58ca;
    }
    .card-title.h4 {
        color: #343a40;
    }
    .sticky-top {
        z-index: 1020; /* Ensures it stays on top */
    }
</style>

<main>
    <!-- Hero Section -->
    <section class="hero-section text-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <img src="{{ asset('storage/img/privacy.jpeg') }}" alt="Privacy Policy Illustration" class="img-fluid mb-4 rounded" style="max-height: 250px;">
                    <h1 class="display-4 fw-bold">Myitronline Privacy Policy</h1>
                    <p class="lead text-muted">Your privacy is our priority. This policy explains what information we collect, how we use it, and how we protect it. We are committed to being transparent and putting you in control of your data.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar Navigation -->
                <div class="col-lg-3 col-md-4">
                    <div class="sticky-top" style="top: 20px;">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <h4 class="card-title">Directory</h4>
                                <nav class="nav flex-column">
                                    <a class="nav-link" href="#who">1. Who we are</a>
                                    <a class="nav-link" href="#privacyData">2. Privacy of Customer Data</a>
                                    <a class="nav-link" href="#collect">3. Information Collection</a>
                                    <a class="nav-link" href="#informationUse">4. Information Use</a>
                                    <a class="nav-link" href="#policyAlteration">5. Alteration in our Policy</a>
                                    <a class="nav-link" href="#cookies">6. Cookies</a>
                                    <a class="nav-link" href="#do-not-track">7. Do Not Track Disclosure</a>
                                    <a class="nav-link" href="#retain-personal-data">8. Data Retention</a>
                                    <a class="nav-link" href="#protect-personal-data">9. Data Protection</a>
                                    <a class="nav-link" href="#linked-websites">10. Linked Websites</a>
                                    <a class="nav-link" href="#children">11. Children's Privacy</a>
                                    <a class="nav-link" href="#contact-us">12. Contact Us</a>
                                </nav>
                            </div>
                        </div>
                        <div class="card text-center shadow-sm d-none d-md-block">
                           <a href="https://clarityefiling.com/home/membership-premium">
                             <img src="{{ asset('img/offer/life_membership.svg') }}" class="card-img-top" alt="Membership Premium">
                           </a>
                            <div class="card-body">
                                <h5 class="card-title">Become a Member</h5>
                                <p class="card-text">Join our premium membership for exclusive benefits and expert assistance.</p>
                                <a href="https://clarityefiling.com/home/membership-premium" class="btn btn-primary">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Policy Details -->
                <div class="col-lg-9 col-md-8">
                    <div class="card shadow-sm mb-4" id="who">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">1. Who We Are</h2>
                            <p>Hello there and welcome to our Privacy Notice! This Notice applies to Myitronline, India’s largest and most trusted website that offers online preparation and filing of individual Income Tax Returns (ITR) or Legal Service. Established in 2011, Myitronline is based out of New Delhi. Since then, it has grown to build the largest customer base in this market segment. We work with business owners throughout their companies’ life cycles, helping them in legal and regulatory requirements and to overcome the obstacles blocking effective compliance.</p>
                            <p>This Privacy Notice applies to personal data collected by Myitronline through the Myitronline.com website, myitronline.com website, and other websites which we operate and where we post a direct link to this Privacy Notice. This Notice does not cover handling of your personal data as an employee or applicant, nor does it cover information collected by third-party sites.</p>
                            <div class="alert alert-warning mt-3" role="alert">
                                <strong>Please read this Privacy Notice carefully to understand how we collect and process personal data.</strong>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="privacyData">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">2. Privacy of Customer Data</h2>
                            <ul class="list-unstyled">
                                <li class="mb-3"><strong>a)</strong> This document is an electronic record under the Information Technology Act, 2000. It is computer-generated and requires no physical or digital signatures.</li>
                                <li class="mb-3"><strong>b)</strong> This document is published in accordance with Rule 3 (1) of the Information Technology (Intermediaries guidelines) Rules, 2011.</li>
                                <li class="mb-3"><strong>c)</strong> The domain www.myitronline.com is owned and operated by <b>Myitronline Global Services Private Limited</b>, registered at <strong>301, 3rd Floor Plot No. 51, Hasanpur, IP Extension, Patparganj, Delhi - 110092</strong>.</li>
                                <li class="mb-3"><strong>d)</strong> In this Policy, ‘You’ & ‘User’ refer to any person using our services. ‘We’, ‘Us’ & ‘Our’ refer to the Website and/or the Company.</li>
                                <li class="mb-3"><strong>e)</strong> Section headings are for organizational purposes only and hold no legal or contractual value.</li>
                                <li class="mb-3"><strong>f)</strong> Your use of the Website is governed by this Policy and our Terms of Use. By using our services, you accept these terms.</li>
                                <li class="mb-3"><strong>g)</strong> This Policy and our Terms constitute a legally binding agreement between you and the Company.</li>
                                <li class="mb-3"><strong>h)</strong> We reserve the right to amend this Policy at any time. Your continued use of the Website signifies your acceptance of any changes.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="collect">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">3. Personal and Other Information Collection</h2>
                            <p>We collect the following types of information to provide and improve our services:</p>
                             <ul class="list-group list-group-flush">
                                <li class="list-group-item"><strong>Identifiers:</strong> Your full name, address, email, phone number, and IP address.</li>
                                <li class="list-group-item"><strong>Account Payment Information:</strong> Credit/debit card numbers, signature, and bank wire transfer details.</li>
                                <li class="list-group-item"><strong>Commercial Information:</strong> Records of products or services you have purchased or considered.</li>
                                <li class="list-group-item"><strong>Internet Activity:</strong> Your browsing and search history, and interaction with our websites.</li>
                                <li class="list-group-item"><strong>Metadata:</strong> Information about communications delivered via our platform like source, destination, and duration.</li>
                                <li class="list-group-item"><strong>Geolocation Data:</strong> Location information for specific services like emergency services.</li>
                                <li class="list-group-item"><strong>Cookies and Other Technologies:</strong> As detailed in our cookie policy below.</li>
                                <li class="list-group-item"><strong>Sensory Data:</strong> Recordings of your interactions with our sales and customer support teams for quality assurance.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="informationUse">
                         <div class="card-body p-4">
                             <h2 class="card-title h4 border-bottom pb-2 mb-3">4. Information Use</h2>
                             <p>We use your information to operate, improve, and deliver our products and services. Specifically:</p>
                             <ul>
                                 <li class="mb-2">We <strong>do not sell or rent</strong> your personal or tax return information to anyone.</li>
                                 <li class="mb-2">We <strong>do not share</strong> your information with anyone outside of Myitronline for their promotional or marketing use.</li>
                                 <li class="mb-2">We may use service companies on our behalf, but they are not allowed to use your information for their own purposes.</li>
                                 <li class="mb-2">We use your information to manage your account, contact you, and provide a customized experience.</li>
                                 <li class="mb-2">We use your tax information solely to prepare and file your return and provide related services.</li>
                                 <li class="mb-2">We may access or disclose your information if required by law, such as in response to a court order or subpoena.</li>
                             </ul>
                         </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="policyAlteration">
                         <div class="card-body p-4">
                             <h2 class="card-title h4 border-bottom pb-2 mb-3">5. Alteration in our Privacy Policy</h2>
                             <ul>
                                 <li class="mb-2">We reserve the full right to make any changes to our privacy policy without prior notice.</li>
                                 <li class="mb-2">Any changes made will be posted on this page immediately.</li>
                                 <li class="mb-2">It is your responsibility to review our policies before choosing any of our services.</li>
                             </ul>
                         </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="cookies">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">6. Cookies</h2>
                            <p>To enhance your experience, our web pages use "cookies". Cookies are text files we place in your computer’s browser to store your preferences. They do not tell us your email address or other personal information unless you choose to provide it.</p>
                            <ul>
                                <li class="mb-2"><strong>a)</strong> We use cookies to analyze web page flow, measure promotional effectiveness, and promote trust and safety. You are free to decline our cookies if your browser permits, though doing so may interfere with your use of some of our site's features.</li>
                                <li class="mb-2"><strong>b)</strong> You may encounter cookies from third parties on certain pages of the websites that we do not control. We are not responsible for cookies placed by third parties.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="do-not-track">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">7. Do Not Track Disclosure</h2>
                            <p>Do Not Track (DNT) is a privacy preference that users can set in their web browsers. At this time, we do not respond to DNT browser settings or signals. For more information about DNT, visit <a href="http://www.allaboutdnt.org" target="_blank" rel="noopener">www.allaboutdnt.org</a>.</p>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="retain-personal-data">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">8. How long we retain your personal data</h2>
                            <p>We will only retain your personal data for as long as reasonably necessary to fulfill the purposes we collected it for, including for satisfying any legal, regulatory, or reporting requirements. After the applicable retention periods expire, your personal data will be deleted or anonymized.</p>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="protect-personal-data">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">9. How we protect your personal data</h2>
                            <p>Myitronline takes precautions including administrative, technical, and physical measures to help safeguard against loss, alteration, and unauthorized access to the personal data we process. However, no provider can guarantee absolute security. You are responsible for protecting your account password and limiting access to your devices. If you believe your password has been compromised, please notify us immediately at <a href="mailto:privacy@myitronline.com">privacy@myitronline.com</a>.</p>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="linked-websites">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">10. Linked Websites</h2>
                            <p>Our websites may contain hyperlinks to other websites ("third-party sites"). We are not responsible for the privacy practices of any third-party sites. We encourage you to read the privacy notice of each site you visit to understand how your information is used and protected.</p>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="children">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">11. Children's Privacy</h2>
                            <p>Our websites, products, and services are not directed to children (under 13 in the U.S. or 16 in the EEA), and we do not knowingly collect personal data directly from children. If you believe a child has disclosed personal data to us, please contact us.</p>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4" id="contact-us">
                        <div class="card-body p-4">
                            <h2 class="card-title h4 border-bottom pb-2 mb-3">12. How to Contact Us</h2>
                            <p>If you have questions or concerns about this Privacy Notice, please contact our privacy team at <a href="mailto:privacy@myitronline.com">privacy@myitronline.com</a>.</p>
                            <hr>
                            <h5>To contact us in writing:</h5>
                            <p class="mb-0"><strong>Myitronline Global Services Private Limited.</strong><br>
                                Attn: Legal – Privacy<br>
                                Office No. 301 - 3rd Floor Plot No. 51 HASANPUR, IP Ext, Patparganj, Delhi, 110092 INDIA
                            </p>
                            <hr>
                            <h5>Grievance Officer</h5>
                            <p class="mb-0">In accordance with the Information Technology Act 2000, the name and contact details of the Grievance Officer are provided below:<br>
                                <strong>Krishna Gopal Varshney</strong><br>
                                <a href="mailto:support@myitroline.com">support@myitroline.com</a>
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</main>

@endsection
