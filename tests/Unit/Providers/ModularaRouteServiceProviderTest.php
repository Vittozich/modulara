<?php

declare(strict_types=1);

namespace Vittozich\Modulara\Tests\Providers;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Vittozich\Modulara\Providers\ModularaRouteServiceProvider;

class ModularaRouteServiceProviderTest extends TestCase
{
    private function getProvider(): ModularaRouteServiceProvider
    {
        $reflection = new ReflectionClass(ModularaRouteServiceProvider::class);
        return $reflection->newInstanceWithoutConstructor();
    }

    private function getRouteFiles(ModularaRouteServiceProvider $provider, string $path): array
    {
        $reflection = new ReflectionClass($provider);
        $method = $reflection->getMethod('getModuleRouteFiles');
        $method->setAccessible(true);

        return $method->invoke($provider, $path);
    }

    public function testGetModuleRouteFilesReturnsOnlyExistingFiles(): void
    {
        $modulePath = sys_get_temp_dir() . '/modulara-module-route-tests-' . uniqid('module_');
        mkdir($modulePath);
        file_put_contents($modulePath . '/api.php', "<?php\n");

        $provider = $this->getProvider();
        $files = $this->getRouteFiles($provider, $modulePath);

        $this->assertSame([
            'api' => $modulePath . DIRECTORY_SEPARATOR . 'api.php',
        ], $files);

        unlink($modulePath . '/api.php');
        rmdir($modulePath);
    }

    public function testGetModuleRouteFilesReturnsWebFileWhenItExists(): void
    {
        $modulePath = sys_get_temp_dir() . '/modulara-module-route-tests-' . uniqid('module_');
        mkdir($modulePath);
        file_put_contents($modulePath . '/web.php', "<?php\n");

        $provider = $this->getProvider();
        $files = $this->getRouteFiles($provider, $modulePath);

        $this->assertSame([
            'web' => $modulePath . DIRECTORY_SEPARATOR . 'web.php',
        ], $files);

        unlink($modulePath . '/web.php');
        rmdir($modulePath);
    }

    public function testGetModuleRouteFilesReturnsBothRoutesWhenBothExist(): void
    {
        $modulePath = sys_get_temp_dir() . '/modulara-module-route-tests-' . uniqid('module_');
        mkdir($modulePath);
        file_put_contents($modulePath . '/api.php', "<?php\n");
        file_put_contents($modulePath . '/web.php', "<?php\n");

        $provider = $this->getProvider();
        $files = $this->getRouteFiles($provider, $modulePath);

        $this->assertSame([
            'api' => $modulePath . DIRECTORY_SEPARATOR . 'api.php',
            'web' => $modulePath . DIRECTORY_SEPARATOR . 'web.php',
        ], $files);

        unlink($modulePath . '/api.php');
        unlink($modulePath . '/web.php');
        rmdir($modulePath);
    }

    public function testGetModuleRouteFilesReturnsEmptyArrayWhenNoFilesExist(): void
    {
        $modulePath = sys_get_temp_dir() . '/modulara-module-route-tests-' . uniqid('module_');
        mkdir($modulePath);

        $provider = $this->getProvider();
        $files = $this->getRouteFiles($provider, $modulePath);

        $this->assertSame([], $files);

        rmdir($modulePath);
    }
}

