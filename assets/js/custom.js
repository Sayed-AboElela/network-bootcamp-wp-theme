jQuery(document).ready(function ($) {
    const modal = document.getElementById("successModal");
    let redirectUrlOnSuccess = '';
    const closeBtn = document.querySelector(".closeBtn");
    const backBtn = document.querySelector(".modal-btn");
    const overlay = document.querySelector(".modal-overlay");

    const openModal = () => {
        modal.classList.add("active");
    };

    const closeModal = () => {
        modal.classList.remove("active");
        if (redirectUrlOnSuccess) {
            window.location.href = redirectUrlOnSuccess;
        }
    };

    closeBtn.onclick = closeModal;
    backBtn.onclick = closeModal;
    overlay.onclick = closeModal;
    jQuery('form#contact-form').on('submit', function (e) {
        e.preventDefault();
        if ($(this).valid()) {
            var contact = jQuery(this).serialize();
            jQuery.ajax({
                url: ajaxurl,
                type: 'post',
                data: {
                    action: 'applications',
                    data: contact
                },
                success: function (response) {
                    try {
                        if (response.status === 'success') {
                            redirectUrlOnSuccess = response.redirect_url;
                            openModal();
                            return;
                        }
                    } catch (e) {
                        console.error("Invalid JSON response from server:", response);
                        return;
                    }

                    jQuery("input[type=text],input[type='number'],input[type='email'],textarea").val("");

                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", status, error, xhr.responseText);
                    alert("An error occurred. Please try again.");
                }
            });
            console.log('valid !');

        } else {
            console.log('!not valid');
        }
    });
    const sections = document.querySelectorAll(".reveal");

    sections.forEach((el) => {
        const d = el.getAttribute("data-delay");
        if (d) el.style.setProperty("--delay", d);
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.15,
        }
    );

    sections.forEach((sec) => observer.observe(sec));


});