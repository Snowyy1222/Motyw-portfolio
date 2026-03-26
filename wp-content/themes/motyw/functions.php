<?php

function portfolio_scripts(){

wp_enqueue_style(
'main-style',
get_stylesheet_uri()
);

wp_enqueue_script(
'main-js',
get_template_directory_uri().'/script.js',
array(),
false,
true
);

}

add_action('wp_enqueue_scripts','portfolio_scripts');