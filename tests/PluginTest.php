<?php

namespace PluginTests;

use App\Events\MSMessageEvent;
use App\Mqtt\MSMessage;
use Illuminate\Support\Facades\Event;
use Tchoblond59\SSMotionSensor\EventListener\SSMotionSensorEventListener;
use Tchoblond59\SSMotionSensor\Events\SSMotionSensorEvent;
use Tchoblond59\SSMotionSensor\Models\SSMotionSensor;

class PluginTest extends TestCase
{
    public function testNativeDetectionIsReadOnlyAndCanBeDisabled(): void
    {
        $sensor = $this->sensor(\Tchoblond59\SSMotionSensor\SSMotionSensorPlugin::TYPE);
        $widget = $this->widget($sensor);
        $device = app(\App\Devices\DeviceRegistry::class)->resolve($sensor);
        $this->assertNull($device->state()->state['detected']);
        $this->message(16, '0');
        $this->assertFalse($device->state()->state['detected']);
        $this->message(16, '1');
        $this->assertTrue($device->state()->state['detected']);
        $this->postJson("/dashboard/$widget->dashboard_id/widget/$widget->id/action", ['action' => 'on'])->assertUnprocessable();
        $this->get('/widget/ssmotion/infos/'.$widget->id)->assertOk();
        app(\App\Plugins\PluginManager::class)->discover();
        $this->get('/widget/ssmotion/infos/'.$widget->id)->assertForbidden();
    }

    public function testAnonymousStatisticsAreProtected(): void
    {
        $this->get('/widget/ssmotion/infos/1')->assertRedirect('/login');
    }

    public function testWidgetWithoutHistoryShowsUnknownState(): void
    {
        $sensor = $this->sensor(\Tchoblond59\SSMotionSensor\SSMotionSensorPlugin::TYPE);
        $widget = $this->widget($sensor);
        $motion = SSMotionSensor::findOrFail($sensor->id);
        $this->assertSame(-1, $motion->getState());
        $this->assertSame(-1, $motion->getBatteryLevel());
        $this->assertNull($motion->getLastBusy());
        $this->get('/dashboard/show/'.$widget->dashboard_id)
            ->assertOk()->assertViewHas('page', fn ($page) =>
                $page['props']['widgets'][0]['kind'] === 'motion'
                && $page['props']['widgets'][0]['value'] === null);
    }

    public function testPresentationDoesNotCountAsMovementAndBatteryIsReadAtNodeLevel(): void
    {
        $sensor = $this->sensor(\Tchoblond59\SSMotionSensor\SSMotionSensorPlugin::TYPE);
        $this->message(16, '1', 0);
        $this->message(16, '1', 1, 2);
        $this->message(0, '85', 3, 255);
        $motion = SSMotionSensor::findOrFail($sensor->id);
        $this->assertSame(-1, $motion->getState());
        $this->assertNull($motion->getLastBusy());
        $this->assertSame('85', $motion->getBatteryLevel());
    }

    public function testFreeStateEventWorksBeforeFirstDetection(): void
    {
        Event::fake([SSMotionSensorEvent::class]);
        $sensor = $this->sensor(\Tchoblond59\SSMotionSensor\SSMotionSensorPlugin::TYPE);
        $message = new MSMessage(0);
        $message->set(42, 1, 'V_TRIPPED');
        $message->setMessage('0');
        (new SSMotionSensorEventListener())->handle(new MSMessageEvent($message));
        Event::assertDispatched(SSMotionSensorEvent::class, function ($event) use ($sensor) {
            return $event->sensor->id === $sensor->id && $event->last_busy_text === 'Aucune détection';
        });
    }

    public function testDailyStatisticsPageLoadsAndMissingWidgetReturns404(): void
    {
        $sensor = $this->sensor(\Tchoblond59\SSMotionSensor\SSMotionSensorPlugin::TYPE);
        $widget = $this->widget($sensor);
        $this->message(16, '1');
        $this->get('/widget/ssmotion/infos/'.$widget->id)->assertStatus(200)->assertViewHas('page',
            fn ($page) => $page['component'] === 'tchoblond59/ssmotionsensor::Settings' && (int) $page['props']['history'][0]['total'] === 1);
        $this->get('/widget/ssmotion/infos/999')->assertStatus(404);
    }

    public function testFrameDescriptionRequiresASetMessage(): void
    {
        $plugin = new \Tchoblond59\SSMotionSensor\SSMotionSensorPlugin();
        $frame = fn (int $command) => new \LaraHome\Contracts\Messages\MessageFrame(
            1, 2, $command, 16, 0, '1', $plugin::TYPE
        );
        self::assertSame('Mouvement détecté', $plugin->describeMessage($frame(1))?->title);
        self::assertNull($plugin->describeMessage($frame(2)));
    }
}
