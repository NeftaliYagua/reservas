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
            
            // Start Laravel server if not running
            $appUrl = $_ENV['APP_URL'] ?? env('APP_URL', 'http://127.0.0.1:8000');
            $parsedUrl = parse_url($appUrl);
            $host = $parsedUrl['host'] ?? '127.0.0.1';
            $port = $parsedUrl['port'] ?? 8000;
            
            $serverCheck = @fsockopen($host, $port, $errno, $errstr, 1);
            if (! $serverCheck) {
                // Start server in background
                $command = sprintf(
                    'php %s artisan serve --host=%s --port=%s > /dev/null 2>&1 &',
                    escapeshellarg(base_path()),
                    escapeshellarg($host),
                    escapeshellarg($port)
                );
                exec($command);
                sleep(2); // Wait for server to start
            } else {
                fclose($serverCheck);
            }
        }
    }
    

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        $chromeBinary = env('DUSK_CHROME_BINARY', '/usr/bin/chromium-browser');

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
     * Determine the application's base URL.
     *
     * @return string
     */
    protected function baseUrl(): string
    {
        return rtrim(env('APP_URL', 'http://127.0.0.1:8000'), '/');
    }

    /**
     * Load staging data for realistic test scenarios.
     */
    protected function loadStagingData(): void
    {
        $this->seed(\Database\Seeders\StagingSeeder::class);
    }
}
