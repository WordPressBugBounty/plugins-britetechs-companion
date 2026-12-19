<?php

function bc_slider_default_data(){
	return  array(
	            array(
	            	'image' => array(
                    	'url'=> bc_plugin_url . '/inc/hotelone/img/slider-01.jpg',
                    ),
	                'large_text' => 'Welcome To Hotelone',
	                'small_text' => 'Relax, unwind and enjoy a memorable stay in the heart of the city.',
	                'buttontext1' => 'Book Now',
                    'buttonlink1' => '#',
	                'buttontarget1' => false,
	                'buttontext2' => 'Explore Now',
                    'buttonlink2' => '#',
	                'buttontarget2' => false,
	            ),
	    		array(
	            	'image' => array(
                    	'url'=> bc_plugin_url . '/inc/hotelone/img/slider-02.jpg',
                    ),
	                'large_text' => 'Luxury Hotel',
	                'small_text' => 'Elegant rooms, fine dining and warm hospitality, all in one place.',
	                'buttontext1' => 'Book Now',
                    'buttonlink1' => '#',
	                'buttontarget1' => false,
	                'buttontext2' => 'Explore Now',
                    'buttonlink2' => '#',
	                'buttontarget2' => false,
	            ),
	        );
}

function bc_get_section_slider_data(){
	$items = get_theme_mod('hotelone_slider_images');
    if(is_string($items)){
        $items = json_decode($items);
    }

    if ( empty( $items ) || !is_array( $items ) ) {
        $items = array();
    }

    $val = array();
    if (!empty($items) && is_array($items)) {
        foreach ($items as $k => $v) {
            $val[] = wp_parse_args($v,array(
                    'image' => array(
                    	'url'=> bc_plugin_url . '/inc/hotelone/img/slider-01.jpg',
                    ),
	                'large_text' => 'Welcome To Hotelone',
	                'small_text' => 'Relax, unwind and enjoy a memorable stay in the heart of the city.',
	                'buttontext1' => 'Book Now',
                    'buttonlink1' => '#',
	                'buttontarget1' => false,
	                'buttontext2' => 'Explore Now',
                    'buttonlink2' => '#',
	                'buttontarget2' => false,
                    ));
        }
    }else{
        $val = bc_slider_default_data();
    }

    return $val;
}

function bc_service_default_data(){
	return  array(
	            array(
	            	'content_page' => 0,
	            	'icon_type' => 'icon',
	            	'icon' => 'fa fa fa-glass',
	            	'image' => '',
	                'title' => 'Room Breakfast',
	                'desc' => 'Start your day with a fresh breakfast served to your room.',
	                'button_text' => 'Learn More',
                    'button_url' => '#',
	                'target' => false,
	            ),
	    		array(
	    			'content_page' => 0,
	    			'icon_type' => 'icon',
	            	'icon' => 'fa fa fa-car',
	            	'image' => '',
	                'title' => 'Parking',
	                'desc' => 'Free and secure parking for all our guests.',
	                'button_text' => 'Learn More',
                    'button_url' => '#',
	                'target' => false,
	            ),
	            array(
	            	'content_page' => 0,
	            	'icon_type' => 'icon',
	            	'icon' => 'fa fa fa-wifi',
	            	'image' => '',
	                'title' => 'WiFi',
	                'desc' => 'Fast, free WiFi available throughout the hotel.',
	                'button_text' => 'Learn More',
                    'button_url' => '#',
	                'target' => false,
	            ),
	        );
}

if ( ! function_exists( 'bc_get_section_services_data' ) ) {
	function bc_get_section_services_data(){
		$services = get_theme_mod('hotelone_services');
		if (is_string($services)) {
            $services = json_decode($services, true);
        }

		$val = array();
		if (!empty($services) && is_array($services)) {
            foreach ($services as $k => $v) {
                $v['content_page'] = isset($v['content_page']) && $v['content_page'] != null ?absint($v['content_page']):0;
                $val[] = wp_parse_args($v, array(
                    'icon_type' => 'icon',
                    'image' => '',
                    'icon' => 'fa fa fa-glass',
                    'enable_link' => false,
                    'title' => 'Room Breakfast',
                    'desc' => 'Breakfast, parking, WiFi and more, included with your stay.',
                    'button_text' => 'Learn More',
                    'button_url' => '#',
                    'target' => false,
                ));
            }
        }else{
	        $val = bc_service_default_data();
	    }

        return $val;
	}	
}

function bc_room_default_data(){
	return  array(
	            array(
	            	'content_page' => 0,
	            	'icon_type' => 'image',
	            	'icon' => 'fa fa fa-glass',
	            	'image' => array(
                    	'url'=> bc_plugin_url . '/inc/hotelone/img/room-1.jpg',
                    ),
	                'title' => 'Single Room',
	                'desc' => 'A cosy room with a comfortable bed, work desk and private bathroom.',
	                'rating' => 5,
	                'person' => 4,
	                'price' => 100,
	                'enable_link' => true,
	                'button_text' => 'View Details',
                    'button_url' => '#',
	                'target' => false,
	            ),
	    		array(
	    			'content_page' => 0,
	    			'icon_type' => 'image',
	    			'icon' => 'fa fa fa-glass',
	            	'image' => array(
                    	'url'=> bc_plugin_url . '/inc/hotelone/img/room-2.jpg',
                    ),
	                'title' => 'Double Room',
	                'desc' => 'A spacious room with a king bed and a lovely view.',
	                'rating' => 5,
	                'person' => 4,
	                'price' => 180,
	                'enable_link' => true,
	                'button_text' => 'View Details',
                    'button_url' => '#',
	                'target' => false,
	            ),
	            array(
	            	'content_page' => 0,
	            	'icon_type' => 'image',
	            	'icon' => 'fa fa fa-glass',
	            	'image' => array(
                    	'url'=> bc_plugin_url . '/inc/hotelone/img/room-3.jpg',
                    ),
	                'title' => 'Family Apartment',
	                'desc' => 'Two bedrooms and a living area, ideal for families and longer stays.',
	                'rating' => 5,
	                'person' => 4,
	                'price' => 299,
	                'enable_link' => true,
	                'button_text' => 'View Details',
                    'button_url' => '#',
	                'target' => false,
	            ),
	        );
}

if ( ! function_exists( 'bc_get_section_rooms_data' ) ) {
	function bc_get_section_rooms_data(){
		$rooms = get_theme_mod('hotelone_room');
		if (is_string($rooms)) {
            $rooms = json_decode($rooms, true);
        }
        
		$val = array();
		if (!empty($rooms) && is_array($rooms)) {
            foreach ($rooms as $k => $v) {
                $v['content_page'] = isset($v['content_page']) && $v['content_page'] != null ?absint($v['content_page']):0;
                $val[] = wp_parse_args($v, array(
                	'icon_type' => 'icon',
                    'image' => '',
                    'rating' => '5',
                    'person' => 2,
                    'price' => '$100 / Per Night',
                    'enable_link' => false,
                    'title' => 'Service',
                    'desc' => 'Comfortable rooms with modern amenities for a relaxing stay.',
                    'button_text' => 'Read More',
                    'button_url' => '#',
                    'target' => false,
                ));
            }
        }else{
	        $val = bc_room_default_data();
	    }

        return $val;
	}
}

function bc_team_default_data(){
	return array(
		array(
			'image' => 
			array(
               'url' => bc_plugin_url . '/inc/hotelone/img/team-01.jpg',
             ),
			'name' => 'James Carter',
			'designation' => 'General Manager',
			'facebook_hide' => false,
         'facebook' => '',
         'twitter_hide' => false,
         'twitter' => '',
			'link' => '#',
		),
		array(
			'image' => 
			array(
               'url' => bc_plugin_url . '/inc/hotelone/img/team-02.jpg',
             ),
			'name' => 'Emily Johnson',
			'designation' => 'Front Desk Manager',
			'facebook_hide' => false,
         'facebook' => '',
         'twitter_hide' => false,
         'twitter' => '',
			'link' => '#',
		),
		array(
			'image' => 
			array(
               'url' => bc_plugin_url . '/inc/hotelone/img/team-03.jpg',
             ),
			'name' => 'Daniel Moore',
			'designation' => 'Head Chef',
			'facebook_hide' => false,
         'facebook' => '',
         'twitter_hide' => false,
         'twitter' => '',
			'link' => '#',
		),
		array(
			'image' => 
			array(
               'url' => bc_plugin_url . '/inc/hotelone/img/team-04.jpg',
             ),
			'name' => 'Sophie Turner',
			'designation' => 'Head of Housekeeping',
			'facebook_hide' => false,
         'facebook' => '',
         'twitter_hide' => false,
         'twitter' => '',
			'link' => '#',
		),
	);
}

if( !function_exists('bc_get_section_team_data') ){
	function bc_get_section_team_data(){
		$team = get_theme_mod('hotelone_team_members');
		if (is_string($team)) {
            $team = json_decode($team, true);
        }
		
		$team_data = array();
		if (!empty($team) && is_array($team)) {
            foreach ($team as $k => $v) {
               $team_data[] = wp_parse_args($v, array(
                            'image' => '',
                            'name' => '',
                            'designation' => '',
                            'facebook_hide' => true,
                            'facebook' => '',
                            'twitter_hide' => true,
                            'twitter' => '',
                            'link' => '#',
                        ));
            }
        }
		return $team_data;
	}
}

function bc_testimonial_default_data(){
	return array(
		array(
			'photo' => 
			array(
               'url' => bc_plugin_url . '/inc/hotelone/img/testi-01.jpg',
             ),
			'name' => 'Emma Wilson',
			'designation' => 'Hotel Guest',
			'review' => 'Wonderful stay! The room was spotless, the staff were friendly and breakfast was delicious. We will definitely be back.',
			'link' => '#',
		),
		array(
			'photo' => 
			array(
               'url' => bc_plugin_url . '/inc/hotelone/img/testi-02.jpg',
             ),
			'name' => 'Olivia Brown',
			'designation' => 'Hotel Guest',
			'review' => 'Perfect location and excellent service. The bed was very comfortable and check-in was quick and easy. Highly recommended.',
			'link' => '#',
		),
	);
}

if( !function_exists('bc_get_section_testimonial_data') ){
	function bc_get_section_testimonial_data(){
		$testimonials = get_theme_mod('hotelone_testimonial_items');
		if (is_string($testimonials)) {
            $testimonials = json_decode($testimonials, true);
        }
		
		$testi_data = array();
		if (!empty($testimonials) && is_array($testimonials)) {
            foreach ($testimonials as $k => $v) {
               $testi_data[] = wp_parse_args($v, array(
                            'photo' => '',
                            'name' => '',
                            'review' => '',
                            'designation' => '',
                            'link' => '#',
                        ));
            }
        }
		return $testi_data;
	}
}