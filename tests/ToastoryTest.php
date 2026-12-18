<?php

declare(strict_types=1);

namespace TAShanto\Toastory\Tests;

use Illuminate\Support\Facades\Blade;
use Orchestra\Testbench\TestCase;
use TAShanto\Toastory\Toastory;
use TAShanto\Toastory\ToastoryServiceProvider;

final class ToastoryTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [ToastoryServiceProvider::class];
    }

    public function testBladeComponentRendersOnceAndEscapesFeedback(): void
    {
        $feedback = $this->app->make(Toastory::class);
        $feedback->toast('</script><script>example()</script>', 'success', duration: 0);
        $feedback->dialog('confirm', 'Verify');

        $html = Blade::render('<x-toastory::feedback/><x-toastory::feedback/>');

        self::assertStringContainsString('vendor/toastory/feedback.js', $html);
        self::assertSame(1, substr_count($html, 'vendor/toastory/feedback.js'));
        self::assertStringNotContainsString('<script>example()', $html);
        preg_match_all('/<script type="application\/json" data-toastory-feedback>(.*?)<\/script>/s', $html, $matches);
        $items = json_decode($matches[1][0], true, flags: JSON_THROW_ON_ERROR);
        self::assertSame('</script><script>example()</script>', $items[0]['title']);
        self::assertSame(0, $items[0]['options']['duration']);
        self::assertSame('confirm', $items[1]['kind']);
        self::assertSame([], json_decode($matches[1][1], true, flags: JSON_THROW_ON_ERROR));
    }
}
