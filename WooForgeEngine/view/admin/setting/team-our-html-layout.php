<?php

use config\WooenConfig;

$team = new TeamOur();
$team->wooen_handle_admin_actions();
$stmt= $team->wooen_select();
$message = $team->gat_message();
$count = $team->wooen_team_our_count();
$counter = 1;
?>

<div class="uk-container uk-margin-top">

    <?php echo $message; ?>

    <div class="uk-flex uk-flex-between uk-flex-middle uk-margin-medium-bottom">

        <div>
            <h5 class="uk-margin-remove uk-text-bold">
                <?php echo esc_html(get_admin_page_title()); ?>
            </h5>

            <p class="uk-text-meta uk-margin-small-top uk-margin-remove-bottom">
                مدیریت مشترکین خبرنامه
            </p>
        </div>

        <div class="uk-card uk-card-default uk-card-small uk-border-rounded">

            <div class="uk-flex uk-flex-middle uk-flex-center uk-padding-small">

                <div class="uk-margin-small-right">
                    <span uk-icon="icon: users; ratio: 1.2"></span>
                </div>

                <div>
                    <div class="uk-text-meta uk-margin-remove">
                        تعداد اعضای تیم
                    </div>

                    <div class="uk-text-bold uk-text-large uk-margin-remove">
                        <?php echo esc_html($count); ?>
                    </div>
                    <button
                            type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#addTeamModal">

                        + افزودن اعضای تیم

                    </button>
                </div>

            </div>

        </div>
    </div>


    <div class="uk-overflow-auto">

        <table class="table align-middle p-4 mb-0 table-hover">

            <thead class="table-dark">
            <tr>
                <th class="border-0 rounded-start">#</th>
                <th class="border-0">تصویر کاربر</th>
                <th class="border-0">نام و نام خانوادگی</th>
                <th class="border-0">سمت</th>
                <th class="border-0">ایمیل</th>
                <th class="border-0">تاریخ تولد</th>
                <th class="border-0">تاریخ استخدام</th>
                <th class="border-0">وضعیت استخدام</th>
                <th class="border-0">شبکه های اجتماعی</th>
                <th class="border-0">عملیات</th>
            </tr>
            </thead>

            <tbody>

            <?php if ($stmt): ?>

                <?php foreach ($stmt as $user): ?>

                    <?php
                    $avatar = get_avatar(
                        $user['email'],
                        40,
                        'monsterid',
                        $user['email'],
                        ['class' => 'uk-preserve-width uk-border-circle']
                    );
                    ?>

                    <tr>

                        <td>
                            <?php echo $counter++; ?>
                        </td>

                        <td>
                            <?php echo $avatar; ?>
                        </td>

                        <td class="uk-table-link">
                            <a>
                                <?php echo esc_html(utility::wooen_create_full_name($user['first_name'], $user['last_name'])); ?>
                            </a>
                        </td>
                        <td class="uk-table-link">
                            <a>
                                <?php echo esc_html(utility::wooen_create_position($user['position'])); ?>
                            </a>
                        </td>

                        <td class="uk-table-link">
                            <a>
                                <?php echo esc_html($user['email']); ?>
                            </a>
                        </td>
                        <td class="uk-text-nowrap">
                            <?php echo utility::wooen_date($user['birth_date'], '/', 'g2j'); ?>
                        </td>

                        <td class="uk-text-nowrap">
                            <?php echo utility::wooen_date($user['hire_date'], '/', 'g2g'); ?>
                        </td>

                        <td class="uk-text-truncate">

                            <?php if ($user['status'] == 1): ?>

                                <span class="badge bg-success">
                                    مشغول
                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">
                                    ترک کار
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <div class="newsletter-actions">
                                <?php if (!empty($user['social_links']['telegram'])): ?>
                                    <a href="<?php echo esc_url($user['social_links']['telegram']); ?>"
                                       class="btn btn-light btn-round mb-0" target="_blank"
                                       rel="noopener noreferrer" title="Telegram" aria-label="Telegram">
                                        <i class="bi bi-telegram"></i>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($user['social_links']['instagram'])): ?>
                                    <a href="<?php echo esc_url($user['social_links']['instagram']); ?>"
                                       class="btn btn-light btn-round mb-0" target="_blank"
                                       rel="noopener noreferrer" title="Instagram" aria-label="Instagram">
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($user['social_links']['linkedin'])): ?>
                                    <a href="<?php echo esc_url($user['social_links']['linkedin']); ?>"
                                       class="btn btn-light btn-round mb-0" target="_blank"
                                       rel="noopener noreferrer" title="LinkedIn" aria-label="LinkedIn">
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                <?php endif; ?>
                            </div>

                        </td>

                        <td>

                            <div class="newsletter-actions">

                                <!-- حذف مشترک -->
                                <a
                                        href="<?php echo esc_url(
                                            add_query_arg([
                                                'action' => 'delete',
                                                'id'     => $user['id']
                                            ])
                                        ); ?>"
                                        class="btn btn-light btn-round mb-0"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="حذف کاربر"
                                        aria-label="حذف کاربر"
                                >
                                    <i class="fas fa-trash"></i>
                                </a>

                                <!-- Edit -->
                                <button
                                        type="button"
                                        class="btn btn-light btn-round mb-0 edit-team-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editTeamModal"
                                        data-id="<?php echo esc_attr($user['id']); ?>"
                                        data-first-name="<?php echo esc_attr($user['first_name']); ?>"
                                        data-last-name="<?php echo esc_attr($user['last_name']); ?>"
                                        data-email="<?php echo esc_attr($user['email']); ?>"
                                        data-bio="<?php echo esc_attr($user['bio']); ?>"
                                        data-birth-date="<?php echo esc_attr($user['birth_date']); ?>"
                                        data-hire-date="<?php echo esc_attr($user['hire_date']); ?>"
                                        data-city="<?php echo esc_attr($user['city']); ?>"
                                        data-position="<?php echo esc_attr($user['position']); ?>"
                                        data-status="<?php echo esc_attr($user['status']); ?>"
                                        data-social-links="<?php echo esc_attr(wp_json_encode($user['social_links'] ?? [])); ?>"
                                        title="ویرایش عضو تیم">

                                    <i class="fas fa-edit"></i>

                                </button>

                                    <?php
                                    wp_nonce_field(
                                        'wooen_update_newsletter_status',
                                        'newsletter_nonce'
                                    );
                                    ?>

                                    <input
                                            type="hidden"
                                            name="newsletter_id"
                                            value="<?php echo esc_attr($user['id']); ?>"
                                    >

                                    <label class="newsletter-switch">

                                        <input
                                                type="checkbox"
                                                name="newsletter_status"
                                                value="1"
                                                onchange="this.form.submit()"
                                            <?php checked((int) $user['status'], 1); ?>
                                        >

                                        <span class="newsletter-slider"></span>

                                    </label>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">

                        <div class="alert alert-info">
                            هنوز هیچ کاربری در خبرنامه ثبت‌نام نکرده است.
                        </div>

                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- =========================================================
     Add Team Member Modal
========================================================= -->

<div
        class="modal fade"
        id="addTeamModal"
        tabindex="-1"
        aria-labelledby="addTeamModalLabel"
        aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="addTeamModalLabel">
                    افزودن عضو جدید تیم
                </h5>

                <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="بستن">
                </button>

            </div>


            <div class="modal-body">
                <div class="col-md-12">
                    <div class="alert alert-primary">

                        <h6 class="alert-heading">
                            راهنمای عنوان سمت شغلی
                        </h6>
                        <small>
                            <strong>راهنمای کد سمت شغلی:</strong><br>
                            <?php
                            $team->wooen_set_positions(WooenConfig::$team_positions);
                            $positions = $team->wooen_get_positions();
                            if (is_array($positions) && count($positions) > 0) :
                                 foreach ($positions as $key => $value) : ?>
                            <code><?php echo $key; ?></code> : <?php echo $value; ?><br>
                            <?php endforeach;?>
                            <?php else : ?>
                                <div class="alert alert-danger">اریه رو کامل کنید</div>
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
                <form method="post">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">نام</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="first_name"
                                    placeholder="نام عضو تیم"
                                    required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">نام خانوادگی</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="last_name"
                                    placeholder="نام خانوادگی عضو تیم"
                                    required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">ایمیل</label>

                            <input
                                    type="email"
                                    class="form-control"
                                    name="email"
                                    placeholder="example@email.com"
                                    required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">سمت شغلی</label>

                            <input
                                    type="number"
                                    class="form-control"
                                    name="position"
                                    placeholder="مثلاً مدیر فنی"
                                    required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">شهر</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="city"
                                    placeholder="شهر محل سکونت">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">تاریخ تولد</label>

                            <input
                                    type="date"
                                    class="form-control"
                                    name="birth_date">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">تاریخ استخدام</label>

                            <input
                                    type="date"
                                    class="form-control"
                                    name="hire_date">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">وضعیت همکاری</label>

                            <select class="form-select" name="status">
                                <option value="1" selected>مشغول به کار</option>
                                <option value="0">ترک کار</option>
                            </select>

                        </div>

                        <div class="col-12">

                            <label class="form-label">بیوگرافی</label>

                            <textarea
                                    class="form-control"
                                    name="bio"
                                    rows="3"
                                    placeholder="توضیحات کوتاه درباره عضو تیم"></textarea>

                        </div>

                        <div class="col-12">

                            <h6 class="fw-bold mt-2">شبکه‌های اجتماعی</h6>

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">تلگرام</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="social_links[telegram]"
                                    placeholder="https://t.me/username">

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">اینستاگرام</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="social_links[instagram]"
                                    placeholder="https://instagram.com/username">

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">لینکدین</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="social_links[linkedin]"
                                    placeholder="https://linkedin.com/in/username">

                        </div>

                    </div>

                    <div class="mt-4">

                        <?php
                        wp_nonce_field(
                            'wooen_insert_team_member',
                            'wooen_insert_team_member_nonce'
                        );
                        ?>

                        <button
                                type="submit"
                                name="wooen_insert_team_member"
                                class="btn btn-primary">

                            افزودن عضو تیم

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
<!-- =========================================================
     Edit Team Member Modal
========================================================= -->

<div
        class="modal fade"
        id="editTeamModal"
        tabindex="-1"
        aria-labelledby="editTeamModalLabel"
        aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="editTeamModalLabel">
                    ویرایش اطلاعات عضو تیم
                </h5>

                <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="بستن">
                </button>

            </div>

            <div class="modal-body">

                <form method="post">

                    <input
                            type="hidden"
                            name="edit_id"
                            id="edit_id">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">نام</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="edit_first_name"
                                    id="edit_first_name"
                                    required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">نام خانوادگی</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="edit_last_name"
                                    id="edit_last_name"
                                    required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">ایمیل</label>

                            <input
                                    type="email"
                                    class="form-control"
                                    name="edit_email"
                                    id="edit_email"
                                    required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">سمت شغلی</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="edit_position"
                                    id="edit_position"
                                    required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">شهر</label>

                            <input
                                    type="text"
                                    class="form-control"
                                    name="edit_city"
                                    id="edit_city">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">تاریخ تولد</label>

                            <input
                                    type="date"
                                    class="form-control"
                                    name="edit_birth_date"
                                    id="edit_birth_date">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">تاریخ استخدام</label>

                            <input
                                    type="date"
                                    class="form-control"
                                    name="edit_hire_date"
                                    id="edit_hire_date">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">وضعیت همکاری</label>

                            <select
                                    class="form-select"
                                    name="edit_status"
                                    id="edit_status">

                                <option value="1">مشغول به کار</option>
                                <option value="0">ترک کار</option>

                            </select>

                        </div>

                        <div class="col-12">

                            <label class="form-label">بیوگرافی</label>

                            <textarea
                                    class="form-control"
                                    name="edit_bio"
                                    id="edit_bio"
                                    rows="3"></textarea>

                        </div>

                        <div class="col-12">

                            <h6 class="fw-bold mt-2">شبکه‌های اجتماعی</h6>

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">تلگرام</label>

                            <input
                                    type="url"
                                    class="form-control"
                                    name="edit_social_links[telegram]"
                                    id="edit_telegram">

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">اینستاگرام</label>

                            <input
                                    type="url"
                                    class="form-control"
                                    name="edit_social_links[instagram]"
                                    id="edit_instagram">

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">لینکدین</label>

                            <input
                                    type="url"
                                    class="form-control"
                                    name="edit_social_links[linkedin]"
                                    id="edit_linkedin">

                        </div>

                    </div>

                    <div class="mt-4">

                        <?php
                        wp_nonce_field(
                            'wooen_update_team_member',
                            'wooen_update_team_member_nonce'
                        );
                        ?>

                        <button
                                type="submit"
                                name="wooen_update_team_member"
                                class="btn btn-primary">

                            ذخیره تغییرات

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
