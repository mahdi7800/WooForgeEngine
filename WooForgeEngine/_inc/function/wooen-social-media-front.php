<?php

function wooen_social_media_front() : array {
    $social_media_data = get_option('_shw_social_media_website', []);
    $telegram  = !empty($social_media_data['telegram']) ? $social_media_data['telegram'] : ' ';
    $instagram = !empty($social_media_data['instagram']) ? $social_media_data['instagram'] : ' ';
    $whatsapp = !empty($social_media_data['whatsapp ']) ? $social_media_data['whatsapp '] : ' ';
    $discord = !empty($social_media_data['discord']) ? $social_media_data['discord'] : ' ';
    $linkedin = !empty($social_media_data['linkedin']) ?$social_media_data['linkedin'] : ' ';
    $youtube = !empty($social_media_data['youtube']) ? $social_media_data['youtube'] : ' ';
    $x       = !empty($social_media_data['x']) ? $social_media_data['x'] : ' ';
    return [
        'telegram'  => $telegram,
        'instagram' => $instagram,
        'whatsapp'  => $whatsapp,
        'discord'   => $discord,
        'linkedin'  => $linkedin,
        'youtube'   => $youtube,
        'x'         =>  $x,
    ];
}
