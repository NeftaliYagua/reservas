<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;

abstract class DuskTestCase extends BaseTestCase
{
    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        if (! static::runningInSail()) {
            // Kill any existing ChromeDriver processes to avoid conflicts
            exec('pkill -f "chromedriver.*9515" 2>/dev/null', $output, $return);
            sleep(1);
            
            // Only start ChromeDriver if it's not already running
            $driverUrl = $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://localhost:9515';
            $ch = curl_init($driverUrl.'/status');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 1);
            $response = @curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                static::startChromeDriver(['--port=9515', '--log-level=WARNING']);
            }
        }
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        // Try Google Chrome first, fallback to Chromium
        $chromeBinary = env('DUSK_CHROME_BINARY', null);
        if (! $chromeBinary) {
            // Try to find Google Chrome (Flatpak)
            $flatpakChrome = '/var/lib/flatpak/app/com.google.Chrome/current/active/files/extra/chrome';
            if (file_exists($flatpakChrome)) {
                $chromeBinary = $flatpakChrome;
            } elseif (file_exists('/usr/bin/google-chrome-stable')) {
                $chromeBinary = '/usr/bin/google-chrome-stable';
            } elseif (file_exists('/usr/bin/google-chrome')) {
                $chromeBinary = '/usr/bin/google-chrome';
            } elseif (file_exists('/usr/bin/chromium-browser')) {
                $chromeBinary = '/usr/bin/chromium-browser';
            } elseif (file_exists('/usr/bin/chromium')) {
                $chromeBinary = '/usr/bin/chromium';
            } else {
                // Fallback to chromium-browser
                $chromeBinary = '/usr/bin/chromium-browser';
            }
        }

        $options = (new ChromeOptions)
            ->setBinary($chromeBinary)
            ->addArguments(collect([
                $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
                '--disable-search-engine-choice-screen',
                '--disable-smooth-scrolling',
                '--no-sandbox',
                '--disable-dev-shm-usage',
                '--disable-extensions',
                '--disable-plugins',
                '--disable-images',
                '--disable-javascript-harmony-shipping',
            ])->unless($this->hasHeadlessDisabled(), function (Collection $items) {
                return $items->merge([
                    '--disable-gpu',
                    '--headless=new',
                ]);
            })->all());

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://localhost:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }

    /**
     * Load staging data for realistic test scenarios.
     */
    protected function loadStagingData(): void
    {
        $this->seed(\Database\Seeders\StagingSeeder::class);
    }
}
