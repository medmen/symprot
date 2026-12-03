<?php

namespace App\Tests\Controller\Admin;

use App\Controller\Admin\ConfigCrudController;
use App\Controller\Admin\DashboardController;
use App\Controller\Admin\GeraetCrudController;
use App\Controller\Admin\ParameterCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\EA;
use PHPUnit\Framework\TestCase;

class DashboardControllerTest extends TestCase
{
    public function testMenuLinksToCrudControllersAndKeepsParameterFilter(): void
    {
        $dashboard = (new \ReflectionClass(DashboardController::class))->newInstanceWithoutConstructor();
        $items = array_map(fn ($item) => $item->getAsDto(), iterator_to_array($dashboard->configureMenuItems()));

        self::assertCount(4, $items);
        foreach ([GeraetCrudController::class, ConfigCrudController::class, ParameterCrudController::class] as $index => $controller) {
            self::assertSame($controller, $items[$index + 1]->getRouteParameters()[EA::CRUD_CONTROLLER_FQCN]);
        }

        self::assertSame('=', $items[3]->getRouteParameters()['filters[geraet][comparison]']);
        self::assertSame('1', $items[3]->getRouteParameters()['filters[geraet][value]']);
    }
}