<?php

function naari_customize_register($wp_customize){

$wp_customize->add_section(
'naari_contact_settings',
array(
'title'=>'Theme Contact Settings',
'priority'=>30
)
);

$wp_customize->add_setting('naari_phone');

$wp_customize->add_control(
'naari_phone',
array(
'label'=>'Phone Number',
'section'=>'naari_contact_settings',
'type'=>'text'
)
);

$wp_customize->add_setting('naari_email');

$wp_customize->add_control(
'naari_email',
array(
'label'=>'Email Address',
'section'=>'naari_contact_settings',
'type'=>'text'
)
);

$wp_customize->add_setting('naari_facebook');

$wp_customize->add_control(
'naari_facebook',
array(
'label'=>'Facebook URL',
'section'=>'naari_contact_settings',
'type'=>'url'
)
);

$wp_customize->add_setting('naari_instagram');

$wp_customize->add_control(
'naari_instagram',
array(
'label'=>'Instagram URL',
'section'=>'naari_contact_settings',
'type'=>'url'
)
);

$wp_customize->add_setting('naari_youtube');

$wp_customize->add_control(
'naari_youtube',
array(
'label'=>'YouTube URL',
'section'=>'naari_contact_settings',
'type'=>'url'
)
);

}

add_action(
'customize_register',
'naari_customize_register'
);
$wp_customize->add_setting(
'naari_copyright'
);

$wp_customize->add_control(
'naari_copyright',
array(
'label'=>'Copyright Text',
'section'=>'naari_contact_settings',
'type'=>'text'
)
);