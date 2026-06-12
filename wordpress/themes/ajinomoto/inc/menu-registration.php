<?php

if ( ! function_exists( 'ajinomoto_register_nav_menu' ) ) {
  function ajinomoto_register_nav_menu(){
    register_nav_menus( array(
      'primary' => esc_html__( 'Primary', 'ajinomoto' ),
      'brands' => esc_html__( 'Brands', 'ajinomoto' ),
      'products' => esc_html__( 'Products', 'ajinomoto' ),
      'food' => esc_html__( 'Food Services', 'ajinomoto' ),
      'about' => esc_html__( 'About Us', 'ajinomoto' ),
      'footer' => esc_html__( 'Footer', 'ajinomoto' ),
    ));
  }
  add_action( 'after_setup_theme', 'ajinomoto_register_nav_menu', 0 );
}
