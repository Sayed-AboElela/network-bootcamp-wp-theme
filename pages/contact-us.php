<?php /* Template Name: اتصل بنا */ ?>
<?php get_header(); ?>

<?php $address = get_contact_option('address'); ?>
<?php $address_url = get_contact_option('address_url'); ?>
<?php $phone = get_contact_option('phone'); ?>
<?php $address_line1 = get_contact_option('address_line1_' . pll_current_language()); ?>
<?php $address_line2 = get_contact_option('address_line2_' . pll_current_language()); ?>
<?php $work_hours = custom_theme_option('work_hours_' . pll_current_language()); ?>
<?php $email = get_contact_option('email'); ?>

    <!-- Start Contact Page -->
    <section class="contact-page">
        <div class="contact-main">
            <img
                    src="<?php echo get_img_file("contactCover.jpg"); ?>"
                    class="img-fluid"
                    alt="<?php echo get_the_title() ?>"/>

            <div class="container">
                <div class="contact-main-text">
                    <h1 class="contact-title"><?php echo __("Contact us") ?></h1>
                    <h3 class="contact-subtitle">
                        <?php echo __("Always happy to answer all your inquiries!") ?>
                    </h3>
                    <div class="contact-main-methods">

                        <?php if (isset($address_line1) && !is_bool($address_line1) && isset($address_line2) && !is_bool($address_line2)): ?>
                            <div class="contact-method">
                                <div class="method-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <h6 class="method-title"><?php echo __("Address", THEME_ID); ?></h6>
                                <div class="method-value">
                                    <?php echo $address_line1; ?>
                                    <?php echo $address_line2; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($email) && !is_bool($email)): ?>
                            <div class="contact-method">
                                <div class="method-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <h6 class="method-title"><?php echo __("E-mail", THEME_ID); ?></h6>

                                <div class="method-value">
                                    <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($work_hours) && !is_bool($work_hours)): ?>
                            <div class="contact-method">
                                <div class="method-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h6 class="method-title"><?php echo __("Work hours", THEME_ID) ?></h6>
                                <div class="method-value">
                                    <?php echo $work_hours; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
        <div class="contact-page-cont">
            <div class="container">
                <div class="contact-page-grid">
                    <div class="contact-form">
                        <?php theme_admin_post_form_start('contact', '', 'contact-form'); ?>
                        <div class="form-group">
                            <input
                                    type="text"
                                    class="costum-input"
                                    name="fullname"
                                    placeholder="<?php echo __('Full name', THEME_ID) ?>"
                            />
                        </div>
                        <div class="form-group">
                            <input
                                    type="tel"
                                    class="costum-input"
                                    name="phone"
                                    placeholder="<?php echo __('Phone number', THEME_ID) ?>"
                            />
                        </div>
                        <div class="form-group">
                            <input
                                    type="email"
                                    class="costum-input"
                                    name="email"
                                    placeholder="<?php echo __('E-mail', THEME_ID) ?>"
                            />
                        </div>
                        <div class="form-group">
                            <input
                                    type="text"
                                    class="costum-input"
                                    name="topic"
                                    placeholder="<?php echo __('Topic', THEME_ID) ?>"
                            />
                        </div>
                        <div class="form-group">
                  <textarea
                          class="costum-input"
                          placeholder="<?php echo __('Message', THEME_ID) ?>"
                          name="message"
                  ></textarea>
                        </div>
                        <button type="submit" class="form-submit"><?php echo __("Send", THEME_ID) ?></button>
                        <?php theme_admin_post_form_end(); ?>
                        <div class="ajax_notification">
                            <p> <?php echo __('Your message Sent successfully , Thank you for sending to us', THEME_ID); ?> </p>
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                    <div class="contact-map custom-contact-map">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d5572.611313439616!2d31.2879211440916!3d30.708705392651783!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14f7eb3c63d4e53d%3A0xc09a657868955aef!2z2KfZhNi12YjZgdmJINmE2YTYqNmE2KfYtyDYp9mE2KfZhNmJIC0g2KfYrdmF2K8g2YjZitin2LPZitmG!5e0!3m2!1sen!2seg!4v1687188903440!5m2!1sen!2seg"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        <?php if (isset($address_url) && !is_bool($address_url)): ?>
                            <a href="<?php echo $address_url; ?>" target="_blank" class="dir-link">
                                <i class="fas fa-hand-pointer"></i>
                                <?php echo __("Click here for the directions", THEME_ID) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Contact Page -->

<?php get_footer(); ?>