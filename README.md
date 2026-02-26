WebP Image Converter
A zero-bloat, highly optimized WordPress plugin that intercepts image uploads, converts them to next-gen WebP format on the fly, and deletes the original files to preserve server storage.

The Problem
Modern WordPress sites are often bogged down by heavy image optimization plugins that run constant background processes, clutter the database with redundant metadata, and keep both the original heavy JPEG/PNG and the WebP duplicate on the server.

The Solution
This plugin relies on the server's native PHP gd extension to handle conversions at the exact moment of upload. It operates with absolute minimalism—adding zero frontend CSS/JS overhead and leaving no footprint in the WordPress database.

Core Features
Zero Frontend Bloat: Operates entirely on the backend during the wp_handle_upload hook.

Storage Optimization: Automatically unlinks (deletes) the original heavy .jpg or .png immediately after successful conversion.

Native Integration: Tricks WordPress into treating the upload as a native WebP file from the start, allowing the core software to handle all subsequent thumbnail generation flawlessly.

Transparency Preservation: Fully supports .png alpha channels during WebP conversion.

Installation
Download the repository as a .zip file.

Navigate to Plugins > Add New in your WordPress dashboard.

Click Upload Plugin and select the .zip file.

Click Install Now and then Activate.

Upload any JPEG or PNG to your Media Library and watch it convert instantly.

Technical Stack
PHP 7.4+ (Requires gd extension with WebP support enabled)

WordPress 5.0+

Author
Quinton Dreyer
Full-Stack Developer | Custom Systems & Architecture
GitHub | LinkedIn