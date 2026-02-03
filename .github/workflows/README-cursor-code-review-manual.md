# Manual Cursor Code Review

The **cursor-code-review-manual.yml** workflow appears in the Actions tab and can be run via **Run workflow** only after the workflow file is on the **default branch** of the repository (e.g. `master`).

- After **merging a PR** that adds this workflow into the default branch, the "Run Cursor code review on chosen PR (manual trigger)" entry appears in Actions and can be run manually by entering the PR number.

- **Before merging**, you can run the workflow from the command line (GitHub CLI):

  ```bash
  gh workflow run cursor-code-review-manual.yml --ref ci/cursor-code-review -f pr_number=PR_NUMBER
  ```

  (Replace `PR_NUMBER` with the pull request number and, if using a different branch, replace `ci/cursor-code-review` as well.)

## Icon / avatar for comments

Comments from the workflow are posted under **github-actions[bot]** with the default GitHub Actions icon. This bot’s avatar cannot be changed.

To use a custom icon (e.g. a fun AI/robot mascot), you need a **GitHub App** with its own avatar: create an App under [GitHub Settings → Developer settings → GitHub Apps](https://github.com/settings/apps), install it in the repository, and use the App’s token in the workflow instead of `GITHUB_TOKEN`; comments will then show your App’s name and icon.
