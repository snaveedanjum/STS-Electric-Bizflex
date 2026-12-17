<?php
/**
 * File: electrical-services.php
 * Template Name: Electrical Services Template Page
 * Purpose: Electrical Services page template for BizFlex theme
 * Theme: BizFlex
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

<?php get_template_part('template-parts/content', 'page-banner');?>
<section class="bf-breadcrumbs">
    <div class="container">
        <?php if ( function_exists( 'bcn_display' ) ) {
            bcn_display();
        } ?>
    </div>
</section>


<main>
    <?php echo apply_filters( 'the_content', get_the_content() ); ?>
    <section class="bf-sec-space bg-gray bf-main-content">
        <div class="container ">
            <h2>100% Guaranteed Electrical Services</h2>
            <div class="row">
                <!-- LEFT SIDE MENU -->
                <div class="col-md-6">
                    <ul class="nav nav-tabs flex-column" id="serviceTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#electrical-wiring">
                                Electrical Wiring
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#troubleshooting">
                                Troubleshooting
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#power-distribution">
                                Power Distribution/Main Electrical System
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#relocation-and-upgrades">
                                Relocation & Upgrades
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#electrical-safety">
                                Electrical Safety Inspections
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#code-violation">
                                Code Violation Corrections
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#preventive-maintenance">
                                Preventive Maintenance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#emergency-power">
                                Emergency Power Systems
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#electric-vehicle">
                                Electric Vehicle Chargers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#surge-protection">
                                Surge Protection
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#exit-signs">
                                Exit signs and Emergency Lighting
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#underground-conduit">
                                Underground Conduit Installations
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- RIGHT SIDE CONTENT -->
                <div class="col-md-6">
                    <div class="tab-content d-flex h-100">

                        <!-- Electrical Wiring -->
                        <div class="tab-pane fade show active service-content" id="electrical-wiring"> 
                            <h3 class="service-title">Electrical Wiring</h3>
                            <p>The importance of choosing the appropriate wiring or device cannot be stressed enough. Bad wiring can be detrimental to the appliances it operates and the overall electrical system.</p>
                            <p>In today’s high technological environments, undersized wiring can lead to intolerable voltage fluctuations, power distortions that can impede the performance of electrical equipment.</p>
                            <p class="primary-color"> Whether your connection needs are simple or complex, STS Electric will find the best possible solution to provide a stable electrical environment.</p>
                        </div>

                        <!-- Troubleshooting -->
                        <div class="tab-pane fade service-content" id="troubleshooting">
                            <h3 class="service-title">Troubleshooting</h3>
                            <p>We are dedicated to creating innovative solutions and are experts in troubleshooting. We have the required tools and expertise to troubleshoot any electrical problems your home or business may have.</p>
                            <p class="primary-color">Whether you need emergency or non-emergency service, we are available to you 24 hours a day 7 days a week. We guarantee the quality of our work as well as the products that we use.</p>
                        </div>

                        <!-- Power Distribution/Main Electrical System -->
                        <div class="tab-pane fade service-content" id="power-distribution">
                            <h3 class="service-title">Power Distribution/Main Electrical System</h3>
                            <p>STS Electric specializes in client-owned power distribution systems. We have the required equipment and expertise to install and service your power distribution wiring, meter sockets, riser, switch gears, power backup systems, transformers, load centers and other related distribution systems.</p>
                            <p class="primary-color">Service on all OEM Equipment | Field Engineering | Site Surveys & System Safety Audits | Start Up Services & Acceptance Testing | Transformer Testing Switchgear Testing | Predictive Testing & Maintenance | Power System Analysis</p>
                        </div>

                        <!-- Relocation & Upgrades -->
                        <div class="tab-pane fade service-content" id="relocation-and-upgrades">
                            <h3 class="service-title">Relocation & Upgrades</h3>
                            <p>Relocating to a new facility, moving cubicles or upgrading an existing location can be inconvenient, but it is also essential for growing businesses. STS Electric is a one-stop shop for your electrical upgrades.</p>
                            <p class="primary-color">For all Electrical, voice/data, alterations rely on STS Electric.</p>
                        </div>

                        <!-- Electrical Safety Inspections -->
                        <div class="tab-pane fade service-content" id="electrical-safety">
                            <h3 class="service-title">Electrical Safety Inspections</h3>
                            <p>We carry out full electrical safety reports for customers planning on buying an existing home or property. We highly recommend this service to save you time, money and possible disappointment at a later time. We will professionally examine your potential property for faults, safety issues, and make any recommendations that we believe are necessary.</p>
                            <p>The property’s whole electrical system will be examined and we will discuss our findings with you, providing you with a written report including detailed information on any areas that need immediate attention and any long-term electrical recommendations for the property.</p>
                        </div>

                        <!-- Code Violation Corrections -->
                        <div class="tab-pane fade service-content" id="code-violation">
                            <h3 class="service-title">Code Violation Corrections</h3>
                            <p>Electrical codes are in place to ensure safety, and any electrical code is generally in place to promote proper electrical system operation and prevention of electrical fires. The City of Chicago and neighboring municipalities are getting increasingly aggressive in inspecting and prosecuting Chicago property owners for violation of building codes.</p>
                            <p>Our electricians will provide your company with a thorough electrical code inspection to ensure your electrical system is up to the Chicago Electrical Code’s standards. If we find something that is currently not code compliant, we can upgrade the electrical work while on the job site. All electrical installations must have an electrical inspection performed to ensure the installation meets the minimum electrical safety requirements. Inspect all main switch gears, distribution panels and sub panels.</p>
                        </div>

                        <!-- Preventive Maintenance -->
                        <div class="tab-pane fade service-content" id="preventive-maintenance">
                            <h3 class="service-title">Preventive Maintenance</h3>
                            <p>Facility administrators and maintenance personnel seeking a proactive approach to electrical distribution system management rely on the experience of STS Electric. Our Technical Services Division offers a full range of tests that will keep your electrical systems operating at maximum efficiency.</p>
                            <p class="primary-color">STS Electric can help your business keep its systems operating and avoid down time by using our maintenance programs.</p>
                        </div>

                        <!-- Emergency Power Systems -->
                        <div class="tab-pane fade service-content" id="emergency-power">
                            <h3 class="service-title">Emergency Power Systems</h3>
                            <p>Critical systems must be in operation in order for the business to operate. When the power goes out so do the telephones, computers, cash registers and other critical systems equipment. In most businesses this creates idle time and loss of business. For retail businesses, a critical system failure may also result in customers being lost to the competition.</p>
                            <p>By installing a Generator Backup and Uninterruptible Power Supply (UPS) at your business, you can guarantee that data is protected and the lights, power, and systems critical to the operations of your company continue to stay on even when everyone else is in the dark.</p>
                        </div>

                        <!-- Electric Vehicle Chargers -->
                        <div class="tab-pane fade service-content" id="electric-vehicle">
                            <h3 class="service-title">Electric Vehicle Chargers</h3>
                            <p>We offer EV charging station installations for vehicles such as Tesla, Chevy Volt, Honda Fit, Nissan Leaf and many more.</p>
                            <p class="primary-color">Call us today and charge your car at any time from the comfort of your home.</p>
                        </div>

                        <!-- Surge Protection -->
                        <div class="tab-pane fade service-content" id="surge-protection">
                            <h3 class="service-title">Surge Protection</h3>
                            <p>Protect your home or business from damaging surges! Electrical surges are sudden and unexpected spikes in voltages that travel throughout your building’s electrical system. STS Electric can install surge suppressors directly on your electrical panel protecting all appliances and electronics from harmful surges.</p>
                            <p class="primary-color">Call STS Electric today to discuss which option will be best for you and your home/business.</p>
                        </div>

                        <!-- Exit signs and Emergency Lighting -->
                        <div class="tab-pane fade service-content" id="exit-signs">
                            <h3 class="service-title">Exit signs and Emergency Lighting</h3>
                            <p>STS Electric will perform an assessment for your Exit / Emergency lighting systems. STS Electric can provide you with the right choice of emergency and EXIT lighting. Exit signs and emergency lighting are required by building and fire codes in all commercial, industrial, educational, religious, medical and many other facilities. STS Electric has many years of experience installing and replacing exit signs and EM lighting systems and can ensure the proper installation as mandated by local building codes.</p>
                            <p class="primary-color">Call STS Electric for your free evaluation and estimate.</p>
                        </div>

                        <!-- Underground Conduit Installations -->
                        <div class="tab-pane fade service-content" id="underground-conduit">
                            <h3 class="service-title">Underground Conduit Installations</h3>
                            <p>We are experts in installing and relocating electrical underground utilities to your home or business. We also install different sized conduits for private sub-feeds, gate entry systems and all other electrical requirements.</p>
                            <p class="primary-color">We usually install a poly-pipe that is certified as a non-metallic electrical conduit buried a minimum of 24” deep.</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>