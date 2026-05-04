<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SiteSettings extends Settings
{
    public ?string $logo;
    public ?string $favicon;

    public string $site_name_en;
    public string $site_name_ar;

    public ?string $footer_about_en;
    public ?string $footer_about_ar;

    public ?string $contact_address_en;
    public ?string $contact_address_ar;

    public ?string $phone;
    public ?string $whatsapp;
    public ?string $email;

    public array $social_links;

    public ?string $copyright_en;
    public ?string $copyright_ar;
    public ?string $property_recipients;
    public ?string $event_recipients;
    public ?string $subscriber_recipients;
    public ?string $career_recipients;
    public ?string $contact_form_recipients;
    public ?string $whistle_blower_recipients;

    public ?string $header_code;
    public ?string $body_code;
    public ?string $footer_code;

    public ?string $working_hours;
    public ?string $google_map_code;
    public ?string $google_play_url;
    public ?string $app_store_url;

    public static function group(): string
    {
        return 'site';
    }
}
