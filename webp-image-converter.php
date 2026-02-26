<?php
/**
 * Plugin Name: WebP Image Converter
 * Plugin URI: https://dreyerdev.com
 * Description: A zero-bloat, ultra-fast plugin that automatically intercepts JPEG and PNG uploads, converts them to next-gen WebP format, and deletes the heavy originals.
 * Version: 1.0.0
 * Author: Quinton Dreyer
 * Author URI: https://dreyerdev.com
 * License: GPL2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly for security.
}

// Hook into the upload process before WordPress processes the image
add_filter('wp_handle_upload', 'convert_image_to_webp');

function convert_image_to_webp($upload_array) {
    $file_path = $upload_array['file'];
    $file_type = $upload_array['type'];

    // Only intercept JPEGs and PNGs
    if ($file_type !== 'image/jpeg' && $file_type !== 'image/png') {
        return $upload_array;
    }

    $image_resource = null;

    // Load the image into memory based on its type
    if ($file_type === 'image/jpeg') {
        $image_resource = @imagecreatefromjpeg($file_path);
    } elseif ($file_type === 'image/png') {
        $image_resource = @imagecreatefrompng($file_path);
        // Preserve transparency for PNGs
        if ($image_resource) {
            imagepalettetotruecolor($image_resource);
            imagealphablending($image_resource, true);
            imagesavealpha($image_resource, true);
        }
    }

    // If successfully loaded, convert and save
    if ($image_resource) {
        $path_info = pathinfo($file_path);
        $new_file_path = $path_info['dirname'] . '/' . $path_info['filename'] . '.webp';

        // Save as WebP with 80% quality (excellent balance of size and visual fidelity)
        if (imagewebp($image_resource, $new_file_path, 80)) {
            imagedestroy($image_resource);
            
            // Delete the original heavy JPG/PNG to keep the server clean
            @unlink($file_path); 

            // Update the WordPress upload array with the new WebP details
            $upload_array['file'] = $new_file_path;
            $upload_array['url']  = str_replace($path_info['basename'], $path_info['filename'] . '.webp', $upload_array['url']);
            $upload_array['type'] = 'image/webp';
        }
    }

    return $upload_array;
}