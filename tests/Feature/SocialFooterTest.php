<?php

namespace Tests\Feature;

use App\Models\Social;
use Tests\TestCase;

class SocialFooterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        require_once base_path('database/migrations/2020_02_14_103725_create_socials_table.php');
        (new \CreateSocialsTable())->up();
        Social::forgetCache();
    }

    public function test_follow_us_block_lists_the_networks()
    {
        Social::create(['name' => 'instagram', 'link' => 'https://instagram.com/headlight', 'icon' => 'site/instagram.svg']);
        Social::create(['name' => 'telegram', 'link' => 'https://t.me/headlight', 'icon' => 'site/telegram.svg']);

        $html = view('part.socials')->render();
        $this->assertStringContainsString('ما را در شبکه‌های اجتماعی دنبال کنید', $html);
        $this->assertStringContainsString('href="https://instagram.com/headlight"', $html);
        $this->assertStringContainsString('href="https://t.me/headlight"', $html);
        $this->assertStringContainsString('img/site/telegram.svg', $html);
    }

    public function test_block_is_left_out_without_networks()
    {
        $this->assertSame('', trim(view('part.socials')->render()));
    }

    public function test_panel_changes_reach_the_footer()
    {
        $this->assertCount(0, Social::visible());
        Social::create(['name' => 'instagram', 'link' => 'https://instagram.com/headlight', 'icon' => 'site/instagram.svg']);
        $this->assertCount(0, Social::visible());

        Social::forgetCache();
        $this->assertCount(1, Social::visible());
    }
}
