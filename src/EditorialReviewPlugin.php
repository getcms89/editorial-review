<?php

declare(strict_types=1);

namespace Cms89\EditorialReview;

use Cms89\Cms\Plugins\Contracts\AiUsageDefinition;
use Cms89\Cms\Plugins\Contracts\AiUsageProvider;
use Cms89\Cms\Plugins\Contracts\PluginDefinition;
use Cms89\Cms\Plugins\Contracts\PluginProvider;
use Cms89\Cms\Shared\Error\UserFacingError;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('cms89.plugin')]
#[AutoconfigureTag('app.plugin_ai_usage')]
final class EditorialReviewPlugin implements PluginProvider, AiUsageProvider
{
    public const ID = 'editorial-review';
    public const MODELS = ['openai' => 'gpt-4o-mini', 'anthropic' => 'claude-haiku-4-5', 'mistral' => 'mistral-small-latest'];
    public const MODEL_PATTERN = '/^[a-zA-Z0-9][a-zA-Z0-9._:\/-]{0,119}$/D';

    public function definition(): PluginDefinition
    {
        return new PluginDefinition(
            id: self::ID, name: 'Editorial review', package: 'cms89/editorial-review', apiVersion: 3,
            description: 'Let editors request feedback on a saved page or blog post before publishing.',
            settingsRoute: 'admin_editorial_review_settings',
        );
    }

    public function aiUsage(): AiUsageDefinition
    {
        return new AiUsageDefinition(self::ID, 'Advice on saved pages and posts', 'admin_plugins', ['_fragment' => 'plugin-editorial-review']);
    }

    public function normalizeSettings(array $settings): array
    {
        $settings += ['provider' => 'openai', 'model' => self::MODELS['openai'], 'keyRevision' => 0];
        if (3 !== count($settings) || !is_string($settings['provider']) || !isset(self::MODELS[$settings['provider']])
            || !is_string($settings['model']) || !preg_match(self::MODEL_PATTERN, $settings['model'])
            || !is_int($settings['keyRevision']) || $settings['keyRevision'] < 0) {
            throw new UserFacingError('Choose a supported provider and model.');
        }

        return $settings;
    }
}
