<?php
session_start();
?>













<!DOCTYPE html>
<html lang="en" data-theme="light" data-lang="en">
<head>

<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Book buses online with SmithGo Express. Fast, secure and reliable travel booking platform.">
<meta name="keywords" content="bus booking, transport, travel, online booking, SmithGo Express">
<meta name="robots" content="index,follow">
<link rel="canonical" href="https://example.com/">
<meta property="og:title" content="SmithGo Express">
<meta property="og:description" content="Online bus booking platform">
<meta property="og:type" content="website">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmithGo Express | Cameroon Booking Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Notification Utility & Action Controls Ribbon -->
    <div class="top-bar">
        <p>
            <span data-i18n="topBarAlert">⚡ Travel safely across Cameroon. Need help? Contact us:</span>
            <a href="tel:+237676191380">+237 676 191 380</a>
        </p>
        <div class="top-bar-controls">
            <button class="btn-toggle-util" id="langToggleBtn">FR</button>
            <button class="btn-toggle-util" id="themeToggleBtn" aria-label="Toggle Theme">🌓</button>
        </div>
    </div>

    <!-- Main Navigation Header Container -->
    <header class="navbar">
        <div class="logo" id="navLogo">SmithGo <span>Express</span></div>
        
        <!-- Public Interface Nav Links -->
        <nav class="nav-links" id="publicNav">
            <a href="#search-section" id="navBookLink" data-i18n="navBook">Book Now</a>
            <a href="#tracker-section" id="navTrackerLink" data-i18n="navTracker">Live Tracker</a>
            <a href="#blogs-section" id="navBlogsLink">Blogs & Reviews</a>
            <button class="btn-login" id="openAuthBtn" data-i18n="navLogin">Login / Register</button>
        </nav>
        
        <!-- Secure Private Authed Dashboard Navigation Options Links -->
        <nav class="nav-links hide" id="privateNav">
            <span class="user-greeting"><span data-i18n="welcomeTxt">Welcome,</span> <strong id="userDisplay">Traveler</strong></span>
            <button class="btn-dashboard-nav" id="goDashboardBtn" data-i18n="navDash">My Dashboard</button>
            <button class="btn-logout" id="logoutBtn" data-i18n="navLogout">Log Out</button>
        </nav>
    </header>

    <!-- CONTENT DISPLAY ROUTING INJECTOR MAIN PANEL -->
    <main id="appViewContainer">

        <!-- PANEL CONTAINER VIEW 1: MAIN LANDING PORTAL INTERFACE -->
        <div id="landingView" class="view-panel">
            
            <section class="hero">
                <div class="hero-video-bg">
                    <video autoplay muted loop playsinline poster="hero.avif">
                        <source src="https://www.w3schools.com/howto/rain.mp4" type="video/mp4">
                    </video>
                </div>
                <div class="hero-content">
                    <h1 data-i18n="heroTitle">Your Reliable Journey Across All 10 Regions</h1>
                    <p data-i18n="heroSubtitle">Book your transport fare online instantly. Secure your seat from main cities down to the smallest sub-quarters.</p>
                </div>
                <div class="hero-visual"></div>
            </section>

            <!-- Booking Matrix Setup containing all 10 Regions of Cameroon + Local Intra-Quarter Toggle -->
            <section class="search-container" id="search-section">
                
                <!-- FLIXBUS STYLE FARE TYPE SELECTOR TABS -->
                <div class="fare-type-selector">
                    <button class="fare-tab active" id="fareRegionalTab" data-i18n="tabRegionalFare">Inter-City / Regional</button>
                    <button class="fare-tab" id="fareLocalTab" data-i18n="tabLocalFare">Intra-Quarter Short Trip (Micro-Transit)</button>
                </div>

                <form class="search-form" id="bookingForm" action="book.php" method="POST">
                    
                    <!-- Dynamic Label/Options Container 1 Controlled by JavaScript -->
                    <div class="input-group" id="fromGroupContainer">
                        <label id="lblFromField" data-i18n="labelFrom">From (Region/Town)</label>
                        <select id="fromLocation" name="fromLocation" required>
                            <option value="" data-i18n="optDeparture">Select departure hub...</option>
                            <option value="Douala">Douala (Littoral)</option>
                            <option value="Yaoundé">Yaoundé (Centre)</option>
                            <option value="Buea">Buea (South West)</option>
                            <option value="Bamenda">Bamenda (North West)</option>
                            <option value="Bafoussam">Bafoussam (West)</option>
                            <option value="Garoua">Garoua (North)</option>
                            <option value="Maroua">Maroua (Far North)</option>
                            <option value="Ngaoundéré">Ngaoundéré (Adamawa)</option>
                            <option value="Bertoua">Bertoua (East)</option>
                            <option value="Ebolowa">Ebolowa (South)</option>
                        </select>
                    </div>

                    <!-- Dynamic Label/Options Container 2 Controlled by JavaScript -->
                    <div class="input-group" id="toGroupContainer">
                        <label id="lblToField" data-i18n="labelTo">To (Destination Town)</label>
                        <select id="toLocation" name="toLocation" required>
                            <option value="" data-i18n="optDestination">Select destination...</option>
                            <option value="Douala">Douala (Littoral)</option>
                            <option value="Yaoundé">Yaoundé (Centre)</option>
                            <option value="Buea">Buea (South West)</option>
                            <option value="Bamenda">Bamenda (North West)</option>
                            <option value="Bafoussam">Bafoussam (West)</option>
                            <option value="Garoua">Garoua (North)</option>
                            <option value="Maroua">Maroua (Far North)</option>
                            <option value="Ngaoundéré">Ngaoundéré (Adamawa)</option>
                            <option value="Bertoua">Bertoua (East)</option>
                            <option value="Ebolowa">Ebolowa (South)</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label id="lblQuarterField" data-i18n="labelQuarter">Sub-Quarter / Dropoff Location</label>
                        <input type="text" id="subQuarter" name="subQuarter" placeholder="e.g. Bonabéri, Mvan, Mile 17" required>
                    </div>

                    <div class="input-group">
                        <label data-i18n="labelDate">Travel Date</label>
                        <input type="date" id="travelDate" name="travelDate" required>
                    </div>

                    <!-- NEW TIME FIELD ATTACHMENT GROUP -->
                    <div class="input-group">
                        <label data-i18n="labelTime">Required Pickup Time</label>
                        <input type="time" id="travelTime" name="travelTime" required>
                    </div>

                    <button type="submit" class="btn-search" data-i18n="btnSearch">Search & Book</button>
                </form>
                </section>
            </section>

            <!-- Real-time Geolocation Hardware Tracking Segment Layout -->
            <section class="tracker-wrap" id="tracker-section">
                <h2 data-i18n="trackerTitle">Live Transit Telemetry Tracker</h2>
                <p class="section-desc" data-i18n="trackerDesc">Track active bus fleet movements or your current travel fare location coordinates in real-time.</p>

                <div class="tracker-card">
                    <div class="map-placeholder">
                        <div class="mock-map-graphics">
                            <div class="pulse-dot" id="gpsDot"></div>
                        </div>
                    </div>
                    <div class="tracker-details">
                        <h3 data-i18n="gpsTitle">GPS Asset Monitoring</h3>
                        <p><strong data-i18n="statusLabel">Status Code:</strong> <span id="trackStatus" class="status-badge">Idle / Off</span></p>
                        <p><strong data-i18n="coordLabel">Current Coordinates:</strong> <span id="coordinates" class="geo-txt">Not active</span></p>
                        <button class="btn-track" id="startTrackBtn" data-i18n="btnTrackInit">Initialize Live Position Tracking</button>
                    </div>
                </div>
            </section>

            <section class="map-panel" aria-label="Live location map">
                <div class="map-panel-header">
                    <h2>Live Location & Search Map</h2>
                    <p>Use your device location or search any place to preview the route area in real time.</p>
                </div>
                <div class="map-controls">
                    <input type="text" id="mapSearchInput" placeholder="Search for a place, city, or bus stop" value="Douala, Cameroon">
                    <button type="button" id="mapSearchBtn">Search Place</button>
                    <button type="button" id="useMyLocationBtn" class="map-secondary-btn">Use My Location</button>
                </div>
                <div class="map-frame-card">
                    <iframe id="liveMapFrame" title="Live location map" src="https://www.google.com/maps?q=Douala, Cameroon&z=12&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <p class="map-note" id="mapStatusText">The map will use your current device location when available.</p>
            </section>

            <section class="cta-support">
                <h2 data-i18n="ctaTitle">Have Special Logistics Inquiries or Heavy Luggage?</h2>
                <p data-i18n="ctaDesc">Get in touch immediately via our active dispatch agents for direct timing arrangements.</p>
                <div class="cta-buttons">
                    <a href="https://wa.me/237676191380?text=Hello%20SmithGo%20Express,%20I%20have%20a%20question%20regarding%20fares." target="_blank" class="btn-cta wa-btn" data-i18n="ctaWa">Chat on WhatsApp</a>
                    <a href="https://t.me/+237676191380" target="_blank" class="btn-cta tg-btn" id="mainTelegramCta">Message on Telegram</a>
                    <a href="tel:+237676191380" class="btn-cta phone-btn" data-i18n="ctaPhone">Call Support Agent</a>
                </div>
            </section>
        </div>

        <!-- PANEL CONTAINER VIEW 2: AUTHENTICATION (LOGIN & REGISTRATION) -->
        <div id="authView" class="view-panel hide">
            <div class="auth-wrapper">
                <div class="auth-container">
                    <div class="auth-tabs">
                        <button class="auth-tab-btn active" id="tabLoginBtn" data-i18n="tabLogin">Login</button>
                        <button class="auth-tab-btn" id="tabRegisterBtn" data-i18n="tabRegister">Create Account</button>
                    </div>

                    <div id="loginFormBox" class="auth-form-block">
                        <h2 data-i18n="loginHeading">Welcome back</h2>
                        <p class="auth-subtitle" data-i18n="loginSub">Log in to manage your tickets, track itineraries, and update your local transit profile.</p>
                        <form id="loginFormAction" action="login.php" method="POST">

                            <div class="form-item">
                                <label data-i18n="authIdentityLabel">Mobile Phone Number or Email</label>
                                <input type="text" id="loginId" value="676191380" name="loginIdentity" required>
                            </div>
                            <div class="form-item password-field">
                                <label data-i18n="authPassLabel">Password</label>
                                <div class="password-input-wrap">
                                    <input type="password" id="loginPass" value="" name="loginPassword" required>
                                    <button type="button" class="password-toggle" data-target="loginPass">Show</button>
                                </div>
                            </div>
                            <button type="submit" class="auth-submit-btn" data-i18n="tabLogin">Log In</button>
                        </form>
                    </div>

                    <div id="registerFormBox" class="auth-form-block hide">
                        <h2 data-i18n="regHeading">Create your account</h2>
                        <p class="auth-subtitle" data-i18n="regSub">Sign up now to book instant travel fares across Cameroon towns and sub-quarters smoothly.</p>
                        <form id="registerFormAction" action="register.php" method="POST">
                            <div class="form-item">
                                <label data-i18n="regNameLabel">Full Name</label>
                                <input type="text" id="regName" name="regName" placeholder="e.g. Junior Che" required>
                            </div>
                            <div class="form-item">
                                <label data-i18n="regPhoneLabel">Phone Number (WhatsApp Preferred)</label>
                                <input type="tel" id="regPhone" name="regPhone" placeholder="e.g. 676191380" required>
                            </div>
                            <div class="form-item password-field">
                                <label data-i18n="regPassLabel">Create Secure Password</label>
                                <div class="password-input-wrap">
                                    <input type="password" id="regPass" name="regPassword" placeholder="Minimum 6 characters" minlength="6" required>
                                    <button type="button" class="password-toggle" data-target="regPass">Show</button>
                                </div>
                            </div>
                            <button type="submit" class="auth-submit-btn" data-i18n="btnRegSubmit">Create Free Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- PANEL CONTAINER VIEW 3: FLIXBUS-STYLED INTERACTIVE USER DASHBOARD WORKSPACE -->
        <div id="dashboardView" class="view-panel hide">
            <div class="dashboard-wrapper">
                
                <div class="dashboard-header-block">
                    <div>
                        <h1 data-i18n="dashTitle">User Account Workspace</h1>
                        <p data-i18n="dashSubtitle">Manage booked commutes, view digital transit invoices, and track live localized route histories.</p>
                    </div>
                    <button class="btn-new-booking" id="newBookingDashBtn" data-i18n="btnNewBook">+ New Booking Search</button>
                </div>

                <div class="dashboard-grid">
                    
                    <!-- Sidebar Left Column -->
                    <div class="dash-sidebar">
                        <div class="account-profile-card">
                            <div class="profile-avatar-wrapper">
                                <img src="" alt="Profile Image" id="profileAvatarImg" class="profile-avatar-el hide">
                                <div class="profile-avatar-placeholder" id="profileAvatarFallback"></div>
                                <label for="avatarUploadInput" class="avatar-change-overlay">📷 Update</label>
                                <input type="file" id="avatarUploadInput" accept="image/*" class="hide">
                            </div>
                            <h3 id="dashProfileName">Passenger Account</h3>
                            <p id="dashProfilePhone">+237 676 191 380</p>
                            <span class="badge-verified" data-i18n="verifiedProfile">Verified Account Profile</span>
                        </div>

                        <!-- MULTI-OPTION EXTENDED INTERACTIVE SIDEBAR NAVIGATION CONTROLS -->
                        <div class="dash-menu-box">
                            <button class="dash-menu-item active" id="dashMenuTicketsBtn" data-i18n="menuMyTickets">🎟️ My Booked Tickets</button>
                            <button class="dash-menu-item" id="dashMenuWalletBtn">💼 Balance & Financial Vault</button>
                            <button class="dash-menu-item" id="dashMenuProfileBtn" data-i18n="menuEditProfile">⚙️ Edit Profile Settings</button>
                            <button class="dash-menu-item" id="dashMenuPaymentsBtn" data-i18n="menuSavedPayments">💳 Saved Payments (M-Money)</button>
                            <button class="dash-menu-item" id="dashMenuReviewsBtn" data-i18n="menuReviews">📝 Reviews & Feedback</button>
                            <button class="dash-menu-item" id="dashMenuLostBtn" data-i18n="menuLostFound">🧳 Lost & Found Concierge</button>
                        </div>

                        <!-- OFFLINE FARE VALIDATOR VAULT CARD -->
                        <div class="offline-qr-vault-card">
                            <div class="vault-icon">🔒</div>
                            <h4 data-i18n="vaultTitle">Offline Fare Validator Vault</h4>
                            <p data-i18n="vaultDesc">No network in forest zones? Pull up your ticket as offline proof for road checkpoint controls.</p>
                            <div class="mock-qr-code-box">
                                <div class="qr-matrix-pixelation">
                                    <span>[ SMITHGO EXPRESS SECURITY DATA ]</span>
                                    <span id="qrTicketReference" style="font-size:11px; font-family:monospace; display:block; margin-top:5px; color:var(--primary)">NO TICKET ACCESSED</span>
                                </div>
                            </div>
                            <span class="offline-badge-tag">Offline Validated Token</span>
                        </div>
                    </div>

                    <!-- Right Main Dynamic Content Area -->
                    <div class="dash-main-content">
                        
                        <div class="stats-row">
                            <div class="stat-card">
                                <h5 data-i18n="statActive">Active Bookings</h5>
                                <p class="stat-num" id="activeBookingsCount">0</p>
                            </div>
                            <div class="stat-card">
                                <h5 data-i18n="statWallet">Wallet Balance</h5>
                                <p class="stat-num" id="dashWalletBalance" style="color:var(--primary)">5,000 FCFA</p>
                            </div>
                            <div class="stat-card">
                                <h5 data-i18n="statTier">Status Level</h5>
                                <p class="stat-num" style="color: var(--secondary-text); font-size: 16px;" id="dashLoyaltyTier" data-i18n="tierStandard">Standard Tier</p>
                            </div>
                        </div>

                        <!-- SUB-VIEW A: TICKETS TABLE VIEW -->
                        <div id="subViewTickets" class="dash-subview-panel">
                            <div class="table-container-card">
                                <div class="table-card-header">
                                    <h4 data-i18n="tableHeader">Your Active Itineraries & Booking Receipts</h4>
                                </div>
                                <div class="table-responsive-wrapper">
                                    <table class="custom-data-table">
                                        <thead>
                                            <tr>
                                                <th data-i18n="thId">Ticket ID</th>
                                                <th data-i18n="thRoute">Route Framework</th>
                                                <th data-i18n="thQuarter">Target Quarter Drop-off</th>
                                                <th data-i18n="thDate">Departure Info</th>
                                                <th data-i18n="thStatus">Fare Dispatch Status</th>
                                                <th data-i18n="thAction">Receipt Link</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dashboardBookingsTable">
                                            <tr id="emptyTableFallback">
                                                <td colspan="6" class="text-center-placeholder">
                                                    <p data-i18n="emptyTableMsg">No processed bookings detected inside account archive.</p>
                                                    <button class="btn-book-inline" id="inlineBookBtn" data-i18n="btnBookInline">Book Your First Fare Now</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- SUB-VIEW B-2: INTERACTIVE DEPOSIT & WITHDRAWAL CORE WALLET ESCROW -->
                        <div id="subViewWallet" class="dash-subview-panel hide">
                            <div class="settings-card-container">
                                <div class="settings-card-header">
                                    <h3>💼 SmithGo Secure M-Money Escrow Engine</h3>
                                </div>
                                <div class="settings-card-body">
                                    <p class="section-desc-left">Top up your corporate travel account directly via automated Orange Money or MTN Mobile Money lines before booking. Funds stay secured within your profile wallet balance, ensuring high reliability.</p>
                                    
                                    <div class="wallet-action-row" style="margin-top: 20px; display: grid; grid-template-columns: 1fr; gap: 20px;">
                                        
                                        <!-- Top Up Form Panel -->
                                        <div style="border: 1px solid var(--border-color); padding: 20px; border-radius: var(--radius); background: var(--bg-form-block)">
                                            <h4 style="color: var(--primary); margin-bottom: 12px; font-weight: 800; font-size:14px; text-transform: uppercase;">📥 Load / Top Up Funds</h4>
                                            <form id="walletDepositForm">
                                                <div class="form-item">
                                                    <label>Select Payment Route Method</label>
                                                    <select id="depositProvider" required>
                                                        <option value="MTN MoMo">MTN Mobile Money Cameroon</option>
                                                        <option value="Orange Money">Orange Money CM Gateway</option>
                                                    </select>
                                                </div>
                                                <div class="form-item">
                                                    <label>Amount to Inject (FCFA)</label>
                                                    <input type="number" id="depositAmount" placeholder="e.g. 5000" min="100" required>
                                                </div>
                                                <button type="submit" class="btn-save-profile" style="width: 100%; background: var(--primary); color: #FFFFFF;">Authorize M-Money Top Up</button>
                                            </form>
                                        </div>

                                        <!-- Withdrawal Form Panel -->
                                        <div style="border: 1px solid var(--border-color); padding: 20px; border-radius: var(--radius); background: var(--bg-form-block)">
                                            <h4 style="color: #E11D48; margin-bottom: 12px; font-weight: 800; font-size:14px; text-transform: uppercase;">📤 Request Instant Withdrawal</h4>
                                            <form id="walletWithdrawForm">
                                                <div class="form-item">
                                                    <label>Destination Target Operator</label>
                                                    <select id="withdrawProvider" required>
                                                        <option value="MTN MoMo">MTN Mobile Money Cameroon</option>
                                                        <option value="Orange Money">Orange Money CM Gateway</option>
                                                    </select>
                                                </div>
                                                <div class="form-item">
                                                    <label>Amount to Pull Out (FCFA)</label>
                                                    <input type="number" id="withdrawAmount" placeholder="e.g. 2500" min="100" required>
                                                </div>
                                                <button type="submit" class="btn-save-profile" style="width: 100%; background: #E11D48; color: #FFFFFF;">Execute Withdrawal Sequence</button>
                                            </form>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SUB-VIEW C: FLIXBUS INSPIRED PROFILE SETTINGS -->
                        <div id="subViewProfile" class="dash-subview-panel hide">
                            <div class="settings-card-container">
                                <div class="settings-card-header">
                                    <h3 data-i18n="profileFormHeading">Manage Account Settings & Travel Preferences</h3>
                                </div>
                                <div class="settings-card-body">
                                    <form id="profileUpdateForm">
                                        <div class="settings-form-grid">
                                            <div class="form-item">
                                                <label data-i18n="regNameLabel">Full Name</label>
                                                <input type="text" id="editProfileName" required>
                                            </div>
                                            <div class="form-item">
                                                <label data-i18n="regPhoneLabel">Phone Number (WhatsApp)</label>
                                                <input type="tel" id="editProfilePhone" required>
                                            </div>
                                        </div>

                                        <hr class="form-divider" />
                                        
                                        <h4 class="preferences-title" data-i18n="travelPrefTitle">🎯 FlixBus Travel Preferences</h4>
                                        <div class="settings-form-grid">
                                            <div class="form-item">
                                                <label data-i18n="lblSeatPref">Preferred Seating Layout Zone</label>
                                                <select id="prefSeat">
                                                    <option value="Window" data-i18n="optWindowSeat">Window Seat Perspective Side</option>
                                                    <option value="Aisle" data-i18n="optAisleSeat">Aisle Corridor Space Comfort</option>
                                                    <option value="Front Row" data-i18n="optFrontRow">Front Row Executive Panoramic View</option>
                                                </select>
                                            </div>
                                            <div class="form-item">
                                                <label data-i18n="lblMomoNumber">Saved Default Mobile Money Number (FCFA Payments)</label>
                                                <input type="text" id="prefMomo" placeholder="e.g. 676191380">
                                            </div>
                                        </div>

                                        <button type="submit" class="btn-save-profile" data-i18n="btnSaveProfile">Apply Profile Changes</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- SUB-VIEW D: SAVED PAYMENTS SYSTEMS -->
                        <div id="subViewPayments" class="dash-subview-panel hide">
                            <div class="settings-card-container">
                                <div class="settings-card-header">
                                    <h3 data-i18n="paymentHeader">Mobile Money Automatic Billing Vault</h3>
                                </div>
                                <div class="settings-card-body">
                                    <p class="section-desc-left">Manage your payment lines for automated popups across Orange Money and MTN Mobile Money frameworks inside Cameroon networks.</p>
                                    <form id="paymentSetupForm" style="margin-top: 15px;">
                                        <div class="settings-form-grid">
                                            <div class="form-item">
                                                <label>Network Operator Provider</label>
                                                <select id="momoProvider">
                                                    <option value="MTN">MTN MoMo Cameroon</option>
                                                    <option value="Orange">Orange Money CM</option>
                                                </select>
                                            </div>
                                            <div class="form-item">
                                                <label>Subscriber Phone Number</label>
                                                <input type="tel" id="momoAccountNumber" placeholder="e.g. 676191380" required>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn-save-profile" style="background-color: var(--primary);">Save Network Token Billing Line</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- SUB-VIEW E: REVIEWS & FEEDBACK -->
                        <div id="subViewReviews" class="dash-subview-panel hide">
                            <div class="settings-card-container">
                                <div class="settings-card-header">
                                    <h3>📝 Reviews & Feedback</h3>
                                </div>
                                <div class="settings-card-body">
                                    <div class="review-list-dashboard">
                                        <h4>Traveler feedback</h4>
                                        <div id="dashboardReviewsContainer"></div>
                                    </div>
                                    <div class="review-form-box" style="margin-top: 25px;">
                                        <form id="dashboardReviewForm">
                                            <div class="settings-form-grid">
                                                <div class="form-item">
                                                    <label>Rating</label>
                                                    <select id="dashboardReviewRating" required>
                                                        <option value="5">5 Stars</option>
                                                        <option value="4">4 Stars</option>
                                                        <option value="3">3 Stars</option>
                                                        <option value="2">2 Stars</option>
                                                        <option value="1">1 Star</option>
                                                    </select>
                                                </div>
                                                <div class="form-item" style="grid-column: 1 / -1;">
                                                    <label>Review</label>
                                                    <textarea id="dashboardReviewMessage" placeholder="Share your ride experience..." required></textarea>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn-save-profile">Submit Feedback</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SUB-VIEW F: LOST & FOUND TRACKING SEGMENT -->
                        <div id="subViewLost" class="dash-subview-panel hide">
                            <div class="settings-card-container">
                                <div class="settings-card-header">
                                    <h3>🧳 Luggage Concierge & Lost Asset Registry</h3>
                                </div>
                                <div class="settings-card-body">
                                    <p class="section-desc-left">Did you forget an item inside a shuttle line or at a terminal park? Submit a recovery claim immediately mapped to your active ticket verification hash code.</p>
                                    <form id="lostPropertyForm" style="margin-top: 15px;">
                                        <div class="settings-form-grid">
                                            <div class="form-item">
                                                <label>Associated Ticket Ref ID</label>
                                                <input type="text" id="lostTicketId" placeholder="e.g. SGE-REG-459201" required>
                                            </div>
                                            <div class="form-item">
                                                <label>Luggage / Item Structural Specifications</label>
                                                <input type="text" id="lostItemDesc" placeholder="e.g. Black laptop bag, documentation files" required>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn-save-profile">Log Official Recovery File Checkpoint</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </main>

    <?php
    // Expose minimal session info to client-side app for UI state only
    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
    if (isset($_SESSION['user_id'])) {
        $user = [
            'id' => intval($_SESSION['user_id']),
            'name' => $_SESSION['fullname'] ?? '',
            'phone' => $_SESSION['phone'] ?? ''
        ];
        $json = json_encode($user);
        echo "<script>window.__USER_SESSION = { isAuthenticated: true, user: $json };</script>";
    } else {
        echo "<script>window.__USER_SESSION = { isAuthenticated: false };</script>";
    }
    ?>

    <section id="blogsView" class="hide">

    <div class="blogs-page-wrapper">

        <div class="blogs-hero">
            <h1>Traveler Blogs & Reviews</h1>
            <p>Read experiences from travelers across Cameroon using SmithGo Express.</p>

            <button class="backHomeBtn">← Back Home</button>
        </div>

        <div class="blogs-layout">

            <div class="blogs-feed">

                <h2>Latest Reviews</h2>

                <div id="reviewsContainer">

                    <div class="review-card">
                        <div class="review-top">
                            <h3>Brandon</h3>
                            <span>⭐⭐⭐⭐⭐</span>
                        </div>

                        <p>The transport experience was smooth and very professional.</p>

                        <small>Douala • 2 days ago</small>
                    </div>

                    <div class="review-card">
                        <div class="review-top">
                            <h3>Sandra</h3>
                            <span>⭐⭐⭐⭐</span>
                        </div>

                        <p>I loved the booking system and GPS tracking functionality.</p>

                        <small>Yaoundé • 5 days ago</small>
                    </div>

                </div>

            </div>

            <div class="blogs-sidebar">

                <div class="review-form-box">

                    <h2>Share Your Experience</h2>

                    <form id="reviewForm">

                        <input type="text" id="reviewName" placeholder="Your Name" required>

                        <select id="reviewRating" required>
                            <option value="">Select Rating</option>
                            <option value="5">⭐⭐⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                            <option value="2">⭐⭐</option>
                            <option value="1">⭐</option>
                        </select>

                        <textarea id="reviewMessage" placeholder="Write your review..." required></textarea>

                        <button type="submit">Publish Review</button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>







    <!-- FOOTER -->
    <footer class="footer-corporate">
        <div class="footer-top-grid">
            <div class="footer-brand-column">
                <span class="footer-logo" id="footerLogoBtn">SmithGo <span>Express</span></span>
                <p data-i18n="footerDesc">Providing high-precision transport, freight agency connections, and automated smart route updates across Cameroon towns and sub-quarters.</p>
            </div>
            <div class="footer-links-column">
                <h5 data-i18n="footerHubsHeading">Operational Hubs</h5>
                <ul>
                    <li><a href="#search-section" class="footer-routing-anchor">Littoral Segment (Douala)</a></li>
                    <li><a href="#search-section" class="footer-routing-anchor">Center Core Route (Yaoundé)</a></li>
                    <li><a href="#search-section" class="footer-routing-anchor">South West Hub (Buea Mile 17)</a></li>
                    <li><a href="#search-section" class="footer-routing-anchor" data-i18n="footerAllRegions">All 10 Administrative Regions</a></li>
                </ul>
            </div>
            <div class="footer-links-column">
                <h5 data-i18n="footerSupportHeading">Support Channels</h5>
                <ul>
                    <li><a href="tel:+237676191380" data-i18n="footerCall">Direct Telephone Call</a></li>
                    <li><a href="https://wa.me/237676191380" target="_blank" data-i18n="footerWa">Instant WhatsApp Helpline</a></li>
                    <li><a href="https://t.me/+237676191380" target="_blank">Direct Telegram Gateway</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom-bar">
            <p>&copy; 2026 SmithGo Express. Developed with Clean UI Optimization Standards. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="app.js?v=2" defer></script>







</body>
</html>