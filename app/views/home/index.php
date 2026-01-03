<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IVM - Enterprise Inventory Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo URL_ROOT; ?>/css/landing.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo URL_ROOT; ?>" class="logo">IVM<span style="color:var(--primary)">.</span></a>
            
            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#customers">Customers</a>
                <a href="#pricing">Pricing</a>
                <a href="#about">About</a>
            </div>

            <div class="nav-cta">
                <a href="<?php echo URL_ROOT; ?>/auth/login" class="btn btn-outline">Log In</a>
                <a href="<?php echo URL_ROOT; ?>/auth/register" class="btn btn-primary">Get Started</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <style>
            .hero {
                position: relative;
                overflow: hidden;
            }

            .hero::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, rgba(15, 23, 42, 0.5), rgba(15, 23, 42, 0.6));
                z-index: 1;
            }

            .hero-bg {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-size: cover;
                background-position: center;
                animation: slideshow 20s infinite;
                z-index: 0;
            }

            @keyframes slideshow {
                0% {
                    background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
                    opacity: 1;
                }
                25% {
                    background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
                    opacity: 1;
                }
                30% {
                    opacity: 0;
                }
                35% {
                    background-image: url('https://images.unsplash.com/photo-1553413077-190dd305871c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
                    opacity: 0;
                }
                40% {
                    opacity: 1;
                }
                65% {
                    background-image: url('https://images.unsplash.com/photo-1553413077-190dd305871c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
                    opacity: 1;
                }
                70% {
                    opacity: 0;
                }
                75% {
                    background-image: url('https://images.unsplash.com/photo-1565793298595-6a879b1d9492?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
                    opacity: 0;
                }
                80% {
                    opacity: 1;
                }
                95% {
                    background-image: url('https://images.unsplash.com/photo-1565793298595-6a879b1d9492?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
                    opacity: 1;
                }
                100% {
                    opacity: 0;
                }
            }

            .hero .container {
                position: relative;
                z-index: 2;
            }
        </style>
        <div class="hero-bg"></div>
        <div class="container">
            <div class="hero-content">
                <h1 style="color: #ffffff !important; text-shadow: 0 3px 10px rgba(0, 0, 0, 0.8), 0 6px 20px rgba(0, 0, 0, 0.6) !important;">Master Your Inventory <br> Across All Locations</h1>
                <p style="color: #ffffff !important; text-shadow: 0 2px 8px rgba(0, 0, 0, 0.7) !important;">The all-in-one platform for modern businesses. Track stock, manage sales, and generate reports in real-time. No spreadsheets required.</p>
                <div class="hero-actions">
                    <a href="<?php echo URL_ROOT; ?>/auth/register" class="btn btn-primary btn-large">Get Started Free</a>
                    <a href="<?php echo URL_ROOT; ?>/auth/login" class="btn btn-outline btn-large">Sign In</a>
                </div>
            </div>
            <div class="hero-image">
                <!-- Unsplash: Dashboard/Analytics Concept -->
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-1.2.1&auto=format&fit=crop&w=1600&q=80" alt="IVM Dashboard Interface">
            </div>
        </div>
    </section>

    <!-- Social Proof -->
    <section class="social-proof" style="background: #0F172A !important; border-top: 1px solid rgba(255, 255, 255, 0.1) !important; border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;">
        <div class="container">
            <p style="color: rgba(255, 255, 255, 0.7) !important;">Trusted by forward-thinking companies</p>
            <div class="logos">
                <i class="fas fa-layer-group" title="Company A" style="color: rgba(255, 255, 255, 0.6) !important;"></i>
                <i class="fas fa-cube" title="Company B" style="color: rgba(255, 255, 255, 0.6) !important;"></i>
                <i class="fas fa-globe-africa" title="Company C" style="color: rgba(255, 255, 255, 0.6) !important;"></i>
                <i class="fas fa-industry" title="Company D" style="color: rgba(255, 255, 255, 0.6) !important;"></i>
                <i class="fas fa-truck-loading" title="Company E" style="color: rgba(255, 255, 255, 0.6) !important;"></i>
            </div>
        </div>
    </section>

    <!-- Video Section Removed -->

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            
            <!-- Feature 1: Multi-Branch -->
            <div class="feature-row">
                <div class="feature-text">
                    <h2>Multi-Branch Management</h2>
                    <p>Stop jumping between tabs. Manage inventory for all your warehouses and retail branches from a single, unified command center.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Centralized stock visibility</li>
                        <li><i class="fas fa-check-circle"></i> Inter-branch transfers</li>
                        <li><i class="fas fa-check-circle"></i> Location-specific pricing</li>
                    </ul>
                </div>
                <div class="feature-image">
                    <!-- Unsplash: Warehouse/Logistics -->
                    <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" alt="Warehouse Management">
                </div>
            </div>

            <!-- Feature 2: Analytics (Reversed) -->
            <div class="feature-row reverse">
                <div class="feature-text">
                    <h2>Real-Time Analytics</h2>
                    <p>Make data-driven decisions. Our powerful reporting engine gives you instant insights into sales trends, profit margins, and inventory turnover.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Visual sales charts</li>
                        <li><i class="fas fa-check-circle"></i> Low stock alerts</li>
                        <li><i class="fas fa-check-circle"></i> Exportable reports (PDF/Excel)</li>
                    </ul>
                </div>
                <div class="feature-image">
                    <!-- Unsplash: Data/Charts -->
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" alt="Analytics Dashboard">
                </div>
            </div>

            <!-- Feature 3: Security -->
            <div class="feature-row">
                <div class="feature-text">
                    <h2>Enterprise-Grade Security</h2>
                    <p>Your business data is precious. We protect it with banking-level security standards, ensuring only authorized personnel have access.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Role-Based Access Control (RBAC)</li>
                        <li><i class="fas fa-check-circle"></i> Encrypted passwords</li>
                        <li><i class="fas fa-check-circle"></i> Comprehensive audit logs</li>
                    </ul>
                </div>
                <div class="feature-image">
                    <!-- Unsplash: Security/Tech -->
                    <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" alt="Security Features">
                </div>
            </div>

        </div>
    </section>

    <!-- Statistics -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>500+</h3>
                    <p>Companies Onboarded</p>
                </div>
                <div class="stat-item">
                    <h3>1M+</h3>
                    <p>Items Tracked</p>
                </div>
                <div class="stat-item">
                    <h3>99.9%</h3>
                    <p>Uptime Guaranteed</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Support Available</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" style="background: linear-gradient(135deg, rgba(15, 23, 42, 0.5), rgba(15, 23, 42, 0.6)), url('https://images.unsplash.com/photo-1557804506-669a67965ba0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80'); background-size: cover; background-position: center; background-attachment: fixed; color: white; padding: 8rem 0;">
        <div class="cta-container">
            <h2 style="color: white;">Ready to streamline your business?</h2>
            <p style="color: rgba(255, 255, 255, 0.95);">Join hundreds of other Zambian businesses who have upgraded from spreadsheets to IVM.</p>
            <a href="<?php echo URL_ROOT; ?>/auth/register" class="btn btn-primary btn-large" style="background: white; color: #2563EB; font-weight: 700;">Get Started for Free</a>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #0F172A !important; border-top: 1px solid rgba(255, 255, 255, 0.1) !important;">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h4 style="color: #ffffff !important;">IVM.</h4>
                    <p style="color: rgba(255, 255, 255, 0.7) !important;">Empowering businesses with intelligent inventory solutions.</p>
                </div>
                <div class="footer-links">
                    <h5 style="color: #ffffff !important;">Product</h5>
                    <ul>
                        <li><a href="#" style="color: rgba(255, 255, 255, 0.6) !important;">Features</a></li>
                        <li><a href="#" style="color: rgba(255, 255, 255, 0.6) !important;">Pricing</a></li>
                        <li><a href="#" style="color: rgba(255, 255, 255, 0.6) !important;">API</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h5 style="color: #ffffff !important;">Company</h5>
                    <ul>
                        <li><a href="#" style="color: rgba(255, 255, 255, 0.6) !important;">About Us</a></li>
                        <li><a href="#" style="color: rgba(255, 255, 255, 0.6) !important;">Careers</a></li>
                        <li><a href="#" style="color: rgba(255, 255, 255, 0.6) !important;">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h5 style="color: #ffffff !important;">Legal</h5>
                    <ul>
                        <li><a href="#" style="color: rgba(255, 255, 255, 0.6) !important;">Privacy</a></li>
                        <li><a href="#" style="color: rgba(255, 255, 255, 0.6) !important;">Terms</a></li>
                        <li><a href="#" style="color: rgba(255, 255, 255, 0.6) !important;">Security</a></li>
                    </ul>
                </div>
            </div>
            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid rgba(255, 255, 255, 0.1); text-align: center; color: rgba(255, 255, 255, 0.5); font-size: 0.9rem;">
                &copy; <?php echo date('Y'); ?> IVM System. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
