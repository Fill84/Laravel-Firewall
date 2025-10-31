# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.0] - 2025-10-31

### Added
- 🎨 **Complete Tailwind CSS conversion** - Modern, responsive admin interface
- 📈 **Statistics Dashboard** - New `/admin/firewall/stats` page with security metrics
- 🔍 **Detailed Log View** - In-depth analysis page for individual firewall events
- 🚀 **Auto-loading Routes** - Option to publish and auto-load admin routes
- 📱 **Mobile Responsive** - Fully responsive design for all screen sizes
- ⚡ **Enhanced UX** - Better modals, interactions, and visual feedback
- 📚 **Comprehensive Documentation** - Updated README with troubleshooting guide

### Changed
- 🔄 **Layout System** - Changed from `@extends('layouts.app')` to `<x-app-layout>`
- 🎯 **Modal System** - Replaced Bootstrap modals with custom Tailwind CSS modals
- 📊 **Table Design** - Modern table styling with hover effects and better readability
- 🔧 **Form Controls** - Enhanced form styling with better focus states

### Fixed
- ✅ **Route Issues** - Added missing `admin.firewall.logs.detail` route
- 🐛 **JSON Handling** - Better null handling for JSON fields in log details
- 📱 **Mobile Navigation** - Improved mobile experience across all views

### Breaking Changes
- ⚠️ **CSS Framework**: Now requires **Tailwind CSS** instead of Bootstrap
- ⚠️ **Layout Component**: Views now use `<x-app-layout>` instead of `@extends('layouts.app')`
- ⚠️ **New Route**: Added `admin.firewall.logs.detail` route that needs to be registered

### Migration Guide
1. Install Tailwind CSS in your Laravel project
2. Update your layout to use `<x-app-layout>` or customize the published views
3. Add the new admin routes to your `routes/web.php` or publish the routes file:
   ```bash
   php artisan vendor:publish --tag=firewall-routes
   ```

## [1.0.0] - 2025-10-31

### Added
- 🛡️ Initial release of Laravel Firewall package
- 🔒 Real-time IP blocking based on suspicious requests
- 📝 Comprehensive logging of firewall events
- 🎯 Pattern matching for suspicious paths
- 🏠 IP whitelisting functionality
- 📊 Basic admin interface with Bootstrap
- ⚙️ Configurable settings via config file
- 🗄️ Database migrations for logs and blocks tables