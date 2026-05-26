# Fix for Yoast SEO and Editor Rendering Issues

## Problem
- TinyMCE is undefined (Visual editor not loading)
- Yoast SEO meta box not rendering
- Blog post content appears blank in Visual mode
- JavaScript errors detected

## Solution 1: Disable Script Concatenation (Recommended)

Add this line to your `wp-config.php` file on the server:

```php
define('CONCATENATE_SCRIPTS', false);
```

**Location:** `/home/krishihi/jnbcoffee.com.np/wp-config.php`

**Where to add it:** Add this line above the line `/* That's all, stop editing! */`

This forces WordPress to load scripts individually instead of combining them, which often resolves JavaScript conflicts that break the editor and Yoast.

## Solution 2: Clear Browser Cache

After applying the fix, perform a hard refresh:
- Windows: `Ctrl + F5`
- Mac: `Cmd + Shift + R`

## Solution 3: Check for Plugin Conflicts

If the issue persists, try:
1. Deactivate Yoast SEO temporarily
2. Check if editor loads
3. If it loads, there's a conflict between Yoast and another plugin

## What Was Changed

The SEO framework meta box priority was adjusted to avoid conflicts with Yoast:
- Changed action priority from default (10) to 20
- Changed meta box priority from 'high' to 'default'

This ensures Yoast loads first and reduces the chance of conflicts.

## Next Steps

1. SSH into your server
2. Edit `/home/krishihi/jnbcoffee.com.np/wp-config.php`
3. Add `define('CONCATENATE_SCRIPTS', false);` above the stop editing line
4. Save the file
5. Clear browser cache and refresh the admin page
