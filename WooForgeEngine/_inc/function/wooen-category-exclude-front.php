<?php
function wooen_category_exclude() : array
{
    $setting_website_general = get_option('_shw_settings_set_general', []);
    $result  = array_filter(
        array_map(
            'absint',
    explode('|', $setting_website_general['exclude_category_id'])));
    return $result ;
}

