<?php

if ( ! function_exists( 'ajinomoto_register_nav_menu' ) ) {
  function ajinomoto_register_nav_menu(){
    register_nav_menus( array(
      'primary' => esc_html__( 'Primary', 'ajinomoto' ),
      'mobile' => esc_html__( 'Mobile', 'primaservice' ),
    ));
  }
  add_action( 'after_setup_theme', 'ajinomoto_register_nav_menu', 0 );
}
