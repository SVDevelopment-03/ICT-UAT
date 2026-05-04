<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.logo', null);
        $this->migrator->add('site.favicon', null);

        $this->migrator->add('site.site_name_en', '');
        $this->migrator->add('site.site_name_ar', '');

        $this->migrator->add('site.footer_about_en', null);
        $this->migrator->add('site.footer_about_ar', null);

        $this->migrator->add('site.contact_address_en', null);
        $this->migrator->add('site.contact_address_ar', null);

        $this->migrator->add('site.phone', null);
        $this->migrator->add('site.whatsapp', null);
        $this->migrator->add('site.email', null);

        $this->migrator->add('site.social_links', []);

        $this->migrator->add('site.copyright_en', null);
        $this->migrator->add('site.copyright_ar', null);

        $this->migrator->add('site.property_recipients', null);
        $this->migrator->add('site.event_recipients', null);
        $this->migrator->add('site.subscriber_recipients', null);
        $this->migrator->add('site.career_recipients', null);
        $this->migrator->add('site.contact_form_recipients', null);
        $this->migrator->add('site.whistle_blower_recipients', null);


        $this->migrator->add('site.header_code', null);
        $this->migrator->add('site.body_code', null);
        $this->migrator->add('site.footer_code', null);

        $this->migrator->add('site.working_hours', null);
        $this->migrator->add('site.google_map_code', null);
        $this->migrator->add('site.google_play_url', null);
        $this->migrator->add('site.app_store_url', null);
    }
};
