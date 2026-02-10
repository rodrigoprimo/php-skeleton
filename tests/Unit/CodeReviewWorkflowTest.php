<?php

declare(strict_types = 1);

$workflowsDir = dirname(__DIR__, 2) . '/.github/workflows';

describe('CI workflows do not use composer cache', function () use ($workflowsDir): void {
    it('has no composer cache in any workflow file', function () use ($workflowsDir): void {
        $files = glob($workflowsDir . '/*.yml');
        assert($files !== false);

        foreach ($files as $path) {
            $content = file_get_contents($path);
            expect($content)->not->toBeFalse();
            expect($content)->not->toContain('composer-cache');
        }
    });
});
