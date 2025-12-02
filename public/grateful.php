<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width">
        <title>Inspirookqle | Request accepted!</title>
        <meta property="og:title" content="Inspirookqle | Request accepted!" />
        <meta property="og:image" content="main.png"/>
        
        <meta property="og:description" content="Inspirookqle | Request accepted!">
        <meta name="description" content="Inspirookqle | Request accepted!">

        <link rel="stylesheet" href="files/st-css/bootstrap.css">
        <link rel="stylesheet" href="files/st-css/bootstrap-icons.css">

        <script src="files/dir_src/jquery.min.js"></script>
        <script src="files/dir_src/bootstrap.min.js"></script>
        <script src="files/dir_src/slick.js"></script>

        <link rel="stylesheet" href="files/st-css/slick.css"/>
		<link rel="stylesheet" href="files/st-css/slick-theme.css" />
        

        <link rel="shortcut icon" href="main.png" type="image/x-icon">
        <link href="https://fonts.googleapis.com/css2?family=Comme:wght@100..900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap" rel="stylesheet">

        

        
        </head>

        <body>

            <style>#privacy-consent-overlay {
	position: fixed;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	background-color: rgba(0, 0, 0, 0.6);
	display: flex;
	justify-content: center;
	align-items: center;
	z-index: 9998;
}

#privacy-consent-modal {
	position: fixed;
	bottom: 20px;
	right: 20px;
	width: calc(100% - 40px);
	max-width: 450px;
	background-color: #ffffff;
	border-radius: 12px;
	box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
	font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
	color: #333;
	z-index: 9999;
	overflow: hidden;
	transition: all 0.3s ease-in-out;
}

@media (max-width: 768px) {
	#privacy-consent-modal {
		bottom: 0;
		right: 0;
		left: 0;
		width: 100%;
		max-width: none;
		border-radius: 12px 12px 0 0;
	}
	#privacy-consent-overlay {
		align-items: flex-end;
	}
}

.privacy-consent-header {
	padding: 20px 25px 15px;
	border-bottom: 1px solid #eee;
	background-color: #f9f9f9;
}

.privacy-consent-header h2 {
	margin: 0;
	font-size: 1.4em;
	color: #222;
}

.privacy-consent-body {
	padding: 25px;
	font-size: 0.95em;
	line-height: 1.5;
	max-height: 350px;
	overflow-y: auto;
}

.privacy-consent-body p {
	margin-top: 0;
	margin-bottom: 15px;
}

.privacy-consent-actions {
	padding: 15px 25px 20px;
	border-top: 1px solid #eee;
	display: flex;
	flex-wrap: wrap;
	gap: 10px;
	justify-content: flex-end;
}

.privacy-consent-button {
	padding: 10px 20px;
	border: none;
	border-radius: 8px;
	cursor: pointer;
	font-size: 0.9em;
	font-weight: 600;
	transition: background-color 0.2s ease, color 0.2s ease;
}

.privacy-consent-button.primary {
	background-color: #007bff;
	color: #fff;
}

.privacy-consent-button.primary:hover {
	background-color: #0056b3;
}

.privacy-consent-button.secondary {
	background-color: #e0e0e0;
	color: #333;
}

.privacy-consent-button.secondary:hover {
	background-color: #d0d0d0;
}

.privacy-consent-link {
	color: #007bff;
	text-decoration: none;
	font-size: 0.9em;
	margin-left: 15px;
}

.privacy-consent-link:hover {
	text-decoration: underline;
}

.privacy-consent-settings-panel {
	display: none;
	padding: 25px;
	max-height: 400px;
	overflow-y: auto;
}

.privacy-consent-settings-panel h3 {
	margin-top: 0;
	margin-bottom: 15px;
	font-size: 1.2em;
	color: #222;
}

.privacy-consent-settings-panel .privacy-consent-setting-item {
	margin-bottom: 20px;
	padding-bottom: 15px;
	border-bottom: 1px solid #eee;
}

.privacy-consent-settings-panel .privacy-consent-setting-item:last-child {
	border-bottom: none;
	margin-bottom: 0;
	padding-bottom: 0;
}

.privacy-consent-settings-panel .privacy-consent-setting-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 10px;
}

.privacy-consent-settings-panel .privacy-consent-setting-header label {
	font-weight: 600;
	font-size: 1em;
	color: #333;
	cursor: pointer;
}

.privacy-consent-settings-panel .privacy-consent-toggle {
	position: relative;
	display: inline-block;
	width: 40px;
	height: 22px;
}

.privacy-consent-toggle input {
	opacity: 0;
	width: 0;
	height: 0;
}

.privacy-consent-slider {
	position: absolute;
	cursor: pointer;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background-color: #ccc;
	transition: 0.4s;
	border-radius: 22px;
}

.privacy-consent-slider:before {
	position: absolute;
	content: "";
	height: 16px;
	width: 16px;
	left: 3px;
	bottom: 3px;
	background-color: white;
	transition: 0.4s;
	border-radius: 50%;
}

input:checked + .privacy-consent-slider {
	background-color: #007bff;
}

input:focus + .privacy-consent-slider {
	box-shadow: 0 0 1px #007bff;
}

input:checked + .privacy-consent-slider:before {
	transform: translateX(18px);
}

input:disabled + .privacy-consent-slider {
	background-color: #a0a0a0;
	cursor: not-allowed;
}

input:disabled + .privacy-consent-slider:before {
	background-color: #e0e0e0;
}

.privacy-consent-settings-panel .privacy-consent-setting-description {
	font-size: 0.85em;
	color: #666;
	margin-top: 5px;
}

.privacy-consent-settings-footer {
	padding: 15px 25px 20px;
	border-top: 1px solid #eee;
	display: flex;
	justify-content: space-between;
	gap: 10px;
}

@media (max-width: 480px) {
	.privacy-consent-actions, .privacy-consent-settings-footer {
		flex-direction: column;
		align-items: stretch;
	}
	.privacy-consent-button {
		width: 100%;
	}
	.privacy-consent-link {
		margin-left: 0;
		text-align: center;
		margin-top: 10px;
	}
	#privacy-consent-modal {
		border-radius: 0;
	}
}</style>
<div id="privacy-consent-overlay" style="display: none;">
	<div id="privacy-consent-modal">
		<div class="privacy-consent-main-view">
			<div class="privacy-consent-header">
				<h2>We value your privacy</h2>
			</div>
			<div class="privacy-consent-body">
				<p>We use cookies to enhance your browsing experience, personalize content and ads, and analyze our traffic. By clicking "Accept All", you consent to our use of cookies. You can manage your preferences below.</p>
			</div>
			<div class="privacy-consent-actions">
				<button class="privacy-consent-button secondary" id="reject-all-cookies">Reject All</button>
				<button class="privacy-consent-button secondary" id="settings-cookies">Settings</button>
				<button class="privacy-consent-button primary" id="accept-all-cookies">Accept All</button>
			</div>
		</div>
		<div class="privacy-consent-settings-panel" style="display: none;">
			<div class="privacy-consent-header">
				<h2>Cookie Settings</h2>
			</div>
			<div class="privacy-consent-body">
				<p>Manage your cookie preferences. You can change these settings at any time.</p>
				<div class="privacy-consent-setting-item">
					<div class="privacy-consent-setting-header">
						<label for="cookie-essential">Strictly Necessary Cookies</label>
						<label class="privacy-consent-toggle">
							<input type="checkbox" id="cookie-essential" checked disabled>
							<span class="privacy-consent-slider"></span>
						</label>
					</div>
					<p class="privacy-consent-setting-description">These cookies are essential for the website to function and cannot be switched off in our systems. They are usually only set in response to actions made by you which amount to a request for services, such as setting your privacy preferences, logging in or filling in forms.</p>
				</div>
				<div class="privacy-consent-setting-item">
					<div class="privacy-consent-setting-header">
						<label for="cookie-analytics">Analytical/Performance Cookies</label>
						<label class="privacy-consent-toggle">
							<input type="checkbox" id="cookie-analytics">
							<span class="privacy-consent-slider"></span>
						</label>
					</div>
					<p class="privacy-consent-setting-description">These cookies allow us to count visits and traffic sources so we can measure and improve the performance of our site. They help us to know which pages are the most and least popular and see how visitors move around the site. If you do not allow these cookies we will not know when you have visited our site, and will not be able to monitor its performance.</p>
				</div>
				<div class="privacy-consent-setting-item">
					<div class="privacy-consent-setting-header">
						<label for="cookie-functional">Functional Cookies</label>
						<label class="privacy-consent-toggle">
							<input type="checkbox" id="cookie-functional">
							<span class="privacy-consent-slider"></span>
						</label>
					</div>
					<p class="privacy-consent-setting-description">These cookies enable the website to provide enhanced functionality and personalization. They may be set by us or by third party providers whose services we have added to our pages. If you do not allow these cookies then some or all of these services may not function properly.</p>
				</div>
				<div class="privacy-consent-setting-item">
					<div class="privacy-consent-setting-header">
						<label for="cookie-targeting">Targeting/Advertising Cookies</label>
						<label class="privacy-consent-toggle">
							<input type="checkbox" id="cookie-targeting">
							<span class="privacy-consent-slider"></span>
						</label>
					</div>
					<p class="privacy-consent-setting-description">These cookies may be set through our site by our advertising partners. They may be used by those companies to build a profile of your interests and show you relevant adverts on other sites. They do not store directly personal information, but are based on uniquely identifying your browser and internet device. If you do not allow these cookies, you will experience less targeted advertising.</p>
				</div>
			</div>
			<div class="privacy-consent-settings-footer">
				<button class="privacy-consent-button secondary" id="back-to-main">Back</button>
				<button class="privacy-consent-button primary" id="save-cookie-preferences">Save Preferences</button>
			</div>
		</div>
	</div>
</div>
<script>document.addEventListener('DOMContentLoaded', () => {
	const MODAL_OVERLAY_ID = 'privacy-consent-overlay';
	const MAIN_VIEW_CLASS = 'privacy-consent-main-view';
	const SETTINGS_PANEL_CLASS = 'privacy-consent-settings-panel';
	const CONSENT_STATUS_KEY = 'user_cookie_consent_status';
	const CONSENT_PREFS_KEY = 'user_cookie_preferences';

	const overlay = document.getElementById(MODAL_OVERLAY_ID);
	const mainView = document.querySelector(`.${MAIN_VIEW_CLASS}`);
	const settingsPanel = document.querySelector(`.${SETTINGS_PANEL_CLASS}`);

	const acceptAllBtn = document.getElementById('accept-all-cookies');
	const rejectAllBtn = document.getElementById('reject-all-cookies');
	const settingsBtn = document.getElementById('settings-cookies');
	const savePrefsBtn = document.getElementById('save-cookie-preferences');
	const backBtn = document.getElementById('back-to-main');

	const cookieEssential = document.getElementById('cookie-essential');
	const cookieAnalytics = document.getElementById('cookie-analytics');
	const cookieFunctional = document.getElementById('cookie-functional');
	const cookieTargeting = document.getElementById('cookie-targeting');

	const hideModal = () => {
		if (overlay) overlay.style.display = 'none';
	};

	const showModal = () => {
		if (overlay) overlay.style.display = 'flex';
		showMainView();
	};

	const showMainView = () => {
		if (mainView) mainView.style.display = 'block';
		if (settingsPanel) settingsPanel.style.display = 'none';
	};

	const showSettingsPanel = () => {
		if (mainView) mainView.style.display = 'none';
		if (settingsPanel) settingsPanel.style.display = 'block';
		loadPreferencesToUI();
	};

	const savePreferences = (status, preferences) => {
		localStorage.setItem(CONSENT_STATUS_KEY, status);
		localStorage.setItem(CONSENT_PREFS_KEY, JSON.stringify(preferences));
		hideModal();
	};

	const loadPreferencesToUI = () => {
		const storedPrefs = localStorage.getItem(CONSENT_PREFS_KEY);
		let preferences = {
			essential: true,
			analytics: false,
			functional: false,
			targeting: false
		};
		if (storedPrefs) {
			preferences = JSON.parse(storedPrefs);
		}

		cookieEssential.checked = preferences.essential;
		cookieAnalytics.checked = preferences.analytics;
		cookieFunctional.checked = preferences.functional;
		cookieTargeting.checked = preferences.targeting;
	};

	const initModal = () => {
		const consentStatus = localStorage.getItem(CONSENT_STATUS_KEY);
		if (!consentStatus) {
			showModal();
		} else {
			hideModal();
		}
	};

	if (acceptAllBtn) {
		acceptAllBtn.addEventListener('click', () => {
			savePreferences('accepted', {
				essential: true,
				analytics: true,
				functional: true,
				targeting: true
			});
		});
	}

	if (rejectAllBtn) {
		rejectAllBtn.addEventListener('click', () => {
			savePreferences('rejected', {
				essential: true,
				analytics: false,
				functional: false,
				targeting: false
			});
		});
	}

	if (settingsBtn) {
		settingsBtn.addEventListener('click', showSettingsPanel);
	}

	if (backBtn) {
		backBtn.addEventListener('click', showMainView);
	}

	if (savePrefsBtn) {
		savePrefsBtn.addEventListener('click', () => {
			const preferences = {
				essential: cookieEssential.checked,
				analytics: cookieAnalytics.checked,
				functional: cookieFunctional.checked,
				targeting: cookieTargeting.checked
			};
			savePreferences('custom', preferences);
		});
	}

	initModal();
});</script>

            <nav class="navbar bg-body-tertiary" >
                <div class="container-fluid">
                  <a class="navbar-brand logobox" href="./">
                    <img src="main.png" >
                    <h5 class="tstli-sat">Inspirookqle</h5>
                </a>
                <div class="navBoxx">
                    <div class="navBoxx_desktop">
                        <ul>
                            <li><a href="./">Home</a></li>
                            <li><a href="./#our-service">Our Services</a></li>
                            <li><a href="./#teste">Customer Testimonials</a></li>
                            <li><a href="./#contact">Contacts</a></li>
                        </ul>
                    </div>
                    <div class="header_top__top">
                        <div class="kol-Box-heder">
                            <i class="bi bi-telephone-outbound"></i>
                            <p> Call me <br><a class="pfon_hed" href="tel:+1 178 901 870" >+1 178 901 870</a></p>
                        </div>
                    </div>
                    <div class="navbar_mob">
                        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Переключить навигацию">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                    </div>
                </div>
                    

                  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                      <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Inspirookqle</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label=""></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="mob_nav_list">
                            <li><a href="./">Home</a></li>
                            <li><a href="./#our-service">Our Services</a></li>
                            <li><a href="./#teste">Customer Testimonials</a></li>
                            <li><a href="./#contact">Contacts</a></li>
                        </ul>
                    </div>
                  </div>
                </div>
              </nav>
            <div class="header_top">
                <div class="container">
                    <div class="header_top__middle Padd">
                        Welcome to Inspirookqle, where walls and ceilings transform into captivating masterpieces. Experience the perfect blend of color, texture, and light that inspires imagination and evokes emotion. Discover how each mural tells a unique story, harmonizing perfectly with your space to create extraordinary environments that delight and inspire every day.
                    </div>
                </div>
                <div class="first-image"><div class="first-image-background"></div></div>
            </div>
            


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-brand-gridog{
		margin: 0px;
		padding: 0px;
		font-family: 'Arimo', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 322px 0px;
	}
	.bodyClass1-brand-gridog{
		background: #f4f9f9;
		color: #ffffff;
	}
	.bodyClass2-brand-gridog{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-brand-gridog{
		background: #fff;
		color: #111;
	}
	.wrapage-block-brand-gridog{
		background-size: 100%;
		width: 100%;
	}
	.box_main-brand-gridog{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-brand-gridog h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-brand-gridog p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-brand-gridog{
		text-align: center;
	}
	.mainBlock-brand-gridog ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-brand-gridog ul>li span{
		font-weight: bold;
	}
	.mainBlock-brand-gridog{
		max-width: 1065px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 15px;
	}
	.mainBlock-brand-gridog .cBlock-brand-gridog{
		text-align: center;
	}

	.bodyClass3-brand-gridog .mainBlock-brand-gridog{
		background: none;
		border-top: 2px solid #dbf6e9;
		border-bottom: 2px solid #dbf6e9;
	}
	.bodyClass2-brand-gridog .mainBlock-brand-gridog{
		background: #171717;
		color: #fff !important;
		box-shadow: 0px 0px 15px #171717;
	}
	.bodyClass2-brand-gridog .mainBlock-brand-gridog p{
		color: #fff !important;
	}
	.bodyClass1-brand-gridog .mainBlock-brand-gridog{
		background: #FF8D00;
		color: #ffffff;
		border-left: 4px solid #616F39;
	}
	.bodyClass1-brand-gridog .mainBlock-brand-gridog p{
		color: #ffffff !important;
	}
	.order-brand-gridog{
		font-size: 22px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-brand-gridog p{
			padding: 0px 15px;
		  }
		  .box_main-brand-gridog h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-brand-gridog{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-brand-gridog{
			height: 100%;
		}
	}
</style>
<div class="bodyClass3-brand-gridog" id="mainWrapp-brand-gridog">


	<div class="wrapage-block-brand-gridog">
		<div class="box_main-brand-gridog">
			<div class="mainBlock-brand-gridog">
				<p>We're truly grateful for your outreach and the confidence you've placed in us. Your support empowers our dedicated team to enhance the caliber of our offerings continually.</p>
<p>Remember, your insights, feedback, and suggestions are invaluable to our growth and evolution. If there's anything on your mind or if you require assistance, please feel free to reach out. Our commitment is to be readily available to assist you.</p>
<p class="cBlock-brand-gridog">With heartfelt thanks and warm wishes!</p>
			</div>
		</div>
	</div>


</div>





            <style>

                .button-1 {
                align-items: center;
                background-clip: padding-box;
                background-color: #fa6400;
                border: 1px solid transparent;
                border-radius: .25rem;
                box-shadow: rgba(0, 0, 0, 0.02) 0 1px 3px 0;
                box-sizing: border-box;
                color: #fff;
                cursor: pointer;
                display: inline-flex;
                font-size: 16px;
                font-weight: 700;
                justify-content: center;
                line-height: 1.2;
                margin: 0;
                min-height: 3rem;
                padding: calc(.875rem - 1px) calc(1.5rem - 1px);
                position: relative;
                text-decoration: none;
                transition: all 250ms;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: baseline;
                width: auto;
                }
    
                .button-1:hover,
                .button-1:focus {
                background-color: #fb8332;
                box-shadow: rgba(0, 0, 0, 0.1) 0 4px 12px;
                }
    
                .button-1:hover {
                transform: translateY(-1px);
                }
    
                .button-1:active {
                background-color: #c85000;
                box-shadow: rgba(0, 0, 0, .06) 0 2px 4px;
                transform: translateY(0);
                }
    
                .button-2 {
                align-items: center;
                background-color: #FFFFFF;
                border: 1px solid rgba(0, 0, 0, 0.1);
                border-radius: .25rem;
                box-shadow: rgba(0, 0, 0, 0.02) 0 1px 3px 0;
                box-sizing: border-box;
                color: rgba(0, 0, 0, 0.85);
                cursor: pointer;
                display: inline-flex;
                font-size: 16px;
                font-weight: 700;
                justify-content: center;
                line-height:1.2;
                margin: 0;
                min-height: 3rem;
                padding: calc(.875rem - 1px) calc(1.5rem - 1px);
                position: relative;
                text-decoration: none;
                transition: all 250ms;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: baseline;
                width: auto;
                }
    
                .button-2:hover,
                .button-2:focus {
                border-color: rgba(0, 0, 0, 0.15);
                box-shadow: rgba(0, 0, 0, 0.1) 0 4px 12px;
                color: rgba(0, 0, 0, 0.65);
                }
    
                .button-2:hover {
                transform: translateY(-1px);
                }
    
                .button-2:active {
                background-color: #F0F0F1;
                border-color: rgba(0, 0, 0, 0.15);
                box-shadow: rgba(0, 0, 0, 0.06) 0 2px 4px;
                color: rgba(0, 0, 0, 0.65);
                transform: translateY(0);
                }
    
                .button-3 {
                background-color: #0095ff;
                border: 1px solid transparent;
                border-radius: 3px;
                box-shadow: rgba(255, 255, 255, .4) 0 1px 0 0 inset;
                box-sizing: border-box;
                color: #fff;
                cursor: pointer;
                display: inline-block;
                font-size: 16px;
                font-weight:700;
                line-height: 1.2;
                margin: 0;
                outline: none;
                padding: 12px .8em;
                position: relative;
                text-align: center;
                text-decoration: none;
                user-select: none;
                -webkit-user-select: none;
                touch-action: manipulation;
                vertical-align: baseline;
                white-space: nowrap;
                }
    
                .button-3:hover,
                .button-3:focus {
                background-color: #07c;
                }
    
                .button-3:focus {
                box-shadow: 0 0 0 4px rgba(0, 149, 255, .15);
                }
    
                .button-3:active {
                background-color: #0064bd;
                box-shadow: none;
                }
    
            @media(max-width: 992px){
                .Second .col-5{
                    align-items: center;
                    width: 100%;
                    height: 100%;
                }
                .Second .row{
                    justify-content: center;
                    align-items: center;
                    flex-direction: column!important;
                }
                .inputs{
                    display: flex;
                    flex-direction: column!important;
                    width: 100%;
                    gap: 0!important;
                }
                .third_image-block{
                    display: none;
                }
                .third_list{
                    width: 100%;
                }
                .content_block_main{
                    flex-direction:column!important;
                }
                .benefitsRow >.col-3{
                    width: 47%!important;
                }
                
            }
            @media(max-width: 768px){
                .kon .container{
                    max-width: 100%!important;
                }
            }
            @media(max-width: 580px){
                .kon-row{
                    display: flex;
                    flex-direction: column;
                }
                .benefitsRow >.col-3{
                    width: 100%!important;
                }
                .slider-nav-img img{
                    height: 497px!important;
                }
                .comments-item{
                    flex-direction: column!important;
                }
                
            }
            @media(max-width: 400px){
                .header_top__top{
                    gap: 13px;
                    flex-direction: column;
                }
                .Padd{
                    padding: 44px 26px!important;
                }
                .header_top__middle{
                    font-size: 17px!important;
                }
                h1 {
                    font-size: 25px!important;
                }
                h5{
                    font-size: 17px!important;
                }
                .header_top__top > div:first-child{
                    flex-direction: column!important;
                }
            }
          
    
                body{
                    direction: ltr;
                    font-family: 'Comme', sans-serif !important;
                    font-size: 14px;
                    margin: 0;
                    padding: 0px;
                }
                h1{
                    text-transform: uppercase;
                    font-size: 27px;
                }
    
                .content-block {
                    padding: 20px;
                }
                .header_top{
                    overflow: hidden;
                }
                .kol-Box-heder {
                    display: flex; 
                    align-items: center; 
                    gap: 13px;
                }
                .header_top__top{
                    gap: 13px;
                    padding:30px;
                    display: flex;
                    position: relative;
                    height: auto;
                    align-items: center;
                    justify-content: space-between;
                }
                .header_top__top img{
                    height: 75px;
                    width: 75px;
                }
                .header_top__top i{
                    color: darkolivegreen;
                    font-size: 19px;
                    font-weight: 700;
                    border-radius: 50%;
                    background-color: #ececec;
                    padding: 10px;
                    line-height: 0;
                }
                .slider-nav, .slider-comments{
                    direction: ltr;
                }
                .header_top__top p{
                    color: #878787;
                    margin: 0;
                }
                .header_top__middle{
                    text-align: center; 
                    text-transform: uppercase;
                    font-size: 21px;
                    font-style:italic;
                    font-weight: 700;
                }
                .first-image{
                    background: url(graphics/section-bg-q900.jpg)center no-repeat;
                    background-size: cover;
                    width: 100%;
                    height: 526px;
                    animation: width 10s linear infinite alternate;
                }
                .first-image-background{
                    width: 100%;
                    height: 100%;
                }
                @keyframes width{
                0%{
                }
                100%{
                transform: scale(1.1);
                }
                }
                .sizeImgRazmer {
                    width: 55%;
                    margin: 0 auto;
                    display: flex;
                }
                .usTemi {
                    display:flex; 
                    flex-direction: column;
                     gap: 30px;
                }
                .Padd{
                    padding: 98px 26px;
                }
                .as-Bloks {
                    flex-direction:row;
                    gap:42px; 
                    align-items: center;
                }
                .usText-Nt {
                    text-align: center;
                    color: #878787;
                }
                .pfon_hed {
                    color: black; 
                    text-decoration: none;
                }
                .titlBenef {
                    text-align: center;
                    font-weight: 700; 
                    margin-bottom: 90px;
                }
                .subTitle{
                    text-align: center;
                    color: #878787;
                    padding: 0px 20% 30px 20%;
                }
                .titlePadding{
                    padding-bottom: 63px;
                }
    
                .second_image{
                    max-width: 100%;
                    max-height: 100%;
                    z-index: 1;
                }
                .second_image-bg1{
                    position: absolute;
                    background-color: #c6cdc6;
                    top: 23px;
                    left: 28px;
                    width: 100%;
                    height: 96%;
                    z-index: -2;
                }
                .second_image-bg2{
                    position: absolute;
                    background-color: #e4e4e4;
                    bottom: 23px; ;
                    left: 12px;
                    width: 100%;
                    height: 96%;
                    z-index: -2;
                }
                .third_image-block {
                    padding: 0;
                }
                .titlCont {
                    text-align: center; 
                    font-weight: 700;
                }
                .conteiner-mainBlok {
                    justify-content: center;
                }
                .relativ-poz {
                    position: relative;
                }
                .third {
                    width: 100%;
                    height: 100%;
                    background: #f5f4f4;
                }
                .third_bg{
                    width: 100%;
                    height: 100%;
                    background: url(graphics/fade-overlay-q900.png)center;
                    background-size: cover;
                }
                .third_bg .row{
                    height: 100%;
                }
                .third_list{
                    display: flex;
                    background: #fff;
                    color: #878787;
                    padding: 30px 20px;
                    align-items: center;
                    text-align: center;
                }
                .accordion{
                    width: 100%;
                }
                .third_image{
                    width: 100%;
                    object-fit: cover;
                    height: 100%;
                }
                .priv-container {
                    
                    word-break: break-all;
                }
                .priv-container p {
                padding: 13px 0;
                }
                .priv-container li {
                list-style: circle;
                margin: 0 13px;
                padding: 13px 0;
                }
           
                .blokBenif{
                    gap: 13px;
                    display: flex; 
                    flex-direction:column;
                    align-items: center;
                    justify-content: center;
                }
                .benefitsRow{
                    gap: 20px;
                    justify-content: center;
                }
                .blokBenif i{
                    color: #fff;
                    font-size: 30px;
                    margin: 0px 13px 20px 0;
                    border-radius: 50%;
                    background-color: #53354A;
                    padding: 20px;
                    line-height: 0;
                }
                .blokBenif p{
                    text-align:center;
                    margin: 0;
                    color: #878787;
                }
    
                .gal{
                    width: 100%;
                    height: 100%;
                    background: #f5f4f4;
                }
                .gal_bg{
                    width: 100%;
                    height: 100%;
                    background: url(graphics/fade-overlay-q900.png)center;
                    background-size: cover;
                }
    
                .slick-slide img{
                    max-width: 100%;
                    width: 100%;
                    object-fit: cover;
                    cursor: grab;
    
                }
                .slider-nav-img img{
                    height: 526px;
                }
                .kontakt-stal {
                    display: flex; 
                    gap: 13px;
                }
                .kon-row{
                    gap: 20px;
                }
                .kon i{
                    color: darkolivegreen;
                    font-size: 20px;
                    align-items: center;
                    padding: 13px 0;
                }
                .kon p{
                    padding: 13px 0;
                    margin: 0;
                    align-items: center;
                    
                }
    
                .kon a{
                    word-break: break-all;
                    text-decoration: none;
                    color: inherit;
                    padding: 13px 0;
                    margin: 0;
                    align-items: center;
                    
                }
    
                .input-groupcomponent_element{
                    display: block;
                    width: 100%;
                    padding:13px;
                    font-size: 14px;
                    font-weight: 700;
                    line-height: 1.2;
                    color: #212529;
                    -webkit-appearance: none;
                    -moz-appearance: none;
                    appearance: none;
                    background-color: #fff;
                    background-clip: padding-box;
                    border: 1px solid #dee2e6;
                    border-radius: var(--bs-border-radius);
                    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                    margin: 20px 0px;
                }
                .textarea-groupcomponent_element{
                    display: block;
                    width: 100%;
                    padding: 13px;
                    font-size: 14px;
                    font-weight: 700;
                    line-height: 1.2;
                    color: #212529;
                    -webkit-appearance: none;
                    -moz-appearance: none;
                    appearance: none;
                    background-color: #fff;
                    background-clip: padding-box;
                    border: 1px solid #dee2e6;
                    border-radius: var(--bs-border-radius);
                    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                }
                .stile-title {
                    font-weight: 700;
                }
                .form-text-color {
                    color: #878787;
                    padding-top: 13px;
                }
                .form-osnpov {
                    height: 100%;
                    border-left: 1px solid #69694222;
                }
                .form-osnpov h1 {
                    font-weight: 700;
                    padding-bottom: 13px;
                }
                .form-osnpov button {
                    margin: 0 0 20px;
                }
                .priceBlockdsfgdg{
                    font-size: 27px;
                }
                .priceBlockdsfgdg span{
                    font-weight: 700;
                    color: #6a6a6a;
                }
                .vidstyp{
                    margin: 20px 0px;
                }
                .tstli-sat {
                    text-transform: uppercase; 
                    margin: 0;
                }
                form button{
                    width: auto!important;
                    padding: 0.8em!important;
                    border-radius: 20px!important;
                    margin-top: 20px;
                }
                .Second h5{
                    font-size: 27px;
                }
                .content_block_main{
                    display: flex;
                    flex-direction: row;
                    gap: 44px;
                }
                .content_block_main > *{
                    flex: 1;
                }
                
                .slider-nav-img{
                    height: 100%;
                }
                .servis_Blok {
                    flex-direction: row; 
                    gap: 20px;
                }
                .comments-item{
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    gap: 22px;
                    text-align: center;
                    padding-left: 20px;
                    padding-right:20px;
                }
                .comments-item h5{
                    margin: 0;
                }
                .titlServ {
                    text-align: center;
                    font-weight: 700; 
                    padding-bottom: 30px;
                }
                .main-content-new {
                    color: #878787;
                }
                .klass-gal {
                    text-align: center; 
                    font-weight: 700;
                }
                .main-kom {
                    height: auto; 
                    margin-bottom: 13px;
                }
                .kom-slider-img{
                    width: 247px;
                    height: 247px;
                }
                .kom-slider-img img{
                    width: 247px;
                    height: 247px;
                    object-fit: cover;
                    cursor: grab;
                    border: 2px solid #53354A;
                    border-radius: 0%;
                }
                .comments-item__content{
                    display: flex;
                    flex-direction: column;
                    gap: 13px;
                }
                .name-st-Box {
                    color:darkolivegreen;
                    margin: 0;
                    font-style: italic;
                }
                .navBoxx_desktop ul{
                    margin: 0;
                    padding: 0;
                    display: flex;
                    gap: 13px;
                }
                .navBoxx_desktop ul li{
                    list-style: none;
                }
                .navBoxx_desktop ul a{
                    color: inherit;
                    font-weight: 700;
                    text-decoration: none;
                }
                .navBoxx_desktop ul a:hover{
                    opacity: 0.7;
                }
                .navBoxx{
                    display: flex;
                    align-items: center;
                    gap: 30px;
                }
                .logobox{
                    display: flex;
                    gap: 13px;
                    align-items: center;
                }
                .logobox img{
                    width: 50px;
                }
                .logobox h5{
                    font-family: 'Abril Fatface', sans-serif;
                    font-size: 21px;
                    margin: 0;
                    padding: 0;
                    font-weight: 700;
                }
                .navbar_mob{
                    display: none;
                }
                .mob_nav_list{
                    display: flex;
                    flex-direction: column;
                    margin: 0;
                    padding: 0;
                }
                .mob_nav_list li{
                    list-style: none;
                    border-bottom: 1px solid #e6e6e6;
                    padding: 14px 0px;
                }
                .mob_nav_list li a{
                    color: inherit;
                    font-weight: 700;
                    text-decoration: none;
                }
                .mob_nav_list li a:hover{
                    opacity: 0.7;
                }
                .mob_nav_list li:last-child{
                    border: none;
                }
                .privBlock{
                    display: flex;
                    gap: 13px;
                    justify-content: center;
                    padding: 63px 0px;
                }
                .privBlock a{
                    text-decoration: none;
                }
                .bloks-service {
                    flex: 1;
                    display: flex;
                    justify-content: center;
                    gap: 20px;
                }
                .bloks-service-item {
                    text-align: left;
                    border: 3px solid #53354A;
                    flex: 1;
                    padding: 13px;
                }
                .bloks-service-img {
                    flex: 1;
                    width: 100% !important;
                }
                
    
               @media (max-width: 1200px){
                    .navBoxx_desktop{
                        display: none;
                    }
                    .navbar_mob{
                        display: block;
                    }
                }
    
                @media(max-width: 576px){
                    .navbar .container-fluid{
                        justify-content: center;
                    }
                    .privBlock{
                        flex-direction: column;
                        text-align: center;
                    }
                }
    
                .first-image-background {
                    background: #e9896a33;
                }            
    
            </style>

            <div class="kon" id="contact">
                <div class="container Padd">
                    <div class="row kon-row">
                        <div class="col">
                            <h1 class="stile-title" >
                                Contacts
                            </h1>
                            <p class="form-text-color">You can use our services by writing to us or calling us. We will be happy to answer any questions and help you order services!</p>
                            <div class="kontakt-stal">
                                <i class="bi bi-geo-alt-fill"></i>
                                <p> 8714, Stockholm Lane Northeast, Lacey, 98516, United States</p>
                            </div>
                            <div class="kontakt-stal">
                                <i class="bi bi-telephone-fill"></i>
                                <a href="tel:+1 178 901 870">+1 178 901 870</a>
                            </div>
                            <div class="kontakt-stal">
                                <i class="bi bi-envelope-fill"></i>
                                <a href="mailto:info@site online.com">info@site online.com</a>
                            </div>
                        </div>
                        <div class="col form-osnpov" >
                            <h1>Order Form</h1>

                             <form method="post" action="{thx-page}">
                                    <input class="input-groupcomponent_element" type="text" name="nameemergency-data" placeholder="Enter your name" required><input name="emailemergency-data" class="input-groupcomponent_element" type="email" placeholder="Email Address" required>
                                 <div class="vidstyp">
                                    <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        value=""
                                        id="flexCheckChecked"
                                    />
                                    <label class="form-check-label" for="flexCheckChecked">
                                        I accept
                                        <a href="Privacy.html" target="_blank">Privacy policy</a>
                                    </label>
                                    </div>
                                </div>
                                    <button type="submit" class="btn btn-primary" >Free consultation</button>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>

                
                
                
                <div class="privBlock">
                    <a href="Privacy.html">Privacy policy</a>
                    <a href="terms.html">Terms & Conditions</a>
                    <a href="disclaimer.html">Disclaimer</a>
                </div>
            </div>
           


            <script>
                document.addEventListener("DOMContentLoaded", function() {

                    const blokBenif = document.querySelectorAll('.blokBenif');
                    if (blokBenif && getComputedStyle(blokBenif).flexDirection === 'row') {
                        const benefitsRow = document.querySelector('.benefitsRow');
                        if (benefitsRow) {
                            benefitsRow.style.gap = '23px';  
                            document.querySelectorAll('.benefitsRow > .col-3').forEach(col => {
                                col.style.width = '47%';
                            });
                            blokBenif.style.flexDirection = 'column';
                        }
                    }

                    document.querySelectorAll('.comments-item').forEach(item => {
                        if (getComputedStyle(item).flexDirection === 'row') {
                            item.style.textAlign = 'start';
                        }
                    });
                });

                
            </script>

   

</body>
</html>
