<?php

use App\Models\SeoMetaData;
use App\Models\SmtpSetting;
use App\Models\EmailTemplate;
use App\Models\WebsiteAppearance;

if(!function_exists('get_email_template')){
    function get_email_template($identifier, $column_name){
        $template = EmailTemplate::where('identifier', $identifier)->first();
        if($template && isset($template->$column_name)){
            return $template->$column_name;
        }
        return null;
    }
}

if (!function_exists('get_website_logo')) {
    function get_website_logo($logo = NULL) {
        $default = asset('assets/images/website_logo.png');

        if (!$logo) {
            $setting = WebsiteAppearance::latest()->limit(1)->first();
            return $setting && $setting->website_logo
                ? asset('assets/images/website_appearance/' . $setting->website_logo)
                : $default;
        }

        return asset('assets/images/website_appearance/' . $logo);
    }
}


if (!function_exists('favicon_icon')) {
    function get_favicon_icon($logo = NULL) {
        $default = asset('assets/images/favicon_icon.jpg');

        if (!$logo) {
            $setting = WebsiteAppearance::latest()->limit(1)->first();
            return $setting && $setting->favicon_icon
                ? asset('assets/images/website_appearance/' . $setting->favicon_icon)
                : $default;
        }

        return asset('assets/images/website_appearance/' . $logo);
    }
}

if (!function_exists('get_website_name')) {
    function get_website_name($websiteName = NULL) {
        $default = env('APP_URL');

        if (!$websiteName) {
            $setting = WebsiteAppearance::latest()->limit(1)->first();
            return $setting && $setting->website_name
                ? $setting->website_name
                : $default;
        }

        return $websiteName;
    }
}


if (!function_exists('get_seo_meta')) {
    function get_seo_meta($page = null)
    {
        if (!$page) {
            $page = request()->route()?->getName() ?? request()->path();
        }

        // Normalize route/path
        $page = strtolower(trim($page, '/'));

        // Fetch role slugs dynamically from DB
        // expected column names → change if different:
        // id | name
        $prefixes = DB::table('roles')
            ->pluck('name')
            ->toArray();

        // Add any extra prefixes that aren't roles
        $extraPrefixes = ['vendor', 'guest'];

        $prefixes = array_merge($prefixes, $extraPrefixes);

        // Build regex pattern dynamically
        $pattern = '#^(' . implode('|', $prefixes) . ')/#';

        // Remove role prefix from URL
        $page = preg_replace($pattern, '', $page);

        // Replace dots with slashes for named routes
        $page = str_replace('.', '/', $page);

        // Try exact match
        $meta = DB::table('seo_meta_data')
            ->where('page_title', $page)
            ->latest()
            ->first();

        // Try partial match
        if (!$meta) {
            $meta = DB::table('seo_meta_data')
                ->where('page_title', 'like', '%' . $page . '%')
                ->latest()
                ->first();
        }

        return $meta ? [
            'title'       => $meta->meta_title,
            'description' => $meta->meta_description,
            'keywords'    => $meta->meta_keywords,
            'image'       => $meta->meta_image ?? null,
        ] : [];
    }
}


function set_smtp_config($smtpSetting)
{
    if (!$smtpSetting) return;

    Config::set('mail.default', $smtpSetting->MAIL_DRIVER ?? 'smtp');

    Config::set('mail.mailers.smtp.transport', $smtpSetting->MAIL_DRIVER ?? 'smtp');
    Config::set('mail.mailers.smtp.host', $smtpSetting->MAIL_HOST);
    Config::set('mail.mailers.smtp.port', $smtpSetting->MAIL_PORT);
    Config::set('mail.mailers.smtp.username', $smtpSetting->MAIL_USERNAME);
    Config::set('mail.mailers.smtp.password', $smtpSetting->MAIL_PASSWORD);
    Config::set('mail.mailers.smtp.encryption', $smtpSetting->MAIL_ENCRYPTION);

    Config::set('mail.from.address', $smtpSetting->MAIL_FROM_ADDRESS);
    Config::set('mail.from.name', $smtpSetting->MAIL_FROM_NAME);

    // THIS IS MANDATORY
    app()->forgetInstance('mail.manager');
    app()->forgetInstance('mailer');
}




// get the role based access
if (!function_exists('getUserRolePrefix')) {

    function getUserRolePrefix()
    {
        if (!Auth::check()) {
            return 'guest';
        }

        $user = Auth::user();

        // Get user's role from your database
        $role = \DB::table('roles')->where('id', $user->role_id)->first();

        if (!$role) {
            return 'guest';
        }

        // Convert to prefix format
        return strtolower(str_replace(' ', '_', $role->name));
    }
}


