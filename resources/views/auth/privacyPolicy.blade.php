<!DOCTYPE html>
<html lang="en">
<head>

<?php 
 /*  define('ADMIN_LOGIN','pragati'); 
  define('ADMIN_PASSWORD','Pragati@5723'); // Could be hashed too.
  if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW']) 
      || ($_SERVER['PHP_AUTH_USER'] != ADMIN_LOGIN) 
      || ($_SERVER['PHP_AUTH_PW'] != ADMIN_PASSWORD)) { 
    header('HTTP/1.1 401 Unauthorized'); 
    header('WWW-Authenticate: Basic realm="Password For Application"'); 
    exit("Access Denied: Username and password required."); 
  }  */
?>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pragati | Log in (v2)</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link href="{{ asset('theme/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

  <!--<link rel="stylesheet" href="{{  URL::asset('theme/plugins/fontawesome-free/css/all.min.css')}}">-->
  <!-- icheck bootstrap -->
  <link href="{{ asset('theme/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}" rel="stylesheet">

  <!--<link rel="stylesheet" href="{{  URL::asset('theme/plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">-->
  <!-- Theme style -->
  <link href="{{ asset('theme/dist/css/adminlte.min.css') }}" rel="stylesheet">
<!--   <link rel="stylesheet" href="{{  URL::asset('theme/dist/css/adminlte.min.css') }}">
 -->
 <style>
body{
  background:#dcfcfb;
}
header{
  background:#fff;
  margin-bottom:20px;
}
footer{
  background:#006eb9;
  padding:15px 0;
  margin-top:30px
}
 </style>
 </head>
<body >
<header>
<div class="container">
  <div class="col-md-4">
  <a href="#" class="brand-link" style="background:#fff; text-align:left; padding:0;">
    <img src="{{  URL::asset('theme/dist/img/pragati-logo.png')}}" alt="Pragati"  style=" width:100px; height:56px">
  </a>
  </div>
</div>
</header>

<div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="text-block">
                                <h3 class="type--bold">Privacy Policy</h3>
                            </div>

                            <p class="mb10">This privacy policy has been compiled to better serve those who are concerned with how their 'Personally Identifiable Information' (PII) is being used online. PII, as used in US privacy law and information security, is information that can be used on its own or with other information to identify, contact, or locate a single person, or to identify an individual in context. Please read our privacy policy carefully to get a clear understanding of how we collect, use, protect or otherwise handle your Personally Identifiable Information in accordance with our website.</p>

                              <h5 class="mb0 pt20">What personal information do we collect from the people that visit our blog, website or app?</h5>
                              <p class="mb10">When ordering or registering or enquiring on our site, as appropriate, you may be asked to enter your name, email address, phone number or other details to help you with your experience.</p>

                              <h5 class="mb0 pt20">When do we collect information?</h5>
                              <p class="mb10">We collect information from you when you fill out a form or enter information on our site.</p> 
                              
                              <h5 class="mb0 pt20">How do we use your information?</h5>
                              <p class="mb0">We may use the information we collect from you when you register, make a purchase, sign up for our newsletter, respond to a survey or marketing communication, surf the website, or use certain other site features in the following ways:</p>     
                              <ul class="bullets mb10">
                                <li>To personalize user's experience and to allow us to deliver the type of content and product offerings in which you are most interested.</li>
                                <li>To improve our website in order to better serve you.</li>
                                <li>To allow us to better service you in responding to your customer service requests.</li>
                              </ul>
                              <p></p> 
                              <h5 class="mb0 pt20">How do we protect visitor information?</h5>
                              <ul class="bullets mb10">
                                <li>We use vulnerability scanning and/or scanning to PCI standards.</li>
                                <li>We use Malware Scanning. which you are most interested.</li>
                              </ul>
                              <h5 class="mb0 pt20">Third Party Disclosure</h5>
                              <p class="mb10">Occasionally, at our discretion, we may include or offer third party products or services on our website. These third party sites have separate and independent privacy policies. We therefore have no responsibility or liability for the content and activities of these linked sites. Nonetheless, we seek to protect the integrity of our site and welcome any feedback about these sites.</p>

                              <h5 class="mb0 pt20">Google</h5>
                              <p class="mb10">Google's advertising requirements can be summed up by Google's Advertising Principles. They are put in place to provide a positive experience for users. https://support.google.com/adwordspolicy/answer/1316548?hl=en<br><br>
                              We have not enabled Google AdSense on our site but we may do so in the future.</p> 
                              
                              <h5 class="mb0 pt20">California Online Privacy Protection Act</h5>
                              <p class="mb0">CalOPPA is the first state law in the nation to require commercial websites and online services to post a privacy policy. The law's reach stretches well beyond California to require a person or company in the United States (and conceivably the world) that operates websites collecting personally identifiable information from California consumers to post a conspicuous privacy policy on its website stating exactly the information being collected and those individuals with whom it is being shared, and to comply with this policy. - See more at: <a target="_blank" href="https://consumercal.org/california-online-privacy-protection-act-caloppa/#sthash.0FdRbT51.dpuf">https://consumercal.org/california-online-privacy-protection-act-caloppa/#sthash.0FdRbT51.dpuf</a><br>
                                According to CalOPPA we agree to the following:
                              </p>
                                  <ul class="bullets mb10">
                                    <li>Users can visit our site anonymously</li>
                                    <li>Once this privacy policy is created, we will add a link to it on our home page, or as a minimum on the first significant page after entering our website.</li>
                                    <li>Our Privacy Policy link includes the word 'Privacy', and can be easily be found on the page specified above.</li>
                                  </ul>
                                <p class="mb10">Users will be notified of any privacy policy changes on our Privacy Policy page</p>
                                <h5 class="mb0 pt20">How does our site handle do not track signals?</h5>
                                 <p class="mb10">We honor do not track signals and do not track, plant cookies, or use advertising when a Do Not Track (DNT) browser mechanism is in place.</p>

                                 <h5 class="mb0 pt20">Does our site allow third party behavioral tracking?</h5>
                                 <p class="mb10">It's also important to note that we do not allow third party behavioral tracking</p> 
                                  
                                 <h5 class="mb0 pt20">COPPA (Children Online Privacy Protection Act)</h5>
                                 <p>When it comes to the collection of personal information from children under 13, the Children's Online Privacy Protection Act (COPPA) puts parents in control. The Federal Trade Commission, the nation's consumer protection agency, enforces the COPPA Rule, which spells out what operators of websites and online services must do to protect children's privacy and safety online.
                                 </p>
                                 <p class="mb10">We do not specifically market to children under 13.</p>
                                 
                                 <h5 class="mb0 pt20">Fair Information Practices</h5>
                                 <p>The Fair Information Practices Principles form the backbone of privacy law in the United States and the concepts they include have played a significant role in the development of data protection laws around the globe. Understanding the Fair Information Practice Principles and how they should be implemented is critical to comply with the various privacy laws that protect personal information.</p>
                                 <p>In order to be in line with Fair Information Practices we will take the following responsive action, should a data breach occur, We will notify the users via email within 7 business days</p>
                                 <p class="mb10">We also agree to the individual redress principle, which requires that individuals have a right to pursue legally enforceable rights against data collectors and processors who fail to adhere to the law. This principle requires not only that individuals have enforceable rights against data users, but also that individuals have recourse to courts or a government agency to investigate and/or prosecute non-compliance by data processors.</p>

                                 <h5 class="mb0 pt20">CAN SPAM Act</h5>
                                 <p>The CAN-SPAM Act is a law that sets the rules for commercial email, establishes requirements for commercial messages, gives recipients the right to have emails stopped from being sent to them, and spells out tough penalties for violations.</p>

                                 <p class="mb10">If we collect your email address, it will be in accordance with CANSPAM and we agree to the following:<br>
                                 If at any time you would like to unsubscribe from receiving future emails, you can email us at and we will promptly remove you from ALL correspondence.</p> 
                                  
                                 <h5 class="mb0 pt20">Contacting Us</h5>
                                 <p class="mb10">If there are any questions regarding this privacy policy you may contact us using the information below.<br>
                                  www.pragatimilk.com<br><br>
                                  Pragati Milk Products Private Limited<br> Plot No - 71/A/1 & 71/A , <br>New Industrial Estate, Jagatpur,Cuttack, Odisha<br><br>
                                  info@pragatimilk.com<br><br>
                                  +91 9437002840 (Sales)<br>
                                  +91 9437028374 (Milk Procurement)<br>

                                   </p>
                            
                        </div>
                    </div>
                    <!--end of row-->
                </div>
                <footer>
                  <div class="container">
                  <p style="color:#fff; margin:0;"><strong>Copyright © 2022-2023 <a href="www.pragatimilk.com" style="color:#fff;">Pragati</a>.</strong></p>
                  </div>
                </footer>

<!-- jQuery -->
<script src="{{  URL::asset('theme/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{  URL::asset('theme/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{  URL::asset('theme/dist/js/adminlte.min.js')}}"></script>

</body>
</html>
