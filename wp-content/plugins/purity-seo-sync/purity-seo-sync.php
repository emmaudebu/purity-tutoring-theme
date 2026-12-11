<?php
/**
 * Plugin Name: Purity SEO Sync (Temporary)
 * Description: Temporarily activate this plugin on your live site to instantly apply all Yoast SEO meta tags and global settings. You can deactivate and delete it immediately after activation.
 * Version: 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'admin_init', 'purity_sync_live_seo' );

function purity_sync_live_seo() {
    // Only run this once
    if ( get_option( 'purity_seo_synced' ) ) {
        return;
    }

    $seo_data = [
        12 => [
            'title' => 'Purity Nursing Tutoring - NCLEX & PMHNP Prep',
            'desc'  => 'Pass your NCLEX-RN, NCLEX-PN, or PMHNP exams with expert tutoring. Purity Tutoring offers personalized education and critical thinking strategies for nursing students.',
            'kw'    => 'Nursing Tutoring'
        ],
        1279 => [
            'title' => 'Book a Tutoring Session | Purity Tutoring',
            'desc'  => 'Schedule your personalized nursing tutoring session today. Expert preparation for NCLEX and PMHNP exams.',
            'kw'    => 'Book Nursing Tutor'
        ],
        1278 => [
            'title' => 'Enroll in Nursing Prep Courses | Purity Tutoring',
            'desc'  => 'Enroll in our comprehensive NCLEX and PMHNP preparation courses. Start your journey to becoming a licensed nurse.',
            'kw'    => 'Nursing Course Enrollment'
        ],
        1001 => [
            'title' => 'Nursing Prep Classes & Courses | Purity Tutoring',
            'desc'  => 'Explore our variety of nursing preparation classes designed for NCLEX-RN, NCLEX-PN, and PMHNP candidates.',
            'kw'    => 'Nursing Classes'
        ],
        930 => [
            'title' => 'Student Reviews & Success Stories | Purity Tutoring',
            'desc'  => 'Read reviews and success stories from nursing students who passed their NCLEX and PMHNP exams with Purity Tutoring.',
            'kw'    => 'Purity Tutoring Reviews'
        ],
        804 => [
            'title' => 'NCLEX-RN & NCLEX-PN Exam Prep | Purity Tutoring',
            'desc'  => 'Comprehensive NCLEX preparation courses. Master critical thinking strategies to pass your National Council Licensure Examination.',
            'kw'    => 'NCLEX Prep'
        ],
        635 => [
            'title' => 'PMHNP Certification Exam Prep | Purity Tutoring',
            'desc'  => 'Specialized tutoring for the Psychiatric-Mental Health Nurse Practitioner (PMHNP) certification exam. Get ready to pass with confidence.',
            'kw'    => 'PMHNP Exam Prep'
        ],
        517 => [
            'title' => 'About Our Nursing Tutorial Center | Purity Tutoring',
            'desc'  => 'Learn about Purity Tutoring, a professional nursing training center dedicated to helping students succeed in NCLEX and PMHNP exams.',
            'kw'    => 'About Purity Tutoring'
        ],
        418 => [
            'title' => 'Student Feedback Survey | Purity Tutoring',
            'desc'  => 'We value your feedback. Take our student survey to help us improve our nursing tutoring services.',
            'kw'    => 'Student Survey'
        ],
        385 => [
            'title' => 'Testimonials from Successful Nurses | Purity Tutoring',
            'desc'  => 'Discover how Purity Tutoring has helped countless nursing students pass their exams and launch their careers.',
            'kw'    => 'Nursing Tutoring Testimonials'
        ],
        343 => [
            'title' => 'Leave a Review | Purity Tutoring',
            'desc'  => 'Share your experience with Purity Tutoring. Your reviews help other nursing students find the best NCLEX and PMHNP prep.',
            'kw'    => 'Submit Review'
        ]
    ];

    foreach ( $seo_data as $post_id => $data ) {
        // Find the live post ID by name in case IDs differ on live
        // Since we know the slugs, let's map them to be extra safe:
        $slugs = [
            12 => 'home', 1279 => 'booking', 1278 => 'enrollment', 1001 => 'classes',
            930 => 'reviews', 804 => 'nclex', 635 => 'pmhnp', 517 => 'about-us',
            418 => 'survey', 385 => 'testimonials', 343 => 'add-a-reviews'
        ];
        
        $live_post = get_page_by_path( $slugs[$post_id] );
        if ( $live_post ) {
            // Yoast SEO Keys
            update_post_meta( $live_post->ID, '_yoast_wpseo_title', $data['title'] );
            update_post_meta( $live_post->ID, '_yoast_wpseo_metadesc', $data['desc'] );
            update_post_meta( $live_post->ID, '_yoast_wpseo_focuskw', $data['kw'] );
            
            // Rank Math SEO Keys
            update_post_meta( $live_post->ID, 'rank_math_title', $data['title'] );
            update_post_meta( $live_post->ID, 'rank_math_description', $data['desc'] );
            update_post_meta( $live_post->ID, 'rank_math_focus_keyword', $data['kw'] );
        }
    }

    // Update Global Yoast Settings
    $yoast_options = get_option( 'wpseo_titles' );
    if ( ! is_array( $yoast_options ) ) {
        $yoast_options = [];
    }
    $yoast_options['company_or_person'] = 'company';
    $yoast_options['company_name'] = 'Purity Tutoring';
    $yoast_options['site_type'] = 'website';
    update_option( 'wpseo_titles', $yoast_options );

    update_option( 'blogname', 'Purity Tutoring' );
    update_option( 'blogdescription', 'Expert NCLEX and PMHNP Preparation' );

    // Set flag
    update_option( 'purity_seo_synced', true );
}

add_action( 'admin_notices', 'purity_sync_admin_notice' );
function purity_sync_admin_notice() {
    if ( get_option( 'purity_seo_synced' ) ) {
        echo '<div class="notice notice-success is-dismissible"><p><strong>Purity SEO Sync:</strong> All Yoast SEO settings and meta tags have been successfully applied to your live site! You can now safely deactivate and delete this temporary plugin.</p></div>';
    }
}
