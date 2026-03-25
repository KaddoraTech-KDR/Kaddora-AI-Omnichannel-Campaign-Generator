<?php
/**
 * Registers the Custom Post Type for Campaigns.
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class KAOCG_Campaign_Post_Type {

    public function register() {
        $labels = array(
            'name'               => _x( 'Campaigns', 'post type general name', 'kaocg' ),
            'singular_name'      => _x( 'Campaign', 'post type singular name', 'kaocg' ),
            'menu_name'          => _x( 'Campaigns', 'admin menu', 'kaocg' ),
            'add_new'            => _x( 'Add New', 'campaign', 'kaocg' ),
            'add_new_item'       => __( 'Add New Campaign', 'kaocg' ),
            'edit_item'          => __( 'Edit Campaign', 'kaocg' ),
            'all_items'          => __( 'All Campaigns', 'kaocg' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false, // Keep it internal to the admin
            'show_ui'            => true,
            'show_in_menu'       => false, // Nest it under your main menu
            'capability_type'    => 'post',
            'hierarchical'       => false,
            'supports'           => array( 'title', 'revisions' ),
            'show_in_rest'       => true,
        );

        register_post_type( 'kaocg_campaign', $args );
    }
}