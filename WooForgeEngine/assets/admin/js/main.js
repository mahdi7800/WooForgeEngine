document.addEventListener('DOMContentLoaded', function () {
    // Edit Slider Modal
    const editSliderButtons = document.querySelectorAll('.edit-slider-btn');
    editSliderButtons.forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_tns_images').value = this.dataset.pImage;
            document.getElementById('edit_tns_top_title').value = this.dataset.topTitle;
            document.getElementById('edit_tns_main_title').value = this.dataset.mainTitle;
            document.getElementById('edit_tns_sub_title').value = this.dataset.subTitle;
            document.getElementById('edit_tns_link').value = this.dataset.pThumbnail;
        });
    });

    // Edit Banner Modal (if you use banners too)
    const editBannerButtons = document.querySelectorAll('.edit-banner-btn');
    editBannerButtons.forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_image').value = this.dataset.image;
            document.getElementById('edit_title').value = this.dataset.title;
            document.getElementById('edit_link').value = this.dataset.link;
        });
    });
    // Edit FAQ Modal
    document.querySelectorAll('.edit-faq-btn').forEach(button => {
        button.addEventListener('click', function () {
            // مقادیر رو ست کن
            document.getElementById('edit_id').value = this.dataset.id || '';
            document.getElementById('faq-question-update').value = this.dataset.faqQuestion || '';
            document.getElementById('faq-answer-update').value = this.dataset.faqAnswer || '';
            document.getElementById('edit_faq_header').value = this.dataset.faqId || '';
        });
    });
 const editButtons = document.querySelectorAll('.edit-team-btn');

    editButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const data = this.dataset;

            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_first_name').value = data.firstName;
            document.getElementById('edit_last_name').value = data.lastName;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_position').value = data.position;
            document.getElementById('edit_city').value = data.city;
            document.getElementById('edit_birth_date').value = data.birthDate;
            document.getElementById('edit_hire_date').value = data.hireDate;
            document.getElementById('edit_status').value = data.status;
            document.getElementById('edit_bio').value = data.bio;

            let socialLinks = {};

            try {
                socialLinks = JSON.parse(data.socialLinks || '{}');
            } catch (error) {
                console.error('Invalid social links data:', error);
            }

            document.getElementById('edit_telegram').value =
                socialLinks.telegram || '';

            document.getElementById('edit_instagram').value =
                socialLinks.instagram || '';

            document.getElementById('edit_linkedin').value =
                socialLinks.linkedin || '';

        });

    });
});
