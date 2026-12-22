<?php declare(strict_types=1);

use SanderMuller\PhpstanPreset\Preset;

// sandermuller/phpstan-preset configures the level, paths, extensions, rules and
// shared ignores. Add only your own settings, before build(). See
// vendor/sandermuller/phpstan-preset/README.md.
return Preset::package()
    ->build();
