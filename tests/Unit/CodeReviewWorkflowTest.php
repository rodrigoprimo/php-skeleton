<?php

declare(strict_types = 1);

$prWorkflowPath = dirname(__DIR__, 2) . '/.github/workflows/pr.yml';
$workflowsDir = dirname(__DIR__, 2) . '/.github/workflows';

describe('Code review workflow configuration', function () use ($prWorkflowPath): void {
    it(
        'runs code review job only on opened, reopened or ready_for_review (not on synchronize, e.g. amend and force push)',
        function () use ($prWorkflowPath): void {
            $content = file_get_contents($prWorkflowPath);
    
            expect($content)->not->toBeFalse()
                ->and($content)->toContain('github.event.action == \'opened\'')
                ->and($content)->toContain('github.event.action == \'reopened\'')
                ->and($content)->toContain('github.event.action == \'ready_for_review\'')
                ->and($content)->not->toContain('github.event.action == \'synchronize\'')
                ->and($content)->toContain('cursor-code-review');
        },
    );

    it('runs code review agent when PR targets main branch (master or main)', function () use ($prWorkflowPath): void {
        $content = file_get_contents($prWorkflowPath);

        expect($content)->not->toBeFalse()
            ->and($content)->toContain('github.base_ref == \'master\'')
            ->and($content)->toContain('github.base_ref == \'main\'');
    });

    it('instructs agent to respect existing threads concluded as won\'t fix or resolved', function () use ($prWorkflowPath): void {
        $content = file_get_contents($prWorkflowPath);

        expect($content)->not->toBeFalse()
            ->and($content)->toContain('Do not add a new comment on the same line')
            ->and($content)->toContain('won\'t fix')
            ->and($content)->toContain('nebude potřeba řešit');
    });
});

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
