<?php

declare(strict_types = 1);

$prWorkflowPath = dirname(__DIR__, 2) . '/.github/workflows/pr.yml';

describe('Code review workflow configuration', function () use ($prWorkflowPath): void {
    it('runs code review job only on opened, reopened or ready_for_review (not on synchronize)', function () use ($prWorkflowPath): void {
        $content = file_get_contents($prWorkflowPath);

        expect($content)->not->toBeFalse()
            ->and($content)->toContain('github.event.action == \'opened\'')
            ->and($content)->toContain('github.event.action == \'reopened\'')
            ->and($content)->toContain('github.event.action == \'ready_for_review\'')
            ->and($content)->toContain('cursor-code-review');
    });

    it('does not run code review agent when PR targets main branch (master or main)', function () use ($prWorkflowPath): void {
        $content = file_get_contents($prWorkflowPath);

        expect($content)->not->toBeFalse()
            ->and($content)->toContain('github.base_ref != \'master\'')
            ->and($content)->toContain('github.base_ref != \'main\'');
    });

    it('instructs agent to respect existing threads concluded as won\'t fix or resolved', function () use ($prWorkflowPath): void {
        $content = file_get_contents($prWorkflowPath);

        expect($content)->not->toBeFalse()
            ->and($content)->toContain('Do not add a new comment on the same line')
            ->and($content)->toContain('won\'t fix')
            ->and($content)->toContain('nebude potřeba řešit');
    });
});
