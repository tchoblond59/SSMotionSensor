<?php

namespace Tchoblond59\SSMotionSensor;

use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Widgets\ProvidesWidgets;

final class SSMotionSensorPlugin implements ProvidesWidgets, ProvidesSettings, ProvidesMessageHandlers
{
    public const ID = 'tchoblond59/ssmotionsensor';
    public const TYPE = self::ID.':motion';

    public function definition(): PluginDefinition
    {
        return new PluginDefinition(self::ID, 'SSMotionSensor', 'Présence MySensors');
    }

    public function devices(): array
    {
        return ['motion' => MotionSensor::class];
    }

    public function widgets(): array
    {
        return [new WidgetDefinition('motion', 'Présence', 'presence', stateKey: 'detected')];
    }

    public function settingsRoutes(): array
    {
        return ['motion' => 'settings.'.self::TYPE];
    }

    public function messageHandlers(): array
    {
        return [EventListener\SSMotionSensorEventListener::class];
    }
}
