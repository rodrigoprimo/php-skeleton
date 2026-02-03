# Vibe code – AI agent on issue

The **vibe-code-issue-agent.yml** workflow runs automatically when an issue is **opened** or its **title is edited** and the title **contains** `[Vibe code]`.

## What the agent does

1. Runs the **auto-fix-bug** skill using the issue URL (reproduce, regression test, minimal fix).
2. Applies the **code-review** skill.
3. Runs `composer build` and fixes all errors.
4. Creates a **new branch** and opens a **PR** following the rules in **.cursor/skills/auto-fix-bug/SKILL.md**:
   - Branch: `fix/<slug>` or `bugfix/<issue-number>-<slug>`
   - One commit with Conventional Commits (e.g. `fix(scope): summary`)
   - PR body: What/Why, Repro, Fix, Tests, Risk, Links (`closes #<issue-number>`)

## Requirements

- Repository secret **`CURSOR_API_KEY`** (same as for Cursor code review).
- Optional variable **`CURSOR_REVIEW_MODEL`** (e.g. `sonnet`); default is `sonnet`.

## Permissions

The workflow needs write access to the repository (push new branch) and to create PRs (`contents: write`, `pull-requests: write`). It uses the default `GITHUB_TOKEN`.

## Triggering

Automatic on issue open or title edit when the title contains `[Vibe code]`. No manual run required.
