<?php

declare(strict_types=1);

// Config for WebplusMultimedia\GalleryJsonMedia

return [
    'disk' => 'public',  // Specify the disk where files will be stored
    'root_directory' => '',  // Set to empty to use the disk's root directly (e.g., public/)
    'images' => [
        'path' => 'images',  // Custom path for storing images directly under the disk's root
        'signing_key' => env('APP_KEY'),  // Use the application's key for signing URLs
        'driver' => 'imagick',  // Use ImageMagick for image processing (alternatively, 'gd')
        'quality' => 80,  // Image quality set to 80% (adjust as needed)
        'thumbnails-crop-method' => 'center',  // Crop method for thumbnails
        'thumbnails-saved-format' => ['jpg', 'webp'],  // Formats for saving thumbnails
    ],
    'form' => [
        'default' => [
            'image_accepted_text' => '.jpg, .svg, .png, .webp, .avif',  // Accepted image types display text
            'image_accepted_file_type' => [
                'image/jpeg', 
                'image/png', 
                'image/svg+xml', 
                'image/webp', 
                'image/avif'
            ],  // Accepted image MIME types
            'document_accepted_text' => '.pdf, .doc(x), .xls(x)',  // Accepted document types display text
            'document_accepted_file_type' => [
                'application/vnd.ms-excel', 
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 
                'application/wps-office.xlsx', 
                'application/msword', 
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 
                'application/wps-office.docx', 
                'application/pdf'
            ],  // Accepted document MIME types
        ],
    ],
];
