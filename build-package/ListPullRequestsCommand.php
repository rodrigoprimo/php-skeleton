<?php

declare(strict_types = 1);

namespace Pekral\BuildPackage;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'pr:list',
    description: 'List or view pull requests from the GitHub repository in this workspace',
)]
final class ListPullRequestsCommand extends Command
{

    private const string GITHUB_HTTPS_PATTERN = '#^https://github\.com/([^/]+/[^/]+?)(?:\.git)?$#';

    private const string GITHUB_SSH_PATTERN = '#^git@github\.com:([^/]+/[^/]+?)(?:\.git)?$#';

    protected function configure(): void
    {
        $this
            ->addArgument(
                'number',
                InputArgument::OPTIONAL,
                'PR number to view (omit to list all open PRs)',
            )
            ->addOption(
                'path',
                'p',
                InputOption::VALUE_REQUIRED,
                'Path to the git repository (default: current directory)',
                getcwd() ?: '',
            )
            ->addOption(
                'state',
                's',
                InputOption::VALUE_REQUIRED,
                'Filter by state: open, closed, or all (default: open)',
                'open',
            )
            ->addOption(
                'limit',
                'l',
                InputOption::VALUE_REQUIRED,
                'Maximum number of PRs to list',
                '30',
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        ConsoleTheme::apply($output);

        $path = $this->getValidatedPath($input);
        if ($path === null) {
            return Command::FAILURE;
        }

        $repo = $this->getRepoFromGitRemote($path);
        if ($repo === null) {
            ConsoleTheme::errorBox('Not a GitHub repository', 'Remote "origin" must point to a GitHub URL (https or git@).');

            return Command::FAILURE;
        }

        if (! (new PostCreateProject($path))->isGhCliInstalled()) {
            ConsoleTheme::errorBox('GitHub CLI required', 'Install gh (https://cli.github.com/) and run: gh auth login');

            return Command::FAILURE;
        }

        $number = $input->getArgument('number');
        if (is_string($number) && $number !== '') {
            return $this->viewPr($repo, $number);
        }

        $state = $input->getOption('state');
        $limit = $input->getOption('limit');
        if (! is_string($state) || ! is_string($limit)) {
            ConsoleTheme::errorBox('Invalid options', 'State and limit must be strings.');

            return Command::FAILURE;
        }

        return $this->listPrs($repo, $state, (int) $limit);
    }

    private function getValidatedPath(InputInterface $input): ?string
    {
        $pathOption = $input->getOption('path');
        if (! is_string($pathOption) || $pathOption === '' || ! is_dir($pathOption)) {
            ConsoleTheme::errorBox('Invalid path', 'Provide a valid path to the repository.');

            return null;
        }

        return $pathOption;
    }

    private function getRepoFromGitRemote(string $path): ?string
    {
        $command = sprintf('git -C %s remote get-url origin 2>/dev/null', escapeshellarg($path));
        exec($command, $lines, $returnCode);
        $url = trim($lines[0] ?? '');

        if ($returnCode !== 0 || $url === '') {
            return null;
        }

        if (preg_match(self::GITHUB_HTTPS_PATTERN, $url, $matches)) {
            return $matches[1];
        }

        if (preg_match(self::GITHUB_SSH_PATTERN, $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function listPrs(string $repo, string $state, int $limit): int
    {
        ConsoleTheme::section('📋', sprintf('Pull requests – %s', $repo));
        ConsoleTheme::thinDivider();

        $cmd = sprintf(
            'gh pr list --repo %s --state %s --limit %d',
            escapeshellarg($repo),
            escapeshellarg($state),
            $limit,
        );
        passthru($cmd, $returnCode);

        return $returnCode === 0 ? Command::SUCCESS : Command::FAILURE;
    }

    private function viewPr(string $repo, string $number): int
    {
        ConsoleTheme::section('🔍', sprintf('PR #%s – %s', $number, $repo));
        ConsoleTheme::thinDivider();

        $cmd = sprintf(
            'gh pr view %s --repo %s',
            escapeshellarg($number),
            escapeshellarg($repo),
        );
        passthru($cmd, $returnCode);

        return $returnCode === 0 ? Command::SUCCESS : Command::FAILURE;
    }
}
